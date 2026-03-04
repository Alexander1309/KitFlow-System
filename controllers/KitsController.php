<?php

class KitsController extends Controller
{
	private array $args;
	private KitsModel $kitsModel;
	private ProductsModel $productsModel;

	public function __construct($args)
	{
		parent::__construct();
		$this->args = is_array($args) ? $args : [];

		require_once 'models/KitsModel.php';
		require_once 'models/ProductsModel.php';
		$this->kitsModel = new KitsModel();
		$this->productsModel = new ProductsModel();
	}

	public function list(): void
	{
		$this->requireRoles([1]);

		$kits = $this->kitsModel->getAll();
		foreach ($kits as &$k) {
			$k['items_expanded'] = $this->kitsModel->expandItems($k);
		}
		unset($k);

		$this->view->render('Kits/list', [
			'pageTitle' => 'Kits',
			'useSidebar' => true,
			'kits' => $kits,
		]);
	}

	public function create(): void
	{
		$this->requireRoles([1]);

		$products = $this->productsModel->getAll();

		if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
			$name = trim((string)($_POST['name'] ?? ''));
			$code = trim((string)($_POST['code'] ?? ''));
			$items = $this->parseItemsFromPost($products);

			if ($name === '') {
				$this->setMessageAndRedirect('error', 'El nombre del kit es obligatorio.', '/kits/create');
			}
			if (count($items) === 0) {
				$this->setMessageAndRedirect('error', 'Selecciona al menos un producto con cantidad > 0.', '/kits/create');
			}

			$this->kitsModel->create([
				'name' => $name,
				'code' => $code,
				'items' => $items,
			]);

			$this->setMessageAndRedirect('success', 'Kit creado.', '/kits/list');
		}

		$this->view->render('Kits/form', [
			'pageTitle' => 'Crear Kit',
			'useSidebar' => true,
			'mode' => 'create',
			'kit' => null,
			'products' => $products,
			'selected' => [],
		]);
	}

	public function edit(): void
	{
		$this->requireRoles([1]);

		$id = (int)($this->args[0] ?? 0);
		if ($id <= 0) {
			$this->setMessageAndRedirect('error', 'Kit inválido.', '/kits/list');
		}

		$kit = $this->kitsModel->getById($id);
		if (!$kit) {
			$this->setMessageAndRedirect('error', 'Kit no encontrado.', '/kits/list');
		}

		$products = $this->productsModel->getAll();
		$selected = [];
		foreach ((array)($kit['items'] ?? []) as $item) {
			$pid = (int)($item['product_id'] ?? 0);
			$qty = (int)($item['qty'] ?? 0);
			if ($pid > 0 && $qty > 0) {
				$selected[$pid] = $qty;
			}
		}

		if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
			$name = trim((string)($_POST['name'] ?? ''));
			$code = trim((string)($_POST['code'] ?? ''));
			$items = $this->parseItemsFromPost($products);

			if ($name === '') {
				$this->setMessageAndRedirect('error', 'El nombre del kit es obligatorio.', '/kits/edit/' . $id);
			}
			if (count($items) === 0) {
				$this->setMessageAndRedirect('error', 'Selecciona al menos un producto con cantidad > 0.', '/kits/edit/' . $id);
			}

			$this->kitsModel->update($id, [
				'name' => $name,
				'code' => $code,
				'items' => $items,
			]);

			$this->setMessageAndRedirect('success', 'Kit actualizado.', '/kits/list');
		}

		$this->view->render('Kits/form', [
			'pageTitle' => 'Editar Kit',
			'useSidebar' => true,
			'mode' => 'edit',
			'kit' => $kit,
			'products' => $products,
			'selected' => $selected,
		]);
	}

	public function delete(): void
	{
		$this->requireRoles([1]);
		$this->requireMethod('POST');

		$id = (int)($this->args[0] ?? 0);
		if ($id <= 0) {
			$this->setMessageAndRedirect('error', 'Kit inválido.', '/kits/list');
		}

		$ok = $this->kitsModel->delete($id);
		if (!$ok) {
			$this->setMessageAndRedirect('error', 'No se pudo eliminar (no encontrado).', '/kits/list');
		}

		$this->setMessageAndRedirect('success', 'Kit eliminado.', '/kits/list');
	}

	private function parseItemsFromPost(array $products): array
	{
		$productIds = $_POST['product_id'] ?? [];
		$quantities = $_POST['qty'] ?? [];

		if (!is_array($productIds) || !is_array($quantities)) {
			return [];
		}

		$validProductIds = array_map(fn($p) => (int)$p['id'], $products);
		$items = [];
		for ($i = 0; $i < count($productIds); $i++) {
			$pid = (int)($productIds[$i] ?? 0);
			$qty = (int)($quantities[$i] ?? 0);
			if ($pid <= 0 || $qty <= 0) {
				continue;
			}
			if (!in_array($pid, $validProductIds, true)) {
				continue;
			}
			$items[] = ['product_id' => $pid, 'qty' => $qty];
		}
		return $items;
	}
}
