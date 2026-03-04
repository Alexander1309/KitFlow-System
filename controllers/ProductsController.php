<?php

class ProductsController extends Controller
{
	private array $args;
	private ProductsModel $productsModel;

	public function __construct($args)
	{
		parent::__construct();
		$this->args = is_array($args) ? $args : [];

		require_once 'models/ProductsModel.php';
		$this->productsModel = new ProductsModel();
	}

	public function list(): void
	{
		$this->requireRoles([1]);

		$products = $this->productsModel->getAll();

		$this->view->render('Products/list', [
			'pageTitle' => 'Productos',
			'useSidebar' => true,
			'products' => $products,
		]);
	}

	public function create(): void
	{
		$this->requireRoles([1]);

		if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
			$name = trim((string)($_POST['name'] ?? ''));
			$model = trim((string)($_POST['model'] ?? ''));
			$stock = (int)($_POST['stock'] ?? 0);
			$price = (float)($_POST['price'] ?? 0);
			$specs = trim((string)($_POST['specs'] ?? ''));

			if ($name === '' || $model === '') {
				$this->setMessageAndRedirect('error', 'Nombre y modelo son obligatorios.', '/products/create');
			}

			$this->productsModel->create([
				'name' => $name,
				'model' => $model,
				'stock' => $stock,
				'price' => $price,
				'specs' => $specs,
			]);

			$this->setMessageAndRedirect('success', 'Producto creado.', '/products/list');
		}

		$this->view->render('Products/form', [
			'pageTitle' => 'Crear Producto',
			'useSidebar' => true,
			'mode' => 'create',
			'product' => null,
		]);
	}

	public function edit(): void
	{
		$this->requireRoles([1]);

		$id = (int)($this->args[0] ?? 0);
		if ($id <= 0) {
			$this->setMessageAndRedirect('error', 'Producto inválido.', '/products/list');
		}

		$product = $this->productsModel->getById($id);
		if (!$product) {
			$this->setMessageAndRedirect('error', 'Producto no encontrado.', '/products/list');
		}

		if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
			$name = trim((string)($_POST['name'] ?? ''));
			$model = trim((string)($_POST['model'] ?? ''));
			$stock = (int)($_POST['stock'] ?? 0);
			$price = (float)($_POST['price'] ?? 0);
			$specs = trim((string)($_POST['specs'] ?? ''));

			if ($name === '' || $model === '') {
				$this->setMessageAndRedirect('error', 'Nombre y modelo son obligatorios.', '/products/edit/' . $id);
			}

			$this->productsModel->update($id, [
				'name' => $name,
				'model' => $model,
				'stock' => $stock,
				'price' => $price,
				'specs' => $specs,
			]);

			$this->setMessageAndRedirect('success', 'Producto actualizado.', '/products/list');
		}

		$this->view->render('Products/form', [
			'pageTitle' => 'Editar Producto',
			'useSidebar' => true,
			'mode' => 'edit',
			'product' => $product,
		]);
	}

	public function delete(): void
	{
		$this->requireRoles([1]);
		$this->requireMethod('POST');

		$id = (int)($this->args[0] ?? 0);
		if ($id <= 0) {
			$this->setMessageAndRedirect('error', 'Producto inválido.', '/products/list');
		}

		$ok = $this->productsModel->delete($id);
		if (!$ok) {
			$this->setMessageAndRedirect('error', 'No se pudo eliminar (no encontrado).', '/products/list');
		}

		$this->setMessageAndRedirect('success', 'Producto eliminado.', '/products/list');
	}
}
