<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Log;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Display customer's bookings
     */
    public function index()
    {
        $datas = Transaction::where('user_id', Auth::id())->get();
        $pendingPayments = Transaction::where('status', 'waiting for payment')
                                     ->where('user_id', Auth::id())
                                     ->count();

        return view('transaction.index', compact('datas', 'pendingPayments'));
    }

    /**
     * Submit booking form
     */
    public function submitBookingForm(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:50',
            'second_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'id_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'payment_method' => 'required|in:cod,visa',
            'type_id' => 'required|exists:type_rooms,id',
            'room_id' => 'required|exists:rooms,id',
            'room_number' => 'required|string',
            'price_per_night' => 'required|numeric|min:0'
        ]);

        $room = Room::findOrFail($request->room_id);

        if ($room->status !== 'available') {
            return back()->with('error', 'This room is no longer available. Please refresh the page.');
        }

        $nights = Carbon::parse($request->check_out)->diffInDays($request->check_in);
        $totalPrice = $nights * $request->price_per_night;

        $idPhotoPath = $request->file('id_photo')->store('id_photos', 'public');

        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'type_id' => $request->type_id,
            'room_id' => $room->id,
            'room_number' => $request->room_number,
            'first_name' => $request->first_name,
            'second_name' => $request->second_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'id_photo' => $idPhotoPath,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'nights' => $nights,
            'total_price' => $totalPrice,
            'status' => $request->payment_method === 'cod' ? 'waiting for payment' : 'completed',
            'payment_method' => $request->payment_method
        ]);

        // Update room status
        $room->update(['status' => 'occupied']);

        // Log the event
        Log::create([
            'transaction_id' => $transaction->id,
            'log' => date('YmdHis') . '_customer_booking',
            'executor_id' => Auth::id()
        ]);

        return redirect('http://127.0.0.1:8000/customer/transactions')
                         ->with('success', 'Booking successful! Your room has been reserved.');
    }

    /**
     * Cancel booking by customer
     */
    public function transactionCancel($id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->user_id !== Auth::id()) {
            return redirect()->route('customer.transactions')
                             ->with('error', 'You are not authorized to perform this action.');
        }

        if ($transaction->status === 'canceled') {
            return redirect()->route('customer.transactions')
                             ->with('info', 'This booking has already been canceled.');
        }

        if ($transaction->status === 'completed' || $transaction->status === 'checked in') {
            return redirect()->route('customer.transactions')
                             ->with('error', 'Cannot cancel booking after payment or check-in.');
        }

        // Update booking status
        $transaction->update(['status' => 'canceled']);

        // Make room available again
        $room = Room::find($transaction->room_id);
        if ($room) {
            $room->update(['status' => 'available']);
        }

        // Log the cancellation
        Log::create([
            'transaction_id' => $transaction->id,
            'log' => date('YmdHis') . '_customer_cancel_order',
            'executor_id' => Auth::id()
        ]);

        return redirect()->route('customer.transactions')
                         ->with('success', 'Booking canceled successfully. The room is now available.');
    }

    /**
     * Confirm payment by customer (via mock form)
     */
    public function transactionPay($id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->user_id !== Auth::id()) {
            return redirect()->route('customer.transactions')
                             ->with('error', 'You are not authorized to perform this action.');
        }

        if ($transaction->status !== 'waiting for payment') {
            return redirect()->route('customer.transactions')
                             ->with('error', 'This booking is not pending payment.');
        }

        // Update status to paid
        $transaction->update(['status' => 'completed']);

        // Log payment
        Log::create([
            'transaction_id' => $transaction->id,
            'log' => date('YmdHis') . '_customer_paid_order',
            'executor_id' => Auth::id()
        ]);

        return redirect()->route('customer.transactions')
                         ->with('success', 'Payment successful! Your booking is now confirmed.');
    }

    // ================== Receptionist Actions ==================

    public function reservations()
    {
        $transactions = Transaction::with(['room', 'roomType'])
                                   ->orderBy('created_at', 'desc')
                                   ->get();
        return view('receptionis.reservations', compact('transactions'));
    }

    // Update status (process, verified, failed, rejected)
    private function updateStatus($id, $status, $logSuffix)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->update(['status' => $status]);

        Log::create([
            'transaction_id' => $transaction->id,
            'log' => date('YmdHis') . $logSuffix,
            'executor_id' => Auth::id()
        ]);

        return redirect()->back()->with('success', 'Status updated successfully.');
    }

    public function toProcessTransaction($id)   { return $this->updateStatus($id, 'process', '_receptionist_toProcess_order'); }
    public function toVerifiedTransaction($id)  { return $this->updateStatus($id, 'verified', '_receptionist_toVerified_order'); }
    public function toFailedTransaction($id)    { return $this->updateStatus($id, 'failed', '_receptionist_toFailed_order'); }
    public function toRejectedTransaction($id)  { return $this->updateStatus($id, 'rejected', '_receptionist_rejected_order'); }

    // Show booking proof
    public function transactionProof($id)
    {
        $transaction = Transaction::findOrFail($id);
        $room = Room::find($transaction->room_id);
        $roomType = RoomType::find($transaction->type_id);

        $transaction->nomorKamar = $room->number ?? 'Not specified';

        return view('bukti', compact('transaction', 'room', 'roomType'));
    }

    // ================== Check-In / Check-Out ==================

    public function checkIn() 
    { 
        return $this->viewCheckIn('verified', 'checked in', 'receptionis.checkin'); 
    }

    public function checkInPersonalData() 
    { 
        return $this->viewCheckIn('verified', 'checked in', 'receptionis.checkin-pdata'); 
    }

    private function viewCheckIn($statusFilter, $statusCheckedIn, $view)
    {
        $transactions = Transaction::where('status', $statusFilter)->get();
        $checkedIn = Transaction::where('status', $statusCheckedIn)->get();
        return view($view, compact('transactions', 'checkedIn'));
    }

    public function checkInPost(Request $request) 
    { 
        return $this->processCheckIn($request, false); 
    }

    public function checkInPersonalDataPost(Request $request) 
    { 
        return $this->processCheckIn($request, true); 
    }

    private function processCheckIn(Request $request, $withPersonalData)
    {
        $transaction = Transaction::where('id', $request->transaction_id)
                                  ->where('status', 'verified')
                                  ->firstOrFail();

        $transaction->update(['status' => 'checked in']);
        Room::where('id', $transaction->room_id)->update(['status' => 'occupied']);

        Log::create([
            'transaction_id' => $transaction->id,
            'log' => date('YmdHis') . '_receptionist_customer_checkin',
            'executor_id' => Auth::id()
        ]);

        if ($withPersonalData) {
            Customer::updateOrCreate(
                ['transaction_id' => $transaction->id],
                [
                    'name' => $request->name,
                    'address' => $request->address,
                    'gender' => $request->gender,
                    'job' => $request->job,
                    'birthdate' => $request->birthdate,
                    'user_id' => $transaction->user_id
                ]
            );
        }

        return redirect()->back()->with('status', 'Check-in successful');
    }

    public function checkOut($id) 
    { 
        return $this->processCheckOut($id, 'receptionis.checkin'); 
    }

    public function checkPersonalDataOut($id) 
    { 
        return $this->processCheckOut($id, 'receptionis.checkin-pdata'); 
    }

    private function processCheckOut($id, $redirectRoute)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->update(['status' => 'checked out']);
        Room::where('id', $transaction->room_id)->update(['status' => 'available']);

        Log::create([
            'transaction_id' => $transaction->id,
            'log' => date('YmdHis') . '_receptionist_customer_checkout',
            'executor_id' => Auth::id()
        ]);

        return redirect()->route($redirectRoute)->with('status', 'Check-out successful');
    }

    // ================== Logs ==================
    public function logs()
    {
        $logs = Log::with(['transaction', 'executor'])
                   ->orderBy('created_at', 'desc')
                   ->get();
        return view('app.log', compact('logs'));
    }
}