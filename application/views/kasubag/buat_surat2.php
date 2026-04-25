 <section id="basic-examples">
 	<div class="row">
 		<div class="col-xs-12 mt-1 mb-3">
 			<h4 class="">
 				Buat Surat Logo Tengah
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
 	<form action="<?php echo site_url('kasubag/cetak_surat2');?>" target="_blank" method="POST">
 		
 	<div class="row" style="margin-top: -30px;">
 		<div class="col-md-12">
 			<div class="form-group">
 				<button class="btn btn-outline-primary" type="submit"><i class="fa fa-print"></i> Buat Surat</button>
 			</div>
 		</div>
 		<div class="col-md-12 " id="print" style="margin-bottom: 50px;">
 			<div class="card">
 				<div class="card-header">
 				</div>
 				<div class="card-body card-block">
 					<ul class="nav nav-tabs customtab" role="tablist">
 						<li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#home2" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Data</span></a> </li>
 						
 					</ul>
 					<!-- Tab panes -->
 					<div class="tab-content">
 						<div class="tab-pane active" id="home2" role="tabpanel">
 							<div class="p-20">
 								<div class="row">
 									<div class="col-md-6">
 										<div class="form-group">
 											<label for="">Tanggal</label>
 											<input type="date" name="tempat_tanggal" class="form-control" required="" onkeyup="tempat()" id="txt_tempat">
 											<input type="hidden" name="kategori" class="form-control" required="" value="<?php echo $this->uri->segment(2);?>" id="txt_tempat">
 										</div>
 										<div class="form-group">
 											<label for="">Kepada</label>
 											<select name="kepada" id="kepada" class="form-control" onchange="lain_kepada()">
 												<option value="">------------</option>
 												<option value="Ketua KPU RI">Ketua KPU RI</option>
 												<option value="Sekretaris Jenderal KPU RI">Sekretaris Jenderal KPU RI</option>
 												<option value="Ketua KPU Provinsi Papua">Ketua KPU Provinsi Papua</option>
 												<option value="Sekretaris KPU Provinsi Papua">Sekretaris KPU Provinsi Papua</option>
 												<option value="Ketua Bawaslu RI">Ketua Bawaslu RI</option>
 												<option value="Ketua Bawaslu Provinsi Papua">Ketua Bawaslu Provinsi Papua</option>
 												<option value="Ketua Bawaslu Kabupaten Kepulauan Yapen">Ketua Bawaslu Kabupaten Kepulauan Yapen</option>
 												<option value="Bupati Kabupaten Kepulauan Yapen">Bupati Kabupaten Kepulauan Yapen</option>
 												<option value="Wakil Bupati Kabupaten Kepulauan Yapen">Wakil Bupati Kabupaten Kepulauan Yapen</option>
 												<option value="Sekretaris Daerah Kabupaten Kepulauan Yapen">Sekretaris Daerah Kabupaten Kepulauan Yapen</option>
 												<option value="Kepala Disdukcapil Kabupaten Kepulauan Yapen">Kepala Disdukcapil Kabupaten Kepulauan Yapen</option>
 												<option value="Kepala Kesbangpol Kabupaten Kepulauan Yapen">Kepala Kesbangpol Kabupaten Kepulauan Yapen</option>
 												<option value="Komandan Kodim 17/09 YAWA">Komandan Kodim 17/09 YAWA</option>
 												<option value="Kepala Polres Kabupaten Kepulauan Yapen">Kepala Polres Kabupaten Kepulauan Yapen</option>
 												<option value="Lain-lain"> Lain-lain</option>
 											</select>
 											<input type="text" name="text_lainkepada" class="form-control" style="display: none;margin-top: 15px;"  id="text_lainkepada">
 										</div>
 									<div class="form-group">
 											<label for="">Kode Surat </label>
 											<input type="text" name="nomor" class="form-control" required="" onkeyup="nomor()" id="txt_nomor">
 										</div>
 										<div class="form-group">
 											<label for="">Sifat </label>
 											<select name="sifat" class="form-control">
 												<option value="">--------</option>
 												<option value="Segera">Segera</option>
 												<option value="Sangat Segera">Sangat Segera</option>
 												<option value="Rahasia">Rahasia</option>
 												<option value="Sangat Rahasia">Sangat Rahasia</option>
 												<option value="Terbatas">Terbatas</option>
 												<option value="Biasa/Terbuka">Biasa/Terbuka</option>
 											</select>
 										</div>
 										<div class="form-group">
 											<label for="">Kategori Surat </label>
 											<select name="kategori" class="form-control">
												<option value="">----</option>
												<option value="Instruksi">Instruksi</option>
												<option value="Surat Edaran">Surat Edaran</option>
												<option value="Keputusan (Kpt)">Keputusan (Kpt)</option>
												<option value="Surat Perintah (SPt)">Surat Perintah (SPt)</option>
												<option value="Surat Tugas (ST)">Surat Tugas (ST)</option>
												<option value="Surat Panggilan (Sg)">Surat Panggilan (Sg)</option>
												<option value="Rekomendasi (Rk)">Rekomendasi (Rk)</option>
												<option value="Surat Dinas (SD)">Surat Dinas (SD)</option>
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
 											<label for="">Lampiran </label>
 											<select name="lampiran" class="form-control">
 												<option value="">------------</option>
 												<option value=" "> </option>
 												<option value="1 Lembar">1 Lembar</option>
 												<option value="2 Lembar">2 Lembar</option>
 												<option value="3 Lembar">3 Lembar</option>
 												<option value="4 Lembar">4 Lembar</option>
 												<option value="5 Lembar">5 Lembar</option>
 												<option value="6 Lembar">6 Lembar</option>
 												<option value="7 Lembar">7 Lembar</option>
 												<option value="8 Lembar">8 Lembar</option>
 												<option value="9 Lembar">9 Lembar</option>
 												<option value="10 Lembar">10 Lembar</option>
 											</select>
 										</div>
 										<div class="form-group">
 											<label for="">Perihal </label>
 											<input type="text" name="perihal" class="form-control" required="" onkeyup="perihal()" id="txt_perihal">
 										</div>
 										<div class="form-group">
 											<label for="">Pejabat Penandatangan</label>
 											<select name="ttd" class="form-control">
 												<option value="Evrida Worembai">Evrida Worembai</option>
 												<option value="Freddy The">Freddy The</option>
 											</select>
										</div>
										<div class="form-group">
 											<label for="">Jabatan</label>
 											<select name="jabatan" class="form-control">
 												<option value="Plt. Ketua">Plt. Ketua</option>
 												<option value="Sekretaris">Sekretaris</option>
 											</select>
										</div>
 								</div>
 									<div class="col-md-6">
 										<div class="form-group">
 											<label for="">Isi Surat</label>
 											<textarea name="isi_surat" id="editor1" class="form-control" onkeyup="isi()" style="height: 200px"></textarea>
 										</div>
 									</div>
 									<div class="col-md-6">
 										<div class="form-group">
 											<label for="">Tembusan</label>
 											<select name="tembusan" id="tembusan" onchange="lain_tembusan()" class="form-control">
 												<option value="">------------</option>
 												<option value="Ketua KPU RI">Ketua KPU RI</option>
 												<option value="Sekretaris Jenderal KPU RI">Sekretaris Jenderal KPU RI</option>
 												<option value="Ketua KPU Provinsi Papua">Ketua KPU Provinsi Papua</option>
 												<option value="Sekretaris KPU Provinsi Papua">Sekretaris KPU Provinsi Papua</option>
 												<option value="Ketua Bawaslu RI">Ketua Bawaslu RI</option>
 												<option value="Ketua Bawaslu Provinsi Papua">Ketua Bawaslu Provinsi Papua</option>
 												<option value="Ketua Bawaslu Kabupaten Kepulauan Yapen">Ketua Bawaslu Kabupaten Kepulauan Yapen</option>
 												<option value="Bupati Kabupaten Kepulauan Yapen">Bupati Kabupaten Kepulauan Yapen</option>
 												<option value="Wakil Bupati Kabupaten Kepulauan Yapen">Wakil Bupati Kabupaten Kepulauan Yapen</option>
 												<option value="Sekretaris Daerah Kabupaten Kepulauan Yapen">Sekretaris Daerah Kabupaten Kepulauan Yapen</option>
 												<option value="Kepala Disdukcapil Kabupaten Kepulauan Yapen">Kepala Disdukcapil Kabupaten Kepulauan Yapen</option>
 												<option value="Kepala Kesbangpol Kabupaten Kepulauan Yapen">Kepala Kesbangpol Kabupaten Kepulauan Yapen</option>
 												<option value="Komandan Kodim 17/09 YAWA">Komandan Kodim 17/09 YAWA</option>
 												<option value="Kepala Polres Kabupaten Kepulauan Yapen">Kepala Polres Kabupaten Kepulauan Yapen</option>
 												<option value="Arsip">Arsip</option>
 												<option value="Lain-lain">Lain-lain</option>
 											</select>
 											<textarea type="text" name="text_laintembusan" class="form-control" style="display: none;margin-top: 15px; height: 80px"  id="text_laintembusan"></textarea>
 										</div>	
 									</div>
								</div>
 							</div>
 						</div>
 					</div>
 			</form>
 	</form>
		
 <script>
 	function kepada() {
 		$("#kepada").html($("#txt_kepada").val().replace(/\n/g, '<br/>'));
 	}

 	function isi() {
 		$("#isi").html($("#txt_isi").val().replace(/\n/g, '<br/>'));
 	}

 	function tembusan() {
 		$("#tembusan").html($("#txt_tembusan").val().replace(/\n/g, '<br/>'));
 	}

 	function tempat() {
 		$("#tempat").html($("#txt_tempat").val());
 	}
 	function nomor() {
 		$("#nomor").html($("#txt_nomor").val());
 	}
 	function sifat() {
 		$("#sifat").html($("#txt_sifat").val());
 	}
 	function lampiran() {
 		$("#lampiran").html($("#txt_lampiran").val());
 	}
 	function perihal() {
 		$("#perihal").html($("#txt_perihal").val());
 	}

 	function lain_kepada(){
 		var lain_kepada = $("#kepada").val();
 		if (lain_kepada == "Lain-lain") {
 			$("#text_lainkepada").css({"display":"block"});
 		}else{
 			$("#text_lainkepada").css({"display":"none"});

 		}
 	}

 	function lain_tembusan(){
 		var lain_tembusan = $("#tembusan").val();
 		if (lain_tembusan == "Lain-lain") {
 			$("#text_laintembusan").css({"display":"block"});
 		}else{
 			$("#text_laintembusan").css({"display":"none"});
 		}
 	}

 	function printsurat() {

 		var divToPrint=document.getElementById('print');

 		var newWin=window.open('','Print-Window');
 		var WinPrint = window.open('', '', 'left=0,top=0,width=300,height=400,toolbar=1,scrollbars=1');


 		newWin.document.open();

 		newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

 		newWin.document.close();

 		setTimeout(function(){newWin.close();},10);
 	}
 </script>