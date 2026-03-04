<?php
$mode = (string)($this->getParam('mode', 'create'));
$kit = $this->getParam('kit');
$products = (array)($this->getParam('products', []));
$selected = (array)($this->getParam('selected', []));

$isEdit = $mode === 'edit' && is_array($kit);
$action = $isEdit ? ('/kits/edit/' . (int)$kit['id']) : '/kits/create';
?>
<div class="container-fluid py-4">
	<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
		<div>
			<h1 class="h3 mb-1"><?php echo $isEdit ? 'Editar Kit' : 'Crear Kit'; ?></h1>
			<div class="text-muted">Selecciona productos y cantidades</div>
		</div>
		<a class="btn btn-outline-secondary" href="/kits/list"><i class="bi bi-arrow-left me-1"></i> Volver</a>
	</div>

	<form method="POST" action="<?php echo htmlspecialchars($action); ?>">
		<div class="row g-3">
			<div class="col-12 col-lg-4">
				<div class="card shadow-sm">
					<div class="card-body">
						<div class="mb-3">
							<label class="form-label">Nombre del kit</label>
							<input class="form-control" name="name" required value="<?php echo htmlspecialchars((string)($kit['name'] ?? '')); ?>" />
						</div>
						<div class="mb-3">
							<label class="form-label">Código (link público)</label>
							<input class="form-control" name="code" placeholder="Ej: kit-oferta-01" value="<?php echo htmlspecialchars((string)($kit['code'] ?? '')); ?>" />
							<div class="form-text">Si lo dejas vacío, se genera automáticamente.</div>
						</div>
						<?php if ($isEdit): ?>
							<div class="alert alert-info mb-0">
								Link: <a href="/kit/<?php echo rawurlencode((string)$kit['code']); ?>" target="_blank">/kit/<?php echo htmlspecialchars((string)$kit['code']); ?></a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="col-12 col-lg-8">
				<div class="card shadow-sm">
					<div class="card-body">
						<h2 class="h5">Productos del kit</h2>
						<div class="table-responsive">
							<table class="table table-sm align-middle">
								<thead>
									<tr>
										<th>Producto</th>
										<th>Modelo</th>
										<th>Stock</th>
										<th style="width:160px;">Cantidad en kit</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($products as $p): ?>
										<?php $pid = (int)$p['id']; $qty = (int)($selected[$pid] ?? 0); ?>
										<tr>
											<td>
												<div class="d-flex align-items-center gap-2">
													<img src="<?php echo htmlspecialchars($this->getImageUrl((string)($p['image'] ?? 'product-placeholder.svg'))); ?>" width="36" height="36" class="rounded border bg-light" style="object-fit:cover" alt="" />
													<div>
														<div class="fw-semibold"><?php echo htmlspecialchars((string)$p['name']); ?></div>
														<div class="text-muted small">$<?php echo number_format((float)$p['price'], 2); ?></div>
													</div>
												</div>
											</td>
											<td><?php echo htmlspecialchars((string)$p['model']); ?></td>
											<td><?php echo (int)$p['stock']; ?></td>
											<td>
												<input type="hidden" name="product_id[]" value="<?php echo $pid; ?>" />
												<input type="number" min="0" class="form-control" name="qty[]" value="<?php echo $qty; ?>" />
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>

						<div class="d-flex gap-2">
							<button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i> Guardar</button>
							<a class="btn btn-outline-secondary" href="/kits/list">Cancelar</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</form>
</div>
