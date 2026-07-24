<h5 class="fw-bold mb-3"><?= $edit_user ? 'Ubah User' : 'Tambah User' ?></h5>

<div class="card shadow-sm">
	<div class="card-body">
		<?= form_open($edit_user ? 'user/update/' . $edit_user['id_user'] : 'user/simpan') ?>
			<div class="row g-3">
				<div class="col-md-6">
					<label class="form-label">Nama</label>
					<input type="text" name="nama" class="form-control" required
						value="<?= htmlspecialchars($edit_user['nama'] ?? set_value('nama')) ?>">
				</div>
				<div class="col-md-6">
					<label class="form-label">Username</label>
					<input type="text" name="username" class="form-control" required
						value="<?= htmlspecialchars($edit_user['username'] ?? set_value('username')) ?>">
				</div>
				<div class="col-md-6">
					<label class="form-label">Password <?= $edit_user ? '(kosongkan jika tidak ingin mengubah)' : '' ?></label>
					<input type="password" name="password" class="form-control" <?= $edit_user ? '' : 'required' ?> minlength="6">
				</div>
				<div class="col-md-6">
					<label class="form-label">Role</label>
					<select name="role" class="form-select" required>
						<option value="admin" <?= (($edit_user['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
						<option value="operator" <?= (($edit_user['role'] ?? '') === 'operator') ? 'selected' : '' ?>>Operator</option>
					</select>
				</div>
			</div>
			<div class="mt-4">
				<button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
				<a href="<?= site_url('user') ?>" class="btn btn-outline-secondary">Batal</a>
			</div>
		<?= form_close() ?>
	</div>
</div>
