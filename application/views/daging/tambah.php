<!DOCTYPE html>
<html lang="en">

<head>
	<?php $this->load->view('partials/head.php') ?>
</head>

<body id="page-top">
	<div id="wrapper">
		<!-- load sidebar -->
		<?php $this->load->view('partials/sidebar.php') ?>

		<div id="content-wrapper" class="d-flex flex-column">
			<div id="content" data-url="<?= base_url('daging') ?>">
				<!-- load Topbar -->
				<?php $this->load->view('partials/topbar.php') ?>

				<div class="container-fluid">
					<div class="clearfix">
						<div class="float-left">
							<h1 class="h3 m-0 text-gray-800"><?= $title ?></h1>
						</div>
						<div class="float-right">
							<a href="<?= base_url('daging') ?>" class="btn btn-secondary btn-sm"><i
									class="fa fa-reply"></i>&nbsp;&nbsp;Kembali</a>
						</div>
					</div>
					<hr>
					<div class="row">
						<div class="col-md-6">
							<div class="card shadow">
								<div class="card-header"><strong>Isi Form Dibawah Ini!</strong></div>
								<div class="card-body">
									<form action="<?= base_url('daging/proses_tambah') ?>" id="form-tambah"
										method="POST">
										<div class="form-row">
											<div class="form-group col-md-6">
												<label for="kode_daging"><strong>Kode Daging</strong></label>
												<input type="text" name="kode_daging" placeholder="Masukkan Kode Daging"
													autocomplete="off" class="form-control" required
													value="<?= mt_rand(10000000, 99999999) ?>" maxlength="8" readonly>
											</div>
											<div class="form-group col-md-6">
												<label for="nama_daging"><strong>Nama Daging</strong></label>
												<!--Baru diganti-->
												<input type="text" name="nama_daging" placeholder="Masukkan Nama Daging"
													autocomplete="off" class="form-control" required>
											</div>
										</div>
										<div class="form-row">
											<div class="form-group col-md-6">
												<label for="stok"><strong>Stok</strong></label>
												<input type="number" name="stok" placeholder="Masukkan Stok"
													autocomplete="off" class="form-control" required>
											</div>
											<div class="form-group col-md-6">
												<label for="satuan"><strong>Satuan</strong></label>
												<select name="satuan" id="satuan" class="form-control" required>
													<option value="">-- Silahkan Pilih --</option>
													<option value="pcs">GRAM</option>
													<!--biasa buat kemasan kecil, misal 250g, 500g.-->
													<option value="kg">KILOGRAM</option>
													<!-- paling sering dipakai, contohnya 1kg, 1.5kg, dst. -->
													<option value="ons">ONS</option>
													<!--kadang masih dipakai di pasar tradisional. -->
													<option value="ekor">EKOR</option>
													<!-- misal 1 ekor ayam, 1/2 ekor SAPI.-->
													<option value="potong">POTONG</option>
													<!--bisa berarti 1 bagian ayam (dada, paha, sayap), atau 1 irisan daging sapi-->
													<option value="ikat">IKAT/BUNTEL</option>
													<!-- kadang buat jeroan atau tulang, dibungkus sekilo-an.-->
													<option value="butir">BUTIR/BUAH</option>
													<!--kadang dipake buat bakso/nugget-->
												</select>
											</div>
										</div>
										<hr>
										<div class="form-group">
											<button type="submit" class="btn btn-primary"><i
													class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
											<button type="reset" class="btn btn-danger"><i
													class="fa fa-times"></i>&nbsp;&nbsp;Batal</button>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- load footer -->
			<?php $this->load->view('partials/footer.php') ?>
		</div>
	</div>
	<?php $this->load->view('partials/js.php') ?>
</body>

</html>