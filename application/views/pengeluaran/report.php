<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title><?= $title ?></title>
	<style>
		body {
			font-family: Arial, sans-serif;
			font-size: 12px;
		}

		.text-center {
			text-align: center;
		}

		.kop {
			margin-bottom: 10px;
		}

		.kop img {
			float: left;
		}

		.kop h2,
		.kop p {
			margin: 0;
		}

		.kop .header-text {
			text-align: center;
		}

		.clearfix::after {
			content: "";
			display: table;
			clear: both;
		}

		table {
			width: 100%;
			border-collapse: collapse;
			margin-top: 10px;
		}

		table,
		th,
		td {
			border: 1px solid black;
		}

		th,
		td {
			padding: 5px;
			text-align: left;
		}

		hr {
			border: 1px solid black;
			margin: 10px 0;
		}
	</style>
</head>

<body>

	<!-- Kop Laporan -->
	<div class="kop clearfix">
		<img src="<?= 'file:///' . realpath(FCPATH . 'sb-admin/img/logo.png'); ?>" width="80">
		<div class="header-text">
			<h2><strong>PUTRA JAYA DAGING</strong></h2>
			<p>Jl. Kranggan Jl. Matador No.33, Jatirangga, Kec. Jatisampurna, Kota Bks, Jawa Barat 17434</p>
			<p>Telp: 0813-8258-8119| Email: putrajayadaging@gmail.com</p>
		</div>
	</div>

	<hr>

	<!-- Judul Laporan -->
	<h3 class="text-center"><?= $title ?></h3>

	<table>
		<thead>
			<tr>
				<td>No Keluar</td>
				<td>Nama Petugas</td>
				<td>Nama Customer</td>
				<td>Tanggal Keluar</td>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($all_pengeluaran as $pengeluaran): ?>
				<tr>
					<td><?= $pengeluaran->no_keluar ?></td>
					<td><?= $pengeluaran->nama_petugas ?></td>
					<td><?= $pengeluaran->nama_customer ?></td>
					<td><?= $pengeluaran->tgl_keluar ?> Pukul <?= $pengeluaran->jam_keluar ?></td>
				</tr>
			<?php endforeach ?>
		</tbody>
	</table>
	</div>
</body>

</html>