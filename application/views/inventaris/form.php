<h5 class="fw-bold mb-3"><?= $aset ? 'Ubah Aset' : 'Tambah Aset' ?></h5>

<div class="card shadow-sm">
	<div class="card-body">
		<?= form_open($aset ? 'inventaris/update/' . $aset['id_aset'] : 'inventaris/simpan') ?>
			<div class="row g-3">
				<div class="col-md-4">
					<label class="form-label">Kode Aset</label>
					<input type="text" id="kode_aset_preview" class="form-control" readonly
						value="<?= $aset ? htmlspecialchars($aset['kode_aset']) : '-- pilih kategori dahulu --' ?>">
					<small class="text-muted">
						<?= $aset
							? 'Kode aset tidak dapat diubah.'
							: 'Dibuat otomatis: BG (bangunan) / RU (ruang) / BR (barang) + nomor urut.' ?>
					</small>
				</div>
				<div class="col-md-8">
					<label class="form-label">Nama Aset</label>
					<input type="text" name="nama_aset" class="form-control" required
						value="<?= htmlspecialchars($aset['nama_aset'] ?? set_value('nama_aset')) ?>">
				</div>

				<div class="col-md-4">
					<label class="form-label">Kategori</label>
					<select name="id_kategori" id="id_kategori" class="form-select" required>
						<option value="">-- Pilih --</option>
						<?php foreach ($kategori as $k): ?>
							<option value="<?= $k['id_kategori'] ?>" <?= (($aset['id_kategori'] ?? '') == $k['id_kategori']) ? 'selected' : '' ?>>
								<?= ucfirst($k['nama_kategori']) ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-4">
					<label class="form-label">Lokasi</label>
					<select name="id_lokasi" class="form-select" required>
						<option value="">-- Pilih --</option>
						<?php foreach ($lokasi as $l): ?>
							<option value="<?= $l['id_lokasi'] ?>" <?= (($aset['id_lokasi'] ?? '') == $l['id_lokasi']) ? 'selected' : '' ?>>
								<?= ucfirst($l['nama_lokasi']) ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-4">
					<label class="form-label">Kondisi</label>
					<select name="id_kondisi" class="form-select" required>
						<option value="">-- Pilih --</option>
						<?php foreach ($kondisi as $ko): ?>
							<option value="<?= $ko['id_kondisi'] ?>" <?= (($aset['id_kondisi'] ?? '') == $ko['id_kondisi']) ? 'selected' : '' ?>>
								<?= ucfirst($ko['nama_kondisi']) ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="col-md-3">
					<label class="form-label">Jumlah Total</label>
					<input type="number" min="0" name="jumlah_total" class="form-control" required
						value="<?= htmlspecialchars($aset['jumlah_total'] ?? 0) ?>">
					<?php if ($aset): ?>
						<small class="text-muted">Tersedia saat ini: <?= $aset['jumlah_tersedia'] ?></small>
					<?php endif; ?>
				</div>
				<div class="col-md-3">
					<label class="form-label">Tahun Perolehan</label>
					<input type="number" name="tahun_perolehan" class="form-control" min="1900" max="2100"
						value="<?= htmlspecialchars($aset['tahun_perolehan'] ?? '') ?>">
				</div>
				<div class="col-md-3">
					<label class="form-label">Sumber Dana</label>
					<input type="text" name="sumber_dana" class="form-control"
						value="<?= htmlspecialchars($aset['sumber_dana'] ?? '') ?>">
				</div>
				<div class="col-md-3">
					<label class="form-label">Harga (Rp)</label>
					<input type="number" name="harga" class="form-control" min="0"
						value="<?= htmlspecialchars($aset['harga'] ?? '') ?>">
				</div>

				<div class="col-12">
					<label class="form-label">Keterangan</label>
					<textarea name="keterangan" class="form-control" rows="2"><?= htmlspecialchars($aset['keterangan'] ?? '') ?></textarea>
				</div>

				<div class="col-12 form-check ms-1">
					<input type="checkbox" name="bisa_dipinjam" id="bisa_dipinjam" class="form-check-input"
						<?= !empty($aset['bisa_dipinjam']) ? 'checked' : '' ?>>
					<label for="bisa_dipinjam" class="form-check-label">Aset ini bisa dipinjam</label>
				</div>
			</div>

			<div class="mt-4">
				<button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
				<a href="<?= site_url('inventaris') ?>" class="btn btn-outline-secondary">Batal</a>
			</div>
		<?= form_close() ?>
	</div>
</div>

<?php if (!$aset): ?>
<script>
	// Preview kode aset otomatis saat kategori dipilih (hanya di form tambah)
	document.getElementById('id_kategori').addEventListener('change', function () {
		var idKategori = this.value;
		var preview = document.getElementById('kode_aset_preview');

		if (!idKategori) {
			preview.value = '-- pilih kategori dahulu --';
			return;
		}

		preview.value = 'memuat...';

		fetch('<?= site_url('inventaris/preview-kode') ?>/' + idKategori)
			.then(function (res) { return res.json(); })
			.then(function (data) {
				preview.value = data.kode ? data.kode : '-- kategori tidak valid --';
			})
			.catch(function () {
				preview.value = '(kode akan dibuat otomatis saat disimpan)';
			});
	});
</script>
<?php endif; ?>

