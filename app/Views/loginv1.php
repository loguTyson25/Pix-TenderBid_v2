<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to Tender Integrated Process System (TIPS)</title>
    <meta name="description" content="The small framework with powerful features">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/images/favicontn.png">
  
  <!-- Font Awesome -->
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
   <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
   <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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
  /*overflow: hidden;*/
}

body {
  display: flex;
  flex-direction: column;
  margin: 0;
  padding: 0;
  font-family: 'Poppins', sans-serif;
}

/*.background {*/
  /*min-height: 100vh; */
  /*background: url('uploads/landingPage1.gif') center center no-repeat;*/
/*  background: url('images/background1.png') center center no-repeat;*/
/*  background-size: cover;*/
/*  display: flex;*/
/*  flex-direction: column;*/
/*  justify-content: center;*/
/*  align-items: center;*/
/*}*/
.background {
  height: 100%; /* Not min-height */
  background: url('images/background1.png') center center no-repeat;
  background-size: cover;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-start; /* Align content to top */
  padding-top: 2rem;
  padding-bottom: 2rem;/* Optional space from top */
}

.top-title h3 {
  font-family: 'Poppins', sans-serif;
  font-weight: 600;
  font-size: 1.5rem;
  text-align: center;
  margin-top: 0;
  /*padding-top: 1rem;*/
  margin-bottom: 2rem;
  color: white;
}
.login-container {
  background: white;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  width: 100%;
  max-width: 400px; /* Control max size */
  height: auto; /* Let content decide height */
}


    .login-title {
      font-size: 1.5rem;
      font-weight: bold;
    }
    .logo-wrapper {
  text-align: center;
}
.login-btn {
      background-color: #8B0000;
      color: white;
      font-weight: bold;
    }


 
     .btn-funky-moon {
    background: #A770EF;  /* fallback for old browsers */
    background: -webkit-linear-gradient(145deg, #FDB99B, #CF8BF3, #A770EF);  /* Chrome 10-25, Safari 5.1-6 */
     background: linear-gradient(145deg, #FDB99B, #CF8BF3, #A770EF); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
    
    color: #fff;
    
}
/*.top-banner {*/
/*      background-color: white;*/
/*      padding: 1rem 2rem;*/
/*      display: flex;*/
/*      align-items: center;*/
/*      justify-content: space-between;*/
/*    }*/
/*    .top-banner img {*/
/*      height: 80px;*/
/*    }*/
/*    .top-banner h3 {*/
/*      color: #8B0000;*/
/*      font-weight: bold;*/
/*      text-align: center;*/
/*      flex-grow: 1;*/
/*    }*/
.top-banner {
  background-color: white;
  padding: 1rem 2rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  font-family: 'Poppins', sans-serif;
}

.logo-img {
  height: 80px;
  width: auto;
}

.text-center {
  text-align: center;
}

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

    
    .footer {
  /*padding-top: 20px;*/
  text-align: center;
  background-color: #fff;
  font-size: 14px;
  color: #333;
  box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.05);
}

.footer .tahdco {
  color: #800000; /* Maroon color for TAHDCO */
}

.footer a {
  color: #800000;
  text-decoration: none;
}

.footer a:hover {
  text-decoration: underline;
}

.footer .developed {
  margin-top: 10px;
  color: #555;
}

.footer .px-link {
  color: #6c63ff; /* Purple shade for Pixous Technologies */
}
 /* Disable scroll on desktop (width >= 992px) */
/*@media (min-width: 992px) {*/
/*  html, body {*/
/*    overflow: hidden;*/
/*  }*/
/*}*/

/* Enable scroll on tablets (768px - 991px) and mobiles (<768px) */
/*@media (max-width: 991px) {*/
/*  html, body {*/
/*    overflow: auto;*/
/*  }*/
/*}*/

/* Desktop view: 992px and above */
/*@media (min-width: 992px) {*/
/*  html, body {*/
/*    height: 100vh;*/
    /*overflow: hidden;*/
/*  }*/

/*  .background {*/
/*    flex: 1;*/
    overflow-y: auto; /* In case content overflows internally */
/*  }*/

/*  .login-container {*/
    max-height: calc(100vh - 160px); /* Adjust to fit between header and footer */
/*    overflow-y: auto;*/
/*  }*/
/*}*/

/* Tablet & Mobile view: below 992px */
/*@media (max-width: 991px) {*/
/*  html, body {*/
/*    height: auto;*/
/*    overflow: auto;*/
/*  }*/

/*  .background {*/
/*    min-height: auto;*/
/*  }*/

/*  .login-container {*/
/*    max-height: none;*/
/*  }*/
/*}*/

   
    
</style>
</head>
 <!-- Google Font: Source Sans Pro -->
 <body>
  <!--  <div class="top-banner">-->
  <!--  <img src="images/tamilnadu.png" alt="Tamil Nadu Logo" style="height: 80px;">-->
  <!--  <h3 class="mx-3">தமிழ்நாடு ஆதிதிராவிடர் வீட்டு வசதி மற்றும் மேம்பாட்டு கழகம்</h3>-->
  <!--  <h3 class="mx-3">Tamil Nadu Adi Dravidar Housing & Development Corporation Ltd</h3>-->
    <!--<h3 class="mx-3">TENDER INTEGRATED PROCESS SYSTEM – TIPS</h3>-->
  <!--  <img src="images/tahdco.png" alt="TAHDCO Logo" style="height: 80px;">-->
  <!--</div>-->
 <div class="top-banner d-flex align-items-center justify-content-between">
  <img src="images/tamilnadu.png" alt="Tamil Nadu Logo" class="logo-img">

  <div class="text-center flex-grow-1">
    <h5 class="mb-0 text-tamil">தமிழ்நாடு ஆதிதிராவிடர் வீட்டு வசதி மற்றும் மேம்பாட்டு கழகம்</h5>
    <h6 class="text-english">Tamil Nadu Adi Dravidar Housing & Development Corporation Ltd</h6>
  </div>

  <img src="images/tahdco.png" alt="TAHDCO Logo" class="logo-img">
</div>

  <div class="background">
      <div class="top-title">
    <h3>TENDER INTEGRATED PROCESS SYSTEM – TIPS</h3>
  </div>
<!--<div class="background-section">-->
    <div class="login-container">
            <div class="logo-wrapper">
    <img src="images/tipslogo.png" alt="TAHDCO Logo" style="height: 80px;">
  </div>
      <div class="text-center mb-1 login-title">Login into account</div>
      <p class="text-center mb-4 text-muted">Use your credentials to access your account</p>
      <form class="login-form" method="post" action="<?= base_url('auth') ?>">
        <?php $session = session(); if($session->getFlashdata('error')): ?>
                        <div class="alert alert-danger rounded-0">
                            <?= $session->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>
                    <?php if($session->getFlashdata('success')): ?>
                        <div class="alert alert-success rounded-0">
                            <?= $session->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>
        <div class="mb-3">
          <label for="email" class="form-label">Username</label>
          <input type="text" class="form-control" autocomplete="off" placeholder="Enter your Username" required="" data-val-required="Email Address is required." id="UserName" name="username" value="">
          <!--<input class="form-control" type="text" autocomplete="off" placeholder="Username" required="" data-val="true" data-val-required="The UserName field is required." id="UserName" name="username" value="">-->
        </div>
        <div class="mb-2">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" autocomplete="off" placeholder="Enter your password" required="" data-val="true" data-val-required="The Password field is required." id="Password" name="userpassword">
        </div>
        <div class="form-group">
            <div class="utility">
                <p><a href="ForgotPassword">Forgot Password?</a></p>
            </div>
        </div>
        <button type="submit" class="btn login-btn w-100">Login</button>
        <input name="__RequestVerificationToken" type="hidden" value="CfDJ8OGahNJDVEBJseXNjh1OPS42LCnheEndqsIqpDCNHFz50UExMWPph-btCUoelkodnp7kACsvTasg5xQrX9O1ynR-Dcp3d8pM8aDitLB0uoFTdVfhmvvkXSgO6qurLsIsCzrLutAgdLhU4_DrRuV5Y7U" />
      </form>
    </div>
  <!--</div>-->
</div>


        
            <div class="footer">
                <hr>
  <p><strong>Copyright © 2023 <span class="tahdco">TAHDCO</span></strong>. All rights reserved.</p>
  <hr>
  <p>
    © Tamilnadu Adi Dravidar Housing & Development Corporation. All rights Reserved.<br>
    TAHDCO, #31, Cenotaph Road, Teynampet, Chennai – 600018.<br>
    <a href="mailto:tahdcoheadoffice@gmail.com">tahdcoheadoffice@gmail.com</a> | 91 44 24310221
  </p>
  <p class="developed">Developed by <a href="#" class="px-link">Pixous Technologies</a></p>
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
