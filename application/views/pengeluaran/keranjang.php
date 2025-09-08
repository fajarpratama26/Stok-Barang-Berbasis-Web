<tr class="row-keranjang">
	<td class="nama_daging">
		<?= $this->input->post('nama_daging') ?>
		<input type="hidden" name="nama_daging_hidden[]" value="<?= $this->input->post('nama_daging') ?>">
	</td>
	<td class="kode_daging">
		<?= $this->input->post('kode_daging') ?>
		<input type="hidden" name="kode_daging_hidden[]" value="<?= $this->input->post('kode_daging') ?>">
	</td>
	<td class="jumlah">
		<?= $this->input->post('jumlah') ?>
		<input type="hidden" name="jumlah_hidden[]" value="<?= $this->input->post('jumlah') ?>">
	</td>
	<td class="satuan">
		<?= strtoupper($this->input->post('satuan')) ?>
		<input type="hidden" name="satuan_hidden[]" value="<?= $this->input->post('satuan') ?>">
	</td>
	<td class="aksi">
		<button type="button" class="btn btn-danger btn-sm" id="tombol-hapus"
			data-nama-daging="<?= $this->input->post('nama_daging') ?>"><i class="fa fa-trash"></i></button>
	</td>
</tr>