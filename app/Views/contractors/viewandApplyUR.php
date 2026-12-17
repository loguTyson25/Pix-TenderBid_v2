 <!--sidebar-->
 <?php //echo view('common/sidebar'); 
 $db = db_connect();

 ?>
 


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4">
            <h1 class="m-0">Welcome , </h1>
              
          </div><!-- /.col -->
                    <div class="col-sm-2">
                  <?php      
            
             //pr($tender);
//pr($contractorDetail);
//$tender = $tender[0];

?><span class="badge badge-success btn-lg text-lg"> <?=$tender->bid_type;?></span> 
 
          </div><!-- /.col1 -->
           
         
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
<section class="content">
<div class="container-fluid">

<div id="otpmessage" class="text-green" style="font-size:25px;"></div>

    <!-- SmartWizard html -->
    <div id="smartwizard" dir="rtl-">
          
          <ul class="nav nav-progress">
            <li class="nav-item">
              <a class="nav-link" href="#step-1">
                <div class="num">1</div>
                Tender Details
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#step-2">
                <span class="num">2</span>
                Technical Bid
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#step-3">
                <span class="num">3</span>
                Financial Bid
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link " href="#step-4">
                <span class="num">4</span>
                EMD & ASD
              </a>
            </li>
             <li class="nav-item">
              <a class="nav-link " href="#step-5">
                <span class="num">5</span>
                Declaration
              </a>
            </li>
        </ul><br>
    <div class="progress active" style="height:20px;">
          <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="height:20px;width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
        </div><br>
        <div class="tab-content" height="300">
            <!--STEP 1-->
          <div id="step-1" class="tab-pane" role="tabpanel" aria-labelledby="step-1">
              
              
              <section class="content">

<div class="card">
<div class="card-header">
<h3 class="card-title">Tender Details</h3>
<div class="card-tools">
<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
<i class="fas fa-minus"></i>
</button>
 
</div>
</div>
<div class="card-body">
<div class="row">
    <div class="col-12 col-md-12 col-lg-4 order-2 order-md-1">
<h3 class="text-primary"><?=$tender->tender_title;?></h3>
<p class="text-muted"><?=$tender->tender_id;?></p>
<h5 class="text-success"><?=$tender->tender_ref_number;?></h5>

 
<div class="text-muted">
<p class="text-sm">GO Number
<b class="d-block"><?=$tender->go_number;?></b>
 </p>
<p class="text-sm">GO Name
<b class="d-block"><?=$tender->govt_order_name;?></b>
</p>

<p class="text-sm">Division
<b class="d-block"><?=$tender->division_name;?></b>
</p>
 
<p class="text-sm">District
<b class="d-block"><?=$tender->district_name;?></b>
</p>

<span class="badge bg-teal btn-lg text-lg"> <?=$tender->bid_type;?></span> 
</div>

 
</div>
<div class="col-12 col-md-12 col-lg-8 order-1 order-md-2">
<div class="row">
      <div class="alert text-sm bg-teal ">
 <table class="table table-borderless table-sm">
 <tr><td>Tender Available From </td><td><i class="icon far fa-calendar-alt"></i> <?=date('d F Y h:i A',strtotime($tender->tender_available_from_date));?><br>
 
 <input type="hidden" name="sw-available-from-date" value="<?=strtotime($tender->tender_available_from_date);?>" id = "sw-available-from-date" >
 <input type="hidden" name="sw-current-date" value="<?=strtotime(date('d-m-Y'));?>" id = "sw-current-date" >
</td></tr>    
 <tr><td>Last date of submission </td><td><i class="icon far fa-calendar-alt"></i> <?=date('d F Y h:i A',strtotime($tender->tender_last_date_submission));?></td></tr>
    
 <?php if($tender->tender_bid_type==1){ ?>
 
 <tr><td>Tender Opening Date </td><td><i class="icon far fa-calendar-alt"></i> <?=date('d F Y h:i A',strtotime($tender->tender_opening_date));?></td></tr>
<?php }else{ 
if($tender->tender_financial_bid_opening_date != "" && $tender->tender_financial_bid_end_date != ""){
?>
 <tr><td> Financial Bid Opening Date </td><td><i class="icon far fa-calendar-alt"></i> <?=date('d F Y h:i A',strtotime($tender->tender_financial_bid_opening_date));?></td></tr>
  <tr><td> Financial Bid End Date  </td><td><i class="icon far fa-calendar-alt"></i> <?=date('d F Y h:i A',strtotime($tender->tender_financial_bid_end_date));?></td></tr>
<?php } } ?>
 </table>
  
</div>




</div>

 
 <div class="row">
 
 

  

 
  <div class="col-sm-6 p-0">
<div class="info-box bg-teal">
<div class="info-box-content">
<span class="info-box-text text-center ">Work Type / Work Sub Type</span>
<span class="info-box-number text-center  mb-0"><?=$tender->work_type_main;?> / <?=$tender->work_type_sub;?></span>
<span class="info-box-text text-center ">Bid Type</span>
<span class="info-box-number text-center  mb-0"><?=$tender->bid_type;?></span>
</div>
</div>
</div>

  <div class="col-sm-6 px-1">
<div class="info-box bg-teal">
<div class="info-box-content">
<span class="info-box-text text-center ">Work Value</span>
<span class="info-box-number text-center  mb-0"><?=formatBOQ($tender->tender_boq_amount);?></span>
<span class="info-box-text text-center ">EMD Amount</span>
<span class="info-box-number text-center  mb-0"><?=formatBOQ($tender->tender_emd);?></span>
</div>
</div>
</div>
 
 
 
 

 
</div>
 
 
<div class="col-md-12 p-0">
<div class="info-box1 bg-light p-2">
<div class="info-box-content">
    <div class="col-sm-6 px-1">
        <span class="info-box-text text-left text-info"><h4>Tender Documents</h4></span>
            <?php
        $attachments = $db->query("select * from tender_documents where reference_type = 'tender_initiation' and tender_id = $tender->tender_initiation_id")->getResult();
        //pr($attachments);
        foreach($attachments as $docs){ ?>
        <?=getTadhoDocument($docs->document_name,$docs->path); ?>
         <?php } ?>
    </div>
</div>
 <?php 
      $tender_govt_id = $tender->tender_govt_id; 
      $department_id = $tender->department_id;
      if(!empty($tender_govt_id) && !empty($department_id)){
      ?>
        `   <div class="test">
                <span class="info-box-text text-left text-info"><h4>GO Documents</h4></span>
                   <?php //echo getGOAttachment($tender_govt_id,$department_id,1) ?>
                    <?php echo getGOAttachment($tender_govt_id,$department_id,2) ?> Tender  Document &nbsp;
                       <?php echo getGOAttachment($tender_govt_id,$department_id,3) ?> Tender Drawings &nbsp;
                      <?php echo getGOAttachment($tender_govt_id,$department_id,4) ?> Tender Conditions &nbsp;
                     <?php echo getGOAttachment($tender_govt_id,$department_id,5) ?> Paper Advertisement
         
            </div>
        <?php } ?>
</div>


</div>
 <?php 
      $tender_govt_id = $tender->tender_govt_id; 
      $department_id = $tender->department_id;
      if(!empty($tender_govt_id) && !empty($department_id)){
      ?>
<div class="card d-none">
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
     
                                                
                                         <div class="col-lg-6 col-xs-12 form-group">
                                                <label>BOQ Document</label>  <?php echo getGOAttachment($tender_govt_id,$department_id,1) ?>
                                               
                                            </div>

                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender  Document</label>  <?php echo getGOAttachment($tender_govt_id,$department_id,2) ?>
                                               
                                            </div>

                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Drawings</label>  <?php echo getGOAttachment($tender_govt_id,$department_id,3) ?>
                                             
                                            </div>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Tender Conditions </label>  <?php echo getGOAttachment($tender_govt_id,$department_id,4) ?>
                                              
                                            </div>
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Paper Advertisement </label>  <?php echo getGOAttachment($tender_govt_id,$department_id,5) ?>
                                              
                                            </div>
                                           
                                           
                                         
   </div>                                              
  </div>
 </div>

<?php } ?>
 
 
 

</div>
</div>

</div>

</section>
               
                             <div class="row">
                                
                  

 
 
                                
                           
                                <form id="form-1" class="row row-cols-1 ms-5 me-5" novalidate>
                                    </form>
                                
                        </div>    
                       
                        
          </div>
          <!--STEP 2-->
          <div id="step-2" class="tab-pane" role="tabpanel" aria-labelledby="step-2">
                <form id="form-2" class="row row-cols-1 ms-5 me-5 needs-validation" novalidate enctype="multipart/form-data">
                   <div class="row">
                     <input type="hidden" readonly value="<?=$tender->tender_bid_type;?>" name="bidTypeValue" id="bidTypeValue">
                      <blockquote class="quote-info">
<h5>Upload Technical documents</h5></blockquote>
                    <?php if($tender->tender_bid_type==1){ ?>
                    
                      <div class="row">
                              <div class="col-lg-6 col-xs-12 form-group">                             
                                       <label>Live Certificate<span class="text-red">*</span></label>
                                    <input type="file" class="form-control logu_single_live_certificate" placeholder="Live Certificate" name="single_live_certificate" required>
                                </div> </div>
                                <div class="row">
                                <div class="col-lg-6 col-xs-12 form-group">                             
                                       <label>Work Experience<span class="text-red">*</span></label>
                                    <input type="file" class="form-control" placeholder="Work Experience" name="single_work_experience" required>
                                </div></div>
                                <div class="row">
                                 <div class="col-lg-6 col-xs-12 form-group">
                                                                <label>Annual Turn over (Any single cover exp in past 5 years)<span class="text-red">*</span></label>
                                    <input type="file" class="form-control" placeholder="Annual Turn over" name="single_annual_turnover" required>
                                </div></div>
                                 <div class="row d-none">
                                 <div class="col-lg-6 col-xs-12 form-group">
                                                                <label>Earnest Money Deposit (EMD)<span class="text-red">*</span></label>
                                    <input type="file" class="form-control" placeholder="Earnest Money Deposit (EMD)" name="single_emd" >
                                </div></div>
                            
                    <?php } else{ ?>
                                                             <div class="row">

                                                               <div class="col-lg-6 col-xs-12 form-group">                             
                                       <label>Live Certificate<span class="text-red">*</span></label>
                                    <input type="file" class="form-control logu_two_live_certificate" placeholder="Live Certificate" name="twocover_live_certificate" required>
                                </div>  
                                                                 <div class="col-lg-6 col-xs-12 form-group">                             
                                       <label>Work Experience<span class="text-red">*</span></label>
                                    <input type="file" class="form-control" placeholder="Work Experience" name="twocover_work_experience" required>
                                </div>
                                                              
                                                                 </div><!--row end-->
                                                                
                                                        <div class="row">
                                                               <div class="col-lg-6 col-xs-12 form-group">
                                                                <label>Annual Turn over (Any single cover exp in past 5 years)<span class="text-red">*</span></label>
                                    <input type="file" class="form-control" placeholder="Annual Turn over" name="twocover_annual_turnover" required>
                                </div>
                                
                                
                                 <div class="col-lg-6 col-xs-12 form-group">
                                                                    <label>Share Capital<span class="text-red">*</span></label>
                                                                    <input type="file" class="form-control" placeholder="Share Capital" name="twocover_share_capital" required>
                                                                    </div>
                                                                    
                                                             <div class="col-lg-6 col-xs-12 form-group d-none">
                                                                <label>Earnest Money Deposit (EMD)<span class="text-red">*</span></label>
                                    <input type="file" class="form-control" placeholder="Earnest Money Deposit (EMD)" name="twocover_emd" >
                                </div>
                                                                       
                                                                </div>
                                                                
                                                                 <div class="row">
                                                               
                                                                 <div class="col-lg-6 col-xs-12 form-group">
                                                                    <label>Prior/Block listed contract history (Undertaking)<span class="text-red">*</span></label>
                                                                    <input type="file" class="form-control" placeholder="Prior/Block listed contract history (Undertaking)" name="twocover_contract_history" required>
                                                                </div>
                                                        <div class="col-lg-6 col-xs-12 form-group">
                                                                    <label>ManPower requirement at site (Undertaking)<span class="text-red">*</span></label>
                                                                    <input type="file" class="form-control" placeholder="ManPower requirement at site ( Undertaking)" name="twocover_manpower_requirement" required>
                                                                </div>           
                                                                
                                                                </div>
                                                                
                                                                <div class="row">
                                                              
                                                         
                                                              
                                                            </div>
                    <?php } ?>
                    <div class="row">
                    <div class="col-lg-6 col-xs-12 form-group">
                                                                    <label>Others</label>
                                                                    <input type="file" class="form-control" placeholder="Others" name="contractor_tender_apply_document_others">
                                                                </div>  
                    </div>
                    </div>
                     </form>
           
          </div>
           <!--STEP 3-->
            <div id="step-3" class="tab-pane" role="tabpanel" aria-labelledby="step-3">
                 <form id="form-3" class="row row-cols-1 ms-5 me-5 needs-validation" novalidate>
                     
                       <?php if($tender->tender_bid_type==1 || $tender->tender_bid_type==2){ ?>
                 <div class="row">
                                               <div class="col-lg-6 col-xs-12 form-group">
                                                    <label>Work value <span class="text-red">*</span><span class="text-green text-xs"><?=getIndianCurrency($tender->tender_boq_amount);?></span></label>
                                                    <input type="number" class="form-control" id="boq_amount" name="boq_amount" value="<?=round($tender->tender_boq_amount);?>" required readonly>
                                                </div>
                                                </div>
                                              <div class="row">    <div class="col-lg-2 col-xs-12 form-group">
                                                    <label>
                                                        Quote in % <span class="text-red">*</span>
                                                    </label>
                                                    
                                                    <!--<input type="number" step="0.01" class="form-control numberClassinput numbers" name="contractor_quote_percentage" min="-20" max="1" id="contractor_quote_percentage"  required>-->
                                                    <input  type="text" step=".01"  min="-4.00" max="2.50"  class="form-control numberClassinput numbers" oninput="validateAndSetDefaultValue()" placeholder="0.00" name="contractor_quote_percentage"  id="contractor_quote_percentage" required="" autocomplete="off">
                                                </div>  </div>
                                                <div class="row">  
                                                <div class="col-lg-6 col-xs-12 form-group">
                                                    <label>Final Bidding Amount <span class="text-red">*</span></label>
                                                    <input type="text" class="form-control" name="contractor_tender_quote_final_amount" id="contractor_tender_quote_final_amount" value="0" required readonly>
                                                <span class="text-green text-xs" id="finalamountinwords"></span>
                                                </div>
                                                
                                                <!--div class="col-lg-6 col-xs-12 form-group">
                                                 <input type="text" class="form-control" name="security_deposit_amount" id="security_deposit_amount"  value="5000"  required readonly>
                                                <span id="asd_inwords"></span>
                                                </div-->
                                                 <div class="clearfix"></div>
                                
                               
                                                
                           </div>  
                           <div class="row">    <div class="col-lg-6 col-xs-12 form-group">
                                                    <label>
                                                    Contractor BOQ Document <span class="text-red">*</span>
                                                    </label>
                                                    <input type="file" class="form-control" placeholder="Contractor BOQ Document" name="contractor_boq_document" required>
                                                </div>  </div>
                           <?php }else{ ?>
                           <?php if($tender->boqDetails):  
                               
                              // pr($tender->boqDetails);
                             $boq = $tender->boqDetails;
                           ?>
                           <div class="row"><div class="col-sm">Req.qty</div><div class="col-sm">Measurement</div><div class="col-sm">Item</div><div class="col-sm">Desc</div><div class="col-sm">TNBP</div><div class="col-sm">NBC</div><div class="col-sm">Unit price(Rs)</div><div class="col-sm">Units</div><div class="col-sm">Sub Total</div></div>
                           <?php 
                           $total = 0;
                           $cnt = 0;
                           for($b=0;$b<count($boq);$b++){ 
                           $cnt++;
                           ?>
                           <div class="row">
                          <div class="col-sm"><input type="number" name="boq_qty[]" value="<?=$boq[$b]->quantity;?>" class="form-control form-control-sm boq_qty_class" onchange="updateqty(<?=$b?>)" data-id="<?=$b?>" id="boq_qty_<?=$b?>"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->measurement;?>" name="boq_measurement[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->item;?>" work="" excavation="" name="boq_item_name[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->description;?>" work="" excavation="" name="boq_item_description[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->tnbp;?>" name="boq_tnbp[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->nbc;?>" name="boq_nbc[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="number" value="0"   name="boq_unit_price[]" onchange="updateunitprice(<?=$b?>)" class="form-control form-control-sm boq_unit_price_class" data-id="<?=$b?>" id="boq_unit_price_<?=$b?>"></div>
                           <div class="col-sm"><input type="text" readonly="" value="<?=$boq[$b]->units;?>" cum="" name="boq_units[]" class="form-control form-control-sm"></div>
                           <div class="col-sm"><input type="text" readonly="" value="0" name="boq_sub_total[]" id="boq_sub_total_<?=$b?>" onchange="updatesubtotal(<?=$b?>)" class="form-control form-control-sm boq_sub_total_class" data-id="<?=$b?>"></div>
                           </div>
                           <?php
                           $total += $boq[$b]->sub_total;
                               
                           } ?>
                          
                            <div class="row"><input type="hidden" readonly name="totalitems" value="<?=$cnt?>">
                            <input type="hidden" readonly name="contractorIDboq" value="<?=$contractorDetail->contractor_id;?>">
                            
                         <div class="col-sm d-none">Sub Total</div><br>
                         <div class="col-sm">
                             <input type="hidden" class="form-control form-control-sm boq_total" id="boq_total" readonly value="<?=$total;?>"></div>
                             </div>
                          <?php
                           
                           endif;
                           
                           $perc = (($total - $tender->tender_boq_amount)/$tender->tender_boq_amount)*100;
                           
                           $perc = number_format($perc,2);
                           ?>
                           
                           <div class="row">
                               <div class="col-lg-6 col-xs-12 form-group">
                                                    <label>Work value <span class="text-red">*</span><span class="text-green text-xs"><?=getIndianCurrency($tender->tender_boq_amount);?></span></label>
                                                    <input type="number" class="form-control" id="boq_amount" name="boq_amount" value="<?=$tender->tender_boq_amount?>" required readonly>
                                                </div>
                                                  <div class="col-lg-6 col-xs-12 form-group">
                                                    <label>Quote %<span class="text-red">*</span></label>
                                                <input readonly type="text" step="0.5" value="<?=$perc?>" class="form-control numberClassinput" name="contractor_quote_percentage" min="-10" max="10" pattern="-?[0-9]+" id="contractor_quote_percentage">
                                                  </div>
                           <div class="col-lg-6 col-xs-12 form-group">
                                                                    <label>Final quoted Amount <span class="text-red">*</span><span class="text-green text-xs" id="final_inwords1"></span></label>
                                                                    <input type="number"  class="form-control numberClassinput1 numbers" required  name="contractor_tender_quote_final_amount" id="contractor_tender_quote_final_amount" value="" min="1" required>
                                                              
                                                                </div>
                                                              
                                                                 
                                                                
                           </div>
                           <?php } ?>
                           <input type="hidden" name="tenderid" value="<?=$tender->tender_initiation_id?>" readonly>
                                 <input type="hidden" name="tenderType" value="<?=$tender->tender_bid_type?>" readonly>
            </form>
               
            </div>
<!--STEP 4-->            
            <div id="step-4" class="tab-pane" role="tabpanel" aria-labelledby="step-4">
                <form id="form-4" class="row row-cols-1 ms-5 me-5 needs-validation" novalidate>
                    <div class="row">
                <div class="col-lg-6 col-xs-12 form-group">
                                                <label>EMD <span class="text-red">*</span><span class="text-green text-xs"> <?=getIndianCurrency(round($tender->tender_emd));?></span></label>
                                                <input type="text" class="form-control" name="EMD_amount" id="EMD_amount" value="<?=round($tender->tender_emd);?>" readonly   required>
                                                <br>
  <div class="btn-group btn-group-toggle d-none" data-toggle="buttons"> 
  <label class="btn bg-olive active">
<input type="radio" name="emdPaymentMethod" id="emdPaymentMethodOnline" checked value="online" autocomplete="off"> Online
</label>
 <label class="btn bg-olive ">
<input type="radio" name="emdPaymentMethod" id="emdPaymentMethodDD" value="demanddraft" autocomplete="off"> Demand Draft
</label>                                                         


 
</div>
 <div class="row" id="emd_demand_draft_div" style="display:none;">
                                            <div class="col-lg-12 col-xs-12 form-group">
                                                <label>DD details  for EMD (Upload Demand Draft Copy) <span class="text-red">*</span></label>
                                                <input type="text" class="form-control ddemd" placeholder="DD Amount of EMD" name="EMD_amount_info" value="<?=round($tender->tender_emd);?>" ><br>
                                                <input type="date" min="<?php echo date("Y-m-d"); ?>" class="form-control ddemd" placeholder="EMD DD Date" name="EMD_date" ><br>
                                                <input type="text" class="form-control ddemd" placeholder="Bank Issued" name="EMD_bank_issued"  ><br>
                                                <input type="file" class="form-control ddemd" placeholder="EMD DD Copy" name="EMD_amount_dd" >
                                            </div></div>
                                            
                                            
                                            </div>      
                                            <div class="col-lg-6 col-xs-12 form-group">
                                                <label>Additional Securty Deposit <span class="text-red">*</span><span class="text-green text-xs" id="asd_inwords1"><?=getIndianCurrency(round($tender->tender_emd));?></span></label>
                                                 <input type="text" class="form-control" name="security_deposit_amount" id="security_deposit_amount"  value=""  required readonly>
                                                <br>
  <div class="btn-group btn-group-toggle d-none" data-toggle="buttons">
      <label class="btn bg-olive active">
<input type="radio" name="asdPaymentMethod" id="asdaymentMethodOnline" checked value="online" autocomplete="off"> Online
</label>
<label class="btn bg-olive ">
<input type="radio" name="asdPaymentMethod" id="asdaymentMethodDD" value="demanddraft" autocomplete="off"> Demand Draft
</label>                                                                                         


 
</div>
                                            
                                          <div class="row" id="asd_demand_draft_div" style="display:none;">                                         
                                            <div class="col-lg-12 col-xs-12 form-group">
                                               
                                                
                                                  <label>DD details for ASD (Upload Demand Draft Copy) <span class="text-red">*</span></label>
                                                <input type="text" class="form-control ddasd" placeholder="DD Amount" name="security_deposit_amount_info" id="asdAmountDD" value="" ><br>
                                                <input type="date" min="<?php echo date("Y-m-d"); ?>" class="form-control ddasd" placeholder="ASD DD Date" name="security_deposit_date" ><br>
                                                <input type="text" class="form-control ddasd" placeholder="Bank Issued" name="security_deposit_bank_issued" ><br>
                                                <input type="file" class="form-control ddasd" placeholder="ASD DD Copy" name="security_deposit_amount_dd" >
                                            </div>
                                            </div>   
                                            </div>  
                                             <!--div class="col-lg-4 col-xs-12 form-group">
                                                  <label>Payment Methods</label>
                                                 <div class="btn-group btn-group-toggle" data-toggle="buttons">
<label class="btn bg-olive active">
<input type="radio" name="options" id="option_b1" checked value="online" autocomplete="off" checked=""> Online
</label>
<label class="btn bg-olive">
<input type="radio" name="options" id="option_b2" value="demanddraft" autocomplete="off"> Demand Draft
</label>
 
</div>
                                                 </div-->
                                            
                                               
                                                                                            
                                           
                                            
                                            
                </div>                            
                              
                
              </form> 
              <?php
              $totalAmount = $tender->tender_emd;
              ?>
               
             

  
            </div>
            
<!--STEP 5-->  
<div id="step-5" class="tab-pane" role="tabpanel" aria-labelledby="step-5">
                    

                            
                            
                           

                <form id="form-5" class="row row-cols-1 ms-5 me-5 needs-validation" novalidate>
                    <div class="col-lg-12 col-xs-12">
                                <!--//////Accordion section starts here//////-->                            
                                        <div class="row">   
                                        <div class="col"> 
                
               <div class="col-12">
                    <blockquote class="quote-info text-sm">
                    <h5>Document Preview</h5>
                    <div class="form-check">
                        <div id="pdfLinks"></div>
                    </div>
                </blockquote>
                </div>
            </div>
                                           
                                                <div class="col-lg-12 col-xs-12">
                                                    <h4 style="background:#8e1f06; color:#FFFFFF; padding:15px; font-size:16px; margin:10px 0px 20px 0px; font-weight:bold;border-radius: 5px;">
                                                        Contractor Details
                                                    </h4>
                                                </div>                                            
                                         <div class="panel-body">
                                            <div class="row">                                       
                                                                             
                                            <div class="col-md-6 col-xs-12 form-group"  >
                                                    <label>Contractor Name <span class="text-red">*</span></label>
                                                <input required type="text" class="form-control" name="contractor_name" id="contractor_name" required name="contractor_name" value="" >
                                                </div> 
                                                <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Home district <span class="text-red">*</span></label>
                                                        <select name="contractor_company_district" id="contractor_company_district" class="form-control" required name="contractor_company_district">
                                <option value="">Select District</option>
                                                        <?php
                               foreach($districts as $d1)
                                { ?>
                                    <option value="<?=$d1->district_id?>" ><?=$d1->district_name?></option>';
                                   >
                               <?php }
                                ?>
                                                         
                               
                                
                            </select></div>
                                                <div class="col-md-6 col-xs-12 form-group">
                                                <label>Contractor Address </label>
                                                <input type="text" class="form-control" name="contractor_address" value="">
                                                </div>  
                                                   <div class="col-md-6 col-xs-12 form-group">
                                                <label>Contractor Mobile <span class="text-red">*</span></label>
                                                <input minlength="10" maxlength="10"   required type="text"  class="form-control numbers" name="contractor_mobile" id="contractor_mobile" required name="contractor_mobile" value="" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                </div>                                                
                                             <div class="col-md-6 col-xs-12 form-group">
                                                    <label>Contractor Alternative Mobile </label>
                                                    <input minlength="10" maxlength="10" type="text"  class="form-control numbers" name="contractor_alt_mobile" value="" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                </div>  
                                               <div class="col-md-6 col-xs-12 form-group">
                                               <label>Contractor Email <span class="text-red">*</span></label>
                                                <input required type="email" class="form-control" name="contractor_email" id="contractor_email" required name="contractor_email" value="" >
                                            </div>
                                            
                                              
                                              
                                              <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Contractor Community Cert No</label>
                                                        <input type="text" class="form-control" name="contractor_community_ctf_number" id="contractor_community_ctf_number" name="contractor_community_ctf_number"  value="">
                                                    </div>
                                                    
                                                    <!-- EOF Contractor details fields-->
                                           
                                            <div class="clearfix"></div>
                                             
                                            <div class="row">
                                                        
                                                    <div class="clearfix"></div>
                                                    
                                                     <div class="row justify-content-center m-3">
    
    
</div>

<!-- 🔁 Full-screen Spinner Overlay -->
<div id="spinnerOverlay" style="display: none;">
  <div style="
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
  ">
    <div class="spinner-border text-light" role="status" style="width: 4rem; height: 4rem;">
      <span class="visually-hidden">Loading...</span>
    </div>
  </div>
</div>
                                                
                                            </div> 
                                            <div class="clearfix"></div>
                                        </div><br> <br>
                                        </div>
                                </div>
                                <div class="clearfix"></div>                          
                            </div>
                    <div class="row">
       <div class="col">
           <div id="order-details"></div>
           <div class="col-12">
            <blockquote class="quote-info text-sm">
<h5>Declaration</h5>
<div class="form-check">
          <input type="checkbox" class="form-check-input11" name="tenderDeclaration"  id="tenderDeclaration"  required>
         <label class="form-check-label">
I/We, <strong><?=$contractorDetail->contractor_companyname;?></strong>, hereby declare that I/We have carefully read and fully understood all the terms and conditions of the tender document for <strong><?=$tender->tender_title;?></strong>, and hereby submit our bid for the said tender.<br><br>

I/We hereby declare that the information provided in this bid is true and correct to the best of my/our knowledge and belief, and that I/We have not suppressed any material information, which may have a bearing on the tender evaluation process.<br><br>

I/We further certify that our bid conforms to all the requirements of the tender document and that I/We have not entered into any agreement, collusion, or understanding with any other party, whether or not they are competitors, with respect to the prices, terms or conditions submitted in this bid.<br><br>

I/We understand that any misrepresentation or falsehood in the bid documents will result in disqualification of my/our bid.<br><br>

Signed by:<br>
Contractor Name : <strong><?=$contractorDetail->contractor_companyname;?></strong>,<br>
<?php date_default_timezone_set("Asia/Kolkata");?>
Date : <?=date('d-M-Y h:i A');?></div></div></blockquote></div>
        <!--input type="checkbox" name="finalDeclaration" class="form-check-input" id="finalDeclaration" required>
                      <label class="form-check-label" for="save-info">Declaration content</label-->
                 
                  
                </div>     
</div>
</form>
</div>
<!--STEP 5 ENDS-->  
        </div>
       

        
    </div>


    <br /> &nbsp;
    </div>

    <!-- Confirm Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="confirmModalLabel">Tender Verification</h5>
            
          </div>
          <div class="modal-body">
            It is important to ensure that all necessary documents are available before submitting the tender application, as once it has been submitted, it cannot be reversed<br><br>
            Enter OTP to proceed <input type="text" name="otp1" id="otp1" value="">
          </div>
          <div class="modal-footer">
               <button type="button" class="btn btn-primary" onclick="moveNext()">Yes</button>
            <button type="button" class="btn btn-primary" onclick="closeModal()">No</button>
          </div>
        </div>
      </div>
    </div>
    
      <!-- Final declaration before submit -->
    <div class="modal fade" id="otpModalContractor" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="confirmModalLabel">Declaration</h5>
            
          </div>
          <div class="modal-body">
            <?=ucfirst($contractorDetail->contractor_companyname);?>. submitting this tender to <?=esc(cfg('brand.org_short'))?> with a 5% lesser, you acknowledge and agree to the terms. If you agree, please click on the "Submit" button
          </div>
          <div class="modal-footer">
               <button type="button" class="btn btn-primary" onclick="submitModalUR()">Submit</button>
            <button type="button" class="btn btn-primary" onclick="cancelModal()">Cancel</button>
          </div>
        </div>
      </div>
    </div>
    <?php
 $session = session();
$sessData = $session->get($ses_data); 
?>
    <!--<input type="hidden" name="otpType" id="otpType" value="contractor_submit_tender">-->
<input type="hidden" name="userID" id="userID" value="<?=$sessData['id'];?>">
<input type="hidden" name="userEmail" id="userEmail" value="<?=$sessData['email'];?>">
<input type="hidden" name="DLTTemplateId" id="DLTTemplateId" value="1107168111674529766">
<input type="hidden" name="tenderID" id="tenderID" value="<?=$tender->tender_initiation_id;?>">

<!--Form wizard for tender submission ends-->
</div>
</div>
</div><!-- /.container-fluid -->
 
</section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
 

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->


<div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="confirmModalLabel1">OTP Verification</h5>
            
          </div>
          <div class="modal-body">
		  
            
            Enter OTP to proceed <input minlength="4" maxlength="4" type="text" name="otpValue" id="otpValue" value=""><br>
            <div id="ajaxResponse" class=""></div>
          </div>
          <div class="modal-footer">
               <button type="button" class="btn btn-primary" onclick="ValidateOTPcon()">Validate</button>
           
          </div>
        </div>
      </div>
    </div>
    
</div>

<script>
// ValidateOTPcon();
function numDigitsAfterDecimal(x) {
  var afterDecimalStr = x.toString().split('.')[1] || ''
  return afterDecimalStr.length
}
function ParseFloat(str,val) {
	str = str.toString();
	str = str.slice(0, (str.indexOf(".")) + val );
	return Number(str);
}
Number.prototype.countDecimals = function () {

    if (Math.floor(this.valueOf()) === this.valueOf()) return 0;

    var str = this.toString();
    if (str.indexOf(".") !== -1 && str.indexOf("-") !== -1) {
        return str.split("-")[1] || 0;
    } else if (str.indexOf(".") !== -1) {
        return str.split(".")[1].length || 0;
    }
    return str.split("-")[1] || 0;
}
function validateAndSetDefaultValue() {
  const inputElement = document.getElementById('contractor_quote_percentage');
  const inputValue = inputElement.value;
  // Use regular expression to check if the input is valid
  const isValid = /^-?\d+(\.\d{1,2})?$/.test(inputValue);
  
  if (isValid) {
    const numericValue = parseFloat(inputValue);
    if (numericValue >= -4.99 && numericValue <= 2.50) {
     // alert('Input is valid and within the desired range.');
      // You can do further processing here
    } else {
     // alert('Input is valid, but it is not within the desired range.');
      // Set a default value if the condition is not met
      inputElement.value = '0.00';
    }
  } else {
   // alert('Invalid input. Please enter a valid number with up to two decimal places.');
    // Set a default value if the input is not valid
   // inputElement.value = '0.00';
   var regex = /^[+]$/;
    let chktest = regex.test(inputValue);
    let checkcount = numDigitsAfterDecimal(inputValue);
    if(checkcount > 2){
        // console.log(' not allowed');
        inputElement.value = '0.00';
    }
    if(chktest){
        inputElement.value = '';
    }
    
  }
}
// function ValidateOTPcon() {
//     // alert();
//      //$(".error").html("").hide();
//      var userID = $("#userID").val();
//      var userEmail = $("#userEmail").val();
//      var otpType = $("#otpType").val();
//      var tenderID = $("#tenderID").val();
//      var OTP = $("#otpValue").val();
//      var currentUrl = window.location.href;



//      //var number = $("#mobile").val();
//      if (userEmail != "" && userID != "") {
//       var input = {
//          "userEmail": userEmail,
//          "userID": userID,
//          "otpType": otpType,
//          "tenderID": tenderID,
//          "OTP": OTP
//       };
//       $.ajax({
//          url: '<?php //echo base_url('/ValidateOTPcon') ?>',
//          type: 'POST',
//          data: input,
//          success: function(response) {
//           $("#otpmessage").text('');
//           if (response == 1) {

//              $("#ajaxResponse").addClass("text-green");
//              $("#ajaxResponse").html('OTP Validation Successful');
//              setTimeout(closeOTPModal, 1000);
//              if ($("#assignTenderstoContractors").length > 0) {

//               $("#tendersPublish").html('<span id="loadingspinner" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting');
//               $("#tendersPublish").prop('disabled', true);
//               $("#assignTenderstoContractors")[0].submit();
//              }
//              if (otpType == 'admin_open_session') {
//               if (tenderID != "") {
//                  $.ajax({
//                   url: "<?php //echo base_url('/ajaxOpenSession') ?>/" + tenderID,
//                   method: "GET",
//                   dataType: 'html',
//                   success: function(data) {

//                      location.reload(true);

//                   }
//                  });
//               }
//              }
//              if (otpType == 'contractor_submit_tender') {
//               $('.sw-btn-next').removeClass('disabled').prop('disabled', false);
//               $('.sw-btn-next').html('Next');
//              }
//           } else {
//              if (response != 2) {
//               // Check if the current URL matches the pattern
//               if (currentUrl.indexOf('viewAndapplyTenderUR#step-2') !== -1) {
//                  // Execute your code here
//                  console.log('URL matches the pattern.');
//                  $("#otpModal").modal('show');
//                  // window.location.href = <?php //echo base_url('/viewAndapplyTender#step-1') 
//                                             ?>
//               } else {
//                  console.log('URL does not match the pattern.');
//               }

//               $("#ajaxResponse").addClass("text-red");
//               $("#ajaxResponse").html(response);
//              }

//           }
//           //$('#otpModalContractor').modal('show')
//          }
//       });
//      } else {

//       //$(".error").html('Please enter a valid number!')
//       // Check if the current URL matches the pattern
//       if (currentUrl.indexOf('viewAndapplyTendeURr#step-2') !== -1) {
//          // Execute your code here
//          console.log('URL matches the pattern.');
//          // $("#otpModal").modal('show');
//       } else {
//          console.log('URL does not match the pattern.');
//       }
//      }
//   }
</script>


 

 

    