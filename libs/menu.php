<?php
$menuItems = [
	'Inicio' => [
		'icon' => 'bi-house-door',
		'type' => 'link',
		'link' => '/home',
		'permissions' => []
	],
	'Marcas' => [
		'icon' => 'bi-award',
		'type' => 'link',
		'link' => '/brands/list',
		'permissions' => ['all', 'view_brands']
	],
	'Articulos' => [
		'icon' => 'bi-basket2',
		'type' => 'link',
		'link' => '/articles/list',
		'permissions' => ['all', 'view_articles']
	],
	'Sucursales' => [
		'icon' => 'bi-shop',
		'type' => 'link',
		'link' => '/stores/list',
		'permissions' => ['all', 'view_stores']
	],
	'Ventas' => [
		'icon' => 'bi-cart2',
		'type' => 'link',
		'link' => '/sales/list',
		'permissions' => ['all', 'view_sales']
	],
	'Inventario' => [
		'icon' => 'bi-clipboard',
		'type' => 'link',
		'link' => '/inventory/list',
		'permissions' => ['all', 'view_inventory']
	],
	'Kits' => [
		'icon' => 'bi-grid-1x2',
		'type' => 'link',
		'link' => '/kits/list',
		'permissions' => ['all', 'view_kits']
	],
	'Compras' => [
		'icon' => 'bi-grid-1x2',
		'type' => 'link',
		'link' => '/shopping/list',
		'permissions' => ['all', 'view_shopping']
	],
	'Usuarios' => [
		'icon' => 'bi-people',
		'type' => 'submenu',
		'submenus' => [
			'Listado' => [
				'link' => '/users/list',
				'permissions' => ['all', 'view_users']
			],
			'Roles' => [
				'link' => '/roles/list',
				'permissions' => ['all', 'view_roles']
			]
		]
	],
];
