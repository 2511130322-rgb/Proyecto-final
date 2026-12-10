@csrf
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Nombre *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $table->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Capacidad *</label>
        <input type="number" min="1" max="50" name="capacity" class="form-control @error('capacity') is-invalid @enderror" value="{{ old('capacity', $table->capacity) }}" required>
        @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Ubicación</label>
        <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $table->location) }}" placeholder="Salón, terraza, VIP...">
        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Estado *</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $table->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $table->is_active))>
            <label class="form-check-label" for="is_active">Mesa activa</label>
        </div>
    </div>
    <div class="col-12">
        <label class="form-label">Notas</label>
        <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $table->notes) }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-brand"><i class="bi bi-save me-1"></i>{{ $submitLabel }}</button>
    <a href="{{ route('admin.tables.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
