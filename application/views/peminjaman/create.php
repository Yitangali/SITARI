<h5 class="fw-bold mb-3"><i class="fa-solid fa-plus"></i> Buat Peminjaman</h5>

<div class="card shadow-sm">
	<div class="card-body">
		<?= form_open('peminjaman/simpan') ?>
			<div class="row g-3 mb-3">
				<div class="col-md-6">
					<label class="form-label">Peminjam</label>
					<select name="id_peminjam" class="form-select" required>
						<option value="">-- Pilih Peminjam --</option>
						<?php foreach ($peminjam as $p): ?>
							<option value="<?= $p['id_peminjam'] ?>"><?= htmlspecialchars($p['nama']) ?> - <?= htmlspecialchars($p['no_hp']) ?></option>
						<?php endforeach; ?>
					</select>
					<small class="text-muted">
						Peminjam belum terdaftar? <a href="<?= site_url('peminjaman/peminjam/tambah') ?>">Tambah data peminjam</a> dulu.
					</small>
				</div>
				<div class="col-md-3">
					<label class="form-label">Waktu Mulai</label>
					<input type="datetime-local" name="datetime_mulai" class="form-control" required>
				</div>
				<div class="col-md-3">
					<label class="form-label">Waktu Selesai (rencana)</label>
					<input type="datetime-local" name="datetime_selesai" class="form-control" required>
				</div>
			</div>

			<label class="form-label fw-bold">Pilih Aset yang Dipinjam</label>
			<div class="table-responsive">
				<table class="table table-bordered align-middle">
					<thead class="table-light">
						<tr>
							<th style="width:40px"></th>
							<th>Nama Aset</th>
							<th>Kategori</th>
							<th style="width:120px">Tersedia</th>
							<th style="width:140px">Jumlah Pinjam</th>
							<th style="width:160px">Biaya (Rp)</th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($aset)): ?>
							<tr><td colspan="6" class="text-center text-muted py-3">Tidak ada aset yang tersedia untuk dipinjam.</td></tr>
						<?php else: ?>
							<?php foreach ($aset as $a): ?>
							<tr>
								<td class="text-center">
									<input type="checkbox" class="form-check-input chk-aset" name="id_aset[]" value="<?= $a['id_aset'] ?>"
										onchange="
											document.getElementById('jml_<?= $a['id_aset'] ?>').disabled = !this.checked;
											document.getElementById('biaya_<?= $a['id_aset'] ?>').disabled = !this.checked;
										">
								</td>
								<td><?= htmlspecialchars($a['nama_aset']) ?></td>
								<td><span class="badge bg-secondary"><?= ucfirst($a['nama_kategori']) ?></span></td>
								<td><?= $a['jumlah_tersedia'] ?></td>
								<td>
									<input type="number" id="jml_<?= $a['id_aset'] ?>" name="jumlah[]" class="form-control form-control-sm"
										min="1" max="<?= $a['jumlah_tersedia'] ?>" value="1" disabled>
								</td>
								<td>
									<input type="number" id="biaya_<?= $a['id_aset'] ?>" name="biaya_rp[]" class="form-control form-control-sm"
										min="0" step="1000" value="0" disabled>
								</td>
							</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<div class="mt-3">
				<button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Peminjaman</button>
				<a href="<?= site_url('peminjaman') ?>" class="btn btn-outline-secondary">Batal</a>
			</div>
		<?= form_close() ?>
	</div>
</div>

<script>
// Aktifkan input jumlah & biaya hanya jika baris terkait dicentang, dan pastikan
// input yang tidak dicentang tidak ikut terkirim.
document.querySelector('form').addEventListener('submit', function () {
	document.querySelectorAll('.chk-aset').forEach(function (chk) {
		var checked = chk.checked;
		document.getElementById('jml_' + chk.value).disabled = !checked;
		document.getElementById('biaya_' + chk.value).disabled = !checked;
	});
});
</script>