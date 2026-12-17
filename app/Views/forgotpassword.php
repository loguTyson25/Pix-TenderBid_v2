<!--Karan-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to <?=esc(cfg('brand.app_name'))?></title>
    <meta name="description" content="The small framework with powerful features">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/<?=esc(cfgImagePath('brand.favicon'))?>">
  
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
 <style>
 html, body {
  height: 100%;
  margin: 0;
  padding: 0;
  /*overflow:hidden;*/
}

body {
  display: flex;
  flex-direction: column;
}

.background {
  flex: 1;
  background: url('images/landing_page_gif1.gif') center center no-repeat;
  background-size: cover;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  padding-top: 30px;
  padding-bottom: 30px;
}
.top-title {
      width: 100%;
      padding: 15px 0;
      text-align: center;
      font-weight: 700;
      color: white;
      font-size: 1.5rem;
      user-select: none;
      /*margin-top:20px;*/
    }

.header-custom {
  background: url('images/header-bg.png') center center / cover no-repeat;
  padding: 10px 0;
}

/* Title font styles */
.text-tamil {
  color: #8B0000;
  font-weight: bold;
  font-size: 1.7rem;
}

.text-english {
  color: #8B0000;
  font-weight: bold;
  font-size: 1.5rem;
  margin-top: 0.5rem;
}

    .Login_error_style {
        text-align: center;
        color: red;
        margin-bottom: 10px;
    }
    .login_sec h1 {
    color: #fff;
    }
    .login-btn {
      background-color: #8B0000;
      color: white;
      font-weight: bold;
      font-weight:600!important;
    }
    .top-banner {
      background-color: white;
      padding: 1rem 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .top-banner img {
      height: 80px;
    }
    .top-banner h3 {
      color: #8B0000;
      font-weight: bold;
      text-align: center;
      flex-grow: 1;
    }
    
footer p {
  margin-bottom: 0;
  padding-bottom: 0;
}

@media (min-width: 1600px) {
  .background {
    min-height: 80vh;
  }
  .login-container{
      margin-top:80px;
  }
  .top-title{
      margin-top:40px;
  }
  .text-tamil {
      font-size: 2.1rem;
    }
}
/*@media (min-width: 1200px) {*/
/*  .background {*/
/*    min-height: 40vh;*/
/*  }*/
/*  .login-container{*/
/*      margin-top:40px;*/
/*  }*/
/*}*/
</style>
 
</head>

 <!-- Google Font: Source Sans Pro -->
 
 
<body>
    <!--<div class="header">-->
    <!--    <div class="container">-->
    <!--        <div class="col-sm-2 d-none d-md-flex justify-end">-->
    <!--            <div align="left">-->
    <!--                <img src="/images/TAHDCO_Banner.png">-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <header class="header-custom">
  <div class="container-fluid">
    <div class="row align-items-center text-center text-md-start">
      
      <!-- Left Logo -->
      <div class="col-12 col-md-2 mb-2 mb-md-0 d-flex justify-content-center align-items-center">
        <img src="<?=esc(cfgImagePath('brand.login_logo_left'))?>" alt="Logo" class="img-fluid" style="max-height: 80px;">
      </div>
      
      <!-- Title Text -->
      <div class="col-12 col-md-8">
        <div class="text-center">
          <h4 class="fw-bold mb-0 text-english" style="color: #8B0000; font-weight: bold; font-size: 1.8rem;">
            <?=esc(cfg('brand.org_legal'))?>
          </h4>
        </div>
      </div>
      
      <!-- Right Logo -->
      <div class="col-12 col-md-2 mb-2 mb-md-0 d-flex justify-content-center align-items-center">
        <img src="<?=esc(cfgImagePath('brand.login_logo_right'))?>" alt="<?=esc(cfg('brand.org_short'))?> Logo" class="img-fluid" style="max-height: 80px;">
      </div>

    </div>
  </div>
</header>

    

        

<div class="background">
    <div class="top-title">
      <h3><?=esc(cfg('brand.login_heading'))?></h3>
    </div>
<div class="login_sec">
<div class="login_sec" style="width:90%;">
      <div align="center" class="login-content">
          <div class="logo-wrapper">
    <img src="<?=esc(cfgImagePath('brand.login_logo_center'))?>" alt="<?=esc(cfg('brand.org_short'))?> Logo" style="height: 80px;">
  </div>
          <div class="clearfix"></div><br><br>
 <?php if(session()->getFlashdata('success1')): ?>
                        <div class="alert alert-success rounded-0">
                            <?= session()->getFlashdata('success1') ?>
                        </div>
                    <?php endif; ?>
           <?php if(isset($nouser)): ?>
                <div class="alert alert-danger">
               <?= $nouser; ?>
          </div>
           <?php endif; ?>
           <?php if(isset($reset)): ?>
                <div class="alert alert-success">
               <?= $reset; ?>
          </div>
           
            <?php endif; ?>
          <?php if(isset($validation)): ?>
          <div class="alert alert-danger">
               <?= $validation->listErrors(); ?>
          </div>
          <?php endif; ?>
          <h1 style="color:#494949;">Forgot your password?</h1>
          <form class="login-form"  method="post" action="/ForgotPassword" >
            <div class="form-group">
              <input class="form-control" type="text"  name="useremail" placeholder="Enter Email Address" autofocus>
            </div>
            <br>
            <div class="form-group btn-container">
              <button class="btn login-btn w-100">Submit</button>
            </div>
            <div class="form-group">
              <div class="utility">
                <p class="text-center"><a href="/"><i class="fa fa-angle-double-left" aria-hidden="true"></i> <strong>Back to Login</strong></a> </p>
              </div>
            </div>
          </form>
      </div>
</div>
    </div>
    </div>

        
<!--        <div class="container py-3">-->
<!--  <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 text-muted small">-->

<!--    <div>-->
<!--      <p class="mb-1">-->
<!--        <strong>Copyright © <?=esc(cfg('footer.copyright_year'))?> -->
<!--          <a href="<?=esc(cfg('contact.website'))?>"><span class="tahdco text-danger"><?=esc(cfg('brand.org_short'))?></span></a>-->
<!--        </strong>-->
<!--      </p>-->
<!--      <p class="mb-1">-->
<!--          <strong>-->
<!--        <a href="mailto:<?=esc(cfg('contact.email'))?>" class="text-decoration-none text-dark">-->
<!--          <?=esc(cfg('contact.email'))?>-->
<!--        </a> | +<?=esc(cfg('contact.phone'))?>-->
<!--        </strong>-->
<!--      </p>-->
<!--    </div>-->

<!--    <div>-->
<!--        <strong>-->
<!--      <p class="mb-1">-->
<!--        <?=esc(str_replace(cfg('brand.org_short') . ', ', '', str_replace(' - ', ' – ', cfg('contact.address'))))?>-->
<!--      </p>-->
<!--      <p class="mb-1">-->
<!--        <?=esc(cfg('brand.org_copyright'))?>.<br>-->
<!--        All rights reserved.-->
<!--      </p>-->
<!--      </strong>-->
<!--    </div> -->

<!--    <div> -->
<!--        <strong>-->
<!--      <p class="mb-1">-->
<!--        Developed by -->
<!--        <a href="https://pixoustech.com/" class="fw-semibold text-danger text-decoration-none">Pixous Technologies</a>-->
<!--      </p>-->
<!--       </strong>-->
<!--    </div>-->

<!--  </div>-->
<!--</div>-->
<div class="container py-3">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 text-muted small">

    <div>
      <p class="mb-1">
        <strong>Copyright © <?=esc(cfg('footer.copyright_year'))?> 
          <a href="<?=esc(cfg('contact.website'))?>"><span class="brand-name text-danger"><?=esc(cfg('brand.org_short'))?></span></a>
        </strong>
      </p>
      <p class="mb-1">
          <strong>
        <a href="mailto:<?=esc(cfg('contact.email'))?>" class="text-decoration-none text-dark">
          <?=esc(cfg('contact.email'))?>
        </a> | +<?=esc(cfg('contact.phone'))?>
        </strong>
      </p>
    </div>

    <div>
        <strong>
      <p class="mb-1">
        <?=esc(str_replace(cfg('brand.org_short') . ', ', '', str_replace(' - ', ' – ', cfg('contact.address'))))?>
      </p>
      <p class="mb-1">
        <?=esc(cfg('brand.org_copyright'))?>.<br>
        All rights reserved.
      </p>
      </strong>
    </div> 

    <div> 
        <strong>
      <?php if (cfg('footer.developed_by') !== ''): ?><p class="mb-1">Developed by <a href="<?=esc(cfg('footer.developed_by_url'))?>" class="fw-semibold text-danger text-decoration-none"><?=esc(cfg('footer.developed_by'))?></a></p><?php endif; ?>
       </strong>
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
