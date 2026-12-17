<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title><?=esc(brandTitle($title ?? ''))?> </title>
	<?php
		$uri = current_url(true);
	if (strpos($uri, 'viewAndopenSessionContractor') !== false) :?>
  <meta http-equiv="refresh" content="30; url=<?=$uri?>">


    <?php endif	?>
	<meta name="description" content="<?=esc(cfg('brand.org_legal'))?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- ✅ Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <!-- ✅ jQuery FIRST -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<link rel="shortcut icon" href="<?php echo base_url(); ?>/<?=esc(cfgImagePath('brand.favicon'))?>" />
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
	 <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo site_url(); ?>theme/plugins/fontawesome-free/css/all.min.css">
  <link
        rel="stylesheet"

        href="https://site-assets.fontawesome.com/releases/v5.15.4/css/all.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?php echo site_url(); ?>theme/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="<?php echo site_url(); ?>theme/plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo site_url(); ?>theme/dist/css/adminlte.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="<?php echo site_url(); ?>theme/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  
   <!--<script src="<?php echo site_url(); ?>theme/plugins/jquery/dropify.min.css"></script>-->


  <!-- summernote -->
  <!--<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/dropify/dist/css/dropify.min.css">-->


  <link rel="stylesheet" href="<?php echo site_url(); ?>theme/plugins/summernote/summernote-bs4.min.css">
  <link rel="stylesheet" href="<?php echo site_url(); ?>theme/plugins/toastr/toastr.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet" />
  <link href="<?php echo site_url(); ?>theme/dist/css/smart_wizard_all.min.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="<?php echo site_url(); ?>theme/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?php echo site_url(); ?>theme/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <link href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.dataTables.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet" />
    <!--<script src="https://code.jquery.com/jquery-3.3.1.js"></script>-->

<!-- Dropify CSS from CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/dropify/dist/css/dropify.min.css">


	<style>
	 input::-webkit-outer-spin-button,
      input::-webkit-inner-spin-button {
        display: none;
      }
    .nav-item p {color : #050354; }
    .nav-treeview p { color : #666666;}
    .nav-link .active p {color: #ffffff;}
	.buttons-excel {background-color: #2e7555 !important;
border-color: #2b6b4f !important;
	    color : #ffffff !important;
	}
    div.input-group.date label.error{
      position: absolute !important;
      top:40px !important;
      margin-bottom : 10px;
    }
    .form-control-xs {
  height: 22px;
  padding: 2px 5px;
  font-size: 12px;
  line-height: 1.5; /* If Placeholder of the input is moved up, rem/modify this. */
  border-radius: 3px;
}
    html {
      height : 100%;
    }
	.center{display: flex;justify-content: center;align-items: center}.buttons{padding: 10px;background-color: #d6d4d4;border-radius: 8px;position: relative}.dot{height: 14px;width: 14px;background-color: green;border-radius: 50%;position: absolute;left:27%;display: flex;justify-content: center;align-items: center;font-size: 8px;color: #fff;opacity: 0}.cart-button{height: 48px}.cart-button:focus{box-shadow: none}.cart{position: relative;height: 48px !important;width: 50px;margin-right: 8px;display: flex;justify-content: center;align-items: center;background-color: #fff;padding: 11px;border-radius: 5px;font-size: 21px}.cart-button.clicked span.dot{animation: item 0.3s ease-in forwards}@keyframes item{0%{opacity: 1;top:30%;left: 30%}25%{opacity:1;left: 26%;top: 0%}50%{opacity:1;left: 23%;top: -22%}75%{opacity:1;left: 19%;top: -18%}100%{opacity:1;left: 14%;top: 28%}}
	label.error { color : #ff0000;
	font-size:12px;}
	  .container {
	      
	max-width: 500px;
	  }
    section.content{
      min-height:580px !important;
    }
    footer .main-footer:first-of-type {
 display: none;
}
	  .content-wrapper , #content-wrapper{
   
      background:url('<?php echo site_url(); ?>images/bg.png') repeat;
	      background-color:#FFFFFF !important;
	  }
    h1.m-0 {background: #FFFFFF;
  border-left: .7rem solid #084298;
  margin: 1.5em .7rem;
  padding: 0.5em .7rem;
 text-transform : uppercase;
}
 .main-footer {
  color : #020202 !important;
  font-size: 12px !important;
 }
.main-footer1{
  width : 80%;
  float : right;
    border-top: 1px solid #dee2e6;
    color: #869099;
    padding: 1rem;
    background-color:#174464;
    color : #ffffff;
}

.social-icons{display: flex;margin: 10px 0;}
.social-icons a{width:30px;height:30px;display:flex;justify-content: center; padding-top:4px;
	align-items:center;border-radius:50%;margin-right:5px;color:#fff; font-size:16px; text-decoration:none;-webkit-transition: all ease 0.3s; -moz-transition: all ease 0.3s; -o-transition: all ease 0.3s; -ms-transition: all ease 0.3s; transition: all ease 0.3s;}
.social-icons a:hover {opacity: 0.5;}
.social-icons a.facebook{background-color: #4267B2;}
.social-icons a.twitter{background-color: #1DA1F2;}
.social-icons a.google-plus{background-color: #DB4437;}
.social-icons a.youtube-play{background-color: #FF0000;}
.social-icons a.linkedin{background-color: #0077b5;}
.social-icons a.instagram{background-color: #f756b3;}
	 #pageloader
{
  background: rgba( 255, 255, 255, 0.8 );
  display: none;
  height: 100%;
  position: fixed;
  width: 100%;
  z-index: 9999;
}

#pageloader img
{
  left: 50%;
  margin-left: -32px;
  margin-top: -32px;
  position: absolute;
  top: 50%;
}
 
.border-start-primary {
  border-left-color: #0061f2 !important;
}

.border-start-secondary {
  border-left-color: #6900c7 !important;
}

.border-start-success {
  border-left-color: #00ac69 !important;
}

.border-start-info {
  border-left-color: #00cfd5 !important;
}

.border-start-warning {
  border-left-color: #f4a100 !important;
}

.border-start-danger {
  border-left-color: #e81500 !important;
}

.border-start-light {
  border-left-color: #f2f6fc !important;
}

.border-start-dark {
  border-left-color: #212832 !important;
}

.border-start-black {
  border-left-color: #000 !important;
}

.border-start-white {
  border-left-color: #fff !important;
}

.border-start-red {
  border-left-color: #e81500 !important;
}

.border-start-orange {
  border-left-color: #f76400 !important;
}

.border-start-yellow {
  border-left-color: #f4a100 !important;
}

.border-start-green {
  border-left-color: #00ac69 !important;
}

.border-start-teal {
  border-left-color: #00ba94 !important;
}

.border-start-cyan {
  border-left-color: #00cfd5 !important;
}

.border-start-blue {
  border-left-color: #0061f2 !important;
}

.border-start-indigo {
  border-left-color: #5800e8 !important;
}

.border-start-purple {
  border-left-color: #6900c7 !important;
}

.border-start-pink {
  border-left-color: #e30059 !important;
}

.border-start-red-soft {
  border-left-color: #f1e0e3 !important;
}

.border-start-orange-soft {
  border-left-color: #f3e7e3 !important;
}

.border-start-yellow-soft {
  border-left-color: #f2eee3 !important;
}

.border-start-green-soft {
  border-left-color: #daefed !important;
}

.border-start-teal-soft {
  border-left-color: #daf0f2 !important;
}

.border-start-cyan-soft {
  border-left-color: #daf2f8 !important;
}

.border-start-blue-soft {
  border-left-color: #dae7fb !important;
}

.border-start-indigo-soft {
  border-left-color: #e3ddfa !important;
}

.border-start-purple-soft {
  border-left-color: #e4ddf7 !important;
}

.border-start-pink-soft {
  border-left-color: #f1ddec !important;
}

.border-start-primary-soft {
  border-left-color: #dae7fb !important;
}

.border-start-secondary-soft {
  border-left-color: #e4ddf7 !important;
}

.border-start-success-soft {
  border-left-color: #daefed !important;
}

.border-start-info-soft {
  border-left-color: #daf2f8 !important;
}

.border-start-warning-soft {
  border-left-color: #f2eee3 !important;
}

.border-start-danger-soft {
  border-left-color: #f1e0e3 !important;
}


.filters input {
    width: 100%;
    padding: 3px;
    box-sizing: border-box;
}

	</style>
	<link rel="stylesheet" href="<?php echo site_url(); ?>theme/sweetalert.css">
	<!--<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">-->
	<link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.2.3/css/fixedHeader.dataTables.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed"  >
      
    
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-light" style="background-color:<?=esc(cfg('brand.header_color'))?>; color:#FFFFFF;">
    
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link sidebar-toggle" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars" style="color:#FFFFFF;"></i></a>
      </li>
      
    </ul>
     <strong><?=esc(mb_strtoupper(cfg('brand.app_name')))?></strong>
    <ul class="navbar-nav ml-auto">
<?php 
$session = session();
$sess = $session->get();
?>
<li class="nav-item">
 <a class="nav-link"  href="javascript:;" style="cursor:pointer;" aria-expanded="false">
<span class="text-white">Hi, <?=ucfirst($sess['name'] ?? '');?></span>
 </a>
</li> 
<li class="nav-item dropdown">
<a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
<i class="fa fa-user-cog text-white"></i>
 
</a>
<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style="left: inherit; right: 0px;">
 <div class="dropdown-divider"></div>
<a href="<?php echo base_url('/ChangePassword');?>" class="dropdown-item"><i class="fa fa-cog"></i> Change Password
 </a>
<div class="dropdown-divider"></div>
<a onclick="return confirm('Are you sure to logout?');" href="<?php echo base_url('/logout');?>" class="dropdown-item">
<i class="fa fa-sign-out-alt"></i> Logout
 
</a>
 
 
</div>
</li>
 

 
 
 
</ul>
 <!--img src="/images/tngovlogo.png" width="100"-->
    <!-- Right navbar links -->
    
  </nav>
  <!-- /.navbar -->
