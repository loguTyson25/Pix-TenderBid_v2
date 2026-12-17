 <!--sidebar-->
 <?php echo view('common/sidebar'); ?>
 <style>
    table {
      width: 100%;
      border-collapse: collapse;
      font-family: Arial, sans-serif;
    }

    th, td {
      padding: 12px;
      text-align: center;
      border: 1px solid #ddd;
    }

    th {
      background-color: purple;
      color: white;
    }

    .badge {
      padding: 5px 10px;
      border-radius: 5px;
      color: white;
      font-weight: bold;
    }

    .green {
      background-color: green;
    }

    .red {
      background-color: red;
    }

    .yellow {
      background-color: orange;
    }

    .performance-container {
      border: 2px solid #1e90ff;
      border-radius: 8px;
      padding: 15px;
    }

    .title {
      background: purple;
      color: white;
      padding: 10px;
      border-radius: 6px 6px 0 0;
      font-size: 20px;
    }
  </style>
<?php //pr($contractor); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h1 class="m-0">Welcome, <?=ucfirst($contractor['contractor_name']);?></h1>
          </div><!-- /.col -->
                    <div class="col-sm-4">
             
          </div><!-- /.col -->
           
         
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
          <div class="row">
              
              
              <div class="col-sm-12">
<div class="card collapsed-card card-warning">
<div class="card-header">
<h3 class="card-title">Contractor Details</h3>
<div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
    </div>
</div>
<div class="card-body" style="display:none;">
      <div class="row">
  <div class="col-md-12 col-xs-12 form-group"  >
                                                    <label>Contractor Name </label>
                                                <?=$contractor['contractor_name']?>
                                                </div> 
                                                 <div class="col-md-12 col-xs-12 form-group"  >
                                                    <label>Contractor Gender </label>
                                               
                                                  <?=$contractor['gender'];?>
                                            
                                                </div> 
                                                <div class="col-md-12 col-xs-12 form-group">
                                                <label>Contractor Address </label>
                                                 <?=$contractor['contractor_address']?> 
                                                </div>  
                                                   <div class="col-md-12 col-xs-12 form-group">
                                                <label>Contractor Mobile </label>
                                                 <?=$contractor['contractor_mobile']?> 
                                                </div>                                                
                                             <div class="col-md-12 col-xs-12 form-group">
                                                    <label>Contractor Alternative Mobile </label>
                                                     <?=$contractor['contractor_alt_mobile']?> 
                                                </div>  
                                               <div class="col-md-12 col-xs-12 form-group">
                                               <label>Contractor Email </label>
                                                 <?=$contractor['contractor_email']?>
                                            </div>
                                            <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Home District </label>
                                                        <?php //pr($contractor);?>
                                                          <?=$contractor['contractor_company_district'];?>
                                                         </div>
                                            
                                              
                                              
                                              <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Contractor Community Cert No </label>
                                                        <?=$contractor['contractor_community_ctf_number']?> 
                                                    </div>
</div>
</div>
<div class="card-footer"> 
</div>
</div>
</div>
<div class="col-sm-12">
<div class="card collapsed-card card-info">
<div class="card-header">
<h3 class="card-title">General Details</h3>
<div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
    </div>
</div>
<div class="card-body" style="display:none;">
                                              <div class="row">
                                                        
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Community</label>
                                                        <?=$contractor['community_name'];?>
                                                    </div>
                                                    
                                                     <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Caste</label>
                                                       <?=$contractor['caste_name'];?>
                                                    </div>
                                                    
                                                    <div class="col-md-12 col-xs-12 form-group" >
                                                        <label>Division </label>
                                                        
                                                        
                                                        <?=$contractor['division_name'];?>
                                                    
                                                    </div>
                                                    <div class="col-md-12 col-xs-12 form-group" >
                                                        <label>Contractor District </label>
                                                      
                                                     <?=$contractor['district_name'];?>
                                                      
                                                    </div>  
                                                    <div class="col-md-12 col-xs-12 form-group" >
                                                        <label>Category</label>
                                                          <?=$contractor['category_name'];?>
                                                    </div> 
                                                    <div class="col-md-12 col-xs-12 form-group" >
                                                        <label>Class </label>
                                                      <?=$contractor['class_name'];?>
                                                    </div> 
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Status</label>
                                                        
                                                         
                                                        
                                                          <?php if($contractor['contractor_status']==1){  echo 'Active'; } else {echo 'Inactive';} ?> 
                                                         
                                                    </div>
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Mode of Registration </label>
                                                        
                                                    <?=$contractor['contractor_registration_source']; ?>
                                                    </div>
                                                   
                                                     
                                                    
                                                
                                            
                                                                               
                                      
                                </div>
</div>
<div class="card-footer">
 </div>
</div>
</div>

<div class="col-sm-12">
<div class="card collapsed-card card-danger">
<div class="card-header">
<h3 class="card-title">Contractor Company Details</h3>
<div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
    </div>
</div>
<div class="card-body" style="display:none;">
<div class="row">
                                                    
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Company Name</label>
                                                        <?=$contractor['contractor_companyname']?> 
                                                    </div>
                                                     <div class="col-md-12 col-xs-12 form-group">
                                                        <label>
                                                            Partner's name 1
                                                        </label>
                                                         <?=$contractor['contractor_partnersname1']?>
                                                    </div>
                                                     <div class="col-md-12 col-xs-12 form-group">
                                                        <label>
                                                            Partner's name 2
                                                        </label>
                                                         <?=$contractor['contractor_partnersname2']?>
                                                    </div>
                                                    
                                                       <div class="col-md-12 col-xs-12 form-group">
                                                        <label>
                                                            Partner's name 3
                                                        </label>
                                                        <?=$contractor['contractor_partnersname3']?>
                                                    </div>
                                                    
                                                      <div class="col-md-12 col-xs-12 form-group">
                                                        <label>
                                                            Company Street name 1 
                                                        </label>
                                                         <?=$contractor['contractor_companystreet1']?>
                                                    </div>
                                                      <div class="col-md-12 col-xs-12 form-group">
                                                        <label>
                                                             Company Street name 2 
                                                        </label>
                                                        <?=$contractor['contractor_companystreet2']?>
                                                    </div>
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Contractor Company City </label>
                                                         <?=$contractor['contractor_company_city']?>
                                                    </div>
                                                     <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Contractor Company Division  </label>
                                                         <?=$contractor['contractor_company_division'];?>
                           
                                                    </div>
                                                    
                            
                             <div class="col-md-12 col-xs-12 form-group">
                                                        <label>State </label>
                                                         <?=$contractor['contractor_company_state']?>
                                                    </div>
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Pincode </label>
                                                        <?=$contractor['contractor_company_pincode']?>
                                                    </div>
                                                      <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Company Mobile 1 </label>
                                                         <?=$contractor['contractor_company_mobile1']?>
                                                    </div>
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Company Mobile 2 </label>
                                                         <?=$contractor['contractor_company_mobile2']?>
                                                    </div>
                                                    
                                                      <div class="col-md-12 col-xs-12 form-group">
                                               <label>Contractor Solvency </label>
                                                <?=$contractor['contractor_solvency']?>
                                            </div>
                                             <div class="col-md-12 col-xs-12 form-group" >
                                                        <label>Contractor company Reg No </label>
                                                        <?=$contractor['contractor_company_reg_no']?>
                                                    </div>
                                                    
                                                     
                                                    <div class="col-md-12 col-xs-12 form-group">
                                                        <label>Company Date of Registration</label>
                                                        <?=$contractor['contractor_company_reg_date']?>
                                                        
                                                  </div>
                                             
                                            <div class="col-md-12 col-xs-12 form-group">
                                                 <label>Reg Number/Corporate Identification Number (CIN) </label>
                                                <?=$contractor['contractor_cin']?> 
                                            </div>
                                             <div class="col-md-12 col-xs-12 form-group">
                                                 <label>Tax Identification Number (TIN) </label>
                                                 <?=$contractor['contractor_tin']?> 
                                            </div>
                                            <div class="col-md-12 col-xs-12 form-group">
                                                <label>Permanent Account Number (PAN) </label>
                                                <?=$contractor['contractor_pan']?> 
                                            </div>
                                            <div class="col-md-12 col-xs-12 form-group">
                                              <label>Goods and Services Tax Identification Number (GSTIN) </label>
                                                 <?=$contractor['contractor_gstin']?> 
                                            </div>
                                                    
                                                 
                                                   
                            
                         
                    </div>
</div>
<div class="card-footer">
 
</div>
</div>
</div>
<div class="performance-container">
  <div class="title">Performance</div>
  <table class="table table-bordered table-striped" id="tenderTable">
    <thead>
      <tr>
        <th>Tender ID</th>
        <th>Planned Completion Date</th>
        <th>Actual Completion Date</th>
        <th>Delay in Days</th>
        <th>Remarks</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      
    </tbody>
  </table>
</div>

</div>
        <!-- Small boxes (Stat box) -->
   <!--prebid-->
     <div class="row d-none">
<div class="col-md-12">

<div class="card collapsed-card card-primary">
    <div class="card-header" style="background-color:#050354;">
<h3 class="card-title">Pre-bid Meeting</h3>
<div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
    </div>
</div>
<div class="card-body box-profile" style="display:none;">
 
<h3 class="profile-username text-center"><?=$contractor['contractor_companyname']?></h3>
<p class="text-muted text-center"><?=$contractor['contractor_company_city']?></p>
<ul class="list-group list-group-unbordered mb-3">
<li class="list-group-item">
<b>Total Tenders Assigned</b> <a class="float-right">25</a>
</li>
<li class="list-group-item">
<b>Total Tenders Applied</b> <a class="float-right">7</a>
</li>
<li class="list-group-item">
<b>Total Tenders awarded</b> <a class="float-right">5</a>
</li>
</ul>

</div>

</div>




</div>



</div>
      <div class="row d-none">
<div class="col-md-12">

<div class="card collapsed-card card-primary">
    <div class="card-header" style="background-color:#050354;">
<h3 class="card-title">Tenders Eligible to Apply</h3>
<div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
    </div>
</div>
<div class="card-body box-profile" style="display:none;">
 
<h3 class="profile-username text-center"><?=$contractor['contractor_companyname']?></h3>
<p class="text-muted text-center"><?=$contractor['contractor_company_city']?></p>
<ul class="list-group list-group-unbordered mb-3">
<li class="list-group-item">
<b>Total Tenders Assigned</b> <a class="float-right">25</a>
</li>
<li class="list-group-item">
<b>Total Tenders Applied</b> <a class="float-right">7</a>
</li>
<li class="list-group-item">
<b>Total Tenders awarded</b> <a class="float-right">5</a>
</li>
</ul>

</div>

</div>




</div>



</div>



<div class="row d-none">


<div class="col-md-12">
<div class="card collapsed-card card-primary">
<div class="card-header"  style="background-color:#050354;">
<h3 class="card-title">Tenders Submitted</h3>
<div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
    </div>
</div>

<div class="card-body" style="display:none;">
<strong>Applied Tender 1</strong>
<p class="text-muted">
Lorem Ipsum is simply dummy text of the printing and typesetting industry.
</p>
<hr>
<strong>Applied Tender 2</strong>
<p class="text-muted">
Lorem Ipsum is simply dummy text of the printing and typesetting industry.
</p><hr>
<strong>Applied Tender 3</strong>
<p class="text-muted">
Lorem Ipsum is simply dummy text of the printing and typesetting industry.
</p><hr>
  
 
 
</div>

</div>

</div>
</div>



<div class="row d-none">


<div class="col-md-12">
<div class="card collapsed-card card-primary">
<div class="card-header" style="background-color:#050354;">
<h3 class="card-title">Tenders Awarded</h3>
<div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
    </div>
</div>

<div class="card-body" style="display:none;">
<strong>Applied Tender 1</strong>
<p class="text-muted">
Lorem Ipsum is simply dummy text of the printing and typesetting industry.
</p>
<hr>
<strong>Applied Tender 2</strong>
<p class="text-muted">
Lorem Ipsum is simply dummy text of the printing and typesetting industry.
</p><hr>
<strong>Applied Tender 3</strong>
<p class="text-muted">
Lorem Ipsum is simply dummy text of the printing and typesetting industry.
</p><hr>
  
 
 
</div>

</div>

</div>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  // Call API on page load
  $(document).ready(function () {
    $.ajax({
      url: "<?= base_url('contractor/PerfomanceContractor') ?>",
      type: "POST",
      dataType: "json",
      contentType: "application/json",
      data: JSON.stringify({ Contractor: <?= json_encode($contractor['contractor_email'] ?? '') ?> }),
      success: function (response) {
        if (response.status === "SUCCESS" && Array.isArray(response.data)) {
          let tableBody = "";
          response.data.forEach((item, index) => {
            tableBody += `
              <tr>
                <td>${index + 1}</td>
                <td>${item.tenderId}</td>
                <td>${item.tenderStatus}</td>
                <td>${item.workStatus}</td>
                <td>${formatDate(item.awardedDate)}</td>
                <td>${formatDate(item.workCommencementDate)}</td>
                <td>${formatDate(item.workCompletionDate)}</td>
                <td>${item.workDurationInDays}</td>
                <td>${item.dateDifference}</td>
              </tr>
            `;
          });
          $("#tenderTable tbody").html(tableBody);
        } else {
          $("#tenderTable tbody").html("<tr><td colspan='9' class='text-center'>No data found</td></tr>");
        }
      },
      error: function () {
        $("#tenderTable tbody").html("<tr><td colspan='9' class='text-center'>Performance data is not available right now</td></tr>");
      }
    });

    function formatDate(dateStr) {
      const date = new Date(dateStr);
      return date.getFullYear() > 1900 ? date.toLocaleDateString() : "-";
    }
  });
</script>




 

 

    