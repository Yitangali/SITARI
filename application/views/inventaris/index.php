<div class="d-flex justify-content-between align-items-center mb-3">
	<h5 class="fw-bold mb-0"><i class="fa-solid fa-boxes-stacked"></i> Inventaris Aset</h5>
	<?php if ($user['role'] === 'admin'): ?>
	<a href="<?= site_url('inventaris/tambah') ?>" class="btn btn-primary">
		<i class="fa-solid fa-plus"></i> Tambah Aset
	</a>
	<?php endif; ?>
</div>

<div class="card shadow-sm mb-3">
	<div class="card-body">
		<?= form_open('inventaris', array('method' => 'get', 'class' => 'row g-2')) ?>
			<div class="col-md-4">
				<input type="text" name="keyword" class="form-control" placeholder="Cari nama / kode aset..." value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>">
			</div>
			<div class="col-md-3">
				<select name="id_kategori" class="form-select">
					<option value="">-- Semua Kategori --</option>
					<?php foreach ($kategori as $k): ?>
						<option value="<?= $k['id_kategori'] ?>" <?= (($filters['id_kategori'] ?? '') == $k['id_kategori']) ? 'selected' : '' ?>>
							<?= ucfirst($k['nama_kategori']) ?>
						</option>
					<?php endforeach; ?>
				</select>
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
					<tr>
						<th>Kode</th>
						<th>Nama Aset</th>
						<th>Kategori</th>
						<th>Lokasi</th>
						<th>Kondisi</th>
						<th>Total</th>
						<th>Tersedia</th>
						<th>Bisa Dipinjam</th>
						<?php if ($user['role'] === 'admin'): ?><th>Aksi</th><?php endif; ?>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($aset)): ?>
						<tr><td colspan="9" class="text-center text-muted py-4">Belum ada data aset.</td></tr>
					<?php else: ?>
						<?php foreach ($aset as $a): ?>
						<tr>
							<td><?= htmlspecialchars($a['kode_aset']) ?></td>
							<td><?= htmlspecialchars($a['nama_aset']) ?></td>
							<td><span class="badge bg-secondary"><?= ucfirst($a['nama_kategori']) ?></span></td>
							<td><?= htmlspecialchars($a['nama_lokasi']) ?></td>
							<td><?= htmlspecialchars($a['nama_kondisi']) ?></td>
							<td><?= $a['jumlah_total'] ?></td>
							<td><?= $a['jumlah_tersedia'] ?></td>
							<td><?= $a['bisa_dipinjam'] ? '<span class="badge bg-success">Ya</span>' : '<span class="badge bg-secondary">Tidak</span>' ?></td>
							<?php if ($user['role'] === 'admin'): ?>
							<td>
								<a href="<?= site_url('inventaris/edit/' . $a['id_aset']) ?>" class="btn btn-sm btn-outline-warning"><i class="fa-solid fa-pen"></i></a>
								<a href="<?= site_url('inventaris/hapus/' . $a['id_aset']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus aset ini?')"><i class="fa-solid fa-trash"></i></a>
							</td>
							<?php endif; ?>
						</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
