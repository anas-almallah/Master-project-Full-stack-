@extends('layouts.template')

@section('content')
<section class="accommodation_area section_gap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-sm p-4">
                    <h4 class="mb-4 text-center">Booking Form - {{ $typeRoom->name }}</h4>

                    <form action="{{ route('customer.submit.booking') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <!-- Hidden fields for room info -->
                        <input type="hidden" name="type_id" value="{{ $typeRoom->id }}">
                        <input type="hidden" name="room_number" value="{{ $roomNumber }}">
                        <input type="hidden" name="price_per_night" id="price_per_night" value="{{ $typeRoom->price }}">

                        <!-- Name Fields -->
                        <div class="mb-3">
                            <label>First Name</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Second Name</label>
                            <input type="text" name="second_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Last Name</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>

                        <!-- Contact Info -->
                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <!-- ID Upload -->
                        <div class="mb-3">
                            <label>ID / Passport</label>
                            <input type="file" name="id_photo" class="form-control" accept="image/*" required>
                        </div>

                        <!-- Check-in / Check-out -->
                        <div class="row mb-3">
                            <div class="col">
                                <label>Check-in Date</label>
                                <input type="date" name="check_in" id="check_in" class="form-control" required>
                            </div>
                            <div class="col">
                                <label>Check-out Date</label>
                                <input type="date" name="check_out" id="check_out" class="form-control" required>
                            </div>
                        </div>

                        <!-- Nights & Total -->
                        <div class="mb-3">
                            <label>Nights</label>
                            <input type="text" id="nights" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label>Total Price (JOD)</label>
                            <input type="text" id="total_price" class="form-control" readonly>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-3">
                            <label>Payment Method</label>
                            <select name="payment_method" id="payment_method" class="form-select" required>
                                <option value="cod">Cash on Delivery</option>
                                <option value="visa">Visa / Credit Card</option>
                            </select>
                        </div>

                        <!-- Visa Details (hidden initially) -->
                        <div id="visa_details" style="display:none;">
                            <div class="mb-3">
                                <label>Card Number</label>
                                <input type="text" name="card_number" class="form-control">
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label>Expiry Date</label>
                                    <input type="month" name="card_expiry" class="form-control">
                                </div>
                                <div class="col">
                                    <label>CVV</label>
                                    <input type="text" name="card_cvv" class="form-control">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Book Now</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
<script>
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const nightsInput = document.getElementById('nights');
    const totalPriceInput = document.getElementById('total_price');
    const pricePerNight = parseFloat(document.getElementById('price_per_night').value);
    const paymentMethod = document.getElementById('payment_method');
    const visaDetails = document.getElementById('visa_details');

    function calculateTotal() {
        if(checkIn.value && checkOut.value) {
            const date1 = new Date(checkIn.value);
            const date2 = new Date(checkOut.value);
            const nights = Math.max(0, (date2 - date1) / (1000*60*60*24));
            nightsInput.value = nights;
            totalPriceInput.value = (nights * pricePerNight).toFixed(2);
        }
    }

    checkIn.addEventListener('change', calculateTotal);
    checkOut.addEventListener('change', calculateTotal);

    paymentMethod.addEventListener('change', function() {
        if(this.value === 'visa') {
            visaDetails.style.display = 'block';
        } else {
            visaDetails.style.display = 'none';
        }
    });
</script>
@endsection
