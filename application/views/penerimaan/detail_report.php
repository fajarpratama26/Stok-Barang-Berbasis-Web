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
			<p>Telp: 0813-8258-8119 | Email: putrajayadaging@gmail.com</p>
		</div>
	</div>

	<hr>

	<!-- Judul Laporan -->
	<h3 class="text-center"><?= $title ?></h3>

	<table>
		<tr>
			<td><strong>No Terima</strong></td>
			<td>:</td>
			<td><?= $penerimaan->no_terima ?></td>
		</tr>
		<tr>
			<td><strong>Nama Petugas</strong></td>
			<td>:</td>
			<td><?= $penerimaan->nama_petugas ?></td>
		</tr>
		<tr>
			<td><strong>Nama Supplier</strong></td>
			<td>:</td>
			<td><?= $penerimaan->nama_supplier ?></td>
		</tr>
		<tr>
			<td><strong>Waktu Terima</strong></td>
			<td>:</td>
			<td><?= $penerimaan->tgl_terima ?> - <?= $penerimaan->jam_terima ?></td>
		</tr>
	</table>
	</div>
	</div>
	<hr>
	<div class="row">
		<div class="col-md-12">
			<table class="table table-bordered">
				<thead>
					<tr>
						<td><strong>No</strong></td>
						<td><strong>Nama Daging</strong></td>
						<td><strong>Jumlah</strong></td>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($all_detail_terima as $detail_terima): ?>
						<tr>
							<td><?= $no++ ?></td>
							<td><?= $detail_terima->nama_daging ?></td>
							<td><?= $detail_terima->jumlah ?> 	<?= strtolower($detail_terima->satuan) ?></td>
						</tr>
					<?php endforeach ?>
				</tbody>
			</table>
		</div>
	</div>
</body>

</html>