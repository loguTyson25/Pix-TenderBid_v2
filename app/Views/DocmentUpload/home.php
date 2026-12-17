
<?php echo view('common/sidebar'); ?>
 


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Award Document Upload</h1>
          </div><!-- /.col -->
          
          <div class="col-sm-6">
            <!--ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol-->
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <div class="row  justify-content-center ">
				<div class="col-sm-10">
					
						
						        
						           
						            <form id="form" action="/Docuploadfile" class="" method="post" enctype="multipart/form-data">
						                <input type="hidden" id="contractor_id" value="<?=$tenders[0]->contractor_id ?>">
						                <input type="hidden" id="tender_id" value="<?=$tenders[0]->tender_id ?>">
						                <input type="hidden" id="tender_ref_number" value="<?=$tenders[0]->tender_ref_number ?>">
						                <div class="card">
    						                <div class="card-body">
        						                <div class="row d-flex justify-content-center">
                                                    <div class="col-sm-6 col-md-6 col-xl-12 text-center">
                                                        <label class="text-left" for="txtFirstName">WorkOrder signed Doc</label>
                                                        <input type="file" id="imgworkorder" class="dropify"  data-original-title="" title=""><span class="errors imgworkorder-err" ></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row d-flex justify-content-center">
                                                    <div class="col-sm-12 col-md-12 col-xl-12 text-center">
                                                        <label class="text-right" for="txtFirstName">Negotiation signed Doc</label>
                                                        <input type="file" id="imgNegotiation" class="dropify"  data-original-title="" title=""><span class="errors imgNegotiation-err" ></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row d-flex justify-content-center">
                                                    <div class="col-sm-12 col-md-12 col-xl-12 text-center">
                                                        <label class="text-right" for="txtFirstName">Other Doc</label>
                                                        <input type="file" id="imgOther" class="dropify"  data-original-title="" title=""><span class="errors imgOther-err" ></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class=" text-end m-5">
                                            
                                            <button type="button" id="uploadDoc" class="btn btn-success mt-5">Upload document</button>
                                            <button id="btnReset" type="reset" class="btn btn-success d-none">Save</button>
                                
                                        </div>
                                    </form>
                                
                                
						
					</div>
				</div>
			</div>
    
    <!-- Control Sidebar -->
      <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
      </aside>
      <!-- /.control-sidebar -->
  </div>

<script src="<?php echo site_url(); ?>theme/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
<script type="text/javascript">
  $(document).ready(function(){
    
        $('#uploadDoc').click(async function(){
            btn_Loading($('#uploadDoc'));
            var formData = new FormData();
             let imgworkorder = $('#imgworkorder').val();
             if(imgworkorder!=""){
				// formData.append('blnCategoryLogo', true);
				    formData.append('imgworkorder', $('#imgworkorder')[0].files[0]);
			    }
             let imgNegotiation = $('#imgNegotiation').val();
              if(imgNegotiation!=""){
				// formData.append('blnCategoryLogo', true);
				    formData.append('imgNegotiation', $('#imgNegotiation')[0].files[0]);
			    }
             let imgOther = $('#imgOther').val();
             if(imgOther!=""){
				// formData.append('blnCategoryLogo', true);
				    formData.append('imgOther', $('#imgOther')[0].files[0]);
			    }
			    
             let contractor_id = $('#contractor_id').val();
             let tender_id = $('#tender_id').val();
             let tender_ref_number = $('#tender_ref_number').val();
        if(imgworkorder != '' || imgNegotiation !='' || imgOther !='')
        {
            
            formData.append('contractor_id',contractor_id);
            formData.append('tender_id',tender_id);
            formData.append('tender_ref_number',tender_ref_number);
            //  Swal.fire({
            //     title: 'Please Wait !',
            //     html: 'data uploading',// add html attribute if you want or remove
            //     allowOutsideClick: false,
            //     onBeforeOpen: () => {
            //         Swal.showLoading()
            //     },
            // });
            $.ajax({
                url:"<?php echo base_url('/Docuploadfile') ?>",
                method:"Post",
                data : formData,
                cache: false,
                processData: false,
                contentType: false,
                success:function(response)
                {
                    btn_reset($('#uploadDoc'));
                    let dataresponse = $.parseJSON(response);
                    console.log(dataresponse.status);
                    console.log(dataresponse.status);
                   if(dataresponse.status==true){
                    //   $('.dropify').dropify();
                    $(".dropify-clear").trigger("click");
                       Swal.fire({
                              icon: 'success',
                              title: 'Tender document upload.',
                              text: 'Tender document successfully uploaded..!',
                            })
                            //  swal("Success",dataresponse.message,"success");
                   }else{
                       if(dataresponse.status==false){
                           Swal.fire({
                              icon: 'error',
                              title: 'Tender document upload.',
                              text: 'Tender document upload Failed.',
                              
                            })
                       }
                   }
                   
                 }
            });
          }else{
              btn_reset($('#uploadDoc'));
              Swal.fire({
                              icon: 'error',
                              title: 'Tender document.',
                              text: 'must you select one document .',
                              
                            })
          }
       
      });
      
      const btn_Loading=async($this) =>{
            var loadingText = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Processing';
            if ($($this).html() !== loadingText) {
                $this.data('original-text', $($this).html());
                $this.html(loadingText);
            }
        }
        const btn_reset=async($this)=> {
            $('.waves-ripple').remove();
            $this.html($this.data('original-text'));
            $this.removeAttr('disabled');
        }
  });
  </script>
 