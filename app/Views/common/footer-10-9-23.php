<footer class="main-footer">
<div class="copyright">© Tamilnadu Adi Dravidar Housing &amp; Development Corporation. All rights Reserved.</div>
          <div class="btm-address">TAHDCO, #31, Cenotaph Road, Teynampet, Chennai - 600018.
            <br>
            <a href="mailto:tahdcoheadoffice@gmail.com">tahdcoheadoffice@gmail.com</a> | 
          <a href="#">91 44 24310221</a>
          </div>
          
            
          
          <div class="social-icons">
            <a href="https://www.facebook.com/profile.php?id=100068828005906" class="facebook" target="_blank"><i class="fab fa-facebook" aria-hidden="true"></i></a>
            <a href="https://twitter.com/tahdco" class="twitter" target="_blank"><i class="fab fa-twitter" aria-hidden="true"></i></a>
            <a href="#" class="google-plus"><i class="fab fa-google-plus" aria-hidden="true"></i></a>
            <a href="#" class="youtube-play"><i class="fab fa-youtube" aria-hidden="true"></i></a>
            <a href="#" class="linkedin"><i class="fab fa-linkedin" aria-hidden="true"></i></a>
            <a href="https://www.instagram.com/tahdco/?igshid=YmMyMTA2M2Y%3D" class="instagram" target="_blank"><i class="fab fa-instagram" aria-hidden="true"></i></a>
          </div>
          <div class="copyright">Developed by <a href="https://pixoustech.com/" target="_blank">Pixous Technologies</a></div>
</footer>

<aside class="control-sidebar control-sidebar-dark">

</aside>

</div>
<!-- jQuery -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo site_url(); ?>theme/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?php echo site_url(); ?>theme/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>


<!-- ChartJS -->
<script src="<?php echo site_url(); ?>theme/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="<?php echo site_url(); ?>theme/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<!--script src="<?php //echo site_url(); ?>theme/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="<?php //echo site_url(); ?>theme/plugins/jqvmap/maps/jquery.vmap.usa.js"></script-->
<!-- jQuery Knob Chart -->
<!--script src="<?php //echo site_url(); ?>theme/plugins/jquery-knob/jquery.knob.min.js"></script-->
<!-- daterangepicker -->
<script src="<?php echo site_url(); ?>theme/plugins/moment/moment.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?php echo site_url(); ?>theme/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="<?php echo site_url(); ?>theme/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?php echo site_url(); ?>theme/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo site_url(); ?>theme/dist/js/adminlte.js"></script>

<!-- AdminLTE for demo purposes -->
<script src="<?php echo site_url(); ?>theme/dist/js/jquery.validate.min.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<!--script src="<?php //echo site_url(); ?>theme/dist/js/pages/dashboard.js"></script-->
 
<!--Form wizard -->
<script src="<?php echo site_url(); ?>theme/dist/js/jquery.smartWizard.min.js" type="text/javascript"></script>
<script src="<?php echo site_url(); ?>theme/dist/js/demoFormWizard.js" type="text/javascript"></script>
<script src="<?php echo site_url(); ?>theme/dist/js/xlsx.min.js" type="text/javascript"></script>
<script src="<?php echo site_url(); ?>theme/plugins/toastr/toastr.min.js"></script>


<script src="<?php echo site_url(); ?>theme/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/datatables-buttons/js/buttons.print.min.js"></script>
 
<script src="<?php echo site_url(); ?>theme/plugins/jszip/jszip.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/pdfmake/vfs_fonts.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?php echo site_url(); ?>theme/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>


 




 
<script>
    /*$('#tender_announcement_date').change(function(){
      let tender_available_from_date = document.getElementById("tender_available_from_date");
        let tender_available_to_date = document.getElementById("tender_available_to_date");
       let tender_pre_bid_meeting_date = document.getElementById("tender_pre_bid_meeting_date");
       let tender_last_date_submission = document.getElementById("tender_last_date_submission");
       let tender_opening_date = document.getElementById("tender_opening_date");
       
       let tender_announcement_date = $("#tender_announcement_date").val();
       tender_available_from_date.min = tender_announcement_date;
       tender_available_to_date.min = tender_announcement_date;
       tender_pre_bid_meeting_date.min = tender_announcement_date;
       tender_last_date_submission.min = tender_announcement_date;
       tender_opening_date.min = tender_announcement_date;

    });

    $('#tender_available_from_date').change(function(){

       let tender_pre_bid_meeting_date = document.getElementById("tender_pre_bid_meeting_date");
       let tender_last_date_submission = document.getElementById("tender_last_date_submission");
       let tender_opening_date = document.getElementById("tender_opening_date");
       let tender_available_from_date = $("#tender_available_from_date").val();
       tender_available_to_date.min = tender_available_from_date;
       tender_pre_bid_meeting_date.min = tender_available_from_date;
       tender_last_date_submission.min = tender_available_from_date;
       tender_opening_date.min = tender_available_from_date;

    });*/

   /* $('#tender_available_to_date').change(function(){
       let tender_pre_bid_meeting_date = document.getElementById("tender_pre_bid_meeting_date");
       let tender_last_date_submission = document.getElementById("tender_last_date_submission");
       let tender_opening_date = document.getElementById("tender_opening_date");
       let tender_available_to_date = $("#tender_available_to_date").val();
       tender_pre_bid_meeting_date.min = tender_available_to_date;
       tender_last_date_submission.min = tender_available_to_date;
       tender_opening_date.min = tender_available_to_date;

    });*/


   /* $('#tender_pre_bid_meeting_date').change(function(){
       let tender_last_date_submission = document.getElementById("tender_last_date_submission");
       let tender_opening_date = document.getElementById("tender_opening_date");
       let tender_pre_bid_meeting_date = $("#tender_pre_bid_meeting_date").val();
       tender_last_date_submission.min = tender_pre_bid_meeting_date;
       tender_opening_date.min = tender_pre_bid_meeting_date;

    });


    $('#tender_last_date_submission').change(function(){
       let tender_opening_date = document.getElementById("tender_opening_date");
       let tender_last_date_submission = $("#tender_last_date_submission").val();
      tender_opening_date.min = tender_last_date_submission;
 });*/
 

    $(document).ready(function(){
              /*  var goform = document.getElementById('createGOFORM');
                if (goform != null) {
                var elements = document.getElementById("createGOFORM").elements;

          for (var i = 0, element; element = elements[i++];) {
              if (element.type === "datetime-local" && element.id != "go_date")
                
                  element.min = new Date().toISOString().slice(0,new Date().toISOString().lastIndexOf(":"));
          }*/
      //}
     // dateInput.min = new Date().toISOString().slice(0,new Date().toISOString().lastIndexOf(":"));

        $('input').attr('autocomplete', 'off');
        // $('#tender_announcement_date').datetimepicker();
        /*
      $("#tenderInitiateForm").attr('autocomplete', 'off');
    $('.datepicker').datepicker({
          timepicker:true,
          minDate: 0, maxDate: "+6M +10D",
         
        });
      var dateFormat = "mm/dd/yy",
      tender_announcement_date = $( "#tender_announcement_date" )
        .datepicker({
          timepicker:true,
          minDate: 0, maxDate: "+6M +10D"
        })
       /* .on( "change", function() {
          tender_available_to_date.datepicker( "option", "minDate", getDate( this )  );
        }),
        tender_available_to_date = $( "#tender_available_to_date" ).datepicker({
        timepicker:true,
        minDate: 0, maxDate: "+6M +10D"
      })
     /* .on( "change", function() {
        tender_announcement_date.datepicker( "option", "maxDate", getDate( this ) );
        tender_pre_bid_meeting_date.datepicker( "option", "minDate", getDate( this )  );
      }),
      tender_pre_bid_meeting_date = $( "#tender_pre_bid_meeting_date" ).datepicker({
        timepicker:true,
        minDate: 0, maxDate: "+6M +10D"
      })
    /*  .on( "change", function() {
        tender_announcement_date.datepicker( "option", "maxDate", getDate( this ) );
        tender_pre_bid_meeting_date.datepicker( "option", "maxDate", getDate( this )  );
        tender_last_date_submission.datepicker( "option", "minDate", getDate( this )  );
      }),
      tender_last_date_submission = $( "#tender_last_date_submission" ).datepicker({
        timepicker:true,
        minDate: 0, maxDate: "+6M +10D"
      })
    /*  .on( "change", function() {
        tender_opening_date.datepicker( "option", "minDate", getDate( this ) );
        tender_announcement_date.datepicker( "option", "maxDate", getDate( this ) );
        tender_pre_bid_meeting_date.datepicker( "option", "maxDate", getDate( this )  );
        tender_last_date_submission.datepicker( "option", "maxDate", getDate( this )  );
      }),
      tender_opening_date = $( "#tender_opening_date" ).datepicker({
        timepicker:true,
        minDate: 0, maxDate: "+6M +10D"
      });
 
      tender_financial_bid_opening_date = $( "#tender_financial_bid_opening_date" ).datepicker({
        timepicker:true,
        minDate: 0, maxDate: "+6M +10D"
      })

      tender_financial_bid_end_date = $( "#tender_financial_bid_end_date" ).datepicker({
        timepicker:true,
        minDate: 0, maxDate: "+6M +10D"
      })
*/
   /* function getDate( element ) {
      var date;
      try {
        date = $.datepicker.parseDate( dateFormat, element.value );
      } catch( error ) {
        date = null;
      }
 
      return date;
    }*/

/*
      $('.datepicker').datepicker({
    format: 'dd/mm/yyyy',
    minDate: 0, maxDate: "+6M +10D"
}).on('changeDate', function(e){
    
});*/

/*
$("#tender_announcement_date").datepicker({
        onSelect: function (date) {
          alert(date);
            $("#tender_available_to_date").datepicker({
                'maxDate': date
                //'minDate' : date
            });
        }
    });

*/

      $('body').Layout('fixLayoutHeight')
     // setTimeout(initFix,0);
      $(".count").each(function () {
  $(this)
    .prop("Counter", 0)
    .animate(
      {
        Counter: $(this).text(),
      },
      {
        duration: 2000,
        easing: "swing",
        step: function (now) {
          now = Number(Math.ceil(now)).toLocaleString('en');
                                $(this).text(now);
        },
      }
    );
});

$("#createGOFORM").validate({
        ignore: [],
        // any other options and/or rules
    });
    $("#userRegister").validate();
        $("#tenderInitiateForm").validate();
         $("#tenderdateEditForm").validate({
    errorElement: 'div'
   
});
        
           $("#contractorCreationForm").validate();

        


    $('#workorder').DataTable({
        lengthMenu: [
            [500,1000,1500, -1],
            [500,1000,1500,'All']
        ],
            "buttons": ["pdf"],
         
            searching: false, paging: false, info: false,"ordering": false
      }).buttons().container().appendTo('#workorder_wrapper .col-md-6:eq(0)');

      $('#negotiation').DataTable({
          lengthMenu: [
            [500,1000,1500, -1],
            [500,1000,1500,'All']
        ],
            "buttons": ["pdf"],
         
            searching: false, paging: false, info: false,"ordering": false
      }).buttons().container().appendTo('#negotiation_wrapper .col-md-6:eq(0)');

      
        
          $('.datatables').DataTable({
              lengthMenu: [
            [1,1000,1500, -1],
            [1,1000,1500,'All']
        ],
        });
          
            $('#usersList').DataTable({
       
        lengthMenu: [
            [500,1000,1500, -1],
            [500,1000,1500,'All']
        ],
          "buttons": ["excel"],
          "order": [[0, 'asc']],
        "responsive": true, "lengthChange": true, "autoWidth": true,
     
    }).buttons().container().appendTo('#usersList_wrapper .col-md-6:eq(0)');
    
    $('#tendersListByGO').DataTable({
       
        lengthMenu: [
            [500,1000,1500, -1],
            [500,1000,1500,'All']
        ],
          "buttons": ["excel"],
          "order": [[0, 'asc']],
        "responsive": true, "lengthChange": true, "autoWidth": true,
     
    }).buttons().container().appendTo('#usersList_wrapper .col-md-6:eq(0)');
    
        //   $('#tendersListByGO').DataTable({
        //       lengthMenu: [
        //     [500,1000,1500, -1],
        //     [500,1000,1500,'All']
        // ],
        // )};
         $('#appliedTenders').DataTable({
        
        lengthMenu: [
            [500,1000,1500, -1],
            [500,1000,1500,'All']
        ],
          "order": [[4, 'asc']],
        "responsive": true, "lengthChange": true, "autoWidth": true,
     
    }).buttons().container().appendTo('#appliedTenders_wrapper .col-md-6:eq(0)');
              $('#publishedTenders').DataTable({
         "buttons": ["excel"],
        lengthMenu: [
            [500,1000,1500, -1],
            [500,1000,1500,'All']
        ],
          "order": [[2, 'desc']],
        "responsive": true, "lengthChange": true, "autoWidth": true,
     
    }).buttons().container().appendTo('#publishedTenders_wrapper .col-md-6:eq(0)');
    
         $('#tendersDatechange').DataTable({
         "buttons": ["excel"],
        lengthMenu: [
            [500,1000,1500, -1],
            [500,1000,1500,'All']
        ],
         // "order": [[2, 'desc']],
        "responsive": true, "lengthChange": true, "autoWidth": true,
     
    }).buttons().container().appendTo('#tendersDatechange_wrapper .col-md-6:eq(0)');
    
        $('#openTendersList').DataTable({
         "buttons": ["excel"],
        lengthMenu: [
            [500,1000,1500, -1],
            [500,1000,1500,'All']
        ],
          "order": [[2, 'asc']],
        "responsive": true, "lengthChange": true, "autoWidth": true,
     
    }).buttons().container().appendTo('#openTendersList_wrapper .col-md-6:eq(0)');
    
    
    $("#contractorHome").DataTable({
        lengthMenu: [
            [500,1000,1500, -1],
            [500,1000,1500,'All']
        ],
       "order": [[7, 'desc']],
      "responsive": false, "lengthChange": true, "autoWidth": false,
      "buttons": ["excel"]
    }).buttons().container().appendTo('#contractorHome_wrapper .col-md-6:eq(0)');
    // $("#awardConfirmation").DataTable({
    //     lengthMenu: [
    //         [500,1000,1500, -1],
    //         [500,1000,1500,'All']
    //     ],
    //   "order": [[1, 'desc']],
    //   "responsive": false, "lengthChange": true, "autoWidth": false,
    //   "buttons": ["excel"]
    // }).buttons().container().appendTo('#contractorHome_wrapper .col-md-6:eq(0)');
    
    
    
     $('#assignedTenders2').DataTable({
         lengthMenu: [
            [500,1000,1500, -1],
            [500,1000,1500,'All']
        ],
        order: [[2, 'asc']],
    });
   
   
    
     $('#prebidMeetingdt').DataTable({
         lengthMenu: [
            [500,1000,1500, -1],
            [500,1000,1500,'All']
        ],
        order: [[2, 'asc']],
    });
    
    
   /* $("#contractorHome").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');*/
           
      $('#listGo').DataTable({
          
          lengthMenu: [
            [500,1000,1500, -1],
            [500,1000,1500,'All']
        ],
            "buttons": ["excel"],
           "responsive": true, "lengthChange": true, "autoWidth": true,
         order: [[2, 'desc']]
      }).buttons().container().appendTo('#listGo_wrapper .col-md-6:eq(0)');
        
    /*  $('#contractorHome').DataTable({
        order: [[8, 'desc']],
    });*/
   
       
    
    // $( ".initiateTender" ).click(function( event ) {
    //     // $("#asd_demand_draft_div").show();
    //     var departmentID = $(this).data("deptid");
    //     var goID = $(this).data("gid");
    //     console.log(departmentID);
    //     console.log(goID);
    //     //return false;

    //     if(departmentID != '' && goID !="")
    //     {
    //         var postForm = { //Fetch form data
    //             'department_id'     : departmentID,
    //             'tender_govt_id' : goID
    //         };
    //         $.ajax({
    //             url:"<?php echo base_url('/initiateFromGO') ?>",
    //             method:"post",
    //             data : postForm,
    //             success:function(data1)
    //             {
    //              // console.log(data1);
    //              window.location.href = '<?php echo base_url('/tender/create') ?>';
                
    //              }
    //         });
    //   }
         

    //  });
     $( "#asdaymentMethodDD" ).click(function( event ) {
        // $("#asd_demand_draft_div").show();
         $("#asd_demand_draft_div").show();
         $("input.ddasd").prop('required',true);
         $("#asdPaymentMode").val('dd');
         updatepaymentreference();

     });
     
      $( "#emdPaymentMethodDD" ).click(function( event ) {
        // $("#asd_demand_draft_div").show();
         $("#emd_demand_draft_div").show();
          $("input.ddemd").prop('required',true);
          $("#emdPaymentMode").val('dd');
          updatepaymentreference();
     });
     
     
     $( "#emdPaymentMethodOnline" ).click(function( event ) {
        // $("#asd_demand_draft_div").show();
         $("#emd_demand_draft_div").hide();
         $("input.ddemd").prop('required',false);
         $("#emdPaymentMode").val('online');
         updatepaymentreference();

     });
     
      $( "#asdaymentMethodOnline" ).click(function( event ) {
        // $("#asd_demand_draft_div").show();
         $("#asd_demand_draft_div").hide();
          $("input.ddasd").prop('required',false);
          $("#asdPaymentMode").val('online');
          updatepaymentreference();
     });
             
             $( "#create_submit" ).submit(function( event ) {
            alert( "Handler for .submit() called." );
            event.preventDefault();


          });
          $("#dynamicBOQ").hide();

    $('#contractor_division').change(function(){

        var divsion_id = $('#contractor_division').val();

       

        if(divsion_id != '')
        {
            $('#contractor_district').attr("disabled",false);
            $.ajax({
                url:"<?php echo base_url('/getDistrict') ?>/"+divsion_id,
                method:"GET",
                dataType:"JSON",
                success:function(data)
                {
                    console.log(data);
                    var html = '<option value="">Select District</option>';

                    for(var count = 0; count < data.length; count++)
                    {

                        html += '<option value="'+data[count].district_id+'">'+data[count].district_name+'</option>';

                    }

                    $('#contractor_district').html(html);
                }
            });
        }
        else
        {
            $('#contractor_district').val('');
        }
        
    });
    
    $('#go_revised_amount,#go_amount').change(function(){
        var go  = $('#go_amount').val();
        var gora = $('#go_revised_amount').val();
        var gofa = Number(go) + Number(gora);
    $('#go_final_amount').val(Math.round(gofa));
    });

    $('.gototal').keyup(function(){
        var go  = $('#go_amount').val();
        var gora = $('#go_revised_amount').val();
        var gofa = Number(go) + Number(gora);
    $('#go_final_amount').val(Math.round(gofa));
    });
    
    
     $('#contractor_company_division').change(function(){

        var divsion_id = $('#contractor_company_division').val();

       

        if(divsion_id != '')
        {
            $('#contractor_company_district').attr("disabled",false);
            $.ajax({
                url:"<?php echo base_url('/getDistrict') ?>/"+divsion_id,
                method:"GET",
                dataType:"JSON",
                success:function(data)
                {
                    console.log(data);
                    var html = '<option value="">Select District</option>';

                    for(var count = 0; count < data.length; count++)
                    {

                        html += '<option value="'+data[count].district_id+'">'+data[count].district_name+'</option>';

                    }

                    // $('#contractor_company_district').html(html);
                    // $('#contractor_company_district_dublicat').html(html);
                }
            });
        }
        else
        {
            $('#contractor_company_district').val('');
        }
        
    });
    
    
     $('#contract_division').change(function(){

        var divsion_id = $('#contract_division').val();

       

        if(divsion_id != '')
        {
            $.ajax({
                url:"<?php echo base_url('/getDistrict') ?>/"+divsion_id,
                method:"GET",
                dataType:"JSON",
                success:function(data)
                {
                    console.log(data);
                    var html = '<option value="">Select District</option>';

                    for(var count = 0; count < data.length; count++)
                    {

                        html += '<option value="'+data[count].district_id+'">'+data[count].district_name+'</option>';

                    }

                    $('#contract_district').html(html);
                }
            });
        }
        else
        {
            $('#contract_district').val('');
        }
        
    });
    
    
    
    
         $('#tender_division').change(function(){

        var divsion_id = $('#tender_division').val();

       

        if(divsion_id != '')
        {
            $.ajax({
                url:"<?php echo base_url('/getDistrict') ?>/"+divsion_id,
                method:"GET",
                dataType:"JSON",
                success:function(data)
                {
                    console.log(data);
                    var html = '<option value="">Select District</option>';

                    for(var count = 0; count < data.length; count++)
                    {

                        html += '<option value="'+data[count].district_id+'">'+data[count].district_name+'</option>';

                    }

                    $('#tender_district').html(html);
                }
            });
        }
        else
        {
            $('#tender_district').val('');
        }
        
    });
    
    
    
         $('#department_id').change(function(){

        var department_id = $('#department_id').val();

       

        if(department_id != '')
        {
            $.ajax({
                url:"<?php echo base_url('/getGObyDepartment') ?>/"+department_id,
                method:"GET",
                dataType:"JSON",
                success:function(data)
                {
                    console.log(data);
                    var html = '<option value="">Select GO</option>';

                    for(var count = 0; count < data.length; count++)
                    {

                        html += '<option value="'+data[count].govt_order_id+'">'+data[count].go_number+'</option>';

                    }

                    $('#tender_govt_id').html(html);
                }
            });
        }
        else
        {
            $('#tender_govt_id').val('');
        }
        
    });
    
    
    $('.fa-calendar').click(function(e){
    
      alert('test');
     
    });
    $('#tender_govt_id').change(function(){

        var tender_govt_id = $('#tender_govt_id').val();

       

        if(tender_govt_id != '')
        {
            $.ajax({
                url:"<?php echo base_url('/getGOdetails') ?>/"+tender_govt_id,
                method:"GET",
                success:function(data)
                {
                    //console.log(data);
                  

                    $('#goDetails').html(data);
                }
            });

            $.ajax({
                url:"<?php echo base_url('/getGODates') ?>/"+tender_govt_id,
                method:"GET",
                success:function(data1)
                {
                  if(data1){
                    var j = JSON.parse(data1);
                    console.log(j); 
                    if(j.tender_announcement_date){
                      $("#tender_announcement_date").val(j.tender_announcement_date);
                      let tender_announcement_date = document.getElementById("tender_announcement_date");
                      tender_announcement_date.min = j.tender_announcement_date;
                   
                    }
                   
                    if(j.tender_available_from_date){
                      $("#tender_available_from_date").val(j.tender_available_from_date);

                      let tender_available_from_date = document.getElementById("tender_available_from_date");
                      tender_available_from_date.min = j.tender_announcement_date;
                   
                    }
                    if(j.tender_available_to_date){

                      $("#tender_available_to_date").val(j.tender_available_to_date);

                      let tender_available_to_date = document.getElementById("tender_available_to_date");
                      tender_available_to_date.min = j.tender_available_from_date;

                   
                    }
                    if(j.tender_pre_bid_meeting_date){
                      $("#tender_pre_bid_meeting_date").val(j.tender_pre_bid_meeting_date);

 
               let tender_pre_bid_meeting_date = document.getElementById("tender_pre_bid_meeting_date");
                tender_pre_bid_meeting_date.min = j.tender_available_from_date;
        


                    
                    }
                    if(j.tender_last_date_submission){
                      $("#tender_last_date_submission").val(j.tender_last_date_submission);
                      let tender_last_date_submission = document.getElementById("tender_last_date_submission");
                      tender_last_date_submission.min = j.tender_pre_bid_meeting_date;

                      
                   
                    }

                    if(j.tender_opening_date){
                      $("#tender_opening_date").val(j.tender_opening_date);
                      let tender_opening_date = document.getElementById("tender_opening_date");
                      tender_opening_date.min = j.tender_last_date_submission;

                     
                     
                    }

                    if(j.tender_pre_bid_meeting_invite_link){
                      $("#tender_pre_bid_meeting_invite_link").val(j.tender_pre_bid_meeting_invite_link);
                   
                    }
                    
                  }
                  

                  
                }
            });
        }
        else
        {
            $('#goDetails').html('');
        }
        
    });
    
    
     $('#work_type_main_cat_id').change(function(){

        var work_type_main_cat_id = $('#work_type_main_cat_id').val();

       

        if(work_type_main_cat_id != '')
        {
            $.ajax({
                url:"<?php echo base_url('/getsubCatWork') ?>/"+work_type_main_cat_id,
                method:"GET",
                dataType:"JSON",
                success:function(data)
                {
                   // console.log(data);
                    var html = '<option value="">Select Sub Category</option>';

                    for(var count = 0; count < data.length; count++)
                    {

                        html += '<option value="'+data[count].work_type_id+'">'+data[count].work_type_sub+'</option>';

                    }

                    $('#work_type_sub_cat_id').html(html);
                   
                }
            });
        }
        else
        {
            $('#work_type_sub_cat_id').val('');
          
        }
        
    });
    /* $('#work_type_sub_cat_id').change(function(){
           var work_type_sub_cat_id = $('#work_type_sub_cat_id').val();
           if(work_type_sub_cat_id){
           //$("#dynamicBOQ").show();
           $("#uploadBBQ").show();
               
           }else{
                $("#uploadBBQ").hide();
           // $("#dynamicBOQ").hide();
               
           }
      });*/
      
      $('#tender_bid_type').change(function(){
           var tender_bid_type = $('#tender_bid_type').val();
          
           if(tender_bid_type==2){
            $("#tender_financial_bid_opening_date_div").show();
           
              $("#tender_technical_bid_opening_date_div").show();
              
               $("#tender_opening_date_div").hide();
           }else{
              $("#tender_financial_bid_opening_date_div").hide();
              $("#tender_technical_bid_opening_date_div").hide();
                 $("#tender_opening_date_div").show();
           }
      });
   
  
    // BOQ based bid type change 
    $("#tender_boq_amount").on("keyup change", function(e) {
        var boqAmount = $("#tender_boq_amount").val();
        let tender_opening_date = $('#tender_opening_date').val();
        if(boqAmount>=20000000){
        
           // alert('Two cover');
           $("select#tender_bid_type").val(2);
             $('#tender input[name=tender_bid_type]')
        .attr("disabled", true);
        
            $("#tender_financial_bid_opening_date_div").show();
            $("#tender_financial_bid_opening_date").val(tender_opening_date);
            $("#tender_financial_bid_end_date").prop('min',tender_opening_date);
              $("#tender_technical_bid_opening_date_div").show();
              $("#tender_financial_bid_opening_date_div,#tender_technical_bid_opening_date_div").removeClass("d-none"); 
               $("#tender_opening_date_div").addClass("d-none"); 
               $("#tender_opening_date_div").hide();
             // $("#tender_financial_bid_opening_date").val('');
             
        }else{
             $("select#tender_bid_type").val(1);
             $("#tender_financial_bid_opening_date").val('');
             $("#tender_financial_bid_opening_date_div").hide();
              $("#tender_technical_bid_opening_date_div").hide();
               $("#tender_opening_date_div").show();
               $("#tender_opening_date_div").removeClass("d-none"); 
              
              
        }
  
});


        // BOQ based EMD calculation
    $("#tender_boq_amount").change(function(){
        var boqAmount = $("#tender_boq_amount").val();
        var emd = 0;
        var tempamout = 0;
        if(boqAmount>=2000000){
            
            tempamout = boqAmount - 2000000;
            emd = parseFloat(percentage(1, 2000000)) + parseFloat(percentage(0.5, tempamout)) ;
           $("#tender_emd").val(Math.round(emd));
              
        }else{
           emd = parseFloat(percentage(1, boqAmount)) ;
           $("#tender_emd").val(Math.round(emd));
            
        }
  
});
    
    
    
     $('#contractor_community').change(function(){

        var community_id = $('#contractor_community').val();

       

        if(community_id != '')
        {
            $('#contractor_caste').attr("disabled",false);
            
            $.ajax({
                url:"<?php echo base_url('/getCaste') ?>/"+community_id,
                method:"GET",
                dataType:"JSON",
                success:function(data)
                {
                    console.log(data);
                    var html = '<option value="">Select Caste</option>';

                    for(var count = 0; count < data.length; count++)
                    {

                        html += '<option value="'+data[count].caste_id+'">'+data[count].caste_name+'</option>';

                    }

                    $('#contractor_caste').html(html);
                }
            });
        }
        else
        {
            $('#contractor_caste').val('');
        }
        
    });
    
    $("#checkAll").click(function(){
    $('input:checkbox').not(this).prop('checked', this.checked);
});
    
      $('#contractor_category').change(function(){

        var contractor_category = $('#contractor_category').val();

       

        if(contractor_category != '')
        {
            $('#contractor_class').attr("disabled",false);
            $.ajax({
                url:"<?php echo base_url('/getClassByCategory') ?>/"+contractor_category,
                method:"GET",
                dataType:"JSON",
                success:function(data)
                {
                    console.log(data);
                    var html = '<option value="">Select Class</option>';

                    for(var count = 0; count < data.length; count++)
                    {

                        html += '<option value="'+data[count].class_id+'">'+data[count].class_name+'('+data[count].class_cost+')</option>';

                    }

                    $('#contractor_class').html(html);
                }
            });
        }
        else
        {
            $('#contractor_class').val('');
        }
        
    });
    
    // calculate percentenage for contractor total amount 
     
     $('#contractor_quote_percentage').change(function(){
          var contractor_quote_percentage = $('#contractor_quote_percentage').val();
           
            const boq_amount = $('#boq_amount').val();
           
            let m5 = -5;
            let m15 = -15;
            let m16 = -16;
            let m26 = -26;
            const finalAmount = parseFloat(boq_amount) + parseFloat(percentage(contractor_quote_percentage, boq_amount));
   
           $('#contractor_tender_quote_final_amount').val(Math.round(finalAmount));  
            $('#finalamountinwords').text(price_in_words(Math.round(finalAmount))); 
             $('#final_inwords1').text(price_in_words(Math.round(finalAmount))); 
            
             // ASD calculation
            
              /*$.ajax({
                url:"",
                method:"POST",
                dataType:"JSON",
                success:function(data)
                {
                    console.log(data);
                     
                }
            });*/
          
              
            
            
            
     });
      
     
     
     
     $('#contractor_tender_quote_final_amount').change(function(){
    
          var contractor_quote_percentage = $('#contractor_quote_percentage').val();
           
            const boq_amount = $('#boq_amount').val();
           
           /* let m5 = -5;
            let m15 = -15;
            let m16 = -16;
            let m26 = -26;
            const finalAmount = parseFloat(boq_amount) + parseFloat(percentage(contractor_quote_percentage, boq_amount));
   
           $('#contractor_tender_quote_final_amount').val(finalAmount);  
            $('#finalamountinwords').text(price_in_words(finalAmount)); */
            
$.ajax({ 
  type: "POST", 
  url: '<?php echo base_url('/calculateASD') ?>',
  data:  { quotePercentage: contractor_quote_percentage, boqAmount : boq_amount},  
  success:function(returnedData)
                {
                  $("#security_deposit_amount").val(Math.round(returnedData));
        $("#asdAmountDD").val(Math.round(returnedData));
        $("#asd_inwords1").text(price_in_words(Math.round(returnedData)));
        
                     
                }
});
          
              
            
            
            
     });
     
     
      $('#contractor_quote_percentage').change(function(){
    
          var contractor_quote_percentage = $('#contractor_quote_percentage').val();
           
            const boq_amount = $('#boq_amount').val();
           
           /* let m5 = -5;
            let m15 = -15;
            let m16 = -16;
            let m26 = -26;
            const finalAmount = parseFloat(boq_amount) + parseFloat(percentage(contractor_quote_percentage, boq_amount));
   
           $('#contractor_tender_quote_final_amount').val(finalAmount);  
            $('#finalamountinwords').text(price_in_words(finalAmount)); */
            
$.ajax({ 
  type: "POST", 
  url: '<?php echo base_url('/calculateASD') ?>',
  data:  { quotePercentage: contractor_quote_percentage, boqAmount : boq_amount},  
  success:function(returnedData)
                {
                  $("#security_deposit_amount").val(Math.round(returnedData));
        $("#asdAmountDD").val(Math.round(returnedData));
        $("#asd_inwords1").text(price_in_words(Math.round(returnedData)));
        
                     
                }
});
          
              
            
            
            
     });
     
     /* view and apply - From contractor */
     

      /* view and apply - From contractor */
     
     
     /* open session tender */
      $('#btnOpenSession').click(function(event){
          if(confirm('Are you sure to open the tender session')){
            //$("#triggerModelOpen").trigger('click');
           // $('#modal-default').modal('show');
           sendOTP();
           event.preventDefault();
           return false;

        var tenderId = $(this).data("id");

  

        if(tenderId != '')
        {
           /* $.ajax({
                url:"<?php //echo base_url('/ajaxOpenSession') ?>/"+tenderId,
                method:"GET",
               dataType : 'html',
                success:function(data)
                {
                    
                    location.reload(true);
                 // console.log(data);


                   // $('#listBidders').html(data);
                }
            });*/
        }
        else
        {
            $('#listBidders').val('');
        } 
          }
        
    });
    
    
    /* ajax close tender session */
       $('#btnCloseSession').click(function(){
          if(confirm('Are you sure to close the tender session')){

        var tenderId = $(this).data("id");
         if(tenderId != '')
        {
            $.ajax({
                url:"<?php echo base_url('/ajaxCloseSession') ?>/"+tenderId,
                method:"GET",
               dataType : 'html',
                success:function(data)
                {
                    
                    location.reload(true);
                 // console.log(data);


                   // $('#listBidders').html(data);
                }
            });
        }
        
          }
        
    });
    
    
    
    /* show hide sections tender session process */
    
    
       /*
.tenderSections




*/
 

$("#tendersPublish").click(function(event){
    //http://etender.pixoustech.com/viewTendersByGO/
     
     var pubLength = $('input[name="tenderIds[]"]:checked').length;
     
 if(pubLength>0){
  $("#otpmessage").text("You will get popup to enter OTP");
  sendOTP();
  event.preventDefault();
     //return true;
    // return false;
   
 }else{  alert("Select Tenders to publish");
     return false;}
});

$(window).keydown(function(event){
    if(event.keyCode == 13) {
      event.preventDefault();
      return false;
    }
  });
$('form input').keydown(function (e) {
    if (e.keyCode == 13) {
        e.preventDefault();
        return false;
    }
});
$('input.numberClassinput').keypress(function (evt) {
    //evt.preventDefault();
});
$('input.numberClassinput1').keypress(function (evt) {
    evt.preventDefault();
});
$('.numbers').keyup(function () {
   this.value = this.value.replace(/[^0-9\.]-/g,'');
})
/* work type numbers count */

$('input.countnumbers').change(function (e) {
  var sum = 0;
  $('input.countnumbers').each(function(){
    
    sum += Number(this.value);  
    
   
});
console.log(sum);
if(sum){
  $("#worktypcount").removeClass('error');
  $("#worktypcount").val(1);
}else{
  $("#worktypcount").addClass('error');
  $("#worktypcount").val(' ');
  
}
});

/*$("#tenderInitiateForm").on("submit", function(){
    $("#pageloader").fadeIn();
  });//submit*/



 $('.negotiateBtn').click(function(){
         if(confirm("Are you sure to negotiate?")){
               var id1 = $(this).data("id");
         // $('#technical_documents_'+ id1).removeClass("d-none");
          $('.colnegotiate_'+id1).removeClass("d-none");
          $('#negotiateSubmitBtn_'+id1).removeClass("d-none");
          $('#negotiateCancelBtn_'+id1).removeClass("d-none");
          $('#negotiateBtn_'+id1).addClass("d-none");
         }
         
         
     });

     $('.negotiateCancelBtn').click(function(){
         if(confirm("Are you sure to Cancel?")){
               var id1 = $(this).data("id");
         // $('#technical_documents_'+ id1).removeClass("d-none");
          $('.colnegotiate_'+id1).addClass("d-none");
          $('#negotiateSubmitBtn_'+id1).addClass("d-none");
          $('#negotiateCancelBtn_'+id1).addClass("d-none");
          $('#negotiateBtn_'+id1).removeClass("d-none");
         }
         
         
     });
     
     $('.technical_documents_btn').click(function(){
         var id1 = $(this).data("id");
          $('#technical_documents_'+ id1).removeClass("d-none");
         
         
     });
     
      $('.proceedtofinal_btn').click(function(){
         var id1 = $(this).data("id");
          
          $('#proceedtofinal_'+ id1).removeClass("d-none");
         
     });
     
      $('.financialbid_btn').click(function(){
         var id1 = $(this).data("id");
          $('#financialbid_'+ id1).removeClass("d-none");
         
     });
       
    
    /* EOF show hide sections*/
    
    
    
    /* BOF steps save ajax json method */
     // https://dcodemania.com/post/crud-app-codeigniter-bootstrap-jquery-ajax
  
    /* BOF step1 - techincal documents info for bidders*/
 $("input[type='checkbox']").each(function(){
  $(this).click(function(){
    var c = $(this).data("id");
     var c1 = $(this).attr('name');
    var c2 = c1.replace("checkbox", "rating");
    
    
 
    if($(this).is(":checked")){
     // alert(c2);
     $( ".rating" ).blur();
     $("#"+c2).attr("disabled",false);
    }else{
          $( ".rating" ).blur();
         $("#"+c2).val(0);
       $("#"+c2).attr("disabled",true);
    }
  })
})


  
  $(".add_technical_docs_form").submit(function(e) {
      
         e.preventDefault();
        var formid = $(this).data("contractorid");
        var formData = new FormData(this);
       //alert(formid); return false;
        if($('#add_technical_docs_form_'+formid+' input:checked').length > 0){
            if($('#average_rating_'+formid).val() > 0){
            
          $.ajax({
            url: '<?=base_url('/ajaxPostTechnicaldocumentsinfo') ?>',
            method: 'post',
            data: formData,
            contentType: false,
            cache: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
             
               $(document).Toasts('create', {
        class: 'bg-success',
        title: 'Notification',
        subtitle: '',
        body: 'Technical document details added/updated successfully'
      });
        // location.reload();
$('#publishFinancials_'+formid).prop("disabled",false);
      
              
            }
          });
            }else{
               alert('Average should be greater than zero');  
            }
  }else{
     alert('Verify atleast one document');
      return false;
  }
       
      });
     /* EOF step1 - techincal documents info for bidders*/  
     
     
     
      /* BOF step2 - Proceed to Financials for bidders*/
  
  $(".add_proceed_to_financials_form").submit(function(e) {
         e.preventDefault();
        var formData = new FormData(this);
        console.log(formData);
        var formid = $(this).data("contractorID");
            $("#add_proceed_to_financial_btn_"+formid).text("Progress...");
          $.ajax({
            url: '<?=base_url('/ajaxPostProceedFinancials') ?>',
            method: 'post',
            data: formData,
            contentType: false,
            cache: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
               
               $(document).Toasts('create', {
        class: 'bg-success',
        title: 'Notification',
        subtitle: '',
        body: 'Verfication details added/updated successfully'
      });
                 location.reload();
 
            }
          });
       
      });
     /* EOF step2 - Proceed to Financials for bidders*/
     
    /* BOF step3 - Financial bid */  
    // boq items form
    $(".add_financial_bid_boq_form").submit(function(e) {
         e.preventDefault();
        var formData = new FormData(this);
        var formid = $(this).data("contractorid");
        
        if(confirm('Are you sure to Submit the BOQ negotiation')){
          $('#negotiateSubmitBtn_'+formid).addClass("disabled");
          $('#negotiateCancelBtn_'+formid).addClass("disabled");
            $.ajax({
              url: '<?=base_url('/ajaxPostFinancialBidBOQ') ?>',
              method: 'post',
              data: formData,
              contentType: false,
              //cache: false,
              processData: false,
              dataType: 'json',
              success: function(response) {
            // console.log(response);
            //location.reload();
  
            $('#negotiateSubmitBtn_'+formid).addClass("d-none");
          $('#negotiateCancelBtn_'+formid).addClass("d-none");
          $('#negotiateBtn_'+formid).removeClass("d-none");
          $('#negotiateBtn_'+formid).text("Negotiated");
          $('#negotiateBtn_'+formid).addClass("disabled");
              }
            });
          }

     });
    // negotiation form
      $(".add_financial_bid_form").submit(function(e) {
         e.preventDefault();
        var formData = new FormData(this);
       
        var formid = $(this).data("contractorid");
        if(confirm('Are you sure to confirm the negotiation')){
            
          $.ajax({
            url: '<?=base_url('/ajaxPostFinancialBid') ?>',
            method: 'post',
            data: formData,
            contentType: false,
            //cache: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
             //  ("#publishFinancials_"+formid).prop("disabled",false);
               /*$(document).Toasts('create', {
        class: 'bg-success',
        title: 'Notification',
        subtitle: '',
        body: 'Financial details added/updated successfully'
      }); */
         location.reload();
//console.log(response);

              
            }
          });
        }
       
      });
     /* EOF step3 - Financial bid */
      
    /* award tender */
    
      $('.awardTender').click(function() {
          
          if(confirm('Are you sure to award the tender to this contractor')){
             var cid = $(this).data("contractorid");
                 var tenderid = $(this).data("tenderid");
                 if(cid != "" && tenderid != ""){
                  
                     $.ajax({
            url: '<?=base_url('/ajaxawardTender') ?>',
            method: 'post',
             data: {"tenderID" : tenderid , "contractorID" : cid},
            
            success: function(response) {
      
               $(document).Toasts('create', {
        class: 'bg-success',
        title: 'Notification',
        subtitle: '',
        body: 'Tender Awarded successfully'
      }); 
              location.reload();   
            }
          });
                 
                     
                 }
          }
     });
     
    /* EOD steps */
    
    
   /* $('.toastsDefaultSuccess').click(function() {
      $(document).Toasts('create', {
        class: 'bg-success',
        title: 'Notification',
        subtitle: 'Subtitle',
        body: 'Technical document details added/updated successfully'
      })
    });*/
    
    
     $('.publishFinancials').click(function() {
             var cid = $(this).data("contractorid");
                 var tenderid = $(this).data("tenderid");
                 if(cid != "" && tenderid != ""){
                  
                     $.ajax({
            url: '<?=base_url('/ajaxPostTechnicaldocumentsinfoPublish') ?>',
            method: 'post',
             data: {"tenderID" : tenderid , "contractorID" : cid},
            
            success: function(response) {
         console.log(response);
               $("#publishFinancials_"+cid).prop("disabled", true);
               $(document).Toasts('create', {
        class: 'bg-success',
        title: 'Notification',
        subtitle: '',
        body: 'Technical document details published successfully'
      }); 
              location.reload();   
            }
          });
                 
                     
                 }
         
     });
     
     
      $('.publishProceedFinancials').click(function() {
             var cid = $(this).data("contractorid");
                 var tenderid = $(this).data("tenderid");
                 if(cid != "" && tenderid != ""){
                  
                     $.ajax({
            url: '<?=base_url('/ajaxPostProceedFinancialsPublish') ?>',
            method: 'post',
             data: {"tenderID" : tenderid , "contractorID" : cid},
            
            success: function(response) {
        // console.log(response);
               //$("#publishFinancials_"+cid).prop("disabled", true);
               $(document).Toasts('create', {
        class: 'bg-success',
        title: 'Notification',
        subtitle: '',
        body: 'E-sign details Verified successfully'
      }); 
      
      location.reload();
              
            }
          });
                 
                     
                 }
         
     });
     
     
    $('.proceedTofinancials').click(function() {
      var cid = $(this).data("contractorid");
      $('#technical_documents_'+ cid).collapse('hide');
     $("#proceedtofinal_"+cid).removeClass("d-none");
    }); 
  
    var total = 0;
    var ena
  $('.rating').on('change', function (e) {
    //  alert('test');
     var i=0;  
    var sum = 0;
   var id = $(this).data("id");
    $('.rating1_'+id).each(function() {
     
       // i++;
       if($(this).val()!="" && $(this).val()!=0){
         i++;  
        sum += Number($(this).val());
       }
    
    });

    // here, you have your sum
  
    // ena = $('input[type="number"]:not(:disabled)').length
// alert(i);
   // $("#average_rating_"+id).val(Number(sum/Number(i)));
    $("#average_rating_"+id).val(Number(sum));
});
    
   
    
     
      
$( ".accordionDiv" ).on( 
    "accordionbeforeActivate", 
    function( event, ui ) {
        alert("test");
    } 
);
      
    
    
    /* calculate final amount after negotiation */
    
     
       $(".negotiatedpc").on("keyup change", function(e) {
           var contractorid = $(this).data("contractorid");
           
           var negpc = $("#contractor_negotiated_pc_"+contractorid).val();
            var previousquotedpc = $("#contractor_quoted_pc_"+contractorid).val();
            var previousquotedamont = $("#contractor_quoted_amount_"+contractorid).val();
           var puttotenderamount = $("#contractor_boq_amount_"+contractorid).val();
           
           var newquotedamount = Number(puttotenderamount) + Number((puttotenderamount*(Number(previousquotedpc/100)))) + Number((puttotenderamount*(Number(negpc/100))));
           var ngnewamt = Number((puttotenderamount*(Number(negpc/100))));
           $("#contractor_negotiated_amount_"+contractorid).val(Number(Math.round(Math.abs(ngnewamt))));
           $("#negotiatedamountinwords_"+contractorid).text(price_in_words(Math.round(Math.abs(ngnewamt))));
            $("#contractor_final_amount_"+contractorid).val(Number(Math.round(Math.abs(newquotedamount))));
           $("#finalamountinwords_"+contractorid).text(price_in_words(Math.round(Math.abs(newquotedamount))));
           
          if(negpc==""){
               $("#contractor_negotiated_amount_"+contractorid).val('');
              $("#negotiatedamountinwords_"+contractorid).text('');
          }
           
           
           
       });
    // BOQ materials 
  
    // add row
    $("#addRow").click(function () {
       
        
        var v1 = $('input#forIncrement').val();
        var v2 = Number(v1)+1;
        var html = '';
        html += '<div id="inputFormRow">';
        html += '<div class="input-group mb-3">';
       // html += '<input type="text" name="materialname[]" class="form-control m-input" placeholder="Materialname" autocomplete="off">';
       // html += '<input type="number" name="quantity[]" class="form-control m-input" placeholder="Enter Quantity" autocomplete="off">';
       // html += '<input type="number" name="unitprice[]" class="form-control m-input" placeholder="Enter Unitprice" autocomplete="off">';
       // html += '<input type="number" name="subtotal[]" class="form-control m-input"   autocomplete="off">';
        //html += '<input type="number" name="Notes[]" class="form-control m-input" placeholder="Enter notes" autocomplete="off">';
        html += '<input type="text" name="materialname[]" id="material_name_'+v2+'" class="form-control m-input" placeholder="Materialname" autocomplete="off">';
        html += '<input type="number" name="quantity[]" id="quantity_'+v2+'" class="form-control m-input" placeholder="Enter Quantity" autocomplete="off">';
        html += '<input type="number" name="unitprice[]" id="unitprice_'+v2+'" onblur="subtotal('+v2+');" class="form-control m-input" placeholder="Enter Unitprice" autocomplete="off">';
        html += '<input type="number" name="subtotal[]" id="subtotal_'+v2+'" class="form-control m-input"   autocomplete="off">';
        html += '<input type="number" name="Notes[]" id="Notes_'+v2+'" class="form-control m-input" placeholder="Enter notes" autocomplete="off">';
        html += '<div class="input-group-append">';
        html += '<button id="removeRow" type="button" class="btn btn-danger">Remove</button>';
        html += '</div>';
        html += '</div>';

        $('#newRow').append(html);
        $('#forIncrement').val(v2);
    });

    // remove row
    $(document).on('click', '#removeRow', function () {
        $(this).closest('#inputFormRow').remove();
    });
    
     $("#option_b1").click(function () {
         $("#demand_draft_div").hide();
     });
      $("#option_b2").click(function () {
          $("#demand_draft_div").show();
     });
     
     
     
    
     
    }); // Main document ready ends    
     
     
     
     
     function checkeligible(rbvalue,contractor,docorder){
         if(docorder==1){
             $("#previous_project_rating_"+contractor).val(rbvalue);
             $('.rating').change();
         }
         if(docorder==2){
             $("#solvency_rating_"+contractor).val(rbvalue);
             $('.rating').change();
         }
         if(docorder==3){
             $("#bank_guarantee_rating_"+contractor).val(rbvalue);
             $('.rating').change();
         }
         if(docorder==4){
             $("#single_building_exp_rating_"+contractor).val(rbvalue);
             $('.rating').change();
         }
         if(docorder==5){
             $("#total_value_workdone_rating_"+contractor).val(rbvalue);
             $('.rating').change();
         }
         if(docorder==6){
             $("#financial_turnover_rating_"+contractor).val(rbvalue);
             $('.rating').change();
         }
         if(docorder==7){
             $("#max_turnover_rating_"+contractor).val(rbvalue);
             $('.rating').change();
         }
     }
     
     function calculateBBQ(){
         var total = 0;
         $( ".boq_qty_class" ).each(function( index ) {
  total += Number($(this).val());
});
 $( ".boq_qty_class" ).each(function( index ) {
  total += Number($(this).val());
});

alert(Number(total));
     }
     
     function updateqty(id){
       
           let qty = $("#boq_qty_"+id).val();
           
           let unitprice = $("#boq_unit_price_"+id).val();
           let subtotal = Number(qty)*Number(unitprice);
          
           $("#boq_sub_total_"+id).val(Number(subtotal));
           updatesubtotal(id);
   }
   
    function updateunitprice(id){
       
           let qty = $("#boq_qty_"+id).val();
           
           let unitprice = $("#boq_unit_price_"+id).val();
           let subtotal = Number(qty)*Number(unitprice);
           $("#boq_sub_total_"+id).val(Number(subtotal));
           updatesubtotal(id);
           
   }
   
   function updatesubtotal(id){
       
           /*let qty = $("#boq_qty_"+id).val();
           
           let unitprice = $("#boq_unit_price_"+id).val();
           let subtotal = Number(qty)*Number(unitprice);
           $("#boq_sub_total_"+id).val(Number(subtotal));
           $("#boq_sub_total_"+id).change();*/
           var total = 0;
           let gst = 18;
         let totalwithgst = 0;
         let contractor_quote_percentage = 0;
        let boq_amt = 0;
           $( ".boq_sub_total_class" ).each(function( index ) {
  total += Number($(this).val());
});
  $("#boq_total").val(Number(total)); 
  totalwithgst = total + (total * (gst / 100));
   $("#tender_boq_amount").val(Math.round(total));
           $( "#tender_boq_amount" ).change();
           
           if($("#contractor_tender_quote_final_amount").length) {
               
               $("#contractor_tender_quote_final_amount").val(Number(total));
  //it doesn't exist
}
  // $("#boq_total").change(); 
   if($("#boq_amount").length) {
   boq_amt = $("#boq_amount").val();
  contractor_quote_percentage = ((total - boq_amt)/boq_amt)*100
  if($("#contractor_quote_percentage").length) {
      
  $("#contractor_quote_percentage").val(contractor_quote_percentage.toFixed(2));
 
   
   
   
   /* ASD calculation*/
   
    var contractor_quote_percentage1 = $('#contractor_quote_percentage').val();
           
            const boq_amount = $('#boq_amount').val();
           
            
$.ajax({ 
  type: "POST", 
  url: '<?php echo base_url('/calculateASD') ?>',
  data:  { quotePercentage: contractor_quote_percentage1, boqAmount : boq_amount},  
  success:function(returnedData)
                {
                  $("#security_deposit_amount").val(Math.round(returnedData));
        $("#asdAmountDD").val(Math.round(returnedData));
        $("#asd_inwords1").text(price_in_words(Math.round(returnedData)));
        
                     
                }
});
   }  
   }      
          /*EOF ASd */
   }
   
   
   function testngamt(v){
       alert(v);
   }
   
   
   
     function updateqty1(id,conid){
       
           let qty = $("#boq_qty_"+id+"_"+conid).val();
           
           let unitprice = $("#boq_unit_price_"+id+"_"+conid).val();
           let subtotal = Number(qty)*Number(unitprice);
          
           $("#boq_sub_total_"+id+"_"+conid).val(Number(subtotal));
          updatesubtotal1(id,conid);
   }
   
    function updateunitprice1(id,conid){
       
           let qty = $("#boq_qty_"+id+"_"+conid).val();
           
           let unitprice = $("#boq_unit_price_"+id+"_"+conid).val();
           let subtotal = Number(qty)*Number(unitprice);
           $("#boq_sub_total_"+id+"_"+conid).val(Number(subtotal));
           updatesubtotal1(id,conid);
           
   }
   
   function updatesubtotal1(id,conid){
       
         
           var total = 0;
           var tt = 0;
           $( ".boq_sub_total_class_"+conid ).each(function( index ) {
        // tt +=   $("boq_sub_total_"+id+"_"+conid).val();
  total += Number($(this).val());
});
  
            
          
              
               $("#contractor_tender_quote_final_amount_boq_"+conid).val(Number(total));
                 var oldv =  $("#contractor_quoted_amount_"+conid).val();
           
                $("#contractor_negotiated_amount_"+conid).val(Number(oldv)-Number(total));
                var nga = $("#contractor_negotiated_amount_"+conid).val();
                
                $("#contractor_final_amount_"+conid).val(Number(oldv)-Number(nga));
                $("#negotiatedamountinwords_"+conid).text(price_in_words(Math.round(Math.abs(nga))))
                
                
                
    
  // $("#boq_total").change(); 
   }
   
 /*  function checkitemstopublish(){
       
     var checkedb =    $("input[name='tenderIds']:checked").length;
     alert(checkedb);
     return false;
   }*/
    
    function percentage(partialValue, totalValue) {
   return (totalValue/100) * partialValue;
} 
 function subtotal(a1){
     var qty = $("#quantity_"+a1).val();
     var uprice = $("#unitprice_"+a1).val();
  //  console.log($("#quantity_"+a1));
    var st = Number(qty)*Number(uprice);
    $("#subtotal_"+a1).val(Math.round(st));
   //  var qty = $('#'+a1').val();
     //var uprice =  $('#'+a2).val();
     //alert(Number(qty)*Number(uprice));
 }
// tender apply for contractors
  

      function onCancel() {
        // Reset wizard
        $('#smartwizard').smartWizard('reset');

        // Reset form
        document.getElementById('form-1').reset();
        document.getElementById('form-2').reset();
        document.getElementById('form-3').reset();
        document.getElementById('form-4').reset();
        document.getElementById('form-5').reset();
      }

      function onConfirm() {
        let form = document.getElementById('form-5');
        if (form) {
          if (!form.checkValidity()) {
            form.classList.add('was-validated');
            $('#smartwizard').smartWizard('setState', [4], 'error');
            $('#smartwizard').smartWizard('fixHeight');
            return false;
          }
          //  myModal1.show();
          $('#confirmModal1').modal('show');
           
          //if(confirm('Proceed to submit')){
      
         // myModal.show();
       // } // Confirm if ends
      }
      }
    
      function closeModal() {
        // Reset wizard
        $('#smartwizard').smartWizard('reset');

        // Reset form
        document.getElementById('form-1').reset();
        document.getElementById('form-2').reset();
        document.getElementById('form-3').reset();
        document.getElementById('form-4').reset();
        document.getElementById('form-5').reset();

        $('#confirmModal').modal('hide');
      }
      
       function moveNext() {
        // Reset wizard
        
        $('#confirmModal').modal('hide');
      }
      
      
      function cancelModal() {
        // Reset wizard
        

        $('#confirmModal1').modal('hide');
        return false;
      }
      
       function submitModal() {
        let form = document.getElementById('form-5');
        let form3 = document.getElementById('form-3');
        if (form3) {
          if (!form3.checkValidity()) {
            form3.classList.add('was-validated');
            $('#smartwizard').smartWizard('setState', [2], 'error');
            $('#smartwizard').smartWizard('fixHeight');
            return false;
          }
          
      }
        if (form) {
          if (!form.checkValidity()) {
            form.classList.add('was-validated');
            $('#smartwizard').smartWizard('setState', [4], 'error');
            $('#smartwizard').smartWizard('fixHeight');
            return false;
          }
          
      }
        $("#btnFinish").html('<span id="loadingspinner" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...');
        $("#btnFinish").addClass('disabled');
        // Reset wizard
          var data = $('form').serialize();
        
      // $( "#form-all" )[0].submit(); 
      //https://stackoverflow.com/questions/4545081/how-to-do-file-upload-using-jquery-serialization
      var data = new FormData();
let bidTypeValue = $("#bidTypeValue").val();
console.log(bidTypeValue);
//Form data
var form_data2 = $('#form-2').serializeArray();
var form_data4 = $('#form-3').serializeArray();
var form_data5 = $('#form-4').serializeArray();
 
$.each(form_data2, function (key, input) {
    data.append(input.name, input.value);
});
$.each(form_data4, function (key, input) {
    data.append(input.name, input.value);
});
$.each(form_data5, function (key, input) {
    data.append(input.name, input.value);
});

if(Number(bidTypeValue)==1){
    
/* single cover file uploads */
var single_live_certificate = $('input[name="single_live_certificate"]')[0].files;
if(single_live_certificate.length>0) {
for (var i = 0; i < single_live_certificate.length; i++) {
    data.append("single_live_certificate[]", single_live_certificate[i]);
}
}

var single_work_experience = $('input[name="single_work_experience"]')[0].files;
if(single_work_experience.length>0) {
for (var i = 0; i < single_work_experience.length; i++) {
    data.append("single_work_experience[]", single_work_experience[i]);
}
}

var single_annual_turnover = $('input[name="single_annual_turnover"]')[0].files;
if(single_annual_turnover.length>0) {
for (var i = 0; i < single_annual_turnover.length; i++) {
    data.append("single_annual_turnover[]", single_annual_turnover[i]);
}
}

var single_emd = $('input[name="single_emd"]')[0].files;
if(single_emd.length>0) {
for (var i = 0; i < single_emd.length; i++) {
    data.append("single_emd[]", single_emd[i]);
}
}

    
}else{
    
    /* two cover file uploads */
 
var twocover_live_certificate = $('input[name="twocover_live_certificate"]')[0].files;
if(twocover_live_certificate.length>0) {
for (var i = 0; i < twocover_live_certificate.length; i++) {
    data.append("twocover_live_certificate[]", twocover_live_certificate[i]);
}
}

var twocover_work_experience = $('input[name="twocover_work_experience"]')[0].files;
if(twocover_work_experience.length>0) {
for (var i = 0; i < twocover_work_experience.length; i++) {
    data.append("twocover_work_experience[]", twocover_work_experience[i]);
}
}


var twocover_annual_turnover = $('input[name="twocover_annual_turnover"]')[0].files;
if(twocover_annual_turnover.length>0) {
for (var i = 0; i < twocover_annual_turnover.length; i++) {
    data.append("twocover_annual_turnover[]", twocover_annual_turnover[i]);
}
}



var twocover_emd = $('input[name="twocover_emd"]')[0].files;
if(twocover_emd.length>0) {
for (var i = 0; i < twocover_emd.length; i++) {
    data.append("twocover_emd[]", twocover_emd[i]);
}
}


var twocover_share_capital = $('input[name="twocover_share_capital"]')[0].files;
if(twocover_share_capital.length>0) {
for (var i = 0; i < twocover_share_capital.length; i++) {
    data.append("twocover_share_capital[]", twocover_share_capital[i]);
}
}


var twocover_contract_history = $('input[name="twocover_contract_history"]')[0].files;
if(twocover_contract_history.length>0) {
for (var i = 0; i < twocover_contract_history.length; i++) {
    data.append("twocover_contract_history[]", twocover_contract_history[i]);
}
}



var twocover_manpower_requirement = $('input[name="twocover_manpower_requirement"]')[0].files;
if(twocover_manpower_requirement.length>0) {
for (var i = 0; i < twocover_manpower_requirement.length; i++) {
    data.append("twocover_manpower_requirement[]", twocover_manpower_requirement[i]);
}
}


} // end else

//var contractor_tender_apply_document_others = $('input[name="contractor_tender_apply_document_others"]')[0].files;
if ($('input[name="contractor_tender_apply_document_others"]').get(0).files.length > 0) {
  var contractor_tender_apply_document_others = $('input[name="contractor_tender_apply_document_others"]')[0].files;
if(contractor_tender_apply_document_others.length>0) {
  
for (var i = 0; i < contractor_tender_apply_document_others.length; i++) {
    data.append("contractor_tender_apply_document_others[]", contractor_tender_apply_document_others[i]);
}
}
}

//var contractor_boq_document = $('input[name="contractor_boq_document"]')[0].files;
if ($('input[name="contractor_boq_document"]').get(0).files.length > 0) {
  var contractor_boq_document = $('input[name="contractor_boq_document"]')[0].files;
if(contractor_boq_document.length>0) {
for (var j = 0; j < contractor_boq_document.length; j++) {
    data.append("contractor_boq_document[]", contractor_boq_document[j]);
}
}
}


$.ajax({
    url: '<?php echo base_url('/appliedSubmitted') ?>',
    method: "post",
    processData: false,
    contentType: false,
    data: data,
     dataType: 'json',
    success: function (data) {
     // console.log(data);
       window.location.href = '<?php echo base_url('/processPayment') ?>';
     

    },
    error: function (e) {
        //error
    }
});

       
      }

      function updatepaymentreference(){
      
        let emd = $("#emdPaymentMode").val();
        let asd = $("#asdPaymentMode").val();
        let paymentmoderef = emd+'-'+asd;
        let EMD_amount = $("#EMD_amount").val();
        let ASD_amount = $("#security_deposit_amount").val();
        let emdpaidstatus = $("#emdpaidstatus").val();
        let asdpaidstatus = $("#asdpaidstatus").val();
        let totalamt = $("#amount").val();
        let total = 0;
       
        if(emdpaidstatus==1 && asdpaidstatus==0){
          paymentmoderef = 'paid-'+asd;
        }
       if(emdpaidstatus==0 && (asdpaidstatus==1 || ASD_amount==0)){
          paymentmoderef = emd+'-paid';
        }
        $("#paymentmoderef").val(paymentmoderef);
        if(emd=='online' && asd=='online'){
            if(ASD_amount == ""){
              ASD_amount = 0;
            }
            if(emdpaidstatus==1){
            total = Number(ASD_amount);
            }else if(asdpaidstatus==1){
              total = Number(EMD_amount);
            }else if(emdpaidstatus==1 && asdpaidstatus==1){
              total = 0; 
            }else{
              total =  Number(ASD_amount)+Number(EMD_amount); 
            }
        }
        if(emd=='online' && asd=='dd'){
          if(emdpaidstatus==1){
            total = 0;
            }else{
            total = Number(EMD_amount);
           }
        }
        if(emd=='dd' && asd=='online'){
          if(ASD_amount == ""){
              ASD_amount = 0;
            }
            if(asdpaidstatus==1){
            total = 0;
            }else{
            total = Number(ASD_amount);
           }
        }
        if(emd=='dd' && asd=='dd'){
          total =0;
           
             $(".totalamttext,#amount").hide();
       
          $("#submitPayment").text("Pay & Submit");
        }else{
          if(total == 0){
          $("#submitPayment").text("Pay & Submit");
          $(".totalamttext,#amount").hide();
          }else{
               $(".totalamttext,#amount").show();
            $("#submitPayment").text("Pay & Submit"); 
           
          }
          
        }
        $("#amount").val(Math.round(total));
      }

      function showConfirm() {
          const boq_amount = $('#boq_amount').val();
const contractor_quote_percentage = $('#contractor_quote_percentage').val();
const contractor_tender_quote_final_amount = $('#contractor_tender_quote_final_amount').val();
const EMD_amount = $('#EMD_amount').val();
const security_deposit_amount = $('#security_deposit_amount').val();

       // const name = $('#first-name').val() + ' ' + $('#last-name').val();
        //const products = $('#sel-products').val();
        //const shipping =          $('#address').val() + ' ' + $('#state').val() + ' ' + $('#zip').val();
        let html = `<div class="col-12"><blockquote class="quote-info"><h5>Bidding Amount details</h5><div class="table-responsive"><table class="table">
<tbody><tr><th>Work Value</th><th>Quote Percentage</th><th>Quote Amount</th></tr>
<tr><td>${boq_amount}</td><td>${contractor_quote_percentage}</td><td>${contractor_tender_quote_final_amount}</td></tr>
<tr>
<th>EMD Amount</th><th>Additional Security deposit</th><th></th></tr>
<tr>
<td>${EMD_amount}</td><td>${security_deposit_amount}</td><td></td>
</tr>
</tbody></table>
</div></blockquote>
</div>`;
        $('#order-details').html(html);
        $('#smartwizard').smartWizard('fixHeight');
      }

      $(function () {
        // Leave step event is used for validating the forms
       
        $('#smartwizard').on(
          'leaveStep',
          function (
            e,
            anchorObject,
            currentStepIdx,
            nextStepIdx,
            stepDirection
          ) {
             
          
            // Validate only on forward movement
            if (stepDirection == 'forward') {
              
 if(currentStepIdx==0){
                  // var val1 = Math.floor(1000 + Math.random() * 9000);
       // $("#otp1").val(val1);
         //            myModal.show();
         $('.sw-btn-next').addClass('disabled').prop('disabled', true);
         
        sendOTP(); // OPT SMS MODULE

         
                  }
              let form = document.getElementById(
                'form-' + (currentStepIdx + 1)
              );
             // console.log(currentStepIdx);
                  
              if (form) {
                  
                if (!form.checkValidity()) {
                  form.classList.add('was-validated');
                  $('#smartwizard').smartWizard(
                    'setState',
                    [currentStepIdx],
                    'error'
                  );
                  $('#smartwizard').smartWizard('fixHeight');
                  return false;
                }
                $('#smartwizard').smartWizard(
                  'unsetState',
                  [currentStepIdx],
                  'error'
                );
              }
            }
          }
        );

        // Step show event
        $('#smartwizard').on(
          'showStep',
          function (e, anchorObject, stepIndex, stepDirection, stepPosition) {
            $('#prev-btn').removeClass('disabled').prop('disabled', false);
            $('#next-btn').removeClass('disabled').prop('disabled', false);
             
            if (stepPosition === 'first') {

              $('#prev-btn').addClass('disabled').prop('disabled', true);
              swavailablefromdate = $("#sw-available-from-date").val();
              swcurrentdate = $("#sw-current-date").val();
              if(swavailablefromdate <= swcurrentdate){
                $('#next-btn').removeClass('disabled').prop('disabled', false); 
              }else{
                $('.sw-btn-next').addClass('disabled').prop('disabled', true);  
              }
            } else if (stepPosition === 'last') {
              $('#next-btn').addClass('disabled').prop('disabled', true);
            } else {
              $('#prev-btn').removeClass('disabled').prop('disabled', false);
              $('#next-btn').removeClass('disabled').prop('disabled', false);
            }

            // Get step info from Smart Wizard
            let stepInfo = $('#smartwizard').smartWizard('getStepInfo');
            $('#sw-current-step').text(stepInfo.currentStep + 2);
            $('#sw-total-step').text(stepInfo.totalSteps);

            if (stepPosition == 'last') {
              showConfirm();
              $('#btnFinish').show();
              $('#btnFinish').prop('disabled', false);
            } else {
                $('#btnFinish').hide();
              $('#btnFinish').prop('disabled', true);
            }

            // Focus first name
            if (stepIndex == 1) {
              setTimeout(() => {
                $('#first-name').focus();
              }, 0);
            }
          }
        );

        // Smart Wizard
        $('#smartwizard').smartWizard({
          selected: 0,
           autoAdjustHeight: false,
          theme: 'arrows', // basic, arrows, square, round, dots
          transition: {
            animation: 'none'
          },
          toolbar: {
            showNextButton: true, // show/hide a Next button
            showPreviousButton: true, // show/hide a Previous button
            position: 'bottom', // none/ top/ both bottom
           extraHtml: `<button class="btn btn-success" id="btnFinish" disabled onclick="submitModal()">Pay Now</button>
                              <button class="btn btn-danger" id="btnCancel" onclick="onCancel()">Cancel</button>`
          },
          anchor: {
            enableNavigation: true, // Enable/Disable anchor navigation
            enableNavigationAlways: false, // Activates all anchors clickable always
            enableDoneState: true, // Add done state on visited steps
            markPreviousStepsAsDone: true, // When a step selected by url hash, all previous steps are marked done
            unDoneOnBackNavigation: true, // While navigate back, done state will be cleared
            enableDoneStateNavigation: true // Enable/Disable the done state navigation
          }
        });

        $('#state_selector').on('change', function () {
          $('#smartwizard').smartWizard(
            'setState',
            [$('#step_to_style').val()],
            $(this).val(),
            !$('#is_reset').prop('checked')
          );
          return true;
        });

        $('#style_selector').on('change', function () {
          $('#smartwizard').smartWizard(
            'setStyle',
            [$('#step_to_style').val()],
            $(this).val(),
            !$('#is_reset').prop('checked')
          );
          return true;
        });
      });
        
        
       

     
        
        
        
        /*BOQ module JS*/
        function upload() {
        var files = document.getElementById('file_upload').files;
        if(files.length==0){
          alert("Please choose any file...");
          return;
        }
        var filename = files[0].name;
        var extension = filename.substring(filename.lastIndexOf(".")).toUpperCase();
        if (extension == '.XLS' || extension == '.XLSX') {
          //Here calling another method to read excel file into json
          excelFileToJSON(files[0]);
        }
        else{
          alert("Please select a valid excel file.");
        }
      }
      //Method to read excel file and convert it into JSON 
      function excelFileToJSON(file){
        try {
          var reader = new FileReader();
          reader.readAsBinaryString(file);
          reader.onload = function(e) {
            var data = e.target.result;
            var workbook = XLSX.read(data, {
              type : 'binary'
            }
                                    );
            var result = {
            };
            var firstSheetName = workbook.SheetNames[0];
            //reading only first sheet data
            var jsonData = XLSX.utils.sheet_to_json(workbook.Sheets[firstSheetName]);
            //displaying the json result into HTML table
            displayJsonToHtmlTable(jsonData);
          }
        }
        catch(e){
          console.error(e);
        }
      }
      //Method to display the data in HTML Table
      function displayJsonToHtmlTable(jsonData){
          if($('#existingBOQ').length){
$('#existingBOQ').html("");
}
        var table=document.getElementById("display_excel_data");
        var total = 0;
        var cnt = 0;
        if(jsonData.length>0){
          var htmlData='<div class="row"><div class="col-sm">Req.qty</div><div class="col-sm">Measurement</div><div class="col-sm">Item</div><div class="col-sm">Desc</div><div class="col-sm">TNBP</div><div class="col-sm">NBC</div><div class="col-sm">Unit price(Rs)</div><div class="col-sm">Units</div><div class="col-sm">Sub Total</div></div>';
          for(var i=0;i<jsonData.length;i++){
              cnt++;
            var row=jsonData[i];
            htmlData+='<div class="row"><div class="col-sm"><input type="number" name="boq_qty[]" value="'+row["Required quantity"]+'" class="form-control form-control-sm boq_qty_class" onchange="updateqty('+i+')" data-id="'+i+'" id="boq_qty_'+i+'"></div><div class="col-sm"><input type=text readonly value='+row["Measurement"]
              +' name=boq_measurement[] class="form-control form-control-sm"></div><div class="col-sm"><input type=text readonly value='+row["Name of item"]+' name=boq_item_name[] class="form-control form-control-sm"></div><div class="col-sm"><input type=text readonly value='+row["Description"]+' name=boq_item_description[] class="form-control form-control-sm"></div><div class="col-sm"><input type=text readonly value='+row["TNBP No"]+' name=boq_tnbp[] class="form-control form-control-sm"></div><div class="col-sm"><input type=text readonly value='+row["NBC"]+' name=boq_nbc[] class="form-control form-control-sm"></div><div class="col-sm"><input type=number value='+row["Unit price(Rs)"]+' id=boq_unit_price_'+i+' name=boq_unit_price[] onchange=updateunitprice('+i+') class="form-control form-control-sm boq_unit_price_class" data-id='+i+'></div><div class="col-sm"><input type=text readonly value='+row["Units"]+' name=boq_units[] class="form-control form-control-sm"></div><div class="col-sm"><input type=text readonly value='+row["Unit price(Rs)"]*row["Required quantity"]+' name=boq_sub_total[] id=boq_sub_total_'+i+' onchange=updatesubtotal('+i+') class="form-control form-control-sm boq_sub_total_class" data-id='+i+'></div></div>';
           total += row["Unit price(Rs)"]*row["Required quantity"];
          }
        //  htmlData+='<div class="row"><div class="col-sm-9"></div><div class="col-sm">Sub Total</div><div class="col-sm"><input type=text class="form-control form-control-sm boq_total" id="boq_total" readonly value='+Math.round(total)+'></div></div>';
          let gst = 18;
         let totalwithgst = 0;
         let gstval = 0;
         gstval = (total * (gst / 100));
         totalwithgst = total + (total * (gst / 100));
          //htmlData+='<div class="row"><div class="col-sm-9"></div><div class="col-sm">GST(18%)</div><div class="col-sm"><input type=text class="form-control form-control-sm boq_total" id="boq_gst" readonly value='+Math.round(gstval)+'></div></div>';
          htmlData+='<div class="row"><div class="col-sm-9"></div><div class="col-sm">Total</div><div class="col-sm"><input type=text class="form-control form-control-sm boq_total" id="boq_gst" readonly value='+Math.round(total)+'></div></div>';
          htmlData+='<input type="hidden" readonly name="totalitems" value='+cnt+'>';
          
         
          table.innerHTML=htmlData;
          $("#tender_boq_amount").val(Math.round(total));
           $( "#tender_boq_amount" ).change();
        }
        else{
          table.innerHTML='There is no data in Excel';
        }
      }
        
        function price_in_words(price) {
            if(price>0){
  var sglDigit = ["Zero", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine"],
    dblDigit = ["Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eighteen", "Nineteen"],
    tensPlace = ["", "Ten", "Twenty", "Thirty", "Forty", "Fifty", "Sixty", "Seventy", "Eighty", "Ninety"],
    handle_tens = function(dgt, prevDgt) {
      return 0 == dgt ? "" : " " + (1 == dgt ? dblDigit[prevDgt] : tensPlace[dgt])
    },
    handle_utlc = function(dgt, nxtDgt, denom) {
      return (0 != dgt && 1 != nxtDgt ? " " + sglDigit[dgt] : "") + (0 != nxtDgt || dgt > 0 ? " " + denom : "")
    };

  var str = "",
    digitIdx = 0,
    digit = 0,
    nxtDigit = 0,
    words = [];
  if (price += "", isNaN(parseInt(price))) str = "";
  else if (parseInt(price) > 0 && price.length <= 10) {
    for (digitIdx = price.length - 1; digitIdx >= 0; digitIdx--) switch (digit = price[digitIdx] - 0, nxtDigit = digitIdx > 0 ? price[digitIdx - 1] - 0 : 0, price.length - digitIdx - 1) {
      case 0:
        words.push(handle_utlc(digit, nxtDigit, ""));
        break;
      case 1:
        words.push(handle_tens(digit, price[digitIdx + 1]));
        break;
      case 2:
        words.push(0 != digit ? " " + sglDigit[digit] + " Hundred" + (0 != price[digitIdx + 1] && 0 != price[digitIdx + 2] ? " and" : "") : "");
        break;
      case 3:
        words.push(handle_utlc(digit, nxtDigit, "Thousand"));
        break;
      case 4:
        words.push(handle_tens(digit, price[digitIdx + 1]));
        break;
      case 5:
        words.push(handle_utlc(digit, nxtDigit, "Lakh"));
        break;
      case 6:
        words.push(handle_tens(digit, price[digitIdx + 1]));
        break;
      case 7:
        words.push(handle_utlc(digit, nxtDigit, "Crore"));
        break;
      case 8:
        words.push(handle_tens(digit, price[digitIdx + 1]));
        break;
      case 9:
        words.push(0 != digit ? " " + sglDigit[digit] + " Hundred" + (0 != price[digitIdx + 1] || 0 != price[digitIdx + 2] ? " and" : " Crore") : "")
    }
    str = words.reverse().join("")
  } else str = "";
  return str+" Rupees";
}else{
    return "";
}

}
        /* BOQ Module JS */
        
        
  // https://phppot.com/php/how-to-implement-otp-sms-mobile-verification-in-php-with-textlocal/
   function otpcheck(){
	   
       //$("#otpModalContractor").show();
       $('#otpModalContractor').modal('show')

   }
    function sendOTP() {
	//$(".error").html("").hide();
	var userID =  $("#userID").val();
	var userEmail =  $("#userEmail").val();
  var otpType =  $("#otpType").val();
  var tenderID =  $("#tenderID").val();
  var DLTTemplateId =  $("#DLTTemplateId").val();
  if(otpType=='admin_open_session'){
    $("#otpmessage").text("Please wait...");
    $("#btnOpenSession").html('<span id="loadingspinner" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Opening');
  }
  if(otpType=='contractor_submit_tender'){
    //function loadTest(){
      $("#otpmessage").text("Please wait...");
      $('.sw-btn-next').addClass('disabled').prop('disabled', true);
      $('.sw-btn-next').html('<span id="loadingspinner" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please wait');
    //}
    //setTimeout(loadTest,3000);
   // return false;
   // $("#btnOpenSession").html('<span id="loadingspinner" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Opening');
  }

	//var number = $("#mobile").val();
	if (userEmail != "" && userID != "" ) {
    if(tenderID != ""){
		var input = {
			"userEmail" : userEmail,
			"userID" : userID,
      "otpType" : otpType,
      "tenderID" : tenderID,
      "DLTTemplateId" : DLTTemplateId
		};
  }else{
    var input = {
			"userEmail" : userEmail,
			"userID" : userID,
      "otpType" : otpType,
      "DLTTemplateId" : DLTTemplateId
		};
  }
		$.ajax({
			 url: '<?php echo base_url('/storeOTP') ?>',
			type : 'POST',
			data : input,
			success : function(response) {
        $("#otpmessage").text("You will get OTP via SMS/Email to proceed");
				$("#ajaxResponse").html(response);
				//$('#otpModal').modal('show')
        $('#otpModal').modal({backdrop: 'static', keyboard: false}, 'show');
			}
		});
	} else {
		//$(".error").html('Please enter a valid number!')
	//	$(".error").show();
	}
}
function closeOTPModal() {
  $('#otpModal').modal('hide');
}
function ValidateOTP() {
	//$(".error").html("").hide();
	var userID =  $("#userID").val();
	var userEmail =  $("#userEmail").val();
  var otpType =  $("#otpType").val();
  var tenderID =  $("#tenderID").val();
  var OTP =  $("#otpValue").val();
  
	//var number = $("#mobile").val();
	if (userEmail != "" && userID != "" ) {
		var input = {
			"userEmail" : userEmail,
			"userID" : userID,
      "otpType" : otpType,
      "tenderID" : tenderID,
      "OTP" : OTP
		};
		$.ajax({
			 url: '<?php echo base_url('/ValidateOTP') ?>',
			type : 'POST',
			data : input,
			success : function(response) {
        $("#otpmessage").text('');
        if(response==1){

          $("#ajaxResponse").addClass("text-green");
          $("#ajaxResponse").html('OTP Validation Successful');
          setTimeout(closeOTPModal, 1000);
        if($("#assignTenderstoContractors").length>0){
           
          $("#tendersPublish").html('<span id="loadingspinner" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting');
          $("#tendersPublish").prop('disabled',true);
          $("#assignTenderstoContractors")[0].submit();  
        }
        if(otpType=='admin_open_session'){
          if(tenderID!=""){
          $.ajax({
                url:"<?php echo base_url('/ajaxOpenSession') ?>/"+tenderID,
                method:"GET",
               dataType : 'html',
                success:function(data)
                {
                    
                    location.reload(true);
             
                }
            });
          }
        }
        if(otpType=='contractor_submit_tender'){
          $('.sw-btn-next').removeClass('disabled').prop('disabled', false);
          $('.sw-btn-next').html('Next');
        }
        }else{
         $("#ajaxResponse").addClass("text-red");
				$("#ajaxResponse").html(response);
        }
				//$('#otpModalContractor').modal('show')
			}
		});
	} else {
		//$(".error").html('Please enter a valid number!')
	//	$(".error").show();
	}
}

//$('body').Layout('fixLayoutHeight')
function initFix(){
    $('body').layout('fix');
}

// update division for districts 
$(".toggleUpdate").click(function(){
  var id = $(this).data("id");
  $("#toggleDivision_"+id).removeClass("d-none");
   
});
$(".hidespan").click(function(){
  var id = $(this).data("id");
  $("#toggleDivision_"+id).addClass("d-none");
   
});
$(".updateDistrict").click(function(){
  var districtid = $(this).data("id");
  var divisionid = $("#getDivision_"+districtid).val();
  if(districtid && divisionid){
    if(confirm('Are you sure to update?')){
$.ajax({
        url:"<?php echo base_url('/updateDistrict') ?>",
        method:"post",
        data : {district : districtid,division :divisionid },
        success:function(data1)
        {
         // console.log(data1);
         alert("Data Updated, Page will reload after this notification");
          location.reload(true);
        
         }
    });
  }
}
  });


  // update worktype for subworktype
$(".toggleswtUpdate").click(function(){
  var id = $(this).data("id");
  $("#togglesubworktype_"+id).removeClass("d-none");
   
});
$(".hidespanswt").click(function(){
  var id = $(this).data("id");
  $("#togglesubworktype_"+id).addClass("d-none");
   
});
$(".updatesubworktype").click(function(){
  var swtid = $(this).data("id");
  var wtid = $("#getworktype_"+swtid).val();
  var swcode = $("#getswtcode_"+swtid).val();
  if(swtid && wtid){
    if(swcode.length<4 || swcode.length>5){
    alert("Code values between 3 and 5");
    return false;
    }else{
    if(confirm('Are you sure to update?')){

$.ajax({
        url:"<?php echo base_url('/updatesubworktype') ?>",
        method:"post",
        data : {swtid : swtid,wtid :wtid,swt_code:swcode },
        success:function(data1)
        {
         // console.log(data1);
         alert("Data Updated, Page will reload after this notification");
          location.reload(true);
        
         }
    });

  }
}
 
  }

        
    
  });
  
</script>

</body>
</html>