<section id="basic-examples">
	<div class="row">
		<div class="col-xs-12 mt-1 mb-3">
			<h4 class="">
				Detail Disposisi Surat : <?php echo $list->no_surat ?>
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
						<div class="col-md-12" style="padding-bottom: 20px;">
							<div class="table-responsive">
								<table class="display nowrap table  table-striped table-bordered">
									<tr>
										<th style="width: 20%">No Surat</th>
										<th  style="width: 5%">:</th>
										<th><span style="font-weight: bold;"><?php echo $list->no_surat  ?></span></th>
									</tr>
									<tr>
										<th style="width: 20%">Surat Dari</th>
										<th  style="width: 5%">:</th>
										<th><span style="font-weight: bold;"><?php echo $list->dari ?></span></th>
									</tr>
									<tr>
										<th style="width: 20%">Diterima Tanggal</th>
										<th  style="width: 5%">:</th>
										<th><span style="font-weight: bold;"><?php echo $list->tgl_diterima ?></span></th>
									</tr>
									<tr>
										<th style="width: 20%">Tanggal Surat</th>
										<th  style="width: 5%">:</th>
										<th><span style="font-weight: bold;"><?php echo $list->tgl_surat ?></span></th>
									</tr>
									<tr>
										<th style="width: 20%">Perihal</th>
										<th  style="width: 5%">:</th>
										<th><span style="font-weight: bold;"><?php echo $list->perihal  ?></span></th>
									</tr>
									<tr>
										<th style="width: 20%">Sifat</th>
										<th style="width: 5%">:</th>
										<th><span style="font-weight: bold;"><?php echo $list->sifat ?></span></th>
									</tr>
									<tr>
										<th style="width: 20%">Diteruskan kepada</th>
										<th style="width: 5%">:</th>
										<th><span style="font-weight: bold;"><?php echo $list->diteruskan ?></span></th>
									</tr>
									<tr>
										<th style="width: 20%">Dengan hormat harap</th>
										<th style="width: 5%">:</th>
										<th><span style="font-weight: bold;"><?php echo $list->dgn_hormat ?></span></th>
									</tr>
									<tr>
										<th style="width: 20%">Catatan</th>
										<th style="width: 5%"></th>
										<th><span style="font-weight: bold;"><?php echo $list->catatan ?></span></th>
									</tr>
									<tr>
										<th style="width: 20%">Tanggapan</th>
										<th style="width: 5%">:</th>
										<th><span style="font-weight: bold;"><select name="tanggapan" class="form-control">
												<option value="">----</option>
												<option value="Disposisi akan segera diproses">Disposisi akan segera diproses</option>
												<option value="Perintah Disposisi selesai">Perintah Disposisi selesai</option>
											</select></span></th>
									</tr>
								</table>
								
								<br>
								<div class="form-group">
									

									<button class="btn btn-outline-success" onclick="disposisi()" type="button"><i class="fa fa-print"></i> Print Disposisi Surat</button>
									
								</div>
							</div>
						</div>
					</div>
					</div>
				</div>
			</div>
		</div>
	</section>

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
							<table style="width: 100%; font-family: Tahoma" class="table table-striped">
								<tr>
									<td><center><h3>LEMBAR DISPOSISI</h3></center></td>
								</tr>
							</table>
							<table class="table" style="width: 100%; font-family: Tahoma; border: 1px solid gray;padding: 10px;">
								<tr>
									<td style="width: 30%">Surat Dari</td>
									<td style="width: 5%">:</td>
									<td><?php echo $list->dari ?></td>
								</tr>
								<tr>
									<td style="width: 30%">No. Surat</td>
									<td style="width: 5%">:</td>
									<td><?php echo $list->no_surat ?></td>
								</tr>
								<tr>
									<td style="width: 30%">Tanggal Surat</td>
									<td style="width: 5%">:</td>
									<td><?php echo $list->tgl_surat ?></td>
								</tr>
								<tr>
									<td style="width: 30%">Perihal</td>
									<td style="width: 5%">:</td>
									<td><?php echo $list->perihal ?></td>
								</tr>
								<tr>
									<td style="width: 30%">Tanggal Masuk</td>
									<td style="width: 5%">:</td>
									<td><?php echo $list->tgl_diterima ?></td>
								</tr>
								<tr>
									<td style="width: 30%">Yth.</td>
									<td style="width: 5%">:</td>
									<td><?php echo $list->diteruskan ?></td>
								</tr>
								<tr>
									<td style="width: 30%">Sifat</td>
									<td style="width: 5%">:</td>
									<td><?php echo $list->sifat ?></td>
								</tr>
								<tr>
									<td style="width: 30%">Mohon bantuan Saudara untuk</td>
									<td style="width: 5%">:</td>
									<td><?php echo $list->dgn_hormat ?></td>
								</tr>
							</table>
							<table class="table" style="width: 100%; font-family: Tahoma; border: 1px solid gray;padding: 10px;">
								<tr>
									<td style="width: 30%">Catatan :<br><br><br><br><br><br></td>
								</tr>
								<tr>
									<td style="width: 30%">Terima Kasih,<br><br><br><br><br><br></td>
								</tr>
							</table>
						</center>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	function disposisi() {
		
		var divToPrint=document.getElementById('print');

		var newWin=window.open('','Print-Window');
		var WinPrint = window.open('', '', 'left=0,top=0,width=300,height=400,toolbar=1,scrollbars=1,status=0');


		newWin.document.open();

		newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

		newWin.document.close();

		setTimeout(function(){newWin.close();},10);
	}
</script>


