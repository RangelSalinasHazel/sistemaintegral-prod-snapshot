<div class="box box-primary">
  <div class="box-header with-border">
    <h3 class="box-title">Seleccionar Cliente</h3>
  </div>
  <div class="box-body">
    <form method="POST" action="{{ route('vendedor.seleccionar') }}">
      @csrf
      <div class="form-group">
        <label>Cliente</label>
        <select name="cliente_id" class="form-control" required>
          <option value="">-- Seleccionar --</option>
          @foreach ($clientes as $cliente)
            <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
          @endforeach
        </select>
      </div>
      <button type="submit" class="btn btn-success">Ir a tienda</button>
    </form>
  </div>
</div>
