 <!--sidebar-->
 <?php echo view('common/sidebar'); ?>
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-5">
            <h1 class="m-0">Enter Govt Orders details</h1>
          </div><!-- /.col -->
                    <div class="col-sm-5">
             
          </div><!-- /.col -->
           <div class="col-sm-2">
              
          </div><!-- /.col -->
          
           
           
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

<?php 
 //pr($departments);
    if($errors){
      
       foreach($errors as $v){ ?>
            <div class='alert alert-danger mt-2'>
              <?=$v;?> 
           </div>
           
      <?php }   }
    ?>
    <!-- Main content -->
    <section class="content">
      <div class="row">
         
                       <div class="container-fluid">
                    <form  method="post" action="<?php echo site_url('tender/submitGO'); ?>" enctype="multipart/form-data">
                       
                        <div class="col-lg-12 col-xs-12">
                             <div class="row">   

                                
                                 <div class="col-lg-12 col-xs-12">
                                                    <h4 style="background:#06568e;color:#FFFFFF; padding:10px 15px; font-size:16px; margin:10px 0; font-weight:bold;">
                                                        Government Order Details:
                                                    </h4>
                                </div>
                                </div>
                                 
                                
                                <div class="row mt-3"> 
                                <div class="col-lg-6 col-xs-12 ">
                                    <label>Department<span class="redtxt">*</span></label>
                                    <select name="department_id" id="department_id" class="form-control">
                                        <option value="">Select Department</option>
                                        <?php foreach($departments as $dp){ ?>
                                                            <option value="<?=$dp->department_id;?>"><?=$dp->department_name;?></option>
                                                            <?php } ?>
                                    </select>
                                </div>
                                <div class="col-lg-6 col-xs-12 ">
                                    <label>GO Number <span class="redtxt">*</span></label>
                                    <input type="text" required class="form-control" id="go_number" name="go_number" value="">
                                </div>
                                 <div class="col-lg-6 col-xs-12 ">
                                    <label>GO Name <span class="redtxt">*</span></label>
                                    <input type="text" required class="form-control" id="govt_order_name" name="govt_order_name" value="">
                                </div>
                                <div class="col-lg-6 col-xs-12 ">
                                    <label>GO Date<span class="redtxt">*</span></label>
                                    <input type="date" required class="form-control" name="go_date" id="go_date">
                                </div>

                                 <div class="col-lg-6 col-xs-12 ">
                                                        <label>Work Category Main<span class="text-red">*</span></label>
 <select class="form-control" name="work_type_main_cat_id" id="work_type_main_cat_id" required >
                                                            
                                                            <option value="">Select Main Category</option>
                               <?php  foreach($worktype as $cat) { ?>
                             
                                  
                                     <option value="<?=$cat->work_type_main_id?>" <?php echo set_select('work_type_main_cat_id',$cat->work_type_main_id, ( !empty($postdata['work_type_main_cat_id']) && $postdata['work_type_main_cat_id'] == $cat->work_type_main_id ? TRUE : FALSE )); ?>><?=$cat->work_type_main ?></option>
                               <?php  }  ?>
                                                        </select>
                                                        </div>
                                                               <div class="col-lg-6 col-xs-12 ">
                                    <label>Sub Work Category<span class="text-red">*</span>&nbsp<span class="text-xs text-green">Press Ctrl For multiple</span></label>
                                    <select class="form-control" name="work_type_sub_cat_id[]" id="work_type_sub_cat_id" multiple required>
                                        
                                       
                                       
                           
                                    </select>
                                </div>
                                <div class="col-lg-6 col-xs-12  mt-2">
                                    <label>GO Amount<span class="redtxt">*</span></label>
                                    <input type="number" required class="form-control" id="go_amount" name="go_amount" value="">

                                </div>
                                <div class="col-lg-6 col-xs-12  mt-2">
                                    <label>GO Revised Amount</label>
                                    <input type="number"  class="form-control" id="go_revised_amount" name="go_revised_amount" value="">

                                </div>
                                <div class="col-lg-6 col-xs-12  mt-2">
                                    <label>GO Total Amount</label>
                                    <input type="number"  class="form-control" id="go_final_amount" name="go_final_amount" value="">

                                </div>
                                 <div class="col-lg-6 col-xs-12  mt-2">
                                    <label>Upload GO<span class="redtxt">*</span></label>
                                    <input type="file" class="form-control" accept=".pdf" placeholder="Upload GO" required name="userfile">
                                     </div>
                                 
                        </div>
                        
                         <div class="col-lg-12 col-xs-12 mt-4">   
                                  <div class="row">
                                <button type="submit" name="submit" value="submit" class="btn btn-success">Submit GO</button>
                                </div></div>
                        </div>
                    </form>


                   
                
            </div>
    </section>
    <!-- /.content -->
 
  <!-- /.content-wrapper -->
   
 </div>
</div>
<!-- ./wrapper -->