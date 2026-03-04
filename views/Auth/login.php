<div class="container py-5">
	<div class="row justify-content-center">
		<div class="col-12 col-md-8 col-lg-5">
			<div class="card shadow-sm">
				<div class="card-header">
					<h1 class="h4 mb-0 text-center">Iniciar Sesión</h1>
				</div>
				<div class="card-body p-4">
					<ul class="nav nav-tabs" id="loginTabs" role="tablist">
						<li class="nav-item" role="presentation">
							<button class="nav-link active" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin" type="button" role="tab">Admin</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="cliente-tab" data-bs-toggle="tab" data-bs-target="#cliente" type="button" role="tab">Cliente</button>
						</li>
					</ul>

					<div class="tab-content pt-3">
						<div class="tab-pane fade show active" id="admin" role="tabpanel">
							<form method="POST" action="/auth/loginAdmin" autocomplete="off">
								<div class="mb-3">
									<label for="username" class="form-label">Usuario</label>
									<input type="text" id="username" name="username" class="form-control" required autocomplete="username" />
								</div>
								<div class="mb-3">
									<label for="password" class="form-label">Contraseña</label>
									<div class="input-group">
										<input type="password" id="password" name="password" class="form-control" required autocomplete="current-password" />
										<button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Mostrar/ocultar contraseña">
											<i class="fas fa-eye" id="eyeIcon"></i>
										</button>
									</div>
								</div>
								<button type="submit" class="btn btn-primary w-100">Entrar</button>
								<div class="form-text mt-2">Mock: <span class="fw-semibold">admin</span> / <span class="fw-semibold">admin123</span></div>
							</form>
						</div>

						<div class="tab-pane fade" id="cliente" role="tabpanel">
							<form method="POST" action="/auth/loginCliente" autocomplete="off">
								<div class="mb-3">
									<label for="access_code" class="form-label">Código de Acceso</label>
									<input type="text" id="access_code" name="access_code" class="form-control" required placeholder="Ej: demo-kit-001" />
									<div class="form-text">Mock: <span class="fw-semibold">demo-kit-001</span></div>
								</div>
								<button type="submit" class="btn btn-success w-100">Ver Kit</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>