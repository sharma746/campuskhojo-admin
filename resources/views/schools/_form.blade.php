@php
    $isEdit = $school->exists;
    $selectedStatus = old('status', $school->status ?: \App\Models\School::STATUS_ACTIVE);
@endphp

<div class="row g-4">
    <div class="col-md-6">
        <label for="name" class="form-label">School Name</label>
        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $school->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="website" class="form-label">Website</label>
        <input type="url" id="website" name="website" class="form-control @error('website') is-invalid @enderror" value="{{ old('website', $school->website) }}">
        @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $school->phone) }}">
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $school->email) }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="city" class="form-label">City</label>
        <input type="text" id="city" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city', $school->city ?: 'Patna') }}">
        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="state" class="form-label">State</label>
        <input type="text" id="state" name="state" class="form-control @error('state') is-invalid @enderror" value="{{ old('state', $school->state ?: 'Bihar') }}">
        @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Status</label>
        <div class="border rounded-3 p-3 @error('status') border-danger @enderror">
            <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="status" id="school_status_active" value="{{ \App\Models\School::STATUS_ACTIVE }}" {{ $selectedStatus === \App\Models\School::STATUS_ACTIVE ? 'checked' : '' }}>
                <label class="form-check-label" for="school_status_active">Active</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="status" id="school_status_inactive" value="{{ \App\Models\School::STATUS_INACTIVE }}" {{ $selectedStatus === \App\Models\School::STATUS_INACTIVE ? 'checked' : '' }}>
                <label class="form-check-label" for="school_status_inactive">Inactive</label>
            </div>
        </div>
        @error('status')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="board" class="form-label">Board</label>
        <input type="text" id="board" name="board" class="form-control @error('board') is-invalid @enderror" value="{{ old('board', $school->board) }}">
        @error('board')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="medium" class="form-label">Medium</label>
        <input type="text" id="medium" name="medium" class="form-control @error('medium') is-invalid @enderror" value="{{ old('medium', $school->medium) }}">
        @error('medium')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="school_type" class="form-label">School Type</label>
        <input type="text" id="school_type" name="school_type" class="form-control @error('school_type') is-invalid @enderror" value="{{ old('school_type', $school->school_type) }}">
        @error('school_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="image" class="form-label">School Image @if($isEdit)<span class="text-muted">(Leave blank to keep current)</span>@endif</label>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,.gif,image/*" class="form-control @error('image') is-invalid @enderror" @if(!$isEdit) required @endif>
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if($isEdit && $school->image)
            <div class="mt-3"><img src="{{ asset($school->image) }}" alt="{{ $school->name }}" class="img-thumbnail" style="max-width: 140px;"></div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="logo" class="form-label">School Logo @if($isEdit)<span class="text-muted">(Leave blank to keep current)</span>@endif</label>
        <input type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp,.gif,image/*" class="form-control @error('logo') is-invalid @enderror">
        @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if($isEdit && $school->logo)
            <div class="mt-3"><img src="{{ asset($school->logo) }}" alt="{{ $school->name }}" class="img-thumbnail" style="max-width: 140px;"></div>
        @endif
    </div>

    <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <textarea id="address" name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $school->address) }}</textarea>
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $school->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="d-flex flex-column flex-sm-row gap-3 mt-4">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('schools.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
