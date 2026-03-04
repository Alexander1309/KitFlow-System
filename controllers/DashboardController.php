<?php

class DashboardController extends Controller
{
	private array $args;

	public function __construct($args)
	{
		parent::__construct();
		$this->args = is_array($args) ? $args : [];
	}

	public function index(): void
	{
		$this->requireRoles([1]);

		require_once 'models/ProductsModel.php';
		require_once 'models/KitsModel.php';

		$productsModel = new ProductsModel();
		$kitsModel = new KitsModel();

		$this->view->render('Dashboard/index', [
			'pageTitle' => 'Dashboard',
			'useSidebar' => true,
			'productsCount' => count($productsModel->getAll()),
			'kitsCount' => count($kitsModel->getAll()),
		]);
	}
}
