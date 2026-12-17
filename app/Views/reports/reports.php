 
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
          <div class="col-sm-5">
            <h1 class="m-0">Analytics Dashboard</h1>
          </div><!-- /.col -->
                <?php
                 // pr($tenderData);
               // pr($tenderData);
              //   pr($tender_initiation);
              
                ?>
            
           
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

  
    <!-- Main content -->
    <section class="content">
      <div class="row">
        
                       <div class="container-fluid">
                            <div class="col-lg-12 col-xs-12">
                           <div class="row">
                
  <?php $validation = \Config\Services::validation(); 

 
    if($validation->getErrors()){
        $v_errors = $validation->getErrors();
       foreach($v_errors as $v){ ?>
            <div class='alert alert-danger mt-2'>
              <?=$v;?> 
           </div>
           
      <?php }   }
    ?>
              
 
 


 
<div class="row">
     
    <div class="col-md-6">
        <select name="reportName" id="reportName" class="form-control">
            <option value="">Select Report</option>
             <option value="golist">List of Contractors</option>

 <option value="golist">List of Gos</option>
 <option value="tenderlist">List of Tenders</option>
 <option value="golist">List of Contractors by Tender</option>

 <option value="golist">List of Tenders applied</option>
 <option value="golist">List of Contractors applied by Tender</option>

 <option value="golist">List of Tenders Awarded</option>
 <option value="golist">List of Tenders with contractor evaluation</option>

        </select>
        </div>
        
         <div class="col-md-6">
        <select name="reportType" id="reportType" class="form-control">
            <option value="">Select Report Type</option>
            <option value="table">Table</option>
            <option value="chart">Chart</option>
        </select>
        </div>
        </div>
     <form action="" method="get" id="contractorsFilter">
           <div class="row">    <div class="col-md-12" id="contractors">
                    <div class="row">
            <div class="col-md-3" >
             
                    <label>By Status</label>
          <?=populateDropdown('status','statusid','status_text');?>
        </div>
    <div class="col-md-3" >
          <label>By Community</label>
         
             <?=populateDropdown('community','community_id','community_name');?>
        </div> 
        <div class="col-md-3" >
              <label>By Caste</label>
         <?=populateDropdown('caste','caste_id','caste_name');?>
        </div> 
        <div class="col-md-3" >
              <label>By Division</label>
         <?=populateDropdown('divisions','division_id','division_name');?>
        </div> 
        <div class="col-md-3" >
             <label>By District</label>
          <?=populateDropdown('districts','district_id','district_name');?>
        </div> 
          <div class="col-md-3" >
             <label>By Category</label>
         <?=populateDropdown('contractor_category','category_id','category_name');?>
        </div> 
        <div class="col-md-3" >
             <label>By Class</label>
       <?=populateDropdown('contractor_class','class_id','class_name');?>
        </div> 
          
        <div class="col-md-3" >
             <label>By Gender</label>
         <?=populateDropdown('gender','gender_id','gender');?>
        </div> 
         <div class="col-md-12" ><br>
        <button type="submit" class="btn btn-info btn-block" name="filterContractors">Filter</button><br>
        </div>
        </div>
        
 </div>
  
 </div>

 </form>
 


<div class="row">
    <?php  //pr($districts); ?>
    
    
      <div class="col-md-12"><br>
<div class="card card-success">
<div class="card-header">
<h3 class="card-title">Contractors By district</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse">
<i class="fas fa-minus"></i>
</button>
 
</div>
</div>
<div class="card-body">
    <div id="chart"></div>
</div>

</div></div>
    <div class="col-md-6 d-none">
<div class="card card-success">
<div class="card-header">
<h3 class="card-title">GO Details</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse">
<i class="fas fa-minus"></i>
</button>
 
</div>
</div>
<div class="card-body">
    <div><canvas id="donutChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas></div>
</div>

</div></div>

 <div class="col-md-6 d-none">
<div class="card card-success">
<div class="card-header">
<h3 class="card-title">Contractors</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse">
<i class="fas fa-minus"></i>
</button>
 
</div>
</div>
<div class="card-body">
    <canvas id="areaChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
</div>

</div>

</div>


<div class="col-md-6 d-none">
<div class="card card-success">
<div class="card-header">
<h3 class="card-title">Tenders</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse">
<i class="fas fa-minus"></i>
</button>
 
</div>
</div>
<div class="card-body"> 
<canvas id="pieChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
</div>

</div></div>




<div class="col-md-6 d-none">
<div class="card card-success">
<div class="card-header">
<h3 class="card-title">Contractors Tenders</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse">
<i class="fas fa-minus"></i>
</button>
 
</div>
</div>
<div class="card-body">
    <canvas id="barChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
</div>

</div></div>



</div></div>
 