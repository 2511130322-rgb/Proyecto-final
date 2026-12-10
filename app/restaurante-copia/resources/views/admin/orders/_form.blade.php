@csrf
@if($errors->any())<div class="alert alert-danger">Revisa los campos del formulario.</div>@endif
<div class="row g-3 mb-4">
  <div class="col-md-4"><label class="form-label">Mesa</label><select name="restaurant_table_id" class="form-select @error('restaurant_table_id') is-invalid @enderror"><option value="">Sin mesa / para llevar</option>@foreach($tables as $table)<option value="{{ $table->id }}" @selected((string)old('restaurant_table_id',$order?->restaurant_table_id)===(string)$table->id)>{{ $table->name }} ({{ $table->capacity }} pers.) - {{ ucfirst($table->status) }}</option>@endforeach</select>@error('restaurant_table_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  <div class="col-md-4"><label class="form-label">Cliente</label><select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror"><option value="">Cliente ocasional</option>@foreach($customers as $customer)<option value="{{ $customer->id }}" @selected((string)old('customer_id',$order?->customer_id)===(string)$customer->id)>{{ $customer->name }}{{ $customer->phone ? ' - '.$customer->phone : '' }}</option>@endforeach</select>@error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  <div class="col-md-4"><label class="form-label">Notas del pedido</label><input type="text" name="notes" class="form-control @error('notes') is-invalid @enderror" value="{{ old('notes',$order?->notes) }}" placeholder="Ej. sin ají, servir rápido...">@error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
</div>

<div class="admin-card p-3 p-lg-4 border mb-3" style="box-shadow:none;">
  <div class="d-flex justify-content-between align-items-center gap-2 mb-3 flex-wrap"><div><h3 class="h6 mb-1">Detalle del pedido</h3><p class="small text-muted-soft mb-0">Agrega productos disponibles y cantidades.</p></div><button type="button" class="btn btn-outline-secondary btn-sm" id="addItemRow"><i class="bi bi-plus-lg me-1"></i>Agregar producto</button></div>
  @error('items')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
  <div class="table-responsive"><table class="table align-middle" id="orderItemsTable"><thead><tr><th style="min-width:280px;">Producto</th><th style="width:130px;">Cantidad</th><th>Nota</th><th style="width:140px;">Precio</th><th style="width:140px;">Subtotal</th><th style="width:70px;"></th></tr></thead><tbody id="orderItemsBody">
    @php $oldItems = old('items', $items ?? []); if (empty($oldItems)) $oldItems = [['product_id'=>'','quantity'=>1,'notes'=>'']]; @endphp
    @foreach($oldItems as $i => $item)
      <tr class="item-row">
        <td><select name="items[{{ $i }}][product_id]" class="form-select product-select" required><option value="">Selecciona...</option>@foreach($products as $product)<option value="{{ $product->id }}" data-price="{{ $product->price }}" @selected((string)($item['product_id'] ?? '')===(string)$product->id)>{{ $product->name }} ({{ $product->category?->name ?? 'Sin categoría' }})</option>@endforeach</select></td>
        <td><input type="number" min="1" max="100" name="items[{{ $i }}][quantity]" class="form-control qty-input" value="{{ $item['quantity'] ?? 1 }}" required></td>
        <td><input type="text" name="items[{{ $i }}][notes]" class="form-control" value="{{ $item['notes'] ?? '' }}" placeholder="Opcional"></td>
        <td class="price-cell text-muted-soft">S/ 0.00</td>
        <td class="subtotal-cell fw-semibold">S/ 0.00</td>
        <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-x-lg"></i></button></td>
      </tr>
    @endforeach
  </tbody></table></div>
  <div class="d-flex justify-content-end"><div class="border rounded-4 p-3 bg-white" style="min-width:260px;"><div class="d-flex justify-content-between mb-2"><span class="text-muted-soft">Subtotal</span><strong id="orderSubtotal">S/ 0.00</strong></div><div class="d-flex justify-content-between"><span class="fw-semibold">Total</span><strong class="fs-5" style="color:var(--brand);" id="orderTotal">S/ 0.00</strong></div></div></div>
</div>
<div class="d-flex gap-2"><button type="submit" class="btn btn-brand"><i class="bi bi-save me-1"></i>{{ $submitLabel }}</button><a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
<script>
(function(){
  const body = document.getElementById('orderItemsBody');
  const addBtn = document.getElementById('addItemRow');
  function money(n){ return 'S/ ' + Number(n||0).toFixed(2); }
  function recalc(){
    let total = 0;
    body.querySelectorAll('.item-row').forEach(row => {
      const sel = row.querySelector('.product-select');
      const qty = parseFloat(row.querySelector('.qty-input').value || 0);
      const price = parseFloat(sel?.selectedOptions[0]?.dataset.price || 0);
      const sub = price * qty;
      row.querySelector('.price-cell').textContent = money(price);
      row.querySelector('.subtotal-cell').textContent = money(sub);
      total += sub;
    });
    document.getElementById('orderSubtotal').textContent = money(total);
    document.getElementById('orderTotal').textContent = money(total);
  }
  function reindex(){
    body.querySelectorAll('.item-row').forEach((row, idx) => {
      row.querySelectorAll('select,input').forEach(el => { el.name = el.name.replace(/items\[\d+\]/, 'items['+idx+']'); });
    });
  }
  addBtn.addEventListener('click', function(){
    const idx = body.querySelectorAll('.item-row').length;
    const first = body.querySelector('.item-row');
    const clone = first.cloneNode(true);
    clone.querySelectorAll('select,input').forEach(el => {
      if (el.classList.contains('qty-input')) el.value = 1; else el.value = '';
      el.name = el.name.replace(/items\[\d+\]/, 'items['+idx+']');
    });
    clone.querySelector('.price-cell').textContent = 'S/ 0.00';
    clone.querySelector('.subtotal-cell').textContent = 'S/ 0.00';
    body.appendChild(clone);
    recalc();
  });
  body.addEventListener('click', function(e){
    const btn = e.target.closest('.remove-row'); if(!btn) return;
    const rows = body.querySelectorAll('.item-row');
    if (rows.length <= 1) { rows[0].querySelectorAll('input,select').forEach(el => { if(el.tagName==='SELECT') el.value=''; else if(el.classList.contains('qty-input')) el.value=1; else el.value=''; }); recalc(); return; }
    btn.closest('.item-row').remove(); reindex(); recalc();
  });
  body.addEventListener('input', recalc); body.addEventListener('change', recalc);
  recalc();
})();
</script>
