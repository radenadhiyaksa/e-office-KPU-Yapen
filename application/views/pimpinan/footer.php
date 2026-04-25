</div>
</div>
</div>
<footer style="width: 100%;left: 0;position: fixed;bottom: 0" class="footer footer-static footer-light navbar-border">
  <p class="clearfix text-muted text-sm-center mb-0 px-2"><span class="float-md-left d-xs-block d-md-inline-block">Copyright  &copy; <script type='text/javascript'>var creditsyear = new Date();document.write(creditsyear.getFullYear());</script> <a expr:href='data:blog.homepageUrl'><data:blog.title/></a> <a href="https://kab-kepulauanyapen.kpu.go.id" target="_blank" class="text-bold-800 grey darken-2">Tim IT KPU Kabupaten Kepulauan Yapen </a>. All rights reserved. </span></p>
</footer>
<?php
  $undangan = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Undangan%'")->num_rows();
  $Permohonan = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Permohonan%'")->num_rows();
  $Laporan = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Laporan%'")->num_rows();
  $Pemberitahuan = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Pemberitahuan%'")->num_rows();
  $Himbauan = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Himbauan%'")->num_rows();
  $Instruksi = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Instruksi%'")->num_rows();
  $Edaran = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Edaran%'")->num_rows();
  $Keputusan = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Keputusan%'")->num_rows();
  $Perintah = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Perintah%'")->num_rows();
  $Tugas = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Tugas%'")->num_rows();
  $Panggilan = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Panggilan%'")->num_rows();
  $Rekomendasi = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Rekomendasi%'")->num_rows();
  $Dinas = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Dinas%'")->num_rows();
  $Undangan2 = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Undangan2%'")->num_rows();
  $Berita = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Berita%'")->num_rows();
  $Keterangan = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Keterangan%'")->num_rows();
  $Pengantar = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Pengantar%'")->num_rows();
  $Pengumuman = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Pengumuman%'")->num_rows();
  $Peringatan = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Peringatan%'")->num_rows();
  $Pernyataan = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Pernyataan%'")->num_rows();
  $Kuasa = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Kuasa%'")->num_rows();
  $Laporan2 = $this->db->query("SELECT * FROM masuk WHERE kategori LIKE '%Laporan2%'")->num_rows();

  $undangankeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Undangan%'")->num_rows();
  $Permohonankeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Permohonan%'")->num_rows();
  $Laporankeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Laporan%'")->num_rows();
  $Pemberitahuankeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Pemberitahuan%'")->num_rows();
  $Himbauankeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Himbauan%'")->num_rows();
  $Instruksikeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Instruksi%'")->num_rows();
  $Edarankeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Edaran%'")->num_rows();
  $Keputusankeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Keputusan%'")->num_rows();
  $Perintahkeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Perintah%'")->num_rows();
  $Tugaskeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Tugas%'")->num_rows();
  $Panggilankeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Panggilan%'")->num_rows();
  $Rekomendasikeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Rekomendasi%'")->num_rows();
  $Dinaskeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Dinas%'")->num_rows();
  $Undangan2keluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Undangan2%'")->num_rows();
  $Beritakeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Berita%'")->num_rows();
  $Keterangankeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Keterangan%'")->num_rows();
  $Pengantarkeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Pengantar%'")->num_rows();
  $Pengumumankeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Pengumuman%'")->num_rows();
  $Peringatankeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Peringatan%'")->num_rows();
  $Pernyataankeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Pernyataan%'")->num_rows();
  $Kuasakeluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Kuasa%'")->num_rows();
  $Laporan2keluar = $this->db->query("SELECT * FROM keluar WHERE kategori LIKE '%Instruksi%'")->num_rows();
?>
<!-- BEGIN VENDOR JS-->
<script src="<?php echo base_url('assets/') ?>app-assets/js/core/libraries/jquery.min.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>app-assets/vendors/js/ui/tether.min.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>app-assets/js/core/libraries/bootstrap.min.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>app-assets/vendors/js/ui/perfect-scrollbar.jquery.min.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>app-assets/vendors/js/ui/unison.min.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>app-assets/vendors/js/ui/blockUI.min.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>app-assets/vendors/js/ui/jquery.matchHeight-min.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>app-assets/vendors/js/ui/screenfull.min.js" type="text/javascript"></script>

<!-- BEGIN VENDOR JS-->
<!-- BEGIN PAGE VENDOR JS-->
<script src="<?php echo base_url('assets/') ?>app-assets/vendors/js/charts/chart.min.js" type="text/javascript"></script>
<!-- END PAGE VENDOR JS-->
<!-- BEGIN ROBUST JS-->
<script src="<?php echo base_url('assets/') ?>app-assets/js/core/app-menu.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>app-assets/js/core/app.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>/data-table/datatable.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>/data-table/datatableButton.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>/data-table/flash.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>/data-table/html5.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>/data-table/jzip.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>/data-table/pdf.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>/data-table/print.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>/data-table/vfs.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>/js/dropify.js" type="text/javascript"></script>
<script src="<?php echo base_url('assets/') ?>summernote/summernote.js"></script>
<script src="<?php echo base_url('assets/') ?>date-picker/moment.js"></script>
<script src="<?php echo base_url('assets/') ?>date-picker/bootstrap-datepicker.js"></script>
<!-- <script src="{{ asset('public/assets/js/sweetalert.js') }}"></script> -->
<script src="<?php echo base_url('assets/') ?>/data-table/select2.js" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.min.js"></script>

<script type="text/javascript" src="<?php echo base_url();?>assets/ckeditor/ckeditor.js"></script>
<!-- END ROBUST JS-->
<!-- BEGIN PAGE LEVEL JS-->
<!-- <script src="<?php echo base_url('assets/') ?>app-assets/js/scripts/pages/dashboard-2.js" type="text/javascript"></script> -->
<script>
  jQuery(document).ready(function() {

  $('.summernote').summernote({
            height: 350, // set editor height
            minHeight: null, // set minimum height of editor
            maxHeight: null, // set maximum height of editor
            focus: false // set focus to editable area after initializing summernote
          });

  $('.inline-editor').summernote({
    airMode: true
  });

});
  jQuery('.mydatepicker, #datepicker').datepicker({format : 'yyyy-m-d'});
 jQuery('#datepicker-autoclose').datepicker({
  autoclose: true,
  todayHighlight: true
});
 jQuery('#date-range').datepicker({
  toggleActive: true
});
 jQuery('#datepicker-inline').datepicker({
  todayHighlight: true
});
 $('#example23').DataTable({
  dom: 'Bfrtip',
  buttons: [
  'copy', 'csv', 'excel', 'pdf', 'print'
  ]
});
 $('#example22').DataTable({
  dom: 'Bfrtip',
  buttons: [
    // 'copy', 'csv', 'excel', 'pdf', 'print'
    ]
  });
 $('.tableku').DataTable({
    // dom: 'Bfrtip',
    buttons: [
    // 'copy', 'csv', 'excel', 'pdf', 'print'
    ]
  });
 $('.guru').DataTable({
    // dom: 'Bfrtip',
    buttons: [
    // 'copy', 'csv', 'excel', 'pdf', 'print'
    ]
  });
 $(".select2").select2();
 $(".dropify").dropify();
 $(function () {
  $('[data-toggle="tooltip"]').tooltip()
});

  </script>
<script>
      var ctx = document.getElementById('myChart');
      var myChart = new Chart(ctx, {
          type: 'pie',
          data: {
              labels: ['Undangan', 
                      'Permohonan', 
                      'Laporan', 
                      'Pemberitahuan', 
                      'Himbauan', 
                      'Instruksi',
                      'Edaran',
                      'Keputusan',
                      'Perintah',
                      'Tugas',
                      'Panggilan',
                      'Rekomendasi',
                      'Dinas',
                      'Undangan2',
                      'Berita',
                      'Keterangan',
                      'Pengantar',
                      'Pengumuman',
                      'Peringatan',
                      'Pernyataan',
                      'Kuasa',
                      'Laporan2'],
              datasets: [{
                  label: 'Total Surat',
                  data: [<?php echo $undangan;?>, 
                        <?php echo $Permohonan;?>, 
                        <?php echo $Laporan;?>, 
                        <?php echo $Pemberitahuan;?>, 
                        <?php echo $Himbauan;?>, 
                        <?php echo $Instruksi;?>,
                        <?php echo $Edaran;?>,
                        <?php echo $Keputusan;?>,
                        <?php echo $Perintah;?>,
                        <?php echo $Tugas;?>,
                        <?php echo $Panggilan;?>,
                        <?php echo $Rekomendasi;?>,
                        <?php echo $Dinas;?>,
                        <?php echo $Undangan2;?>,
                        <?php echo $Berita;?>,
                        <?php echo $Keterangan;?>,
                        <?php echo $Pengantar;?>,
                        <?php echo $Pengumuman;?>,
                        <?php echo $Peringatan;?>,
                        <?php echo $Pernyataan;?>,
                        <?php echo $Kuasa;?>,
                        <?php echo $Laporan2;?>
                  ],
                  backgroundColor: [
                      'rgba(255, 99, 132, 0.2)',
                      'rgba(54, 162, 235, 0.2)',
                      'rgba(255, 206, 86, 0.2)',
                      'rgba(75, 192, 192, 0.2)',
                      'rgba(153, 102, 255, 0.2)',
                      'rgba(255, 153, 51, 0.2)',
                      'rgba(255, 0, 102, 0.2)',
                      'rgba(153, 0, 51, 0.2)',
                      'rgba(153, 255, 102, 0.2)',
                      'rgba(204, 51, 255, 0.2)',
                      'rgba(255, 102, 255, 0.2)',
                      'rgba(255, 80, 80, 0.2)',
                      'rgba(102, 255, 102, 0.2)',
                      'rgba(102, 51, 0, 0.2)',
                      'rgba(51, 51, 0, 0.2)',
                      'rgba(204, 255, 102, 0.2)',
                      'rgba(0, 0, 153, 0.2)',
                      'rgba(51, 102, 153, 0.2)',
                      'rgba(51, 153, 102, 0.2)',
                      'rgba(153, 51, 153, 0.2)',
                      'rgba(153, 0, 255, 0.2)',
                      'rgba(0, 153, 0, 0.2)'
                  ],
                  borderColor: [
                      'rgba(255, 99, 132, 1)',
                      'rgba(54, 162, 235, 1)',
                      'rgba(255, 206, 86, 1)',
                      'rgba(75, 192, 192, 1)',
                      'rgba(153, 102, 255, 1)',
                      'rgba(255, 153, 51, 0.2)',
                      'rgba(255, 0, 102, 0.2)',
                      'rgba(153, 0, 51, 0.2)',
                      'rgba(153, 255, 102, 0.2)',
                      'rgba(204, 51, 255, 0.2)',
                      'rgba(255, 102, 255, 0.2)',
                      'rgba(255, 80, 80, 0.2)',
                      'rgba(102, 255, 102, 0.2)',
                      'rgba(102, 51, 0, 0.2)',
                      'rgba(51, 51, 0, 0.2)',
                      'rgba(204, 255, 102, 0.2)',
                      'rgba(0, 0, 153, 0.2)',
                      'rgba(51, 102, 153, 0.2)',
                      'rgba(51, 153, 102, 0.2)',
                      'rgba(153, 51, 153, 0.2)',
                      'rgba(153, 0, 255, 0.2)',
                      'rgba(0, 153, 0, 0.2)'
                  ],
                  borderWidth: 1
              }]
          },
          options: {
              scales: {
                  yAxes: [{
                      ticks: {
                          beginAtZero: true
                      }
                  }]
              }
          }
      });
      </script>
      <script>
      var ctx = document.getElementById('keluar');
      var myChart = new Chart(ctx, {
          type: 'pie',
          data: {
              labels: ['Undangan', 
                      'Permohonan', 
                      'Laporan', 
                      'Pemberitahuan', 
                      'Himbauan', 
                      'Instruksi',
                      'Edaran',
                      'Keputusan',
                      'Perintah',
                      'Tugas',
                      'Panggilan',
                      'Rekomendasi',
                      'Dinas',
                      'Undangan2',
                      'Berita',
                      'Keterangan',
                      'Pengantar',
                      'Pengumuman',
                      'Peringatan',
                      'Pernyataan',
                      'Kuasa',
                      'Laporan2'],
              datasets: [{
                  label: 'Total Surat',
                  data: [<?php echo $undangankeluar;?>, 
                        <?php echo $Permohonankeluar;?>, 
                        <?php echo $Laporankeluar;?>, 
                        <?php echo $Pemberitahuankeluar;?>, 
                        <?php echo $Himbauankeluar;?>, 
                        <?php echo $Instruksikeluar;?>,
                        <?php echo $Edarankeluar;?>,
                        <?php echo $Keputusankeluar;?>,
                        <?php echo $Perintahkeluar;?>,
                        <?php echo $Tugaskeluar;?>,
                        <?php echo $Panggilankeluar;?>,
                        <?php echo $Rekomendasikeluar;?>,
                        <?php echo $Dinaskeluar;?>,
                        <?php echo $Undangan2keluar;?>,
                        <?php echo $Beritakeluar;?>,
                        <?php echo $Keterangankeluar;?>,
                        <?php echo $Pengantarkeluar;?>,
                        <?php echo $Pengumumankeluar;?>,
                        <?php echo $Peringatankeluar;?>,
                        <?php echo $Pernyataankeluar;?>,
                        <?php echo $Kuasakeluar;?>,
                        <?php echo $Laporan2keluar;?>
                  ],
                  backgroundColor: [
                      'rgba(255, 99, 132, 0.2)',
                      'rgba(54, 162, 235, 0.2)',
                      'rgba(255, 206, 86, 0.2)',
                      'rgba(75, 192, 192, 0.2)',
                      'rgba(153, 102, 255, 0.2)',
                      'rgba(255, 206, 86, 0.2)',
                      'rgba(255, 0, 102, 0.2)',
                      'rgba(153, 0, 51, 0.2)',
                      'rgba(153, 255, 102, 0.2)',
                      'rgba(204, 51, 255, 0.2)',
                      'rgba(255, 102, 255, 0.2)',
                      'rgba(255, 80, 80, 0.2)',
                      'rgba(102, 255, 102, 0.2)',
                      'rgba(102, 51, 0, 0.2)',
                      'rgba(51, 51, 0, 0.2)',
                      'rgba(204, 255, 102, 0.2)',
                      'rgba(0, 0, 153, 0.2)',
                      'rgba(51, 102, 153, 0.2)',
                      'rgba(51, 153, 102, 0.2)',
                      'rgba(153, 51, 153, 0.2)',
                      'rgba(153, 0, 255, 0.2)',
                      'rgba(0, 153, 0, 0.2)'
                  ],
                  borderColor: [
                      'rgba(255, 99, 132, 1)',
                      'rgba(54, 162, 235, 1)',
                      'rgba(255, 206, 86, 1)',
                      'rgba(75, 192, 192, 1)',
                      'rgba(153, 102, 255, 1)',
                      'rgba(255, 206, 86, 0.2)',
                      'rgba(255, 0, 102, 0.2)',
                      'rgba(153, 0, 51, 0.2)',
                      'rgba(153, 255, 102, 0.2)',
                      'rgba(204, 51, 255, 0.2)',
                      'rgba(255, 102, 255, 0.2)',
                      'rgba(255, 80, 80, 0.2)',
                      'rgba(102, 255, 102, 0.2)',
                      'rgba(102, 51, 0, 0.2)',
                      'rgba(51, 51, 0, 0.2)',
                      'rgba(204, 255, 102, 0.2)',
                      'rgba(0, 0, 153, 0.2)',
                      'rgba(51, 102, 153, 0.2)',
                      'rgba(51, 153, 102, 0.2)',
                      'rgba(153, 51, 153, 0.2)',
                      'rgba(153, 0, 255, 0.2)',
                      'rgba(0, 153, 0, 0.2)'
                  ],
                  borderWidth: 1
              }]
          },
          options: {
              scales: {
                  yAxes: [{
                      ticks: {
                          beginAtZero: true
                      }
                  }]
              }
          }
      });
      </script>
      <script>
          CKEDITOR.replace( 'editor1' );
      </script>
<!-- END PAGE LEVEL JS-->
</body>
</html>