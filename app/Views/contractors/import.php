 <!--sidebar-->
 <?php echo view('common/sidebar'); ?>
 


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Load Contractors</h1>
          </div><!-- /.col -->
          
          <div class="col-sm-6">
            <!--ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol-->
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

   
 
  <!-- /.content-wrapper -->
  
  
  <div class="container-fluid">
<div class="row">
     <div class="col-md-9"></div>
 <div class="col-md-3">
<a href="/contractor_template.xlsx" class="btn btn-primary btn-block btn-sm"><i class="fa fa-download" aria-hidden="true"></i> Download template</a>
</div></div><br class="clearfix">

<div class="row">
<div class="col-md-12">

<div class="card card-primary">
 <div class="card-header">
<h3 class="card-title">Upload Contractors</h3> 
</div>


<form action="<?php echo base_url('uploadContractorsFile');?>" method="post" enctype="multipart/form-data">
<div class="card-body">
	<?php if (session()->has('message')){ ?>
				<div class="alert <?=session()->getFlashdata('alert-class') ?>">
					<?=session()->getFlashdata('message') ?>
				</div>
			<?php } ?>
			<?php $validation = \Config\Services::validation(); ?>
<div class="form-group">
<label for="exampleInputFile">File input</label>

<div class="input-group">
<div class="custom-file">
<!--input type="file" class="custom-file-input" id="exampleInputFile"-->
	<input type="file" name="file" class="form-control" id="file" required>
<!--label class="custom-file-label" for="exampleInputFile">Choose file</label-->
</div>
<!--div class="input-group-append">
<span class="input-group-text">Upload</span>
</div-->
</div>
</div>
 
</div>

<div class="card-footer">
<input type="submit" name = "submit" value="Upload" class="btn btn-primary">
</div>
</form>
</div>

 

 

</div>




</div>
 </div>
</div>
  

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->



