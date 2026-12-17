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
          <h1 class="m-0">Open and Award Tenders</h1>
          </div><!-- /.col -->
                
            
           
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

  
    <!-- Main content -->
    <section class="content">
        
     


 


       <form  action="<?php echo site_url('assignTenderstoContractors'); ?>" method="post">
            <div class="card">
<div class="card-header">
<h3 class="card-title">Open and Award Tenders List</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
<button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
<i class="fas fa-times"></i>
</button>
</div>
</div>
<div class="card-body dataTables_wrapper dt-bootstrap4">
<div class="table-responsive">
<table class="table table-striped projects text-sm" id="openTendersList" style="width: 100%;">
<thead>
<tr>
<th style="text-align: center;">Tender Details</th>
<th>Division/District</th>
<th style="text-align: center;">Dates</th>
<th style="text-align: center;">Actions</th>
</tr>
</thead>
<tbody>
    
      <?php if($tender_initiation){ ?>
    
     <?php foreach($tender_initiation as $ti){ 
       
     ?>
                                                           
                                                           
                                                               
    
<tr>
 

<td>
     <?= esc($ti->tender_ref_number) ?><br>
     <?= esc($ti->tender_id) ?><br>
     <h6>     
         <?php if(!empty($ti->tender_bid_type) && is_numeric($ti->tender_bid_type)){ 
             $bt = $db->query('select * from bid_type where bid_type_id='.$ti->tender_bid_type)->getRow();
             if ($bt) { echo '<span class="badge badge-info btn-md">'.esc($bt->bid_type).'</span><br>'; }
         } ?>
         <?php if(!empty($ti->work_type_sub_cat_id) && is_numeric($ti->work_type_sub_cat_id)){
             $wt = $db->query('select * from work_type where work_type_id='.$ti->work_type_sub_cat_id)->getRow();
             if ($wt) { echo '<span class="badge badge-success btn-md">'.esc($wt->work_type_sub).'</span>'; }
         } ?>
     </h6>
     <?= esc($ti->tender_title) ?><br>
     Work value : <?=formatBOQ($ti->tender_boq_amount);?> <br>(<?php echo getIndianCurrency($ti->tender_boq_amount); ?>)
</td>
 <td>
     <?php if(!empty($ti->tender_division) && is_numeric($ti->tender_division)){
         $dv = $db->query('select * from divisions where division_id='.$ti->tender_division)->getRow();
         if ($dv) { echo 'Division : ' . esc($dv->division_name) . '<br>'; }
     } ?>
     <?php if(!empty($ti->tender_district) && is_numeric($ti->tender_district)){
         $dis = $db->query('select * from districts where district_id='.$ti->tender_district)->getRow();
         if ($dis) { echo 'District : ' . esc($dis->district_name); }
     } ?>
 </td>
<td class="project-state text-left" data-sort="<?=strtotime($ti->tender_opening_date);?>">
      Opening Date: <?=showOpeningDate($ti->tender_initiation_id);?><br>
       Last Date :<?=date('d F Y',strtotime($ti->tender_last_date_submission));?>
</td>
<td class="project-state text-center" valign="middle">
    <?php 
     $currentSession = $db->query("select * from tender_opened WHERE tender_opened_status=1 AND (tender_id=".$ti->tender_initiation_id." or tender_division=".$ti->tender_division.")")->getRow();
     if(function_exists('date_default_timezone_set')) {
            date_default_timezone_set("Asia/Kolkata");
            $today1 = strtotime("now");
     } else {
            date_default_timezone_set("Asia/Kolkata");
            $today1 = strtotime("now");
     }
     
//$openingdate = date("Y-d-m",strtotime($ti->tender_opening_date));
if($ti->tender_bid_type == 2 ){

$openingdate = strtotime($ti->tender_financial_bid_opening_date);
}else{
    $openingdate = strtotime($ti->tender_opening_date);
}
/*echo $today1;
echo '<br>';
echo $openingdate;
echo '<br>';*/

if ($openingdate <= $today1 && !isTenderAwarded($ti->tender_initiation_id)){
        if($currentSession){
            if($ti->tender_initiation_id==$currentSession->tender_id && $currentSession->tender_opened_status==1){ ?>
     <a href="<?php echo base_url('/viewAndopenSession/'.$ti->tender_initiation_id)?>"  class="btn btn-block btn-success btn-flat">Current Session</a>
     <?php }elseif ($ti->tender_division==$currentSession->tender_division){ ?>
      <button diabled type="button"  class="btn btn-block btn-warning btn-disabled btn-flat">Another tender session Already Opened in Same division</button>
  <?php }else{ ?>
     <a href="<?php echo base_url('/viewAndopenSession/'.$ti->tender_initiation_id)?>"  class="btn btn-block btn-info btn-flat">View and Open Tender</a>
   <?php } ?>
     <?php   } else{ ?>
       <a href="<?php echo base_url('/viewAndopenSession/'.$ti->tender_initiation_id)?>"  class="btn btn-block btn-info btn-flat">View and Open Tender</a>
     <?php }
}else{ // if opening date is not today
if(isTenderAwarded($ti->tender_initiation_id)){ ?>
   <a href="<?php echo base_url('/viewAndopenSession/'.$ti->tender_initiation_id)?>"  class="btn btn-block btn-success btn-flat">Tender Awarded</a>
<?php }else if($openingdate > $today1){
     ?>
      <button disabled type="button"><i class="fa fa-clock" style="font-size:12px" aria-hidden="true"></i> &nbsp;Scheduled</button>
     <?php }
     
     } ?>
    
    
     
</td>

</tr>
 
 
  <?php }} ?>
 
 
 
 

</tbody>
</table>
</div>
</div>

</div> <!--card ends-->
</form>
         
 </div>        
          
    </section>
    <!-- /.content -->

</div>
<!-- ./wrapper -->

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    if ($.fn.DataTable.isDataTable('#openTendersList')) {
        $('#openTendersList').DataTable().destroy();
    }
    $('#openTendersList').DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 25,
        lengthMenu: [
            [25, 50, 100, -1],
            [25, 50, 100, "All"]
        ],
        order: [[2, 'desc']]
    });
});
</script>