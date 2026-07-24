<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<title><?= $title ?> - #<?= $pinjam['id_pinjam'] ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
		body { font-family: "Times New Roman", Times, serif; font-size: 14px; color: #000; }
		.surat-container { max-width: 800px; margin: 30px auto; padding: 40px; background: #fff; border: 1px solid #ccc; }
		.kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 25px; }
		.kop-surat h4, .kop-surat h5 { margin: 0; }
		table.info td { padding: 3px 6px; vertical-align: top; }
		table.rincian th, table.rincian td { border: 1px solid #000; padding: 6px 8px; }
		.ttd { margin-top: 60px; }
		.ttd .box { width: 220px; text-align: center; }
		@media print {
			.no-print { display: none !important; }
			.surat-container { border: none; margin: 0; }
		}
	</style>
</head>
<body>
<div class="container no-print pt-3">
	<button class="btn btn-primary mb-3" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak Surat</button>
	<a href="<?= site_url('peminjaman/detail/' . $pinjam['id_pinjam']) ?>" class="btn btn-outline-secondary mb-3">Kembali ke Detail</a>
</div>

<div class="surat-container">
	<div class="kop-surat">
		<h4 class="fw-bold">PEMERINTAH DESA KEMBANGKUNING</h4>
		<h5>SITARI - Sistem Informasi Inventaris Desa Kembangkuning</h5>
	</div>

	<h5 class="text-center text-decoration-underline mb-1">
		SURAT TANDA <?= $pinjam['status'] === 'dikembalikan' ? 'KEMBALI' : 'PINJAM' ?>
	</h5>
	<p class="text-center mb-4">Nomor: <?= str_pad($pinjam['id_pinjam'], 4, '0', STR_PAD_LEFT) ?>/SITARI/<?= date('Y') ?></p>

	<p>Yang bertanda tangan di bawah ini menerangkan bahwa aset milik Desa Kembangkuning telah
		<?= $pinjam['status'] === 'dikembalikan' ? 'dikembalikan oleh' : 'dipinjam oleh' ?> pihak berikut:</p>

	<table class="info mb-3">
		<tr><td style="width:160px">Nama</td><td>: <?= htmlspecialchars($pinjam['nama_peminjam']) ?></td></tr>
		<tr><td>Alamat</td><td>: <?= htmlspecialchars($pinjam['alamat'] ?? '-') ?></td></tr>
		<tr><td>No. HP</td><td>: <?= htmlspecialchars($pinjam['no_hp']) ?></td></tr>
		<tr><td>Waktu Mulai</td><td>: <?= date('d-m-Y H:i', strtotime($pinjam['datetime_mulai'])) ?> WIB</td></tr>
		<tr><td>Waktu Selesai</td><td>: <?= date('d-m-Y H:i', strtotime($pinjam['datetime_selesai'])) ?> WIB</td></tr>
	</table>

	<p class="mb-2">Dengan rincian aset sebagai berikut:</p>
	<table class="table rincian mb-4">
		<thead>
			<tr><th>No</th><th>Kode</th><th>Nama Aset</th><th>Kategori</th><th>Jumlah</th></tr>
		</thead>
		<tbody>
			<?php foreach ($detail as $i => $d): ?>
			<tr>
				<td><?= $i + 1 ?></td>
				<td><?= htmlspecialchars($d['kode_aset']) ?></td>
				<td><?= htmlspecialchars($d['nama_aset']) ?></td>
				<td><?= ucfirst($d['nama_kategori']) ?></td>
				<td><?= htmlspecialchars($d['jumlah']) ?></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<p>Demikian surat ini dibuat untuk digunakan sebagaimana mestinya.</p>

	<div class="d-flex justify-content-end">
		<p>Kembangkuning, <?= $tanggal_cetak ?></p>
	</div>

	<div class="d-flex justify-content-between ttd">
		<div class="box">
			<p>Pihak <?= $pinjam['status'] === 'dikembalikan' ? 'yang Mengembalikan' : 'Peminjam' ?></p>
			<br><br><br>
			<p class="mb-0">(<?= htmlspecialchars($pinjam['nama_peminjam']) ?>)</p>
		</div>
		<div class="box">
			<p>Petugas Desa</p>
			<br><br><br>
			<p class="mb-0">(............................)</p>
		</div>
	</div>
</div>
</body>
</html>
