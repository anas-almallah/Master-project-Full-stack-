@extends('layouts.adminlte')

@section('css')
<style>
    .card, .card-header, .card-body {
        border-radius: 0 !important;
    }

    .btn, .btn-primary, .btn-success {
        border-radius: 0 !important;
    }

    .form-control, .input-group, .form-check-input, select, textarea {
        border-radius: 0 !important;
    }

    .badge {
        border-radius: 0 !important;
    }

    .border.rounded {
        border-radius: 0 !important;
    }
</style>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Edit Room Facility</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.roomfacility.update', $data->id) }}" method="post">
            @csrf
            @method('patch')
            <div class="mb-3">
                <label for="facility_name" class="form-label">Facility Name</label>
                <input id="facility_name" name="facility_name" type="text"
                       class="form-control @error('facility_name') is-invalid @enderror"
                       value="{{ old('facility_name', $data->facility_name) }}"
                       placeholder="Enter facility name"
                       required autocomplete="facility_name" autofocus>
                @error('facility_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-success px-4">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
    });
</script>
@endsection
