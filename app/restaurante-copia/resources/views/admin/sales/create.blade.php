@extends('layouts.app')
@section('title','Registrar pago')
@section('page_title','Registrar pago')
@section('content')
<div class="row g-4">
  <div class="col-lg-8">
    <div class="admin-card p-4 p-lg-5">
      <div class="mb-4"><p class="section-eyebrow mb-2">Caja</p><h2 class="h4 mb-1" style="font-family:'Playfair Display',serif;">Registrar pago de pedido</h2><p class="text-muted-soft mb-0">Selecciona un pedido pendiente de cobro y registra el método de pago.</p></div>
      @if($orders->isEmpty())
        <div class="alert alert-warning mb-0">No hay pedidos pendientes de cobro. Los pedidos cancelados o ya pagados no aparecen aquí.</div>
        <div class="mt-3"><a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary">Volver a ventas</a></div>
      @else
      <form method="POST" action="{{ route('admin.sales.store') }}">
        @csrf
        @if($errors->any())<div class="alert alert-danger">Revisa los campos del formulario.</div>@endif
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label">Pedido</label>
            <select name="order_id" id="orderSelect" class="form-select @error('order_id') is-invalid @enderror" required>
              <option value="">Selecciona un pedido...</option>
              @foreach($orders as $order)
                <option value="{{ $order->id }}" data-total="{{ number_format((float)$order->total,2,'.','') }}" @selected((string)old('order_id', $selectedOrder?->id)===(string)$order->id)>
                  {{ $order->code }} — {{ $order->table?->name ?? 'Sin mesa' }} — {{ $order->customer?->name ?? 'Mostrador' }} — S/ {{ number_format((float)$order->total,2) }} ({{ ucfirst(str_replace('_',' ',$order->status)) }})
                </option>
              @endforeach
            </select>
            @error('order_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6">
            <label class="form-label">Método de pago</label>
            <select name="method" id="methodSelect" class="form-select @error('method') is-invalid @enderror" required>
              <option value="">Selecciona...</option>
              @foreach($methods as $value=>$label)
                <option value="{{ $value }}" @selected(old('method')===$value)>{{ $label }}</option>
              @endforeach
            </select>
            @error('method')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6">
            <label class="form-label">Total a cobrar</label>
            <input type="text" id="totalDisplay" class="form-control" value="S/ 0.00" readonly>
          </div>
          <div class="col-md-6" id="receivedWrap">
            <label class="form-label">Monto recibido (efectivo)</label>
            <input type="number" step="0.01" min="0" name="received_amount" id="receivedAmount" class="form-control @error('received_amount') is-invalid @enderror" value="{{ old('received_amount') }}" placeholder="0.00">
            @error('received_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6" id="changeWrap">
            <label class="form-label">Cambio</label>
            <input type="text" id="changeDisplay" class="form-control" value="S/ 0.00" readonly>
          </div>
          <div class="col-md-6" id="referenceWrap">
            <label class="form-label">Referencia / operación</label>
            <input type="text" name="reference" class="form-control @error('reference') is-invalid @enderror" value="{{ old('reference') }}" placeholder="Nro. operación, voucher, etc.">
            @error('reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Obligatoria para tarjeta o transferencia.</div>
          </div>
          <div class="col-12">
            <label class="form-label">Notas</label>
            <textarea name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror" placeholder="Observación opcional">{{ old('notes') }}</textarea>
            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="d-flex gap-2 mt-4">
          <button type="submit" class="btn btn-brand"><i class="bi bi-check2-circle me-1"></i>Confirmar pago</button>
          <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
      </form>
      @endif
    </div>
  </div>
  <div class="col-lg-4">
    <div class="admin-card p-4">
      <h3 class="h6 mb-3">Indicaciones</h3>
      <ul class="small text-muted-soft mb-0 ps-3">
        <li class="mb-2">Solo se muestran pedidos no cancelados y sin pago registrado.</li>
        <li class="mb-2">Para <strong>efectivo</strong>, ingresa el monto recibido y se calculará el cambio.</li>
        <li class="mb-2">Para <strong>tarjeta/transferencia</strong>, registra la referencia de la operación.</li>
        <li>Si cobras un pedido en estado <strong>listo</strong>, el sistema lo marcará como entregado.</li>
      </ul>
    </div>
  </div>
</div>
<script>
(function(){
  const orderSel = document.getElementById('orderSelect');
  const methodSel = document.getElementById('methodSelect');
  const totalDisplay = document.getElementById('totalDisplay');
  const received = document.getElementById('receivedAmount');
  const changeDisplay = document.getElementById('changeDisplay');
  const receivedWrap = document.getElementById('receivedWrap');
  const changeWrap = document.getElementById('changeWrap');
  const refWrap = document.getElementById('referenceWrap');
  if(!orderSel) return;
  function money(n){ return 'S/ ' + Number(n||0).toFixed(2); }
  function total(){ return parseFloat(orderSel.selectedOptions[0]?.dataset.total || 0); }
  function sync(){
    const t = total();
    totalDisplay.value = money(t);
    const method = methodSel.value;
    const isCash = method === 'efectivo';
    receivedWrap.style.display = isCash ? '' : 'none';
    changeWrap.style.display = isCash ? '' : 'none';
    refWrap.style.display = (method === 'tarjeta' || method === 'transferencia') ? '' : '';
    if (isCash) {
      const r = parseFloat(received.value || 0);
      changeDisplay.value = money(Math.max(0, r - t));
    } else {
      changeDisplay.value = money(0);
    }
  }
  orderSel.addEventListener('change', sync);
  methodSel.addEventListener('change', sync);
  if (received) received.addEventListener('input', sync);
  sync();
})();
</script>
@endsection
