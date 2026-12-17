 <!--sidebar-->
 
 <?php
 
 echo view('common/sidebar'); 
 $db = db_connect();
 ?>
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-5">
          <h1 class="m-0">Published Tenders</h1>
          </div><!-- /.col -->
                <?php
                //   pr($tenderData);
                // pr($tenderData);
                //  pr($tender_initiation);
              
                ?>
            
           
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

  
    <!-- Main content -->
    <section class="content">
        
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



 


     
            <div class="card">
<div class="card-header">
<h3 class="card-title">Published Tenders List</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
 
</div>
</div>
 
 <div class="row">
    
      <?php
    
      if($tender_initiation){ ?>
      <div class="card-body dataTables_wrapper dt-bootstrap4" id="example6_wrapper">
 
        <table class="table table-head-fixed text-nowrap text-xs hover" id="publishedTenders">
                  <thead>
                    <tr>
                     <th>Tender Reference #</th>
                      
                      
                       <th>Work Value</th>
                         <th>Published on</th>
                       
                      <th>Contractor Reg. No</th>
                      <!--th>Community / Caste</th-->
                      <th>Contractor Name</th>
                      <th>Company Name</th>
                      <th>Division</th>
                      <th>District</th>
                      <th>Category / Class</th>
                      <th>Mobile</th>
                     
                      
                    </tr>
                  </thead>
                  <tbody>
    
     <?php 
    //  pr($tender_initiation);die();
     foreach($tender_initiation as $ti){ 
        //  pr($ti->tender_division);die;
         
         
      $isPublished = $db->query("select * from contractors_tenders ct left join tender_initiation ti  on ct.tender_id=ti.tender_initiation_id  where ti.tender_division IN('$ti->tender_division') and ct.tender_id=".$ti->tender_initiation_id  )->getNumRows();
    //   left join tender_initiation ti on ct.tender_id=ti.tender_initiation_id  where ti.tender_division IN('$divisionAccess') and
     if($ti->assignedContractors){  
        //   pr($ti->assignedContractors);die;           
 $con = array();
                      foreach($ti->assignedContractors as $contractor){
        
        $con = getContractorDetailsArray($contractor->contractor_id);
                        // pr($con);die();
                      ?>
                    <tr>
                      
                                                                    
                        <td><?=$ti->tender_ref_number?></td>
                        
                        <td><?=formatBOQ($ti->tender_boq_amount);?> </td>
                        <td data-sort="<?=strtotime($ti->created_at);?>"><?=date('d F Y',strtotime($ti->created_at));?> </td>
                        
                      <td><?=$con['contractor_number'];?></td>
                      
                       <!--td><?php //if(!empty($con['contractor_community']) && is_numeric($con['contractor_community'])){
                     // echo $db->query('select * from community where community_id='.$con['contractor_community'])->getRow()->community_name; } ?> / <?php //if(!empty($con['contractor_caste']) && is_numeric($con['contractor_caste'])){
                    //  echo $db->query('select * from caste where caste_id='.$con['contractor_caste'])->getRow()->caste_name; } ?></td-->
                      
                      
                       <td><?=$con['contractor_name'];?></td>
                      <td><?=$con['contractor_companyname'];?></td>
                      <td><?php if(!empty($con['contractor_division']) && is_numeric($con['contractor_division'])){
                      echo $db->query('select * from divisions where division_id='.$con['contractor_division'])->getRow()->division_name; } ?></td>
                      
                       <td><?php if(!empty($con['contractor_district']) && is_numeric($con['contractor_district'])){
                      echo $db->query('select * from districts where district_id='.$con['contractor_district'])->getRow()->district_name; } ?></td>
                      
                       <td><?php if(!empty($con['contractor_category']) && is_numeric($con['contractor_category'])){
                      echo $db->query('select * from contractor_category where category_id='.$con['contractor_category'])->getRow()->category_name; } ?> / <?php if(!empty($con['contractor_class']) && is_numeric($con['contractor_class'])){
                      echo $db->query('select * from contractor_class where class_id='.$con['contractor_class'])->getRow()->class_name; } ?>  </td>
                      
                   
                       
                       
                      <td><?=$con['contractor_mobile'];?></td>
                      
                      
                       
                    </tr>
                   <?php } ?>
                 
        
        <?php
    } ?>
    
    <?php
} ?>
 
  </tbody>
                </table>
                </div>
    </div>
 
 
  <?php } ?>
 
 
 
 

 
 

</div> <!--card ends-->
<br>  
                     
 </div>        
          
    </section>
    <!-- /.content -->

</div>
<!-- ./wrapper -->