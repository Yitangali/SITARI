<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login - SITARI</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
	<style>
		body {
			min-height: 100vh;
			display: flex;
			align-items: center;
			background: linear-gradient(135deg, #1e3c72, #2a5298);
		}
		.login-card { border: none; border-radius: 1rem; }
	</style>
</head>
<body>
<div class="container">
	<div class="row justify-content-center">
		<div class="col-md-5 col-lg-4">
			<div class="card login-card shadow-lg">
				<div class="card-body p-4">
					<div class="text-center mb-4">
						<i class="fa-solid fa-warehouse fa-2x text-primary"></i>
						<h3 class="fw-bold mt-2 mb-0">SITARI</h3>
						<small class="text-muted">Sistem Informasi Inventaris<br>Desa Kembangkuning</small>
					</div>

					<?php if (!empty($error)): ?>
						<div class="alert alert-danger py-2"><?= $error ?></div>
					<?php endif; ?>

					<?= form_open('login') ?>
						<div class="mb-3">
							<label class="form-label">Username</label>
							<input type="text" name="username" class="form-control" value="<?= set_value('username') ?>" required autofocus>
						</div>
						<div class="mb-3">
							<label class="form-label">Password</label>
							<input type="password" name="password" class="form-control" required>
						</div>
						<button type="submit" class="btn btn-primary w-100">
							<i class="fa-solid fa-right-to-bracket"></i> Masuk
						</button>
					<?= form_close() ?>
				</div>
			</div>
		</div>
	</div>
</div>
</body>
</html>
