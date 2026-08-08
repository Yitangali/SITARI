<?php
	// Nomor surat otomatis: 000.1.4/{no urut}/SITARI/007/{tahun}
	// {no urut} mengikuti id_pinjam (auto-increment DB, jadi otomatis bertambah setiap transaksi baru)
	$no_urut = $pinjam['id_pinjam'];
	$nomor_surat = '000.1.4/' . $no_urut . '/SITARI/007/' . date('Y');

	// Hitung total biaya dari seluruh aset yang dipinjam
	$total_biaya = 0;
	foreach ($detail as $d) {
		$total_biaya += (int) ($d['biaya_rp'] ?? 0);
	}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<title><?= $title ?> - #<?= $pinjam['id_pinjam'] ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
		body { font-family: "Times New Roman", Times, serif; font-size: 14px; color: #000; }
		.surat-container { max-width: 800px; margin: 30px auto; padding: 40px; background: #fff; border: 1px solid #ccc; }

		.kop-surat { border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 25px; }
		.kop-surat table { width: 100%; border-collapse: collapse; }
		.kop-surat td.logo { width: 90px; vertical-align: middle; }
		.kop-surat td.logo img { width: 80px; height: 80px; object-fit: contain; }
		.kop-surat td.judul { text-align: center; vertical-align: middle; }
		.kop-surat h4, .kop-surat h5, .kop-surat p { margin: 0; }
		.kop-surat h4 { font-size: 20px; letter-spacing: .5px; }
		.kop-surat h5 { font-size: 15px; font-weight: normal; }
		.kop-surat .alamat { font-size: 12px; margin-top: 2px; }

		table.info td { padding: 3px 6px; vertical-align: top; }
		table.rincian th, table.rincian td { border: 1px solid #000; padding: 6px 8px; }
		table.rincian tfoot td { border: 1px solid #000; padding: 6px 8px; font-weight: bold; }

		.ttd { margin-top: 60px; }
		.ttd .box { width: 220px; text-align: center; }

		/* Input nama peminjam/petugas dibuat menyatu dengan garis tanda tangan */
		.ttd-input {
			width: 100%;
			text-align: center;
			border: none;
			border-bottom: 1px solid #000;
			background: transparent;
			font-family: inherit;
			font-size: 14px;
			padding: 2px 4px 4px;
			outline: none;
		}
		.ttd-input::placeholder { color: #999; font-style: italic; }

		@media print {
			.no-print { display: none !important; }
			.surat-container { border: none; margin: 0; }
			.ttd-input { border-bottom: 1px solid #000; }
		}
	</style>
</head>
<body>
<div class="container no-print pt-3">
	<button class="btn btn-primary mb-3" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak Surat</button>
	<a href="<?= site_url('peminjaman/detail/' . $pinjam['id_pinjam']) ?>" class="btn btn-outline-secondary mb-3">Kembali ke Detail</a>
	<p class="text-muted small">Isi kolom "Nama Petugas" di bagian tanda tangan sebelum menekan Cetak Surat.</p>
</div>

<div class="surat-container">
	<div class="kop-surat">
		<table>
			<tr>
				<td class="logo">
					<img src="<?= base_url('assets/img/logo-kab-magelang.jpg') ?>" alt="Logo Kab Magelang">
				</td>
				<td class="judul">
					<h5>PEMERINTAH KABUPATEN MAGELANG</h5>
					<h5>KECAMATAN WINDUSARI</h5>
					<h4 class="fw-bold">DESA KEMBANGKUNING</h4>
					<p class="alamat">Alamat: Jl. Kyai A'rof Jalan Raya Bandongan, Windusari, 56152</p>
				</td>
				<td width="90"></td>
			</tr>
		</table>
	</div>

	<h5 class="text-center text-decoration-underline mb-1">
		SURAT TANDA <?= $pinjam['status'] === 'dikembalikan' ? 'KEMBALI' : 'PINJAM' ?>
	</h5>
	<p class="text-center mb-4">Nomor: <?= $nomor_surat ?></p>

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
			<tr><th>No</th><th>Kode</th><th>Nama Aset</th><th>Kategori</th><th>Jumlah</th><th>Biaya</th></tr>
		</thead>
		<tbody>
			<?php foreach ($detail as $i => $d): ?>
			<tr>
				<td><?= $i + 1 ?></td>
				<td><?= htmlspecialchars($d['kode_aset']) ?></td>
				<td><?= htmlspecialchars($d['nama_aset']) ?></td>
				<td><?= ucfirst($d['nama_kategori']) ?></td>
				<td><?= htmlspecialchars($d['jumlah']) ?></td>
				<td>Rp <?= number_format($d['biaya_rp'] ?? 0, 0, ',', '.') ?></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
		<tfoot>
			<tr>
				<td colspan="5" class="text-end">Total Biaya</td>
				<td>Rp <?= number_format($total_biaya, 0, ',', '.') ?></td>
			</tr>
		</tfoot>
	</table>

	<p>Demikian surat ini dibuat untuk digunakan sebagaimana mestinya.</p>

	<div class="d-flex justify-content-end">
		<p>Kembangkuning, <?= $tanggal_cetak ?></p>
	</div>

	<div class="d-flex justify-content-between ttd">
		<div class="box">
			<p>Pihak <?= $pinjam['status'] === 'dikembalikan' ? 'yang Mengembalikan' : 'Peminjam' ?></p>
			<br><br>
			<input type="text" class="ttd-input" value="<?= htmlspecialchars($pinjam['nama_peminjam']) ?>" readonly>
		</div>
		<div class="box">
			<p>Petugas Desa</p>
			<br><br>
			<input type="text" class="ttd-input" placeholder="Nama Petugas">
		</div>
	</div>
</div>
</body>
</html>
