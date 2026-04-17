@php
    $isEdit = $college->exists;
    $selectedStatus = old('status', $college->status ?: \App\Models\College::STATUS_ACTIVE);
    $oldCourses = old('courses', $courses);
@endphp

<div class="row g-4">
    <div class="col-md-6">
        <label for="name" class="form-label">College Name</label>
        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $college->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="website" class="form-label">Website</label>
        <input type="url" id="website" name="website" class="form-control @error('website') is-invalid @enderror" value="{{ old('website', $college->website) }}">
        @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $college->phone) }}">
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $college->email) }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="city" class="form-label">City</label>
        <input type="text" id="city" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city', $college->city ?: 'Patna') }}">
        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="state" class="form-label">State</label>
        <input type="text" id="state" name="state" class="form-control @error('state') is-invalid @enderror" value="{{ old('state', $college->state ?: 'Bihar') }}">
        @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Status</label>
        <div class="border rounded-3 p-3 @error('status') border-danger @enderror">
            <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="status" id="college_status_active" value="{{ \App\Models\College::STATUS_ACTIVE }}" {{ $selectedStatus === \App\Models\College::STATUS_ACTIVE ? 'checked' : '' }}>
                <label class="form-check-label" for="college_status_active">Active</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="status" id="college_status_inactive" value="{{ \App\Models\College::STATUS_INACTIVE }}" {{ $selectedStatus === \App\Models\College::STATUS_INACTIVE ? 'checked' : '' }}>
                <label class="form-check-label" for="college_status_inactive">Inactive</label>
            </div>
        </div>
        @error('status')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="image" class="form-label">College Image @if($isEdit)<span class="text-muted">(Leave blank to keep current)</span>@endif</label>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,.gif,image/*" class="form-control @error('image') is-invalid @enderror" @if(!$isEdit) required @endif>
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if($isEdit && $college->image)
            <div class="mt-3"><img src="{{ asset($college->image) }}" alt="{{ $college->name }}" class="img-thumbnail" style="max-width: 140px;"></div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="logo" class="form-label">College Logo @if($isEdit)<span class="text-muted">(Leave blank to keep current)</span>@endif</label>
        <input type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp,.gif,image/*" class="form-control @error('logo') is-invalid @enderror">
        @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if($isEdit && $college->logo)
            <div class="mt-3"><img src="{{ asset($college->logo) }}" alt="{{ $college->name }}" class="img-thumbnail" style="max-width: 140px;"></div>
        @endif
    </div>

    <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <textarea id="address" name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $college->address) }}</textarea>
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $college->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <label class="form-label mb-1">Courses</label>
                <div class="small text-muted">Add multiple courses with fees and duration.</div>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm" id="add-course-row">Add Course</button>
        </div>

        <div id="course-rows" class="d-grid gap-3">
            @foreach ($oldCourses as $index => $course)
                <div class="border rounded-4 p-3 course-row">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label">Course Name</label>
                            <input type="text" name="courses[{{ $index }}][course_name]" class="form-control @error('courses.' . $index . '.course_name') is-invalid @enderror" value="{{ $course['course_name'] ?? '' }}" required>
                            @error('courses.' . $index . '.course_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Fees</label>
                            <input type="number" min="0" step="0.01" name="courses[{{ $index }}][fees]" class="form-control @error('courses.' . $index . '.fees') is-invalid @enderror" value="{{ $course['fees'] ?? '' }}">
                            @error('courses.' . $index . '.fees')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Duration</label>
                            <input type="text" name="courses[{{ $index }}][duration]" class="form-control @error('courses.' . $index . '.duration') is-invalid @enderror" value="{{ $course['duration'] ?? '' }}" placeholder="3 Years">
                            @error('courses.' . $index . '.duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-outline-danger w-100 remove-course-row">X</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="d-flex flex-column flex-sm-row gap-3 mt-4">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('colleges.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>

<template id="course-row-template">
    <div class="border rounded-4 p-3 course-row">
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label">Course Name</label>
                <input type="text" name="courses[__INDEX__][course_name]" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Fees</label>
                <input type="number" min="0" step="0.01" name="courses[__INDEX__][fees]" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Duration</label>
                <input type="text" name="courses[__INDEX__][duration]" class="form-control" placeholder="3 Years">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-outline-danger w-100 remove-course-row">X</button>
            </div>
        </div>
    </div>
</template>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var courseRows = document.getElementById('course-rows');
        var addCourseRowButton = document.getElementById('add-course-row');
        var template = document.getElementById('course-row-template');

        if (!courseRows || !addCourseRowButton || !template) {
            return;
        }

        var getNextIndex = function () {
            return courseRows.querySelectorAll('.course-row').length;
        };

        addCourseRowButton.addEventListener('click', function () {
            var html = template.innerHTML.replace(/__INDEX__/g, getNextIndex());
            courseRows.insertAdjacentHTML('beforeend', html);
        });

        courseRows.addEventListener('click', function (event) {
            if (!event.target.classList.contains('remove-course-row')) {
                return;
            }

            if (courseRows.querySelectorAll('.course-row').length === 1) {
                return;
            }

            event.target.closest('.course-row').remove();
        });
    });
</script>
