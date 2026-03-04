<!DOCTYPE html>
<html lang="es">
<?php echo $this->getHeadContent(); ?>

<body class="no-sidebar <?php echo $this->getBodyClass(); ?>" <?php echo $this->getBodyAttributes(); ?>>
	<?php echo $this->getMessages(); ?>

	<nav class="navbar navbar-expand-lg bg-dark fixed-top" style="box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);">
		<div class="container position-relative">
			<a class="navbar-brand text-white fw-semibold" href="/">
				<i class="bi bi-grid-1x2 me-2"></i>
				<span>Sistema</span>
			</a>

			<!-- Botón eliminado: flujo de rifa no aplica -->

			<button class="navbar-toggler bg-body d-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<!-- Menú para desktop (vacío por ahora) -->
			<div class="collapse navbar-collapse" id="navbarNav"></div>
		</div>
	</nav>

	<div style="margin-top: 8%;">