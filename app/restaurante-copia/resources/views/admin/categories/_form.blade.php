@csrf
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Nombre *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $category->is_active))>
            <label class="form-check-label" for="is_active">Categoría activa</label>
        </div>
    </div>
    <div class="col-12">
        <label class="form-label">Descripción</label>
        <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" placeholder="Describe la categoría...">{{ old('description', $category->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-brand"><i class="bi bi-save me-1"></i>{{ $submitLabel }}</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
