<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
	<h5 class="fw-bold mb-0"><i class="fa-solid fa-right-left"></i> Peminjaman</h5>
	<div class="d-flex gap-2">
		<a href="<?= site_url('peminjaman/peminjam') ?>" class="btn btn-outline-secondary">
			<i class="fa-solid fa-address-book"></i> Data Peminjam
		</a>
		<a href="<?= site_url('peminjaman/tambah') ?>" class="btn btn-primary">
			<i class="fa-solid fa-plus"></i> Buat Peminjaman
		</a>
	</div>
</div>

<div class="mb-3">
	<div class="btn-group">
		<a href="<?= site_url('peminjaman') ?>" class="btn btn-sm btn-outline-dark <?= !$status ? 'active' : '' ?>">Semua</a>
		<a href="<?= site_url('peminjaman?status=menunggu') ?>" class="btn btn-sm btn-outline-secondary <?= $status === 'menunggu' ? 'active' : '' ?>">Menunggu</a>
		<a href="<?= site_url('peminjaman?status=dipinjam') ?>" class="btn btn-sm btn-outline-primary <?= $status === 'dipinjam' ? 'active' : '' ?>">Dipinjam</a>
		<a href="<?= site_url('peminjaman?status=dikembalikan') ?>" class="btn btn-sm btn-outline-success <?= $status === 'dikembalikan' ? 'active' : '' ?>">Dikembalikan</a>
	</div>
</div>

<div class="card shadow-sm">
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead class="table-light">
					<tr>
						<th>#</th>
						<th>Peminjam</th>
						<th>No HP</th>
						<th>Mulai</th>
						<th>Selesai</th>
						<th>Status</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($list)): ?>
						<tr><td colspan="7" class="text-center text-muted py-4">Belum ada data peminjaman.</td></tr>
					<?php else: ?>
						<?php foreach ($list as $row): ?>
						<tr>
							<td><?= $row['id_pinjam'] ?></td>
							<td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
							<td><?= htmlspecialchars($row['no_hp']) ?></td>
							<td><?= date('d-m-Y H:i', strtotime($row['datetime_mulai'])) ?></td>
							<td><?= date('d-m-Y H:i', strtotime($row['datetime_selesai'])) ?></td>
							<td><span class="badge badge-status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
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
