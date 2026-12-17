<style>
  input[type="datetime-local"] {
    position: relative;
  }
  /* Hide time picker and colon */
  input[type="datetime-local"]::-webkit-datetime-edit-hour-field,
  input[type="datetime-local"]::-webkit-datetime-edit-minute-field,
  input[type="datetime-local"]::-webkit-datetime-edit-ampm-field,
  input[type="datetime-local"]::-webkit-datetime-edit-second-field,
  input[type="datetime-local"]::-webkit-datetime-edit-text {
    display: none !important;
  }
  /* Show only day, month, year */
  input[type="datetime-local"]::-webkit-datetime-edit-day-field,
  input[type="datetime-local"]::-webkit-datetime-edit-month-field,
  input[type="datetime-local"]::-webkit-datetime-edit-year-field {
    padding: 0;
    margin: 0;
    color: transparent; /* Hide default numbers */
  }
  /* Custom display overlay */
  input[type="datetime-local"]::after {
    content: attr(data-display);
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    color: #000; /* Visible text */
  }
</style>


<div class="card">
  <div class="card-header" style="background-color:#050354;Color:#FFFFFF; font-size:16px; font-weight:bold!important;">
    <h3 class="card-title" style="font-weight:bold!important;">NOTIFICATION DETAILS</h3>
    <div class="card-tools">
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
    </div>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-lg-6 mt-2">
        <label>Notification Date<span class="text-red">*</span></label>
        <input required type="date" class="form-control date-only" name="tender_announcement_date" id="tender_announcement_date" value="<?=formatDateMDYGONew($gorders[0]['tender_announcement_date']);?>">
      </div>
      <div class="col-lg-6 mt-2">
        <label>Tender Period From<span class="text-red">*</span></label>
        <input required type="date" class="form-control date-only" name="tender_available_from_date" id="tender_available_from_date" min="<?= !empty($gorders[0]['tender_announcement_date']) ? date('Y-m-d', strtotime($gorders[0]['tender_announcement_date'] . ' +1 day')) : '' ?>"  value="<?=formatDateMDYGONew($gorders[0]['tender_available_from_date']);?>">
      </div>
      <div class="col-lg-6 mt-2">
        <label>Tender Period To<span class="text-red">*</span></label>
        <input required type="date" class="form-control date-only" name="tender_available_to_date" id="tender_available_to_date" min="<?= !empty($gorders[0]['tender_available_from_date']) ? date('Y-m-d', strtotime($gorders[0]['tender_available_from_date'] . ' +1 day')) : '' ?>" value="<?=formatDateMDYGONew($gorders[0]['tender_available_to_date']);?>">
      </div>
      <div class="col-lg-6 mt-2">
        <label>Pre Bid Meeting Date<span class="text-red">*</span></label>
        <input type="date" required class="form-control date-only" name="tender_pre_bid_meeting_date" id="tender_pre_bid_meeting_date" min="<?=formatDateMDYGONew($gorders[0]['tender_available_from_date']);?>" max=="<?=formatDateMDYGONew($gorders[0]['tender_available_to_date']);?>" value="<?=formatDateMDYGONew($gorders[0]['tender_pre_bid_meeting_date']);?>">
      </div>
      <div class="col-lg-6 mt-2">
        <label>Pre Bid Meeting Invite Link</label>
        <div class="input-group mb-3">
          <span class="input-group-text" id="basic-addon3">http://</span>
          <input type="text" class="form-control" name="tender_pre_bid_meeting_invite_link" id="tender_pre_bid_meeting_invite_link" value="<?=$gorders[0]['tender_pre_bid_meeting_invite_link'];?>">
        </div>
      </div>
      <div class="col-lg-6 mt-2">
        <label>Last Date for Submission <span class="text-red">*</span></label>
        <input required type="date" class="form-control date-only" name="tender_last_date_submission" id="tender_last_date_submission" min="<?= !empty($gorders[0]['tender_available_to_date']) ? date('Y-m-d', strtotime($gorders[0]['tender_available_to_date'] . ' +1 day')) : '' ?>" value="<?=formatDateMDYGONew($gorders[0]['tender_last_date_submission']);?>">
      </div>
      <?php
$submissionDate = $gorders[0]['tender_last_date_submission'];
$extensionDate = $gorders[0]['extension_date'];

$finalDate = '';

if (!empty($submissionDate) && !empty($extensionDate)) {
    $finalDate = (strtotime($extensionDate) > strtotime($submissionDate)) ? $extensionDate : $submissionDate;
} elseif (!empty($extensionDate)) {
    $finalDate = $extensionDate;
} elseif (!empty($submissionDate)) {
    $finalDate = $submissionDate;
}
?>

      <div class="col-lg-6 mt-2" id="tender_opening_date_div">
        <label>Tender Opening Date<span class="text-red">*</span></label>
        <input required type="date" class="form-control date-only" name="tender_opening_date" id="tender_opening_date" min="<?= !empty($finalDate) ? date('Y-m-d', strtotime($finalDate . ' +1 day')) : '' ?>" value="<?=formatDateMDYGONew($gorders[0]['tender_opening_date']);?>">
      </div>
      <div class="col-lg-6 mt-2" id="extension_date">
        <label>Tender Extension Date</label>
        <input type="date" class="form-control date-only logu" name="extension_date" id="tender_extension_date" min="<?= !empty($gorders[0]['tender_last_date_submission']) ? date('Y-m-d', strtotime($gorders[0]['tender_last_date_submission'] . ' +1 day')) : '' ?>" value="<?=formatDateMDYGONew($gorders[0]['extension_date']);?>">
      </div>
    </div>
  </div>
</div>
<script>
    $(document).ready(function(){
        
        $(document).on("input", "#tender_announcement_date", function(){
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#tender_available_from_date');
            const $fieldsToReset = $('#tender_available_from_date, #tender_available_to_date, #tender_pre_bid_meeting_date, #tender_last_date_submission, #tender_opening_date, #tender_extension_date');
            updateDate($from, fromDate, $to, $fieldsToReset);
        });
        
        $(document).on("input", "#tender_available_from_date", function(){
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#tender_available_to_date');
            const $fieldsToReset = $('#tender_available_to_date, #tender_pre_bid_meeting_date, #tender_last_date_submission, #tender_opening_date, #tender_extension_date');
            updateDate($from, fromDate, $to, $fieldsToReset);
        });
        
        $(document).on("input", "#tender_available_to_date", function(){
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#tender_last_date_submission');
            const $fieldsToReset = $('#tender_pre_bid_meeting_date, #tender_last_date_submission, #tender_opening_date, #tender_extension_date');
            updateDate($from, fromDate, $to, $fieldsToReset);
        });
        
        $(document).on("input", "#tender_last_date_submission", function(){
            const $from = $(this);
            const fromDate = $from.val();
            const $to = $('#tender_opening_date, #tender_extension_date');
            const extensionDate = $('#tender_extension_date').val();
            const $fieldsToReset = $('#tender_opening_date, #tender_extension_date');
            if (!fromDate) {
               $fieldsToReset.val('').attr('min', '');
               return;
            }
            
            let nextDate;
            if (extensionDate == '') {
                nextDate = new Date(fromDate);
            } else {
                const newdate = new Date(fromDate);
                newdate.setDate(newdate.getDate() + 1);
                const minToDateNew = newdate.toISOString().split('T')[0];
                $('#tender_extension_date').attr('min', minToDateNew);
                nextDate = new Date(extensionDate);
            }
            
            nextDate.setDate(nextDate.getDate() + 1);

            const minToDate = nextDate.toISOString().split('T')[0];
            $('#tender_opening_date').attr('min', minToDate);

            const toDate = $('#tender_extension_date').val();
            if (toDate && fromDate > toDate) {
                const nextDay = new Date(fromDate);
                nextDay.setDate(nextDay.getDate() + 1);
                const minDateStr = nextDay.toISOString().split('T')[0];
                $fieldsToReset.val('').attr('min', minDateStr);
            }
        });
        
        $(document).on("input", "#tender_extension_date", function () {
            const $extensionDate = $(this);
            const extensionVal = $extensionDate.val();
            const $openingDate = $('#tender_opening_date');
            const $fieldsToReset = $openingDate;

            const setMinDate = (date) => {
                if (date) {
                    const nextDay = new Date(date);
                    nextDay.setDate(nextDay.getDate() + 1);
                    const minDateStr = nextDay.toISOString().split('T')[0];
                    $fieldsToReset.val('').attr('min', minDateStr);
                } else {
                    $fieldsToReset.val('').attr('min', '');
                }
            };

            if (!extensionVal) {
                setMinDate($("#tender_last_date_submission").val());
                return;
            }

            setMinDate(extensionVal);

            const openingVal = $openingDate.val();
            if (openingVal && extensionVal > openingVal) {
                $fieldsToReset.val('');
            }
        });
        
        $(document).on("input", "#tender_available_from_date, #tender_available_to_date", function(){
            const tenderPeriodFrom = $("#tender_available_from_date").val();
            const tenderPeriodTo = $("#tender_available_to_date").val();
            if(tenderPeriodFrom && tenderPeriodTo){
                $('#tender_pre_bid_meeting_date').removeAttr('readonly').attr('min', tenderPeriodFrom).attr('max', tenderPeriodTo);
            }else{
                $('#tender_pre_bid_meeting_date').val('').attr('readonly', true);
            }
        });
        
        function updateDate($from, fromDate, $to, $fieldsToReset){
            if (!fromDate) {
               $fieldsToReset.val('').attr('min', '');
               return;
            }

            const nextDate = new Date(fromDate);
            nextDate.setDate(nextDate.getDate() + 1);

            const minToDate = nextDate.toISOString().split('T')[0];
            $to.attr('min', minToDate);

            const toDate = $to.val();
            if (toDate && fromDate > toDate) {
                const nextDay = new Date(fromDate);
                nextDay.setDate(nextDay.getDate() + 1);
                const minDateStr = nextDay.toISOString().split('T')[0];
                $fieldsToReset.val('').attr('min', minDateStr);
            }
        }
        
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const dateInputs = document.querySelectorAll('input[type="datetime-local"]');
  
  dateInputs.forEach(input => {
    // Format initial value (if exists)
    if (input.value) updateDisplay(input);
    
    // Update on change
    input.addEventListener('change', () => updateDisplay(input));
  });
  
  function updateDisplay(input) {
    if (input.value) {
      const date = new Date(input.value);
      const day = String(date.getDate()).padStart(2, '0');
      const month = String(date.getMonth() + 1).padStart(2, '0');
      const year = date.getFullYear();
      input.setAttribute('data-display', `${day}-${month}-${year}`);
    }
  }
});
</script>