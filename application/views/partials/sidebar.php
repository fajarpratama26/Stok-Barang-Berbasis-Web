<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
	<a class="sidebar-brand d-flex flex-column align-items-center justify-content-center"
		href="<?= base_url('dashboard') ?>" style="margin-top: 35px; margin-bottom: 40px;">
		<div class="sidebar-brand-icon mb-2">
			<img src="<?= base_url('sb-admin/img/logopjd.png') ?>" alt="Logo Toko" style="max-width: 100px;">
		</div>
		<style>
			.bg-gradient-primary {
				background-color: #9c1d1d !important;
				background-image: linear-gradient(180deg, #9c1d1d 10%, #6b0f0f 100%) !important;
				background-size: cover !important;
			}

			.sidebar-dark .sidebar-brand {
				color: #fff !important;
			}

			.sidebar-dark .nav-link {
				color: #fff !important;
			}

			.sidebar-dark .nav-link:hover {
				background-color: rgba(255, 255, 255, 0.1);
			}

			.sidebar-dark .nav-item.active>.nav-link {
				background-color: rgba(255, 255, 255, 0.2);
			}
		</style>
		<div class="sidebar-brand-text text-center font-weight-bold">
			PUTRA JAYA DAGING
		</div>
	</a>
	<hr class="sidebar-divider my-0">
	<li class="nav-item <?= $aktif == 'dashboard' ? 'active' : '' ?>">
		<a class="nav-link" href="<?= base_url('dashboard') ?>">
			<i class="fas fa-fw fa-tachometer-alt"></i>
			<span>Dashboard</span></a>
	</li>
	<hr class="sidebar-divider">

	<div class="sidebar-heading">
		Master
	</div>

	<li class="nav-item <?= $aktif == 'petugas' ? 'active' : '' ?>">
		<a class="nav-link" href="<?= base_url('petugas') ?>">
			<i class="fas fa-fw fa-users"></i>
			<span>Data Petugas</span></a>
	</li>

	<li class="nav-item <?= $aktif == 'daging' ? 'active' : '' ?>">
		<a class="nav-link" href="<?= base_url('daging') ?>">
			<i class="fas fa-fw fa-box"></i>
			<span>Stok Daging</span></a>
	</li>

	<li class="nav-item <?= $aktif == 'customer' ? 'active' : '' ?>">
		<a class="nav-link" href="<?= base_url('customer') ?>">
			<i class="fas fa-fw fa-user"></i>
			<span>Data Customer</span></a>
	</li>

	<li class="nav-item <?= $aktif == 'supplier' ? 'active' : '' ?>">
		<a class="nav-link" href="<?= base_url('supplier') ?>">
			<i class="fas fa-fw fa-user"></i>
			<span>Data Supplier</span></a>
	</li>


	<!-- Divider -->
	<hr class="sidebar-divider">

	<div class="sidebar-heading">
		Transaksi
	</div>

	<li class="nav-item <?= $aktif == 'penerimaan' ? 'active' : '' ?>">
		<a class="nav-link" href="<?= base_url('penerimaan') ?>">
			<i class="fas fa-fw fa-file-invoice"></i>
			<span>Transaksi Penerimaan</span></a>
	</li>

	<li class="nav-item <?= $aktif == 'pengeluaran' ? 'active' : '' ?>">
		<a class="nav-link" href="<?= base_url('pengeluaran') ?>">
			<i class="fas fa-fw fa-file-invoice"></i>
			<span>Transaksi Pengeluaran</span></a>
	</li>

	<hr class="sidebar-divider">
	<?php if ($this->session->login['role'] == 'admin'): ?>
		<!-- Heading -->
		<div class="sidebar-heading">
			Pengaturan
		</div>

		<li class="nav-item <?= $aktif == 'pengguna' ? 'active' : '' ?>">
			<a class="nav-link" href="<?= base_url('pengguna') ?>">
				<i class="fas fa-fw fa-users"></i>
				<span>Data Admin</span></a>
		</li>

		<li class="nav-item <?= $aktif == 'toko' ? 'active' : '' ?>">
			<a class="nav-link" href="<?= base_url('toko') ?>">
				<i class="fas fa-fw fa-building"></i>
				<span>Profil Toko</span></a>
		</li>
		<!-- Divider -->
	<?php endif; ?>
	<hr class="sidebar-divider d-none d-md-block">

	<!-- Sidebar Toggler (Sidebar) -->
	<div class="text-center d-none d-md-inline">
		<button class="rounded-circle border-0" id="sidebarToggle"></button>
	</div>
</ul>