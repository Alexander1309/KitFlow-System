<?php
$kits = (array)($this->getParam('kits', []));
?>
<div class="container-fluid py-4">
	<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
		<div>
			<h1 class="h3 mb-1">Kits</h1>
			<div class="text-muted">Cada kit genera un link público</div>
		</div>
		<a class="btn btn-primary" href="/kits/create"><i class="bi bi-plus-lg me-1"></i> Crear</a>
	</div>

	<div class="card shadow-sm">
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-striped table-hover align-middle js-dt">
					<thead>
						<tr>
							<th>Nombre</th>
							<th>Código</th>
							<th>Link</th>
							<th>Productos</th>
							<th style="width:140px;">Acciones</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($kits as $k): ?>
							<?php
								$code = (string)($k['code'] ?? '');
								$link = '/kit/' . rawurlencode($code);
								$items = (array)($k['items_expanded'] ?? []);
							?>
							<tr>
								<td><?php echo htmlspecialchars((string)$k['name']); ?></td>
								<td><span class="badge text-bg-secondary"><?php echo htmlspecialchars($code); ?></span></td>
								<td>
									<a href="<?php echo htmlspecialchars($link); ?>" target="_blank" class="btn btn-sm btn-outline-success">
										<i class="bi bi-box-arrow-up-right me-1"></i> Abrir
									</a>
									<div class="form-text mb-0"><?php echo htmlspecialchars($link); ?></div>
								</td>
								<td>
									<?php if (count($items) === 0): ?>
										<span class="text-muted">(vacío)</span>
									<?php else: ?>
										<span class="text-muted"><?php echo count($items); ?> productos</span>
									<?php endif; ?>
								</td>
								<td>
									<div class="d-flex gap-2">
										<a class="btn btn-sm btn-outline-primary" href="/kits/edit/<?php echo (int)$k['id']; ?>"><i class="bi bi-pencil"></i></a>
										<form method="POST" action="/kits/delete/<?php echo (int)$k['id']; ?>" onsubmit="return confirm('¿Eliminar este kit?');">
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
