<section id="basic-examples">
	<div class="row">
		<div class="col-xs-12 mt-1 mb-3">
			<h4 class="">
				Kelola Surat masuk 
			</h4>
			
			<hr>
		</div>
		<div class="col-xs-12">
			<?php 
			if ($this->session->flashdata('error')!==null) {
				?>
				<div class="alert alert-danger">
					<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
					<?php echo $this->session->flashdata('error') ?>
				</div>
				<?php
			}

			if ($this->session->flashdata('success')!==null) {
				?>
				<div class="alert alert-success">
					<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
					<?php echo $this->session->flashdata('success') ?>
				</div>
				<?php
			}
			?>
		</div>
	</div>

	<br>
	<link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/style.css') ?>">
	<div class="row" style="margin-top: -30px;">
		<div class="col-12">
			<div class="card">
				<div class="container">
					<div class="card-body">
						<button class="btn btn-outline-primary pull-right" data-toggle="modal" data-target="#tambah">Tambah</button>
						<div class="table-responsive m-t-40" style="margin-bottom: 15px;">
							<table cellspacing="0" class="display nowrap table table-hover table-striped table-bordered tableku" width="100%">
								<thead>
									<tr>
										<th>
											No
										</th>
										<th>
											No Surat
										</th>
										<th>
											Tanggal Masuk
										</th>
										<th>
											Tanggal Surat
										</th>
										<th>
											Perihal
										</th>
										<th>
											Pengirim
										</th>
										<th>
											Ditujukan
										</th>
										<th class="text-center">
											Aksi
										</th>
									</tr>
								</thead>
								<tbody id="isi">
									<?php $no = 0; foreach ($masuk->result() as $key): $no++;?>
									<tr>
										<td><?php echo $no ?></td>
										<td><?php echo $key->no_surat ?></td>
										<td><?php echo $key->tgl_masuk ?></td>
										<td><?php echo $key->tgl_surat ?></td>
										<td><?php echo $key->perihal ?></td>
										<td><?php echo $key->pengirim ?></td>
										<td><?php echo $key->ditujukan ?></td>
										<td>
											<button class="btn btn-outline-success" data-toggle="modal" data-target="#update<?php echo $key->id_smasuk ?>"><i data-toggle="tooltip" title="Update masuk" class="fa fa-edit"> Update</i></button>
											<a href="<?php echo base_url('staff/detailsuratmasuk/'.$key->id_smasuk) ?>" class="btn btn-outline-primary" data-toggle="tooltip" title="Detail Surat Masuk"><i class="fa fa-search"> Detail</i></a>
											<a href="<?php echo base_url('staff/delmasuk/'.$key->id_smasuk) ?>" class="btn btn-outline-danger" data-toggle="tooltip" onclick="return confirm('Hapus surat masuk?')" title="Hapus Surat Masuk"><i class="fa fa-trash"> Delete</i></a>
										</td>
									</tr>
								<?php endforeach ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</section>

<?php foreach ($masuk->result() as $e): ?>
<div class="modal fade text-xs-left" id="update<?php echo $e->id_smasuk ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				<h4 class="modal-title" id="myModalLabel1">update surat masuk</h4>
			</div>
			<form method="post" action="<?php echo base_url('staff/updatemasuk/'.$e->id_smasuk) ?>" enctype="multipart/form-data">
				<div class="modal-body">
					<div class="row">
						<div class="col-md-6">
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<label for="">No Surat</label>
										<input type="text" value="<?php echo $e->no_surat ?>" id="no_surat<?php echo $e->id_smasuk ?>" onkeyup="carinosurat2(<?php echo $e->id_smasuk ?>)" class="form-control" required="" autocomplete="off" name="no_surat">
										<small id="msgsurat<?php echo $e->id_smasuk ?>" class="btn-danger hide">No surat telah digunakan sebelumnya</small>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label for="">Kode Surat</label>
										<input type="text" value="<?php echo $e->kode_surat ?>" class="form-control" required="" autocomplete="off" name="kode_surat">
									</div>
								</div>
							</div>

							<div class="form-group">
									<label for="">Kategori</label>
									<select name="kategori" class="form-control">
										<option value="">----</option>
										<option <?php if($e->kategori=="Undangan") echo "selected"; ?> value="Undangan">Undangan</option>
										<option <?php if($e->kategori=="Permohonan") echo "selected"; ?> value="Permohonan">Permohonan</option>
										<option <?php if($e->kategori=="Laporan") echo "selected"; ?> value="Laporan">Laporan</option>
										<option <?php if($e->kategori=="Pemberitahuan") echo "selected"; ?> value="Pemberitahuan">Pemberitahuan</option>
										<option <?php if($e->kategori=="Himbauan") echo "selected"; ?> value="Himbauan">Himbauan</option>
										<option <?php if($e->kategori=="Instruksi") echo "selected"; ?> value="Instruksi">Instruksi</option>
										<option <?php if($e->kategori=="Surat Edaran") echo "selected"; ?> value="Surat Edaran">Surat Edaran</option>
										<option <?php if($e->kategori=="Keputusan (Kpt)") echo "selected"; ?> value="Keputusan (Kpt)">Keputusan (Kpt)</option>
										<option <?php if($e->kategori=="Surat Perintah (SPt)") echo "selected"; ?> value="Surat Perintah (SPt)">Surat Perintah (SPt)</option>
										<option <?php if($e->kategori=="Surat Tugas (ST)") echo "selected"; ?> value="Surat Tugas (ST)">Surat Tugas (ST)</option>
										<option <?php if($e->kategori=="Surat Panggilan (Sg)") echo "selected"; ?> value="Surat Panggilan (Sg)">Surat Panggilan (Sg)</option>
										<option <?php if($e->kategori=="Rekomendasi (Rk)") echo "selected"; ?> value="Rekomendasi (Rk)">Rekomendasi (Rk)</option>
										<option <?php if($e->kategori=="Surat Dinas (SD)") echo "selected"; ?> value="Surat Dinas (SD)">Surat Dinas (SD)</option>
										<option <?php if($e->kategori=="Surat Undangan (Und)") echo "selected"; ?> value="Surat Undangan (Und)">Surat Undangan (Und)</option>
										<option <?php if($e->kategori=="Berita Acara (BA)") echo "selected"; ?> value="Berita Acara (BA)">Berita Acara (BA)</option>
										<option <?php if($e->kategori=="Surat Keterangan (Kt)") echo "selected"; ?> value="Surat Keterangan (Kt)">Surat Keterangan (Kt)</option>
										<option <?php if($e->kategori=="Surat Pengantar (SR)") echo "selected"; ?> value="Surat Pengantar (SR)">Surat Pengantar (SR)</option>
										<option <?php if($e->kategori=="Pengumuman (Pu)") echo "selected"; ?> value="Pengumuman (Pu)">Pengumuman (Pu)</option>
										<option <?php if($e->kategori=="Surat Peringatan (SP)") echo "selected"; ?> value="Surat Peringatan (SP)">Surat Peringatan (SP)</option>
										<option <?php if($e->kategori=="Surat Pernyataan (SY)") echo "selected"; ?> value="Surat Pernyataan (SY)">Surat Pernyataan (SY)</option>
										<option <?php if($e->kategori==">Surat Kuasa (SU)") echo "selected"; ?> value="Surat Kuasa (SU)">Surat Kuasa (SU)</option>
										<option <?php if($e->kategori=="Laporan (Lp)") echo "selected"; ?> value="Laporan (Lp)">Laporan (Lp)</option>
									</select>
								</div>

							<div class="form-group">
								<label for="timesheetinput1">Tanggal Masuk</label>
								<div class="position-relative has-icon-right">
									<input value="<?php echo $e->tgl_masuk ?>" type="text"autocomplete="off" class="form-control mydatepicker" placeholder="mm/dd/yyyy" name="tgl_masuk" required="">
									<div class="form-control-position">
										<i class="icon-android-calendar" style="font-size: 2em;margin-top: 5px;position: absolute;right: 0px"></i>
									</div>
								</div>
							</div>

							<div class="form-group">
								<label for="timesheetinput1">Tanggal Surat</label>
								<div class="position-relative has-icon-right">
									<input value="<?php echo $e->tgl_surat ?>" type="text"autocomplete="off" class="form-control mydatepicker" placeholder="mm/dd/yyyy" name="tgl_surat" required="">
									<div class="form-control-position">
										<i class="icon-android-calendar" style="font-size: 2em;margin-top: 5px;position: absolute;right: 0px"></i>
									</div>
								</div>
							</div>
							
									<div class="form-group">
										<label for="">Pengirim</label>
										<input value="<?php echo $e->pengirim ?>" type="text" class="form-control" autocomplete="off" required="" name="pengirim">
									</div>	
								
								<div class="form-group">
									<label for="">Ditujukan</label>
									<select name="ditujukan" class="form-control">
										<option value="">----</option>
										<option <?php if($e->ditujukan=="Plt. Ketua") echo "selected"; ?> value="Plt. Ketua">Plt. Ketua</option>
										<option <?php if($e->ditujukan=="Div. Hukum dan Pengawasan") echo "selected"; ?> value="Div. Hukum dan Pengawasan">Div. Hukum dan Pengawasan</option>
										<option <?php if($e->ditujukan=="Div. Teknis dan Penyelenggaraan") echo "selected"; ?> value="Div. Teknis dan Penyelenggaraan">Div. Teknis dan Penyelenggaraan</option>
										<option <?php if($e->ditujukan=="Div. Sosialisasi Pendidikan Pemilih, Partisipasi Masyarakat, dan SDM") echo "selected"; ?> value="Div. Sosialisasi Pendidikan Pemilih, Partisipasi Masyarakat, dan SDM">Div. Sosialisasi Pendidikan Pemilih, Partisipasi Masyarakat, dan SDM</option>
										<option <?php if($e->ditujukan=="Div. Perencanaan, Data, dan Informasi") echo "selected"; ?> value="Div. Perencanaan, Data, dan Informasi">Div. Perencanaan, Data, dan Informasi</option>
										<option <?php if($e->ditujukan=="Div. Keuangan, Umum, Logistik, dan Rumah Tangga") echo "selected"; ?> value="Div. Keuangan, Umum, Logistik, dan Rumah Tangga">Div. Keuangan, Umum, Logistik, dan Rumah Tangga</option>
										<option <?php if($e->ditujukan=="Sekretaris") echo "selected"; ?> value="Sekretaris">Sekretaris</option>
										<option <?php if($e->ditujukan=="Sub Bagian Hukum") echo "selected"; ?> value="Sub Bagian Hukum">Sub Bagian Hukum</option>
										<option <?php if($e->ditujukan=="Sub Bagian Teknis dan Hupmas") echo "selected"; ?> value="Sub Bagian Teknis dan Hupmas">Sub Bagian Teknis dan Hupmas</option>
										<option <?php if($e->ditujukan=="Sub Bagian Program dan Data") echo "selected"; ?> value="Sub Bagian Program dan Data">Sub Bagian Program dan Data</option>
										<option <?php if($e->ditujukan=="Sub Bagian Keuangan, Umum, dan Logistik") echo "selected"; ?> value="Sub Bagian Keuangan, Umum, dan Logistik">Sub Bagian Keuangan, Umum, dan Logistik</option>
									</select>
								</div>
							
							<div class="form-group">
								<label for="">Perihal</label>
								<textarea name="perihal" required="" id="" style="resize: none;height: 150px;" class="form-control"><?php echo $e->perihal ?></textarea>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label for="">Keterangan Surat</label>
								<textarea name="keterangan" required="" id="" style="resize: none;height: 150px;" class="form-control"><?php echo $e->keterangan ?></textarea>
							</div>
							<div class="form-group">
								<label for="">Scan Surat</label>
								<input type="file" data-default-file="<?php echo base_url('upload/masuk/'.$e->foto) ?>" class="dropify" name="foto">
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Tutup</button>
					<button type="submit" id="btnsubmit<?php echo $e->id_smasuk ?>" class="btn btn-outline-primary">Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>
<?php endforeach ?>

<div class="modal fade text-xs-left" id="tambah" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				<h4 class="modal-title" id="myModalLabel1">Tambah surat masuk</h4>
			</div>
			<form method="post" action="<?php echo base_url('staff/addmasuk') ?>" enctype="multipart/form-data">
				<div class="modal-body">
					<div class="row">
						<div class="col-md-6">
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<label for="">No Surat</label>
										<input type="text"  id="no_surat" onkeyup="carinosurat()" class="form-control" required="" autocomplete="off" name="no_surat">
										<small id="msgsurat" class="btn-danger hide">No surat telah digunakan sebelumnya</small>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label for="">Kode Surat</label>
										<input type="text" class="form-control" required="" autocomplete="off" name="kode_surat">
									</div>
								</div>
							</div>

							<div class="form-group">
									<label for="">Kategori</label>
									<select name="kategori" class="form-control">
										<option value="">----</option>
												<option value="Undangan">Undangan</option>
												<option value="Permohonan">Permohonan</option>
												<option value="Laporan">Laporan</option>
												<option value="Pemberitahuan">Pemberitahuan</option>
												<option value="Himbauan">Himbauan</option>
												<option value="Instruksi">Instruksi</option>
												<option value="Surat Edaran">Surat Edaran</option>
												<option value="Keputusan (Kpt)">Keputusan (Kpt)</option>
												<option value="Surat Perintah (SPt)">Surat Perintah (SPt)</option>
												<option value="Surat Tugas (ST)">Surat Tugas (ST)</option>
												<option value="Surat Dinas (SD)">Surat Dinas (SD)</option>
												<option value="Rekomendasi (Rk)">Rekomendasi (Rk)</option>
												<option value="Surat Undangan (Und)">Surat Undangan (Und)</option>
												<option value="Berita Acara (BA)">Berita Acara (BA)</option>
												<option value="Surat Keterangan (Kt)">Surat Keterangan (Kt)</option>
												<option value="Surat Pengantar (SR)">Surat Pengantar (SR)</option>
												<option value="Pengumuman (Pu)">Pengumuman (Pu)</option>
												<option value="Surat Peringatan (SP)">Surat Peringatan (SP)</option>
												<option value="Surat Pernyataan (SY)">Surat Pernyataan (SY)</option>
												<option value="Surat Kuasa (SU)">Surat Kuasa (SU)</option>
												<option value="Laporan (Lp)">Laporan (Lp)</option>
											</select>
										</div>

							<div class="form-group">
								<label for="timesheetinput1">Tanggal Masuk</label>
								<div class="position-relative has-icon-right">
									<input type="text"autocomplete="off" class="form-control mydatepicker" placeholder="mm/dd/yyyy" name="tgl_masuk" required="">
									<div class="form-control-position">
										<i class="icon-android-calendar" style="font-size: 2em;margin-top: 5px;position: absolute;right: 0px"></i>
									</div>
								</div>
							</div>

							<div class="form-group">
								<label for="timesheetinput1">Tanggal Surat</label>
								<div class="position-relative has-icon-right">
									<input type="text"autocomplete="off" class="form-control mydatepicker" placeholder="mm/dd/yyyy" name="tgl_surat" required="">
									<div class="form-control-position">
										<i class="icon-android-calendar" style="font-size: 2em;margin-top: 5px;position: absolute;right: 0px"></i>
									</div>
								</div>
							</div>
							
									<div class="form-group">
										<label for="">Pengirim</label>
										<input type="text" class="form-control" autocomplete="off" required="" name="pengirim">
									</div>	
								
								<div class="form-group">
									<label for="">Ditujukan</label>
									<select name="ditujukan" required="" class="form-control">
										<option value="">----</option>
										<option value="Plt. Ketua">Plt. Ketua</option>
										<option value="Div. Hukum dan Pengawasan">Div. Hukum dan Pengawasan</option>
										<option value="Div. Teknis dan Penyelenggaraan">Div. Teknis dan Penyelenggaraan</option>
										<option value="Div. Sosialisasi Pendidikan Pemilih, Partisipasi Masyarakat, dan SDM">Div. Sosialisasi Pendidikan Pemilih, Partisipasi Masyarakat, dan SDM</option>
										<option value="Div. Perencanaan, Data, dan Informasi">Div. Perencanaan, Data, dan Informasi</option>
										<option value="Div. Keuangan, Umum, Logistik, dan Rumah Tangga">Div. Keuangan, Umum, Logistik, dan Rumah Tangga</option>
										<option value="Sekretaris">Sekretaris</option>
										<option value="Sub Bagian Hukum">Sub Bagian Hukum</option>
										<option value="Sub Bagian Teknis dan Hupmas">Sub Bagian Teknis dan Hupmas</option>
										<option value="Sub Bagian Program dan Data">Sub Bagian Program dan Data</option>
										<option value="Sub Bagian Keuangan, Umum, dan Logistik">Sub Bagian Keuangan, Umum, dan Logistik</option>
									</select>			
								</div>

							<div class="form-group">
								<label for="">Perihal</label>
								<textarea name="perihal" required="" id="" style="resize: none;height: 150px;" class="form-control"></textarea>
							</div>
						</div>

						<div class="col-md-6">
							<div class="form-group">
								<label for="">Keterangan Surat</label>
								<textarea name="keterangan" required="" id="" style="resize: none;height: 150px;" class="form-control"></textarea>
							</div>

							<div class="form-group">
								<label for="">Scan Surat</label>
								<input type="file" class="dropify" required="" name="foto">
							</div>
						</div>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Tutup</button>
					<button type="submit" id="btnsubmit" class="btn btn-outline-primary">Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
	function carinosurat() {
		if ($("#no_surat").val()!=='') {
			$.ajax({
				type: "GET",
				url: "<?php echo base_url('staff/carinosurat/') ?>"+$("#no_surat").val(),
				success: function (data) {
					var dataa = data;
					if (dataa==1) {
						$("#btnsubmit").prop('disabled',true);
						$("#msgsurat").removeClass('hide');
					}else{
						$("#btnsubmit").prop('disabled',false);
						$("#msgsurat").addClass('hide');
					}
				}
			}); 
		}else{
			$("#msgsurat").addClass('hide');
			$("#btnsubmit").prop('disabled',false);
		}
	}

	function carinosurat2(id) {
		if ($("#no_surat"+id.toString()).val()!=='') {
			$.ajax({
				type: "GET",
				url: "<?php echo base_url('staff/carinosurat/') ?>"+$("#no_surat"+id.toString()).val(),
				success: function (data) {
					var dataa = data;
					if (dataa==1) {
						$("#btnsubmit"+id.toString()).prop('disabled',true);
						$("#msgsurat"+id.toString()).removeClass('hide');
					}else{
						$("#btnsubmit"+id.toString()).prop('disabled',false);
						$("#msgsurat"+id.toString()).addClass('hide');
					}
				}
			}); 
		}else{
			$("#msgsurat"+id_smasuk.toString()).addClass('hide');
			$("#btnsubmit"+id_smasuk.toString()).prop('disabled',false);
		}
	}

</script>