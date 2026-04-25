<section id="basic-examples">
	<div class="row">
		<div class="col-xs-12 mt-1 mb-3">
			<h4 class="">
				Rekapitulasi Surat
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
				<div class="card-block">
					<form action="<?php echo base_url('kasubag/hasil_rekap') ?>" method="post">
						<div class="form-group">
							<label for="">Mulai Tanggal</label>
							<input type="text" autocomplete="off" class="form-control mydatepicker" required="" placeholder="mm/dd/yyyy" name="dari">
						</div>
						<div class="form-group">
							<label for="">Sampai Tanggal</label>
							<input type="text" autocomplete="off" class="form-control mydatepicker" required="" placeholder="mm/dd/yyyy" name="sampai">
						</div>
						<div class="form-group">
							<button class="btn btn-outline-primary">Tampilkan Rekapitulasi</button>

						</div>
					</form>
					<br>
					<div class="form-group">
						<button class="btn btn-outline-warning" onclick="ditujukan()"><i class="fa fa-print"></i> Print Rekapitulasi</button>
						<a href="<?php echo site_url('kasubag/cetak_export/');?><?php echo $this->input->post('dari');?>/<?php echo $this->input->post('sampai');?>" target="_blank" class="btn btn-outline-success"><i class="fa fa-download"></i> Export Excel</a>
					</div>
					<table class="table">
						<tr>
							<td>No</td>
							<td>Kategori</td>
							<td>Jumlah</td>
						</tr>
						<tr>
							<td>1</td>
							<td>Surat Masuk</td>
							<td><?php echo $masuk->num_rows() ?> Surat</td>
						</tr>
						<tr>
							<td>2</td>
							<td>Surat Keluar</td>
							<td><?php echo $keluar->num_rows() ?> Surat</td>
						</tr>
						<tr>
							<td>3</td>
							<td>Disposisi</td>
							<td><?php echo $disposisi->num_rows() ?> Surat</td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>

	<div class="col-md-12 hide" id="print" style="margin-bottom: 50px;">
		<div class="tab-pane p-4" id="profile2" role="tabpanel" >
	<div class="card">
		<div class="card-body card-block">
			<div class="row">
				<table class="table">
					<tr>
						<td><img width="80px" src="<?php echo base_url('assets/kpu.jpg') ?>" alt=""></td>
						<td>
							<center style="margin-left: 50px">
								<h3 style="font-size: 1.5em; font-family: Tahoma; letter-spacing: 3px;">KOMISI PEMILIHAN UMUM</h3>
		                        <h3 style="font-size: 1.5em; font-family: Tahoma; letter-spacing: 3px; margin-top: -20px;">KABUPATEN KEPULAUAN YAPEN</h3>
								<span style="font-size: 1em; font-family: Tahoma; letter-spacing: 1.4px">Alamat : Jl. Maluku - Serui</span>
							</center>
						</td>
					</tr>
				</table>
				<table style="font-family: Tahoma" width="100%">
				<tr>
                  <td width="50%">Telp : 0983 - 34104</td>
                  <td align="right">Fax : 0983 - 33385</td>
                </tr>
            	</table>
            	<hr>

				<div class="col-md-12">
					<div class="col-md-12">
						<center>
							<table style="width: 100%" class="table table-striped">
								<?php 
								$dt_dari = new DateTime($dari,new DateTimeZone('Asia/Jakarta')); 
								$dt_sampai = new DateTime($sampai,new DateTimeZone('Asia/Jakarta'));
								?>
								<tr>
									<td style="font-family: Tahoma"><center><h4>Rekapitulasi Data Surat KPU Kabupaten Kepulauan Yapen <br> <?php echo $dt_dari->format('d F Y').' - '.$dt_sampai->format('d F Y') ?></h4></center></td>
								</tr>
							</table>
							
							
						</center>
						<h4 style="font-family: Tahoma"><b>Surat Masuk</b></h4>
						<table style="font-family: Tahoma" class="table" border="1" width="100%">
							<tr>
								<th>No</th>
								<th>No Surat</th>
								<th>Kode Surat</th>
								<th>Pengirim</th>
								<th>Tanggal Masuk</th>
								<th>Ditujukan</th>
							</tr>
							<?php $no = 0; foreach ($masuk->result() as $key): $no++;?>
							<tr>
								<td><?php echo $no ?></td>
								<td><?php echo $key->no_surat ?></td>
								<td><?php echo $key->kode_surat ?></td>
								<td><?php echo $key->pengirim ?></td>
								<td><?php echo $key->tgl_masuk ?></td>
								<td><?php echo $key->ditujukan ?></td>
							</tr>
						<?php endforeach ?>
					</table>
					<h4 style="font-family: Tahoma"><b>Surat Keluar</b></h4>
					<table style="font-family: Tahoma" class="table" border="1" width="100%">
						<tr>
							<th>No</th>
							<th>No Surat</th>
							<th>Kode Surat</th>
							<th>Ditujukan Ke</th>
							<th>Tanggal Keluar</th>
						</tr>
						<?php $no = 0; foreach ($keluar->result() as $key): $no++;?>
						<tr>
							<td><?php echo $no ?></td>
							<td><?php echo $key->no_surat ?></td>
							<td><?php echo $key->kode_surat ?></td>
							<td><?php echo $key->ditujukan ?></td>
							<td><?php echo $key->tgl_keluar ?></td>
						</tr>
					<?php endforeach ?>
				</table>
				<br>
				<h4 style="font-family: Tahoma"><b>Disposisi Surat</b></h4>
				<table style="font-family: Tahoma" class="table" border="1" width="100%">
					<tr>
						<th>No</th>
						<th>No Surat</th>
						<th>Surat Dari</th>
						<th>Tanggal Diterima</th>
						<th>Perihal</th>
					</tr>
					<?php $no = 0; foreach ($disposisi->result() as $key): $no++;?>
					<tr>
						<td><?php echo $no ?></td>
						<td><?php echo $key->no_surat ?></td>
						<td><?php echo $key->dari ?></td>
						<td><?php echo $key->tgl_diterima ?></td>
						<td><?php echo $key->perihal ?></td>
					</tr>
				<?php endforeach ?>
			</table>
			<br>
		</div>
	</div>
</div>
</div>
</div>
</div>

<script>
	function ditujukan() {
		
		var divToPrint=document.getElementById('print');

		var newWin=window.open('','Print-Window');
		var WinPrint = window.open('', '', 'left=0,top=0,width=300,height=400,toolbar=1,scrollbars=1,status=0');


		newWin.document.open();

		newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

		newWin.document.close();

		setTimeout(function(){newWin.close();},10);
	}
</script>