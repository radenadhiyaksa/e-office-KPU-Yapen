<!DOCTYPE html>
<html lang="en" data-textdirection="ltr" class="loading">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta name="description" content="Robust admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities.">
  <meta name="keywords" content="admin template, robust admin template, dashboard template, flat admin template, responsive admin template, web app">
  <meta name="author" content="PIXINVENT">
  

  <!-- BEGIN VENDOR CSS-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/css/bootstrap.css">
  <!-- font icons-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/fonts/icomoon.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/fonts/flag-icon-css/css/flag-icon.min.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/vendors/css/extensions/pace.css">
  <!-- END VENDOR CSS-->
  <!-- BEGIN ROBUST CSS-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/css/bootstrap-extended.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/css/app.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/css/colors.css">
  <!-- END ROBUST CSS-->
  <!-- BEGIN Page Level CSS-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/css/core/menu/menu-types/vertical-menu.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/css/core/menu/menu-types/vertical-overlay-menu.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/css/core/colors/palette-gradient.css">
  <!-- END Page Level CSS-->
  <!-- BEGIN Custom CSS-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>assets/css/style.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>css/dropify.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>date-picker/bootstrap-datepicker.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets') ?>/data-table/select2.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>summernote/summernote.css">


  <style type="text/css">
    html body{
      overflow-x: hidden;
    }
    .hide{
      display: none;
    }
    .alert{
      color:white!important;
    }
  </style>

  <style type="text/css" media="print">
  @page {
    size: auto;   /* auto is the initial value */
    margin: 0;  /* this affects the margin in the printer settings */
    }
  </style>
  
</head>
<body data-open="click" data-menu="vertical-menu" data-col="2-columns">

<section>
  <div class="tab-pane p-4" id="profile2" role="tabpanel" >
              <div class="col-md-12 p-4" id="print" style="padding-top: 10px; padding-right: 50px; padding-left: 50px;">
                <br>
                <ul class="media-list row" style="border: 0px!important;margin-left: -30px;margin-right: 10px;">
                  <li class="media" style="border: 0px!important;">
                    <div class="media-left">
                      <a href="#">
                        <img class="media-object width-100" src="<?php echo base_url('assets/kpu.jpg') ?>" alt="Generic placeholder image"  style="width: 80px;">
                      </a>
                    </div>
                    <div class="media-body media-search">
                      <center>
                        <h3 style="font-size: 1.5em; font-family: Tahoma; letter-spacing: 3px;">KOMISI PEMILIHAN UMUM</h3>
                        <h3 style="font-size: 1.5em; font-family: Tahoma; letter-spacing: 3px; margin-top: -10px;">KABUPATEN KEPULAUAN YAPEN</h3>
                        <span style="font-size: 1em; font-family: Tahoma; letter-spacing: 1.4px">Alamat : Jl. Maluku - Serui</span><br>
                      </center>
                    </div>
                  </li>
                </ul>
                
                <table style="font-family: Tahoma" width="100%">
                <tr>
                  <td width="50%">Telp : 0983 - 34104</td>
                  <td align="right">Fax : 0983 - 33385</td>
                </tr>
                </table>

                <hr>

                <!-- <p>
                  <table width="100%">
                    <tr>
                      <td width="10%"><b>Nomor</b></td>
                      <td width="1%">:</td>
                      <td><?php echo $nomor;?>
                        <span style="float: right;margin-right: 45px;" id="tempat">Serui, 
                  <?php echo date('d F Y'); ?></span>
                      </td>
                    </tr>
                    <tr>
                      <td><b>Sifat</b></td>
                      <td>:</td>
                      <td><?php echo $sifat;?></td>
                    </tr>
                    <tr>
                      <td><b>Lampiran</b></td>
                      <td>:</td>
                      <td><?php echo $lampiran;?></td>
                    </tr>
                    <tr>
                      <td><b>Perihal</b></td>
                      <td>:</td>
                      <td><?php echo $perihal;?></td>
                  </table>
                </p> -->
                <!-- <p style="margin-top: -10px!important;">Nomor &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <span id="nomor"></span></p>
                <p style="margin-top: -10px!important;">Sifat &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <span id="sifat"></span></p>
                <p style="margin-top: -10px!important;">Lampiran &nbsp;&nbsp;&nbsp;&nbsp;: <span id="lampiran"></span></p>
                <p style="margin-top: -10px!important;">Perihal &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <span ><u><b id="perihal"></b></u></span></p> -->
                <span style="text-align: justify; top: 0px; font-family: Tahoma;" id="isi"><?php echo $isi_surat?></span>
                 <p style="text-align: center; font-family: Tahoma; margin-left: 380px; margin-top: 10px">Sekretaris<br>Komisi Pemilihan Umum</br>Kabupaten Kepulauan Yapen,<br><br><br><br><br><br><?php echo $ttd ?></p>
                <span style="text-align: left; font-family: Tahoma; left: 80px;">Tembusan:</span><br>
                <p id="tembusan" style="font-family: Tahoma"><?php echo $tembusan;?></p>
              </div>
            </div>
</section>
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
<!-- END ROBUST JS-->
<!-- BEGIN PAGE LEVEL JS-->
<!-- <script src="<?php echo base_url('assets/') ?>app-assets/js/scripts/pages/dashboard-2.js" type="text/javascript"></script> -->
<script type="text/javascript">
  window.print();
</script>
</body>
</html>