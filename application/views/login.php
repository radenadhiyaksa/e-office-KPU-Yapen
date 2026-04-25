<!DOCTYPE html>
<html lang="en" data-textdirection="ltr" class="loading">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="Robust admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, robust admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="PIXINVENT">
    <title>e-Office KPU Yapen | Login</title>
    <link rel="shorcut icon" type="text/css" href="<?php echo base_url().'assets/favicon.ico'?>">
     <!-- BEGIN VENDOR CSS-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/css/bootstrap.css">
    <!-- font icons-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/fonts/icomoon.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/fonts/flag-icon-css/css/flag-icon.min.css">
    
    <!-- END VENDOR CSS-->
    <!-- BEGIN ROBUST CSS-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/css/app.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/') ?>app-assets/css/colors.css">
    <!-- END ROBUST CSS-->

</head>
<body data-open="click" data-menu="vertical-menu" data-col="1-column" class="vertical-layout vertical-menu 1-column  blank-page blank-page">
        <!-- ////////////////////////////////////////////////////////////////////////////-->
        
            <div class="content-wrapper">
             <div class="content-header row">
              </div>
              <div class="content-body"><section class="flexbox-container">
                <div class="col-md-4 offset-md-4 col-xs-10 offset-xs-1  box-shadow-2 p-0">
                    <div class="card border-grey border-lighten-3 m-0">
                        <div class="card-header no-border">
                            <div class="card-title text-xs-center">
                                <p class="login-box-msg"> <img width="150px;" src="<?php echo base_url().'assets/kpu.jpg'?>"></p>
                                <div class= style ="color: #ac92ec;">Aplikasi e-Office Komisi Pemilihan Umum<br>Kabupaten Kepulauan Yapen</span></b></div>

                            </div>
                            <div class="card-body collapse in">
                                <div class="card-block">
                                    <form class="form-horizontal form-simple" action="<?php echo base_url('auth/login') ?>" method="post" novalidate>
                                        <fieldset class="form-group position-relative has-icon-left mb-0">
                                            <input type="text" class="form-control form-control-lg input-lg" autocomplete="off" id="user-name" name="username" placeholder="Masukan Username" required>
                                            <div class="form-control-position">
                                                <i class="icon-head"></i>
                                            </div>
                                        </fieldset>
                                        <fieldset class="form-group position-relative has-icon-left">
                                         <input type="password" class="form-control form-control-lg input-lg" id="user-password" autocomplete="off" name="password" placeholder="Masukan Password" required>
                                         <div class="form-control-position">
                                            <i class="icon-key3"></i>
                                        </div>
                                    </fieldset>
                                    <button type="submit" class="btn btn-primary btn-lg btn-block"></i> Login</button>
                                </form>
                            </div>
                        </div>
                         <?php if ($this->session->flashdata('error')!==null): ?>
                            <div class="alert alert-danger">
                             Username atau password salah. Silahkan mencoba kembali!
                         </div>
                         <?php else: ?>
                            <p class="float-sm-left text-xs-center m-0"></p>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
</body>

<footer style="width: 100%;center: 0;position: fixed;bottom: 0" class="footer footer-static footer-light navbar-border">
  <p class="clearfix text-muted text-sm-center mb-0 px-2"><span class="float-md-center d-xs-block d-md-inline-block">Copyright  &copy; 2020 - <script type='text/javascript'>var creditsyear = new Date();document.write(creditsyear.getFullYear());</script> <a expr:href='data:blog.homepageUrl'><data:blog.title/></a> <a href="https://kab-kepulauanyapen.kpu.go.id" target="_blank" class="text-bold-800 grey darken-2">Tim IT KPU Kabupaten Kepulauan Yapen </a>. All rights reserved. </span></p>
</footer>

</html>