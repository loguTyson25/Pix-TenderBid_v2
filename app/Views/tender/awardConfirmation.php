 <!--sidebar-->
 <?php echo view('common/sidebar'); 
 $db = db_connect();
 ?>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css"  />
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-5">
          <h1 class="m-0">Award confirmation</h1>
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
        
     



 

       
            <div class="card">
<div class="card-header">
<h3 class="card-title">Tenders List</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
 
</div>
</div>
<div class="card-body dataTables_wrapper dt-bootstrap4" id="example2_wrapper">
<table class="table table-striped projects text-sm datatables" id="awardConfirmation">
<thead>
<tr>
 

<th >
Tender Details
</th>
<th>Awarded to</th>
<th>
Zone
</th>
<th >
Dates
</th>
 <th >
Action
</th>
</tr>
</thead>
<tbody>
    
      <?php if($tender_initiation){ ?>
    
     <?php foreach($tender_initiation as $ti){ 
         
         
         $session_info_award = $db->query("select * from tender_session_info where session_step_name = 'tender_award' AND session_step_details != '' AND tender_id=".$ti->tender_initiation_id)->getResult();
          $session_info_financial_bid = $db->query("select * from tender_session_info where session_step_name = 'financial_bid' AND session_step_details != '' AND tender_id=".$ti->tender_initiation_id)->getResult();
         
          
          $session_info_award = $session_info_award[0];
           $session_info_financial_bid = $session_info_financial_bid[0];
         $contractorDetails = getContractorDetails($session_info_award->contractor_id);
       //  pr(json_decode($session_info_financial_bid->session_step_details));
        // pr($contractorDetails);
         //str_replace("11223344", "","REGISTER 11223344 here");
       //  $finalQuotedAmount = contractor_final_amount_12
         /*$contractorDetails->contractor_companyname
         contractor_name
         [category_name] => B
    [class_name] => III
    [division_name] => Chennai
    [district_name] => Chengalpattu*/
    
         
      $isPublished = $db->query("select * from contractors_tenders where tender_id=".$ti->tender_initiation_id)->getNumRows();
     ?>
                                                           
                                                           
                                                               
    
<tr>
 

<td class="pixouschanges">                                                                  <?=$ti->tender_ref_number?><br>
                                                                    
                                                                     Scheme Name: <?=$ti->SchemeName?> <br> Work Value :<span class="badge badge-warning btn-md"> <?=formatBOQ($ti->tender_boq_amount);?></span> <br><?=getIndianCurrency($ti->tender_boq_amount);?>
 <br>
<small>
<?php if(!empty($ti->tender_bid_type) && is_numeric($ti->tender_bid_type)){ 
                      echo'<span style="font-size:13px" class="badge badge-info btn-md">'. $db->query('select * from bid_type where bid_type_id='.$ti->tender_bid_type)->getRow()->bid_type; } ?></span><br>
                    <h6>    <span class="badge badge-success btn-md">    <?php if(!empty($ti->work_type_main_cat_id) && is_numeric($ti->work_type_main_cat_id)){
                      echo $db->query('select * from work_type where work_type_main_id='.$ti->work_type_main_cat_id)->getRow()->work_type_sub; } ?></span></h6>
</small>


</td>
<td style="font-size:12px"><?php /*
$contractorDetails->contractor_companyname
         contractor_name
         [category_name] => B
    [class_name] => III
    [division_name] => Chennai
    [district_name] => Chengalpattu
*/ 
echo $contractorDetails->contractor_companyname;
echo '<br>';
echo $contractorDetails->contractor_name;
echo '<br>';
echo 'Category :'.$contractorDetails->category_name;
echo ' / ';
echo 'Class :'.$contractorDetails->class_name;
echo '<br>';
echo $contractorDetails->division_name;
echo ' / ';
echo $contractorDetails->district_name;


   $financialBid = json_decode($session_info_financial_bid->session_step_details);
   // 3 5 7 8 pixous changes start
    if($financialBid != ""){ 
           $financialBid = array_values(json_decode($session_info_financial_bid->session_step_details, true));
         // pr($financialBid);
         // 3 5 7 8 pixous changes start
           //contractor_quoted_amount_122
           //contractor_negotiated_amount_122
           //contractor_final_amount_122
           $coid = $session_info_award->contractor_id;
           
               echo '<br>';
               //echo $financialBid[3];
              // echo '<br>';
                 echo 'Quoted Amount : '.abs($financialBid[5]);
                 echo '<br>';
                   echo 'Negotiated Amount :'.abs($financialBid[7]);
                    echo '<br>';
                   echo '<span style="font-size:13px" class="badge badge-success btn-lg">Final Amount :'.abs($financialBid[8]).'</span>';
                    echo '<br>';
                   echo getIndianCurrency($financialBid[8]);
                   
              // $session_info_award->contractor_id
       }
       // 3 5 7 8 pixous changes end 
?></td>
<td  >
  <?php if(!empty($ti->tender_division) && is_numeric($ti->tender_division)){
                      echo 'Division : ' .$db->query('select * from divisions where division_id='.$ti->tender_division)->getRow()->division_name; } ?><br>
                                                                        <?php if(!empty($ti->tender_district) && is_numeric($ti->tender_district)){
                      echo 'District : ' . $db->query('select * from districts where district_id='.$ti->tender_district)->getRow()->district_name; } ?><br>
</td>
<td class="project-state text-left">
      Last Date :<?=date('d F Y',strtotime($ti->tender_last_date_submission));?><br>
      
      <?php if($ti->tender_bid_type==1){
      $dt = $ti->tender_opening_date;
          
      }else{
       $dt = $ti->tender_financial_bid_opening_date;    
      }
      ?>
      Opening Date: <?=date('d F Y',strtotime($dt));?> 
 
</td>
<td>
    
<!-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">-->
<!--   <i class="fa fa-fw fa-upload"></i>-->
<!--</button>-->
<a href="<?php echo base_url('/Doc-upload/'.$ti->tender_initiation_id)?>"  class="btn btn-success  p-1"><i class="fa fa-fw fa-upload"></i></a>
<a href="<?php echo base_url('/viewAwardDetails/'.$ti->tender_initiation_id)?>"  class="btn btn-success  p-1"><i class="fa fa-fw fa-eye"></i></a>

</td>
</tr>
 
 
  <?php }} ?>
 
 
 
 

</tbody>
</table>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">WorkOrder Doc</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
        <div class="modal-body">
            <div class="row">
				<div class="col-sm-12">
					<div class="card">
						<div class="card-body">
						    <div class="row d-flex justify-content-center">
                                        <div class="col-sm-4 text-center">
                                            <label for="txtFirstName">WorkOrder Doc</label>
                                            <input type="file" id="imgProfileImage" class="dropify" data-allowed-file-extensions="jpeg jpg png gif" data-original-title="" title=""><span class="errors" id="imgProfileImage-err"></span>
                                        </div>
                                    </div>
						</div>
					</div>
				</div>
			</div>
        </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>
</div>

</div> <!--card ends-->
<br> 
   
                     
 </div>  
 
          
    </section>
    <!-- /.content -->

</div>
<!-- ./wrapper -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js" ></script>
<script>

$(document).ready(function(){
    $('#viewtenderdetails').click(function(event){
       
    });
});




</script>
