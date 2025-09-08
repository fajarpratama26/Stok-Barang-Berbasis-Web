<?php

use Dompdf\Dompdf;

class Daging extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		if ($this->session->login['role'] != 'petugas' && $this->session->login['role'] != 'admin')
			redirect();
		$this->data['aktif'] = 'daging';
		$this->load->model('M_daging', 'm_daging');
	}

	public function index()
	{
		$this->data['title'] = 'Stok Daging';
		$this->data['all_daging'] = $this->m_daging->lihat();
		$this->data['no'] = 1;

		$this->load->view('daging/lihat', $this->data);
	}

	public function tambah()
	{
		if ($this->session->login['role'] == 'petugas') {
			$this->session->set_flashdata('error', 'Tambah data hanya untuk admin!');
			redirect('dashboard');
		}

		$this->data['title'] = 'Tambah Daging';

		$this->load->view('daging/tambah', $this->data);
	}

	public function proses_tambah()
	{
		if ($this->session->login['role'] == 'petugas') {
			$this->session->set_flashdata('error', 'Tambah data hanya untuk admin!');
			redirect('dashboard');
		}

		$data = [
			'kode_daging' => $this->input->post('kode_daging'),
			'nama_daging' => $this->input->post('nama_daging'),
			'stok' => $this->input->post('stok'),
			'satuan' => $this->input->post('satuan'),
		];

		if ($this->m_daging->tambah($data)) {
			$this->session->set_flashdata('success', 'Data Daging <strong>Berhasil</strong> Ditambahkan!');
			redirect('daging');
		} else {
			$this->session->set_flashdata('error', 'Data Daging <strong>Gagal</strong> Ditambahkan!');
			redirect('daging');
		}
	}

	public function ubah($kode_daging)
	{
		if ($this->session->login['role'] == 'petugas') {
			$this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
			redirect('dashboard');
		}

		$this->data['title'] = 'Ubah Daging';
		$this->data['daging'] = $this->m_daging->lihat_id($kode_daging);

		$this->load->view('daging/ubah', $this->data);
	}

	public function proses_ubah($kode_daging)
	{
		if ($this->session->login['role'] == 'petugas') {
			$this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
			redirect('dashboard');
		}

		$data = [
			'kode_daging' => $this->input->post('kode_daging'),
			'nama_daging' => $this->input->post('nama_daging'),
			'stok' => $this->input->post('stok'),
			'satuan' => $this->input->post('satuan'),
		];

		if ($this->m_daging->ubah($data, $kode_daging)) {
			$this->session->set_flashdata('success', 'Data Daging <strong>Berhasil</strong> Diubah!');
			redirect('daging');
		} else {
			$this->session->set_flashdata('error', 'Data Daging <strong>Gagal</strong> Diubah!');
			redirect('daging');
		}
	}

	public function hapus($kode_daging)
	{
		if ($this->session->login['role'] == 'petugas') {
			$this->session->set_flashdata('error', 'Hapus data hanya untuk admin!');
			redirect('dashboard');
		}

		if ($this->m_daging->hapus($kode_daging)) {
			$this->session->set_flashdata('success', 'Data Daging <strong>Berhasil</strong> Dihapus!');
			redirect('daging');
		} else {
			$this->session->set_flashdata('error', 'Data Daging <strong>Gagal</strong> Dihapus!');
			redirect('daging');
		}
	}

	public function export()
	{
		$dompdf = new Dompdf();
		$this->data['all_daging'] = $this->m_daging->lihat();
		$this->data['title'] = 'Laporan Data Daging';
		$this->data['no'] = 1;

		$dompdf->setPaper('A4', 'Landscape');
		$dompdf->set_option('isRemoteEnabled', true);
		$html = $this->load->view('daging/report', $this->data, true);
		$dompdf->load_html($html);
		$dompdf->render();
		$dompdf->stream('Laporan Data Daging Tanggal ' . date('d F Y'), array("Attachment" => false));
	}
}