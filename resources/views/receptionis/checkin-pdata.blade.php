@extends('layouts.app')
@section('content')
<style>
    body {
        background-image: url("{{ asset('images/tipekamar/bg2.jpg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        font-family: 'Source Sans Pro', sans-serif;
    }

    .container {
        color: #fff;
    }

    .card {
        background: rgba(0, 0, 0, 0.95);
        border-radius: 15px;
        border: none;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
        margin-bottom: 2rem;
    }

    .card-header {
        background: rgba(0, 123, 255, 0.15);
        border: none;
        border-radius: 15px 15px 0 0;
        color: #fff;
        font-size: 1.3rem;
        font-weight: 600;
        text-align: center;
    }

    .card-body {
        color: #fff;
    }

    label {
        font-weight: 600;
        color: #fff;
    }

    .form-control {
        border-radius: 10px;
        padding: 10px 15px;
        background-color: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.3);
        color: #fff;
    }

    .form-control::placeholder {
        color: rgba(255,255,255,0.7);
    }

    .btn-primary {
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        box-shadow: 0 4px 15px rgba(0,0,0,0.5);
    }

    .invalid-feedback {
        color: #ffcccc;
    }

    .alert {
        border-radius: 10px;
        font-weight: 600;
    }

    .table {
        color: #fff;
        border-radius: 10px;
        overflow: hidden;
    }

    .table th {
        background: rgba(0, 123, 255, 0.2);
        color: #fff;
    }

    .table-primary {
        background: rgba(0, 123, 255, 0.1) !important;
    }

    .btn-danger {
        border-radius: 10px;
        font-weight: 600;
    }

    .btn-danger:hover {
        background-color: #cc0000;
    }

    .dataTables_wrapper .dataTables_filter input {
        background: rgba(255,255,255,0.1);
        color: #fff;
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 8px;
        padding: 6px 10px;
    }

    .dataTables_wrapper .dataTables_filter label {
        color: #fff;
    }

    .form-radio-label {
        margin-left: 5px;
        color: #fff;
    }

    .form-radio-input {
        margin-right: 5px;
    }
</style>

<div class="container">
    <div class="card">
        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="card-header">
            <h3 class="card-title">Customer Check-In</h3>
        </div>

        <div class="card-body">
            <form action="{{ route('receptionis.checkin.pdata.post') }}" method="post">
                @csrf
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="transaction_id">Transaction ID</label>
                        <input list="transactions" id="transaction_id" name="transaction_id" type="text" class="form-control @error('transaction_id') is-invalid @enderror" value="{{ old('transaction_id') }}" required autocomplete="off" autofocus>
                        <datalist id="transactions">
                            @foreach ($transactions as $item)
                                <option value="{{ $item->id }}">{{ $item->user->name }}</option>
                            @endforeach
                        </datalist>
                        @error('transaction_id')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="name">Customer Name</label>
                        <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required autocomplete="name">
                        @error('name')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" id="address" rows="3" required>{{ old('address') }}</textarea>
                    @error('address')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="row">
                    <div class="form-group col-md-4">
                        <label>Gender</label>
                        <div class="form-radio ml-2">
                            <input class="form-radio-input" type="radio" name="gender" value="male" id="male">
                            <label class="form-radio-label" for="male">Male</label>
                        </div>
                        <div class="form-radio ml-2">
                            <input class="form-radio-input" type="radio" name="gender" value="female" id="female">
                            <label class="form-radio-label" for="female">Female</label>
                        </div>
                    </div>

                    <div class="form-group col-md-4">
                        <label for="job">Occupation</label>
                        <input id="job" name="job" type="text" class="form-control @error('job') is-invalid @enderror" value="{{ old('job') }}" required>
                        @error('job')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="birthdate">Birthdate</label>
                        <input id="birthdate" name="birthdate" type="date" class="form-control @error('birthdate') is-invalid @enderror" value="{{ old('birthdate') }}" required>
                        @error('birthdate')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary float-right mt-2">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">Checked-In Customers</h3>
        </div>
        <div class="card-body">
            <table id="transaction" class="table table-striped display w-100">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Customer Name</th>
                        <th>Room Type</th>
                        <th>Room Number</th>
                        <th>Quantity</th>
                        <th>Check-In / Check-Out</th>
                        <th>Booking Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datas as $item)
                        <tr class="text-center table-primary">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->customer->name }}</td>
                            <td>{{ $item->room->roomType->name }}</td>
                            <td>{{ $item->roomNumber->number }}</td>
                            <td>{{ $item->many_room }}</td>
                            <td>{{ $item->check_in . ' - ' . $item->check_out }}</td>
                            <td>{{ $item->created_at->diffForHumans() }}</td>
                            <td>
                                <a href="{{ route('receptionis.pdata.checkout', $item->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Confirm checkout for {{ $item->user->name }}?')">Check Out</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
    $(function() {
        $("#transaction").DataTable({
            "responsive": true,
            "paging": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#transaction_wrapper .col-md-6:eq(0)');
    });
</script>   
@endsection
