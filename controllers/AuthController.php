<?php

class AuthController extends Controller
{
	private $args;

	public function __construct($args)
	{
		parent::__construct();
		$this->args = $args;
	}

	public function index()
	{
		if (isset($_SESSION['user_id'])) {
			$role = (int)($_SESSION['id_rol'] ?? $_SESSION['user_role'] ?? 0);
			if ($role === 1) {
				header('Location: /dashboard');
				exit();
			}
			if ($role === 2 && !empty($_SESSION['kit_code'])) {
				header('Location: /kit/' . rawurlencode((string)$_SESSION['kit_code']));
				exit();
			}
		}

		$this->view->render('Auth/login', [
			"pageTitle" => "Iniciar Sesión",
			"useLogin" => true
		], ["auth.js"]);
	}

	public function loginAdmin(): void
	{
		$this->requireMethod('POST');

		$username = trim((string)($_POST['username'] ?? ''));
		$password = (string)($_POST['password'] ?? '');

		if ($username === '' || $password === '') {
			$this->setMessageAndRedirect('error', 'Ingresa usuario y contraseña.', '/auth');
		}

		// Mock admin: admin / admin123
		if ($username !== 'admin' || $password !== 'admin123') {
			$this->setMessageAndRedirect('error', 'Credenciales inválidas.', '/auth');
		}

		$_SESSION['id'] = 1;
		$_SESSION['user_id'] = 1;
		$_SESSION['username'] = 'admin';
		$_SESSION['user_role'] = 1;
		$_SESSION['id_rol'] = 1;
		$_SESSION['user_role_name'] = 'Admin';

		$this->setMessageAndRedirect('success', 'Bienvenido, admin.', '/dashboard');
	}

	public function loginCliente(): void
	{
		$this->requireMethod('POST');

		$accessCode = trim((string)($_POST['access_code'] ?? ''));
		if ($accessCode === '') {
			$this->setMessageAndRedirect('error', 'Ingresa tu código de acceso.', '/auth');
		}

		require_once 'models/KitsModel.php';
		$kitsModel = new KitsModel();
		$kit = $kitsModel->getByCode($accessCode);

		if (!$kit) {
			$this->setMessageAndRedirect('error', 'Código inválido o kit no encontrado.', '/auth');
		}

		$_SESSION['id'] = 200;
		$_SESSION['user_id'] = 200;
		$_SESSION['username'] = 'cliente';
		$_SESSION['user_role'] = 2;
		$_SESSION['id_rol'] = 2;
		$_SESSION['user_role_name'] = 'Cliente';
		$_SESSION['kit_code'] = $kit['code'];

		header('Location: /kit/' . rawurlencode((string)$kit['code']));
		exit();
	}

	public function logout(): void
	{
		// Limpieza simple de sesión
		$_SESSION = [];
		if (ini_get('session.use_cookies')) {
			$params = session_get_cookie_params();
			setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
		}
		session_destroy();

		header('Location: /auth');
		exit();
	}
}
