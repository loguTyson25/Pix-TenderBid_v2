<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?=$page_title; ?>Welcome to Tender Integrated Process System (TIPS)</title>
    <meta name="description" content="The small framework with powerful features">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/images/favicontn.png">
  
  <!-- Font Awesome -->
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
   <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
   <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="theme/dist/css/main.css" rel="stylesheet" />
    <link href="theme/dist/css/theme/panel.css" rel="stylesheet" />
     <link href="theme/dist/css/site.css" rel="stylesheet" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="theme/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
 
 
</head>
 

 

   

 <!-- Google Font: Source Sans Pro -->
 
 
<body class="material-half-bg">
    <div class="header">
        <div class="container">
            <div class="col-sm-2 d-none d-md-flex justify-end">
                <div align="left">
                    <img src="<?php echo base_url(); ?>/<?=esc(cfgImagePath('brand.logo'))?>" alt="<?=esc(cfg('brand.org_short'))?> Logo" style="max-height:80px;">
                </div>
            </div>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="login_sec">

        

<style>
    .Login_error_style {
        text-align: center;
        color: red;
        margin-bottom: 10px;
    }
</style>

<div align="center"><h1>Tender Integrated Process System (TIPS)</h1></div>
<div align="center" class="login-content">
    <h1>Login Success</h1>
    <?php
    $session = session();
    pr($session); ?>

</div>


        <div class="copyright">
            <div class="">
                <div class="col-lg-12 col-xs-12">
                    <p>&copy; Copyright <?=date('Y')?> <?=esc(cfg('brand.org_copyright'))?>.<br> All Rights Reserved.<br> For any enquiry, call us at <?=esc(cfg('contact.phone'))?></p>
                </div>
            </div>
        </div>
    </div>

<!-- jQuery -->
<script src="<?php echo base_url('theme/plugins/jquery/jquery.min.js') ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?php echo base_url('theme/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url('theme/dist/js/adminlte.min.js') ?>"></script>

<!-- -->

</body>
</html>
