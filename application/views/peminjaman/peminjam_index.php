<div class="d-flex justify-content-between align-items-center mb-3">
	<h5 class="fw-bold mb-0"><i class="fa-solid fa-address-book"></i> Data Peminjam</h5>
	<div class="d-flex gap-2">
		<a href="<?= site_url('peminjaman') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
		<a href="<?= site_url('peminjaman/peminjam/tambah') ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Peminjam</a>
	</div>
</div>

<div class="card shadow-sm mb-3">
	<div class="card-body">
		<?= form_open('peminjaman/peminjam', array('method' => 'get', 'class' => 'row g-2')) ?>
			<div class="col-md-4">
				<input type="text" name="keyword" class="form-control" placeholder="Cari nama / no HP..." value="<?= htmlspecialchars($keyword ?? '') ?>">
			</div>
			<div class="col-md-2">
				<button type="submit" class="btn btn-outline-secondary w-100"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
			</div>
		<?= form_close() ?>
	</div>
</div>

<div class="card shadow-sm">
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead class="table-light">
					<tr><th>Nama</th><th>Alamat</th><th>No HP</th></tr>
				</thead>
				<tbody>
					<?php if (empty($peminjam)): ?>
						<tr><td colspan="3" class="text-center text-muted py-4">Belum ada data peminjam.</td></tr>
					<?php else: ?>
						<?php foreach ($peminjam as $p): ?>
						<tr>
							<td><?= htmlspecialchars($p['nama']) ?></td>
							<td><?= htmlspecialchars($p['alamat'] ?? '-') ?></td>
							<td><?= htmlspecialchars($p['no_hp']) ?></td>
						</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
