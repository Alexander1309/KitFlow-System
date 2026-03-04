<?php
$products = (array)($this->getParam('products', []));
?>
<div class="container-fluid py-4">
	<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
		<div>
			<h1 class="h3 mb-1">Productos</h1>
			<div class="text-muted">Listado (DataTables)</div>
		</div>
		<a class="btn btn-primary" href="/products/create"><i class="bi bi-plus-lg me-1"></i> Crear</a>
	</div>

	<div class="card shadow-sm">
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-striped table-hover align-middle js-dt">
					<thead>
						<tr>
							<th>Nombre</th>
							<th>Modelo</th>
							<th>Imagen</th>
							<th>Cantidad</th>
							<th>Precio</th>
							<th style="width:140px;">Acciones</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($products as $p): ?>
							<tr>
								<td><?php echo htmlspecialchars((string)$p['name']); ?></td>
								<td><?php echo htmlspecialchars((string)$p['model']); ?></td>
								<td>
									<img src="<?php echo htmlspecialchars($this->getImageUrl((string)($p['image'] ?? 'product-placeholder.svg'))); ?>" alt="Imagen" width="52" height="52" style="object-fit:cover" class="rounded border bg-light" />
								</td>
								<td><?php echo (int)$p['stock']; ?></td>
								<td>$<?php echo number_format((float)$p['price'], 2); ?></td>
								<td>
									<div class="d-flex gap-2">
										<a class="btn btn-sm btn-outline-primary" href="/products/edit/<?php echo (int)$p['id']; ?>"><i class="bi bi-pencil"></i></a>
										<form method="POST" action="/products/delete/<?php echo (int)$p['id']; ?>" onsubmit="return confirm('¿Eliminar este producto?');">
											<button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
										</form>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
