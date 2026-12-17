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
            <h1 class="m-0">Tenders Eligible to Apply</h1>
          </div><!-- /.col -->
                    <div class="col-sm-4">
             <?php //pr($contractor); ?>
          </div><!-- /.col -->
           
         
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
   
  </div>
  <script src="<?php echo site_url(); ?>theme/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript">

  $(document).ready(function(){
       var url = window.location.pathname;
    var segments = url.split('/');
    var tenderId = segments.pop(); // last value (1689)

        if(tenderId != '')
        {
          var postForm = { //Fetch form data
            'tenderSessionID'     : tenderId
          };
            $.ajax({
                url:"<?php echo base_url('/setTendersessionUR') ?>",
                method:"post",
                data : postForm,
                success:function(data)
                {
               //   console.log(data);
               window.location.href = '<?php echo base_url('/viewAndapplyTenderUR') ?>';
                 }
            });
          }
       
  });
  </script>






 

 

    