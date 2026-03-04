<?php

require_once 'models/ProductsModel.php';

class KitsModel extends Model
{
	private string $sessionKey = 'mock_kits';

	public function __construct()
	{
		parent::__construct();
		$this->seed();
	}

	private function seed(): void
	{
		if (!isset($_SESSION[$this->sessionKey]) || !is_array($_SESSION[$this->sessionKey]) || count($_SESSION[$this->sessionKey]) === 0) {
			$_SESSION[$this->sessionKey] = [
				[
					'id' => 1,
					'name' => 'Kit Herramientas Rápidas',
					'code' => 'demo-kit-001',
					'items' => [
						['product_id' => 1, 'qty' => 2],
						['product_id' => 2, 'qty' => 1],
						['product_id' => 3, 'qty' => 3],
					]
				]
			];
		}
	}

	public function getAll(): array
	{
		$this->seed();
		return array_values($_SESSION[$this->sessionKey]);
	}

	public function getById(int $id): ?array
	{
		foreach ($this->getAll() as $k) {
			if ((int)$k['id'] === $id) {
				return $k;
			}
		}
		return null;
	}

	public function getByCode(string $code): ?array
	{
		$code = trim($code);
		if ($code === '') {
			return null;
		}

		foreach ($this->getAll() as $k) {
			if (strcasecmp((string)$k['code'], $code) === 0) {
				return $k;
			}
		}
		return null;
	}

	public function create(array $data): int
	{
		$items = $this->getAll();
		$maxId = 0;
		foreach ($items as $k) {
			$maxId = max($maxId, (int)$k['id']);
		}
		$newId = $maxId + 1;

		$name = trim((string)($data['name'] ?? ''));
		$code = trim((string)($data['code'] ?? ''));
		if ($code === '') {
			$code = $this->generateCode();
		}

		$kit = [
			'id' => $newId,
			'name' => $name !== '' ? $name : ('Kit #' . $newId),
			'code' => $this->sanitizeCode($code),
			'items' => (array)($data['items'] ?? []),
		];

		$items[] = $kit;
		$_SESSION[$this->sessionKey] = $items;
		return $newId;
	}

	public function update(int $id, array $data): bool
	{
		$items = $this->getAll();
		foreach ($items as &$k) {
			if ((int)$k['id'] !== $id) {
				continue;
			}
			$name = trim((string)($data['name'] ?? $k['name']));
			$code = trim((string)($data['code'] ?? $k['code']));

			$k['name'] = $name !== '' ? $name : $k['name'];
			$k['code'] = $this->sanitizeCode($code);
			$k['items'] = (array)($data['items'] ?? $k['items']);
			return $this->persist($items);
		}
		unset($k);
		return false;
	}

	public function delete(int $id): bool
	{
		$items = $this->getAll();
		$before = count($items);
		$items = array_values(array_filter($items, fn($k) => (int)$k['id'] !== $id));
		if (count($items) === $before) {
			return false;
		}
		return $this->persist($items);
	}

	public function expandItems(array $kit): array
	{
		$productsModel = new ProductsModel();
		$out = [];
		foreach ((array)($kit['items'] ?? []) as $item) {
			$productId = (int)($item['product_id'] ?? 0);
			$qty = (int)($item['qty'] ?? 0);
			if ($productId <= 0 || $qty <= 0) {
				continue;
			}
			$product = $productsModel->getById($productId);
			if (!$product) {
				continue;
			}
			$out[] = [
				'product_id' => $productId,
				'qty' => $qty,
				'product' => $product,
			];
		}
		return $out;
	}

	private function persist(array $items): bool
	{
		$_SESSION[$this->sessionKey] = array_values($items);
		return true;
	}

	private function generateCode(): string
	{
		$rand = bin2hex(random_bytes(3));
		return 'kit-' . $rand;
	}

	private function sanitizeCode(string $code): string
	{
		$code = strtolower(trim($code));
		$code = preg_replace('/\s+/', '-', $code);
		$code = preg_replace('/[^a-z0-9\-]/', '', $code);
		$code = preg_replace('/\-+/', '-', $code);
		$code = trim($code, '-');
		return $code !== '' ? $code : $this->generateCode();
	}
}
