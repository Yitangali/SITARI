<div class="row g-4">
	<!-- Sisi kiri: menu akses fitur utama -->
	<div class="col-lg-4">
		<h5 class="fw-bold mb-3">Menu Utama</h5>
		<div class="d-grid gap-3">
			<a href="<?= site_url('inventaris') ?>" class="card card-menu text-decoration-none shadow-sm">
				<div class="card-body d-flex align-items-center">
					<i class="fa-solid fa-boxes-stacked fa-2x text-primary me-3"></i>
					<div>
						<div class="fw-bold text-dark">Inventaris Aset</div>
						<small class="text-muted">
							<?= $user['role'] === 'admin' ? 'Kelola data bangunan, ruang, dan barang' : 'Lihat data bangunan, ruang, dan barang' ?>
						</small>
					</div>
				</div>
			</a>
			<a href="<?= site_url('peminjaman') ?>" class="card card-menu text-decoration-none shadow-sm">
				<div class="card-body d-flex align-items-center">
					<i class="fa-solid fa-right-left fa-2x text-success me-3"></i>
					<div>
						<div class="fw-bold text-dark">Peminjaman</div>
						<small class="text-muted">Buat &amp; kelola peminjaman bangunan/ruang/barang</small>
					</div>
				</div>
			</a>
			<?php if ($user['role'] === 'admin'): ?>
			<a href="<?= site_url('user') ?>" class="card card-menu text-decoration-none shadow-sm">
				<div class="card-body d-flex align-items-center">
					<i class="fa-solid fa-users-gear fa-2x text-secondary me-3"></i>
					<div>
						<div class="fw-bold text-dark">Kelola User</div>
						<small class="text-muted">Tambah, ubah, hapus akun admin/operator</small>
					</div>
				</div>
			</a>
			<?php endif; ?>
		</div>
	</div>

	<!-- Sisi kanan: tabel aset yang sedang dipinjam -->
	<div class="col-lg-8">
		<div class="card shadow-sm">
			<div class="card-header bg-white fw-bold">
				<i class="fa-solid fa-clock-rotate-left"></i> Sedang Dipinjam
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover mb-0 align-middle">
						<thead class="table-light">
							<tr>
								<th>Peminjam</th>
								<th>Nama Aset</th>
								<th>Jumlah</th>
								<th>Biaya</th>
								<th>Mulai Dipinjam</th>
								<th>Selesai (Rencana)</th>
								<th></th>
							</tr>
						</thead>
						<tbody>
							<?php if (empty($sedang_dipinjam)): ?>
								<tr><td colspan="7" class="text-center text-muted py-4">Tidak ada aset yang sedang dipinjam saat ini.</td></tr>
							<?php else: ?>
								<?php foreach ($sedang_dipinjam as $row): ?>
								<tr>
									<td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
									<td><?= htmlspecialchars($row['nama_aset']) ?></td>
									<td><?= htmlspecialchars($row['jumlah']) ?></td>
									<td>Rp <?= number_format($row['biaya_rp'] ?? 0, 0, ',', '.') ?></td>
									<td><?= date('d-m-Y H:i', strtotime($row['datetime_mulai'])) ?></td>
									<td><?= date('d-m-Y H:i', strtotime($row['datetime_selesai'])) ?></td>
									<td>
										<a href="<?= site_url('peminjaman/detail/' . $row['id_pinjam']) ?>" class="btn btn-sm btn-outline-primary">Detail</a>
									</td>
								</tr>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>