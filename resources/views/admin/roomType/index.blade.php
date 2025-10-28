@extends('layouts.adminlte')

@section('css')
<style>
    .card { border-radius: 0; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    #roomTypeList th, #roomTypeList td { vertical-align: middle; padding: 12px; }
    .btn-warning { background-color: #ff9800; border-color: #ff9800; color: #fff; padding: 4px 12px; margin-right: 5px; border-radius: 0; }
    .btn-warning:hover { background-color: #e68900; border-color: #e68900; }
    .btn-danger { background-color: #f44336; border-color: #f44336; color: #fff; padding: 4px 12px; margin-right: 5px; border-radius: 0; }
    .btn-danger:hover { background-color: #d32f2f; border-color: #d32f2f; }
    .btn-add { background-color: #28a745; border-color: #28a745; color: #fff; margin-left: 10px; border-radius: 0; padding: 6px 16px; }
    .btn-add:hover { background-color: #218838; border-color: #1e7e34; }
    #roomTypeList img { border-radius: 0; object-fit: cover; }
    #roomTypeList thead { background-color: #f4f6f9; }
    .dt-buttons .btn { margin-right: 5px; border-radius: 0; }
</style>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
        <h3 class="card-title mb-0">Room Type List</h3>
    </div>

    <div class="card-body">
        <table id="roomTypeList" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Information</th>
                    <th>Photo</th>
                    <th>Price</th>
                    <th>Facilities</th>
                    <th>Capacity</th>
                    <th>Bed</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($datas as $dt)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $dt->name }}</td>
                        <td>{{ $dt->information }}</td>
                        <td>
                            <img src="{{ asset('images/tipekamar/'.$dt->foto) }}" width="100px" height="70px" alt="">
                        </td>
                        <td>{{ $dt->price }}</td>
                        <td>{{ $dt->facilities }}</td>
                        <td>{{ $dt->capacity }}</td>
                        <td>{{ $dt->bed }}</td>
                        <td>
                            <div class="d-flex">
                                <a href="{{ route('admin.roomtype.edit', $dt->id) }}" class="btn btn-warning btn-sm mr-1">Edit</a>
                                <button class="btn btn-danger btn-sm delete-roomtype" data-id="{{ $dt->id }}">Delete</button>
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
        var table = $("#roomTypeList").DataTable({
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
                    action: function ( e, dt, node, config ) {
                        window.location.href = "{{ route('admin.roomtype.create') }}";
                    }
                }
            ]
        });
        table.buttons().container().appendTo('#roomTypeList_wrapper .col-md-6:eq(0)');

        $('.delete-roomtype').click(function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "This room type will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f44336',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/admin/roomtype/delete/' + id;
                }
            });
        });
    });
</script>
@endsection
