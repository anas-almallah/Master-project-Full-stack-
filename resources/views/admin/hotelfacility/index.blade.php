@extends('layouts.adminlte')

@section('css')
<style>
    /* Card shadow and sharp edges */
    .card {
        border-radius: 0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    /* Table styling */
    #facilityList th, #facilityList td {
        vertical-align: middle;
        padding: 12px;
    }

    /* Buttons styling */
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

    /* Table header */
    #facilityList thead {
        background-color: #f4f6f9;
    }

    /* Spacing for DataTables buttons */
    .dt-buttons .btn {
        margin-right: 5px;
        border-radius: 0;
    }
</style>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
        <h3 class="card-title mb-0">Hotel Facility List</h3>
    </div>
    <div class="card-body">
        <table id="facilityList" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Facility Name</th>
                    <th>Facility Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($datas as $dt)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $dt->facility_name }}</td>
                        <td>{{ $dt->detail }}</td>
                        <td>
                            <div class="d-flex">
                                <a href="{{ route('admin.hotelfacility.edit', $dt->id) }}" class="btn btn-warning btn-sm mr-1">Edit</a>
                                <button class="btn btn-danger btn-sm delete-facility" data-id="{{ $dt->id }}">Delete</button>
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
        // DataTables initialization
        var table = $("#facilityList").DataTable({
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
                        window.location.href = "{{ route('admin.hotelfacility.create') }}";
                    }
                }
            ]
        });
        table.buttons().container().appendTo('#facilityList_wrapper .col-md-6:eq(0)');

        // SweetAlert2 Delete
        $('.delete-facility').click(function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f44336',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Use the route helper to generate the correct URL
                    window.location.href = "{{ url('admin/hotelfacility/delete') }}/" + id;
                }
            });
        });
    });
</script>
@endsection
