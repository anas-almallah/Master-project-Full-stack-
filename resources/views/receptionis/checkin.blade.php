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
        color: #fff;
    }

    .container {
        margin-top: 30px;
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
        font-size: 1.3rem;
        font-weight: 600;
        text-align: center;
        color: #fff;
        padding: 0.8rem 1rem;
    }

    .card-body {
        padding: 1.8rem;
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
        background-color: #007bff;
        border: none;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        box-shadow: 0 4px 15px rgba(0,0,0,0.5);
    }

    .btn-danger {
        border-radius: 8px;
        font-weight: 600;
        background-color: #dc3545;
        border: none;
    }

    .btn-danger:hover {
        background-color: #a71d2a;
    }

    .invalid-feedback {
        color: #ffcccc;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 10px;
        overflow: hidden;
        color: #fff;
        background: rgba(0,0,0,0.5);
    }

    .table th, .table td {
        padding: 12px 15px;
        text-align: center;
        color: #fff;
    }

    .table thead {
        background-color: rgba(0,123,255,0.3);
    }

    .table tbody tr:nth-child(even) {
        background-color: rgba(255,255,255,0.05);
    }

    .table tbody tr:hover {
        background-color: rgba(0,123,255,0.1);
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
            <h3>Check-In Customer</h3>
        </div>

        <div class="card-body">
            <form action="{{ route('receptionis.checkin.post') }}" method="post">
                @csrf
                <div class="form-group">
                    <label for="transaction_id">Transaction ID</label>
                    <input list="transactions" id="transaction_id" name="transaction_id" type="text" class="form-control @error('transaction_id') is-invalid @enderror" value="{{ old('transaction_id') }}" placeholder="Enter Transaction ID" required autocomplete="off">
                    <datalist id="transactions">
                        @foreach ($transactions as $item)
                            <option value="{{ $item->id }}">{{ $item->user->name }}</option>
                        @endforeach
                    </datalist>
                    @error('transaction_id')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group text-right mt-3">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Checked-In Customers</h3>
        </div>
        <div class="card-body">
            <table id="transaction" class="table display">
                <thead>
                    <tr>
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
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->user->name }}</td>
                            <td>{{ $item->room->roomType->name }}</td>
                            <td>{{ $item->roomNumber->number }}</td>
                            <td>{{ $item->many_room }}</td>
                            <td>{{ $item->check_in . ' - ' . $item->check_out }}</td>
                            <td>{{ $item->created_at->diffForHumans() }}</td>
                            <td>
                                <a href="{{ route('receptionis.checkout', $item->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Confirm checkout for {{ $item->user->name }}?')">Check Out</a>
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
            responsive: true,
            paging: false,
            buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#transaction_wrapper .col-md-6:eq(0)');
    });
</script>
@endsection
