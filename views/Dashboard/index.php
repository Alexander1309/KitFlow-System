<?php
$productsCount = (int)($this->getParam('productsCount', 0));
$kitsCount = (int)($this->getParam('kitsCount', 0));
?>
<div class="container-fluid py-4">
	<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
		<div>
			<h1 class="h3 mb-1">Dashboard</h1>
			<div class="text-muted">Panel administrativo (datos de prueba)</div>
		</div>
		<div class="d-flex gap-2">
			<a class="btn btn-outline-primary" href="/products/list"><i class="bi bi-box-seam me-1"></i> Productos</a>
			<a class="btn btn-primary" href="/kits/list"><i class="bi bi-grid-1x2 me-1"></i> Kits</a>
		</div>
	</div>

	<div class="row g-3">
		<div class="col-12 col-md-6">
			<div class="card shadow-sm">
				<div class="card-body d-flex align-items-center justify-content-between">
					<div>
						<div class="text-muted">Productos</div>
						<div class="fs-2 fw-semibold"><?php echo $productsCount; ?></div>
					</div>
					<i class="bi bi-box-seam fs-1 text-success"></i>
				</div>
			</div>
		</div>
		<div class="col-12 col-md-6">
			<div class="card shadow-sm">
				<div class="card-body d-flex align-items-center justify-content-between">
					<div>
						<div class="text-muted">Kits</div>
						<div class="fs-2 fw-semibold"><?php echo $kitsCount; ?></div>
					</div>
					<i class="bi bi-grid-1x2 fs-1 text-success"></i>
				</div>
			</div>
		</div>
	</div>

	<div class="card shadow-sm mt-3">
		<div class="card-body">
			<h2 class="h5">Accesos rápidos</h2>
			<ul class="mb-0">
				<li>Admin login: <span class="fw-semibold">admin</span> / <span class="fw-semibold">admin123</span></li>
				<li>Cliente: usa el código <span class="fw-semibold">demo-kit-001</span> para entrar al kit</li>
			</ul>
		</div>
	</div>
</div>
