<h5 class="fw-bold mb-3">Tambah Data Peminjam</h5>

<div class="card shadow-sm">
	<div class="card-body">
		<?= form_open('peminjaman/peminjam/simpan') ?>
			<div class="row g-3">
				<div class="col-md-6">
					<label class="form-label">Nama</label>
					<input type="text" name="nama" class="form-control" required value="<?= set_value('nama') ?>">
				</div>
				<div class="col-md-6">
					<label class="form-label">No HP</label>
					<input type="text" name="no_hp" class="form-control" required value="<?= set_value('no_hp') ?>">
				</div>
				<div class="col-12">
					<label class="form-label">Alamat</label>
					<textarea name="alamat" class="form-control" rows="2"><?= set_value('alamat') ?></textarea>
				</div>
			</div>
			<div class="mt-4">
				<button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
				<a href="<?= site_url('peminjaman/peminjam') ?>" class="btn btn-outline-secondary">Batal</a>
			</div>
		<?= form_close() ?>
	</div>
</div>
