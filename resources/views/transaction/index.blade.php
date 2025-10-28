@extends('layouts.template')

@section('content')
<section class="accommodation_area section_gap">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-heading mb-4">
                    <h2 class="text-center" style="color: #04091e;">My Bookings</h2>
                </div>
            </div>

            <div class="col-md-12">
                <div class="table-responsive shadow-sm rounded">
                    <table class="table table-hover table-bordered">
                        <thead style="background-color: #04091e; color: #fff;">
                            <tr class="text-center">
                                <th>Room Type</th>
                                <th>Room Number</th>
                                <th>Nights</th>
                                <th>Price/Night</th>
                                <th>Total</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($datas->isEmpty())
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        No bookings found.
                                    </td>
                                </tr>
                            @else
                                @foreach($datas as $item)
                                    <tr class="text-center align-middle">
                                        <td><strong>{{ $item->roomType->name ?? 'N/A' }}</strong></td>
                                        <td><span class="badge badge-info">{{ $item->room_number ?? 'N/A' }}</span></td>
                                        <td>{{ $item->nights }}</td>
                                        <td>{{ number_format($item->roomType->price ?? 0, 2) }} JOD</td>
                                        <td><strong>{{ number_format($item->total_price, 2) }} JOD</strong></td>
                                        <td>{{ \Carbon\Carbon::parse($item->check_in)->format('d M Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->check_out)->format('d M Y') }}</td>
                                        <td>
                                            @switch($item->status)
                                                @case('waiting for payment')
                                                    <span class="badge badge-warning">Pending Payment</span>
                                                    @break
                                                @case('completed')
                                                    <span class="badge badge-success">Paid</span>
                                                    @break
                                                @case('canceled')
                                                    <span class="badge badge-danger">Canceled</span>
                                                    @break
                                                @case('available')
                                                    <span class="badge badge-secondary">Available</span>
                                                    @break
                                                @default
                                                    <span class="badge badge-info">{{ ucfirst($item->status) }}</span>
                                            @endswitch
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                @if($item->status == 'waiting for payment')
                                                    <button class="btn btn-sm btn-success mx-1" onclick="openPaymentModal({{ $item->id }}, '{{ number_format($item->total_price, 2) }}')">Pay Now</button>
                                                    <button class="btn btn-sm btn-danger mx-1" onclick="confirmCancel({{ $item->id }})">Cancel</button>
                                                @elseif($item->status == 'completed')
                                                    <span class="text-success font-weight-bold">Paid</span>
                                                @elseif($item->status == 'canceled')
                                                    <span class="text-danger">Canceled</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 text-right">
                    <a href="{{ route('home') }}" class="btn text-white" 
                       style="background-color: #04091e; border: none;">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // تنسيق رقم البطاقة: مسافة كل 4 أرقام
    function formatCardNumber(input) {
        let value = input.value.replace(/\D/g, '');
        let formatted = value.match(/.{1,4}/g)?.join(' ') || value;
        input.value = formatted.slice(0, 19);
    }

    // تنسيق تاريخ الانتهاء: MM/YY
    function formatExpiry(input) {
        let value = input.value.replace(/\D/g, '');
        if (value.length > 2) {
            value = value.slice(0, 2) + '/' + value.slice(2, 4);
        }
        input.value = value.slice(0, 5);
    }

    // Confirm Cancel Booking
    function confirmCancel(id) {
        Swal.fire({
            title: 'Cancel Booking?',
            text: "Are you sure you want to cancel this booking?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#04091e',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, cancel it'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `/customer/cancel/${id}`;
            }
        });
    }

    // Payment Modal
    function openPaymentModal(id, total) {
        Swal.fire({
            title: 'Complete Your Payment',
            html: `
                <form id="paymentForm">
                    <div class="text-left">
                        <label>First Name</label>
                        <input type="text" id="fname" class="form-control mb-2" placeholder="Enter first name" required>
                        <label>Last Name</label>
                        <input type="text" id="lname" class="form-control mb-2" placeholder="Enter last name" required>
                        <label>Card Number</label>
                        <input type="text" id="card" class="form-control mb-2" placeholder="XXXX XXXX XXXX XXXX" required oninput="formatCardNumber(this)">
                        <div class="d-flex gap-2">
                            <div class="flex-fill">
                                <label>Expiry</label>
                                <input type="text" id="expiry" class="form-control mb-2" placeholder="MM/YY" required oninput="formatExpiry(this)" maxlength="5">
                            </div>
                            <div class="flex-fill">
                                <label>CVV</label>
                                <input type="text" id="cvv" class="form-control mb-2" placeholder="123" required maxlength="3" oninput="this.value = this.value.replace(/\D/g, '')">
                            </div>
                        </div>
                        <p class="mt-2 text-center"><strong>Total: ${total} JOD</strong></p>
                    </div>
                </form>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonColor: '#04091e',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Pay Now',
            preConfirm: () => {
                const fname = document.getElementById('fname').value.trim();
                const lname = document.getElementById('lname').value.trim();
                const card = document.getElementById('card').value.replace(/\s/g, '');
                const expiry = document.getElementById('expiry').value;
                const cvv = document.getElementById('cvv').value;

                // تحقق من رقم البطاقة: 16 رقم
                if (!fname || !lname || card.length !== 16 || !expiry || cvv.length !== 3) {
                    Swal.showValidationMessage('Please fill all fields correctly');
                    return false;
                }

                // تحقق من صيغة MM/YY
                if (!/^(\d{2})\/(\d{2})$/.test(expiry)) {
                    Swal.showValidationMessage('Expiry must be in MM/YY format');
                    return false;
                }

                const [month, year] = expiry.split('/');
                const m = parseInt(month), y = parseInt(year);
                if (m < 1 || m > 12) {
                    Swal.showValidationMessage('Month must be between 01 and 12');
                    return false;
                }

                return true;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                verifyCode(id);
            }
        });
    }

    // Verify Code Step
    function verifyCode(id) {
        Swal.fire({
            title: 'Verification Code',
            text: 'Enter the 6-digit verification code sent to your phone',
            input: 'text',
            inputAttributes: {
                maxlength: 6,
                autocapitalize: 'off',
                autocorrect: 'off'
            },
            confirmButtonColor: '#04091e',
            showCancelButton: true,
            confirmButtonText: 'Verify',
            preConfirm: (code) => {
                if (!/^\d{6}$/.test(code)) {
                    Swal.showValidationMessage('Code must be 6 digits');
                    return false;
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    icon: 'success',
                    title: 'Payment Successful!',
                    text: 'Your booking has been paid successfully.',
                    confirmButtonColor: '#04091e',
                    timer: 2500
                }).then(() => {
                    window.location.href = `/customer/confirm-payment/${id}`;
                });
            }
        });
    }
</script>
@endsection