<?php
$kit = (array)($this->getParam('kit', []));
$items = (array)($this->getParam('items', []));
?>

<div class="container-lg py-4">
<div class="row g-4 align-items-start">
<div class="col-12 col-lg-8">
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
<div>
<h1 class="h3 mb-0"><?php echo htmlspecialchars((string)($kit['name'] ?? 'Kit')); ?></h1>
<div class="text-muted">
Código:
<span class="badge text-bg-secondary"><?php echo htmlspecialchars((string)($kit['code'] ?? '')); ?></span>
<span class="badge text-bg-success ms-1">En vivo</span>
</div>
</div>
<a class="btn btn-outline-secondary" href="/auth/logout"><i class="bi bi-box-arrow-right me-1"></i> Salir</a>
</div>

<div class="card shadow-sm mb-3">
<div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-2">
<div>
<div class="text-muted small">Estado de subasta</div>
<div class="fw-semibold" id="auctionStatus">Activa</div>
</div>
<div class="text-end">
<div class="text-muted small">Siguiente producto en</div>
<div class="fw-semibold" id="nextCountdown">—</div>
</div>
</div>
</div>

<div id="purchaseAlert" class="alert alert-success d-none" role="alert"></div>
<div id="auctionAlert" class="alert alert-warning d-none" role="alert"></div>

<?php if (count($items) === 0): ?>
<div class="alert alert-warning">Este kit no tiene productos configurados.</div>
<?php else: ?>
<div id="kitCarousel" class="carousel slide" data-bs-ride="false">
<div class="carousel-inner">
<?php foreach ($items as $idx => $it): ?>
<?php
$p = (array)($it['product'] ?? []);
$name = (string)($p['name'] ?? 'Producto');
$pid = (int)($p['id'] ?? ($it['product_id'] ?? 0));
$stock = (int)($p['stock'] ?? 0);
$price = (float)($p['price'] ?? 0);
?>
<div class="carousel-item <?php echo $idx === 0 ? 'active' : ''; ?>" data-product-id="<?php echo $pid; ?>">
<div class="card shadow-sm">
<div class="card-body">
<div class="row g-3 align-items-start">
<div class="col-12 col-md-4 text-center">
<img
src="<?php echo htmlspecialchars($this->getImageUrl((string)($p['image'] ?? 'product-placeholder.svg'))); ?>"
class="img-fluid rounded border bg-light"
style="max-height:190px;object-fit:cover"
alt="" />
</div>

<div class="col-12 col-md-8">
<div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
<div>
<h2 class="h5 mb-1" data-product-name="<?php echo htmlspecialchars($name); ?>"><?php echo htmlspecialchars($name); ?></h2>
<div class="text-muted small">Modelo: <?php echo htmlspecialchars((string)($p['model'] ?? '')); ?></div>
</div>
<div class="d-flex flex-wrap gap-2">
<span class="badge text-bg-light border">
Stock:
<span class="fw-semibold js-stock" data-stock="<?php echo $stock; ?>" data-initial-stock="<?php echo $stock; ?>"><?php echo $stock; ?></span>
</span>
<span class="badge text-bg-primary">$<?php echo number_format((float)$price, 2); ?></span>
</div>
</div>

<div class="mt-3">
<div class="d-flex flex-wrap gap-2 align-items-end">
<div class="flex-grow-1" style="min-width:220px;max-width:280px;">
<label class="form-label mb-1">Cantidad</label>
<div class="input-group">
<span class="input-group-text">#</span>
<input type="number" min="1" max="<?php echo $stock; ?>" class="form-control js-qty" value="1" />
</div>
<div class="form-text">Máximo: <span class="js-max"><?php echo $stock; ?></span></div>
</div>

<div class="d-flex flex-wrap gap-2">
<button type="button"
class="btn btn-success js-add"
data-product-id="<?php echo $pid; ?>"
data-product-name="<?php echo htmlspecialchars($name); ?>"
data-product-price="<?php echo htmlspecialchars((string)$price); ?>">
<i class="bi bi-cart-plus me-1"></i> Agregar
</button>
<button type="button"
class="btn btn-outline-primary js-buy-all"
data-product-id="<?php echo $pid; ?>"
data-product-name="<?php echo htmlspecialchars($name); ?>"
data-product-price="<?php echo htmlspecialchars((string)$price); ?>">
<i class="bi bi-bag-check me-1"></i> Comprar todo
</button>
</div>
</div>

<div class="mt-3">
<button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#specs-<?php echo $pid; ?>" aria-expanded="false">
Ver especificaciones
</button>
<div class="collapse mt-2" id="specs-<?php echo $pid; ?>">
<div class="border rounded p-2 bg-light">
<div class="small text-muted">Especificaciones</div>
<div><?php echo nl2br(htmlspecialchars((string)($p['specs'] ?? ''))); ?></div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<?php endforeach; ?>
</div>

<button class="carousel-control-prev" type="button" data-bs-target="#kitCarousel" data-bs-slide="prev">
<span class="carousel-control-prev-icon" aria-hidden="true"></span>
<span class="visually-hidden">Anterior</span>
</button>
<button class="carousel-control-next" type="button" data-bs-target="#kitCarousel" data-bs-slide="next">
<span class="carousel-control-next-icon" aria-hidden="true"></span>
<span class="visually-hidden">Siguiente</span>
</button>
</div>
<?php endif; ?>
</div>

<div class="col-12 col-lg-4">
<div class="position-sticky" style="top: 90px;">
<div class="card shadow-sm">
<div class="card-body">
<h2 class="h5 mb-2">Venta en vivo</h2>
<div class="text-muted mb-2" id="liveViewers">Cargando...</div>
<ul class="list-group" id="liveEvents">
<li class="list-group-item d-flex justify-content-between align-items-center">
<span>Esperando actividad...</span>
<span class="badge text-bg-secondary">LIVE</span>
</li>
</ul>
</div>
</div>

<div class="card shadow-sm mt-3">
<div class="card-body">
<div class="d-flex align-items-center justify-content-between mb-2">
<h2 class="h5 mb-0">Mi compra</h2>
<button type="button" class="btn btn-sm btn-outline-secondary" id="clearCart">Limpiar</button>
</div>
<ul class="list-group mb-3" id="cartItems">
<li class="list-group-item text-muted">Aún no agregas productos.</li>
</ul>
<div class="d-flex justify-content-between">
<span class="text-muted">Total</span>
<span class="fw-semibold" id="cartTotal">$0.00</span>
</div>
<button type="button" class="btn btn-primary w-100 mt-3" id="checkoutBtn" disabled data-bs-toggle="collapse" data-bs-target="#paymentPanel" aria-expanded="false">
<i class="bi bi-credit-card me-1"></i> Continuar al pago
</button>
<div class="collapse mt-3" id="paymentPanel">
<div class="border rounded p-3 bg-light">
<h3 class="h6 mb-2">Datos del cliente</h3>
<div class="row g-2">
<div class="col-12">
<label class="form-label mb-1">Nombre</label>
<input type="text" class="form-control" id="clientName" placeholder="Tu nombre" />
</div>
<div class="col-12 col-md-6">
<label class="form-label mb-1">Teléfono</label>
<input type="tel" class="form-control" id="clientPhone" placeholder="Ej: 6121234567" />
</div>
<div class="col-12 col-md-6">
<label class="form-label mb-1">Email</label>
<input type="email" class="form-control" id="clientEmail" placeholder="correo@ejemplo.com" />
</div>
</div>

<hr class="my-3" />
<h3 class="h6 mb-2">Pago (simulación)</h3>
<label class="form-label mb-1">Método</label>
<select class="form-select" id="paymentMethod">
<option value="card">Tarjeta</option>
<option value="transfer">Transferencia</option>
<option value="cash">Efectivo</option>
</select>

<div class="d-flex gap-2 mt-3">
<button type="button" class="btn btn-success flex-grow-1" id="payNowBtn" disabled>
<i class="bi bi-shield-check me-1"></i> Pagar ahora
</button>
<button type="button" class="btn btn-outline-secondary" id="cancelPaymentBtn">Cancelar</button>
</div>
<div class="form-text mt-2" id="paymentHint">Completa tus datos para habilitar el pago.</div>
</div>
</div>
<div class="form-text">No procesa pagos reales; solo simula el flujo.</div>
</div>
</div>
</div>
</div>
</div>
</div>
