<?php

class ProductsModel extends Model
{
	private string $sessionKey = 'mock_products';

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
					'name' => 'Taladro Inalámbrico',
					'model' => 'TX-18V',
					'image' => 'product-placeholder.svg',
					'stock' => 15,
					'price' => 1299.00,
					'specs' => '18V, 2 baterías, maletín incluido'
				],
				[
					'id' => 2,
					'name' => 'Esmeril Angular',
					'model' => 'EA-900',
					'image' => 'product-placeholder.svg',
					'stock' => 8,
					'price' => 899.00,
					'specs' => '900W, disco 4.5"'
				],
				[
					'id' => 3,
					'name' => 'Juego de Dados',
					'model' => 'JD-40',
					'image' => 'product-placeholder.svg',
					'stock' => 25,
					'price' => 549.00,
					'specs' => '40 piezas, cromo vanadio'
				],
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
		foreach ($this->getAll() as $p) {
			if ((int)$p['id'] === $id) {
				return $p;
			}
		}
		return null;
	}

	public function create(array $data): int
	{
		$items = $this->getAll();
		$maxId = 0;
		foreach ($items as $p) {
			$maxId = max($maxId, (int)$p['id']);
		}
		$newId = $maxId + 1;

		$items[] = [
			'id' => $newId,
			'name' => (string)($data['name'] ?? ''),
			'model' => (string)($data['model'] ?? ''),
			'image' => (string)($data['image'] ?? 'product-placeholder.svg'),
			'stock' => (int)($data['stock'] ?? 0),
			'price' => (float)($data['price'] ?? 0),
			'specs' => (string)($data['specs'] ?? ''),
		];

		$_SESSION[$this->sessionKey] = $items;
		return $newId;
	}

	public function update(int $id, array $data): bool
	{
		$items = $this->getAll();
		foreach ($items as &$p) {
			if ((int)$p['id'] !== $id) {
				continue;
			}

			$p['name'] = (string)($data['name'] ?? $p['name']);
			$p['model'] = (string)($data['model'] ?? $p['model']);
			$p['stock'] = (int)($data['stock'] ?? $p['stock']);
			$p['price'] = (float)($data['price'] ?? $p['price']);
			$p['specs'] = (string)($data['specs'] ?? $p['specs']);
			return $this->persist($items);
		}
		unset($p);
		return false;
	}

	public function delete(int $id): bool
	{
		$items = $this->getAll();
		$before = count($items);
		$items = array_values(array_filter($items, fn($p) => (int)$p['id'] !== $id));
		if (count($items) === $before) {
			return false;
		}
		return $this->persist($items);
	}

	private function persist(array $items): bool
	{
		$_SESSION[$this->sessionKey] = array_values($items);
		return true;
	}
}
