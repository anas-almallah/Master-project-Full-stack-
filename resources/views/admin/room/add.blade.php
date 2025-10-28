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

    /* Inputs, selects, and textareas sharp */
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
</style>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Add New Room</h3>
        <div class="card-tools">
            {{-- Optional tools --}}
        </div>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.room.store') }}" method="post">
            @csrf
            <div class="row">
                <!-- Room Type -->
                <div class="col-md-6 mb-3">
                    <label for="type_id" class="form-label">Room Type</label>
                    <select name="type_id" id="type_id"
                            class="form-control @error('type_id') is-invalid @enderror"
                            required autocomplete="type_id" autofocus>
                        <option value="" disabled {{ old('type_id') ? '' : 'selected' }}>Select Type of Room...</option>
                        @foreach ($typeRooms as $type)
                            <option value="{{ $type->id }}" {{ old('type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('type_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Room Number -->
                <div class="col-md-6 mb-3">
                    <label for="number" class="form-label">Room Number</label>
                    <input id="number" name="number" type="text"
                           class="form-control @error('number') is-invalid @enderror"
                           value="{{ old('number') }}" placeholder="Enter room number"
                           required autocomplete="number" autofocus>
                    @error('number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-success px-4">Post</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Empty for now, included for consistency
    });
</script>
@endsection
