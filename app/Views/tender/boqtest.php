    <?php echo view('common/sidebar'); ?>
     <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-5">
            <h1 class="m-0">Welcome to Tender Initiation</h1>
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
                               
       <form name="tender" id="tender" method="post" action="<?php echo base_url('submitTenderInitiation1'); ?>">
           <input type="text" name="bp" value="boq">
     <div class="col-md-12 col-xs-12 " id="uploadBBQ">
                                     <label>Sub Category<span class="text-red">*</span></label>
                                     <input type="file" id="file_upload" />
                                    <button type="button" onclick="upload()">Upload
                                    </button>	
                                    <br>
                                    <br>
                                    
                                    <div class="row input-group mb-3" id="display_excel_data">
                                    </div> 
                                    
    </div>
     <button type="submit" class="btn btn-success btn-lg" value="Add to Cart" ><i class="fas fa-shopping-cart"></i>&nbsp;&nbsp;&nbsp;ADD TO CART</button>
    </form>
    
            
                </div>
                
            </div>
             </div>
                
            </div>
    </section>