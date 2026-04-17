@php
    $isEdit = $coaching->exists;
    $selectedStatus = old('status', $coaching->status ?: \App\Models\Coaching::STATUS_ACTIVE);
@endphp

<div class="row g-4">
    <div class="col-12">
        <div class="border rounded-4 p-3 p-lg-4 bg-light">
            <div class="fw-semibold text-uppercase small text-muted mb-3">Basic Information</div>
            <div class="row g-4">
    <div class="col-md-6">
        <label for="name" class="form-label">Coaching Name</label>
        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $coaching->name) }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="course_name" class="form-label">Course Name</label>
        <input type="text" id="course_name" name="course_name" class="form-control @error('course_name') is-invalid @enderror" value="{{ old('course_name', $coaching->course_name) }}">
        @error('course_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="established_year" class="form-label">Established Year</label>
        <input type="number" min="1900" max="2100" id="established_year" name="established_year" class="form-control @error('established_year') is-invalid @enderror" value="{{ old('established_year', $coaching->established_year) }}">
        @error('established_year')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $coaching->phone) }}">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $coaching->email) }}">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="border rounded-4 p-3 p-lg-4">
            <div class="fw-semibold text-uppercase small text-muted mb-3">Taxonomy and SEO</div>
            <div class="row g-4">
                <div class="col-md-4">
                    <label for="lowest_fees" class="form-label">Lowest Fees</label>
                    <input type="number" min="0" step="0.01" id="lowest_fees" name="lowest_fees" class="form-control @error('lowest_fees') is-invalid @enderror" value="{{ old('lowest_fees', $coaching->lowest_fees) }}">
                    @error('lowest_fees')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="highest_fees" class="form-label">Highest Fees</label>
                    <input type="number" min="0" step="0.01" id="highest_fees" name="highest_fees" class="form-control @error('highest_fees') is-invalid @enderror" value="{{ old('highest_fees', $coaching->highest_fees) }}">
                    @error('highest_fees')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="fees" class="form-label">Base Fees</label>
                    <input type="number" min="0" step="0.01" id="fees" name="fees" class="form-control @error('fees') is-invalid @enderror" value="{{ old('fees', $coaching->fees) }}">
                    @error('fees')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $coaching->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label for="short_description" class="form-label">Short Description</label>
                    <textarea id="short_description" name="short_description" rows="3" class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $coaching->short_description) }}</textarea>
                    @error('short_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="meta_title" class="form-label">Meta Title</label>
                    <input type="text" id="meta_title" name="meta_title" class="form-control @error('meta_title') is-invalid @enderror" value="{{ old('meta_title', $coaching->meta_title) }}">
                    @error('meta_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="meta_description" class="form-label">Meta Description</label>
                    <input type="text" id="meta_description" name="meta_description" class="form-control @error('meta_description') is-invalid @enderror" value="{{ old('meta_description', $coaching->meta_description) }}">
                    @error('meta_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="border rounded-4 p-3 p-lg-4">
            <div class="fw-semibold text-uppercase small text-muted mb-3">Media and Publishing</div>
            <div class="row g-4">
                <div class="col-md-4">
                    <label for="city" class="form-label">City</label>
                    <input type="text" id="city" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city', $coaching->city) }}">
                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="state" class="form-label">State</label>
                    <input type="text" id="state" name="state" class="form-control @error('state') is-invalid @enderror" value="{{ old('state', $coaching->state) }}">
                    @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="mode" class="form-label">Mode</label>
                    <select id="mode" name="mode" class="form-select @error('mode') is-invalid @enderror">
                        <option value="">Select mode</option>
                        <option value="offline" {{ old('mode', $coaching->mode) === 'offline' ? 'selected' : '' }}>Offline</option>
                        <option value="online" {{ old('mode', $coaching->mode) === 'online' ? 'selected' : '' }}>Online</option>
                        <option value="hybrid" {{ old('mode', $coaching->mode) === 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                    </select>
                    @error('mode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="address" class="form-label">Address</label>
                    <textarea id="address" name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $coaching->address) }}</textarea>
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <div class="border rounded-3 p-3 @error('status') border-danger @enderror">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="status" id="status_active" value="{{ \App\Models\Coaching::STATUS_ACTIVE }}" {{ $selectedStatus === \App\Models\Coaching::STATUS_ACTIVE ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_active">Active<span class="text-muted d-block small">Show this coaching in the active list.</span></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_inactive" value="{{ \App\Models\Coaching::STATUS_INACTIVE }}" {{ $selectedStatus === \App\Models\Coaching::STATUS_INACTIVE ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_inactive">Inactive<span class="text-muted d-block small">Keep this coaching saved but hidden from active use.</span></label>
                        </div>
                    </div>
                    @error('status')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="image" class="form-label">Image @if($isEdit)<span class="text-muted">(Leave blank to keep current image)</span>@endif</label>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,.gif,image/*" class="form-control @error('image') is-invalid @enderror" @if(!$isEdit) required @endif>
                    <div class="form-text">Allowed: JPG, JPEG, PNG, WEBP, GIF. Max size: 5 MB.</div>
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if ($isEdit && $coaching->image)<div class="mt-3"><img src="{{ asset($coaching->image) }}" alt="{{ $coaching->name }}" class="img-thumbnail" style="max-width: 140px;"></div>@endif
                </div>
                <div class="col-md-4">
                    <label for="featured_image" class="form-label">Featured Image</label>
                    <input type="file" id="featured_image" name="featured_image" accept=".jpg,.jpeg,.png,.webp,.gif,image/*" class="form-control @error('featured_image') is-invalid @enderror">
                    @error('featured_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if ($isEdit && $coaching->featured_image)<div class="small text-muted mt-2">Current: {{ $coaching->featured_image }}</div>@endif
                </div>
                <div class="col-md-4">
                    <label for="cover_image" class="form-label">Cover Image</label>
                    <input type="file" id="cover_image" name="cover_image" accept=".jpg,.jpeg,.png,.webp,.gif,image/*" class="form-control @error('cover_image') is-invalid @enderror">
                    @error('cover_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if ($isEdit && $coaching->cover_image)<div class="small text-muted mt-2">Current: {{ $coaching->cover_image }}</div>@endif
                </div>
                <div class="col-md-6">
                    <label for="website_url" class="form-label">Website URL</label>
                    <input type="url" id="website_url" name="website_url" class="form-control @error('website_url') is-invalid @enderror" value="{{ old('website_url', $coaching->website_url) }}">
                    @error('website_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="google_map_link" class="form-label">Google Map Link</label>
                    <input type="url" id="google_map_link" name="google_map_link" class="form-control @error('google_map_link') is-invalid @enderror" value="{{ old('google_map_link', $coaching->google_map_link) }}">
                    @error('google_map_link')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label for="sort_order" class="form-label">Sort Order</label>
                    <input type="number" min="0" id="sort_order" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $coaching->sort_order) }}">
                    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 d-flex align-items-end gap-4">
                    <div class="form-check"><input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $coaching->is_featured) ? 'checked' : '' }}><label class="form-check-label" for="is_featured">Featured</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" id="is_verified" name="is_verified" value="1" {{ old('is_verified', $coaching->is_verified) ? 'checked' : '' }}><label class="form-check-label" for="is_verified">Verified</label></div>
                </div>
                <div class="col-md-4">
                    <label for="brochure" class="form-label">Brochure (PDF)</label>
                    <input type="file" id="brochure" name="brochure" accept="application/pdf,.pdf" class="form-control @error('brochure') is-invalid @enderror">
                    @error('brochure')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if ($isEdit && $coaching->brochure)<div class="small text-muted mt-2">Current: {{ $coaching->brochure }}</div>@endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex flex-column flex-sm-row gap-3 mt-4">
    <button type="submit" class="btn btn-primary">
        {{ $submitLabel }}
    </button>
    <a href="{{ route('coachings.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
