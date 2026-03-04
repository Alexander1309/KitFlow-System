<?php

class KitController extends Controller
{
	private array $args;
	private KitsModel $kitsModel;

	public function __construct($args)
	{
		parent::__construct();
		$this->args = is_array($args) ? $args : [];

		require_once 'models/KitsModel.php';
		$this->kitsModel = new KitsModel();
	}

	public function index(): void
	{
		$code = (string)($this->args[0] ?? '');
		$code = trim($code);
		if ($code === '') {
			$this->setMessageAndRedirect('error', 'Falta el código del kit.', '/auth');
		}

		$kit = $this->kitsModel->getByCode($code);
		if (!$kit) {
			$this->setMessageAndRedirect('error', 'Kit no encontrado.', '/auth');
		}

		$items = $this->kitsModel->expandItems($kit);

		$this->view->render('Kit/view', [
			'pageTitle' => 'Kit: ' . $kit['name'],
			'useSidebar' => false,
			'kit' => $kit,
			'items' => $items,
			'inlineBodyJS' => $this->clientUiScript(),
		]);
	}

	private function clientUiScript(): string
	{
		return <<<JS
(function(){
	function rand(min,max){return Math.floor(Math.random()*(max-min+1))+min;}
	function money(n){
		try { return new Intl.NumberFormat('es-MX', { style:'currency', currency:'MXN' }).format(n); }
		catch(e){ return '$' + (Math.round(n*100)/100).toFixed(2); }
	}
	function pad2(n){ return (n < 10 ? '0' : '') + n; }
	function formatCountdown(secs){
		secs = Math.max(0, parseInt(secs, 10) || 0);
		var m = Math.floor(secs / 60);
		var s = secs % 60;
		return pad2(m) + ':' + pad2(s);
	}
	function normalizePid(pid){
		var n = parseInt(pid, 10);
		return isNaN(n) ? '' : String(n);
	}

	var viewersEl = document.getElementById('liveViewers');
	var eventsEl = document.getElementById('liveEvents');
	var cartItemsEl = document.getElementById('cartItems');
	var cartTotalEl = document.getElementById('cartTotal');
	var checkoutBtn = document.getElementById('checkoutBtn');
	var clearCartBtn = document.getElementById('clearCart');
	var purchaseAlert = document.getElementById('purchaseAlert');
	var auctionStatusEl = document.getElementById('auctionStatus');
	var nextCountdownEl = document.getElementById('nextCountdown');
	var auctionAlert = document.getElementById('auctionAlert');
	var payNowBtn = document.getElementById('payNowBtn');
	var cancelPaymentBtn = document.getElementById('cancelPaymentBtn');
	var paymentPanel = document.getElementById('paymentPanel');
	var paymentHint = document.getElementById('paymentHint');
	var clientNameEl = document.getElementById('clientName');
	var clientPhoneEl = document.getElementById('clientPhone');
	var clientEmailEl = document.getElementById('clientEmail');
	var paymentMethodEl = document.getElementById('paymentMethod');

	function pushEvent(text, badgeClass){
		if(!eventsEl) return;
		var li = document.createElement('li');
		li.className = 'list-group-item d-flex justify-content-between align-items-center';
		li.innerHTML = '<span>' + text + '</span><span class="badge ' + (badgeClass || 'text-bg-success') + '">LIVE</span>';
		eventsEl.prepend(li);
		while(eventsEl.children.length > 6){ eventsEl.removeChild(eventsEl.lastChild); }
	}

	function showAuctionAlert(text, type){
		if(!auctionAlert) return;
		auctionAlert.classList.remove('d-none', 'alert-success', 'alert-danger', 'alert-warning', 'alert-info');
		auctionAlert.classList.add('alert-' + (type || 'warning'));
		auctionAlert.textContent = text;
		clearTimeout(showAuctionAlert._t);
		showAuctionAlert._t = setTimeout(function(){ auctionAlert.classList.add('d-none'); }, 3500);
	}

	function setAuctionStatus(text){
		if(auctionStatusEl) auctionStatusEl.textContent = text;
	}
	function setNextCountdown(text){
		if(nextCountdownEl) nextCountdownEl.textContent = text;
	}

	function getActiveSlide(){
		return document.querySelector('#kitCarousel .carousel-item.active');
	}

	function getSlides(){
		return Array.prototype.slice.call(document.querySelectorAll('#kitCarousel .carousel-item'));
	}
	function getSlideIndex(slide){
		var slides = getSlides();
		return slides.indexOf(slide);
	}
	function getSlideByProductId(pid){
		pid = normalizePid(pid);
		if(!pid) return null;
		return document.querySelector('#kitCarousel .carousel-item[data-product-id="' + pid + '"]');
	}

	function getActiveProductName(){
		var active = document.querySelector('#kitCarousel .carousel-item.active [data-product-name]');
		return active ? active.getAttribute('data-product-name') : 'un producto';
	}

	function getSlideStockEl(slide){
		if(!slide) return null;
		return slide.querySelector('.js-stock');
	}

	function getStock(stockEl){
		if(!stockEl) return 0;
		var v = parseInt(stockEl.getAttribute('data-stock') || stockEl.textContent || '0', 10);
		return isNaN(v) ? 0 : v;
	}

	function setStock(stockEl, value){
		if(!stockEl) return;
		var v = Math.max(0, parseInt(value, 10) || 0);
		stockEl.setAttribute('data-stock', String(v));
		stockEl.textContent = String(v);
		var slide = stockEl.closest('.carousel-item');
		if(slide){
			var qtyInput = slide.querySelector('.js-qty');
			if(qtyInput){
				qtyInput.max = String(v);
				var current = parseInt(qtyInput.value || '0', 10);
				if(isNaN(current) || current <= 0){
					current = 1;
				}
				if(v <= 0){
					qtyInput.value = '0';
					qtyInput.disabled = true;
				} else {
					qtyInput.disabled = false;
					if(current > v){
						qtyInput.value = String(v);
					}
				}
			}
			var maxEl = slide.querySelector('.js-max');
			if(maxEl){
				maxEl.textContent = String(v);
			}
			var addBtn = slide.querySelector('.js-add');
			if(addBtn){
				addBtn.disabled = v <= 0;
			}
			var buyAllBtn = slide.querySelector('.js-buy-all');
			if(buyAllBtn){
				buyAllBtn.disabled = v <= 0;
			}
		}
	}

	function showAlert(text, type){
		if(!purchaseAlert) return;
		purchaseAlert.classList.remove('d-none', 'alert-success', 'alert-danger', 'alert-warning', 'alert-info');
		purchaseAlert.classList.add('alert-' + (type || 'success'));
		purchaseAlert.textContent = text;
		clearTimeout(showAlert._t);
		showAlert._t = setTimeout(function(){ purchaseAlert.classList.add('d-none'); }, 2500);
	}

	// --- Carrito (simulación local) ---
	var cart = {}; // {productId: {name, price, qty}}
	var checkoutInProgress = false;
	var ended = false;
	var AUCTION_COUNTDOWN_SECONDS = 60;
	var auctionTimer = null;
	var auctionLocked = false;
	var auctionCountdown = 0;

	function validateClientData(){
		var name = clientNameEl ? clientNameEl.value.trim() : '';
		var phone = clientPhoneEl ? clientPhoneEl.value.trim() : '';
		var email = clientEmailEl ? clientEmailEl.value.trim() : '';
		var ok = name.length >= 2 && phone.length >= 7 && email.indexOf('@') > 0;
		return { ok: ok, name: name, phone: phone, email: email };
	}

	function updatePayEnabled(){
		if(!payNowBtn) return;
		var hasCart = Object.keys(cart).length > 0;
		var client = validateClientData();
		payNowBtn.disabled = !(hasCart && client.ok) || checkoutInProgress;
		if(paymentHint){
			if(!hasCart){
				paymentHint.textContent = 'Agrega productos al carrito para pagar.';
			} else if(!client.ok){
				paymentHint.textContent = 'Completa tus datos para habilitar el pago.';
			} else {
				paymentHint.textContent = ended ? 'Subasta finalizada (puedes pagar tu carrito).' : 'Listo para simular el pago.';
			}
		}
	}

	function anyStockLeft(){
		return getSlides().some(function(slide){
			var stockEl = getSlideStockEl(slide);
			return getStock(stockEl) > 0;
		});
	}

	function disableAllBuying(){
		document.querySelectorAll('#kitCarousel .js-qty, #kitCarousel .js-add, #kitCarousel .js-buy-all').forEach(function(el){
			el.disabled = true;
		});
		updatePayEnabled();
	}

	function endAuction(){
		ended = true;
		clearInterval(auctionTimer);
		auctionTimer = null;
		auctionLocked = false;
		setAuctionStatus('Subasta finalizada');
		setNextCountdown('—');
		disableAllBuying();
		showAuctionAlert('Subasta finalizada.', 'info');
	}

	function goToNextAvailableOrFinish(){
		var carouselEl = document.getElementById('kitCarousel');
		if(!carouselEl || !window.bootstrap || !bootstrap.Carousel){
			return;
		}
		if(!anyStockLeft()){
			endAuction();
			return;
		}
		var slides = getSlides();
		var active = getActiveSlide();
		var activeIndex = getSlideIndex(active);
		var nextIndex = -1;
		for(var i = activeIndex + 1; i < slides.length; i++){
			var st = getStock(getSlideStockEl(slides[i]));
			if(st > 0){ nextIndex = i; break; }
		}
		if(nextIndex === -1){
			endAuction();
			return;
		}
		var carousel = bootstrap.Carousel.getOrCreateInstance(carouselEl, { interval: false, ride: false, wrap: false });
		carousel.to(nextIndex);
		showAuctionAlert('Siguiente producto disponible.', 'success');
	}

	function startAuctionCountdown(){
		if(auctionLocked || ended) return;
		auctionLocked = true;
		auctionCountdown = AUCTION_COUNTDOWN_SECONDS;
		setAuctionStatus('Cambiando de producto');
		setNextCountdown(formatCountdown(auctionCountdown));
		showAuctionAlert('Stock agotado. Cambiando al siguiente producto en 1 minuto.', 'warning');
		clearInterval(auctionTimer);
		auctionTimer = setInterval(function(){
			auctionCountdown -= 1;
			setNextCountdown(formatCountdown(auctionCountdown));
			if(auctionCountdown <= 0){
				clearInterval(auctionTimer);
				auctionTimer = null;
				auctionLocked = false;
				setAuctionStatus('Activa');
				setNextCountdown('—');
				goToNextAvailableOrFinish();
				updatePayEnabled();
			}
		}, 1000);
	}

	function checkActiveSoldOut(){
		if(ended) return;
		var active = getActiveSlide();
		var stockEl = getSlideStockEl(active);
		if(stockEl && getStock(stockEl) <= 0){
			startAuctionCountdown();
		}
	}

	function addToCart(pid, name, price, qty, stockEl){
		if(!pid) return false;
		if(ended){
			showAlert('La subasta ya finalizó.', 'warning');
			return false;
		}
		var stock = getStock(stockEl);
		if(qty > stock){
			showAlert('No hay stock suficiente para esa cantidad.', 'danger');
			return false;
		}
		if(!cart[pid]){
			cart[pid] = { name: name, price: isNaN(price) ? 0 : price, qty: 0 };
		}
		cart[pid].qty += qty;
		setStock(stockEl, stock - qty);
		renderCart();
		showAlert('Agregado al carrito: ' + qty + ' x ' + name, 'success');
		pushEvent('Compra simulada: agregaste ' + qty + ' de ' + name, 'text-bg-primary');
		checkActiveSoldOut();
		return true;
	}

	function cartIsEmpty(){
		return Object.keys(cart).length === 0;
	}

	function renderCart(){
		if(!cartItemsEl || !cartTotalEl || !checkoutBtn) return;

		cartItemsEl.innerHTML = '';
		var total = 0;
		var keys = Object.keys(cart);

		if(keys.length === 0){
			var liEmpty = document.createElement('li');
			liEmpty.className = 'list-group-item text-muted';
			liEmpty.textContent = 'Aún no agregas productos.';
			cartItemsEl.appendChild(liEmpty);
			cartTotalEl.textContent = money(0);
			checkoutBtn.disabled = true;
			updatePayEnabled();
			return;
		}

		keys.forEach(function(pid){
			var item = cart[pid];
			var line = (item.price * item.qty);
			total += line;

			var li = document.createElement('li');
			li.className = 'list-group-item d-flex justify-content-between align-items-center';
			li.innerHTML = '<div><div class="fw-semibold">' + item.name + '</div><div class="text-muted small">' + item.qty + ' x ' + money(item.price) + '</div></div><div class="fw-semibold">' + money(line) + '</div>';
			cartItemsEl.appendChild(li);
		});

		cartTotalEl.textContent = money(total);
		checkoutBtn.disabled = false;
		updatePayEnabled();
	}

	function restoreCartReservationsToStock(){
		Object.keys(cart).forEach(function(pid){
			var item = cart[pid];
			var slide = getSlideByProductId(pid);
			var stockEl = getSlideStockEl(slide);
			if(!stockEl) return;
			var current = getStock(stockEl);
			setStock(stockEl, current + (item.qty || 0));
		});
	}

	function clearCart(restoreStock){
		if(restoreStock){
			restoreCartReservationsToStock();
		}
		cart = {};
		renderCart();
		if(ended && anyStockLeft()){
			ended = false;
			setAuctionStatus('Activa');
			setNextCountdown('—');
			document.querySelectorAll('#kitCarousel .carousel-item').forEach(function(slide){
				var stockEl = getSlideStockEl(slide);
				setStock(stockEl, getStock(stockEl));
			});
			showAuctionAlert('Subasta reanudada.', 'success');
		}
		checkActiveSoldOut();
	}

	function simulatePayment(){
		var client = validateClientData();
		if(!client.ok){
			showAlert('Completa tus datos para continuar.', 'warning');
			updatePayEnabled();
			return;
		}
		if(Object.keys(cart).length === 0){
			showAlert('Tu carrito está vacío.', 'warning');
			updatePayEnabled();
			return;
		}

		checkoutInProgress = true;
		updatePayEnabled();
		showAlert('Procesando pago...', 'info');
		pushEvent('Pago en proceso (' + (paymentMethodEl ? paymentMethodEl.value : 'card') + ')', 'text-bg-primary');

		setTimeout(function(){
			checkoutInProgress = false;
			// Pago aprobado (mock) -> confirmar compra: vaciar carrito SIN devolver stock
			clearCart(false);
			showAlert('Pago aprobado. Compra simulada registrada.', 'success');
			pushEvent('Pago aprobado (mock)', 'text-bg-primary');
			updatePayEnabled();
		}, 1400);
	}

	document.addEventListener('click', function(e){
		var addBtn = e.target.closest && e.target.closest('.js-add');
		if(addBtn){
			var slide = addBtn.closest('.carousel-item');
			var qtyInput = slide ? slide.querySelector('.js-qty') : null;
			var stockEl = getSlideStockEl(slide);
			var pid = String(addBtn.getAttribute('data-product-id') || '');
			var name = String(addBtn.getAttribute('data-product-name') || 'Producto');
			var price = parseFloat(addBtn.getAttribute('data-product-price') || '0');
			var qty = qtyInput ? parseInt(qtyInput.value || '0', 10) : 0;
			if(isNaN(qty) || qty <= 0){
				showAlert('Ingresa una cantidad válida.', 'warning');
				return;
			}
			addToCart(pid, name, price, qty, stockEl);
			return;
		}

		var buyAllBtn = e.target.closest && e.target.closest('.js-buy-all');
		if(buyAllBtn){
			var slideAll = buyAllBtn.closest('.carousel-item');
			var stockElAll = getSlideStockEl(slideAll);
			var stockAll = getStock(stockElAll);
			if(stockAll <= 0){
				showAlert('Este producto ya no tiene stock.', 'warning');
				return;
			}
			var pidAll = String(buyAllBtn.getAttribute('data-product-id') || '');
			var nameAll = String(buyAllBtn.getAttribute('data-product-name') || 'Producto');
			var priceAll = parseFloat(buyAllBtn.getAttribute('data-product-price') || '0');
			addToCart(pidAll, nameAll, priceAll, stockAll, stockElAll);
			return;
		}

		if(clearCartBtn && (e.target === clearCartBtn || (e.target.closest && e.target.closest('#clearCart')))){
			clearCart(true);
			showAlert('Carrito limpiado.', 'info');
			return;
		}

		if(checkoutBtn && (e.target === checkoutBtn || (e.target.closest && e.target.closest('#checkoutBtn')))){
			if(cartIsEmpty()) return;
			// El botón solo despliega el panel de pago (Bootstrap Collapse)
			updatePayEnabled();
			return;
		}

		if(payNowBtn && (e.target === payNowBtn || (e.target.closest && e.target.closest('#payNowBtn')))){
			simulatePayment();
			return;
		}

		if(cancelPaymentBtn && (e.target === cancelPaymentBtn || (e.target.closest && e.target.closest('#cancelPaymentBtn')))){
			if(paymentPanel && window.bootstrap && bootstrap.Collapse){
				bootstrap.Collapse.getOrCreateInstance(paymentPanel, { toggle: false }).hide();
			}
			updatePayEnabled();
			return;
		}
	});

	if(clientNameEl) clientNameEl.addEventListener('input', updatePayEnabled);
	if(clientPhoneEl) clientPhoneEl.addEventListener('input', updatePayEnabled);
	if(clientEmailEl) clientEmailEl.addEventListener('input', updatePayEnabled);
	if(paymentMethodEl) paymentMethodEl.addEventListener('change', updatePayEnabled);

	// --- Venta en vivo (simulación visual) ---
	if(viewersEl){
		var viewers = rand(3, 18);
		viewersEl.textContent = viewers + ' personas viendo este kit';

		setInterval(function(){
			if(ended) return;
			viewers += rand(-2,3);
			if(viewers < 1) viewers = 1;
			viewersEl.textContent = viewers + ' personas viendo este kit';

			if(Math.random() < 0.70){
				var slides = Array.prototype.slice.call(document.querySelectorAll('#kitCarousel .carousel-item'));
				if(slides.length === 0) return;
				var slide = slides[rand(0, slides.length - 1)];
				var stockEl = getSlideStockEl(slide);
				var stock = getStock(stockEl);
				var productName = (function(){
					var el = slide.querySelector('[data-product-name]');
					return el ? el.getAttribute('data-product-name') : 'un producto';
				})();

				var qty = rand(1,3);
				if(stock > 0){
					var realQty = Math.min(qty, stock);
					setStock(stockEl, stock - realQty);
					pushEvent('Otro cliente compró ' + realQty + ' de ' + productName);
					checkActiveSoldOut();
				} else {
					pushEvent('Otro cliente intentó comprar ' + productName + ' (sin stock)', 'text-bg-secondary');
				}
			}
		}, 2800);
	}

	// Init
	setAuctionStatus('Activa');
	setNextCountdown('—');
	document.querySelectorAll('#kitCarousel .carousel-item').forEach(function(slide){
		var stockEl = getSlideStockEl(slide);
		setStock(stockEl, getStock(stockEl));
	});
	checkActiveSoldOut();
	updatePayEnabled();
	renderCart();
})();
JS;
	}
}
