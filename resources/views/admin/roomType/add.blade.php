@extends('layouts.adminlte')

@section('css')
<style>
    .card, .card-header, .card-body,
    .btn, .btn-primary, .btn-success,
    .form-control, .input-group, .form-check-input, textarea,
    .badge, .border.rounded {
        border-radius: 0 !important;
    }
</style>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Add New Room Type</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.roomtype.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Room Name</label>
                <input id="name" name="name" type="text"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="Enter room name" required autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Facilities</label>
                <div class="border rounded p-2 mb-2" style="max-height: 200px; overflow-y: auto;">
                    @foreach ($roomFacilities as $item)
                        <div class="form-check">
                            <input class="form-check-input facility-checkbox" type="checkbox" 
                                   name="facilities[]" value="{{ $item->id }}" id="facility_{{$item->id}}">
                            <label class="form-check-label" for="facility_{{$item->id}}">
                                {{ $item->facility_name }}
                            </label>
                        </div>
                    @endforeach
                </div>
                <div id="selectedFacilities" class="mb-2" style="min-height: 40px;"></div>
                @error('facilities')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="price" class="form-label">Price</label>
                    <input id="price" name="price" type="text"
                           class="form-control @error('price') is-invalid @enderror"
                           value="{{ old('price') }}" placeholder="Enter room price" required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="foto" class="form-label">Photos (up to 5)</label>
                    <div class="input-group mb-1">
                        <input type="file" class="form-control d-none" id="foto" name="foto[]" multiple>
                        <button type="button" class="btn btn-primary" id="btnBrowse">Choose Files</button>
                        <input type="text" class="form-control" id="fileName" placeholder="No files chosen" readonly>
                    </div>
                    @error('foto')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="Capacity" class="form-label">Capacity</label>
                    <input id="Capacity" name="Capacity" type="text"
                           class="form-control @error('Capacity') is-invalid @enderror"
                           value="{{ old('Capacity') }}" placeholder="e.g., 4 Persons" required>
                    @error('Capacity')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="Bed" class="form-label">Bed Type</label>
                    <input id="Bed" name="Bed" type="text"
                           class="form-control @error('Bed') is-invalid @enderror"
                           value="{{ old('Bed') }}" placeholder="e.g., Double Bed" required>
                    @error('Bed')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="information" class="form-label">Room Information</label>
                <textarea name="information" id="information" rows="4"
                          class="form-control @error('information') is-invalid @enderror"
                          placeholder="Enter room details" required>{{ old('information') }}</textarea>
                @error('information')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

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
    const checkboxes = document.querySelectorAll('.facility-checkbox');
    const selectedDiv = document.getElementById('selectedFacilities');

    const facilityMap = {
        @foreach($roomFacilities as $item)
            {{ $item->id }}: "{{ $item->facility_name }}",
        @endforeach
    };

    function updateSelected() {
        selectedDiv.innerHTML = '';
        checkboxes.forEach(cb => {
            if(cb.checked) {
                const span = document.createElement('span');
                span.className = 'badge bg-primary text-white me-3 mb-2 px-3 py-2 fs-6 mr-1';
                span.textContent = facilityMap[cb.value];
                selectedDiv.appendChild(span);
            }
        });
    }

    checkboxes.forEach(cb => cb.addEventListener('change', updateSelected));
    updateSelected();

    const fileInput = document.getElementById('foto');
    const btnBrowse = document.getElementById('btnBrowse');
    const fileNameInput = document.getElementById('fileName');

    btnBrowse.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', function() {
        const files = Array.from(fileInput.files).slice(0,5);
        const dt = new DataTransfer();
        files.forEach(f => dt.items.add(f));
        fileInput.files = dt.files;
        fileNameInput.value = files.map(f => f.name).join(', ') || 'No files chosen';
    });
});
</script>
@endsection
