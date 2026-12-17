<?php 
namespace App\Controllers; //viRfH*-bkNv.
use App\Controllers\BaseController;
// use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use App\Models\ContractorsModel;
use App\Models\GoModel;
use App\Models\TenderInitiationModel;
use CodeIgniter\Config\BaseConfig;
use App\Libraries\Curl;
use App\Models\Auth;

// echo "logu1"; 
class apiTenderAwardController extends BaseController
{
    protected $request;
    public function __construct()
    {

        $this->request = \Config\Services::request();
        $this->session = session();
        $this->auth_model = new Auth;
        $this->data = ['session' => $this->session];
        // pr($this->data);
        $this->db = \Config\Database::connect();
         helper('tender');
       
    }
    


public function index()
{
    $request   = \Config\Services::request();
  



    // Read GET / POST values safely
    $fdateInput = $request->getGet('Fdate') ?? $request->getPost('Fdate');
    $tdateInput = $request->getGet('Tdate') ?? $request->getPost('Tdate');

    // Format for DB
    $fdate = $fdateInput ? DBformatDateYMD($fdateInput) : '';
    $Tdate = $tdateInput ? DBformatDateYMD($tdateInput) : '';

    // Date filter
    $datefilterQuery = ""; // default empty
    if ($fdate !== '' && $Tdate !== '') {
        $datefilterQuery = " AND DATE(si.created_at) BETWEEN " . $this->db->escape($fdate) . " AND " . $this->db->escape($Tdate);
    }


    // Base URL for documents (force trailing slash)
     $baseUrl = rtrim(base_url(), '/') . '/'; 


    $sql = " SELECT DISTINCT si.tender_id,
       -- Tender initiation
       a.*, 
       co.*, 
       cst.contractor_quote_percentage,
       cst.contractor_tender_quote_final_amount,

       b.govt_order_id, b.govt_order_name, b.go_number, b.go_amount, b.go_final_amount, b.go_date, 
       b.go_no_work AS Go_no_works,
       b.go_package_number AS go_package_count,

       -- Division & District
       c.division_id, c.division_name, 
       d.district_id, d.district_name, 

       -- Work type & bid type
       e.work_type_id, e.work_type_main, e.work_type_sub, 
       f.bid_type,

       -- Service & category
       a.work_Service_type AS service_type_main,
       a.work_type_cat AS category_type_main, 

       -- Department
       dep.department_id AS dept_id,
       dep.department_name,
       dep.department_abv AS dept_code, 

       -- Contractor info
       ccc.category_name AS con_category, 
       cccl.class_name, 
       cond.division_name AS con_division, 
       cdi.district_name AS con_district, 

       -- Tender session
       si.created_at AS Tender_Awarded_Date, 

       -- Scheme
       COALESCE(sd.Sname, 'No Scheme Assigned') AS TSchemeName,
       COALESCE(sd.Scode, 'No Scheme Assigned') AS TSchemeCode,
       COALESCE(sd.Sid, 'No Scheme Assigned') AS TSchemeID,

       -- Awarded documents with base URL
       IFNULL(CONCAT('$baseUrl', taw.wo_signed_doc), 'not upload') AS workorder,
       IFNULL(CONCAT('$baseUrl', taw.Negotiation_signed_doc), 'not upload') AS Negotiation_signed_doc,
       IFNULL(CONCAT('$baseUrl', taw.others_doc), 'not upload') AS others_doc,

       -- Contractor documents with base URL
       IFNULL(CONCAT('$baseUrl', co.profile), 'not upload') AS profile,
       IFNULL(CONCAT('$baseUrl', co.joinprofile1), 'not upload') AS joinprofile1,
       IFNULL(CONCAT('$baseUrl', co.joinprofile2), 'not upload') AS joinprofile2,
       IFNULL(CONCAT('$baseUrl', co.contractor_solvency_doc), 'not upload') AS contractor_solvency_doc,
       IFNULL(CONCAT('$baseUrl', co.contractor_cin_doc), 'not upload') AS contractor_cin_doc,
       IFNULL(CONCAT('$baseUrl', co.contractor_pan_doc), 'not upload') AS contractor_pan_doc,
       IFNULL(CONCAT('$baseUrl', co.contractor_gstin_doc), 'not upload') AS contractor_gstin_doc,
       IFNULL(CONCAT('$baseUrl', co.contractor_date_of_registration_doc), 'not upload') AS contractor_date_of_registration_doc,

       gpn.*
       
FROM tender_initiation a
JOIN govt_orders b ON a.tender_govt_id = b.govt_order_id
JOIN divisions c ON a.tender_division = c.division_id
JOIN districts d ON a.tender_district = d.district_id
JOIN work_type e ON a.work_type_sub_cat_id = e.work_type_id
JOIN bid_type f ON a.tender_bid_type = f.bid_type_id

LEFT JOIN tender_session_info si ON a.tender_initiation_id = si.tender_id
LEFT JOIN contractors co ON si.contractor_id = co.contractor_id
LEFT JOIN departments dep ON b.department_id = dep.department_id
LEFT JOIN divisions cond ON co.contractor_division = cond.division_id
LEFT JOIN districts cdi ON co.contractor_district = cdi.district_id
LEFT JOIN contractor_category ccc ON co.contractor_category = ccc.category_id
LEFT JOIN contractor_class cccl ON co.contractor_class = cccl.class_id
LEFT JOIN contractor_submitted_tenders cst 
ON cst.contractor_id = si.contractor_id
AND cst.tender_id = si.tender_id
LEFT JOIN tenderawared_doc taw ON a.tender_initiation_id = taw.tender_initiation
LEFT JOIN scheme sd ON a.SchemeName = sd.Sid
LEFT JOIN goverment_order_package_works gpn ON b.govt_order_id = gpn.govt_order_id 

WHERE si.session_step_name = 'tender_award'
  AND co.contractor_name IS NOT NULL
  AND co.contractor_email IS NOT NULL
  AND co.contractor_address IS NOT NULL
  AND co.contractor_mobile IS NOT NULL
  AND co.contractor_alt_mobile IS NOT NULL
  AND co.contractor_companystreet1 IS NOT NULL
  AND co.contractor_company_mobile1 IS NOT NULL
  AND co.contractor_companyname IS NOT NULL
  $datefilterQuery 
GROUP BY si.tender_id, si.contractor_id,a.tender_initiation_id
    ";


    $tenders = $this->db->query($sql)->getResultArray();

    // Response
    if (!empty($tenders)) {
        $response = [
            'status'  => true,
            'message' => 'Tender Award Data retrieved Successfully',
            'data'    => $tenders
        ];
    } else {
        $response = [
            'status'  => false,
            'message' => 'No Data Found'
        ];
    }

    return $this->response->setJSON($response);
}


    //Loganathan 17072025
    public function gettenderAward(){
        //   echo "logu2"; die();
            $request = \Config\Services::request();
            $postData = $request->getPost();
         
          $fdate = DBformatDateYMD($postData['Fdate']);
          $Tdate = DBformatDateYMD($postData['Tdate']);
        //  echo $fdate;
        // echo "logu3"; die();
         $datefilterQuery ="";
        if($fdate != '' && $Tdate!= ''){
            $datefilterQuery = "AND DATE(si.created_at) BETWEEN ? AND ?";
        }
             $tenders = $this->db->query("SELECT DISTINCT(si.tender_id), 
       a.*, 
       co.*, cst.*,
       b.govt_order_id, b.govt_order_name, b.go_number, b.go_amount, b.go_final_amount, b.go_date, go_no_work AS Go_no_works,go_package_number as go_package_count,
       c.division_id, c.division_name, 
       d.district_id, d.district_name, 
       e.work_type_id, e.work_type_main, e.work_type_sub, 
       f.bid_type, 
       dep.department_name, dep.department_id as dept_id, dep.department_abv as dept_code, 
       ccc.category_name,
       cccl.class_name, 
       cond.division_name as con_division, 
       cdi.district_name as con_district, 
       ccc.category_name as con_category, 
       si.created_at as Tender_Awarded_Date, 
       COALESCE(sd.Sname, 'No Scheme Assigned') AS TSchemeName,
	   COALESCE(sd.Scode, 'No Scheme Assigned') AS TSchemeCode,
	   COALESCE(sd.Sid, 'No Scheme Assigned') AS TSchemeID,
       -- Concatenation with URL if value exists, otherwise 'not upload'
       IF(taw.wo_signed_doc IS NOT NULL, CONCAT('http://localhost:82/', taw.wo_signed_doc), 'not upload') as workorder, 
       IF(taw.Negotiation_signed_doc IS NOT NULL, CONCAT('http://localhost:82/', taw.Negotiation_signed_doc), 'not upload') as Negotiation_signed_doc, 
       IF(taw.others_doc IS NOT NULL, CONCAT('http://localhost:82/', taw.others_doc), 'not upload') as others_doc,gpn.*
       
FROM tender_initiation a
JOIN govt_orders b ON a.tender_govt_id = b.govt_order_id
JOIN divisions c ON a.tender_division = c.division_id
JOIN districts d ON a.tender_district = d.district_id
JOIN work_type e ON a.work_type_sub_cat_id = e.work_type_id
JOIN bid_type f ON a.tender_bid_type = f.bid_type_id
LEFT JOIN tender_session_info si ON a.tender_initiation_id = si.tender_id
LEFT JOIN contractors co ON si.contractor_id = co.contractor_id
LEFT JOIN departments dep ON b.department_id = dep.department_id
LEFT JOIN divisions cond ON co.contractor_division = cond.division_id
LEFT JOIN districts cdi ON co.contractor_district = cdi.district_id
LEFT JOIN contractor_category ccc ON co.contractor_category = ccc.category_id
LEFT JOIN contractor_class cccl ON co.contractor_class = cccl.class_id
LEFT JOIN contractor_submitted_tenders cst ON co.contractor_id = cst.contractor_id
LEFT JOIN tenderawared_doc taw ON a.tender_initiation_id = taw.tender_initiation
LEFT JOIN scheme sd ON a.SchemeName = sd.Sid
LEFT JOIN goverment_order_package_works gpn ON b.govt_order_id = gpn.govt_order_id 
WHERE si.session_step_name = 'tender_award'
  AND co.contractor_name IS NOT NULL
  AND co.contractor_email IS NOT NULL
  AND co.contractor_address IS NOT NULL
  AND co.contractor_mobile IS NOT NULL
  AND co.contractor_alt_mobile IS NOT NULL
  AND co.contractor_companystreet1 IS NOT NULL
  AND co.contractor_company_mobile1 IS NOT NULL
  AND co.contractor_companyname IS NOT NULL $datefilterQuery ")->getResultArray();
  
            if(sizeof($tenders)){
				$status=true;
				$message = "Tender Award Data retrieved Successfully";
			}else{
				$status=false;
				$message = "No Data Found";
			}
			if($status==true){
				 $tendersdata =array("status"=>$status,"message"=>$message,"data"=>$tenders);
			}else{
				 $tendersdata =array('status'=>$status,"message"=>$message);
			}
        
        return json_encode($tendersdata);
         
    }
    public function getdivisionbydis(){
        try{
           $divisiondata = $this->db->query("SELECT * FROM `divisions`")->getResultArray();
           
           $tempdata = array();
           if(sizeof($divisiondata)){
               foreach($divisiondata as $data){
                   $divId = $data['division_id'];
                  $disdata = $this->db->query("SELECT * FROM `districts` WHERE division_id = $divId ")->getResultArray();
                   $datatemparray=array(
                            "DivisionID"=>$data['division_id'],
                            "Division_name"=>$data['division_name'],
                            "Districts"=>$disdata,
                            );
                        $tempdata[]=$datatemparray;
               }
           }
            
            
        }catch(Exception $e) {
            echo json_encode( array('status'=>false,'message'=>"Division retrieved filed..!"));
        }
        if(sizeof($tempdata)){
				$status=true;
				$message = "Division retrieved Successfully";
			}else{
				$status=false;
				$message = "No Data Found";
			}
			if($status==true){
				 $divisiondata =array("status"=>$status,"message"=>$message,"data"=>$tempdata);
			}else{
				 $divisiondata =array('status'=>$status,"message"=>$message);
			}
        return json_encode($divisiondata);
    }
    
    public function getDeptment(){
         try{
           $divisiondata = $this->db->query("SELECT * FROM `departments`")->getResultArray();
           
         }catch(Exception $e) {
            echo json_encode( array('status'=>false,'message'=>"Departments retrieved filed..!"));
        }
        if(sizeof($divisiondata)){
				$status=true;
				$message = "Departments retrieved Successfully";
			}else{
				$status=false;
				$message = "No Data Found";
			}
			if($status==true){
				 $divisiondata =array("status"=>$status,"message"=>$message,"data"=>$divisiondata);
			}else{
				 $divisiondata =array('status'=>$status,"message"=>$message);
			}
        return json_encode($divisiondata);
    }
    
    public function schemeDetails(){
         try{
           $divisiondata = $this->db->query("SELECT * FROM `scheme`")->getResultArray();
           
         }catch(Exception $e) {
            echo json_encode( array('status'=>false,'message'=>"scheme retrieved filed..!"));
        }
        if(sizeof($divisiondata)){
				$status=true;
				$message = "scheme retrieved Successfully";
			}else{
				$status=false;
				$message = "No Data Found";
			}
			if($status==true){
				 $divisiondata =array("status"=>$status,"message"=>$message,"data"=>$divisiondata);
			}else{
				 $divisiondata =array('status'=>$status,"message"=>$message);
			}
        return json_encode($divisiondata);
    }
    
   public function WorktypeDetails() {
    try {
        // Fix SQL syntax: remove extra backtick after 'work_type_sub_code'
        $divisiondata = $this->db->query("
            SELECT * FROM `work_type` 
            GROUP BY work_type_main, work_type_sub, work_type_sub_code
        ")->getResultArray();

        $status = !empty($divisiondata);
        $message = $status ? "Worktype Details retrieved successfully" : "No data found";

        if ($status) {
            $datatemparray = array(
                "WorkTypeDetails" => $divisiondata,
                "WorkType"        => $this->db->query("SELECT * FROM `work_type_main_category`")->getResultArray(),
                "CategoryType"    => $this->db->query("SELECT * FROM `tender_category_type`")->getResultArray(),
                "ServiceType"     => $this->db->query("SELECT * FROM `tender_service_type`")->getResultArray(),
            );
            $response = array(
                "status"  => true,
                "message" => $message,
                "data"    => $datatemparray
            );
        } else {
            $response = array(
                "status"  => false,
                "message" => $message
            );
        }

    } catch (Exception $e) {
        $response = array(
            "status"  => false,
            "message" => "Failed to retrieve Worktype details. " . $e->getMessage()
        );
    }

    return json_encode($response);
}

    

    public function contractorReminders()
{
    log_message('info', 'Cron ran successfully at ' . date('Y-m-d H:i:s'));
    // echo "Contractor reminders script started.<br>";

    $today = date('Y-m-d');
    $threeMonthsLater = date('Y-m-d', strtotime('+3 months'));
    $sixMonthsLater = date('Y-m-d', strtotime('+6 months'));

    // 1. Update expired contractors to Inactive
    // $expiredContractors = $this->db->query("
    //     SELECT * FROM contractors
    //     WHERE valid_to < ? AND contractor_status = 1
    // ", [$today])->getResultArray();

    $expiredContractors = $this->db->query("
            SELECT *
    FROM contractors
    WHERE valid_to IS NOT NULL
    AND TRIM(valid_to) <> ''
    AND valid_to < ?
    AND contractor_status = 1;
    ", [$today])->getResultArray();

    foreach ($expiredContractors as $contractor) {
        $this->db->query("
            UPDATE contractors SET contractor_status = 0 WHERE contractor_id = ?
        ", [$contractor['contractor_id']]);

        $this->sendEmail(
            $contractor['contractor_email'],
            'Contract Expired',
            'notification',
            $contractor['valid_to'],
            $contractor['contractor_name'],
            $contractor['contractor_number'],
            $contractor['contractor_id']
        );
    }
// echo "Contractor reminders script started.<br>";
    // 2. Contractors expiring in next 3 months
    $threeMonthContractors = $this->db->query("
        SELECT * FROM contractors
        WHERE approved_status = 2 AND valid_to >= ? AND valid_to <= ?
    ", [$today, $threeMonthsLater])->getResultArray();

    foreach ($threeMonthContractors as $contractor) {
        $this->sendEmail(
            $contractor['contractor_email'],
            '3-Month Contract Expiry Notice',
            '3-month expiry notice',
            $contractor['valid_to'],
            $contractor['contractor_name'],
            $contractor['contractor_number'],
            $contractor['contractor_id']
        );
    }
// echo "Contractor reminders script started.<br>";
    // 3. Contractors expiring in 3–6 months
    $sixMonthContractors = $this->db->query("
        SELECT * FROM contractors
        WHERE approved_status = 2 AND valid_to > ? AND valid_to <= ?
    ", [$threeMonthsLater, $sixMonthsLater])->getResultArray();

    foreach ($sixMonthContractors as $contractor) {
        $this->sendEmail(
            $contractor['contractor_email'],
            '6-Month Contract Expiry Notice',
            '6-month expiry notice',
            $contractor['valid_to'],
            $contractor['contractor_name'],
            $contractor['contractor_number'],
            $contractor['contractor_id']
        );
    }
// echo "Contractor reminders script started.<br>";
    // 4. Annual Solvency Reminder (only on Jan 15)
    if (date('m-d') === '01-15') {
        $activeContractors = $this->db->query("
            SELECT * FROM contractors WHERE contractor_status = 1
        ")->getResultArray();

        foreach ($activeContractors as $contractor) {
            $this->sendEmail(
                $contractor['contractor_email'],
                'Annual Solvency Reminder',
                'annual solvency reminder',
                null,
                $contractor['contractor_name'],
                $contractor['contractor_number'],
                $contractor['contractor_id']
            );
        }
    }
        echo "Contractor reminders script started.<br>";
    
    // echo "Contractor reminders script finished.<br>";
}

   public function sendEmail($contractorEmail, $subject, $renewalPeriod = '', $validTo = null, $contractorName = '', $contractorNumber = '', $contractorId = 0)
{
    // echo "Contractor reminders script email start.<br>";
    // $contractorEmail ='logu.pixous@gmail.com';
    $email = \Config\Services::email();
    $email->setFrom(FROMEMAIL, '[TEAM TAHDCO]');
    $email->setTo($contractorEmail);
    $email->setSubject('TAHDCO: ' . $subject);

    $formattedDate = $validTo ? date('d-m-Y', strtotime($validTo)) : 'N/A';

    $message = "
        Dear {$contractorName},<br><br>
        <b>Contractor Number:</b> {$contractorNumber}<br><br>
        This is a {$renewalPeriod} for your contractor registration with TAHDCO.<br>
        Your current registration is valid until: <strong>{$formattedDate}</strong>.<br><br>
        Please renew your registration to continue participating in tenders.<br><br>
        Thank you,<br>
        <strong>TEAM TAHDCO</strong>.
    ";

    $email->setMessage($message);

    if ($email->send()) {
        log_message('info', "Renewal email sent to contractor ID: {$contractorId}");
    } else {
        log_message('error', 'Email failed for contractor ID: ' . $contractorId . ' - ' . print_r($email->printDebugger(['headers']), true));
    }
}

}
?>