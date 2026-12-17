 <!--sidebar-->

 <?php echo view('common/sidebar'); ?>
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-5">
            <h1 class="m-0">Enter Contractor details</h1>
          </div><!-- /.col -->
                    <div class="col-sm-5">
             
          </div><!-- /.col -->
           <div class="col-sm-2 d-none">
              <a href="/uploadContractors" class="btn btn-primary btn-block btn-sm"><i class="fa fa-upload" aria-hidden="true"></i> Upload Contractors</a>
          </div><!-- /.col -->
          
           
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->


    <!-- Main content -->
    <section class="content">
      <div class="row">
         
                        <div class="container-fluid">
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
<?php $validation = \Config\Services::validation(); 

 
    if($validation->getErrors()){
        $v_errors = $validation->getErrors();
       foreach($v_errors as $v){ ?>
            <div class='alert alert-danger mt-2'>
              <?=$v;?> 
           </div>
           
      <?php }   }
    ?>
                            <!--<form id="contractorCreationForm" enctype="multipart/form-data" action="<?=site_url('contractors/create')?>" method="POST" autocomplete="off">-->
                            <!--<form id="contractorCreationForm" enctype="multipart/form-data" action="<?=site_url('contractors/create')?>" method="POST" autocomplete="off">-->
                            <form id="contractorCreationForm" enctype="multipart/form-data" action="<?= site_url('contractors/create') ?>" method="POST" autocomplete="off" novalidate>
                                <!--<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" id="csrfTokenField">-->

                            <div class="col-lg-12 col-xs-12">
                                <!--//////Accordion section starts here//////-->                            
                                        <div class="row">   
                                        <div class="col-lg-12 col-xs-12 text-end"><em><span class="text-red">*</span> Marked fields are mandatory</em></div>
                                         <div class="col-lg-12 col-xs-12">
                                                <h4 style="background:#8e0671; color:#FFFFFF; padding:15px; font-size:16px; margin:10px 0px 20px 0px; font-weight:bold;border-radius: 5px;">
                                                    General Details
                                                </h4>
                                            </div>
                                            <div class="row">
                                                        
                                                    <div class="col-md-6 col-xs-12">
                                                        <label>Community<span class="text-red">*</span></label>
                                                        <select name="contractor_community" id="contractor_community" class="form-control" value="<?php echo set_value('contractor_community'); ?>" required>
                                                        <option value="">Select Community</option>
                                                        <?php
                                                        foreach($community as $c)
                                                        {?>
                                                            
      <option value="<?=$c->community_id?>" <?php echo set_select('contractor_community',$c->community_id, ( !empty($postdata['contractor_community']) && $postdata['contractor_community'] == $c->community_id ? TRUE : FALSE )); ?>><?=$c->community_name ?></option>

                                                    <?php    }
                                                        ?>
                                                    </select>
                                                    </div>
                                                    
                                                     <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Caste<span class="text-red">*</span></label>
                                                        <select <?php if(empty($postdata['contractor_caste'])){ ?> disabled <?php } ?> name="contractor_caste" id="contractor_caste" class="form-control" value="<?php echo set_value('contractor_caste'); ?>" required>
                                                        <option value="">Select Caste</option>
                                                        <?php foreach($caste as $c)
                                                        {?>
                                                            
      <option value="<?=$c->caste_id?>" <?php echo set_select('contractor_caste',$c->caste_id, ( !empty($postdata['contractor_caste']) && $postdata['contractor_caste'] == $c->caste_id ? TRUE : FALSE )); ?>><?=$c->caste_name ?></option>

                                                    <?php    }
                                                        ?>
                                                         </select>
                                                    </div>
                                                    
                                                    <div class="col-md-6 col-xs-12 form-group" >
                                                        <label>Division<span class="text-red">*</span></label>
                                                        
                                                         <select name="contractor_division" id="contractor_division" class="form-control" required>
                                                        <option value="">Select Division</option>
                                                        <?php
                                                        foreach($divisions as $d)
                                                        { ?>
                                                            
                                                             <option value="<?=$d->division_id?>" <?php echo set_select('contractor_division',$d->division_id, ( !empty($postdata['contractor_division']) && $postdata['contractor_division'] == $d->division_id ? TRUE : FALSE )); ?>><?=$d->division_name ?></option>
                                                       <?php }
                                                        ?>
                                                    </select>
                                                    </div>
                                                    <div class="col-md-6 col-xs-12 form-group" >
                                                        <label>District<span class="text-red">*</span></label>
                                                      <select <?php if(empty($postdata['contractor_district'])){ ?> disabled <?php } ?> name="contractor_district" id="contractor_district" class="form-control" required>
                                                     <option value="">Select District</option>
                                                     <?php
                                                        foreach($districts as $ct)
                                                        { ?>
                                                            
                                                             <option value="<?=$ct->district_id?>" <?php echo set_select('contractor_district',$ct->district_id, ( !empty($postdata['contractor_district']) && $postdata['contractor_district'] == $ct->district_id ? TRUE : FALSE )); ?>><?=$ct->district_name ?></option>
                                                      <?php  }
                                                        ?>
                                                      </select>
                                                    </div>  
                                                    <div class="col-md-6 col-xs-12 form-group" >
                                                        <label>Category<span class="text-red">*</span></label>
                                                      <select  name="contractor_category" id="contractor_category" class="form-control" required>
                                                        <option value="">Select Category</option>
                                                         <?php
                                                        foreach($category as $ct)
                                                        { ?>
                                                            
                                                             <option value="<?=$ct->category_id?>" <?php echo set_select('contractor_category',$ct->category_id, ( !empty($postdata['contractor_category']) && $postdata['contractor_category'] == $ct->category_id ? TRUE : FALSE )); ?>><?=$ct->category_name ?>(<?=$ct->category_cost ?>)</option>
                                                      <?php  }
                                                        ?>
                                                         
                                                    </select>
                                                    </div> 
                                                    <div class="col-md-6 col-xs-12 form-group" >
                                                        <label>Class<span class="text-red">*</span></label>
                                                      <select <?php if(empty($postdata['contractor_class'])){ ?> disabled <?php } ?>  name="contractor_class" id="contractor_class" class="form-control" required>
                                                        <option value="">Select Class</option>
                                                        <?php
                                                        foreach($class1 as $ct)
                                                        { ?>
                                                            
                                                             <option value="<?=$ct->class_id?>" <?php echo set_select('contractor_class',$ct->class_id, ( !empty($postdata['contractor_class']) && $postdata['contractor_class'] == $ct->class_id ? TRUE : FALSE )); ?>><?=$ct->class_name ?></option>
                                                      <?php  }
                                                        ?>
                                                    </select>
                                                    </div> 
                                                    <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Status</label>
                                                        
                                                         <select name="contractor_status" id="contractor_status" class="form-control">
                                                        
                                                       
                                                        <option value="1" <?php echo set_select('contractor_status',1, ( !empty($postdata['contractor_status']) && $postdata['contractor_status'] == 1 ? TRUE : FALSE )); ?>>Active</option>      
                  <option value="0" <?php echo set_select('contractor_status',0, ( !empty($postdata['contractor_status']) && $postdata['contractor_status'] == 0 ? TRUE : FALSE )); ?>>Inactive</option>  
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Mode of Registration </label>
                                                        <input type="text" class="form-control" name="contractor_registration_source" value="Form" readonly>
                                                    </div>
                                                   
                                                    <div class="clearfix"></div>
                                                    
                                                
                                            </div> 
                                         <div class="col-lg-12 col-xs-12">
                                                    <h4 style="background:#8e1f06; color:#FFFFFF; padding:15px; font-size:16px; margin:10px 0px 20px 0px; font-weight:bold;border-radius: 5px;">
                                                        Contractor Details
                                                    </h4>
                                                </div>                                            
                                         <div class="panel-body">
                                            <div class="row">                                       
                                               <!--<table>-->
                                                    
                                                   
                                               <!--     <tr>-->
                                               <!--         <td>Company Date of Registration</td>-->
                                               <!--         <td><input type="file" name="company_registration_date" class="dropify" required /></td>-->
                                               <!--     </tr>-->
                                                    
                                                    
                                                   
                                               <!-- </table>                                  -->
                                            <div class="col-md-6 col-xs-12 form-group"  >
                                                    <label>Contractor Name <span class="text-red">*</span></label>
                                                <input required type="text" class="form-control" name="contractor_name" id="contractor_name" required name="contractor_name" value="<?php echo set_value('contractor_name') ?>" >
                                                </div> 
                                                <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Home district <span class="text-red">*</span></label>
                                                        <select <?php if(empty($postdata['contractor_company_district'])){ ?>  <?php } ?> name="contractor_company_district" id="contractor_company_district" class="form-control" required name="contractor_company_district">
                                <option value="">Select District</option>
                                                        <?php
                               foreach($districts as $d1)
                                { ?>
                                    <option value="<?=$d1->district_id?>" <?php echo set_select('contractor_company_district',$d1->district_id, ( !empty($postdata['contractor_company_district']) && $postdata['contractor_company_district'] == $d1->district_id ? TRUE : FALSE )); ?>><?=$d1->district_name?></option>';
                                   >
                               <?php }
                                ?>
                                                         
                               
                                
                            </select></div>
                                                <div class="col-md-6 col-xs-12 form-group">
                                                <label>Contractor Address </label>
                                                <input type="text" class="form-control" name="contractor_address" value="<?php echo set_value('contractor_address'); ?>">
                                                </div>  
                                                   <div class="col-md-6 col-xs-12 form-group">
                                                <label>Contractor Mobile <span class="text-red">*</span></label>
                                                <input minlength="10" maxlength="10"   required type="text"  class="form-control numbers" name="contractor_mobile" id="contractor_mobile" required name="contractor_mobile" value="<?php echo set_value('contractor_mobile'); ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                </div>                                                
                                             <div class="col-md-6 col-xs-12 form-group">
                                                    <label>Contractor Alternative Mobile </label>
                                                    <input minlength="10" maxlength="10" type="text"  class="form-control numbers" name="contractor_alt_mobile" value="<?php echo set_value('contractor_alt_mobile'); ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                </div>  
                                               <div class="col-md-6 col-xs-12 form-group">
                                               <label>Contractor Email <span class="text-red">*</span></label>
                                                <input required type="email" class="form-control" name="contractor_email" id="contractor_email" required name="contractor_email" value="<?php echo set_value('contractor_email'); ?>" >
                                            </div>
                                            
                                              
                                              
                                              <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Contractor Community Cert No<span class="text-red">*</span></label>
                                                        <input required type="text" class="form-control" name="contractor_community_ctf_number" id="contractor_community_ctf_number" required name="contractor_community_ctf_number"  value="<?php echo set_value('contractor_community_ctf_number'); ?>">
                                                    </div>
                                                    
                                                    <!-- EOF Contractor details fields-->
                                            <div class="col-lg-12 col-xs-12">
                                                <h4 style="background:#068e8e; color:#FFFFFF; padding:15px; font-size:16px; margin:10px 0px 20px 0px; font-weight:bold;border-radius: 5px;">
                                                    Contractor Company Details
                                                </h4>
                                            </div>

                                            <div class="row">
                                                    
                                                    <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Company Name<span class="text-red">*</span></label>
                                                        <input required type="text" class="form-control" name="contractor_companyname" id="contractor_companyname" pattern="[a-zA-Z0-9_ ]" required name="contractor_companyname" value="<?php echo set_value('contractor_companyname'); ?>" >
                                                    </div>
                                                    
                                                    <!-- <div class="col-md-6 col-xs-12 form-group">-->
                                                    <!--    <label>Upload Photo<span class="text-red">*</span></label> -->
                                                    <!--    <input type="file" name="profile_picture" class="form-control" value="<?php echo set_value('profile'); ?>" required />-->
                                                    <!--</div>-->
                                                    
                                                    
<div class="col-md-6 col-xs-12 form-group">
    <label>Primary Partner's Profile</label>
    <input type="file" name="profile_picture" class="form-control" id="profile_picture"  accept=".png, .jpg, .jpeg">
    <small class="text-danger" id="profile_pictureError"></small>
</div>

<div class="col-md-6 col-xs-12 form-group">
    <label>Partner's Profile 2</label>
    <input type="file" name="joinprofile1" class="form-control" id="joinprofile1"  accept=".png, .jpg, .jpeg">
    <small class="text-danger" id="joinprofile1Error"></small>
</div>

<div class="col-md-6 col-xs-12 form-group">
    <label>Partner's Profile 3</label>
    <input type="file" name="joinprofile2" class="form-control" id="joinprofile2"  accept=".png, .jpg, .jpeg">
    <small class="text-danger" id="joinprofile2Error"></small>
</div>

                                                    
                                                    <div class="col-lg-6 col-xs-12 form-group">
                                                        <label>Valid From<span class="text-red">*</span></label>
                                                        <input  type="date" required class="form-control" name="valid_from"  value="<?php echo date('Y-m-d'); ?>" readonly>
                                                    </div>
                                                    
                                                    <?php
                                                        $today = date('Y-m-d');
                                                        $threeYearsLater = date('Y-m-d', strtotime('+3 years'));
                                                    ?>
                                                    
                                                    <div class="col-lg-6 col-xs-12 form-group">
                                                        <label>Valid To <span class="text-red">*</span></label>
                                                        <input type="date" required class="form-control" name="valid_to" id="valid_to" required name="valid_to" min="<?php echo $today; ?>" max="<?php echo $threeYearsLater; ?>" value="<?php echo isset($_POST['valid_to']) ? $_POST['valid_to'] : ''; ?>">
                                                    </div>

                                                    
                                                    
                                                    
                                                     <div class="col-md-6 col-xs-12 form-group">
                                                        <label>
                                                            Primary Partner's name
                                                        </label>
                                                        <input type="text" class="form-control" name="contractor_partnersname1"  value="<?php echo set_value('contractor_partnersname1'); ?>">
                                                    </div>
                                        
                                                    
                                                    <div class="col-md-6 col-xs-12 form-group">
                                                    </div>
                                                     <div class="col-md-6 col-xs-12 form-group">
                                                        <label>
                                                            Partner's name 2
                                                        </label>
                                                        <input type="text" class="form-control" name="contractor_partnersname2"  value="<?php echo set_value('contractor_partnersname2'); ?>">
                                                    </div>
                                                    
                                                       <div class="col-md-6 col-xs-12 form-group">
                                                        <label>
                                                            Partner's name 3
                                                        </label>
                                                        <input type="text" class="form-control" name="contractor_partnersname3" value="<?php echo set_value('contractor_partnersname3'); ?>" >
                                                    </div>
                                                    
                                                      <div class="col-md-6 col-xs-12 form-group">
                                                        <label>
                                                            Company Street name 1 
                                                        </label>
                                                        <input type="text" class="form-control" name="contractor_companystreet1"  value="<?php echo set_value('contractor_companystreet1'); ?>">
                                                    </div>
                                                      <div class="col-md-6 col-xs-12 form-group">
                                                        <label>
                                                             Company Street name 2 
                                                        </label>
                                                        <input type="text" class="form-control" name="contractor_companystreet2"  value="<?php echo set_value('contractor_companystreet2'); ?>">
                                                    </div>
                                                    <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Contractor Company City </label>
                                                        <input type="text" class="form-control" name="contractor_company_city"  value="<?php echo set_value('contractor_company_city'); ?>">
                                                    </div>
                                                     <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Contractor Company Division <span class="text-red">*</span></label>
                                                        <select name="contractor_company_division" id="contractor_company_division" required name="contractor_company_division" class="form-control" required>
                                <option value="">Select Division</option>
                               <?php
                               foreach($divisions as $d1)
                                { ?>
                                    <option value="<?=$d1->division_id?>" <?php echo set_select('contractor_company_division',$d1->division_id, ( !empty($postdata['contractor_company_division']) && $postdata['contractor_company_division'] == $d1->division_id ? TRUE : FALSE )); ?>><?=$d1->division_name?></option>';
                                    
                               <?php }
                                ?>
                                
                                
                            </select>
                                                    </div>
                                                    <div class="col-md-6 col-xs-12 form-group d-none">
                                                        <label>Contractor Company District <span class="text-red">*</span></label>
                                                         <select <?php if(empty($postdata['contractor_company_district'])){ ?> disabled <?php } ?> name="contractor_company_district11" id="contractor_company_district11" class="form-control" >
                                <option value="">Select District</option>
                                <?php
                                                        foreach($districts1 as $ct)
                                                        { ?>
                                                            
                                                             <option value="<?=$ct->district_id?>" <?php echo set_select('contractor_company_district',$ct->district_id, ( !empty($postdata['contractor_company_district']) && $postdata['contractor_company_district'] == $ct->district_id ? TRUE : FALSE )); ?>><?=$ct->district_name ?></option>
                                                      <?php  }
                                                        ?>
                                
                            </select></div>
                            
                             <div class="col-md-6 col-xs-12 form-group">
                                                        <label>State <span class="text-red">*</span></label>
                                                        <input readonly type="text" class="form-control" name="contractor_company_state" value="TAMIL NADU" >
                                                    </div>
                                                    <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Pincode <span class="text-red">*</span></label>
                                                        <input required type="text" class="form-control numbers" name="contractor_company_pincode" id="contractor_company_pincode" required name="contractor_company_pincode" minlength="6" maxlength="6"  value="<?php echo set_value('contractor_company_pincode'); ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                    </div>
                                                    <!--karan - Mobile no limit set 10 and only numbers-->
                                                      <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Company Mobile 1 <span class="text-red">*</span></label>
                                                        <input required minlength="10" maxlength="10"  type="text"  class="form-control numbers" name="contractor_company_mobile1" id="contractor_company_mobile1" required name="contractor_company_mobile1"  value="<?php echo set_value('contractor_company_mobile1'); ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                    </div>
                                                    <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Company Mobile 2 </label>
                                                        <input type="text" minlength="10" maxlength="10" class="form-control numbers" name="contractor_company_mobile2"  value="<?php echo set_value('contractor_company_mobile2'); ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                    </div>
                                                    
                                                      <div class="col-md-6 col-xs-12 form-group">
                                               <label>Contractor Solvency <span class="text-red">*</span></label> 
                                                <input required type="text" class="form-control" name="contractor_solvency" id="contractor_solvency" required name="contractor_solvency"  value="<?php echo set_value('contractor_solvency'); ?>" >
                                            </div>
                                            
                                            
                                                    <div class="col-md-6 col-xs-12 form-group">
    <label>Solvency Document <span class="text-red">*</span></label>
    <input type="file" class="form-control" id="contractor_solvency_doc" placeholder="Upload Contractor Solvency" required name="contractor_solvency_doc" 
           accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg">
    <small class="text-danger" id="solvencyError"></small>
</div>



                                            
                                                    
                                                     
                                                    <div class="col-md-6 col-xs-12 form-group">
                                                        <label>Company Date of Registration<span class="text-red">*</span></label>
                                                        <input required type="date" class="form-control" name="contractor_company_reg_date" id="contractor_company_reg_date" required name="contractor_company_reg_date"  value="<?php echo set_value('contractor_company_reg_date'); ?>" >
                                                        
                                                  </div>
                                                  
                                                  <div class="col-md-6 col-xs-12 form-group">
    <label>Registration Document <span class="text-red">*</span></label>
    <input type="file" class="form-control" id="contractor_company_reg_date_doc" placeholder="Upload Company Date of Registration" required name="contractor_company_reg_date_doc" 
           accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg">
    <small class="text-danger" id="registrationError"></small>
</div>
                                                  
                                                  
                                                  
                                            
                                             
                                            <div class="col-md-6 col-xs-12 form-group">
                                               <label>Reg Number/Corporate Identification Number (CIN)<span class="text-red">*</span> </label>
                                                <input  type="text" class="form-control" name="contractor_cin" id="contractor_cin" minlength="21" maxlength="21" required name="contractor_cin"  required  value="<?php echo set_value('contractor_cin'); ?>" >
                                            </div>
                                            
                                            
                                            <div class="col-md-6 col-xs-12 form-group">
    <label>CIN Document<span class="text-red">*</span></label>
    <input type="file" class="form-control" id="contractor_cin_doc" placeholder="Upload Corporate Identification Number (CIN)" required name="contractor_cin_doc" 
           accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg">
    <small class="text-danger" id="cinError"></small>
</div>
                                            
                                            
                                            
                                                    
                                                    
                                             <!--div class="col-md-6 col-xs-12 form-group">
                                               <label>Tax Identification Number (TIN) <span class="text-red">*</span></label>
                                                <input required type="text" class="form-control" name="contractor_tin" minlength="10" maxlength="10"  value="<?php //echo set_value('contractor_tin'); ?>">
                                            </div-->
                                            <div class="col-md-6 col-xs-12 form-group">
                                               <label>Permanent Account Number (PAN) <span class="text-red">*</span></label>
                                                <input minlength="10" maxlength="10" required type="text" class="form-control" name="contractor_pan" id="contractor_pan" required name="contractor_pan" value="<?php echo set_value('contractor_pan'); ?>" >
                                            </div>
                                            
                                            <div class="col-md-6 col-xs-12 form-group">
    <label>PAN Document<span class="text-red">*</span></label>
    <input type="file" class="form-control" id="contractor_pan_doc" placeholder="Upload Permanent Account Number (PAN)" required name="contractor_pan_doc" 
           accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg">
    <small class="text-danger" id="panError"></small>
</div>
                                            
                                             
                                                    
                                                    
                                            <div class="col-md-6 col-xs-12 form-group"> 
                                               <label>Goods and Services Tax Identification Number (GSTIN) <span class="text-red">*</span></label>
                                                <input minlength="15" maxlength="15" required type="text" class="form-control" name="contractor_gstin" id="contractor_gstin" required name="contractor_gstin" value="<?php echo set_value('contractor_gstin'); ?>" >

                                            </div> 
                                            
                                            <div class="col-md-6 col-xs-12 form-group"> 
    <label>GSTIN Document <span class="text-red">*</span></label>
    <input type="file" id="contractor_gstin_doc_file" name="contractor_gstin_doc_file" class="form-control" 
           accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg" required />
    <small class="text-danger" id="gstinError"></small>
</div>
                                            
                                            
                                                    
                                                    
                                                   
                            <div class="clearfix"></div>
                         
                    </div>
                                            <div class="clearfix"></div>
                                             
                                            <div class="row">
                                                        
                                                    <div class="clearfix"></div>
                                                    
                                                     <div class="row justify-content-center m-3">
    <div class="col-auto">
        <button type="button" id="backButton" class="btn btn-secondary px-5 py-3 rounded-pill shadow-sm fs-5" onclick="history.back()">Back</button>
    </div>
    <div class="col-auto">
        <!--<button class="btn btn-primary px-5 py-3 rounded-pill shadow-sm fs-5" type="submit" id="create_submit" name="submit" value="submit">Submit</button>-->
        <button class="btn btn-primary px-5 py-3 rounded-pill shadow-sm fs-5" type="submit" id="create_submit" name="submit" value="submit">Submit</button>
    </div>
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
                            
                            </form>
                        </div>
                    </div>
    </section>
    <!-- /.content -->
 
  <!-- /.content-wrapper -->
   
 </div>
</div>
<!-- ./wrapper -->
<style>
    .is-invalid {
    border-color: red;
    background-color: #ffe6e6;
}

</style>
<!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'png', 'jpg', 'jpeg'];
        const maxSize = 5 * 1024 * 1024; // 5 MB

        function validateFile(inputId, errorId) {
            const fileInput = document.getElementById(inputId);
            const errorElement = document.getElementById(errorId);
            const file = fileInput.files[0];

            if (file) {
                const fileExtension = file.name.split('.').pop().toLowerCase();
                
                if (!allowedExtensions.includes(fileExtension)) {
                    errorElement.textContent = "Allowed file types: PDF, Word, Excel, PNG, JPG, JPEG.";
                    fileInput.value = "";
                } else if (file.size > maxSize) {
                    errorElement.textContent = "File size must not exceed 5 MB.";
                    fileInput.value = "";
                } else {
                    errorElement.textContent = "";
                }
            }
        }

        document.getElementById('contractor_solvency_doc').addEventListener('change', function() {
            validateFile('contractor_solvency_doc', 'solvencyError');
        });

        document.getElementById('contractor_company_reg_date_doc').addEventListener('change', function() {
            validateFile('contractor_company_reg_date_doc', 'registrationError');
        });

        document.getElementById('contractor_cin_doc').addEventListener('change', function() {
            validateFile('contractor_cin_doc', 'cinError');
        });

        document.getElementById('contractor_pan_doc').addEventListener('change', function() {
            validateFile('contractor_pan_doc', 'panError');
        });

        document.getElementById('contractor_gstin_doc_file').addEventListener('change', function() {
            validateFile('contractor_gstin_doc_file', 'gstinError');
        });
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const allowedExtensions = ['png', 'jpg', 'jpeg']; // Only image files allowed for partner images
        const maxSize = 5 * 1024 * 1024; // 5 MB

        function validateFile(inputId, errorId, errorMessage) {
            const fileInput = document.getElementById(inputId);
            const errorElement = document.getElementById(errorId);
            const file = fileInput.files[0];

            if (file) {
                const fileExtension = file.name.split('.').pop().toLowerCase();
                
                if (!allowedExtensions.includes(fileExtension)) {
                    errorElement.textContent = errorMessage || "Allowed file types: PNG, JPG, JPEG.";
                    fileInput.value = "";
                } else if (file.size > maxSize) {
                    errorElement.textContent = "File size must not exceed 5 MB.";
                    fileInput.value = "";
                } else {
                    errorElement.textContent = "";
                }
            }
        }

        document.getElementById('profile_picture').addEventListener('change', function() {
            validateFile('profile_picture', 'profile_pictureError', "Allowed file types: PNG, JPG, JPEG.");
        });
        
        document.getElementById('joinprofile1').addEventListener('change', function() {
            validateFile('joinprofile1', 'joinprofile1Error', "Allowed file types: PNG, JPG, JPEG.");
        });
        
        document.getElementById('joinprofile2').addEventListener('change', function() {
            validateFile('joinprofile2', 'joinprofile2Error', "Allowed file types: PNG, JPG, JPEG.");
        });
    });
</script>

<!-- <script>-->
<!--    $(document).ready(function() {-->
<!--        $('#contractorCreationForm').on('submit', function(event) {-->
            <!--event.preventDefault(); // Prevent the default form submission-->

            <!--// Create a FormData object to hold the form data-->
<!--            var formData = new FormData(this);-->

            <!--// Send the AJAX request-->
<!--            $.ajax({-->
                <!--url: '/contractors/create', // Your form action URL-->
<!--                type: 'POST',-->
<!--                data: formData,-->
                <!--contentType: false, // Tell jQuery not to set contentType-->
                <!--processData: false, // Tell jQuery not to process the data-->
<!--                success: function(response) {-->
<!--                    console.log(response);-->
                    <!--// Handle success response-->
                    <!--// You can display a success message or redirect the user-->
<!--                    alert('Contractor details submitted successfully!');-->
                    <!--// Optionally, you can redirect or clear the form-->
                    <!--// window.location.href = '/somewhere';-->
<!--                },-->
<!--                error: function(xhr, status, error) {-->
                    <!--// Handle error response-->
                    <!--var errors = xhr.responseJSON.errors; // Assuming your server returns errors in this format-->
<!--                    if (errors) {-->
<!--                        $.each(errors, function(key, value) {-->
                            <!--// Display the error messages-->
                            <!--alert(value); // You can customize this to show errors in a specific area-->
<!--                        });-->
<!--                    } else {-->
<!--                        alert('An error occurred while submitting the form. Please try again.');-->
<!--                    }-->
<!--                }-->
<!--            });-->
<!--        });-->
<!--    });-->
<!--</script>-->

<!--<script>-->
<!--$(document).ready(function () {-->
<!--    $('#contractorCreationForm').on('submit', function (event) {-->
        <!--event.preventDefault(); // Prevent default form submission-->

<!--        const form = this;-->
<!--        const formData = new FormData(form);-->

<!--        $.ajax({-->
<!--            url: $(form).attr('action'),-->
<!--            type: 'POST',-->
<!--            data: formData,-->
<!--            contentType: false,-->
<!--            processData: false,-->
            <!--dataType: 'json', // Expecting JSON from controller-->
<!--            success: function (response) {-->
<!--                if (response.status === 'success') {-->
<!--                    Swal.fire({-->
<!--                        icon: 'success',-->
<!--                        title: 'Saved Successfully!',-->
<!--                        text: response.message || 'Contractor data saved!',-->
<!--                        confirmButtonColor: '#3085d6',-->
<!--                        confirmButtonText: 'OK'-->
<!--                    }).then(() => {-->
                        <!--location.reload(); // 🔁 Refresh the page-->
<!--                    });-->
<!--                } else if (response.status === 'error') {-->
<!--                    let errorHtml = '<ul class="text-start">';-->
<!--                    $.each(response.errors || {}, function (key, value) {-->
                        <!--// errorHtml += `<li><strong>${key}</strong>: ${value}</li>`;-->
<!--                    });-->
<!--                    errorHtml += '</ul>';-->

<!--                    Swal.fire({-->
<!--                        icon: 'error',-->
<!--                        title: 'Validation Failed',-->
<!--                        html: errorHtml,-->
<!--                        confirmButtonColor: '#d33',-->
<!--                        confirmButtonText: 'Close'-->
<!--                    });-->
<!--                }-->
<!--            },-->
<!--            error: function () {-->
<!--                Swal.fire({-->
<!--                    icon: 'error',-->
<!--                    title: 'Server Error',-->
<!--                    text: 'Could not submit the form. Please try again later.',-->
<!--                });-->
<!--            }-->
<!--        });-->
<!--    });-->
<!--});-->
<!--</script>-->

<!--Karan Submit & Spinner -->

<script>
$(document).ready(function () {
    $('#contractorCreationForm').on('submit', function (event) {
        event.preventDefault(); // Prevent default form submission

        const form = this;
        const formData = new FormData(form);

        // Show spinner
        $('#spinnerOverlay').show();

        $.ajax({
            url: $(form).attr('action'),
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json', // Expecting JSON from controller
            success: function (response) {
                // Hide spinner
                $('#spinnerOverlay').hide();

                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Saved Successfully!',
                        text: response.message || 'Contractor data saved!',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        location.reload(); // 🔁 Refresh the page
                    });
                } else if (response.status === 'error') {
                    let errorHtml = '<ul class="text-start">';
                    $.each(response.errors || {}, function (key, value) {
                        // Optional: Display each error
                        // errorHtml += `<li><strong>${key}</strong>: ${value}</li>`;
                    });
                    errorHtml += '</ul>';

                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Failed',
                        html: errorHtml,
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'Close'
                    });
                }
            },
            error: function () {
                // Hide spinner
                $('#spinnerOverlay').hide();

                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Could not submit the form. Please try again later.',
                });
            }
        });
    });
});
</script>








<!--<script>-->
<!--    let allowSubmit = false;-->

<!--    document.addEventListener('DOMContentLoaded', function () {-->
<!--        document.getElementById("contractorCreationForm").addEventListener("submit", function(e) {-->
<!--            if (allowSubmit) {-->
<!--                allowSubmit = false;-->
<!--                return true;-->
<!--            }-->

<!--            e.preventDefault();-->

<!--            const form = this;-->
<!--            const formData = new FormData(form);-->

            <!--// Properly append CSRF token-->
<!--            const csrfTokenField = document.getElementById("csrfTokenField");-->
<!--            formData.append(csrfTokenField.name, csrfTokenField.value);-->

<!--            document.getElementById("spinnerOverlay").style.display = "block";-->

<!--            fetch("<?= base_url('contractors/check-duplicates') ?>?t=" + new Date().getTime(), {-->
<!--                method: "POST",-->
<!--                headers: {-->
<!--                    'X-Requested-With': 'XMLHttpRequest'-->
<!--                },-->
<!--                body: formData-->
<!--            })-->
<!--            .then(response => {-->
<!--                if (!response.ok) throw new Error("Network or server error");-->
<!--                return response.json();-->
<!--            })-->
<!--            .then(data => {-->
<!--                document.getElementById("spinnerOverlay").style.display = "none";-->

<!--                if (data.error) {-->
<!--                    Swal.fire({-->
<!--                        icon: 'error',-->
<!--                        title: 'Error',-->
<!--                        text: data.message || 'Something went wrong.',-->
<!--                        confirmButtonText: 'OK'-->
<!--                    });-->
<!--                } else if (data.exists) {-->
<!--                    Swal.fire({-->
<!--                        icon: 'error',-->
<!--                        title: 'Duplicate Found',-->
<!--                        text: data.message,-->
<!--                        confirmButtonText: 'OK'-->
<!--                    });-->
<!--                } else {-->
<!--                    allowSubmit = true;-->
<!--                    form.submit();-->
<!--                }-->
<!--            })-->
<!--            .catch(error => {-->
<!--                console.error("Error checking duplicates:", error);-->
<!--                document.getElementById("spinnerOverlay").style.display = "none";-->
<!--                Swal.fire({-->
<!--                    icon: 'error',-->
<!--                    title: 'Error',-->
<!--                    text: 'Something went wrong during duplicate check.',-->
<!--                });-->
<!--            });-->
<!--        });-->
<!--    });-->
<!--</script>-->




<!--Duplicate Check Code-->
<!--Working code-->
<!--<script>-->
<!--let allowSubmit = false;-->

<!--document.getElementById("contractorCreationForm").addEventListener("submit", function(e) {-->
<!--    if (allowSubmit) {-->
        <!--allowSubmit = false; // reset for next time-->
<!--        return true;-->
<!--    }-->

    <!--e.preventDefault(); // Stop default submission-->

<!--    let form = this;-->
<!--    let formData = new FormData(form);-->
<!--    formData.append("<?= csrf_token() ?>", "<?= csrf_hash() ?>");-->

    <!--// Show spinner on first submit click-->
<!--    document.getElementById("spinnerOverlay").style.display = "block";-->

<!--    fetch("<?= base_url('contractors/check-duplicates') ?>", {-->
<!--        method: "POST",-->
<!--        headers: {-->
<!--            'X-Requested-With': 'XMLHttpRequest',-->
<!--        },  -->
<!--        body: formData-->
<!--    })-->
<!--    .then(response => response.json())-->
<!--    .then(data => {-->
<!--    if (data.exists) {-->
<!--        document.getElementById("spinnerOverlay").style.display = "none";-->
<!--        Swal.fire({-->
<!--            icon: 'error',-->
<!--            title: 'Duplicate Found',-->
<!--            text: data.message,-->
<!--            confirmButtonText: 'OK'-->
<!--        });-->
<!--    } else {-->
<!--        document.getElementById("spinnerOverlay").style.display = "none";-->
<!--        allowSubmit = true;-->
        <!--form.submit(); // Trigger natural submit-->
<!--    }  -->
<!--})-->

<!--    .catch(error => {-->
<!--        console.error("Error checking duplicates:", error);-->
<!--        document.getElementById("spinnerOverlay").style.display = "none";-->
<!--        Swal.fire({-->
<!--            icon: 'error',-->
<!--            title: 'Error',-->
<!--            text: 'Something went wrong during duplicate check.',-->
<!--        });-->
<!--    });-->
<!--});-->
<!--</script>-->





<!--<script>-->
<!--document.addEventListener('DOMContentLoaded', function () {-->
<!--    const fileValidationRules = {-->
<!--        general: {-->
<!--            extensions: ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'png', 'jpg', 'jpeg'],-->
<!--            errorMsg: "Allowed file types: PDF, Word, Excel, PNG, JPG, JPEG.",-->
<!--        },-->
<!--        image: {-->
<!--            extensions: ['png', 'jpg', 'jpeg'],-->
<!--            errorMsg: "Allowed file types: PNG, JPG, JPEG.",-->
<!--        },-->
        <!--maxSize: 5 * 1024 * 1024 // 5 MB-->
<!--    };-->

<!--    function validateFile(inputId, errorId, allowedType = 'general') {-->
<!--        const fileInput = document.getElementById(inputId);-->
<!--        const errorElement = document.getElementById(errorId);-->
<!--        const file = fileInput.files[0];-->
<!--        const { extensions, errorMsg } = fileValidationRules[allowedType];-->

<!--        if (file) {-->
<!--            const ext = file.name.split('.').pop().toLowerCase();-->
<!--            if (!extensions.includes(ext)) {-->
<!--                errorElement.textContent = errorMsg;-->
<!--                fileInput.value = "";-->
<!--            } else if (file.size > fileValidationRules.maxSize) {-->
<!--                errorElement.textContent = "File size must not exceed 5 MB.";-->
<!--                fileInput.value = "";-->
<!--            } else {-->
<!--                errorElement.textContent = "";-->
<!--            }-->
<!--        }-->
<!--    }-->

    <!--// Bind file validation events-->
<!--    const fileInputs = [-->
<!--        { id: 'contractor_solvency_doc', errorId: 'solvencyError' },-->
<!--        { id: 'contractor_company_reg_date_doc', errorId: 'registrationError' },-->
<!--        { id: 'contractor_cin_doc', errorId: 'cinError' },-->
<!--        { id: 'contractor_pan_doc', errorId: 'panError' },-->
<!--        { id: 'contractor_gstin_doc_file', errorId: 'gstinError' },-->
<!--    ];-->

<!--    const imageInputs = [-->
<!--        { id: 'profile_picture', errorId: 'profile_pictureError' },-->
<!--        { id: 'joinprofile1', errorId: 'joinprofile1Error' },-->
<!--        { id: 'joinprofile2', errorId: 'joinprofile2Error' },-->
<!--    ];-->

<!--    fileInputs.forEach(({ id, errorId }) => {-->
<!--        document.getElementById(id)?.addEventListener('change', function () {-->
<!--            validateFile(id, errorId, 'general');-->
<!--        });-->
<!--    });-->

<!--    imageInputs.forEach(({ id, errorId }) => {-->
<!--        document.getElementById(id)?.addEventListener('change', function () {-->
<!--            validateFile(id, errorId, 'image');-->
<!--        });-->
<!--    });-->

    <!--// Handle form submission-->
<!--    let allowSubmit = false;-->
<!--    const form = document.getElementById("contractorCreationForm");-->

<!--    form.addEventListener("submit", function (e) {-->
<!--        if (allowSubmit) {-->
<!--            allowSubmit = false;-->
<!--            return true;-->
<!--        }-->

<!--        e.preventDefault();-->
<!--        const formData = new FormData(form);-->
<!--        const csrfTokenField = document.getElementById("csrfTokenField");-->
<!--        formData.append(csrfTokenField.name, csrfTokenField.value);-->

<!--        document.getElementById("spinnerOverlay").style.display = "block";-->

<!--        fetch("<?= base_url('contractors/check-duplicates') ?>?t=" + new Date().getTime(), {-->
<!--            method: "POST",-->
<!--            headers: {-->
<!--                'X-Requested-With': 'XMLHttpRequest'-->
<!--            },-->
<!--            body: formData-->
<!--        })-->
<!--        .then(response => {-->
<!--            if (!response.ok) throw new Error("Network or server error");-->
<!--            return response.json();-->
<!--        })-->
<!--        .then(data => {-->
<!--            document.getElementById("spinnerOverlay").style.display = "none";-->

<!--            if (data.error || data.exists) {-->
<!--                Swal.fire({-->
<!--                    icon: 'error',-->
<!--                    title: data.exists ? 'Duplicate Found' : 'Error',-->
<!--                    text: data.message || 'Something went wrong.',-->
<!--                    confirmButtonText: 'OK'-->
<!--                });-->
<!--            } else {-->
<!--                allowSubmit = true;-->
                <!--form.submit(); // Now perform final form submission-->
<!--            }-->
<!--        })-->
<!--        .catch(error => {-->
<!--            console.error("Error checking duplicates:", error);-->
<!--            document.getElementById("spinnerOverlay").style.display = "none";-->
<!--            Swal.fire({-->
<!--                icon: 'error',-->
<!--                title: 'Error',-->
<!--                text: 'Something went wrong during duplicate check.',-->
<!--            });-->
<!--        });-->
<!--    });-->
<!--});-->
<!--</script>-->

