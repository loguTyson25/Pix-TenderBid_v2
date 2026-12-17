 <!--sidebar-->
 <?php echo view('common/sidebar'); 
  
  $db = db_connect();
  
 
 ?>
 


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h1 class="m-0">OTP Check</h1>
          </div><!-- /.col -->
            <div class="col-sm-4">
            <h1 class="m-0"></h1>
          </div>
          <div class="col-sm-2">
            <h1 class="m-0"></h1>
          </div>
          <div class="col-sm-2">
           
          </div>
          <?php //pr($users);?>
         
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
 



<!--div class="col-lg-3 col-6">

<div class="small-box bg-danger">
<div class="inner">
<h3>65</h3>
<p>Unique Visitors</p>
</div>
<div class="icon">
<i class="ion ion-pie-graph"></i>
</div>
<a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
</div>
</div-->

</div>
        <div class="row">
             <?php 
 $session = session();
// Display Response
if($session->has('message')){
?>
   <div class="alert <?= $session->getFlashdata('alert-class') ?>">
     <?= $session->getFlashdata('message') ?>
   </div>
<?php
}
?>
<?php if (session()->has('errors')) : ?>
    <div class="alert alert-warning mt-3 alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>

        <h6 class="alert-heading">Validation Errors</h6>
        <?php foreach(session('errors') as $se): ?>
        <p><?=$se?></p>
        <?php endforeach; ?>
    </div>
<?php endif ?>
          <div class="col-12">
         <div class="card card-primary">
<div class="card-header">
<h3 class="card-title">OTP check</h3>
</div>
<?php
 $sessData = $session->get($ses_data);
 
?>
<input type="text" name="otpType" id="otpType" value="contractor_submit_tender">
<input type="text" name="tenderID" id="tenderID" value="56">
<input type="text" name="userID" id="userID" value="<?=$sessData['id'];?>">
<input type="text" name="userEmail" id="userEmail" value="<?=$sessData['email'];?>">
<br>
<button class="btn btn-success" type="button" onclick="sendOTP()">Submit</button>


  <div class="modal fade" id="otpModalContractor" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="confirmModalLabel1">Tender Verification</h5>
            
          </div>
          <div class="modal-body">
		  
            It is important to ensure that all necessary documents are available before submitting the tender application, as once it has been submitted, it cannot be reversed<br><br>
            Enter OTP to proceed <input minlength="4" maxlength="4" type="text" name="otpValue" id="otpValue" value="">
            <div id="ajaxResponse"></div>
          </div>
          <div class="modal-footer">
               <button type="button" class="btn btn-primary" onclick="ValidateOTP()">Validate</button>
            <button type="button" class="btn btn-primary" onclick="closeModal()">Cancel</button>
          </div>
        </div>
      </div>
    </div>
    
</div>
            <!-- /.card -->
          </div>
        </div> 
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy; <?=esc(cfg('footer.copyright_year'))?> <a href="#"><?=esc(cfg('brand.org_short'))?></a>.</strong>
    All rights reserved.
     
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->



 

 

 

    