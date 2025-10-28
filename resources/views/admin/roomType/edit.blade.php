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
        <h3 class="card-title mb-0">Edit Room Type</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.roomtype.update', $data->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('patch')

            <div class="mb-3">
                <label for="name" class="form-label">Room Name</label>
                <input id="name" name="name" type="text"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $data->name) }}" placeholder="Enter room name" required autofocus>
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
                                name="facilities[]" value="{{ $item->id }}"
                                id="facility_{{ $item->id }}"
                                {{ in_array($item->id, old('facilities', $data->facilities ?? [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="facility_{{ $item->id }}">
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
                           value="{{ old('price', $data->price) }}" placeholder="Enter room price" required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Photos</label>
                    @for($i=1; $i<=5; $i++)
                        @php $fotoField = $i === 1 ? 'foto' : 'foto'.$i; @endphp
                        <div class="input-group mb-2">
                            <input type="file" class="form-control d-none" id="{{ $fotoField }}" name="{{ $fotoField }}">
                            <button type="button" class="btn btn-primary" onclick="document.getElementById('{{ $fotoField }}').click()">Choose File</button>
                            <input type="text" class="form-control" id="{{ $fotoField }}_name" value="{{ $data->$fotoField }}" readonly>
                        </div>
                        @if($data->$fotoField)
                            <img src="{{ asset('images/tipekamar/'.$data->$fotoField) }}" width="100px" class="mb-2" alt="Room Image">
                        @endif
                    @endfor
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="capacity" class="form-label">Capacity</label>
                    <input id="capacity" name="capacity" type="text"
                           class="form-control @error('capacity') is-invalid @enderror"
                           value="{{ old('capacity', $data->capacity) }}" placeholder="e.g., 4 Persons" required>
                    @error('capacity')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="bed" class="form-label">Bed Type</label>
                    <input id="bed" name="bed" type="text"
                           class="form-control @error('bed') is-invalid @enderror"
                           value="{{ old('bed', $data->bed) }}" placeholder="e.g., Double bed" required>
                    @error('bed')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="information" class="form-label">Room Information</label>
                <textarea name="information" id="information" rows="4"
                          class="form-control @error('information') is-invalid @enderror"
                          placeholder="Enter room details" required>{{ old('information', $data->information) }}</textarea>
                @error('information')
                    <div class="text-danger mt-1">{{ $message }}</div>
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
    const checkboxes = document.querySelectorAll('.facility-checkbox');
    const selectedDiv = document.getElementById('selectedFacilities');

    function updateSelected() {
        selectedDiv.innerHTML = '';
        checkboxes.forEach(cb => {
            if(cb.checked) {
                const facilityName = cb.nextElementSibling.textContent;
                const span = document.createElement('span');
                span.className = 'badge bg-primary text-white me-2 mb-2 px-3 py-2 fs-6 mr-1';
                span.textContent = facilityName;
                selectedDiv.appendChild(span);
            }
        });
    }

    checkboxes.forEach(cb => cb.addEventListener('change', updateSelected));
    updateSelected();

    for(let i=1; i<=5; i++){
        let fotoField = i===1 ? 'foto' : 'foto'+i;
        let fileInput = document.getElementById(fotoField);
        let fileNameInput = document.getElementById(fotoField+'_name');

        fileInput.addEventListener('change', function() {
            if(fileInput.files.length > 0){
                fileNameInput.value = fileInput.files[0].name;
            } else {
                fileNameInput.value = "{{ $data->$fotoField }}";
            }
        });
    }
});
</script>
@endsection
