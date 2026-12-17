 <!--sidebar-->
 <?php echo view('common/sidebar'); ?>
 
<?php 
$db = db_connect();

?>
 
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h1 class="m-0"><?php echo $title ?></h1>
          </div><!-- /.col -->
                    <div class="col-sm-4">
             <?php //pr($contractor); ?>
          </div><!-- /.col -->
           
         
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
    <div class="card">
    <div class="card-body">
    <div class="col-6">
     
      <?php  if(isset($validation)):      ?>
      <div class="alert alert-danger"><?=$validation->listErrors();?></div>
      <?php endif ?>
      <div class="callout callout-success">
<p>Session will logout after successful password change</p>
 
</div>
      
        <?php echo form_open('ChangePassword', array('id' => 'passwordForm'))?>
            <!--div class="form-group">
                <input type="password" name="oldpass" id="oldpass" class="form-control" placeholder="Old Password"  />
                
            </div-->
            <div class="form-group">
                <input type="password" name="newpass" id="newpass" class="form-control" placeholder="New Password"  />
                
            </div>
            <div class="form-group">
                <input type="password" name="passconf" id="passconf" class="form-control" placeholder="Confirm Password"  />
                
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-success">Change Password</button>
            </div>
        <?php echo form_close(); ?>
    </div>
      </section>
      </div>
      </div>
      </div>
    