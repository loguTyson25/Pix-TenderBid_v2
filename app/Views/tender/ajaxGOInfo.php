<?php
$goInfo = $goInfo[0];
$db=db_connect();
?>


<div class="card text-sm">
<div class="card-header">
<h3 class="card-title">Government Order details &nbsp;&nbsp;<a class="btn btn-info btn-xs" href="<?=base_url();?>/tender/editGO/<?=$goInfo['govt_order_id'];?>"><i class="fas fa-edit" aria-hidden="true"></i>Edit GO</a></h3>
</div>
<div class="card-body p-0" style="display: block;">
<table class="table table-striped projects">
<thead>
<tr>
<th>
GO Details
</th>
 
<th>
GO Amount
</th>
 <th>Revised Amount</th>
                        <th>Final Amount</th>
                         <th>Amount Spent</th>
                         <th>Amount Pending</th>
<th>
View Order Copy
</th>
 
</tr>
</thead>
<tbody>

<tr>
<td>
<?=$goInfo['govt_order_name'];?><br>
<?=$goInfo['go_number'];?><br>
 <?=date('d M Y',strtotime($goInfo['go_date']));?>
</td>
 
<td class="project_progress">
  <?php   $totalSpent = 0;
  $pending = 0;
  
  $totalGOamt = 0;
                          $tenders = $db->query("Select * from  tender_initiation where tender_govt_id = ".$goInfo['govt_order_id'])->getResult(); 
                           if($tenders)
                          {
                              
                              foreach($tenders as $gotenders){
                                 $totalSpent +=  $gotenders->tender_boq_amount;
                                  
                              }
                          }
                          $totalGOamt = $goInfo['go_amount']+$goInfo['go_revised_amount'];
                          $pending = $totalGOamt-$totalSpent;
                          ?>
    <?=formatBOQ($goInfo['go_amount']);?><br><?=getIndianCurrency($goInfo['go_amount']);?>

</td>
 <td class="text-right"><?php if($goInfo['go_revised_amount']!=""){echo formatBOQ($goInfo['go_revised_amount']);}else{ echo '0.00';}?><br><?php if($goInfo['go_revised_amount']>0){ echo getIndianCurrency($goInfo['go_revised_amount']); } ?></td>
   <td class="text-right"><?=formatBOQ($totalGOamt);?><br><?=getIndianCurrency($totalGOamt);?></td>
                       <td class="text-right"><?=formatBOQ($totalSpent);?><br><?=getIndianCurrency($totalSpent);?></td><!--Amount Spent-->
                       <td class="text-right"><?=formatBOQ($totalGOamt-$totalSpent);?><?php if($totalSpent>$totalGOamt){ ?> <span class="badge badge-danger btn-sm" style="font-size:9px;"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
Exceeded</span><?php } ?><br><?=getIndianCurrency(abs($pending));?></td></td>
<td class="project_progress">
    <a target="_blank" href="<?=base_url()."/uploads/godocument/".$goInfo['go_attachment'];?>"><i class="fa fa-file" style="font-size:20px;color:#050354"></i></a>

</td>
 
</tr>
 
</tbody>
</table>
</div>
</div>
<div class="card">
 <div class="card-header" style="font-size:12px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                       GO DOCUMENTS
                                                    </h3>
                                                    <div class="card-tools">
      <!-- Collapse Button -->
      
    </div>
    <!-- /.card-tools -->
  </div>
<div class="card-body">
      <div class="row">                                                     
                                                
                                         <div class="col-lg-6 col-xs-12 form-group d-none">
                                                <label>BOQ Document</label>  <?php //echo getGOAttachment($goInfo['govt_order_id'],$goInfo['department_id'],1) ?>
                                               
                                            </div>

                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender  Document</label>  <?php echo getGOAttachment($goInfo['govt_order_id'],$goInfo['department_id'],2) ?>
                                               
                                            </div>

                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Drawings</label>  <?php echo getGOAttachment($goInfo['govt_order_id'],$goInfo['department_id'],3) ?>
                                             
                                            </div>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Conditions </label>  <?php echo getGOAttachment($goInfo['govt_order_id'],$goInfo['department_id'],4) ?>
                                              
                                            </div>
                                            
                                             <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Paper Advertisement </label>  <?php echo getGOAttachment($goInfo['govt_order_id'],$goInfo['department_id'],5) ?>
                                              
                                            </div>
                                           
                                         
   </div>                                              
  </div>
 </div>


