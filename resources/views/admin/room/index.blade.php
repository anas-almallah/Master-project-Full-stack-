@extends('layouts.adminlte')

@section('css')
<style>
    .card {
        border-radius: 0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    #roomlist th, #roomlist td {
        vertical-align: middle;
        padding: 12px;
    }

    .btn-warning {
        background-color: #ff9800;
        border-color: #ff9800;
        color: #fff;
        padding: 4px 12px;
        margin-right: 5px;
        border-radius: 0;
    }
    .btn-warning:hover {
        background-color: #e68900;
        border-color: #e68900;
    }

    .btn-danger {
        background-color: #f44336;
        border-color: #f44336;
        color: #fff;
        padding: 4px 12px;
        margin-right: 5px;
        border-radius: 0;
    }
    .btn-danger:hover {
        background-color: #d32f2f;
        border-color: #d32f2f;
    }

    .btn-add {
        background-color: #28a745;
        border-color: #28a745;
        color: #fff;
        margin-left: 10px;
        border-radius: 0;
        padding: 6px 16px;
    }
    .btn-add:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }

    #roomlist thead {
        background-color: #f4f6f9;
    }

    .dt-buttons .btn {
        margin-right: 5px;
        border-radius: 0;
    }
</style>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
        <h3 class="card-title mb-0">Room List</h3>
    </div>
    <div class="card-body">
        <table id="roomlist" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Room Type</th>
                    <th>Number</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($datas as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->roomType ? $data->roomType->name : '-' }}</td>
                        <td>{{ $data->number }}</td>
                        <td>
                            @if ($data->status == 'available')
                                Available
                            @elseif ($data->status == 'occupied')
                                Occupied
                            @elseif ($data->status == 'reserved')
                                Reserved
                            @elseif ($data->status == 'out of service')
                                Out of Service
                            @endif
                        </td>
                        <td>
                            <div class="d-flex">
                                <a href="{{ route('admin.room.edit', $data->id) }}" class="btn btn-warning btn-sm mr-1">Edit</a>
                                <a href="javascript:void(0);" data-id="{{ $data->id }}" class="btn btn-danger btn-sm delete-room">Delete</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(function() {
        var table = $("#roomlist").DataTable({
            "responsive": true,
            "paging": false,
            "buttons": [
                { extend: 'copy', className: 'btn btn-light me-2' },
                { extend: 'csv', className: 'btn btn-light me-2' },
                { extend: 'excel', className: 'btn btn-light me-2' },
                { extend: 'pdf', className: 'btn btn-light me-2' },
                { extend: 'print', className: 'btn btn-light me-2' },
                {
                    text: 'Add New',
                    className: 'btn btn-success me-2',
                    action: function (e, dt, node, config) {
                        window.location.href = "{{ route('admin.room.create') }}";
                    }
                }
            ]
        });

        table.buttons().container().appendTo('#roomlist_wrapper .col-md-6:eq(0)');

        $('.delete-room').click(function() {
            var roomId = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                cancelButtonText: 'Cancel',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/admin/room/delete/' + roomId;
                }
            })
        });
    });
</script>
@endsection
