 <!--sidebar-->
 <?php echo view('common/sidebar');$db = db_connect(); ?>
 <style>
     
   input[type=datetime-local]:disabled, input[type=text]:disabled , input[type=number]:disabled,input[type=date]:disabled, select.form-control{
  background-color: #ffffff !important;
  font-weight : bold;
  border : 0px solid #ffffff;
}

 </style>
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-10">
            <h1 class="m-0">View Tender Details</h1>
          </div><!-- /.col -->
                <?php
                 // pr($tenderData);
               // pr($tenderData);
              //  pr($tender_initiation);
              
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
            <?php 
// Display Response
if(session()->has('message')){
?>
   <div class="alert <?= session()->getFlashdata('alert-class') ?>">
      <?= pr(session()->getFlashdata('message')); ?>
   </div>
<?php
}
?>    
  <?php $validation = \Config\Services::validation(); 

 
    if($validation->getErrors()){
        $v_errors = $validation->getErrors();
       foreach($v_errors as $v){ ?>
            <div class='alert alert-danger mt-2'>
              <?=$v;?> 
           </div>
           
      <?php }   }
    ?>
   

                    <div class="col-lg-12 col-xs-12 mt-3">
                         <div class="row">
                           
                          <div id="pageloader">
   <img src="http://cdnjs.cloudflare.com/ajax/libs/semantic-ui/0.16.1/images/loader-large.gif" alt="processing..." />
</div>
                                
                             
                                                <div class="row">
                                      <input disabled="disabled" type="hidden" value="<?=$tender_initiation['tender_bid_type']?>">    
                                      
                                      <?php
                                      if($tender_initiation['tender_bid_type']==1){
                                          $twDate = "d-none";
                                          $scDate = "";
                                      }else{
                                          $twDate = "";
                                          $scDate = "d-none";  
                                      }
                                      ?>
                                                     <div class="col-lg-12 col-xs-12">
                                                    <h4 style="background:#050354;color:#FFFFFF; padding:10px 15px; font-size:16px; margin:10px 0; font-weight:bold;">
                                                        <div class="row">
                                                     <div class="col-lg-2 col-xs-12 align-middle">
                                                        Department :  </div><div class="col-lg-10 col-xs-12 text-start">
                                                            
                                                            
                                                            <select name="department_id" id="department_id" class="form-control" disabled>
                                                            <option value="">Select Department</option>
                                                            <?php foreach($departments as $dp){ ?>
                                                             <option value="<?=$dp->department_id?>" <?php if($dp->department_id==$tender_initiation['department_id']){?>Selected<?php } ?>><?=$dp->department_name;?></option>
                                                            <?php } ?>
                                                            </select> 
                                                            
                                                            </div></div>
                                                    </h4>
                                                </div>
                                                
                                                     <div class="col-lg-12 col-xs-12">
                                                    <h4 style="background:#050354;color:#FFFFFF; padding:10px 15px; font-size:16px; margin:10px 0; font-weight:bold;">
                                                        <div class="row">
                                                     <div class="col-lg-2 col-xs-12 align-middle"> GO : </div><div class="col-lg-10 col-xs-12 text-start">
                                                          
                                                         <select name="tender_govt_id" id="tender_govt_id" class="form-control" disabled>
                                                            <option value="">GO</option>
                                                           
                                                            <?php foreach($golist as $go){ ?>
                                                             <option value="<?=$go->govt_order_id?>" <?php if($go->govt_order_id==$tender_initiation['tender_govt_id']){?>Selected<?php } ?>><?=$go->go_number ?></option>
                                                             
                                                            <?php }  ?>
                                                           
                                                             
                                                             
                                                             
                                                               </select>
                                                   </div></div> </h4>
                                                   <div class="col-lg-12 col-xs-12" id="goDetails"></div>
                                                </div>
                                                <div class="col-lg-12 col-xs-12 mt-3">
                                                <div class="card">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                       DEMOGRAPHIC AND WORK TYPE
                                                    </h3>
    <div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
    </div>
    <!-- /.card-tools -->
  </div>
  <!-- /.card-header -->
  <div class="card-body">
      <div class="row">
   <div class="col-lg-6 col-xs-12 form-group">
                                                        <label>Division</label>
                                                        <select class="form-control" name="tender_division" id="tender_division" disabled>
                                                            
                                                            <option value="">Select Division</option>
                               <?php  foreach($divisions as $d1) { ?>
                                     
                                     <option value="<?=$d1->division_id?>" <?php if($d1->division_id==$tender_initiation['tender_division']){?>Selected<?php } ?>><?=$d1->division_name ?></option>
                               <?php } ?>
                                                        </select>
                                                    </div>

                                                    <div class="col-lg-6 col-xs-12 form-group">
                                                        <label>District</label>
                                                        <select class="form-control" name="tender_district" id="tender_district" disabled>
                                                            <option value="">Select District</option>
                                                          <?php  foreach($districts as $dt) { ?>
                             
                                  
                                     <option value="<?=$dt->district_id?>" <?php if($dt->district_id==$tender_initiation['tender_district']){?>Selected<?php } ?>><?=$dt->district_name ?></option>
                               <?php  }  ?>  

                                                        </select>
                                                    </div>
                                                      <div class="col-lg-6 col-xs-12 form-group">
                                                        <label>Main Category</label>
 <select class="form-control" name="work_type_main_cat_id" id="work_type_main_cat_id" disabled>
                                                            
                                                            <option value="">Select Main Category</option>
                               <?php  foreach($categories as $cat) { ?>
                             
                                  
                                     <option value="<?=$cat->work_type_main_id?>" <?php if($cat->work_type_main_id==$tender_initiation['work_type_main_cat_id']){?>Selected<?php } ?>><?=$cat->work_type_main ?></option>
                               <?php  }  ?>
                                                        </select>
                                                        </div>
                                                       <div class="col-lg-6 col-xs-12 form-group">
                                    <label>Sub Category</label>
                                    <select class="form-control" name="work_type_sub_cat_id" id="work_type_sub_cat_id" disabled>
                                        <option value="">Select Sub Category</option>
                                         <?php  foreach($subcategories as $cat) { ?>
                             
                                  
                                     <option value="<?=$cat->work_type_id?>" <?php if($cat->work_type_id==$tender_initiation['work_type_sub_cat_id']){?>Selected<?php } ?>><?=$cat->work_type_sub ?></option>
                               <?php  }  ?>
                                       
                           
                                    </select>
                                </div>
                                  
                                   
                                   
                                    
                                <div id="existingBOQ" class="row">
                               <?php //pr($tender_initiation['boqDetails']);
                               
                              if($tender_initiation['boqDetails']) { ?>
                              <div class="row"><div class="col-sm">Req.qty</div><div class="col-sm">Measurement</div><div class="col-sm">Item</div><div class="col-sm">Desc</div><div class="col-sm">TNBP</div><div class="col-sm">NBC</div><div class="col-sm">Unit price(Rs)</div><div class="col-sm">Units</div><div class="col-sm">Sub Total</div></div>
                              <?php
                                  $i=0;
                                  $cnt = 0;
                                  $total = 0;
                              foreach($tender_initiation['boqDetails'] as $row){
                               $cnt++;
                               ?>
                               
                               <div class="row"><div class="col-sm"><input disabled="disabled" type="hidden" readonly name="boq_id[]" value="<?=$row["boq_id"]?>"><input disabled="disabled" type="number" name="boq_qty[]" value="<?=$row["quantity"]?>" class="form-control form-control-sm boq_qty_class" onchange="updateqty(<?=$i?>)" data-id="<?=$i?>" id="boq_qty_<?=$i?>"></div><div class="col-sm"><input disabled="disabled" type=text readonly value="<?=$row["measurement"]?>" name=boq_measurement[] class="form-control form-control-sm"></div><div class="col-sm"><input disabled="disabled" type=text readonly value="<?=$row["item"]?>" name=boq_item_name[] class="form-control form-control-sm"></div><div class="col-sm"><input disabled="disabled" type=text readonly value="<?=$row["description"]?>" name=boq_item_description[] class="form-control form-control-sm"></div><div class="col-sm"><input disabled="disabled" type=text readonly value="<?=$row["tnbp"]?>" name=boq_tnbp[] class="form-control form-control-sm"></div><div class="col-sm"><input disabled="disabled" type=text readonly value="<?=$row["nbc"]?>" name=boq_nbc[] class="form-control form-control-sm"></div><div class="col-sm"><input disabled="disabled" type=number value="<?=$row["unit_price"]?>" id="boq_unit_price_<?=$i?>" name=boq_unit_price[] onchange=updateunitprice(<?=$i?>) class="form-control form-control-sm boq_unit_price_class" data-id='+i+'></div><div class="col-sm"><input disabled="disabled" type=text readonly value="<?=$row["units"]?>" name=boq_units[] class="form-control form-control-sm"></div><div class="col-sm"><input disabled="disabled" type=text readonly value="<?=$row["sub_total"]?>" name=boq_sub_total[] id='boq_sub_total_<?=$i?>' onchange=updatesubtotal(<?=$i?>) class="form-control form-control-sm boq_sub_total_class" data-id='+i+'></div></div>
                               
              
              <?php 
              $total += $row["unit_price"]*$row["quantity"];
              
              $i++;} ?>
              <div class="row">
                  <div class="col-sm"></div>
                  <div class="col-sm"></div>
                  <div class="col-sm"></div>
                  <div class="col-sm"></div>
                  <div class="col-sm"></div>
                  <div class="col-sm"></div>
                  <div class="col-sm"></div>
              <div class="col-sm">Total</div>
              <div class="col-sm"><input disabled="disabled" type=text class="form-control form-control-sm boq_total" id="boq_total" readonly value="<?=number_format($total,2,".","");?>"></div>
              </div>
          <input disabled="disabled" type="hidden" readonly name="totalitems" 
          value="<?=$cnt;?>">
              <?php   } ?>
              </div>
                                                        
         </div>                                              
  </div>
  <!-- /.card-body -->
</div>
<!-- /.card -->          


        <div class="card">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                     TENDER INFORMATION
                                                    </h3>
    <div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
    </div>
    <!-- /.card-tools -->
  </div>
  <!-- /.card-header -->
  <div class="card-body">
      <div class="row">
                                                        
                                                    
                                                 
                                                        
                                                         <div class="col-lg-6 mt-2">
                                                        <label>Tender ID</label>
                                                            <input disabled="disabled" type="text" class="form-control" id="tender_id" name="tender_id"  value="<?php echo $tender_initiation['tender_id']; ?>" required>
                                                        </div>
                                                        
                                                         <div class="col-lg-6 mt-2">
                                                        <label>Tender Reference</label>
                                                            <input disabled="disabled" type="text" class="form-control" id="tender_title" name="tender_title"  value="<?php echo $tender_initiation['tender_ref_number']; ?>"  required>
                                                        </div>
                                                        
                                                         <div class="col-lg-6 mt-2">
                                                        <label>Document Cost</label>
                                                            <input disabled="disabled" type="number" class="form-control" id="tender_document_cost" name="tender_document_cost"  value="<?php echo $tender_initiation['tender_document_cost']; ?>" >(<?php echo getIndianCurrency($tender_initiation['tender_document_cost']); ?>)
                                                        </div>
                                                        
                                                        
                                                        <div class="col-lg-6 mt-2">
                                                        <label>Work value</label>
                                                            <input disabled="disabled" type="number" class="form-control" id="tender_boq_amount" name="tender_boq_amount"  value="<?php echo $tender_initiation['tender_boq_amount']; ?>" required>(<?php echo getIndianCurrency($tender_initiation['tender_boq_amount']); ?>)
                                                        </div>
                                                        
                                                         <div class="col-lg-6 mt-2">
                                                        <label>Earnest Money Deposit (EMD)</label>
                                                            <input disabled="disabled" type="number" class="form-control" id="tender_emd" name="tender_emd"  value="<?php echo $tender_initiation['tender_emd']; ?>" readonly >(<?php echo getIndianCurrency($tender_initiation['tender_emd']); ?>)
                                                        </div>
                                                        
                                                    <div class="col-lg-6 mt-2">
                                                        <label>Bid Type</label>
                                                        <select class="form-control" name="tender_bid_type" id="tender_bid_type" disabled>
                                                            <option value="">Select Bid Type</option>
                                                            <?php foreach($bidType as $bt) { ?>
      <option value="<?=$bt->bid_type_id?>" <?php if($bt->bid_type_id==$tender_initiation['tender_bid_type']){ ?>Selected<?php } ?> ><?=$bt->bid_type ?></option>                                                      
                                   
                               <?php  }
                                ?>
                                                           </select>
                                                    </div>
                                                      
       </div>                                              
  </div>
  <!-- /.card-body -->
</div>
<!-- /.card -->  


   <div class="card">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                     TENDER DATES
                                                    </h3>
    <div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
    </div>
    <!-- /.card-tools -->
  </div>
  <!-- /.card-header -->
  <div class="card-body">
      <div class="row">                                                     
                                                
                                                    <div class="col-lg-6 mt-2">
                                                        <label>Tender Announcement Date</label>
             <input disabled="disabled" type="date" class="form-control" name="tender_announcement_date" id="tender_announcement_date" value="<?php echo date('Y-m-d',strtotime($tender_initiation['tender_announcement_date'])); ?>" required>
                                                    </div>
                                                    
                                                     <div class="col-lg-6 mt-2">
                                                        <label>Tender Available From date</label>
                                                        <input disabled="disabled" type="date" class="form-control" name="tender_publication_date_on_portal" id="tender_publication_date_on_portal" value="<?php echo date('Y-m-d',strtotime($tender_initiation['tender_available_from_date'])); ?>" required>
                                                    </div>
                                                    
                                                        <div class="col-lg-6 mt-2">
                                                        <label>Tender Available To date</label>
                                                            <input disabled="disabled" type="date" class="form-control" name="tender_available_to_date" id="tender_available_to_date" value="<?php echo date('Y-m-d',strtotime($tender_initiation['tender_available_to_date'])); ?>" required>
                                                        </div>
                                                         <div class="col-lg-6 mt-2">
                                                        <label>Pre Bid meeting date </label>
                                                            <input disabled="disabled" type="datetime-local" class="form-control" name="tender_pre_bid_meeting_date" id="tender_pre_bid_meeting_date" value="<?php echo date('Y-m-d H:i',strtotime($tender_initiation['tender_pre_bid_meeting_date'])); ?>" required>
                                                        </div>
                                                        <div class="col-lg-6 mt-2">
                                                        <label>Pre Bid meeting invite link  </label>
                                                            <input disabled="disabled" type="text" class="form-control" name="tender_pre_bid_meeting_invite_link" id="tender_pre_bid_meeting_invite_link" value="<?php echo $tender_initiation['tender_pre_bid_meeting_invite_link']; ?>">
                                                        </div>
                                                        
                                                        <div class="col-lg-6 mt-2">
                                                        <label>Tender last date for Submission </label>
                                                            <input disabled="disabled" type="datetime-local" class="form-control" name="tender_last_date_submission" id="tender_last_date_submission" value="<?php echo date('Y-m-d H:i',strtotime($tender_initiation['tender_last_date_submission'])); ?>" required>
                                                        </div>
                                                       
                                                    <div class="col-lg-6 mt-2 <?=$scDate;?>" id="tender_opening_date_div">
                                                        <label>Tender Opening date</label>
                                                        <input disabled="disabled" type="datetime-local" class="form-control" name="tender_opening_date" id="tender_opening_date" value="<?php echo date('Y-m-d H:i',strtotime($tender_initiation['tender_opening_date'])); ?>" required>
                                                    </div>
                                                    
                                                      <div class="col-lg-6 mt-2 <?=$twDate;?>" id="tender_financial_bid_opening_date_div" >
                                                        <label>Tender Technical & Financial Bid Opening date</label>
                                                        <input disabled="disabled" type="datetime-local" class="form-control" name="tender_financial_bid_opening_date" id="tender_financial_bid_opening_date" value="<?php echo date('Y-m-d H:i',strtotime($tender_initiation['tender_financial_bid_opening_date'])); ?>" required>
                                                    </div>
                                                     
                                                     
                                                       <div class="col-lg-6 mt-2 <?=$twDate;?>" id="tender_technical_bid_opening_date_div" >
                                                        <label>Tender Technical & Financial Bid End date</label>
                                                        <input disabled="disabled" type="datetime-local" class="form-control"  name="tender_financial_bid_end_date" id="tender_financial_bid_end_date" value="<?php echo date('Y-m-d H:i',strtotime($tender_initiation['tender_financial_bid_end_date'])); ?>" required>
                                                    </div>
                                                     
  </div>                                              
  </div>
  <!-- /.card-body -->
</div>
<!-- /.card -->                                                      
    
                                                   
                                                    
<div class="card">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                       TENDER DOCUMENTS
                                                    </h3>
    <div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
    </div>
    <!-- /.card-tools -->
  </div>
  <!-- /.card-header -->
  <div class="card-body">
     
     
 
<div class="info-box-content">

    <?php
$attachments = $db->query("select * from tender_documents where reference_type = 'tender_initiation' and tender_id = ".$tender_initiation['tender_initiation_id'])->getResult();
//pr($attachments);
foreach($attachments as $docs){ ?>
<?=getTadhoDocument($docs->document_name,$docs->path); ?>
 <?php } ?>
 

 <?php 
      $tender_govt_id = $tender_initiation['tender_govt_id']; 
      $department_id = $tender_initiation['department_id'];
      if(!empty($tender_govt_id) && !empty($department_id)){
      ?>
 <br><br>
<span class="info-box-text text-left text-blue"><h4>GO Documents</h4></span>
      <?php echo getGOAttachment($tender_govt_id,$department_id,1) ?>BOQ   
         <?php echo getGOAttachment($tender_govt_id,$department_id,2) ?> Tender  Document
          <?php echo getGOAttachment($tender_govt_id,$department_id,3) ?> Tender Drawings
          <?php echo getGOAttachment($tender_govt_id,$department_id,4) ?>Tender Conditions
        <?php echo getGOAttachment($tender_govt_id,$department_id,5) ?>Paper Advertisement
 
 
<?php } ?>
 

</div>
                                    
  </div>
  <!-- /.card-body -->
</div>
<!-- /.card -->                                                      
    
  
  
  <div class="card d-none">
 <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">  
                                                      CONTACT DETAILS
                                                    </h3>
    <div class="card-tools">
      <!-- Collapse Button -->
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
    </div>
    <!-- /.card-tools -->
  </div>
  <!-- /.card-header -->
  <div class="card-body">
      <div class="row">                                          
                                           
                                             
                                            
                                            
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Name</label>
                                                <input disabled="disabled" type="text" class="form-control" id="tender_contact_name" name="tender_contact_name" value="<?php echo $tender_initiation['tender_contact_name']; ?>">
                                            </div>

                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Designation</label>
                                                <input disabled="disabled" type="text" class="form-control" id="tender_contact_designation" name="tender_contact_designation" value="<?php echo $tender_initiation['tender_contact_designation']; ?>">
                                            </div>

                                             <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Mobile</label>
                                                <input disabled="disabled" type="text" class="form-control" id="tender_contact_mobile" name="tender_contact_mobile" value="<?php echo $tender_initiation['tender_contact_mobile']; ?>">
                                            </div>
                                             <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Address</label>
                                                <input disabled="disabled" type="text" class="form-control" id="tender_contact_address" name="tender_contact_address" value="<?php echo $tender_initiation['tender_contact_address']; ?>">
                                            </div>
                                              <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Email</label>
                                                <input disabled="disabled" type="text" class="form-control" id="tender_contact_email" name="tender_contact_email" value="<?php echo $tender_initiation['tender_contact_email']; ?>">
                                            </div>
                                            
  </div>                                              
  </div>
  <!-- /.card-body -->
</div>
<!-- /.card -->                                           
                                             <div class="row">
                                                <div class="col-lg-12 col-xs-12 form-group">
                                                        <div class="col-lg-12 col-xs-12 form-group"><div class="row">
                                                        
                                                    <!--input type="submit" class="btn btn-success" value="Add to Cart"><i class="bi bi-cart"></i-->
                                                   

                                                    </div>  </div>
                                                     <!--div class="col-lg-6 col-xs-12 form-group">
                                                     <input disabled="disabled" type="button" class="btn btn-secondary" value="Clear">
                                                     </div-->
                                                </div>
                                               </div>      
                                                </div>
                                     <br>  <br>  <br>  <br>
                                 
                    </div>
                             
                           
                        
                        <!--div class="form-group">
                            <div align="left">
                                <a href="revenue_form.php?rID=&amp;mode=Approve" class="btn btn-success">Submit (Publish)</a>
                            </div>
                        </div-->
                    
                </div>
                
            </div>
    </section>
    <!-- /.content -->
 </div>
  <!-- /.content-wrapper -->
   </div>
 </div>
</div>
<!-- ./wrapper -->