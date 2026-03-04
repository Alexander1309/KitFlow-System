<?php
$mode = (string)($this->getParam('mode', 'create'));
$product = $this->getParam('product');
$isEdit = $mode === 'edit' && is_array($product);
$action = $isEdit ? ('/products/edit/' . (int)$product['id']) : '/products/create';
?>
<div class="container-fluid py-4">
	<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
		<div>
			<h1 class="h3 mb-1"><?php echo $isEdit ? 'Editar Producto' : 'Crear Producto'; ?></h1>
			<div class="text-muted">Formulario (mock)</div>
		</div>
		<a class="btn btn-outline-secondary" href="/products/list"><i class="bi bi-arrow-left me-1"></i> Volver</a>
	</div>

	<div class="card shadow-sm">
		<div class="card-body">
			<form method="POST" action="<?php echo htmlspecialchars($action); ?>" class="row g-3">
				<div class="col-12 col-md-6">
					<label class="form-label">Nombre</label>
					<input class="form-control" name="name" required value="<?php echo htmlspecialchars((string)($product['name'] ?? '')); ?>" />
				</div>
				<div class="col-12 col-md-6">
					<label class="form-label">Modelo</label>
					<input class="form-control" name="model" required value="<?php echo htmlspecialchars((string)($product['model'] ?? '')); ?>" />
				</div>
				<div class="col-12 col-md-4">
					<label class="form-label">Cantidad (stock)</label>
					<input type="number" min="0" class="form-control" name="stock" value="<?php echo htmlspecialchars((string)($product['stock'] ?? 0)); ?>" />
				</div>
				<div class="col-12 col-md-4">
					<label class="form-label">Precio</label>
					<div class="input-group">
						<span class="input-group-text">$</span>
						<input type="number" step="0.01" min="0" class="form-control" name="price" value="<?php echo htmlspecialchars((string)($product['price'] ?? 0)); ?>" />
					</div>
				</div>
				<div class="col-12 col-md-4">
					<label class="form-label">Imagen</label>
					<input class="form-control" value="product-placeholder.svg" disabled />
					<div class="form-text">Placeholder por ahora (mock).</div>
				</div>
				<div class="col-12">
					<label class="form-label">Especificaciones</label>
					<textarea class="form-control" name="specs" rows="3" placeholder="Ej: 18V, 2 baterías..." ><?php echo htmlspecialchars((string)($product['specs'] ?? '')); ?></textarea>
				</div>

				<div class="col-12 d-flex gap-2">
					<button class="btn btn-primary" type="submit">
						<i class="bi bi-check2 me-1"></i> Guardar
					</button>
					<a class="btn btn-outline-secondary" href="/products/list">Cancelar</a>
				</div>
			</form>
		</div>
	</div>
</div>
