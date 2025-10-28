@extends('layouts.template')
@section('content')
<section class="accommodation_area section_gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Main Room Image -->
                <div class="text-center mb-3">
                    <img id="mainImage" src="{{ asset('images/tipekamar/' . $data->foto) }}"
                        class="img-fluid"
                        style="max-height: 500px; width: 100%; border-radius: 10px; object-fit: cover;"
                        alt="Room Image">
                </div>

                <!-- Thumbnail Images -->
                <div class="d-flex justify-content-start mb-4 flex-wrap" style="gap: 12px;">
                    @php
                        $images = [$data->foto, $data->foto2, $data->foto3, $data->foto4, $data->foto5];
                    @endphp
                    @foreach($images as $img)
                        @if($img)
                            <img src="{{ asset('images/tipekamar/' . $img) }}"
                                class="thumb-image"
                                style="width: 130px; height: 130px; cursor:pointer; border-radius: 10px; object-fit: cover;">
                        @endif
                    @endforeach
                </div>

                <!-- Room Details Card -->
                <div class="card shadow-sm mb-4" style="border: none;">
                    <h4 class="p-3">Room Details</h4>
                    <div class="card-body" style="line-height: 1.8;">
                        <p class="mb-2"><strong>Room Type:</strong> {{ $data->name }}</p>
                        <p class="mb-2"><strong>Description:</strong><br>
                            <span class="ml-4 d-block">{{ $data->information }}</span>
                        </p>
                        <p class="mb-2"><strong>Bed Type & Capacity:</strong> {{ $data->bed }} – {{ $data->capacity }} Persons</p>
                        <p class="mb-2"><strong>Facilities:</strong></p>
                        <ul class="list-unstyled ml-3 mt-2 d-flex flex-wrap" style="gap: 12px;">
                            @foreach ($data->facility_names as $facility)
                                <li class="d-flex align-items-center" style="background-color: #f8f9fa; border-radius: 5px; padding: 10px 20px;">
                                    <span style="font-size: 0.9rem;">{{ $facility }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <p class="mb-2 mt-3"><strong>Price per Night:</strong> {{ number_format($data->price, 2) }} JOD / night</p>
                    </div>
                </div>

                <!-- Room Availability Table -->
                @php
                    $rooms = \App\Models\Room::where('type_id', $data->id)->get();
                @endphp
                <div class="card mt-3">
                    <div class="card-body">
                        <h5>Available Rooms</h5>
                        @if($rooms->where('status','available')->count() > 0)
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Room Number</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rooms as $room)
                                        <tr>
                                            <td>{{ $room->number }}</td>
                                            <td>
                                                @if($room->status == 'available')
                                                    <span class="text-success">Available</span>
                                                @else
                                                    <span class="text-danger">Occupied</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($room->status == 'available')
                                                    <button type="button" class="btn btn-success btn-sm bookNowBtn"
                                                        data-type="{{ $data->id }}"
                                                        data-roomid="{{ $room->id }}"
                                                        data-roomnumber="{{ $room->number }}">
                                                        Book Now
                                                    </button>
                                                @else
                                                    <span class="text-muted">Not Available</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-danger">No rooms of this type are currently available.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Booking Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form id="bookingForm" action="{{ route('booking.submit') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Hidden Inputs -->
                <input type="hidden" name="type_id" id="modalTypeId">
                <input type="hidden" name="room_id" id="modalRoomId">
                <input type="hidden" name="room_number" id="modalRoomNumber">
                <input type="hidden" name="price_per_night" value="{{ $data->price }}">
                <input type="hidden" name="nights" id="modalNights" value="0">
                <input type="hidden" name="total_price" id="modalTotalPrice" value="0">

                <div class="modal-header" style="background-color: #04091e; color: #ffffff;">
                    <h5 class="modal-title" id="bookingModalLabel">Book Room</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" style="background-color: #f8f9fa;">
                    <!-- Selected Room Info -->
                    <div class="card mb-3 shadow-sm border-0">
                        <div class="card-header" style="background-color: #04091e; color: #ffffff;">
                            Selected Room
                        </div>
                        <div class="card-body">
                            <p class="mb-2"><strong>Room Type:</strong> <span id="modalRoomType">{{ $data->name }}</span></p>
                            <p class="mb-2"><strong>Room Number:</strong> <span id="modalRoomNumberDisplay" style="color: #04091e; font-weight: bold;">-</span></p>
                            <p class="mb-0"><strong>Price per Night:</strong> {{ number_format($data->price, 2) }} JOD</p>
                        </div>
                    </div>

                    <!-- Guest Info -->
                    <div class="card mb-3 shadow-sm border-0">
                        <div class="card-header" style="background-color: #04091e; color: #ffffff;">
                            Guest Information
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4"><label>First Name</label><input type="text" name="first_name" class="form-control" required></div>
                                <div class="col-md-4"><label>Second Name</label><input type="text" name="second_name" class="form-control" required></div>
                                <div class="col-md-4"><label>Last Name</label><input type="text" name="last_name" class="form-control" required></div>
                                <div class="col-md-6"><label>Phone</label><input type="text" name="phone" class="form-control" required></div>
                                <div class="col-md-6"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                                <div class="col-md-6">
                                    <label>ID Photo</label>
                                    <input type="file" name="id_photo" class="form-control" accept="image/*" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Details -->
                    <div class="card mb-3 shadow-sm border-0">
                        <div class="card-header" style="background-color: #04091e; color: #ffffff;">Booking Details</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label>Check-In</label>
                                    <input type="date" name="check_in" class="form-control" required min="{{ date('Y-m-d') }}">
                                </div>
                                <div class="col-md-3">
                                    <label>Check-Out</label>
                                    <input type="date" name="check_out" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label>Payment Method</label>
                                    <select name="payment_method" class="form-select" required>
                                        <option value="cod">Pay on Arrival</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <p>Total Price: <strong id="totalPrice">0 JOD</strong></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer" style="background-color: #04091e;">
                    <button type="button" class="btn btn-danger rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Submit Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    console.log('Booking script loaded successfully.');

    const pricePerNight = {{ $data->price }};
    const checkInInput = document.querySelector('input[name="check_in"]');
    const checkOutInput = document.querySelector('input[name="check_out"]');
    const totalPriceEl = document.getElementById('totalPrice');
    const nightsInput = document.getElementById('modalNights');
    const totalInput = document.getElementById('modalTotalPrice');

    // تبديل الصور
    document.querySelectorAll('.thumb-image').forEach(img => {
        img.addEventListener('click', function(){
            const main = document.getElementById('mainImage');
            const temp = main.src;
            main.src = this.src;
            this.src = temp;
        });
    });

    // فتح المودال
    document.querySelectorAll('.bookNowBtn').forEach(btn => {
        btn.addEventListener('click', function(){
            const typeId = this.dataset.type;
            const roomId = this.dataset.roomid;
            const roomNumber = this.dataset.roomnumber;

            document.getElementById('modalTypeId').value = typeId;
            document.getElementById('modalRoomId').value = roomId;
            document.getElementById('modalRoomNumber').value = roomNumber;
            document.getElementById('modalRoomNumberDisplay').textContent = roomNumber;
            totalPriceEl.textContent = '0 JOD';
            nightsInput.value = 0;
            totalInput.value = 0;

            // إعادة تعيين التواريخ
            checkInInput.value = '';
            checkOutInput.value = '';

            const modal = new bootstrap.Modal(document.getElementById('bookingModal'));
            modal.show();
        });
    });

    // حساب السعر الإجمالي
    function updateTotalPrice() {
        const checkInVal = checkInInput.value;
        const checkOutVal = checkOutInput.value;

        if (!checkInVal || !checkOutVal) {
            totalPriceEl.textContent = '0 JOD';
            nightsInput.value = 0;
            totalInput.value = 0;
            return;
        }

        const start = new Date(checkInVal);
        const end = new Date(checkOutVal);

        if (isNaN(start) || isNaN(end) || end <= start) {
            totalPriceEl.textContent = 'Invalid date';
            nightsInput.value = 0;
            totalInput.value = 0;
            return;
        }

        const nights = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
        const total = (nights * pricePerNight).toFixed(2);

        totalPriceEl.textContent = total + ' JOD';
        nightsInput.value = nights;
        totalInput.value = total;
    }

    checkInInput.addEventListener('change', updateTotalPrice);
    checkOutInput.addEventListener('change', updateTotalPrice);

    // منع التواريخ السابقة
    const today = new Date().toISOString().split('T')[0];
    checkInInput.setAttribute('min', today);

    checkOutInput.addEventListener('focus', function() {
        if (checkInInput.value) {
            const nextDay = new Date(checkInInput.value);
            nextDay.setDate(nextDay.getDate() + 1);
            checkOutInput.setAttribute('min', nextDay.toISOString().split('T')[0]);
        }
    });

    // إشعار النجاح
    @if(session('success'))
        Swal.fire({
            title: 'Booking Successful!',
            text: 'Your room has been booked. Redirecting to homepage...',
            icon: 'success',
            confirmButtonText: 'OK',
            timer: 3000,
            timerProgressBar: true,
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then(() => {
            window.location.href = "{{ route('home') }}";
        });
    @endif
});
</script>
@endsection