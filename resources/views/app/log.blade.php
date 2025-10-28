@extends('layouts.adminlte')

@section('css')
<style>
    /* Make all card, card-body, and card-header edges sharp */
    .card, .card-header, .card-body {
        border-radius: 0 !important;
    }

    /* Buttons sharp edges */
    .btn, .btn-primary, .btn-success {
        border-radius: 0 !important;
    }

    /* Inputs, selects, and textareas sharp (for consistency) */
    .form-control, .input-group, .form-check-input, select, textarea {
        border-radius: 0 !important;
    }

    /* Badges sharp (for consistency) */
    .badge {
        border-radius: 0 !important;
    }

    /* Container of facilities sharp (for consistency) */
    .border.rounded {
        border-radius: 0 !important;
    }

    /* Table sharp edges */
    .table {
        border-radius: 0 !important;
    }
</style>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Log Activities</h3>
        <div class="card-tools">
            <!-- Kept empty for consistency, can add tools if needed -->
        </div>
    </div>

    <div class="card-body">
        <table id="log" class="table table-bordered table-hover" style="width:100%">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>Log</th>
                    <th>Transaction ID</th>
                    <th>Executor ID</th>
                    <th>Date Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($datas as $item)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->log }}</td>
                        <td>{{ $item->transaction_id }}</td>
                        <td>{{ $item->executor_id }}</td>
                        <td>{{ $item->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('js')
<script src="{{ asset('js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('js/jszip.min.js') }}"></script>
<script src="{{ asset('js/pdfmake.min.js') }}"></script>
<script src="{{ asset('js/vfs_fonts.js') }}"></script>
<script src="{{ asset('js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('js/buttons.print.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $("#log").DataTable({
            responsive: true,
            paging: false,
            dom: 'Bfrtip',
            buttons: ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#log_wrapper .col-md-6:eq(0)');
    });
</script>
@endsection