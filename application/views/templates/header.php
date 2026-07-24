<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>SITARI - <?= isset($title) ? htmlspecialchars($title) : 'Sistem Informasi Inventaris' ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
	<style>
		body { background-color: #f4f6f9; }
		.navbar-brand { font-weight: 700; letter-spacing: .5px; }
		.card-menu { transition: transform .15s ease; }
		.card-menu:hover { transform: translateY(-4px); }
		.badge-status-menunggu { background-color: #6c757d; }
		.badge-status-dipinjam { background-color: #0d6efd; }
		.badge-status-dikembalikan { background-color: #198754; }
	</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
	<div class="container-fluid">
		<a class="navbar-brand" href="<?= site_url('home') ?>">SITARI <small class="fw-normal">- Desa Kembangkuning</small></a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navMain">
			<ul class="navbar-nav me-auto">
				<li class="nav-item"><a class="nav-link" href="<?= site_url('home') ?>"><i class="fa-solid fa-house"></i> Home</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= site_url('inventaris') ?>"><i class="fa-solid fa-boxes-stacked"></i> Inventaris</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= site_url('peminjaman') ?>"><i class="fa-solid fa-right-left"></i> Peminjaman</a></li>
				<?php if (isset($user) && $user['role'] === 'admin'): ?>
				<li class="nav-item"><a class="nav-link" href="<?= site_url('user') ?>"><i class="fa-solid fa-users-gear"></i> Kelola User</a></li>
				<?php endif; ?>
			</ul>
			<ul class="navbar-nav">
				<li class="nav-item d-flex align-items-center text-light me-3">
					<i class="fa-solid fa-user me-1"></i> <?= isset($user) ? htmlspecialchars($user['nama']) . ' (' . htmlspecialchars($user['role']) . ')' : '' ?>
				</li>
				<li class="nav-item"><a class="nav-link" href="<?= site_url('logout') ?>"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
			</ul>
		</div>
	</div>
</nav>
<div class="container-fluid py-4 px-4">
	<?php if ($this->session->flashdata('success')): ?>
		<div class="alert alert-success alert-dismissible fade show" role="alert">
			<?= $this->session->flashdata('success') ?>
			<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
		</div>
	<?php endif; ?>
	<?php if ($this->session->flashdata('error')): ?>
		<div class="alert alert-danger alert-dismissible fade show" role="alert">
			<?= $this->session->flashdata('error') ?>
			<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
		</div>
	<?php endif; ?>
</div>
