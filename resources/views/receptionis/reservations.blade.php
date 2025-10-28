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

    .container-fluid {
        margin-top: 30px;
    }

    .card {
        background: rgba(0, 0, 0, 0.65);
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
        padding: 1.5rem;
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

    /* Buttons with header color */
    .btn-primary {
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        background-color: rgba(0, 123, 255, 0.8); /* لون الهيدر */
        border: none;
        color: #fff;
    }

    .btn-primary:hover {
        background-color: rgba(0, 123, 255, 1);
        box-shadow: 0 4px 15px rgba(0,123,255,0.5);
    }

    .btn-danger {
        border-radius: 10px;
        font-weight: 600;
        background-color: rgba(220, 53, 69, 0.8);
        border: none;
        color: #fff;
        transition: all 0.3s ease;
    }

    .btn-danger:hover {
        background-color: rgba(220, 53, 69, 1);
        box-shadow: 0 4px 15px rgba(220,53,69,0.5);
    }

    .btn-secondary {
        border-radius: 10px;
        font-weight: 600;
        background-color: rgba(108, 117, 125, 0.7);
        border: none;
        color: #fff;
    }

    .btn-secondary:hover {
        background-color: rgba(108, 117, 125, 1);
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

<div class="container-fluid px-3">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h2>Transaction List</h2>
                </div>
                <div class="card-body">
                    <table id="transaction" class="table display">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Customer Name</th>
                                <th>Phone Number</th>
                                <th>Room Type</th>
                                <th>Quantity</th>
                                <th>Check-In / Check-Out</th>
                                <th>Booking Date</th>
                                <th>Price Per Night</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($datas as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->user->name }}</td>
                                    <td>{{ $item->user->phone }}</td>
                                    <td>{{ $item->room->roomType->name }}</td>
                                    <td>{{ $item->many_room }}</td>
                                    <td>{{ $item->check_in . ' - ' . $item->check_out}}</td>
                                    <td>{{ $item->created_at->diffForHumans() }}</td>
                                    <td>@currency($item->room->roomType->price)</td>
                                    <td>@currency($item->payment->price)</td>
                                    <td>{{ Str::ucfirst($item->status) }}</td>
                                    <td>
                                        @if ($item->status == 'canceled')
                                            Transaction Canceled
                                        @elseif ($item->status == 'failed')
                                            Transaction Failed
                                        @elseif ($item->status == 'process')
                                            <a class="btn btn-sm btn-primary" data-toggle="modal" data-target="#{{ 'proof'.$item->id }}">Proof</a>

                                            {{-- Modal Proof --}}
                                            <div class="modal fade" id="{{ 'proof'.$item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Proof Image</h4>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            <img width="400px" src="{{ asset('images/bukti/'.$item->payment->bukti) }}" alt="Proof">
                                                        </div>
                                                        <div class="modal-footer">
                                                            <a onclick="return confirm('Change the status to Verified?')" class="btn btn-sm btn-primary" href="{{ route('receptionis.toverified', $item->id) }}">Verified</a>
                                                            <a onclick="return confirm('Change the status to Rejected?')" class="btn btn-sm btn-danger" href="{{ route('receptionis.torejected', $item->id) }}">Reject</a>
                                                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif ($item->status == 'verified')
                                            Transaction Success
                                        @elseif ($item->status == 'rejected')
                                            Rejected
                                        @elseif ($item->status == 'waiting for payment')
                                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="{{ '#uploadProof'.$item->id }}">Upload Proof</button>
                                        @elseif ($item->status == 'checked in')
                                            Checked In on {{ $item->updated_at }}
                                        @elseif ($item->status == 'checked out')
                                            Checked Out on {{ $item->updated_at }}
                                        @endif

                                        {{-- Modal Upload Proof --}}
                                        <div class="modal fade" id="{{ 'uploadProof'.$item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Upload Your Payment Proof</h5>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <form action="{{ route('receptionis.upload.proof') }}" method="post" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="payment_id" value="{{ $item->id }}">
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label for="foto">Proof Image</label>
                                                                <input id="foto" name="foto" type="file" class="form-control @error('foto') is-invalid @enderror" required>
                                                                @error('foto')
                                                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-sm btn-primary">Send</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="{{ asset('js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('js/jszip.min.js') }}"></script>
<script src="{{ asset('js/pdfmake.min.js') }}"></script>
<script src="{{ asset('js/vfs_fonts.js') }}"></script>
<script src="{{ asset('js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('js/buttons.print.min.js') }}"></script>
<script>
    $(function() {
        $("#transaction").DataTable({
            responsive: true,
            paging: false,
            dom: 'Bfrtip',
            buttons: ["copy", "csv", "excel", "pdf", "print"]
        });
    });
</script>
@endsection
