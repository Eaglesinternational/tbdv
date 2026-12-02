<div class="mb-3">
    <label class="form-label fw-semibold">Package Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $pkg->name ?? '') }}" placeholder="e.g. Family Bundle" required>
</div>
<div class="row g-3 mb-3">
    <div class="col-6">
        <label class="form-label fw-semibold">Min Students</label>
        <input type="number" name="min_students" class="form-control" min="2" max="10" value="{{ old('min_students', $pkg->min_students ?? 3) }}" required>
    </div>
    <div class="col-6">
        <label class="form-label fw-semibold">Max Students</label>
        <input type="number" name="max_students" class="form-control" min="2" max="10" value="{{ old('max_students', $pkg->max_students ?? 5) }}" required>
    </div>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Discount (%)</label>
    <input type="number" name="discount_percent" class="form-control" min="1" max="100" step="0.01" value="{{ old('discount_percent', $pkg->discount_percent ?? '') }}" placeholder="e.g. 15" required>
</div>
@isset($pkg)
<div class="form-check">
    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="pkgActive{{ $pkg->id }}" {{ $pkg->is_active ? 'checked' : '' }}>
    <label class="form-check-label" for="pkgActive{{ $pkg->id }}">Active</label>
</div>
@endisset
