<div class="d-flex justify-content-between align-items-center mb-3">
	<h5 class="fw-bold mb-0"><i class="fa-solid fa-file-lines"></i> Detail Peminjaman #<?= $pinjam['id_pinjam'] ?></h5>
	<a href="<?= site_url('peminjaman') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
</div>

<div class="row g-4">
	<div class="col-lg-7">
		<div class="card shadow-sm mb-3">
			<div class="card-header bg-white fw-bold">Informasi Peminjam</div>
			<div class="card-body">
				<table class="table table-borderless mb-0">
					<tr><td class="text-muted" style="width:160px">Nama</td><td>: <?= htmlspecialchars($pinjam['nama_peminjam']) ?></td></tr>
					<tr><td class="text-muted">Alamat</td><td>: <?= htmlspecialchars($pinjam['alamat'] ?? '-') ?></td></tr>
					<tr><td class="text-muted">No HP</td><td>: <?= htmlspecialchars($pinjam['no_hp']) ?></td></tr>
					<tr><td class="text-muted">Waktu Mulai</td><td>: <?= date('d-m-Y H:i', strtotime($pinjam['datetime_mulai'])) ?></td></tr>
					<tr><td class="text-muted">Waktu Selesai</td><td>: <?= date('d-m-Y H:i', strtotime($pinjam['datetime_selesai'])) ?></td></tr>
					<tr><td class="text-muted">Status</td><td>: <span class="badge badge-status-<?= $pinjam['status'] ?>"><?= ucfirst($pinjam['status']) ?></span></td></tr>
				</table>
			</div>
		</div>

		<div class="card shadow-sm">
			<div class="card-header bg-white fw-bold">Aset yang Dipinjam</div>
			<div class="card-body p-0">
				<table class="table mb-0 align-middle">
					<thead class="table-light">
						<tr><th>Kode</th><th>Nama Aset</th><th>Kategori</th><th>Jumlah</th><th>Biaya</th></tr>
					</thead>
					<tbody>
						<?php foreach ($detail as $d): ?>
						<tr>
							<td><?= htmlspecialchars($d['kode_aset']) ?></td>
							<td><?= htmlspecialchars($d['nama_aset']) ?></td>
							<td><?= ucfirst($d['nama_kategori']) ?></td>
							<td><?= htmlspecialchars($d['jumlah']) ?></td>
							<td>Rp <?= number_format($d['biaya_rp'] ?? 0, 0, ',', '.') ?></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<?php
				$total_biaya = 0;
				foreach ($detail as $d) {
					$total_biaya += (int) ($d['biaya_rp'] ?? 0);
				}
			?>
			<div class="card-footer bg-white text-end fw-bold">
				Total Biaya: Rp <?= number_format($total_biaya, 0, ',', '.') ?>
			</div>
		</div>
	</div>

	<div class="col-lg-5">
		<div class="card shadow-sm">
			<div class="card-header bg-white fw-bold">Aksi</div>
			<div class="card-body">

				<?php if ($pinjam['status'] === 'menunggu'): ?>
					<p class="text-muted small">Setujui peminjaman ini untuk mengubah status menjadi <b>dipinjam</b> dan mencetak surat tanda pinjam.</p>
					<?= form_open('peminjaman/status/' . $pinjam['id_pinjam']) ?>
						<input type="hidden" name="status" value="dipinjam">
						<button type="submit" class="btn btn-primary w-100 mb-2"><i class="fa-solid fa-check"></i> Setujui &amp; Tandai Dipinjam</button>
					<?= form_close() ?>
				<?php endif; ?>

				<?php if ($pinjam['status'] === 'dipinjam'): ?>
					<p class="text-muted small">Proses pengembalian untuk mengubah status menjadi <b>dikembalikan</b> dan mencetak surat tanda kembali.</p>
					<?= form_open('peminjaman/kembalikan/' . $pinjam['id_pinjam']) ?>
						<div class="mb-2">
							<label class="form-label">Waktu Kembali Aktual</label>
							<input type="datetime-local" name="waktu_kembali" class="form-control">
						</div>
						<button type="submit" class="btn btn-success w-100 mb-2"><i class="fa-solid fa-box-open"></i> Input Pengembalian</button>
					<?= form_close() ?>
				<?php endif; ?>

				<?php if (in_array($pinjam['status'], array('dipinjam', 'dikembalikan'), TRUE)): ?>
					<a href="<?= site_url('peminjaman/surat/' . $pinjam['id_pinjam']) ?>" target="_blank" class="btn btn-outline-dark w-100 mb-2">
						<i class="fa-solid fa-print"></i> Cetak Surat Tanda <?= $pinjam['status'] === 'dikembalikan' ? 'Kembali' : 'Pinjam' ?>
					</a>
				<?php endif; ?>

				<hr>
				<label class="form-label fw-bold">Ubah Status Manual</label>
				<?= form_open('peminjaman/status/' . $pinjam['id_pinjam']) ?>
					<div class="input-group">
						<select name="status" class="form-select">
							<option value="menunggu" <?= $pinjam['status'] === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
							<option value="dipinjam" <?= $pinjam['status'] === 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
							<option value="dikembalikan" <?= $pinjam['status'] === 'dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
						</select>
						<button type="submit" class="btn btn-outline-secondary">Update</button>
					</div>
				<?= form_close() ?>
			</div>
		</div>
	</div>
</div>