<div class="d-flex justify-content-between align-items-center mb-3">
	<h5 class="fw-bold mb-0"><i class="fa-solid fa-users-gear"></i> Kelola User</h5>
	<a href="<?= site_url('user/tambah') ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah User</a>
</div>

<div class="card shadow-sm">
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead class="table-light">
					<tr>
						<th>Nama</th>
						<th>Username</th>
						<th>Role</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($users as $u): ?>
					<tr>
						<td><?= htmlspecialchars($u['nama']) ?></td>
						<td><?= htmlspecialchars($u['username']) ?></td>
						<td><span class="badge bg-<?= $u['role'] === 'admin' ? 'danger' : 'primary' ?>"><?= ucfirst($u['role']) ?></span></td>
						<td>
							<a href="<?= site_url('user/edit/' . $u['id_user']) ?>" class="btn btn-sm btn-outline-warning"><i class="fa-solid fa-pen"></i></a>
							<a href="<?= site_url('user/hapus/' . $u['id_user']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus user ini?')"><i class="fa-solid fa-trash"></i></a>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
