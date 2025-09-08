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

		.kop {
			text-align: center;
			margin-bottom: 10px;
		}

		.kop img {
			float: left;
			width: 80px;
			height: auto;
		}

		.kop h2,
		.kop p {
			margin: 0;
			padding: 0;
		}

		.clearfix::after {
			content: "";
			display: table;
			clear: both;
		}

		hr {
			border: 2px solid black;
			margin-top: 10px;
			margin-bottom: 10px;
		}

		table {
			width: 100%;
			border-collapse: collapse;
			margin-top: 15px;
		}

		th,
		td {
			border: 1px solid black;
			padding: 8px;
			text-align: center;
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
			<p>Telp: 0813-8258-8119 | Email: putrajayadaging@gmail.com</p>
		</div>
	</div>


	<hr>

	<h3 style="text-align: center; margin-top: 20px;"><?= $title ?></h3>

	<table>
		<thead>
			<tr>
				<th>No</th>
				<th>Kode</th>
				<th>Nama</th>
				<th>Username</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($all_petugas as $petugas): ?>
				<tr>
					<td><?= $no++ ?></td>
					<td><?= $petugas->kode ?></td>
					<td><?= $petugas->nama_petugas ?></td>
					<td><?= $petugas->username ?></td>
				</tr>
			<?php endforeach ?>
		</tbody>
	</table>

</body>

</html>