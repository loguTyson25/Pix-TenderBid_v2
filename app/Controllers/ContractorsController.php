<?php 
namespace App\Controllers;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use App\Models\ContractorsModel;
use App\Models\ContractorHistoryModel;
use App\Models\Auth as Auth_Model;
use CodeIgniter\Config\BaseConfig;
use App\Libraries\Curl;
class ContractorsController extends Controller
{
    
    public function __construct()
    {
        $this->request = \Config\Services::request();
        $this->session = session();
        $this->auth_model = new Auth_Model;
        // $this->load->library('curl'); // Load the CURL library to make requests
        // $this->load->helper('url'); // Load URL helper to use base_url() if needed
        $this->data = ['session' => $this->session];
        $this->db = \Config\Database::connect();
        $this->key= 'qkwjdiw239&&jdafweihbrhnan&^%$ggdnawhd4njshjwuuO';
        helper('tender');
        if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }

    }
    
     public function index()
     {
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/');
    }

    $session = session();
    $sess = $session->get(); // Fix: Getting all session data

    $data = [
        'title' => 'Pixous - Contractors list',
        'contractors_menu_open' => 'menu-open',
        'contractors_menu_sidebar' => 'active'
    ];

    $db = \Config\Database::connect();
    $contractors = new ContractorsModel();
    
    $com_division = $sess['division'];
$divisionFilter = '';

if ($com_division != ''  && $com_division != 'All') {
    $divisionArray = explode(',', $com_division);
$escapedValues = array_map(function($val) use ($db) {
    return $db->escape(trim($val));
}, $divisionArray);

$divisionFilter = " WHERE c.contractor_division IN (" . implode(',', $escapedValues) . ")";
}

if ($session->get('login_type') == 3 || $session->get('login_type') == 4 || $session->get('login_type') == 2) {
$groupedQuery = "
    SELECT
        d.division_name AS division_name,
        ds.district_name AS district_name,
        COUNT(*) AS total_contractors,
        SUM(CASE WHEN  c.approved_status = 2 THEN 1 ELSE 0 END) AS approved_contractors,
        SUM(CASE WHEN  c.approved_status = 1 THEN 1 ELSE 0 END) AS waiting_for_approval,
        SUM(CASE 
                WHEN c.valid_to > CURDATE() 
                 AND c.valid_to <= DATE_ADD(CURDATE(), INTERVAL 3 MONTH) 
            THEN 1 ELSE 0 
        END) AS renewal_due_3_month,
        SUM(CASE 
            WHEN c.valid_to > DATE_ADD(CURDATE(), INTERVAL 3 MONTH) 
                 AND c.valid_to <= DATE_ADD(CURDATE(), INTERVAL 6 MONTH) 
            THEN 1 ELSE 0 
        END) AS renewal_due_6_month,
        SUM(CASE WHEN c.blocked_status = 1 THEN 1 ELSE 0 END) AS blocked_contractors,
        SUM(CASE WHEN c.terminated_status = 1 THEN 1 ELSE 0 END) AS terminated_contractors,
        SUM(CASE WHEN c.rejected_status = 1 THEN 1 ELSE 0 END) AS rejected_contractors,
        SUM(CASE WHEN c.contractor_status = 1 THEN 1 ELSE 0 END) AS active_contractors,
        SUM(CASE WHEN c.contractor_status = 0 THEN 1 ELSE 0 END) AS inactive_contractors
    FROM contractors c
    LEFT JOIN divisions d ON c.contractor_division = d.division_id
    LEFT JOIN districts ds ON c.contractor_district = ds.district_id
    $divisionFilter
    GROUP BY d.division_name, ds.district_name
    ORDER BY d.division_name";
}else{
    $groupedQuery = "
    SELECT
        d.division_name AS division_name,
        ds.district_name AS district_name,
        COUNT(*) AS total_contractors,
        SUM(CASE WHEN  c.approved_status = 2 THEN 1 ELSE 0 END) AS approved_contractors,
        SUM(CASE WHEN  c.approved_status = 1 THEN 1 ELSE 0 END) AS waiting_for_approval,
        SUM(CASE 
                WHEN c.valid_to > CURDATE() 
                 AND c.valid_to <= DATE_ADD(CURDATE(), INTERVAL 3 MONTH) 
            THEN 1 ELSE 0 
        END) AS renewal_due_3_month,
        SUM(CASE 
            WHEN c.valid_to > DATE_ADD(CURDATE(), INTERVAL 3 MONTH) 
                 AND c.valid_to <= DATE_ADD(CURDATE(), INTERVAL 6 MONTH) 
            THEN 1 ELSE 0 
        END) AS renewal_due_6_month,
        SUM(CASE WHEN c.blocked_status = 1 THEN 1 ELSE 0 END) AS blocked_contractors,
        SUM(CASE WHEN c.terminated_status = 1 THEN 1 ELSE 0 END) AS terminated_contractors,
        SUM(CASE WHEN c.rejected_status = 1 THEN 1 ELSE 0 END) AS rejected_contractors,
         SUM(CASE WHEN c.contractor_status = 1 THEN 1 ELSE 0 END) AS active_contractors,
        SUM(CASE WHEN c.contractor_status = 0 THEN 1 ELSE 0 END) AS inactive_contractors
    FROM contractors c
    LEFT JOIN divisions d ON c.contractor_division = d.division_id
    LEFT JOIN districts ds ON c.contractor_district = ds.district_id
    GROUP BY d.division_name, ds.district_name
    ORDER BY d.division_name
";
}
    // Total Summary Query
    $totalQuery = "
        SELECT
            'All Divisions' AS division_name,
            'All Districts' AS district_name,
            COUNT(*) AS total_contractors,
            SUM(CASE WHEN  approved_status = 2 THEN 1 ELSE 0 END),
            SUM(CASE WHEN  approved_status = 1 THEN 1 ELSE 0 END),
            -- Expiring after 3 months but within 6 months
            SUM(CASE 
                WHEN valid_to > DATE_ADD(CURDATE(), INTERVAL 3 MONTH) 
                     AND valid_to <= DATE_ADD(CURDATE(), INTERVAL 6 MONTH) 
                THEN 1 ELSE 0 
            END),
            -- Expiring within next 3 months
            SUM(CASE 
                WHEN valid_to > CURDATE() 
                     AND valid_to <= DATE_ADD(CURDATE(), INTERVAL 3 MONTH) 
                THEN 1 ELSE 0 
            END),
            SUM(CASE WHEN  blocked_status = 1 THEN 1 ELSE 0 END),
            SUM(CASE WHEN  terminated_status = 1 THEN 1 ELSE 0 END),
            SUM(CASE WHEN   rejected_status = 1 THEN 1 ELSE 0 END)
        FROM contractors order by 
    ";

    $finalQuery = $groupedQuery . " UNION ALL " . $totalQuery;
    
    $data['contractor_summary'] = $db->query($groupedQuery)->getResultArray();

    // General data
    $data['contractors'] = $contractors->orderBy('contractor_created_at', 'DESC')->findAll();
    $data['contractor_count'] = $contractors->countAllResults();

    $today = date('Y-m-d');
    $threeMonthsLater = date('Y-m-d', strtotime('+3 months'));
    $sixMonthsLater = date('Y-m-d', strtotime('+6 months'));
    
    
if ($session->get('login_type') == 3 || $session->get('login_type') == 4 || $session->get('login_type') == 2 || $session->get('login_type') == 5) {
    $divisionArray = array_map('trim', explode(',', $com_division));
    $data['contractor_count'] = $contractors ->whereIn('contractor_division', $divisionArray)->countAllResults();
    
    $data['activeContractorsCount'] = $contractors
    ->where('approved_status', 2)
    ->whereIn('contractor_division', $divisionArray)
    ->countAllResults();
    
    $data['workingContractorsCount'] = $contractors
    ->where('contractor_status', 1)
    ->whereIn('contractor_division', $divisionArray)
    ->countAllResults();
    
    $data['unworkingContractorsCount'] = $contractors
    ->where('contractor_status', 0)
    ->whereIn('contractor_division', $divisionArray)
    ->countAllResults();

$data['inactiveContractorsCount'] = $contractors
    ->where('blocked_status', 1)
    ->whereIn('contractor_division', $divisionArray)
    ->countAllResults();

$data['TerminateContractorsCount'] = $contractors
    ->where('terminated_status', 1)
    ->whereIn('contractor_division', $divisionArray)
    ->countAllResults();

$data['RejectedContractorsCount'] = $contractors
    ->where('rejected_status', 1)
    ->whereIn('contractor_division', $divisionArray)
    ->countAllResults();

$data['WaitingforApprovalContractorsCount'] = $contractors
    ->where('approved_status', 1)
    ->whereIn('contractor_division', $divisionArray)
    ->countAllResults();

$data['threemntContractorsCount'] = $contractors
    ->where('contractor_status', 1)
    ->where('approved_status', 2)
    ->where('valid_to >=', $today)
    ->where('valid_to <=', $threeMonthsLater)
    ->whereIn('contractor_division', $divisionArray)
    ->countAllResults();

$data['sixmntContractorsCount'] = $contractors
    ->where('contractor_status', 1)
    ->where('approved_status', 2)
    ->where('valid_to >', $threeMonthsLater)
    ->where('valid_to <=', $sixMonthsLater)
    ->whereIn('contractor_division', $divisionArray)
    ->countAllResults();
}else{
    $data['activeContractorsCount'] = $contractors
        ->where(['approved_status' => 2])
        ->countAllResults();
        
         $data['unworkingContractorsCount'] = $contractors
    ->where('contractor_status', 0)
    ->countAllResults();
        
         $data['workingContractorsCount'] = $contractors
    ->where('contractor_status', 1)
    ->countAllResults();
    
    $data['inactiveContractorsCount'] = $contractors
        // ->where('contractor_status', 0)
        ->where('blocked_status', 1)
        ->countAllResults();
    
    $data['TerminateContractorsCount'] = $contractors
        // ->where('contractor_status', 0)
        ->where('terminated_status', 1)
        ->countAllResults();
    $data['RejectedContractorsCount'] = $contractors
        // ->where('contractor_status', 0)
        ->where('rejected_status', 1)
        ->countAllResults();
    
    $data['WaitingforApprovalContractorsCount'] = $contractors
        ->where(['approved_status' => 1])
        ->countAllResults();
    
    // Contractors expiring in next 3 months
    $data['threemntContractorsCount'] = $contractors
        ->where('contractor_status', 1)
        ->where('approved_status', 2)
        ->where('valid_to >=', $today)
        ->where('valid_to <=', $threeMonthsLater)
        ->countAllResults();
    
    // Contractors expiring between 3 and 6 months
    $data['sixmntContractorsCount'] = $contractors
        ->where('contractor_status', 1)
        ->where('approved_status', 2)
        ->where('valid_to >', $threeMonthsLater)
        ->where('valid_to <=', $sixMonthsLater)
        ->countAllResults();
}


    echo view('common/header', $data);

    if ($session->get('login_type') != 5) {
        echo view('contractors/home', $data);
    } else {
        if (!empty($sess['contractor_id'])) {
            $contractor_id = $sess['contractor_id'];

            $assignedTendors = $db->query("SELECT * FROM contractors_tenders WHERE contractor_id = $contractor_id")->getResult();

            $contractorsData = getContractorDetailsArray($contractor_id);
            $com_division = $contractorsData['contractor_company_division'];

            if ($assignedTendors) {
                $tenArray = array_unique(array_map(fn($row) => $row->tender_id, $assignedTendors));
                $tenderIds = implode(",", $tenArray);

                $data['tendersAssigned'] = $db->query("
                    SELECT * FROM tender_initiation 
                    WHERE tender_initiation_id IN ($tenderIds)
                    AND tender_last_date_submission >= CURDATE()
                    AND (
                        (tender_boq_amount < 20000000)
                        OR tender_boq_amount >= 20000000
                    )
                    ORDER BY tender_last_date_submission ASC
                ")->getNumRows();
            } else {
                $data['tendersAssigned'] = 0;
            }

    //         echo "<pre>
    // SELECT * FROM tender_initiation 
    // WHERE tender_initiation_id IN ($tenderIds)
    // AND tender_last_date_submission >= CURDATE()
    // AND (
    //     (tender_boq_amount < 20000000)
    //     OR tender_boq_amount >= 20000000
    // )
    // ORDER BY tender_last_date_submission ASC
    // </pre>";

    // exit();
            // print_r($data['tendersAssigned']);
            // exit();

            $data['tendersSubmitted'] = $db->query("
                SELECT * FROM contractor_submitted_tenders 
                WHERE contractor_id = '$contractor_id'
                ORDER BY submission_id DESC
            ")->getNumRows();

            $data['tendersAwarded'] = $db->query("
                SELECT * FROM tender_session_info 
                WHERE contractor_id = '$contractor_id' 
                AND session_step_name = 'tender_award'
            ")->getNumRows();

            // Submitted tenders with details
            $submitted = $db->query("
                SELECT * FROM contractor_submitted_tenders 
                WHERE contractor_id = '$contractor_id' 
                ORDER BY submission_id DESC
            ")->getResult();

            $data['tendersSubmitted1'] = [];
            foreach ($submitted as $i => $tender) {
                if (isPaid($tender->tender_id, $contractor_id)) {
                    $tenderDetails = getTenderDetails($tender->tender_id);
                    $builder = $db->table('contractor_submitted_tenders');
                    $builder->where('contractor_id', $contractor_id);
                    $builder->where('tender_id', $tender->tender_id);
                    $submittedDetails = $builder->get()->getRow();

                    $tenderDetails->submittedDetails = $submittedDetails;
                    $data['tendersSubmitted1'][] = $tenderDetails;
                }
            }

            // Enrich contractor profile
            $contractorsData['contractor_company_division'] = $this->getDivisionName($com_division);
            $contractorsData['contractor_company_district'] = $this->getDistrictName($contractorsData['contractor_company_district']);
            $data['contractors'] = $contractorsData;

            echo view('contractors/contractorHome', $data);
        }
    }

    echo view('common/footer');
}


    public function ContractorsApproval()
    {
        if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
          $session = session();
    $sess = $session->get(); // Fix: Getting all session data
    $session = session();
    $sess = $session->get(); // Fix: Getting all session data
    $db = \Config\Database::connect();
    $contractors = new ContractorsModel();
    
    $com_division = $sess['division'];
         
    $divisionFilter = '';
    // echo " division - $com_division";
    if ($com_division != ''  && $com_division != 'All') {
        $divisionArray = explode(',', $com_division);
    $escapedValues = array_map(function($val) use ($db) {
        return $db->escape(trim($val));
    }, $divisionArray);
    
    $divisionFilter = " WHERE c.contractor_division IN (" . implode(',', $escapedValues) . ")";
        // $divisionFilter = " WHERE c.contractor_division = " . $db->escape($com_division);
    }


if ($session->get('login_type') == 3 || $session->get('login_type') == 4 || $session->get('login_type') == 2) {
    
    // Get the filter from the request
        $filter = $this->request->getGet('filter');
        $divisionArray = array_map('trim', explode(',', $com_division));
        if ($filter == 'approved') {
                    // $contractorsList = $contractors->where(['contractor_division' => $com_division, 'approved_status' => 2])->findAll();
                    $contractorsList = $contractors
    ->whereIn('contractor_division', $divisionArray)
    ->where('approved_status', 2)
    ->findAll();
            $heading = 'Approved Contractors';
        
        } elseif ($filter == 'active') {
            // $contractorsList = $contractors->where(['contractor_division'=>$com_division , 'approved_status' => 1])->findAll();
            $contractorsList = $contractors
    ->whereIn('contractor_division', $divisionArray)
    ->where('approved_status', 1)
    ->findAll();
            $heading = 'Pending For Approval';
        
        } elseif ($filter == 'working') {
            // $contractorsList = $contractors->where(['contractor_division'=>$com_division , 'approved_status' => 1])->findAll();
            $contractorsList = $contractors
            ->whereIn('contractor_division', $divisionArray)
    ->where('contractor_status', 1)
    ->findAll();
            $heading = 'Active Contractors';
        
        }elseif ($filter == 'unworking') {
            // $contractorsList = $contractors->where(['contractor_division'=>$com_division , 'approved_status' => 1])->findAll();
            $contractorsList = $contractors
            ->whereIn('contractor_division', $divisionArray)
    ->where('contractor_status', 0)
    ->findAll();
            $heading = 'Inactive Contractors';
        
        } elseif ($filter == 'terminated') {
            // $contractorsList = $contractors->where(['contractor_division'=>$com_division , 'terminated_status' => 1])->findAll();
            $contractorsList = $contractors
    ->whereIn('contractor_division', $divisionArray)
    ->where('terminated_status', 1)
    ->findAll();
            $heading = 'Terminated Contractors';
        
        } elseif ($filter == 'blocked') {
            // $contractorsList = $contractors->where(['contractor_division'=>$com_division , 'blocked_status' => 1])->findAll();
            $contractorsList = $contractors
    ->whereIn('contractor_division', $divisionArray)
    ->where('blocked_status', 1)
    ->findAll();
            $heading = 'Blocked Contractors';
        
        } elseif ($filter == 'rejected') {
            // $contractorsList = $contractors->where(['contractor_division'=>$com_division , 'rejected_status' => 1])->findAll();
            $contractorsList = $contractors
    ->whereIn('contractor_division', $divisionArray)
    ->where('rejected_status', 1)
    ->findAll();
            $heading = 'Rejected Contractors';
        
        }
        elseif ($filter == 'total') {
            // $contractorsList = $contractors->where('contractor_division', $com_division)->findAll();
            $contractorsList = $contractors->whereIn('contractor_division', $divisionArray)->findAll();
            $heading = 'Total Contractors';
        
        } else {
            $contractorsList = $contractors->whereIn('contractor_division', $divisionArray)->findAll();
            // $contractorsList = $contractors->where('contractor_division', $com_division)->findAll();
            $heading = 'Total Contractors';
        }
        
        $data['contractor_heading'] = $heading;


        // Prepare data for the view
        $data = [
            'title' => 'Pixous - Contractors list',
            'contractors_menu_open' => 'menu-open',
            'contractors_menu_sidebar' => 'active',
            'Approveddata' => $contractors ->whereIn('contractor_division', $divisionArray)->where('approved_status', 2)->findAll(),
            'activeContractorsdata' => $contractors ->whereIn('contractor_division', $divisionArray)->where('approved_status', 1)->findAll(),
            'terminateddata' => $contractors->whereIn('contractor_division', $divisionArray)->where('terminated_status', 1)->findAll(),
            'contractors' => $contractorsList,
            'contractorsTotalcount' => $contractors->whereIn('contractor_division', $divisionArray)->countAllResults(),
            'workingContractorsCount' => $contractors
    ->whereIn('contractor_division', $divisionArray)
    ->where('contractor_status', 1)
    ->countAllResults(),

'unworkingContractorsCount' => $contractors
    ->whereIn('contractor_division', $divisionArray)
    ->where('contractor_status', 0)
    ->countAllResults(),

            
            'activeContractorsCount' => $contractors->whereIn('contractor_division', $divisionArray)->where('approved_status', 2)->countAllResults(),
            'WaitingforApprovalContractorsCount' => $contractors->whereIn('contractor_division', $divisionArray)->where([ 'approved_status' => 1])->countAllResults(),
            'TerminateContractorsCount' => $contractors->whereIn('contractor_division', $divisionArray)->where('terminated_status', 1)->countAllResults(),
            'BlockedContractorsCount' => $contractors->whereIn('contractor_division', $divisionArray)->where('blocked_status', 1)->countAllResults(),
            'RejectedContractorsCount' => $contractors->whereIn('contractor_division', $divisionArray)->where('rejected_status', 1)->countAllResults(),
            'contractor_heading' => $heading, // Include heading here
            'sixmntContractorsCount' => $contractors
                ->whereIn('contractor_division', $divisionArray)
                ->where('reneval_status', 1)
                ->where('valid_to <=', date('Y-m-d', strtotime('+6 months')))
                ->where('valid_to >', date('Y-m-d', strtotime('+3 months')))
                ->countAllResults(),
            'threemntContractorsCount' => $contractors
                ->whereIn('contractor_division', $divisionArray)
                ->where('reneval_status', 1)
                ->where('valid_to <=', date('Y-m-d', strtotime('+3 months')))
                ->countAllResults(),
        ];

        $data['contractor_count'] = 
            (isset($data['activeContractorsCount']) ? (int)$data['activeContractorsCount'] : 0) +
            (isset($data['WaitingforApprovalContractorsCount']) ? (int)$data['WaitingforApprovalContractorsCount'] : 0) +
            (isset($data['TerminateContractorsCount']) ? (int)$data['TerminateContractorsCount'] : 0);

}
else{
        // Get the filter from the request
        $filter = $this->request->getGet('filter');

        if ($filter == 'approved') {
            $contractorsList = $contractors->where([ 'approved_status' => 2])->findAll();
            $heading = 'Approved Contractors';
        
        } elseif ($filter == 'active') {
            $contractorsList = $contractors->where(['approved_status' => 1])->findAll();
            $heading = 'Pending For Approval';
        
        } elseif ($filter == 'working') {
            $contractorsList = $contractors->where(['contractor_status' => 1])->findAll();
            $heading = 'Active Contractors';
        
        } elseif ($filter == 'unworking') {
            $contractorsList = $contractors->where(['contractor_status' => 0])->findAll();
            $heading = 'Inactive Contractors';
        
        }  
        
        elseif ($filter == 'terminated') {
            $contractorsList = $contractors->where([ 'terminated_status' => 1])->findAll();
            $heading = 'Terminated Contractors';
        
        } elseif ($filter == 'blocked') {
            $contractorsList = $contractors->where([ 'blocked_status' => 1])->findAll();
            $heading = 'Blocked Contractors';
        
        } elseif ($filter == 'rejected') {
            $contractorsList = $contractors->where([ 'rejected_status' => 1])->findAll();
            $heading = 'Rejected Contractors';
        
        }
        elseif ($filter == 'total') {
            $contractorsList = $contractors->findAll();
            $heading = 'Total Contractors';
        
        } else {
            $contractorsList = $contractors->findAll();
            $heading = 'Total Contractors';
        }
        
        $data['contractor_heading'] = $heading;


        // Prepare data for the view
        $data = [
            'title' => 'Pixous - Contractors list',
            'contractors_menu_open' => 'menu-open',
            'contractors_menu_sidebar' => 'active',
            'Approveddata' => $contractors->where([ 'approved_status' => 2])->findAll(),
            'activeContractorsdata' => $contractors->where([ 'reneval_status' => 1])->findAll(),
            'terminateddata' => $contractors->where([ 'terminated_status' => 1])->findAll(),
            'contractors' => $contractorsList,
            'contractorsTotalcount' => $contractors->countAllResults(),
            'activeContractorsCount' => $contractors->where([ 'approved_status' => 2])->countAllResults(),
            'workingContractorsCount' => $contractors->where([ 'contractor_status' => 1])->countAllResults(),
            'unworkingContractorsCount' => $contractors->where([ 'contractor_status' => 0])->countAllResults(),
            'WaitingforApprovalContractorsCount' => $contractors->where([ 'approved_status' => 1])->countAllResults(),
            'TerminateContractorsCount' => $contractors->where('terminated_status', 1)->countAllResults(),
            'BlockedContractorsCount' => $contractors->where('blocked_status', 1)->countAllResults(),
            'RejectedContractorsCount' => $contractors->where('rejected_status', 1)->countAllResults(),
            'contractor_heading' => $heading, // Include heading here
            'sixmntContractorsCount' => $contractors
                ->where('contractor_status !=', 1)
                ->where('reneval_status', 1)
                ->where('valid_to <=', date('Y-m-d', strtotime('+6 months')))
                ->where('valid_to >', date('Y-m-d', strtotime('+3 months')))
                ->countAllResults(),
            'threemntContractorsCount' => $contractors
                ->where('contractor_status !=', 1)
                ->where('reneval_status', 1)
                ->where('valid_to <=', date('Y-m-d', strtotime('+3 months')))
                ->countAllResults(),
        ];

        $data['contractor_count'] = 
            (isset($data['activeContractorsCount']) ? (int)$data['activeContractorsCount'] : 0) +
            (isset($data['WaitingforApprovalContractorsCount']) ? (int)$data['WaitingforApprovalContractorsCount'] : 0) +
            (isset($data['TerminateContractorsCount']) ? (int)$data['TerminateContractorsCount'] : 0);
}
        // Render views based on session user type
        echo view('common/header', $data);
        if ($this->session->login_type != 5) {
            echo view('contractors/controctorApproval', $data);
        } else {
            if ($sess['contractor_id']) {
                $assignedTendors = $this->db->query('SELECT * FROM contractors_tenders WHERE contractor_id=' . $sess['contractor_id'])->getResult();
                $contractors = getContractorDetailsArray($sess['contractor_id']);
                $com_division = $contractors['contractor_company_division'];

                if ($assignedTendors) {
                    $tenArray = [];
                    foreach ($assignedTendors as $tender) {
                        $tenArray[] = $tender->tender_id;
                    }
                    $tenArray = implode(",", array_unique($tenArray));

                    $data['tendersAssigned'] = $this->db->query('SELECT * FROM tender_initiation WHERE tender_initiation_id IN (' . $tenArray . ') AND tender_last_date_submission >= CURDATE() AND ((tender_boq_amount < 20000000 AND tender_division = ' . $com_division . ') OR (tender_boq_amount >= 20000000)) ORDER BY tender_last_date_submission ASC')->getNumRows();
                } else {
                    $data['tendersAssigned'] = "";
                }
            }
            echo view('contractors/contractorHome', $data);
        }
        echo view('common/footer');
    }
    
    
    public function ContractorsReneval(){
          if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
         $session = session();
   
        $sess = $session->get();
        $db = \Config\Database::connect();
        $contractors = new ContractorsModel();
        $com_division = $sess['division'];
if ($com_division != ''  && $com_division != 'All') {
        $divisionArray = explode(',', $com_division);
        $escapedValues = array_map(function($val) use ($db) {
            return $db->escape(trim($val));
        }, $divisionArray);
    
        $divisionFilter = " WHERE c.contractor_division IN (" . implode(',', $escapedValues) . ")";
}
        // $divisionFilter = " WHERE c.contractor_division = " . $db->escape($com_division);
        
$today = date('Y-m-d');
$threeMonthsLater = date('Y-m-d', strtotime('+3 months'));
$sixMonthsLater = date('Y-m-d', strtotime('+6 months'));

$data = [
    'title' => 'Pixous - Contractors list', 
    'contractors_menu_open' => 'menu-open',
    'contractors_menu_sidebar' => 'active',
];

$filter = $this->request->getGet('filter');

if ($session->get('login_type') == 3 || $session->get('login_type') == 4 || $session->get('login_type') == 2) {
    
    // echo "test logu";
    $divisionArray = array_map('trim', explode(',', $com_division)); // Converts to array
   if (!empty($com_division)) {
    $contractorsQuery = $contractors
        ->where('approved_status', 2)
        ->whereIn('contractor_division', $divisionArray);
    }else{
        $contractorsQuery = $contractors
            ->where('approved_status', 2);
    }
    $contractorsQuery = $contractors
        ->where('approved_status', 2)
        ->whereIn('contractor_division', $divisionArray);

    if ($filter === 'threemonths') {
        $contractorsQuery
            ->where('valid_to >=', $today)
            ->where('valid_to <=', $threeMonthsLater);

        $heading = '3 Months Renewal Contractors';

    } elseif ($filter === 'sixmonths') {
        $contractorsQuery
            ->where('valid_to >', $threeMonthsLater)
            ->where('valid_to <=', $sixMonthsLater);

        $heading = '6 Months Renewal Contractors';

    } else {
        $contractorsQuery
            ->groupStart()
                ->groupStart()
                    ->where('valid_to >=', $today)
                    ->where('valid_to <=', $threeMonthsLater)
                ->groupEnd()
                ->orGroupStart()
                    ->where('valid_to >', $threeMonthsLater)
                    ->where('valid_to <=', $sixMonthsLater)
                ->groupEnd()
            ->groupEnd();

        $heading = 'Total Renewals';
    }

    // Final fetch with division filter applied
    $data['contractors'] = $contractorsQuery
        ->orderBy('contractor_created_at', 'DESC')
        ->findAll();

    $data['contractor_heading'] = $heading;

    // Apply division to all counts
    $data['activeContractorsCount'] = (clone $contractors)
        ->whereIn('contractor_division', $divisionArray)
        ->where('approved_status', 1)
        ->countAllResults();

    $data['inactiveContractorsCount'] = (clone $contractors)
        ->whereIn('contractor_division', $divisionArray)
        ->where('contractor_status !=', 1)
        ->countAllResults();

    $data['BlockContractorsCount'] = (clone $contractors)
        ->whereIn('contractor_division', $divisionArray)
        ->where('blocked_status', 1)
        ->countAllResults();

    $data['TerminateContractorsCount'] = (clone $contractors)
        ->whereIn('contractor_division', $divisionArray)
        ->where('terminated_status', 1)
        ->countAllResults();

    $data['WaitingforApprovalContractorsCount'] = (clone $contractors)
        ->whereIn('contractor_division', $divisionArray)
        ->where('reneval_status', 2)
        ->countAllResults();

    $data['threemntContractorsCount'] = (clone $contractors)
        ->whereIn('contractor_division', $divisionArray)
        ->where('approved_status', 2)
        ->where('valid_to >=', $today)
        ->where('valid_to <=', $threeMonthsLater)
        ->countAllResults();

    $data['sixmntContractorsCount'] = (clone $contractors)
        ->whereIn('contractor_division', $divisionArray)
        ->where('approved_status', 2)
        ->where('valid_to >', $threeMonthsLater)
        ->where('valid_to <=', $sixMonthsLater)
        ->countAllResults();

    $data['TotalRenewalValue'] = (int)($data['sixmntContractorsCount'] ?? 0) + (int)($data['threemntContractorsCount'] ?? 0);

    // Tenders data if contractor is logged in
    if (!empty($sess['contractor_id'])) {
        $contractor_id = $sess['contractor_id'];

        $data['tendersSubmitted'] = $db->query(
            "SELECT * FROM contractor_submitted_tenders WHERE contractor_id = ? ORDER BY submission_id DESC",
            [$contractor_id]
        )->getNumRows();

        $data['tendersAwarded'] = $db->query(
            "SELECT * FROM tender_session_info WHERE contractor_id = ? AND session_step_name = 'tender_award'",
            [$contractor_id]
        )->getNumRows();
    }
}
else
{
            // Base query
        $contractorsQuery = $contractors
            // ->where('contractor_status', 1)
            ->where('approved_status', 2);
        
        if ($filter === 'threemonths') {
            $contractorsQuery
                ->where('valid_to >=', $today)
                ->where('valid_to <=', $threeMonthsLater);
        
            $heading = '3 Months Renewal Contractors';
        
        } elseif ($filter === 'sixmonths') {
            $contractorsQuery
                ->where('valid_to >', $threeMonthsLater)
                ->where('valid_to <=', $sixMonthsLater);
        
            $heading = '6 Months Renewal Contractors';
        
        } else {
            // 'total' or default
            $contractorsQuery
                ->groupStart()
                    ->groupStart()
                        ->where('valid_to >=', $today)
                        ->where('valid_to <=', $threeMonthsLater)
                    ->groupEnd()
                    ->orGroupStart()
                        ->where('valid_to >', $threeMonthsLater)
                        ->where('valid_to <=', $sixMonthsLater)
                    ->groupEnd()
                ->groupEnd();
        
            $heading = 'Total Renewals';
        }
        
        // Final fetch
        $data['contractors'] = $contractorsQuery
            ->orderBy('contractor_created_at', 'DESC')
            ->findAll();
        
        $data['contractor_heading'] = $heading;




        //$data['contractor'] = $contractors->where('contractor_id =',$this->session->id)->getResult();
        // $data['contractors'] = $contractors->orderBy('contractor_created_at', 'DESC')->findAll();
        $data['activeContractorsCount'] = $contractors->where('approved_status',1)->countAllResults();
        $data['inactiveContractorsCount'] = $contractors->where('contractor_status !=',1)->countAllResults();
        $data['BlockContractorsCount'] = $contractors->where('blocked_status',1)->countAllResults();
        $data['TerminateContractorsCount'] = $contractors->where('terminated_status =',1)->countAllResults();
        $data['WaitingforApprovalContractorsCount'] = $contractors->where('reneval_status =',2)->countAllResults(); // 2-request 1-reneval request 0-
        
        // $data['sixmntContractorsCount'] = $contractors->where('contractor_status !=',1)->where('reneval_status =',1)->where('valid_to <=', $sixMonthsLater)->where('valid_to >', $threeMonthsLater)->countAllResults();
        // $data['threemntContractorsCount'] = $contractors->where('contractor_status !=',1)->where('reneval_status =',1)->where('valid_to <=', $threeMonthsLater)->countAllResults();
            // Contractors expiring in next 3 months
        $data['threemntContractorsCount'] = $contractors
            // ->where('contractor_status', 1)
            ->where('approved_status', 2)
            ->where('valid_to >=', $today)
            ->where('valid_to <=', $threeMonthsLater)
            ->countAllResults();
        
        // Contractors expiring between 3 and 6 months
        $data['sixmntContractorsCount'] = $contractors
            // ->where('contractor_status', 1)
            ->where('approved_status', 2)
            ->where('valid_to >', $threeMonthsLater)
            ->where('valid_to <=', $sixMonthsLater)
            ->countAllResults();
            
        $data['TotalRenewalValue'] = (int)($data['sixmntContractorsCount'] ?? 0) + (int)($data['threemntContractorsCount'] ?? 0);
        // $data['contractors'] = $contractorsList;

        if($sess['contractor_id']){
       // $data['tendersAssigned'] = $this->db->query('select * from contractors_tenders where contractor_id = '.$sess['contractor_id'])->getNumRows();
          
        // pr($sess);
        
        //$data['tendersAssigned'] = $this->db->query('select a.* from contractors_tenders a left join contractor_submitted_tenders b on a.contractor_id = b.contractor_id where a.contractor_id = '.$sess['contractor_id'].'')->getNumRows();
        
       $data['tendersSubmitted'] = $this->db->query("select * from contractor_submitted_tenders where contractor_id = '".$sess['contractor_id']."' order by submission_id DESC")->getNumRows();
       // $data['tendersSubmitted'] = 10;
          $data['tendersAwarded'] = $this->db->query("select * from tender_session_info where contractor_id = '".$sess['contractor_id']."' and session_step_name = 'tender_award'")->getNumRows();
        }
      }
        echo view('common/header',$data);
          if($this->session->login_type != 5){
            
               
            echo view('contractors/ContractorsReneval',$data);
        }else{
             if($sess['contractor_id']){
      $assignedTendors = $this->db->query('select * from contractors_tenders where contractor_id='.$sess['contractor_id'])->getResult();
      $contractors = getContractorDetailsArray($sess['contractor_id']);
         $com_division = $contractors['contractor_company_division'];
       if($assignedTendors)
        {
        // for($i=0;$i<count($assignedTendors);$i++){
        //     $tenArray .= $assignedTendors[$i]->tender_id.',';
            
        // }
        // $tenArray = rtrim($tenArray, ", ");
        // $tenArray =array_values(array_unique($tenArray));
        $tenArray = []; // Initialize as an array

        for ($i = 0; $i < count($assignedTendors); $i++) {
            $tenArray[] = $assignedTendors[$i]->tender_id; // Collect tender IDs in an array
        }
        
        // Remove duplicates and reindex the array
        $tenArray = array_values(array_unique($tenArray));
        
        // Convert array back to a comma-separated string
        $tenArray = implode(",", $tenArray);
        // pr($tenArray);
         //$assignedTendors = $this->db->query('select * from contractors_tenders where contractor_id='.$sess['contractor_id'])->getResult();
         
        $data['tendersAssigned'] = $this->db->query('select * from tender_initiation where tender_initiation_id in ('.$tenArray.') and tender_last_date_submission >= CURDATE()  AND ( (tender_boq_amount < 20000000 AND tender_division = '.$com_division.')  OR (tender_boq_amount >= 20000000)) order by tender_last_date_submission ASC' )->getNumRows();
        }else{
            $data['tendersAssigned'] = "";
        }
            
        //$data['tendersAssigned'] = $this->db->query('select a.* from contractors_tenders a left join contractor_submitted_tenders b on a.contractor_id = b.contractor_id where a.contractor_id = '.$sess['contractor_id'].'')->getNumRows();
        
        //$data['tendersSubmitted'] = $this->db->query("select * from contractor_submitted_tenders where contractor_id = '".$sess['contractor_id']."' order by submission_id DESC")->getNumRows();
       // $data['tendersSubmitted'] = 10;
        $tendersListCount = $this->db->query('select * from contractor_submitted_tenders where contractor_id = "'.$sess['contractor_id'].'" order by submission_id DESC')->getNumRows();
        $data['tendersSubmitted1'] = array();
        if($tendersListCount){
        $tendersList = $this->db->query('select * from contractor_submitted_tenders where contractor_id = "'.$sess['contractor_id'].'" order by submission_id DESC')->getResult();
     //pr($tendersList);
   
        for($i=0;$i<$tendersListCount;$i++){
           // pr($tendersList[$i]);
           //echo $tendersList[$i]->tender_id;
          // echo 'test<br>';
           if(isPaid($tendersList[$i]->tender_id,$sess['contractor_id'])){
           //  $data['appliedTenders'][$i]->appliedat = $tendersList[$i]->created_at;
    $data['tendersSubmitted1'][$i] = getTenderDetails($tendersList[$i]->tender_id); 
    //$data['appliedTenders'][$i]->created_at = '2023-03-'.rand(11,30).' 03:40:28';
       $builder = $this->db->table('contractor_submitted_tenders');
       $builder->select('*');
       $builder->where('contractor_id', $sess['contractor_id']);
       $builder->where('tender_id', $tendersList[$i]->tender_id);
       $cst =  $builder->get()->getRow();
     
    $data['tendersSubmitted1'][$i]->submittedDetails = $cst;
           }
        }
    }

        
          $data['tendersAwarded'] = $this->db->query("select * from tender_session_info where contractor_id = '".$sess['contractor_id']."' and session_step_name = 'tender_award'")->getNumRows();
        }
            $contractors = getContractorDetailsArray($sess['contractor_id']);
            
        $com_division = $contractors['contractor_company_division'];
        $com_district = $contractors['contractor_company_district'];
         $contractors['contractor_company_division'] = $this->getDivisionName($com_division);
       $contractors['contractor_company_district'] = $this->getDistrictName($com_district);
       
        // pr($data['contractors']);
            if($contractors):
              $data['contractors'] = $contractors;
              else:
                     $data['contractors'] = ""; 
                  endif;
            echo view('contractors/contractorHome',$data);  
        }
       
        echo view('common/footer');
         
    }
      public function ContractorsBlock(){
          if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
         $session = session();
        
        
// activity_type = 1 eligible,2 assigned,3 applied,4 awarded
 
        $sess = $session->get();
        $data['title'] = 'TAHDCO - Contractors list';
        $data['contractors_menu_open'] = 'menu-open';
        $data['contractors_menu_sidebar'] = 'active';
       
       //  $data['csrf'] = $this->get_csrf_nonce();
        $contractors = new ContractorsModel();
        $data['contractors'] =  $contractors->where(['contractor_status' => 0, 'blocked_status' => 1])->findAll();
        //$data['contractor'] = $contractors->where('contractor_id =',$this->session->id)->getResult();
        $today = date('Y-m-d');
        $threeMonthsLater = date('Y-m-d', strtotime('+3 months'));
        $sixMonthsLater = date('Y-m-d', strtotime('+6 months'));
        $data['activeContractorsCount'] = $contractors->where('approved_status',1)->countAllResults();
        $data['inactiveContractorsCount'] = $contractors->where([ 'blocked_status' => 1])->countAllResults();
        $data['BlockContractorsCount'] = $contractors->where('blocked_status',1)->countAllResults();
        $data['TerminateContractorsCount'] = $contractors->where('terminated_status =',1)->countAllResults();
        $data['WaitingforApprovalContractorsCount'] = $contractors->where('reneval_status =',2)->countAllResults(); // 2-request 1-reneval request 0-
        $data['sixmntContractorsCount'] = $contractors->where('reneval_status =',1)->where('valid_to <=', $sixMonthsLater)->where('valid_to >', $threeMonthsLater)->countAllResults();
        $data['threemntContractorsCount'] = $contractors->where('reneval_status =',1)->where('valid_to <=', $threeMonthsLater)->countAllResults();
        if($sess['contractor_id']){
       // $data['tendersAssigned'] = $this->db->query('select * from contractors_tenders where contractor_id = '.$sess['contractor_id'])->getNumRows();
          
        // pr($sess);
        
        //$data['tendersAssigned'] = $this->db->query('select a.* from contractors_tenders a left join contractor_submitted_tenders b on a.contractor_id = b.contractor_id where a.contractor_id = '.$sess['contractor_id'].'')->getNumRows();
        
       $data['tendersSubmitted'] = $this->db->query("select * from contractor_submitted_tenders where contractor_id = '".$sess['contractor_id']."' order by submission_id DESC")->getNumRows();
       // $data['tendersSubmitted'] = 10;
          $data['tendersAwarded'] = $this->db->query("select * from tender_session_info where contractor_id = '".$sess['contractor_id']."' and session_step_name = 'tender_award'")->getNumRows();
        }
        echo view('common/header',$data);
          if($this->session->login_type != 5){
            
               
            echo view('contractors/ContractorsBlock',$data);
        }else{
             if($sess['contractor_id']){
      $assignedTendors = $this->db->query('select * from contractors_tenders where contractor_id='.$sess['contractor_id'])->getResult();
      $contractors = getContractorDetailsArray($sess['contractor_id']);
         $com_division = $contractors['contractor_company_division'];
       if($assignedTendors)
        {
        // for($i=0;$i<count($assignedTendors);$i++){
        //     $tenArray .= $assignedTendors[$i]->tender_id.',';
            
        // }
        // $tenArray = rtrim($tenArray, ", ");
        // $tenArray =array_values(array_unique($tenArray));
        $tenArray = []; // Initialize as an array

        for ($i = 0; $i < count($assignedTendors); $i++) {
            $tenArray[] = $assignedTendors[$i]->tender_id; // Collect tender IDs in an array
        }
        
        // Remove duplicates and reindex the array
        $tenArray = array_values(array_unique($tenArray));
        
        // Convert array back to a comma-separated string
        $tenArray = implode(",", $tenArray);
        // pr($tenArray);
         //$assignedTendors = $this->db->query('select * from contractors_tenders where contractor_id='.$sess['contractor_id'])->getResult();
         
        $data['tendersAssigned'] = $this->db->query('select * from tender_initiation where tender_initiation_id in ('.$tenArray.') and tender_last_date_submission >= CURDATE()  AND ( (tender_boq_amount < 20000000 AND tender_division = '.$com_division.')  OR (tender_boq_amount >= 20000000)) order by tender_last_date_submission ASC' )->getNumRows();
        }else{
            $data['tendersAssigned'] = "";
        }
            
        //$data['tendersAssigned'] = $this->db->query('select a.* from contractors_tenders a left join contractor_submitted_tenders b on a.contractor_id = b.contractor_id where a.contractor_id = '.$sess['contractor_id'].'')->getNumRows();
        
        //$data['tendersSubmitted'] = $this->db->query("select * from contractor_submitted_tenders where contractor_id = '".$sess['contractor_id']."' order by submission_id DESC")->getNumRows();
       // $data['tendersSubmitted'] = 10;
        $tendersListCount = $this->db->query('select * from contractor_submitted_tenders where contractor_id = "'.$sess['contractor_id'].'" order by submission_id DESC')->getNumRows();
        $data['tendersSubmitted1'] = array();
        if($tendersListCount){
        $tendersList = $this->db->query('select * from contractor_submitted_tenders where contractor_id = "'.$sess['contractor_id'].'" order by submission_id DESC')->getResult();
     //pr($tendersList);
   
        for($i=0;$i<$tendersListCount;$i++){
           // pr($tendersList[$i]);
           //echo $tendersList[$i]->tender_id;
          // echo 'test<br>';
           if(isPaid($tendersList[$i]->tender_id,$sess['contractor_id'])){
           //  $data['appliedTenders'][$i]->appliedat = $tendersList[$i]->created_at;
    $data['tendersSubmitted1'][$i] = getTenderDetails($tendersList[$i]->tender_id); 
    //$data['appliedTenders'][$i]->created_at = '2023-03-'.rand(11,30).' 03:40:28';
       $builder = $this->db->table('contractor_submitted_tenders');
       $builder->select('*');
       $builder->where('contractor_id', $sess['contractor_id']);
       $builder->where('tender_id', $tendersList[$i]->tender_id);
       $cst =  $builder->get()->getRow();
     
    $data['tendersSubmitted1'][$i]->submittedDetails = $cst;
           }
        }
    }

        
          $data['tendersAwarded'] = $this->db->query("select * from tender_session_info where contractor_id = '".$sess['contractor_id']."' and session_step_name = 'tender_award'")->getNumRows();
        }
            $contractors = getContractorDetailsArray($sess['contractor_id']);
            
        $com_division = $contractors['contractor_company_division'];
        $com_district = $contractors['contractor_company_district'];
         $contractors['contractor_company_division'] = $this->getDivisionName($com_division);
       $contractors['contractor_company_district'] = $this->getDistrictName($com_district);
        // pr($data['contractors']);
            if($contractors):
              $data['contractors'] = $contractors;
              else:
                     $data['contractors'] = ""; 
                  endif;
            echo view('contractors/contractorHome',$data);  
        }
       
        echo view('common/footer');
         
    }
      public function ContractorsHistory(){
          if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
         $session = session();
        
        
// activity_type = 1 eligible,2 assigned,3 applied,4 awarded
 
        $sess = $session->get();
        $data['title'] = 'TAHDCO - Contractors list';
        $data['contractors_menu_open'] = 'menu-open';
        $data['contractors_menu_sidebar'] = 'active';
       
       //  $data['csrf'] = $this->get_csrf_nonce();
        $contractors = new ContractorsModel();
        $data['contractors'] = $contractors->orderBy('contractor_created_at', 'DESC')->findAll();
        //$data['contractor'] = $contractors->where('contractor_id =',$this->session->id)->getResult();
        $today = date('Y-m-d');
        $threeMonthsLater = date('Y-m-d', strtotime('+3 months'));
        $sixMonthsLater = date('Y-m-d', strtotime('+6 months'));
        $data['activeContractorsCount'] = $contractors->where('contractor_status',1)->where('approved_status',1)->countAllResults();
        $data['inactiveContractorsCount'] = $contractors->where('contractor_status !=',1)->countAllResults();
        $data['BlockContractorsCount'] = $contractors->where('contractor_status !=',1)->where('blocked_status',1)->countAllResults();
        $data['TerminateContractorsCount'] = $contractors->where('contractor_status !=',1)->where('terminated_status =',1)->countAllResults();
        $data['WaitingforApprovalContractorsCount'] = $contractors->where('contractor_status !=',1)->where('reneval_status =',2)->countAllResults(); // 2-request 1-reneval request 0-
        $data['sixmntContractorsCount'] = $contractors->where('contractor_status !=',1)->where('reneval_status =',1)->where('valid_to <=', $sixMonthsLater)->where('valid_to >', $threeMonthsLater)->countAllResults();
        $data['threemntContractorsCount'] = $contractors->where('contractor_status !=',1)->where('reneval_status =',1)->where('valid_to <=', $threeMonthsLater)->countAllResults();
        if($sess['contractor_id']){
       // $data['tendersAssigned'] = $this->db->query('select * from contractors_tenders where contractor_id = '.$sess['contractor_id'])->getNumRows();
          
        // pr($sess);
        
        //$data['tendersAssigned'] = $this->db->query('select a.* from contractors_tenders a left join contractor_submitted_tenders b on a.contractor_id = b.contractor_id where a.contractor_id = '.$sess['contractor_id'].'')->getNumRows();
        
       $data['tendersSubmitted'] = $this->db->query("select * from contractor_submitted_tenders where contractor_id = '".$sess['contractor_id']."' order by submission_id DESC")->getNumRows();
       // $data['tendersSubmitted'] = 10;
          $data['tendersAwarded'] = $this->db->query("select * from tender_session_info where contractor_id = '".$sess['contractor_id']."' and session_step_name = 'tender_award'")->getNumRows();
        }
        echo view('common/header',$data);
          if($this->session->login_type != 5){
            
               
            echo view('contractors/ContractorsHistory',$data);
        }else{
             if($sess['contractor_id']){
      $assignedTendors = $this->db->query('select * from contractors_tenders where contractor_id='.$sess['contractor_id'])->getResult();
      $contractors = getContractorDetailsArray($sess['contractor_id']);
         $com_division = $contractors['contractor_company_division'];
       if($assignedTendors)
        {
        // for($i=0;$i<count($assignedTendors);$i++){
        //     $tenArray .= $assignedTendors[$i]->tender_id.',';
            
        // }
        // $tenArray = rtrim($tenArray, ", ");
        // $tenArray =array_values(array_unique($tenArray));
        $tenArray = []; // Initialize as an array

        for ($i = 0; $i < count($assignedTendors); $i++) {
            $tenArray[] = $assignedTendors[$i]->tender_id; // Collect tender IDs in an array
        }
        
        // Remove duplicates and reindex the array
        $tenArray = array_values(array_unique($tenArray));
        
        // Convert array back to a comma-separated string
        $tenArray = implode(",", $tenArray);
        // pr($tenArray);
         //$assignedTendors = $this->db->query('select * from contractors_tenders where contractor_id='.$sess['contractor_id'])->getResult();
         
        $data['tendersAssigned'] = $this->db->query('select * from tender_initiation where tender_initiation_id in ('.$tenArray.') and tender_last_date_submission >= CURDATE()  AND ( (tender_boq_amount < 20000000 AND tender_division = '.$com_division.')  OR (tender_boq_amount >= 20000000)) order by tender_last_date_submission ASC' )->getNumRows();
        }else{
            $data['tendersAssigned'] = "";
        }
            
        //$data['tendersAssigned'] = $this->db->query('select a.* from contractors_tenders a left join contractor_submitted_tenders b on a.contractor_id = b.contractor_id where a.contractor_id = '.$sess['contractor_id'].'')->getNumRows();
        
        //$data['tendersSubmitted'] = $this->db->query("select * from contractor_submitted_tenders where contractor_id = '".$sess['contractor_id']."' order by submission_id DESC")->getNumRows();
       // $data['tendersSubmitted'] = 10;
        $tendersListCount = $this->db->query('select * from contractor_submitted_tenders where contractor_id = "'.$sess['contractor_id'].'" order by submission_id DESC')->getNumRows();
        $data['tendersSubmitted1'] = array();
        if($tendersListCount){
        $tendersList = $this->db->query('select * from contractor_submitted_tenders where contractor_id = "'.$sess['contractor_id'].'" order by submission_id DESC')->getResult();
     //pr($tendersList);
   
        for($i=0;$i<$tendersListCount;$i++){
           // pr($tendersList[$i]);
           //echo $tendersList[$i]->tender_id;
          // echo 'test<br>';
           if(isPaid($tendersList[$i]->tender_id,$sess['contractor_id'])){
           //  $data['appliedTenders'][$i]->appliedat = $tendersList[$i]->created_at;
    $data['tendersSubmitted1'][$i] = getTenderDetails($tendersList[$i]->tender_id); 
    //$data['appliedTenders'][$i]->created_at = '2023-03-'.rand(11,30).' 03:40:28';
       $builder = $this->db->table('contractor_submitted_tenders');
       $builder->select('*');
       $builder->where('contractor_id', $sess['contractor_id']);
       $builder->where('tender_id', $tendersList[$i]->tender_id);
       $cst =  $builder->get()->getRow();
     
    $data['tendersSubmitted1'][$i]->submittedDetails = $cst;
           }
        }
    }

        
          $data['tendersAwarded'] = $this->db->query("select * from tender_session_info where contractor_id = '".$sess['contractor_id']."' and session_step_name = 'tender_award'")->getNumRows();
        }
            $contractors = getContractorDetailsArray($sess['contractor_id']);
            
        $com_division = $contractors['contractor_company_division'];
        $com_district = $contractors['contractor_company_district'];
         $contractors['contractor_company_division'] = $this->getDivisionName($com_division);
       $contractors['contractor_company_district'] = $this->getDistrictName($com_district);
        // pr($data['contractors']);
            if($contractors):
              $data['contractors'] = $contractors;
              else:
                     $data['contractors'] = ""; 
                  endif;
            echo view('contractors/contractorHome',$data);  
        }
       
        echo view('common/footer');
         
    }
     /*public function get_csrf_nonce()
    {
        
        $key = random_string('alnum', 8);
        $value = random_string('alnum', 20);
        $this->session->setFlashdata('csrfkey', $key);
        $this->session->setFlashdata('csrfvalue', $value);

        return [$key => $value];
    }*/
     
    
  
    // show single user
    public function singleUser($id = null){
        if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
        //die($id);
       $contractorsModel = new ContractorsModel();
        $data['contractor'] = $contractorsModel->where('contractor_id', $id)->first();
        // pr($data);die();
        $conArr = $data['contractor'];
        $condivID = $conArr['contractor_division'];
        $condistrictID = $conArr['contractor_district'];
        $concommunityID = $conArr['contractor_community'];
        $concategoryID = $conArr['contractor_category'];
        $conclassID = $conArr['contractor_class'];
        $congenderID = $conArr['contractor_gender'];
        $com_division = $conArr['contractor_company_division'];
        $com_district = $conArr['contractor_company_district'];
         $data['contractor'] = getContractorDetailsArray($id);
        $data['contractor']['contractorDivision'] = $this->getDivisionName($condivID);
        $data['contractor']['contractorDistrict'] = $this->getDistrictName($condistrictID);
        $data['contractor']['contractor_company_division'] = $this->getDivisionName($com_division);
        $data['contractor']['contractor_company_district'] = $this->getDistrictName($com_district);
        $data['contractor']['contractorCommunity'] = $this->getCommunityName($concommunityID);
        $data['contractor']['contractorCategory'] = $this->getCategoryName($concategoryID);
        $data['contractor']['contractorClass1'] = $this->getClassName($conclassID);
        $data['contractor']['contractorGender'] = $this->getGenderName($congenderID);
        
        // pr($data['contractor']['contractor_company_district']);
          echo view('common/header',$data);
        echo view('contractors/contractorSingle',$data);
         echo view('common/footer');
        
    }
    
 
    
   public function getDivisionName($divid){
       if(!empty($divid)){
       return $this->db->query('select * from divisions where division_id='.$divid)->getRow()->division_name;
       }else{
    return "";
       }
   }
   
   public function getDistrictName($id){
       
       if(!empty($id)){
      return $this->db->query('select * from districts where district_id='.$id)->getRow()->district_name;
       }else{
    return "";
       }
   }
    public function getDistrictCode($id){
       
       if(!empty($id)){
      return $this->db->query('select * from districts where district_id='.$id)->getRow()->district_code;
       }else{
    return "";
       }
   }
   //11-03-2025 Route getScheme Loganathan R
   
   public function getScheme1()
    { echo "Logu ";
    echo "SELECT * FROM scheme WHERE ActiveStatus = 1 ORDER BY Sname ASC";
       
       $data['scheme'] = $this->db->query("SELECT * FROM scheme WHERE ActiveStatus = 1 ORDER BY Sname ASC")->getResultArray();
       Print_r($data['scheme']);
        return json_encode($data['scheme']);
    }
public function getScheme()
{
    try {
        $builder = $this->db->table('scheme');
        if ($this->db->fieldExists('ActiveStatus', 'scheme')) {
            $builder->where('ActiveStatus', 1);
        } elseif ($this->db->fieldExists('active_status', 'scheme')) {
            $builder->where('active_status', 1);
        }
        $schemes = $builder->orderBy('Sname', 'ASC')->get()->getResultArray();
        return $this->response->setJSON($schemes);
    } catch (\Throwable $e) {
        return $this->response->setJSON([]);
    }
}

   
   public function getCommunityName($id){
       
       if(!empty($id)){
      return $this->db->query('select * from community where community_id='.$id)->getRow()->community_name;
       }else{
    return "";
       }
   }
   
    public function getCategoryName($id){
       
       if(!empty($id)){
      return $this->db->query('select * from contractor_category where category_id='.$id)->getRow()->category_name;
       }else{
    return "";
       }
   }
   
    public function getClassName($id){
       
       if(!empty($id)){
      return $this->db->query('select * from contractor_class where class_id='.$id)->getRow()->class_name;
       }else{
    return "";
       }
   }
    public function getGenderName($id){
       
       if(!empty($id)){
      return $this->db->query('select * from gender where gender_id='.$id)->getRow()->gender;
       }else{
    return "";
       }
   }
   
   public function setTendersession(){
    $request = service('request');
    $postData = $request->getPost();
    $session = session();
    $session->set('tenderID', $postData['tenderSessionID']);
    //return redirect()->route('viewAndapplyTender'); 

   }
   public function setTendersessionUR(){
    $request = service('request');
    $postData = $request->getPost();
    $session = session();
    $session->set('tenderID', $postData['tenderSessionID']);
    //  return redirect()->route('viewAndapplyTenderUR'); 

   }
    public function viewAndapplyTender(){
      
          /*if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }*/

        $request = service('request');
        $postData = $request->getGet();
       // $tid = $postData['tenderSessionID']; 
        $session = session();
        $sess = $session->get();
        // print_r($sess);
        // die();
       // $session->set('tenderID', $postData['tenderSessionID']);
        $tid = $_SESSION['tenderID'];
       // pr($tid);
       // die();
       if($this->request->getMethod() == 'post'){

       $tid = $_SESSION['tenderID'];
      //  $postData1 = $request->getPost();
       // pr($postData1); die();
        // $tid = 54;
        $data['title'] = 'TAHDCO - Contractors list';
        $data['contractors_menu_open'] = 'menu-open';
        $data['contractors_menu_sidebar'] = 'active';
       //  $data['csrf'] = $this->get_csrf_nonce();
        $contractors = new ContractorsModel();
        $data['contractors'] = $contractors->orderBy('contractor_id', 'DESC')->findAll();
        //$data['contractor'] = $contractors->where('contractor_id =',$this->session->id)->getResult();
        $data['tender'] = getTenderDetails($tid);
        echo "select * from boq_materials where tender_initiation_id=".$tid;
        $boqcnt = $this->db->query("select * from boq_materials where tender_initiation_id=".$tid)->getNumRows();
        if($boqcnt){
            $boqDetails = $this->db->query("select * from boq_materials where tender_initiation_id=".$tid)->getResult();
          $data['tender']->boqDetails =  $boqDetails; 
        }
         $data['contractorDetail'] = getContractorDetails($sess['contractor_id']);
        $data['activeContractorsCount'] = $contractors->where('contractor_status',1)->countAllResults();
       // $data['paymentResponse'] = $postData1;
        echo view('common/header',$data);
        echo view('contractors/viewandApply',$data);  
        echo view('common/footer');

       // pr($postData1);die();
       }
        if(!empty($tid)){
        $data['title'] = 'TAHDCO - Contractors list';
        $data['contractors_menu_open'] = 'menu-open';
        $data['contractors_menu_sidebar'] = 'active';
       //  $data['csrf'] = $this->get_csrf_nonce();
        $contractors = new ContractorsModel();
        $data['contractors'] = $contractors->orderBy('contractor_id', 'DESC')->findAll();
        //$data['contractor'] = $contractors->where('contractor_id =',$this->session->id)->getResult();
        $data['tender'] = getTenderDetails($tid);
        $boqcnt = $this->db->query("select * from boq_materials where tender_initiation_id=".$tid)->getNumRows();
        if($boqcnt){
            $boqDetails = $this->db->query("select * from boq_materials where tender_initiation_id=".$tid)->getResult();
          $data['tender']->boqDetails =  $boqDetails; 
        }
         $data['contractorDetail'] = getContractorDetails($sess['contractor_id']);
        $data['activeContractorsCount'] = $contractors->where('contractor_status',1)->countAllResults();
        echo view('common/header',$data);
        echo view('contractors/viewandApply',$data);  
        echo view('common/footer');
        }else{
           return redirect()->route('eligibletoApply'); 
        }
         
    }
    public function viewAndapplyTenderUR(){
      
        
        $request = service('request');
        $postData = $request->getGet();
       
        $session = session();
        $sess = $session->get();
       
    //   print_r($sess);
       $tid=$_SESSION['tenderID'];
       
       if(!empty($tid)){
       $data = [
        'title' => 'Pixous - Create Contractor',
        'contractors_menu_open' => 'menu-open',
        'contractors_menu_load' => 'active',
        'divisions' => $this->db->query('SELECT * FROM divisions ORDER BY division_name ASC')->getResult(),
        'districts' => $this->db->query('SELECT * FROM districts ORDER BY district_name ASC')->getResult(),
        'districts1' => $this->db->query('SELECT * FROM districts ORDER BY district_name ASC')->getResult(),
        'community' => $this->db->query('SELECT * FROM community ORDER BY community_id ASC')->getResult(),
        'caste' => $this->db->query('SELECT * FROM caste ORDER BY caste_id ASC')->getResult(),
        'category' => $this->db->query('SELECT * FROM contractor_category ORDER BY category_name ASC')->getResult(),
        'class1' => $this->db->query('SELECT * FROM contractor_class ORDER BY class_name ASC')->getResult(),
        'gender' => $this->db->query('SELECT * FROM gender ORDER BY gender_id ASC')->getResult()
    ];
       //  $data['csrf'] = $this->get_csrf_nonce();
        
        //$data['contractor'] = $contractors->where('contractor_id =',$this->session->id)->getResult();
        $data['tender'] = getTenderDetails($tid);
        $boqcnt = $this->db->query("select * from boq_materials where tender_initiation_id=".$tid)->getNumRows();
        if($boqcnt){
            $boqDetails = $this->db->query("select * from boq_materials where tender_initiation_id=".$tid)->getResult();
          $data['tender']->boqDetails =  $boqDetails; 
        }
        
        echo view('common/header',$data);
        echo view('contractors/viewandApplyUR',$data);  
        echo view('common/footer');
        }else{
           return redirect()->route('eligibletoApplyUR'); 
        }
         
    } 
    
   
    public function appliedSubmitted(){
            
        $session = session();
        $request = service('request');
      $postData = $request->getPost();
      $insertId='';
   
     helper(['form']);
     
    //   $sess = $session->get();
    // $sess = $session->get(); 

        $id = $session->get('id');
        $contractor_id = $session->get('contractor_id');

        if (empty($id) || empty($contractor_id)) { 

        $contractorCode = cfg('numbering.contractor_prefix') . '/UR/COI/2026/A-IA/' . str_pad(rand(11111, 99999), 5, '0', STR_PAD_LEFT);
    
        $postData['contractor_number'] = $contractorCode;
        //added division,district
        $postData['contractor_category'] = 1;
        $postData['contractor_class'] = 6;
        $postData['contractor_division'] = 2;
        $postData['contractor_district'] = 10;
        $postData['contractor_status'] = 1;
        $postData['approved_status'] = 2;
        $postData['contractor_date_of_registration'] = date('Y-m-d');
        $postData['contractor_companyname']=strtolower(str_replace(' ', '_', $postData['contractor_name']));
        $postData['contractor_name']=strtolower(str_replace(' ', '_', $postData['contractor_name']));
    
        $contractorsModel = new ContractorsModel();
    
        if ($contractorsModel->insert($postData)) {
   
            $insertId = $contractorsModel->getInsertID();
    
            $plainPassword = rand(10000000, 99999999);
            $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
    
            $username = strtolower(str_replace(' ', '_', $postData['contractor_name']));
    
            $userData = [
                'username'          => $username,
                'useremail'         => trim($postData['contractor_email']),
                'usermobile'        => trim($postData['contractor_mobile']),
                'usertype'          => 5,
                'userpassword'      => $hashedPassword,
                'userstatus'        => 1,
                'usercreated_by'    => $sessData['id'] ?? NULL,
                'contractor_ref_id' => $insertId
            ];
    
           $status = $this->auth_model->insert($userData);
    
           
    
          
          
             $tenderData = [
                   
                    'contractor_id'        => $insertId,
                    'tender_id'            => trim($postData['tenderid']),
                    'tender_assigned'      => 1,
                    'tender_assigned_date' => NULL,
                    'tender_applied'       => 1,
                    'tender_applied_date'  => date('Y-m-d H:i:s'),
                    'tender_awarded'       => 0,
                    'tender_awarded_date'  => NULL,
                    'created_by'           => 1,
                    'created_at'           => date('Y-m-d H:i:s')
                ];
        
        $status22 = $this->db->table('contractors_tenders')->insert($tenderData);
       
        }
    }
            
        
    // $sess = $session->get();

         $sess['contractor_id'] = $contractor_id ?: $insertId;
// echo $sess['contractor_id'];
          if($postData['bidTypeValue']==1){
         
           /* Start single_live_certificate Document upload */ 
             if($this->request->getFiles('single_live_certificate')) {
                 $single_live_certificate = $this->request->getFiles('single_live_certificate');
                 $single_live_certificate = $single_live_certificate['single_live_certificate'][0];
                   
                 if ($single_live_certificate->isValid() && ! $single_live_certificate->hasMoved()){
                 $single_live_certificate_projectFileName = 'singleLive_'.$single_live_certificate->getRandomName();
                  $single_live_certificate->move('../public/uploads/liveCertificate', $single_live_certificate_projectFileName);
                
                  $single_live_certificate1 = [
              'tender_id' => $postData['tenderid'],
              'document_name' => $single_live_certificate_projectFileName,
              'path' => 'uploads/liveCertificate',
              'reference_type' => 'contractor_submission',
              'document_type' => 'liveCertificate',
              'module_name' => 'contractor',
              'created_by' => $sess['contractor_id']
              
              ];
              $this->db->table('tender_documents')->insert($single_live_certificate1);
             }
            }
            
            
              /* Start single_work_experience Document upload */ 
              if($this->request->getFiles('single_work_experience')) {
               
                 $single_work_experience = $this->request->getFiles('single_work_experience');
                 $single_work_experience = $single_work_experience['single_work_experience'][0];
                   
                 if ($single_work_experience->isValid() && ! $single_work_experience->hasMoved()){
                 $single_work_experience_FileName = 'singleworkExp_'.$single_work_experience->getRandomName();
                  $single_work_experience->move('../public/uploads/workExp', $single_work_experience_FileName);
                
                  $single_work_experience1 = [
              'tender_id' => $postData['tenderid'],
              'document_name' => $single_work_experience_FileName,
              'path' => 'uploads/workExp',
              'reference_type' => 'contractor_submission',
              'document_type' => 'workExp',
              'module_name' => 'contractor',
              'created_by' => $sess['contractor_id']
              
              ];
              $this->db->table('tender_documents')->insert($single_work_experience1);
             }
            }
            
            
              /* Start single_annual_turnover Document upload */ 
           if($this->request->getFiles('single_annual_turnover')) {
               
                 $single_annual_turnover = $this->request->getFiles('single_annual_turnover');
                 $single_annual_turnover = $single_annual_turnover['single_annual_turnover'][0];
                   
                 if ($single_annual_turnover->isValid() && ! $single_annual_turnover->hasMoved()){
                 $single_annual_turnover_FileName = 'singleannualTurnover_'.$single_annual_turnover->getRandomName();
                  $single_annual_turnover->move('../public/uploads/annualTurnover', $single_annual_turnover_FileName);
                
                  $single_annual_turnover1 = [
              'tender_id' => $postData['tenderid'],
              'document_name' => $single_annual_turnover_FileName,
              'path' => 'uploads/annualTurnover',
              'reference_type' => 'contractor_submission',
              'document_type' => 'annualTurnover',
              'module_name' => 'contractor',
              'created_by' => $sess['contractor_id']
              
              ];
              $this->db->table('tender_documents')->insert($single_annual_turnover1);
             }
            } 
            
            
            
             /* Start single_emd Document upload */ 
          /* if($this->request->getFiles('single_emd')) {
               
                 $single_emd = $this->request->getFiles('single_emd');
                 $single_emd = $single_emd['single_emd'][0];
                   
                 if ($single_emd->isValid() && ! $single_emd->hasMoved()){
                 $single_emd_FileName = 'singleemd_'.$single_emd->getRandomName();
                  $single_emd->move('../public/uploads/emd', $single_emd_FileName);
                
                  $single_emd1 = [
              'tender_id' => $postData['tenderid'],
              'document_name' => $single_emd_FileName,
              'path' => 'uploads/emd',
              'reference_type' => 'contractor_submission',
              'document_type' => 'emd',
              'module_name' => 'contractor',
              'created_by' => $sess['contractor_id']
              
              ];
              $this->db->table('tender_documents')->insert($single_emd1);
             }
            } 
            */
            
            
            
          }else{ // if 2 cover
   
          /* Start twocover_live_certificate Document upload */ 
            if($this->request->getFiles('twocover_live_certificate')) {
               
                 $twocover_live_certificate = $this->request->getFiles('twocover_live_certificate');
                 $twocover_live_certificate = $twocover_live_certificate['twocover_live_certificate'][0];
                   
                 if ($twocover_live_certificate->isValid() && ! $twocover_live_certificate->hasMoved()){
                 $twocover_live_certificateFileName = 'twocoverLive_'.$twocover_live_certificate->getRandomName();
                  $twocover_live_certificate->move('../public/uploads/liveCertificate', $twocover_live_certificateFileName);
                
                  $twocover_live_certificate1 = [
              'tender_id' => $postData['tenderid'],
              'document_name' => $twocover_live_certificateFileName,
              'path' => 'uploads/liveCertificate',
              'reference_type' => 'contractor_submission',
              'document_type' => 'liveCertificate',
               'module_name' => 'contractor',
              'created_by' => $sess['contractor_id']
              
              ];
              $this->db->table('tender_documents')->insert($twocover_live_certificate1);
             }
            }
            
                /* Start twocover_work_experience Document upload */ 
            if($this->request->getFiles('twocover_work_experience')) {
               
                 $twocover_work_experience = $this->request->getFiles('twocover_work_experience');
                 $twocover_work_experience = $twocover_work_experience['twocover_work_experience'][0];
                   
                 if ($twocover_work_experience->isValid() && ! $twocover_work_experience->hasMoved()){
                 $twocover_work_experienceFileName = 'twocoverworkExp_'.$twocover_work_experience->getRandomName();
                  $twocover_work_experience->move('../public/uploads/workExp', $twocover_work_experienceFileName);
                
                  $twocover_work_experience1 = [
              'tender_id' => $postData['tenderid'],
              'document_name' => $twocover_work_experienceFileName,
              'path' => 'uploads/workExp',
              'reference_type' => 'contractor_submission',
              'document_type' => 'workExp',
               'module_name' => 'contractor',
              'created_by' => $sess['contractor_id']
              
              ];
              $this->db->table('tender_documents')->insert($twocover_work_experience1);
             }
            }
            
            
                /* Start twocover_annual_turnover Document upload */ 
            if($this->request->getFiles('twocover_annual_turnover')) {
               
                 $twocover_annual_turnover = $this->request->getFiles('twocover_annual_turnover');
                 $twocover_annual_turnover = $twocover_annual_turnover['twocover_annual_turnover'][0];
                   
                 if ($twocover_annual_turnover->isValid() && ! $twocover_annual_turnover->hasMoved()){
                 $twocover_annual_turnoverFileName = 'twocoverannualTurnover_'.$twocover_annual_turnover->getRandomName();
                  $twocover_annual_turnover->move('../public/uploads/annualTurnover', $twocover_annual_turnoverFileName);
                
                  $twocover_annual_turnover1 = [
              'tender_id' => $postData['tenderid'],
              'document_name' => $twocover_annual_turnoverFileName,
              'path' => 'uploads/annualTurnover',
              'reference_type' => 'contractor_submission',
              'document_type' => 'annualTurnover',
               'module_name' => 'contractor',
              'created_by' => $sess['contractor_id']
              
              ];
              $this->db->table('tender_documents')->insert($twocover_annual_turnover1);
             }
            }
            
            
                /* Start twocover_emd Document upload */ 
           /* if($this->request->getFiles('twocover_emd')) {
               
                 $twocover_emd = $this->request->getFiles('twocover_emd');
                 $twocover_emd = $twocover_emd['twocover_emd'][0];
                   
                 if ($twocover_emd->isValid() && ! $twocover_emd->hasMoved()){
                 $twocover_emdFileName = 'twocoveremd_'.$twocover_emd->getRandomName();
                  $twocover_emd->move('../public/uploads/emd', $twocover_emdFileName);
                
                  $twocover_emd1 = [
              'tender_id' => $postData['tenderid'],
              'document_name' => $twocover_emdFileName,
              'path' => 'uploads/emd',
              'reference_type' => 'contractor_submission',
              'document_type' => 'emd',
               'module_name' => 'contractor',
              'created_by' => $sess['contractor_id']
              
              ];
              $this->db->table('tender_documents')->insert($twocover_emd1);
             }
            }*/
            
                /* Start twocover_share_capital Document upload */ 
            if($this->request->getFiles('twocover_share_capital')) {
               
                 $twocover_share_capital = $this->request->getFiles('twocover_share_capital');
                 $twocover_share_capital = $twocover_share_capital['twocover_share_capital'][0];
                   
                 if ($twocover_share_capital->isValid() && ! $twocover_share_capital->hasMoved()){
                 $twocover_share_capitalFileName = 'twocovershareCapital_'.$twocover_share_capital->getRandomName();
                  $twocover_share_capital->move('../public/uploads/shareCapital', $twocover_share_capitalFileName);
                
                  $twocover_share_capital1 = [
              'tender_id' => $postData['tenderid'],
              'document_name' => $twocover_share_capitalFileName,
              'path' => 'uploads/shareCapital',
              'reference_type' => 'contractor_submission',
              'document_type' => 'shareCapital',
               'module_name' => 'contractor',
              'created_by' => $sess['contractor_id']
              
              ];
              $this->db->table('tender_documents')->insert($twocover_share_capital1);
             }
            }
            
                /* Start twocover_contract_history Document upload */ 
            if($this->request->getFiles('twocover_contract_history')) {
               
                 $twocover_contract_history = $this->request->getFiles('twocover_contract_history');
                 $twocover_contract_history = $twocover_contract_history['twocover_contract_history'][0];
                   
                 if ($twocover_contract_history->isValid() && ! $twocover_contract_history->hasMoved()){
                 $twocover_contract_historyFileName = 'twocovercontractHistory_'.$twocover_contract_history->getRandomName();
                  $twocover_contract_history->move('../public/uploads/contractHistory', $twocover_contract_historyFileName);
                
                  $twocover_contract_history1 = [
              'tender_id' => $postData['tenderid'],
              'document_name' => $twocover_contract_historyFileName,
              'path' => 'uploads/contractHistory',
              'reference_type' => 'contractor_submission',
              'document_type' => 'contractHistory',
               'module_name' => 'contractor',
              'created_by' => $sess['contractor_id']
              
              ];
              $this->db->table('tender_documents')->insert($twocover_contract_history1);
             }
            }
            
                /* Start twocover_manpower_requirement Document upload */ 
            if($this->request->getFiles('twocover_manpower_requirement')) {
               
                 $twocover_manpower_requirement = $this->request->getFiles('twocover_manpower_requirement');
                 $twocover_manpower_requirement = $twocover_manpower_requirement['twocover_manpower_requirement'][0];
                   
                 if ($twocover_manpower_requirement->isValid() && ! $twocover_manpower_requirement->hasMoved()){
                 $twocover_manpower_requirementFileName = 'twocovermanPower_'.$twocover_manpower_requirement->getRandomName();
                  $twocover_manpower_requirement->move('../public/uploads/manPower', $twocover_manpower_requirementFileName);
                
                  $twocover_manpower_requirement1 = [
              'tender_id' => $postData['tenderid'],
              'document_name' => $twocover_manpower_requirementFileName,
              'path' => 'uploads/manPower',
              'reference_type' => 'contractor_submission',
              'document_type' => 'manPower',
               'module_name' => 'contractor',
              'created_by' => $sess['contractor_id']
              
              ];
              $this->db->table('tender_documents')->insert($twocover_manpower_requirement1);
             }
            }
            
          } // if ends for 2 cover check
            
          // Common Others document section for both bid types
          $input1 = $this->validate([
            'file' => [
                'uploaded[contractor_tender_apply_document_others]',
               ]
        ]);
        if (!$input1) {
        }else{
          if($this->request->getFiles('contractor_tender_apply_document_others')) {
               
            $contractor_tender_apply_document_others = $this->request->getFiles('contractor_tender_apply_document_others');
           
            $contractor_tender_apply_document_others = $contractor_tender_apply_document_others['contractor_tender_apply_document_others'][0];
              
            if ($contractor_tender_apply_document_others->isValid() && ! $contractor_tender_apply_document_others->hasMoved()){
            $contractor_tender_apply_document_othersFileName = 'contractorsOthersDocument_'.$contractor_tender_apply_document_others->getRandomName();
             $contractor_tender_apply_document_others->move('../public/uploads/contractorsOthersDocument', $contractor_tender_apply_document_othersFileName);
           
             $contractor_tender_apply_document_others1 = [
         'tender_id' => $postData['tenderid'],
         'document_name' => $contractor_tender_apply_document_othersFileName,
         'path' => 'uploads/contractorsOthersDocument',
         'reference_type' => 'contractor_submission',
         'document_type' => 'ContractorOtherDocuments',
          'module_name' => 'contractor',
         'created_by' => $sess['contractor_id']
         
         ];
         $this->db->table('tender_documents')->insert($contractor_tender_apply_document_others1);
        }
       }
    }

       // Common Contractor BOQ document section for both bid types
       if($this->request->getFiles('contractor_boq_document')) {
      //  $file = $this->request->getFile('userfile');
               
        $contractor_boq_document = $this->request->getFiles('contractor_boq_document');
        $contractor_boq_document = $contractor_boq_document['contractor_boq_document'][0];
          
        if ($contractor_boq_document->isValid() && ! $contractor_boq_document->hasMoved()){
        $contractor_boq_documentFileName = 'contractorsBOQDocument_'.$contractor_boq_document->getRandomName();
         $contractor_boq_document->move('../public/uploads/contractorsBOQDocument', $contractor_boq_documentFileName);
       
         $contractor_boq_document1 = [
     'tender_id' => $postData['tenderid'],
     'document_name' => $contractor_boq_documentFileName,
     'path' => 'uploads/contractorsBOQDocument',
     'reference_type' => 'contractor_submission',
     'document_type' => 'contractorsBOQDocument',
      'module_name' => 'contractor',
     'created_by' => $sess['contractor_id']
     
     ];
     $this->db->table('tender_documents')->insert($contractor_boq_document1);
    }
   }
               
                
                $con_quote_per = $this->encrypt_decrypt("ENCRYPT",$postData['contractor_quote_percentage']);
                // echo $con_quote_per;
                // $dec_con_quote_per = $this->encrypt_decrypt("DECRYPT",$con_quote_per,$key);
                // echo $dec_con_quote_per;
                // die('test');
                $con_ten_quote_fon_amt = $this->encrypt_decrypt("ENCRYPT",$postData['contractor_tender_quote_final_amount']);
                 $security_deposit_amount = $this->encrypt_decrypt("ENCRYPT",$postData['security_deposit_amount']);
                  $security_deposit_amount_info = $this->encrypt_decrypt("ENCRYPT",$postData['security_deposit_amount_info']);
            $tenderData = [
                'contractor_id' =>  $sess['contractor_id'],
                'tender_id' => $postData['tenderid'],
                'tender_type' => $postData['tenderType'],
                'boq_amount' => $postData['boq_amount'],
                // 'boq_amount'=> $boqAmt,
                // 'contractor_quote_percentage' => $postData['contractor_quote_percentage'],
                'contractor_quote_percentage' => $con_quote_per,
                // 'contractor_tender_quote_final_amount' => $postData['contractor_tender_quote_final_amount'],
                'contractor_tender_quote_final_amount' => $con_ten_quote_fon_amt,
                'EMD_amount' => $postData['EMD_amount'],
                'EMD_amount_info' => $postData['EMD_amount_info'],
                'security_deposit_amount' => $security_deposit_amount,
                'security_deposit_amount_info' => $security_deposit_amount_info
                
                
                ];
                
              
                 
                 $ifExists =  $this->db->query('select * from contractor_submitted_tenders where contractor_id='.$sess['contractor_id'].' AND tender_id = '.$postData['tenderid'])->getNumRows();
                 if(!$ifExists){
             $id  = $this->db->table('contractor_submitted_tenders')->insert($tenderData);
                $con_quote_per = $this->encrypt_decrypt("ENCRYPT",$postData['contractor_quote_percentage']);
                // echo $con_quote_per;
                // $dec_con_quote_per = $this->encrypt_decrypt("DECRYPT",$con_quote_per,$key);
                // echo $dec_con_quote_per;
                // die('test');
                $con_ten_quote_fon_amt = $this->encrypt_decrypt("ENCRYPT",$postData['contractor_tender_quote_final_amount']);
                 $security_deposit_amount = $this->encrypt_decrypt("ENCRYPT",$postData['security_deposit_amount']);
                  $security_deposit_amount_info = $this->encrypt_decrypt("ENCRYPT",$postData['security_deposit_amount_info']);
             $submissionid = $this->db->insertID();
             if($submissionid){
                $sessionData1 = [
                    'contractor_id' =>  $sess['contractor_id'],
                    'tender_id' => $postData['tenderid'],
                    'tender_type' => $postData['tenderType'],
                    'boq_amount' => $postData['boq_amount'],
                    // 'boq_amount' => $boqAmt,
                    'contractor_quote_percentage' => $con_quote_per,
                    // 'contractor_tender_quote_final_amount' => $postData['contractor_tender_quote_final_amount'],
                    'contractor_tender_quote_final_amount' => $con_ten_quote_fon_amt,
                    'EMD_amount' => $postData['EMD_amount'],
                    'EMD_amount_info' => $postData['EMD_amount_info'],
                    'security_deposit_amount' => $security_deposit_amount,
                    'security_deposit_amount_info' => $security_deposit_amount_info,
                    'submissionId' => $submissionid
                    
                    ];
             $session->set($sessionData1);
             }
                 }

              $boqcount = $postData['totalitems'] ?? 0;
              if($boqcount){
       for($i=0;$i<$boqcount;$i++){
           
          $data2[$i] = [
              'tender_initiation_id' => $postData['tenderid'],
              'department_id' => $postData['department_id'],
              'govt_order_id' =>$postData['tender_govt_id'],
              'contractor_id' =>$sess['contractor_id'],
              'quantity' => $postData['boq_qty'][$i],
              'measurement' => $postData['boq_measurement'][$i],
              'item' => $postData['boq_item_name'][$i],
              'item_reference' => $i+1,
              'description' => $postData['boq_item_description'][$i],
              'tnbp' => $postData['boq_tnbp'][$i],
              'nbc' => $postData['boq_nbc'][$i],
              'unit_price' =>$postData['boq_unit_price'][$i],
              'units' =>$postData['boq_units'][$i],
              'sub_total' =>$postData['boq_sub_total'][$i],
              'created_by' => $this->session->id
              ];
 

 
		$this->db->table('boq_materials_contractors')->insert($data2[$i]);
	 
                 }
              }
             
   
             echo "true";
           // $lastinsertId =  $id->getInsertID();
            
         $this->session->setFlashdata('message','Tender Submitted Successfully'); 
       
    //  pr($_FILES);
      //pr($postData);die();
      
      // return redirect()->route('appliedTenders'); 
        
    }
    public function PaidprocessPayment(){
        error_reporting(0);
       
        $session = session();
        
       
          helper(['form']);
       $request = service('request');
    $postData = $request->getPost();

    if($this->request->getMethod() == 'post'){ // RETURN FROM PAYMENT GATEWAY RESPONSE
        $session = session();
        $workingKey = ccavenueConfig()['workingKey'];
        $postData1 = $request->getPost();
        $encResponse=$postData1["encResp"];			//This is the response sent by the CCAvenue Server
	$rcvdString=decrypt($encResponse,$workingKey);		//Crypto Decryption used as per the specified working key.
	$order_status="";
	$decryptValues=explode('&', $rcvdString);
	$dataSize=sizeof($decryptValues);

  

    for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
        if($i==0){
            $orderid = $information[1];
        }
        if($i==1){
            $trackingid = $information[1];
        }

        if($i==2){
            $bankrefID = $information[1];
        }
        if($i==3){
            $status = $information[1];
        }
        if($i==4){
            $message = $information[1];
        }
        if($i==5){
            $paymentmode = $information[1];
        }
        if($i==9){
            $currency = $information[1];
        }
        if($i==10){
            $amount = $this->encrypt_decrypt("ENCRYPT",$information[1]);
        }
		if($i==26)	
        {
        $userid=$information[1];
        }
        if($i==27)	
        {
        $paymentmoderef=$information[1];
        }
        if($i==28)	
        {
        $emdasdamount=$information[1];
        }
        if($i==29)	
        {
        $contractor_id=$information[1];
        }
        if($i==30)	
        {
        $tenderID=$information[1];
        }
        if($i==40)	
        {
        $transDate=$information[1];
        }
	}

    if($status!='Success'){

        $decryptValues1=explode('&', $rcvdString);
        //pr($decryptValues1);
       // die();

    }
    $payment_response = array(
    'OrderID'=> $orderid,
    'TrackingId'=> $trackingid,
    'Bankreference'=> $bankrefID,
    'OrderStatus'=>$status,
    'Message' => $message,
    'PaymentMode' => $paymentmode,
    'Currency' => $currency,
    'Amount' => $amount,
    'TransationDate' => $transDate
    );

   // pr($payment_response);
   // echo "<br>";
    session()->setFlashdata('payment_message', $payment_response);
    //echo "paymentreference<br>";
   // echo $paymentmoderef;
   // echo "<br><br>";

	/*echo "<table cellspacing=4 cellpadding=4>";
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
	    	echo '<tr><td>'.$information[0].'</td><td>'.$information[1].'</td></tr>';
	}

	echo "</table><br>";
	echo "</center>";
    
*/
$stra = explode("&",$rcvdString);
//$divEmail =  getdivisionalAccessEmailByTender(56);

//echo json_encode($stra);

// pr($stra);
$a1 = [];
foreach($stra as $key=>$value){
  $exp =  explode("=",$value);
 $a1[$exp[0]] = $exp[1];
// echo '<br>';

 
}
    if($paymentmoderef=='online-online'){

       
    
        $payment = [
            'emd_payment_mode' => 'online',
            // 'emd_payment_details' => json_encode($a1),
            'emd_payment_details' =>$encResponse,
            'emd_payment_status' => $status,
            'asd_payment_mode' => 'online',
            // 'asd_payment_details' => json_encode($a1),
            'asd_payment_details' => $encResponse,
            'asd_payment_status' => $status,
            'tender_id' => $tenderID,
            'contractor_id' =>  $contractor_id,
            'amount' => $amount,
            'created_by' => $contractor_id,
            'ipaddress' =>  $request->getIPAddress(),
            
           
            
            ];
          //  pr($payment);
            $id = $this->db->table('payments')->insert($payment);
            if($id){
         //   pr($id);
            }else{
              //  pr($this->db->error()); 
            }
          //  echo 'online-online';
          //  die();
        }

        

        if($paymentmoderef=='dd-online' || $paymentmoderef=='paid-online'){
    
            $payment = [
                'asd_payment_mode' => 'online',
                // 'asd_payment_details' => json_encode($a1),
                            'asd_payment_details' =>$encResponse,

                'asd_payment_status' => $status,
                'tender_id' => $tenderID,
                'contractor_id' =>  $contractor_id,
                'amount' => $amount,
                'created_by' => $contractor_id,
                'ipaddress' =>  $request->getIPAddress(),
             ];
               // pr($payment);
               // die();
                $id = $this->db->table('payments')->insert($payment);
                if($id){
              //  pr($id);
                }else{
              //      pr($this->db->error()); 
                }
              //  echo 'dd_online';
             //   die();
            }

            if($paymentmoderef=='online-dd' || $paymentmoderef=='online-paid'){
    
                $payment = [
                    'emd_payment_mode' => 'online',
                    // 'emd_payment_details' => json_encode($a1),
                    'emd_payment_details' =>$encResponse,

                    'emd_payment_status' => $status,
                    'tender_id' => $tenderID,
                    'contractor_id' =>  $contractor_id,
                    'amount' => $amount,
                    'created_by' => $contractor_id,
                    'ipaddress' =>  $request->getIPAddress(),
                    ];
                 //   pr($payment);
                    $id = $this->db->table('payments')->insert($payment);
                    if($id){
                  //  pr($id);
                    }else{
                 //       pr($this->db->error()); 
                    }
                //    echo 'online_dd';
                //    die();
                }


     //   echo 'outside-if';
      //  die();
  
    $builder = $this->db->table('contractor_submitted_tenders');
    $builder->where('contractor_id', $contractor_id);
    $builder->where('tender_id', $tenderID);

$submissionDetails   = $builder->get()->getResult();
$submissionDetails = $submissionDetails[0];
//$submissionDetails-> = $submissionDetails[0];

$data['tender'] = getTenderDetails($tenderID);

$data['title'] = 'TAHDCO - Payment Process';
$data['contractors_menu_open'] = 'menu-open';
$data['contractors_menu_sidebar'] = 'active';



  if($submissionDetails){
 $data['submissionDetails'] = $submissionDetails;
  }else{
    $data['submissionDetails'] = "";
  }

  $builder1 = $this->db->table('users');
    $builder1->where('userid', $userid);
    $userDetails   = $builder1->get()->getResult();
$userDetails = $userDetails[0];
    



    $ses_data = [
        'id' => $userid,
        'name' => $userDetails->username,
        'email' => $userDetails->useremail,
        'isLoggedIn' => TRUE,
        'login_type' => 5,
        'contractor_id' => $contractor_id
    ];

   // pr($ses_data);
   // die();
    $session->set($ses_data);
    
  //  $s = $session->get();
   

	/*echo "<center>";

	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
		if($i==3)	$order_status=$information[1];
	}

	if($order_status==="Success")
	{
		echo "<br>Payment Sucessful";
		
	}
	else if($order_status==="Aborted")
	{
		echo "<br>Payment Aborted";
	
	}
	else if($order_status==="Failure")
	{
		echo "<br>Payment Declined.";
	}
	else
	{
		echo "<br>Security Error. Illegal access detected";
	
	}*/
 

	
       // pr($postData1); die();
      // $sess = $session->get();
       $data['contractorDetail'] = getContractorDetails($contractor_id);
        
       $data['paymentDetails'] = $decryptValues;
   
   // session()->setFlashdata('contractorDetail', getContractorDetails($contractor_id));
  //  session()->setFlashdata('paymentDetails', $decryptValues);
  $_SESSION['tenderID'] = $tenderID;
  $emdpaymentStatus = checkEMDPaymentStatus($tenderID,$contractor_id);
  $asdpaymentStatus = checkASDPaymentStatus($tenderID,$contractor_id);
  if($emdpaymentStatus && $asdpaymentStatus){
    session()->setFlashdata('allpaid', 'Tender Submitted Successfully');
    session()->setFlashdata('alert-class', 'alert-success');
  }
     return redirect()->route('processPayment'); 
   }else{ // PAYMENT GET PAGE WITH TENDER CONTRACTOR

        if(!isset($_SESSION['tenderID'])){
            return redirect()->route('eligibletoApply'); 
        }
        $sess = $session->get();
        //$subID = $session->submissionId;
        $builder = $this->db->table('contractor_submitted_tenders');
        $builder->where('tender_id', $_SESSION['tenderID']);
        $builder->where('contractor_id', $sess['contractor_id']);
        $builder->orderBy('submission_id DESC');

        $submissionDetails   = $builder->get()->getRow();

       // pr( $submissionDetails);
        //$submissionDetails = $submissionDetails[0];

$data['tender'] = getTenderDetails($_SESSION['tenderID']);

$data['title'] = 'TAHDCO - Payment Process';
$data['contractors_menu_open'] = 'menu-open';
$data['contractors_menu_sidebar'] = 'active';
 

    
      if($submissionDetails){
     $data['submissionDetails'] = $submissionDetails;
      }else{
        $data['submissionDetails'] = "";
      }
      
      $data['contractorDetail'] = getContractorDetails($sess['contractor_id']);
      $paymentDetails = $sess;
      if($paymentDetails){
        $data['paymentDetails'] = $paymentDetails;
      }else{
        $data['paymentDetails'] = "";
      }
      
      $builder1 = $this->db->table('payments');
      $builder1->where('tender_id', $_SESSION['tenderID']);
      $builder1->where('contractor_id', $sess['contractor_id']);

      $paidDetails   = $builder1->get()->getResult();
      if($paidDetails){
        $data['paidDetails'] = $paidDetails[0];
      }else{
        $data['paidDetails'] = "";
      }

// pr($data);
    echo view('common/header',$data);
   echo view('contractors/paidProcessPayment',$data);  
   echo view('common/footer');
   
   }


    }

    public function processPayment(){
        echo"1";
       
        $session = session();
        
       
          helper(['form']);
       $request = service('request');
    $postData = $request->getPost();
echo"12";
pr($postData);
    if($this->request->getMethod() == 'post'){ // RETURN FROM PAYMENT GATEWAY RESPONSE
        $session = session();
        $workingKey = ccavenueConfig()['workingKey'];
        $postData1 = $request->getPost();
        $encResponse=$postData1["encResp"];			//This is the response sent by the CCAvenue Server
	$rcvdString=decrypt($encResponse,$workingKey);		//Crypto Decryption used as per the specified working key.
	$order_status="";
	$decryptValues=explode('&', $rcvdString);
	$dataSize=sizeof($decryptValues);

  

    for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
        if($i==0){
            $orderid = $information[1];
        }
        if($i==1){
            $trackingid = $information[1];
        }

        if($i==2){
            $bankrefID = $information[1];
        }
        if($i==3){
            $status = $information[1];
        }
        if($i==4){
            $message = $information[1];
        }
        if($i==5){
            $paymentmode = $information[1];
        }
        if($i==9){
            $currency = $information[1];
        }
        if($i==10){
            $amount = $this->encrypt_decrypt("ENCRYPT",$information[1]);
        }
		if($i==26)	
        {
        $userid=$information[1];
        }
        if($i==27)	
        {
        $paymentmoderef=$information[1];
        }
        if($i==28)	
        {
        $emdasdamount=$information[1];
        }
        if($i==29)	
        {
        $contractor_id=$information[1];
        }
        if($i==30)	
        {
        $tenderID=$information[1];
        }
        if($i==40)	
        {
        $transDate=$information[1];
        }
	}

    if($status!='Success'){

        $decryptValues1=explode('&', $rcvdString);
        //pr($decryptValues1);
       // die();

    }
    $payment_response = array(
    'OrderID'=> $orderid,
    'TrackingId'=> $trackingid,
    'Bankreference'=> $bankrefID,
    'OrderStatus'=>$status,
    'Message' => $message,
    'PaymentMode' => $paymentmode,
    'Currency' => $currency,
    'Amount' => $amount,
    'TransationDate' => $transDate
    );

   // pr($payment_response);
   // echo "<br>";
    session()->setFlashdata('payment_message', $payment_response);
    //echo "paymentreference<br>";
   // echo $paymentmoderef;
   // echo "<br><br>";

	/*echo "<table cellspacing=4 cellpadding=4>";
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
	    	echo '<tr><td>'.$information[0].'</td><td>'.$information[1].'</td></tr>';
	}

	echo "</table><br>";
	echo "</center>";
    
*/
$stra = explode("&",$rcvdString);
//$divEmail =  getdivisionalAccessEmailByTender(56);

//echo json_encode($stra);

// pr($stra);
$a1 = [];
foreach($stra as $key=>$value){
  $exp =  explode("=",$value);
 $a1[$exp[0]] = $exp[1];
// echo '<br>';

 
}
    if($paymentmoderef=='online-online'){

       
    
        $payment = [
            'emd_payment_mode' => 'online',
            // 'emd_payment_details' => json_encode($a1),
            'emd_payment_details' =>$encResponse,
            'emd_payment_status' => $status,
            'asd_payment_mode' => 'online',
            // 'asd_payment_details' => json_encode($a1),
            'asd_payment_details' => $encResponse,
            'asd_payment_status' => $status,
            'tender_id' => $tenderID,
            'contractor_id' =>  $contractor_id,
            'amount' => $amount,
            'created_by' => $contractor_id,
            'ipaddress' =>  $request->getIPAddress(),
            
           
            
            ];
          //  pr($payment);
            $id = $this->db->table('payments')->insert($payment);
            if($id){
         //   pr($id);
            }else{
              //  pr($this->db->error()); 
            }
          //  echo 'online-online';
          //  die();
        }

        

        if($paymentmoderef=='dd-online' || $paymentmoderef=='paid-online'){
    
            $payment = [
                'asd_payment_mode' => 'online',
                // 'asd_payment_details' => json_encode($a1),
                            'asd_payment_details' =>$encResponse,

                'asd_payment_status' => $status,
                'tender_id' => $tenderID,
                'contractor_id' =>  $contractor_id,
                'amount' => $amount,
                'created_by' => $contractor_id,
                'ipaddress' =>  $request->getIPAddress(),
             ];
               // pr($payment);
               // die();
                $id = $this->db->table('payments')->insert($payment);
                if($id){
              //  pr($id);
                }else{
              //      pr($this->db->error()); 
                }
              //  echo 'dd_online';
             //   die();
            }

            if($paymentmoderef=='online-dd' || $paymentmoderef=='online-paid'){
    
                $payment = [
                    'emd_payment_mode' => 'online',
                    // 'emd_payment_details' => json_encode($a1),
                    'emd_payment_details' =>$encResponse,

                    'emd_payment_status' => $status,
                    'tender_id' => $tenderID,
                    'contractor_id' =>  $contractor_id,
                    'amount' => $amount,
                    'created_by' => $contractor_id,
                    'ipaddress' =>  $request->getIPAddress(),
                    ];
                 //   pr($payment);
                    $id = $this->db->table('payments')->insert($payment);
                    if($id){
                  //  pr($id);
                    }else{
                 //       pr($this->db->error()); 
                    }
                //    echo 'online_dd';
                //    die();
                }


     //   echo 'outside-if';
      //  die();
  
    $builder = $this->db->table('contractor_submitted_tenders');
    $builder->where('contractor_id', $contractor_id);
    $builder->where('tender_id', $tenderID);

$submissionDetails   = $builder->get()->getResult();
$submissionDetails = $submissionDetails[0];
//$submissionDetails-> = $submissionDetails[0];

$data['tender'] = getTenderDetails($tenderID);

$data['title'] = 'TAHDCO - Payment Process';
$data['contractors_menu_open'] = 'menu-open';
$data['contractors_menu_sidebar'] = 'active';



  if($submissionDetails){
 $data['submissionDetails'] = $submissionDetails;
  }else{
    $data['submissionDetails'] = "";
  }

  $builder1 = $this->db->table('users');
    $builder1->where('userid', $userid);
    $userDetails   = $builder1->get()->getResult();
$userDetails = $userDetails[0];
    



    $ses_data = [
        'id' => $userid,
        'name' => $userDetails->username,
        'email' => $userDetails->useremail,
        'isLoggedIn' => TRUE,
        'login_type' => 5,
        'contractor_id' => $contractor_id
    ];

   // pr($ses_data);
   // die();
    $session->set($ses_data);
    
  //  $s = $session->get();
   

	/*echo "<center>";

	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
		if($i==3)	$order_status=$information[1];
	}

	if($order_status==="Success")
	{
		echo "<br>Payment Sucessful";
		
	}
	else if($order_status==="Aborted")
	{
		echo "<br>Payment Aborted";
	
	}
	else if($order_status==="Failure")
	{
		echo "<br>Payment Declined.";
	}
	else
	{
		echo "<br>Security Error. Illegal access detected";
	
	}*/
 

	
       // pr($postData1); die();
      // $sess = $session->get();
       $data['contractorDetail'] = getContractorDetails($contractor_id);
        
       $data['paymentDetails'] = $decryptValues;
   
   // session()->setFlashdata('contractorDetail', getContractorDetails($contractor_id));
  //  session()->setFlashdata('paymentDetails', $decryptValues);
  $_SESSION['tenderID'] = $tenderID;
  $emdpaymentStatus = checkEMDPaymentStatus($tenderID,$contractor_id);
  $asdpaymentStatus = checkASDPaymentStatus($tenderID,$contractor_id);
  if($emdpaymentStatus && $asdpaymentStatus){
    session()->setFlashdata('allpaid', 'Tender Submitted Successfully');
    session()->setFlashdata('alert-class', 'alert-success');
  }
     return redirect()->route('processPayment'); 
   }else{ // PAYMENT GET PAGE WITH TENDER CONTRACTOR

        if(!isset($_SESSION['tenderID'])){
            return redirect()->route('eligibletoApply'); 
        }
        $sess = $session->get();
        //$subID = $session->submissionId;
        $builder = $this->db->table('contractor_submitted_tenders');
        $builder->where('tender_id', $_SESSION['tenderID']);
        $builder->where('contractor_id', $sess['contractor_id']);
        $builder->orderBy('submission_id DESC');

        $submissionDetails   = $builder->get()->getRow();

       // pr( $submissionDetails);
        //$submissionDetails = $submissionDetails[0];

$data['tender'] = getTenderDetails($_SESSION['tenderID']);

$data['title'] = 'TAHDCO - Payment Process';
$data['contractors_menu_open'] = 'menu-open';
$data['contractors_menu_sidebar'] = 'active';
 

    
      if($submissionDetails){
     $data['submissionDetails'] = $submissionDetails;
      }else{
        $data['submissionDetails'] = "";
      }
      
      $data['contractorDetail'] = getContractorDetails($sess['contractor_id']);
      $paymentDetails = $sess;
      if($paymentDetails){
        $data['paymentDetails'] = $paymentDetails;
      }else{
        $data['paymentDetails'] = "";
      }
      
      $builder1 = $this->db->table('payments');
      $builder1->where('tender_id', $_SESSION['tenderID']);
      $builder1->where('contractor_id', $sess['contractor_id']);

      $paidDetails   = $builder1->get()->getResult();
      if($paidDetails){
        $data['paidDetails'] = $paidDetails[0];
      }else{
        $data['paidDetails'] = "";
      }

// pr($data);
    echo view('common/header',$data);
   echo view('contractors/paymentProcess',$data);  
   echo view('common/footer');
   
   }


    }
   
    public function calculateASD(){
          $request = service('request');
      $postData = $request->getPost();
      $num1 = abs($postData['quotePercentage']);
      $boq = $postData['boqAmount'];
      //When that Quote % s ebetween -5% to -15% ask for 2% including GST
//When that quote % is between -15% to -26%, ask for 50% including GST
      $r1 = -5;
      $r1 = (int)$r1;
     
      $r2 = -14.99;
    //  $r2 = (int)$r2;

      $r3 = -20.00;
      $r3 = (int)$r3;

      $r4 = -15.00;
      $r4 = (int)$r4;
       /*  if(abs($postData['quotePercentage']) >= abs($r1) && abs($postData['quotePercentage']) <= abs($r2))
        {
         //$asd = abs($postData['boqAmount']) * (20/100); // 2% + 18% GST
         
         $asd = abs($postData['boqAmount']) * (2/100); // 2% 
       //  $asd = $asd + $asd * (18/100);
        
        }else  if(abs($postData['quotePercentage']) > abs($r2) && abs($postData['quotePercentage']) <= abs($r3)){
       
        $asd = abs($postData['boqAmount']) * (50/100); // 50%  
       // $asd = $asd + $asd * (18/100); // 18% GST
        
        }else if(abs($postData['quotePercentage']) > abs($r2) && abs($postData['quotePercentage']) < 0){
         $asd = abs($postData['boqAmount']) * (100/100); // 100% 
        }else{
         $asd = 0;
        }*/
        
        
        if($postData['quotePercentage'] < 0 ){
            if(abs($postData['quotePercentage']) >= abs($r1) && abs($postData['quotePercentage']) <= abs($r2)) // >= -5 to <=14.99
        {
    
         
         $asd = abs($postData['boqAmount']) * (2/100); // 2% 
       
        
        }else  if(abs($postData['quotePercentage']) >= abs($r4) && abs($postData['quotePercentage']) <= abs($r3)){
       
      
        $asd = (abs($postData['boqAmount']) * (abs($postData['quotePercentage'])/100)) * (50/100);
      
      
        
        }else if(abs($postData['quotePercentage']) > abs($r3)){
        // $asd = abs($postData['boqAmount']) * (100/100); // 100% 
         $asd = (abs($postData['boqAmount']) * (abs($postData['quotePercentage'])/100)) * (100/100);

        }else{
            $asd = 0;
        }
        }
        else{
         $asd = 0;
        } 
        
        
    return json_encode($asd);
    }
     public function list(){
      $contractors = new ContractorsModel();
        $data['contractors'] = $contractors->orderBy('contractor_id', 'DESC')->findAll();
        return view('list_contractor', $data);
    } 
    
    


// add user form
//     public function create(){
//          $session = session();
//          if($this->session->login_type != 1){
//             throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
//         }

//          helper(['form','text']); 
//       $request = service('request');
//       $postData = $request->getPost();
//       $data['title'] = 'TAHDCO - Import Contractors';
//         $data['contractors_menu_open'] = 'menu-open';
//         $data['contractors_menu_load'] = 'active';
//         $data['divisions'] = $this->db->query('select * from divisions order by division_name ASC')->getResult();
//         $data['districts'] = $this->db->query('select * from districts order by district_name ASC')->getResult();
//         $data['districts1'] = $this->db->query('select * from districts order by district_name ASC')->getResult();
//         $data['community'] = $this->db->query('select * from community order by community_id ASC')->getResult();
//         $data['caste'] = $this->db->query('select * from caste order by caste_id ASC')->getResult();
//         $data['category'] = $this->db->query('select * from contractor_category order by category_name ASC')->getResult();
//         $data['class1'] = $this->db->query('select * from contractor_class  order by class_name ASC')->getResult();
//           $data['gender'] = $this->db->query('select * from gender order by gender_id ASC')->getResult();
//           if(isset($postData['submit'])){
//           $post_email  = $postData['contractor_email'];
//          $rules = [
//              'contractor_community' => [
//                 "label" => "Contractor Community", 
//                 "rules" => "required"
//             ],
//              'contractor_caste' => [
//                 "label" => "Contractor Caste", 
//                 "rules" => "required"
//             ],
//              'contractor_division' => [
//                 "label" => "Contractor Division", 
//                 "rules" => "required"
//             ],
//               'contractor_district' => [
//                 "label" => "Contractor District", 
//                 "rules" => "required"
//             ],
//                 'contractor_category' => [
//                 "label" => "Contractor Category", 
//                 "rules" => "required"
//             ],
//                  'contractor_class' => [
//                 "label" => "Contractor Class", 
//                 "rules" => "required"
//             ],
//             'contractor_name' => [
//                 "label" => "Contractor Name", 
//                 "rules" => "required|regex_match[/^[a-zA-Z0-9_ ]*$/]"
//             ],
//             'contractor_mobile' => [
//                 "label" => "Contractor Mobile", 
//                 "rules" => "required|regex_match[/^[0-9]{10}$/]"
//             ],
//              'contractor_community_ctf_number' => [
//                 "label" => "Contractor Certificate", 
//                 "rules" => "required|regex_match[/^[a-zA-Z0-9_ ]*$/]"
//             ],
//             'contractor_email' => [
//                 "label" => "Contractor Email", 
//                 "rules" => "required|valid_email"
//             ],
            
//             'contractor_companyname' => [
//                 "label" => "Contractor Company name", 
//                 "rules" => "required|regex_match[/^[a-zA-Z0-9_ ]*$/]"
//             ],
            
//             'contractor_company_division' => [
//                 "label" => "Company division", 
//                 "rules" => "required"
//             ],
            
//             'contractor_company_district' => [
//                 "label" => "Company district", 
//                 "rules" => "required"
//             ],
            
//             'contractor_company_state' => [
//                 "label" => "Company state", 
//                 "rules" => "required"
//             ],
            
//             'contractor_company_pincode' => [
//                 "label" => "Company pincode", 
//                 "rules" => "required|regex_match[/^[a-zA-Z0-9]{6}$/]"
//             ],
            
//             'contractor_company_mobile1' => [
//                 "label" => "Company mobile1", 
//                 "rules" => "required"
//             ],
            
//             'contractor_solvency' => [
//                 "label" => "Contractor solvency", 
//                 "rules" => "required"
//             ],
            
//             'contractor_company_reg_date' => [
//                 "label" => "Company registration Date", 
//                 "rules" => "required"
//             ],
//             'contractor_pan' => [
//                 "label" => "Contractor PAN", 
//                 "rules" => "required|regex_match[/^[a-zA-Z0-9]{10}$/]"
//             ],
//             'contractor_gstin' => [
//                 "label" => "Contractor GSTIN", 
//                 "rules" => "required|regex_match[/^[a-zA-Z0-9]{15}$/]"
//             ],
             
//         ];
        
        
        
        
//             //$this->form_validation->set_message('check_duplicate_email', 'This email is already exist. Please write a new email.');
//             if($this->check_duplicate($postData)>0){
//                  //session()->setFlashdata('message', 'Duplicate Email/PAN/CIN/TIN/GSTIN/Company names are not allowed'); logu 17-10-2024 
//                  session()->setFlashdata('message', 'Duplicate Email/PAN/CIN/GSTIN/Company names are not allowed');
                 
//               session()->setFlashdata('alert-class', 'alert-danger');
//                 //return redirect()->route('contractors/create')->withInput(); 
//                 $data['postdata'] = $postData;
//                 //$data['postdata'] = $postData;
//                   if(!empty($postData['contractor_division']) && !empty($postData['contractor_district'])){
//                      $data['districts'] = $this->db->query('select * from districts where division_id = '.$postData['contractor_division'].' order by district_name ASC')->getResult();
//                   }
//                   if(!empty($postData['contractor_company_division']) && !empty($postData['contractor_company_district'])){
//                      $data['districts1'] = $this->db->query('select * from districts where division_id = '.$postData['contractor_company_division'].' order by district_name ASC')->getResult();
//                   }
//                   if(!empty($postData['contractor_community']) && !empty($postData['contractor_caste'])){
//                     $data['caste'] = $this->db->query('select * from caste where community_id = '.$postData['contractor_community'].' order by caste_id ASC')->getResult();
//                   }
//                   if(!empty($postData['contractor_category']) && !empty($postData['contractor_class'])){
//                      $data['class1'] = $this->db->query('select * from contractor_class where category_id = '.$postData['contractor_category'].' order by class_name ASC')->getResult();
//                   }

//                 echo view('common/header',$data);
//                 echo view('contractors/create',$data);
//                  echo view('common/footer');
//             }else{
//          if($this->validate($rules)){
//         //   Pr($postData); die('logudie');
//           $contractorsModel = new ContractorsModel();
//             //TAHDCO/CTR/Div/District/5 digit number
//               $division = $this->getDivisionName($postData['contractor_division']);
//                 $district = $this->getDistrictName($postData['contractor_district']);
                
                
//             $div3 = strtoupper(substr($division,0,3));
//             $dis3 = strtoupper(substr($district,0,3));
//           $postData['contractor_number'] = 'TAHDCO/CTR/'.$div3.'/'.$dis3.'/'.rand ( 11111 , 99999 );
//             $postData['contractor_date_of_registration'] = date('Y-m-d');
//             ## Insert Record
//             // print_r($postData);die();
            
        


// // Optional: Print all uploaded file paths
// // echo "<pre>";
// // print_r($uploadedFiles);
// // echo "</pre>";
// // die();
//             if($contractorsModel->insert($postData)){
//               session()->setFlashdata('message', 'Added Successfully!');
//               session()->setFlashdata('alert-class', 'alert-success');
//               $sess = $session->get();
//                 $passwordplain  = rand(999999999,9999999999);
//                     $newpass = password_hash($passwordplain,PASSWORD_DEFAULT);
//                     $username1 = strtolower(str_replace(' ', '_', $postData['contractor_name']));
//                     $userTable = [
//                         'username'  =>  $username1,
//                         'useremail'       => trim($postData['contractor_email']),
//                         'usermobile'       => trim($postData['contractor_mobile']),
//                         'usertype'        => 5,
//                         'userpassword'    => $newpass,
//                         'userstatus'      => $postData['contractor_status'],
//                         'usercreated_by'  => $sess['id'],
//                         'contractor_ref_id' => $contractorsModel->getInsertID()
//                     ];
       
//                 $save = $this->auth_model->insert($userTable);
//                 $mail_message='Dear '.$postData['contractor_name'].','. "\r\n";
//                 $mail_message.='<br><br>Your username is <b>'.$username1.'</b><br> Your Password is <b>'.$passwordplain.'</b>'."\r\n";
               
//                 $mail_message.='<br><br>Thanks & Regards';
//                 $mail_message.='<br>' . cfg('brand.org_short') . ' Admin';  
//         				/*Mail Code*/
				 
// 				//$mail1 = mail($to,$subject,$mail_message,$headers);
//                 $cmobile = $postData['contractor_mobile'];
              

//                  $smstext = 'Dear Contractor, your username is '.$username1.' and password is '.$passwordplain.'. -TAHDCO';
//               // echo $smstext;
//                 sendSMSOG('1107167868930349226',$smstext,'91'.trim($cmobile));
//                     // sendSMS1('1107168111582176274',$smstext,'91'.trim($cmobile));

// 				$email = \Config\Services::email();

//                 $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
               
//                 $email->setTo(TOEMAIL);
//                 $email->setCC(trim($postData['contractor_email']));
//                  $a1 = BCCEMAILS;
//                 array_push($a1,trim($sess["email"]));
//                  $email->setBCC($a1);
//                 $email->setSubject('Your ' . cfg('brand.org_short') . ' Contractor account is created');
//                 $email->setMessage($mail_message);
                
//                 $email->send();
                
                
                
//                 sleep(1);
//                 return redirect()->route('Contractors'); 
                
//             }else{
//               session()->setFlashdata('message', 'Data not saved!');
//               session()->setFlashdata('alert-class', 'alert-danger');
                 
                
//             }  
//         }else{
//             $data['validation'] = $this->validator;
//             $data['postdata'] = $postData;
        
//         echo view('common/header',$data);
//         echo view('contractors/create',$data);
//          echo view('common/footer');
                
//         }    
//     }   
       
//     }else{
    
//         echo view('common/header',$data);
//         echo view('contractors/create',$data);
//          echo view('common/footer');}
      
//     }

//     if (isset($postData['submit'])) {
//         $rules = [
//             'contractor_community' => 'required',
//             'contractor_caste' => 'required',
//             'contractor_division' => 'required',
//             'contractor_district' => 'required',
//             'contractor_category' => 'required',
//             'contractor_class' => 'required',
//             'contractor_name' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
//             'contractor_mobile' => 'required|regex_match[/^[0-9]{10}$/]',
//             'contractor_community_ctf_number' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
//             'contractor_email' => 'required|valid_email',
//             'contractor_companyname' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
//             'contractor_company_division' => 'required',
//             'contractor_company_district' => 'required',
//             'contractor_company_state' => 'required',
//             'contractor_company_pincode' => 'required|regex_match[/^[a-zA-Z0-9]{6}$/]',
//             'contractor_company_mobile1' => 'required',
//             'contractor_solvency' => 'required',
//             'contractor_company_reg_date' => 'required',
//             'contractor_pan' => 'required|regex_match[/^[a-zA-Z0-9]{10}$/]',
//             'contractor_gstin' => 'required|regex_match[/^[a-zA-Z0-9]{15}$/]'
//         ];

//         // Check for duplicates
//         if ($this->check_duplicate($postData) > 0) {
//             session()->setFlashdata('message', 'Duplicate Email/PAN/CIN/GSTIN/Company names are not allowed');
//             session()->setFlashdata('alert-class', 'alert-danger');
//             $data['postdata'] = $postData;

//             // Reload dropdowns based on POST
//             if (!empty($postData['contractor_division'])) {
//                 $data['districts'] = $this->db->query('SELECT * FROM districts WHERE division_id = ' . $postData['contractor_division'] . ' ORDER BY district_name ASC')->getResult();
//             }
//             if (!empty($postData['contractor_company_division'])) {
//                 $data['districts1'] = $this->db->query('SELECT * FROM districts WHERE division_id = ' . $postData['contractor_company_division'] . ' ORDER BY district_name ASC')->getResult();
//             }
//             if (!empty($postData['contractor_community'])) {
//                 $data['caste'] = $this->db->query('SELECT * FROM caste WHERE community_id = ' . $postData['contractor_community'] . ' ORDER BY caste_id ASC')->getResult();
//             }
//             if (!empty($postData['contractor_category '])) {
//                 $data['class1'] = $this->db->query('SELECT * FROM contractor_class WHERE category_id = ' . $postData['contractor_category'] . ' ORDER BY class_name ASC')->getResult();
//             }
//             if($file = $this->request->getFile('contractor_gstin_doc_file')){

// if ($file && $file->isValid() && !$file->hasMoved()) {
//     $newFileName = 'contractgstin_' . $file->getRandomName();
//     $file->move(FCPATH . 'uploads/contractgstin', $newFileName);

//     // Add file path to postData so it gets saved in the same row
//     $postData['contractor_gstin_doc'] = 'uploads/contractgstin/' . $newFileName;
// }
// }  
 
//             echo view('common/header', $data);
//             echo view('contractors/create', $data);
//             echo view('common/footer');
//             return;
//         }

//         if ($this->validate($rules)) {
            
          


            
            
// //             $file = $this->request->getFile('contractor_gstin_doc_file');

// // if ($file && $file->isValid() && !$file->hasMoved()) {
// //     $newName = $file->getRandomName(); // or use $file->getName()
// //     $file->move(FCPATH . 'uploads/contractgstin/', $newName);
// //     $postData['contractor_gstin_doc'] = 'uploads/contractgstin/' . $newName;
// // }

//             $contractorsModel = new ContractorsModel();
//             $division = $this->getDivisionName($postData['contractor_division']);
//             $district = $this->getDistrictName($postData['contractor_district']);
//             $div3 = strtoupper(substr($division, 0, 3));
//             $dis3 = strtoupper(substr($district, 0, 3));
//             $postData['contractor_number'] = 'TAHDCO/CTR/' . $div3 . '/' . $dis3 . '/' . rand(11111, 99999);
//             $postData['contractor_date_of_registration'] = date('Y-m-d');

//             if ($contractorsModel->insert($postData)) {
//                 session()->setFlashdata('message', 'Added Successfully!');
//                 session()->setFlashdata('alert-class', 'alert-success');

//                 $sessData = $session->get();
//                 $plainPassword = rand(10000000, 99999999);
//                 $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
//                 $username = strtolower(str_replace(' ', '_', $postData['contractor_name']));

//                 $userData = [
//                     'username' => $username,
//                     'useremail' => trim($postData['contractor_email']),
//                     'usermobile' => trim($postData['contractor_mobile']),
//                     'usertype' => 5,
//                     'userpassword' => $hashedPassword,
//                     'userstatus' => $postData['contractor_status'],
//                     'usercreated_by' => $sessData['id'],
//                     'contractor_ref_id' => $contractorsModel->getInsertID()
//                 ];

//                 $this->auth_model->insert($userData);

//                 // Send SMS
//                 $smsText = 'Dear Contractor, your username is ' . $username . ' and password is ' . $plainPassword . '. -TAHDCO';
//                 sendSMSOG('1107167868930349226', $smsText, '91' . trim($postData['contractor_mobile']));

//                 return redirect()->to('contractors/create');
//             } else {
//                 session()->setFlashdata('message', 'Data not saved!');
//                 session()->setFlashdata('alert-class', 'alert-danger');
//             }
//         } else {
//             $data['validation'] = $this->validator;
//             $data['postdata'] = $postData;

//             echo view('common/header', $data);
//             echo view('contractors/create', $data);
//             echo view('common/footer');
//         }
//     }


// public function create() {
//     $session = session();

//     if ($this->session->login_type != 1) {
//         throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
//     }

//     helper(['form', 'text']);
//     $request = service('request');
//     $postData = $request->getPost();

//     $data['title'] = 'TAHDCO - Import Contractors';
//     $data['contractors_menu_open'] = 'menu-open';
//     $data['contractors_menu_load'] = 'active';
//     $data['divisions'] = $this->db->query('SELECT * FROM divisions ORDER BY division_name ASC')->getResult();
//     $data['districts'] = $this->db->query('SELECT * FROM districts ORDER BY district_name ASC')->getResult();
//     $data['districts1'] = $data['districts'];
//     $data['community'] = $this->db->query('SELECT * FROM community ORDER BY community_id ASC')->getResult();
//     $data['caste'] = $this->db->query('SELECT * FROM caste ORDER BY caste_id ASC')->getResult();
//     $data['category'] = $this->db->query('SELECT * FROM contractor_category ORDER BY category_name ASC')->getResult();
//     $data['class1'] = $this->db->query('SELECT * FROM contractor_class ORDER BY class_name ASC')->getResult();
//     $data['gender'] = $this->db->query('SELECT * FROM gender ORDER BY gender_id ASC')->getResult();

//     if (isset($postData['submit'])) {
//         $rules = [
//             'contractor_community' => 'required',
//             'contractor_caste' => 'required',
//             'contractor_division' => 'required',
//             'contractor_district' => 'required',
//             'contractor_category' => 'required',
//             'contractor_class' => 'required',
//             'contractor_name' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
//             'contractor_mobile' => 'required|regex_match[/^[0-9]{10}$/]',
//             'contractor_community_ctf_number' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
//             'contractor_email' => 'required|valid_email',
//             'contractor_companyname' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
//             'contractor_company_division' => 'required',
//             'contractor_company_district' => 'required',
//             'contractor_company_state' => 'required',
//             'contractor_company_pincode' => 'required|regex_match[/^[a-zA-Z0-9]{6}$/]',
//             'contractor_company_mobile1' => 'required',
//             'contractor_solvency' => 'required',
//             'contractor_company_reg_date' => 'required',
//             'contractor_pan' => 'required|regex_match[/^[a-zA-Z0-9]{10}$/]',
//             'contractor_gstin' => 'required|regex_match[/^[a-zA-Z0-9]{15}$/]'
//         ];

//         if ($this->check_duplicate($postData) > 0) {
//             session()->setFlashdata('message', 'Duplicate Email/PAN/CIN/GSTIN/Company names are not allowed');
//             session()->setFlashdata('alert-class', 'alert-danger');
//             $data['postdata'] = $postData;

//             echo view('common/header', $data);
//             echo view('contractors/create', $data);
//             echo view('common/footer');
//             return;
//         }

//         if ($this->validate($rules)) {
//             // GSTIN
//             $gstinFile = $this->request->getFile('contractor_gstin_doc_file');
//             if ($gstinFile && $gstinFile->isValid() && !$gstinFile->hasMoved()) {
//                 $uploadPath ='uploads/contractgstin/';
//                 if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);
//                 $newFileName = 'contractgstin_' . $gstinFile->getRandomName();
//                 $gstinFile->move($uploadPath, $newFileName);
//                 $postData['contractor_gstin_doc'] = $uploadPath . $newFileName;
//             } else {
//                 echo view('common/header', $data);
//                 echo view('contractors/create', $data);
//                 echo view('common/footer');
//                 return;
//             }

//             // PAN
//             $panFile = $this->request->getFile('contractor_pan_doc');
//             if ($panFile && $panFile->isValid() && !$panFile->hasMoved()) {
//                 $uploadPathpan ='uploads/contractpan/';
//                 if (!is_dir($uploadPathpan)) mkdir($uploadPathpan, 0777, true);
//                 $newFileNamepan = 'contractpan_' . $panFile->getRandomName();
//                 $panFile->move($uploadPathpan, $newFileNamepan);
//                 $postData['contractor_pan_doc'] = $uploadPathpan . $newFileNamepan;
//             } else {
//                 echo view('common/header', $data);
//                 echo view('contractors/create', $data);
//                 echo view('common/footer');
//                 return;
//             }

//             // CIN
//             $cinFile = $this->request->getFile('contractor_cin_doc');
//             if ($cinFile && $cinFile->isValid() && !$cinFile->hasMoved()) {
//                 $uploadPathcin ='uploads/contractcin/';
//                 if (!is_dir($uploadPathcin)) mkdir($uploadPathcin, 0777, true);
//                 $newFileNamecin = 'contractcin_' . $cinFile->getRandomName();
//                 $cinFile->move($uploadPathcin, $newFileNamecin);
//                 $postData['contractor_cin_doc'] = $uploadPathcin . $newFileNamecin;
//             } else {
//                 echo view('common/header', $data);
//                 echo view('contractors/create', $data);
//                 echo view('common/footer');
//                 return;
//             }

//             // Company Reg
//             $companyregFile = $this->request->getFile('contractor_company_reg_date_doc');
//             if ($companyregFile && $companyregFile->isValid() && !$companyregFile->hasMoved()) {
//                 $uploadPathcompanyreg ='uploads/contractcompanyreg/';
//                 if (!is_dir($uploadPathcompanyreg)) mkdir($uploadPathcompanyreg, 0777, true);
//                 $newFileNamecompanyreg = 'contractcompanyreg_' . $companyregFile->getRandomName();
//                 $companyregFile->move($uploadPathcompanyreg, $newFileNamecompanyreg);
//                 $postData['contractor_date_of_registration_doc'] = $uploadPathcompanyreg . $newFileNamecompanyreg;
//             } else {
//                 echo view('common/header', $data);
//                 echo view('contractors/create', $data);
//                 echo view('common/footer');
//                 return;
//             }

//             // Solvency
//             $solvencyFile = $this->request->getFile('contractor_solvency_doc');
//             if ($solvencyFile && $solvencyFile->isValid() && !$solvencyFile->hasMoved()) {
//                 $uploadPathsolvency = 'uploads/contractsolvency/';
//                 if (!is_dir($uploadPathsolvency)) mkdir($uploadPathsolvency, 0777, true);
//                 $newFileNamesolvency = 'contractsolvency_' . $solvencyFile->getRandomName();
//                 $solvencyFile->move($uploadPathsolvency, $newFileNamesolvency);
//                 $postData['contractor_solvency_doc'] = $uploadPathsolvency . $newFileNamesolvency;
//             } else {
//                 echo view('common/header', $data);
//                 echo view('contractors/create', $data);
//                 echo view('common/footer');
//                 return;
//             }
            
            
//             $profileFile = $this->request->getFile('profile_picture');
// if ($profileFile && $profileFile->isValid() && !$profileFile->hasMoved()) {
//     $uploadPathprofile = 'uploads/contractprofile/';
//     if (!is_dir($uploadPathprofile)) mkdir($uploadPathprofile, 0777, true);
//     $newFileNameprofile = 'contractprofile_' . $profileFile->getRandomName();
//     $profileFile->move($uploadPathprofile, $newFileNameprofile);
//     $postData['profile'] = $uploadPathprofile . $newFileNameprofile;
// } else {
//     echo view('common/header', $data);
//     echo view('contractors/create', $data);
//     echo view('common/footer');
//     return;
// }

// $joinprofile1File = $this->request->getFile('joinprofile1');
// if ($joinprofile1File && $joinprofile1File->isValid() && !$joinprofile1File->hasMoved()) {
//     $uploadPathjoinprofile1 = 'uploads/contractjoinprofile1/';
//     if (!is_dir($uploadPathjoinprofile1)) mkdir($uploadPathjoinprofile1, 0777, true);
//     $newFileNamejoinprofile1 = 'contractjoinprofile1_' . $joinprofile1File->getRandomName();
//     $joinprofile1File->move($uploadPathjoinprofile1, $newFileNamejoinprofile1);
//     $postData['joinprofile1'] = $uploadPathjoinprofile1 . $newFileNamejoinprofile1;
// } else {
//     echo view('common/header', $data);
//     echo view('contractors/create', $data);
//     echo view('common/footer');
//     return;
// }

// $joinprofile2File = $this->request->getFile('joinprofile2');
// if ($joinprofile2File && $joinprofile2File->isValid() && !$joinprofile2File->hasMoved()) {
//     $uploadPathjoinprofile2 = 'uploads/contractjoinprofile2/';
//     if (!is_dir($uploadPathjoinprofile2)) mkdir($uploadPathjoinprofile2, 0777, true);
//     $newFileNamejoinprofile2 = 'contractjoinprofile2_' . $joinprofile2File->getRandomName();
//     $joinprofile2File->move($uploadPathjoinprofile2, $newFileNamejoinprofile2);
//     $postData['joinprofile2'] = $uploadPathjoinprofile2 . $newFileNamejoinprofile2;
// } else {
//     echo view('common/header', $data);
//     echo view('contractors/create', $data);
//     echo view('common/footer');
//     return;
// }


//             // Contractor Number
//             $division = $this->getDivisionName($postData['contractor_division']);
//              // 10-05-2025 use district name instent of district code
//             //$district = $this->getDistrictName($postData['contractor_district']);
//             $district = $this->getDistrictCode($postData['contractor_district']);
//             $div3 = strtoupper(substr($division, 0, 3));
//             $dis3 = strtoupper(substr($district, 0, 3));
//             $postData['contractor_number'] = 'TAHDCO/CTR/' . $div3 . '/' . $dis3 . '/' . rand(11111, 99999);
//             $postData['contractor_date_of_registration'] = date('Y-m-d');
//             $postData['contractor_status'] = '1';
            


//             $contractorsModel = new ContractorsModel();
// //  print_r($postData);
//             if ($contractorsModel->insert($postData)) {
//                 // print_r($postData);
//                 // exit;
//                 session()->setFlashdata('message', 'Added Successfully!');
//                 session()->setFlashdata('alert-class', 'alert-success');

//                 $sessData = $session->get();
//                 $plainPassword = rand(10000000, 99999999);
//                 $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
//                 $username = strtolower(str_replace(' ', '_', $postData['contractor_name']));

//                 $userData = [
//                     'username' => $username,
//                     'useremail' => trim($postData['contractor_email']),
//                     'usermobile' => trim($postData['contractor_mobile']),
//                     'usertype' => 5,
//                     'userpassword' => $hashedPassword,
//                     'userstatus' => 1,
//                     'usercreated_by' => $sessData['id'],
//                     'contractor_ref_id' => $contractorsModel->getInsertID()
//                 ];

//                 $this->auth_model->insert($userData);

//                 $smsText = 'Dear Contractor, your username is ' . $username . ' and password is ' . $plainPassword . '. -TAHDCO';
//                 sendSMSOG('1107167868930349226', $smsText, '91' . trim($postData['contractor_mobile']));

//                 return redirect()->to('contractors/create');
//             }
//         }
//     }
//     echo view('common/header', $data);
//     echo view('contractors/create', $data);
//     echo view('common/footer');
// }

// public function create() {
//     $session = session();

//     if ($this->session->login_type != 1) {
//         throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
//     }

//     helper(['form', 'text']);
//     $request = service('request');
//     $postData = $request->getPost();

//     $data['title'] = 'TAHDCO - Import Contractors';
//     $data['contractors_menu_open'] = 'menu-open';
//     $data['contractors_menu_load'] = 'active';
//     $data['divisions'] = $this->db->query('SELECT * FROM divisions ORDER BY division_name ASC')->getResult();
//     $data['districts'] = $this->db->query('SELECT * FROM districts ORDER BY district_name ASC')->getResult();
//     $data['districts1'] = $data['districts'];
//     $data['community'] = $this->db->query('SELECT * FROM community ORDER BY community_id ASC')->getResult();
//     $data['caste'] = $this->db->query('SELECT * FROM caste ORDER BY caste_id ASC')->getResult();
//     $data['category'] = $this->db->query('SELECT * FROM contractor_category ORDER BY category_name ASC')->getResult();
//     $data['class1'] = $this->db->query('SELECT * FROM contractor_class ORDER BY class_name ASC')->getResult();
//     $data['gender'] = $this->db->query('SELECT * FROM gender ORDER BY gender_id ASC')->getResult();

//     if (isset($postData['submit'])) {
//         $rules = [
//             'contractor_community' => 'required',
//             'contractor_caste' => 'required',
//             'contractor_division' => 'required',
//             'contractor_district' => 'required',
//             'contractor_category' => 'required',
//             'contractor_class' => 'required',
//             // 'contractor_name' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
//             'contractor_name' => 'required',
//             'contractor_mobile' => 'required|regex_match[/^[0-9]{10}$/]',
//             'contractor_community_ctf_number' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
//             'contractor_email' => 'required|valid_email',
//             // 'contractor_companyname' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
//             'contractor_companyname' => 'required',
//             'contractor_company_division' => 'required',
//             'contractor_company_district' => 'required',
//             'contractor_company_state' => 'required',
//             'contractor_company_pincode' => 'required|regex_match[/^[a-zA-Z0-9]{6}$/]',
//             'contractor_company_mobile1' => 'required',
//             'contractor_solvency' => 'required',
//             'contractor_company_reg_date' => 'required',
//             'contractor_pan' => 'required|regex_match[/^[a-zA-Z0-9]{10}$/]',
//             'contractor_gstin' => 'required|regex_match[/^[a-zA-Z0-9]{15}$/]'
//         ];

//         // First validate all fields including files
//         $validation = \Config\Services::validation();
//         $validation->setRules($rules);
        
//         if (!$validation->withRequest($this->request)->run()) {
//             // Validation failed, show form with errors
//             $data['validation'] = $validation;
//             $data['postdata'] = $postData;
//         } else {
//             // Form validation passed, now check for duplicates
//             if ($this->check_duplicate($postData) > 0) {
//                 session()->setFlashdata('message', 'Duplicate Email/PAN/CIN/GSTIN/Company names are not allowed');
//                 session()->setFlashdata('alert-class', 'alert-danger');
//                 $data['postdata'] = $postData;
//             } else {
//                 // All validations passed, process the files and save data
                
//                 // GSTIN
//                 $gstinFile = $this->request->getFile('contractor_gstin_doc_file');
//                 if ($gstinFile && $gstinFile->isValid() && !$gstinFile->hasMoved()) {
//                     $uploadPath = 'uploads/contractgstin/';
//                     if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);
//                     $newFileName = 'contractgstin_' . $gstinFile->getRandomName();
//                     $gstinFile->move($uploadPath, $newFileName);
//                     $postData['contractor_gstin_doc'] = $uploadPath . $newFileName;
//                 }

//                 // PAN
//                 $panFile = $this->request->getFile('contractor_pan_doc');
//                 if ($panFile && $panFile->isValid() && !$panFile->hasMoved()) {
//                     $uploadPathpan = 'uploads/contractpan/';
//                     if (!is_dir($uploadPathpan)) mkdir($uploadPathpan, 0777, true);
//                     $newFileNamepan = 'contractpan_' . $panFile->getRandomName();
//                     $panFile->move($uploadPathpan, $newFileNamepan);
//                     $postData['contractor_pan_doc'] = $uploadPathpan . $newFileNamepan;
//                 }

//                 // CIN
//                 $cinFile = $this->request->getFile('contractor_cin_doc');
//                 if ($cinFile && $cinFile->isValid() && !$cinFile->hasMoved()) {
//                     $uploadPathcin = 'uploads/contractcin/';
//                     if (!is_dir($uploadPathcin)) mkdir($uploadPathcin, 0777, true);
//                     $newFileNamecin = 'contractcin_' . $cinFile->getRandomName();
//                     $cinFile->move($uploadPathcin, $newFileNamecin);
//                     $postData['contractor_cin_doc'] = $uploadPathcin . $newFileNamecin;
//                 }

//                 // Company Reg
//                 $companyregFile = $this->request->getFile('contractor_company_reg_date_doc');
//                 if ($companyregFile && $companyregFile->isValid() && !$companyregFile->hasMoved()) {
//                     $uploadPathcompanyreg = 'uploads/contractcompanyreg/';
//                     if (!is_dir($uploadPathcompanyreg)) mkdir($uploadPathcompanyreg, 0777, true);
//                     $newFileNamecompanyreg = 'contractcompanyreg_' . $companyregFile->getRandomName();
//                     $companyregFile->move($uploadPathcompanyreg, $newFileNamecompanyreg);
//                     $postData['contractor_date_of_registration_doc'] = $uploadPathcompanyreg . $newFileNamecompanyreg;
//                 }

//                 // Solvency
//                 $solvencyFile = $this->request->getFile('contractor_solvency_doc');
//                 if ($solvencyFile && $solvencyFile->isValid() && !$solvencyFile->hasMoved()) {
//                     $uploadPathsolvency = 'uploads/contractsolvency/';
//                     if (!is_dir($uploadPathsolvency)) mkdir($uploadPathsolvency, 0777, true);
//                     $newFileNamesolvency = 'contractsolvency_' . $solvencyFile->getRandomName();
//                     $solvencyFile->move($uploadPathsolvency, $newFileNamesolvency);
//                     $postData['contractor_solvency_doc'] = $uploadPathsolvency . $newFileNamesolvency;
//                 }
                
//                 // Profile Picture
//                 $profileFile = $this->request->getFile('profile_picture');
//                 if ($profileFile && $profileFile->isValid() && !$profileFile->hasMoved()) {
//                     $uploadPathprofile = 'uploads/contractprofile/';
//                     if (!is_dir($uploadPathprofile)) mkdir($uploadPathprofile, 0777, true);
//                     $newFileNameprofile = 'contractprofile_' . $profileFile->getRandomName();
//                     $profileFile->move($uploadPathprofile, $newFileNameprofile);
//                     $postData['profile'] = $uploadPathprofile . $newFileNameprofile;
//                 }

//                 // Join Profile 1
//                 $joinprofile1File = $this->request->getFile('joinprofile1');
//                 if ($joinprofile1File && $joinprofile1File->isValid() && !$joinprofile1File->hasMoved()) {
//                     $uploadPathjoinprofile1 = 'uploads/contractjoinprofile1/';
//                     if (!is_dir($uploadPathjoinprofile1)) mkdir($uploadPathjoinprofile1, 0777, true);
//                     $newFileNamejoinprofile1 = 'contractjoinprofile1_' . $joinprofile1File->getRandomName();
//                     $joinprofile1File->move($uploadPathjoinprofile1, $newFileNamejoinprofile1);
//                     $postData['joinprofile1'] = $uploadPathjoinprofile1 . $newFileNamejoinprofile1;
//                 }

//                 // Join Profile 2
//                 $joinprofile2File = $this->request->getFile('joinprofile2');
//                 if ($joinprofile2File && $joinprofile2File->isValid() && !$joinprofile2File->hasMoved()) {
//                     $uploadPathjoinprofile2 = 'uploads/contractjoinprofile2/';
//                     if (!is_dir($uploadPathjoinprofile2)) mkdir($uploadPathjoinprofile2, 0777, true);
//                     $newFileNamejoinprofile2 = 'contractjoinprofile2_' . $joinprofile2File->getRandomName();
//                     $joinprofile2File->move($uploadPathjoinprofile2, $newFileNamejoinprofile2);
//                     $postData['joinprofile2'] = $uploadPathjoinprofile2 . $newFileNamejoinprofile2;
//                 }

//                 // Contractor Number
//                 $division = $this->getDivisionName($postData['contractor_division']);
//                 $district = $this->getDistrictCode($postData['contractor_district']);
//                 $div3 = strtoupper(substr($division, 0, 3));
//                 $dis3 = strtoupper(substr($district, 0, 3));
//                 $year = date("Y");
//                 $categoryID = $postData['contractor_category'];
//                 $classID = $postData['contractor_class'];
//                 $categoryRow = $this->db->query("SELECT category_name FROM contractor_category WHERE category_id = ?", [$categoryID])->getRow();
//                 $classRow = $this->db->query("SELECT class_name FROM contractor_class WHERE class_id = ?", [$classID])->getRow();
//                 $categoryCode = $categoryRow ? $categoryRow->category_name : 'UNK';
//                 $classCode = $classRow ? $classRow->class_name : 'UNK';
//                 // $postData['contractor_number'] = 'TAHDCO/CTR/' . $div3 . '/' . $dis3 . '/' . rand(11111, 99999);
//                 $contractorCode = cfg('numbering.contractor_prefix') . '/' . $dis3 . '/' . $year . '/' . $categoryCode . '-' . $classCode . '/' . str_pad(rand(11111, 99999), 5, '0', STR_PAD_LEFT);
//                 $postData['contractor_date_of_registration'] = date('Y-m-d');
//                 $postData['contractor_status'] = '0';
//                 $postData['contractor_number'] = $contractorCode;
                

//                 $contractorsModel = new ContractorsModel();
// // print_r($postData);
// if ($contractorsModel->insert($postData)) {

//     // Fetch the inserted record
//     $contractor = $contractorsModel->find($contractorsModel->getInsertID());

//     // Verify if the record is successfully retrieved
//     if ($contractor) {
//         session()->setFlashdata('message', $contractor['contractor_number'] . ' Contractor Created And Sent For Approval');
//         session()->setFlashdata('alert-class', 'alert-success');
//     } else {
//         session()->setFlashdata('message', 'Contractor Created But Unable to Retrieve Contractor Number');
//         session()->setFlashdata('alert-class', 'alert-warning');
//     }

//     $sessData = $session->get();
//     $plainPassword = rand(10000000, 99999999);
//     $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
//     $username = strtolower(str_replace(' ', '_', $postData['contractor_name']));

//     $userData = [
//         'username' => $username,
//         'useremail' => trim($postData['contractor_email']),
//         'usermobile' => trim($postData['contractor_mobile']),
//         'usertype' => 5,
//         'userpassword' => $hashedPassword,
//         'userstatus' => 1,
//         'usercreated_by' => $sessData['id'],
//         'contractor_ref_id' => $contractorsModel->getInsertID()
//     ];

//     $this->auth_model->insert($userData);
//      $mail_message='Dear '.$postData['contractor_name'].','. "\r\n";
//                 $mail_message.='<br><br>Your username is <b>'.$username.'</b><br> Your Password is <b>'.$plainPassword.'</b>'."\r\n";
               
//                 $mail_message.='<br><br>Thanks & Regards';
//                 $mail_message.='<br>' . cfg('brand.org_short') . ' Admin';

//     $smsText = 'Dear Contractor, your username is ' . $username . ' and password is ' . $plainPassword . '. -TAHDCO';
//     sendSMSOG('1107167868930349226', $smsText, '91' . trim($postData['contractor_mobile']));
    
//     $email = \Config\Services::email();

//                 $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
               
//                 $email->setTo(TOEMAIL);
//                 $email->setCC(trim($postData['contractor_email']));
//                  $a1 = BCCEMAILS;
//                 array_push($a1,trim($sess["email"]));
//                  $email->setBCC($a1);
//                 $email->setSubject('Your ' . cfg('brand.org_short') . ' Contractor account is created');
//                 $email->setMessage($mail_message);
                
//                 $email->send();
                
                
                
//                 sleep(1);
    

//     return redirect()->to('contractors/create');
// }
//             }
//         }
//     }

//     echo view('common/header', $data);
//     echo view('contractors/create', $data);
//     echo view('common/footer');
// }

// TIPS PROD WORKING FUNCTION

// public function create() {
//     $session = session();

//     if ($this->session->login_type != 1) {
//         throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
//     }

//     helper(['form', 'text']);
//     $request = service('request');
//     $postData = $request->getPost();

//     $data['title'] = 'TAHDCO - Import Contractors';
//     $data['contractors_menu_open'] = 'menu-open';
//     $data['contractors_menu_load'] = 'active';
//     $data['divisions'] = $this->db->query('SELECT * FROM divisions ORDER BY division_name ASC')->getResult();
//     $data['districts'] = $this->db->query('SELECT * FROM districts ORDER BY district_name ASC')->getResult();
//     $data['districts1'] = $data['districts'];
//     $data['community'] = $this->db->query('SELECT * FROM community ORDER BY community_id ASC')->getResult();
//     $data['caste'] = $this->db->query('SELECT * FROM caste ORDER BY caste_id ASC')->getResult();
//     $data['category'] = $this->db->query('SELECT * FROM contractor_category ORDER BY category_name ASC')->getResult();
//     $data['class1'] = $this->db->query('SELECT * FROM contractor_class ORDER BY class_name ASC')->getResult();
//     $data['gender'] = $this->db->query('SELECT * FROM gender ORDER BY gender_id ASC')->getResult();

//     if (isset($postData['submit'])) {
//         $rules = [
//             'contractor_community' => 'required',
//             'contractor_caste' => 'required',
//             'contractor_division' => 'required',
//             'contractor_district' => 'required',
//             'contractor_category' => 'required',
//             'contractor_class' => 'required',
//             'contractor_name' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
//             'contractor_mobile' => 'required|regex_match[/^[0-9]{10}$/]',
//             'contractor_community_ctf_number' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
//             'contractor_email' => 'required|valid_email',
//             'contractor_companyname' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
//             'contractor_company_division' => 'required',
//             'contractor_company_district' => 'required',
//             'contractor_company_state' => 'required',
//             'contractor_company_pincode' => 'required|regex_match[/^[a-zA-Z0-9]{6}$/]',
//             'contractor_company_mobile1' => 'required',
//             'contractor_solvency' => 'required',
//             'contractor_company_reg_date' => 'required',
//             'contractor_pan' => 'required|regex_match[/^[a-zA-Z0-9]{10}$/]',
//             'contractor_gstin' => 'required|regex_match[/^[a-zA-Z0-9]{15}$/]'
//         ];

//         // First validate all fields including files
//         $validation = \Config\Services::validation();
//         $validation->setRules($rules);
        
//         if (!$validation->withRequest($this->request)->run()) {
//             // Validation failed, show form with errors
//             $data['validation'] = $validation;
//             $data['postdata'] = $postData;
//         } else {
//             // Form validation passed, now check for duplicates
//             if ($this->check_duplicate($postData) > 0) {
//                 session()->setFlashdata('message', 'Duplicate Email/PAN/CIN/GSTIN/Company names are not allowed');
//                 session()->setFlashdata('alert-class', 'alert-danger');
//                 $data['postdata'] = $postData;
//             } else {
//                 // All validations passed, process the files and save data
                
//                 // GSTIN
//                 $gstinFile = $this->request->getFile('contractor_gstin_doc_file');
//                 if ($gstinFile && $gstinFile->isValid() && !$gstinFile->hasMoved()) {
//                     $uploadPath = 'uploads/contractgstin/';
//                     if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);
//                     $newFileName = 'contractgstin_' . $gstinFile->getRandomName();
//                     $gstinFile->move($uploadPath, $newFileName);
//                     $postData['contractor_gstin_doc'] = $uploadPath . $newFileName;
//                 }

//                 // PAN
//                 $panFile = $this->request->getFile('contractor_pan_doc');
//                 if ($panFile && $panFile->isValid() && !$panFile->hasMoved()) {
//                     $uploadPathpan = 'uploads/contractpan/';
//                     if (!is_dir($uploadPathpan)) mkdir($uploadPathpan, 0777, true);
//                     $newFileNamepan = 'contractpan_' . $panFile->getRandomName();
//                     $panFile->move($uploadPathpan, $newFileNamepan);
//                     $postData['contractor_pan_doc'] = $uploadPathpan . $newFileNamepan;
//                 }

//                 // CIN
//                 $cinFile = $this->request->getFile('contractor_cin_doc');
//                 if ($cinFile && $cinFile->isValid() && !$cinFile->hasMoved()) {
//                     $uploadPathcin = 'uploads/contractcin/';
//                     if (!is_dir($uploadPathcin)) mkdir($uploadPathcin, 0777, true);
//                     $newFileNamecin = 'contractcin_' . $cinFile->getRandomName();
//                     $cinFile->move($uploadPathcin, $newFileNamecin);
//                     $postData['contractor_cin_doc'] = $uploadPathcin . $newFileNamecin;
//                 }

//                 // Company Reg
//                 $companyregFile = $this->request->getFile('contractor_company_reg_date_doc');
//                 if ($companyregFile && $companyregFile->isValid() && !$companyregFile->hasMoved()) {
//                     $uploadPathcompanyreg = 'uploads/contractcompanyreg/';
//                     if (!is_dir($uploadPathcompanyreg)) mkdir($uploadPathcompanyreg, 0777, true);
//                     $newFileNamecompanyreg = 'contractcompanyreg_' . $companyregFile->getRandomName();
//                     $companyregFile->move($uploadPathcompanyreg, $newFileNamecompanyreg);
//                     $postData['contractor_date_of_registration_doc'] = $uploadPathcompanyreg . $newFileNamecompanyreg;
//                 }

//                 // Solvency
//                 $solvencyFile = $this->request->getFile('contractor_solvency_doc');
//                 if ($solvencyFile && $solvencyFile->isValid() && !$solvencyFile->hasMoved()) {
//                     $uploadPathsolvency = 'uploads/contractsolvency/';
//                     if (!is_dir($uploadPathsolvency)) mkdir($uploadPathsolvency, 0777, true);
//                     $newFileNamesolvency = 'contractsolvency_' . $solvencyFile->getRandomName();
//                     $solvencyFile->move($uploadPathsolvency, $newFileNamesolvency);
//                     $postData['contractor_solvency_doc'] = $uploadPathsolvency . $newFileNamesolvency;
//                 }
                
//                 // Profile Picture
//                 $profileFile = $this->request->getFile('profile_picture');
//                 if ($profileFile && $profileFile->isValid() && !$profileFile->hasMoved()) {
//                     $uploadPathprofile = 'uploads/contractprofile/';
//                     if (!is_dir($uploadPathprofile)) mkdir($uploadPathprofile, 0777, true);
//                     $newFileNameprofile = 'contractprofile_' . $profileFile->getRandomName();
//                     $profileFile->move($uploadPathprofile, $newFileNameprofile);
//                     $postData['profile'] = $uploadPathprofile . $newFileNameprofile;
//                 }

//                 // Join Profile 1
//                 $joinprofile1File = $this->request->getFile('joinprofile1');
//                 if ($joinprofile1File && $joinprofile1File->isValid() && !$joinprofile1File->hasMoved()) {
//                     $uploadPathjoinprofile1 = 'uploads/contractjoinprofile1/';
//                     if (!is_dir($uploadPathjoinprofile1)) mkdir($uploadPathjoinprofile1, 0777, true);
//                     $newFileNamejoinprofile1 = 'contractjoinprofile1_' . $joinprofile1File->getRandomName();
//                     $joinprofile1File->move($uploadPathjoinprofile1, $newFileNamejoinprofile1);
//                     $postData['joinprofile1'] = $uploadPathjoinprofile1 . $newFileNamejoinprofile1;
//                 }

//                 // Join Profile 2
//                 $joinprofile2File = $this->request->getFile('joinprofile2');
//                 if ($joinprofile2File && $joinprofile2File->isValid() && !$joinprofile2File->hasMoved()) {
//                     $uploadPathjoinprofile2 = 'uploads/contractjoinprofile2/';
//                     if (!is_dir($uploadPathjoinprofile2)) mkdir($uploadPathjoinprofile2, 0777, true);
//                     $newFileNamejoinprofile2 = 'contractjoinprofile2_' . $joinprofile2File->getRandomName();
//                     $joinprofile2File->move($uploadPathjoinprofile2, $newFileNamejoinprofile2);
//                     $postData['joinprofile2'] = $uploadPathjoinprofile2 . $newFileNamejoinprofile2;
//                 }

//                 // Contractor Number
//                 $division = $this->getDivisionName($postData['contractor_division']);
//                 $district = $this->getDistrictCode($postData['contractor_district']);
//                 $div3 = strtoupper(substr($division, 0, 3));
//                 $dis3 = strtoupper(substr($district, 0, 3));
//                 $postData['contractor_number'] = 'TAHDCO/CTR/' . $div3 . '/' . $dis3 . '/' . rand(11111, 99999);
//                 $postData['contractor_date_of_registration'] = date('Y-m-d');
//                 $postData['contractor_status'] = '0';

                

//                 $contractorsModel = new ContractorsModel();
// // print_r($postData);
// if ($contractorsModel->insert($postData)) {

//     // Fetch the inserted record
//     $contractor = $contractorsModel->find($contractorsModel->getInsertID());

//     // Verify if the record is successfully retrieved
//     if ($contractor) {
//         session()->setFlashdata('message', $contractor['contractor_number'] . ' Contractor Created And Sent For Approval');
//         session()->setFlashdata('alert-class', 'alert-success');
//     } else {
//         session()->setFlashdata('message', 'Contractor Created But Unable to Retrieve Contractor Number');
//         session()->setFlashdata('alert-class', 'alert-warning');
//     }

//     $sessData = $session->get();
//     $plainPassword = rand(10000000, 99999999);
//     $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
//     $username = strtolower(str_replace(' ', '_', $postData['contractor_name']));

//     $userData = [
//         'username' => $username,
//         'useremail' => trim($postData['contractor_email']),
//         'usermobile' => trim($postData['contractor_mobile']),
//         'usertype' => 5,
//         'userpassword' => $hashedPassword,
//         'userstatus' => 1,
//         'usercreated_by' => $sessData['id'],
//         'contractor_ref_id' => $contractorsModel->getInsertID()
//     ];

//     $this->auth_model->insert($userData);
//      $mail_message='Dear '.$postData['contractor_name'].','. "\r\n";
//                 $mail_message.='<br><br>Your username is <b>'.$username.'</b><br> Your Password is <b>'.$plainPassword.'</b>'."\r\n";
               
//                 $mail_message.='<br><br>Thanks & Regards';
//                 $mail_message.='<br>' . cfg('brand.org_short') . ' Admin';

//     $smsText = 'Dear Contractor, your username is ' . $username . ' and password is ' . $plainPassword . '. -TAHDCO';
//     sendSMSOG('1107167868930349226', $smsText, '91' . trim($postData['contractor_mobile']));
    
//     $email = \Config\Services::email();

//                 $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
               
//                 $email->setTo(TOEMAIL);
//                 $email->setCC(trim($postData['contractor_email']));
//                  $a1 = BCCEMAILS;
//                 array_push($a1,trim($sess["email"]));
//                  $email->setBCC($a1);
//                 $email->setSubject('Your ' . cfg('brand.org_short') . ' Contractor account is created');
//                 $email->setMessage($mail_message);
                
//                 $email->send();
                
                
                
//                 sleep(1);
    

//     return redirect()->to('contractors/create');
// }
//             }
//         }
//     }

//     echo view('common/header', $data);
//     echo view('contractors/create', $data);
//     echo view('common/footer');
// }

// 20/06/2025 Karan

public function create() {
    $session = session();

    if ($this->session->login_type != 1) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    helper(['form', 'text']);
    $request = service('request');
    $postData = $request->getPost();

    $data = [
        'title' => 'Pixous - Create Contractor',
        'contractors_menu_open' => 'menu-open',
        'contractors_menu_load' => 'active',
        'divisions' => $this->db->query('SELECT * FROM divisions ORDER BY division_name ASC')->getResult(),
        'districts' => $this->db->query('SELECT * FROM districts ORDER BY district_name ASC')->getResult(),
        'districts1' => $this->db->query('SELECT * FROM districts ORDER BY district_name ASC')->getResult(),
        'community' => $this->db->query('SELECT * FROM community ORDER BY community_id ASC')->getResult(),
        'caste' => $this->db->query('SELECT * FROM caste ORDER BY caste_id ASC')->getResult(),
        'category' => $this->db->query('SELECT * FROM contractor_category ORDER BY category_name ASC')->getResult(),
        'class1' => $this->db->query('SELECT * FROM contractor_class ORDER BY class_name ASC')->getResult(),
        'gender' => $this->db->query('SELECT * FROM gender ORDER BY gender_id ASC')->getResult()
    ];

    // Support both normal and AJAX form submission
    if ($this->request->isAJAX() || isset($postData['submit'])) {
        $rules = [
            'contractor_community' => 'required',
            'contractor_caste' => 'required',
            'contractor_division' => 'required',
            'contractor_district' => 'required',
            'contractor_category' => 'required',
            'contractor_class' => 'required',
            'contractor_name' => 'required',
            'contractor_mobile' => 'required|regex_match[/^[0-9]{10}$/]',
            'contractor_community_ctf_number' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
            'contractor_email' => 'required|valid_email',
            'contractor_companyname' => 'required',
            'contractor_company_division' => 'required',
            'contractor_company_district' => 'required',
            'contractor_company_state' => 'required',
            'contractor_company_pincode' => 'required|regex_match[/^[a-zA-Z0-9]{6}$/]',
            'contractor_company_mobile1' => 'required',
            'contractor_solvency' => 'required',
            'contractor_company_reg_date' => 'required',
            'contractor_pan' => 'required|regex_match[/^[a-zA-Z0-9]{10}$/]',
            'contractor_gstin' => 'required|regex_match[/^[a-zA-Z0-9]{15}$/]'
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules);

        if (!$validation->withRequest($this->request)->run()) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'errors' => $validation->getErrors()
                ]);
            } else {
                $data['validation'] = $validation;
                $data['postdata'] = $postData;
                return view('common/header', $data)
                    . view('contractors/create', $data)
                    . view('common/footer');
            }
        }

        // if ($this->check_duplicate($postData) > 0) {
        //     $errorMsg = 'Duplicate Email/PAN/CIN/GSTIN/Company names are not allowed';
        //     if ($this->request->isAJAX()) {
        //         return $this->response->setJSON([
        //             'status' => 'error',
        //             'errors' => ['duplicate' => $errorMsg]
        //         ]);
        //     } else {
        //         session()->setFlashdata('message', $errorMsg);
        //         session()->setFlashdata('alert-class', 'alert-danger');
        //         $data['postdata'] = $postData;
        //         return view('common/header', $data)
        //             . view('contractors/create', $data)
        //             . view('common/footer');
        //     }
        // }

        // Upload files
        $filesMap = [
            'contractor_gstin_doc_file' => ['uploads/contractgstin/', 'contractor_gstin_doc', 'contractgstin_'],
            'contractor_pan_doc' => ['uploads/contractpan/', 'contractor_pan_doc', 'contractpan_'],
            'contractor_cin_doc' => ['uploads/contractcin/', 'contractor_cin_doc', 'contractcin_'],
            'contractor_company_reg_date_doc' => ['uploads/contractcompanyreg/', 'contractor_date_of_registration_doc', 'contractcompanyreg_'],
            'contractor_solvency_doc' => ['uploads/contractsolvency/', 'contractor_solvency_doc', 'contractsolvency_'],
            'profile_picture' => ['uploads/contractprofile/', 'profile', 'contractprofile_'],
            'joinprofile1' => ['uploads/contractjoinprofile1/', 'joinprofile1', 'contractjoinprofile1_'],
            'joinprofile2' => ['uploads/contractjoinprofile2/', 'joinprofile2', 'contractjoinprofile2_']
        ];

        foreach ($filesMap as $field => [$dir, $saveKey, $prefix]) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                if (!is_dir($dir)) mkdir($dir, 0777, true);
                $newName = $prefix . $file->getRandomName();
                $file->move($dir, $newName);
                $postData[$saveKey] = $dir . $newName;
            }
        }

        // Generate contractor number
        $division = $this->getDivisionName($postData['contractor_division']);
        $district = $this->getDistrictCode($postData['contractor_district']);
        $div3 = strtoupper(substr($division, 0, 3));
        $dis3 = strtoupper(substr($district, 0, 3));
        $year = date("Y");

        $categoryRow = $this->db->query("SELECT category_name FROM contractor_category WHERE category_id = ?", [$postData['contractor_category']])->getRow();
        $classRow = $this->db->query("SELECT class_name FROM contractor_class WHERE class_id = ?", [$postData['contractor_class']])->getRow();
        $categoryCode = $categoryRow ? $categoryRow->category_name : 'UNK';
        $classCode = $classRow ? $classRow->class_name : 'UNK';

        $contractorCode = cfg('numbering.contractor_prefix') . '/' . $dis3 . '/' . $year . '/' . $categoryCode . '-' . $classCode . '/' . str_pad(rand(11111, 99999), 5, '0', STR_PAD_LEFT);
        $postData['contractor_number'] = $contractorCode;
        $postData['contractor_status'] = '0';
        $postData['contractor_date_of_registration'] = date('Y-m-d');

        // Insert contractor
        $contractorsModel = new ContractorsModel();
        if ($contractorsModel->insert($postData)) {
            $insertId = $contractorsModel->getInsertID();
            $contractor = $contractorsModel->find($insertId);

            $plainPassword = rand(10000000, 99999999);
            $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
            $username = strtolower(str_replace(' ', '_', $postData['contractor_name']));
            $sessData = $session->get();

            $userData = [
                'username' => $username,
                'useremail' => trim($postData['contractor_email']),
                'usermobile' => trim($postData['contractor_mobile']),
                'usertype' => 5,
                'userpassword' => $hashedPassword,
                'userstatus' => 1,
                'usercreated_by' => $sessData['id'],
                'contractor_ref_id' => $insertId
            ];
            $this->auth_model->insert($userData);

            // Send SMS & Email
            $smsText = 'Dear Contractor, your username is ' . $username . ' and password is ' . $plainPassword . '. -TAHDCO';
            sendSMSOG('1107167868930349226', $smsText, '91' . trim($postData['contractor_mobile']));

            $email = \Config\Services::email();
            $mail_message = 'Dear ' . $postData['contractor_name'] . ',<br><br>'
                . 'Your username is <b>' . $username . '</b><br>'
                . 'Your Password is <b>' . $plainPassword . '</b><br><br>'
                . 'Thanks & Regards<br>' . cfg('brand.org_short') . ' Admin';

            $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
            $email->setTo(TOEMAIL);
            $email->setCC(trim($postData['contractor_email']));
            $bcc = BCCEMAILS;
            array_push($bcc, trim($sessData['email']));
            $email->setBCC($bcc);
            $email->setSubject('Your ' . cfg('brand.org_short') . ' Contractor account is created');
            $email->setMessage($mail_message);
            $email->send();

            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => $contractor['contractor_number'] . ' Contractor Created And Sent For Approval'
                ]);
            } else {
                session()->setFlashdata('message', $contractor['contractor_number'] . ' Contractor Created And Sent For Approval');
                session()->setFlashdata('alert-class', 'alert-success');
                return redirect()->to('contractors/create');
            }
        }
    }

    // Initial load
    echo view('common/header', $data);
    echo view('contractors/create', $data);
    echo view('common/footer');
}

public function createUR() {
    $session = session();

    if ($this->session->login_type != 1) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    helper(['form', 'text']);
    $request = service('request');
    $postData = $request->getPost();

    // Support both normal and AJAX form submission
    if ($this->request->isAJAX() || isset($postData['submit'])) {
        $rules = [
            'contractor_name' => 'required',
            'contractor_mobile' => 'required|regex_match[/^[0-9]{10}$/]',
            'contractor_community_ctf_number' => 'required|regex_match[/^[a-zA-Z0-9_ ]*$/]',
            'contractor_email' => 'required|valid_email',
            'contractor_solvency' => 'required'
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules);

        if (!$validation->withRequest($this->request)->run()) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'errors' => $validation->getErrors()
                ]);
            } else {
                $data['validation'] = $validation;
                $data['postdata'] = $postData;
                return view('common/header', $data)
                    . view('contractors/create', $data)
                    . view('common/footer');
            }
        }

        // if ($this->check_duplicate($postData) > 0) {
        //     $errorMsg = 'Duplicate Email/PAN/CIN/GSTIN/Company names are not allowed';
        //     if ($this->request->isAJAX()) {
        //         return $this->response->setJSON([
        //             'status' => 'error',
        //             'errors' => ['duplicate' => $errorMsg]
        //         ]);
        //     } else {
        //         session()->setFlashdata('message', $errorMsg);
        //         session()->setFlashdata('alert-class', 'alert-danger');
        //         $data['postdata'] = $postData;
        //         return view('common/header', $data)
        //             . view('contractors/create', $data)
        //             . view('common/footer');
        //     }
        // }

        // Upload files
        $filesMap = [
            'contractor_gstin_doc_file' => ['uploads/contractgstin/', 'contractor_gstin_doc', 'contractgstin_'],
            'contractor_pan_doc' => ['uploads/contractpan/', 'contractor_pan_doc', 'contractpan_'],
            'contractor_cin_doc' => ['uploads/contractcin/', 'contractor_cin_doc', 'contractcin_'],
            'contractor_company_reg_date_doc' => ['uploads/contractcompanyreg/', 'contractor_date_of_registration_doc', 'contractcompanyreg_'],
            'contractor_solvency_doc' => ['uploads/contractsolvency/', 'contractor_solvency_doc', 'contractsolvency_'],
            'profile_picture' => ['uploads/contractprofile/', 'profile', 'contractprofile_'],
            'joinprofile1' => ['uploads/contractjoinprofile1/', 'joinprofile1', 'contractjoinprofile1_'],
            'joinprofile2' => ['uploads/contractjoinprofile2/', 'joinprofile2', 'contractjoinprofile2_']
        ];

        foreach ($filesMap as $field => [$dir, $saveKey, $prefix]) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                if (!is_dir($dir)) mkdir($dir, 0777, true);
                $newName = $prefix . $file->getRandomName();
                $file->move($dir, $newName);
                $postData[$saveKey] = $dir . $newName;
            }
        }

        // Generate contractor number
        $division = $this->getDivisionName($postData['contractor_division']);
        $district = $this->getDistrictCode($postData['contractor_district']);
        $div3 = strtoupper(substr($division, 0, 3));
        $dis3 = strtoupper(substr($district, 0, 3));
        $year = date("Y");

        $categoryRow = $this->db->query("SELECT category_name FROM contractor_category WHERE category_id = ?", [$postData['contractor_category']])->getRow();
        $classRow = $this->db->query("SELECT class_name FROM contractor_class WHERE class_id = ?", [$postData['contractor_class']])->getRow();
        $categoryCode = $categoryRow ? $categoryRow->category_name : 'UNK';
        $classCode = $classRow ? $classRow->class_name : 'UNK';

        $contractorCode = cfg('numbering.contractor_prefix') . '/' . $dis3 . '/' . $year . '/' . $categoryCode . '-' . $classCode . '/' . str_pad(rand(11111, 99999), 5, '0', STR_PAD_LEFT);
        $postData['contractor_number'] = $contractorCode;
        $postData['contractor_status'] = '0';
        $postData['contractor_date_of_registration'] = date('Y-m-d');

        // Insert contractor
        $contractorsModel = new ContractorsModel();
        if ($contractorsModel->insert($postData)) {
            $insertId = $contractorsModel->getInsertID();
            $contractor = $contractorsModel->find($insertId);

            $plainPassword = rand(10000000, 99999999);
            $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
            $username = strtolower(str_replace(' ', '_', $postData['contractor_name']));
            $sessData = $session->get();

            $userData = [
                'username' => $username,
                'useremail' => trim($postData['contractor_email']),
                'usermobile' => trim($postData['contractor_mobile']),
                'usertype' => 5,
                'userpassword' => $hashedPassword,
                'userstatus' => 1,
                'usercreated_by' => $sessData['id'],
                'contractor_ref_id' => $insertId
            ];
            $this->auth_model->insert($userData);

            // Send SMS & Email
            $smsText = 'Dear Contractor, your username is ' . $username . ' and password is ' . $plainPassword . '. -TAHDCO';
            sendSMSOG('1107167868930349226', $smsText, '91' . trim($postData['contractor_mobile']));

            $email = \Config\Services::email();
            $mail_message = 'Dear ' . $postData['contractor_name'] . ',<br><br>'
                . 'Your username is <b>' . $username . '</b><br>'
                . 'Your Password is <b>' . $plainPassword . '</b><br><br>'
                . 'Thanks & Regards<br>' . cfg('brand.org_short') . ' Admin';

            $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
            $email->setTo(TOEMAIL);
            $email->setCC(trim($postData['contractor_email']));
            $bcc = BCCEMAILS;
            array_push($bcc, trim($sessData['email']));
            $email->setBCC($bcc);
            $email->setSubject('Your ' . cfg('brand.org_short') . ' Contractor account is created');
            $email->setMessage($mail_message);
            $email->send();

            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => $contractor['contractor_number'] . ' Contractor Created And Sent For Approval'
                ]);
            } else {
                session()->setFlashdata('message', $contractor['contractor_number'] . ' Contractor Created And Sent For Approval');
                session()->setFlashdata('alert-class', 'alert-success');
                return redirect()->to('contractors/create');
            }
        }
    }
}


// Duplicate check for create contractor PAN/SOLVENCY/CIN/GSTIN

// public function check_duplicates_ajax()
// {
//     if (!$this->request->isAJAX()) {
//         return $this->response->setJSON([
//             'error' => true,
//             'message' => 'Invalid request type.'
//         ]);
//     }

//     try {
//         $email   = trim($this->request->getPost('contractor_email'));
//         $pan     = trim($this->request->getPost('contractor_pan'));
//         $gstin   = trim($this->request->getPost('contractor_gstin'));
//         $company = trim($this->request->getPost('contractor_companyname'));
//         $cin     = trim($this->request->getPost('contractor_cin'));

//         $duplicateFields = [];

//         $builder = $this->db->table('contractors');

//         if (!empty($email) && $builder->where('contractor_email', $email)->countAllResults(false) > 0) {
//             $duplicateFields[] = 'Email';
//         }

//         if (!empty($pan) && $builder->where('contractor_pan', $pan)->countAllResults(false) > 0) {
//             $duplicateFields[] = 'PAN';
//         }

//         if (!empty($gstin) && $builder->where('contractor_gstin', $gstin)->countAllResults(false) > 0) {
//             $duplicateFields[] = 'GSTIN';
//         }

//         if (!empty($company) && $builder->where('contractor_companyname', $company)->countAllResults(false) > 0) {
//             $duplicateFields[] = 'Company Name';
//         }

//         if (!empty($cin) && $builder->where('contractor_cin', $cin)->countAllResults(false) > 0) {
//             $duplicateFields[] = 'CIN';
//         }

//         $exists = count($duplicateFields) > 0;

//         return $this->response->setJSON([
//             'error'   => false,
//             'exists'  => $exists,
//             'message' => $exists ? 'Duplicate found in: ' . implode(', ', $duplicateFields) : 'No duplicates found.'
//         ]);
//     } catch (\Throwable $e) {
//         return $this->response->setJSON([
//             'error' => true,
//             'message' => 'Server error: ' . $e->getMessage()
//         ]);
//     }
// }



   
 

     public function getDistrict($divisionId){
        $data['districts'] = $this->db->query("select * from districts Where division_id = '".$divisionId."' AND active_status = 1 order by district_name ASC")->getResultArray();
        return json_encode($data['districts']);
    }
    
     public function getCaste($communityId){
        $data['caste'] = $this->db->query("select * from caste Where community_id = '".$communityId."' AND active_status = 1 order by caste_name ASC")->getResultArray();
        return json_encode($data['caste']);
    }
    
     public function getClassByCategory($categoryId){
        $data['class'] = $this->db->query("select * from contractor_class Where category_id = '".$categoryId."' order by class_name ASC")->getResultArray();
        return json_encode($data['class']);
    }
    
    
    public function check_duplicate($pData) {
 
 /*   $count_row = $this->db->query("select * from contractors Where contractor_email = '".trim($pData['contractor_email'])."' 
    OR contractor_mobile = '".trim($pData['contractor_mobile'])."' 
    OR contractor_companyname = '".trim($pData['contractor_companyname'])."'
    OR contractor_cin = '".trim($pData['contractor_cin'])."'
    OR contractor_tin = '".trim($pData['contractor_tin'])."'
    OR contractor_pan = '".trim($pData['contractor_pan'])."'
    OR contractor_gstin = '".trim($pData['contractor_gstin'])."'
    ")->getNumRows();*/
    
    
     $count_row = $this->db->query("select * from contractors Where contractor_email = '".trim($pData['contractor_email'])."' 
    OR contractor_mobile = '".trim($pData['contractor_mobile'])."' 
    OR contractor_companyname = '".trim($pData['contractor_companyname'])."'
    OR contractor_pan = '".trim($pData['contractor_pan'])."'
    OR contractor_gstin = '".trim($pData['contractor_gstin'])."'
    ")->getNumRows();
 
    return $count_row;
}
 
   public function store(){
       if($this->session->login_type != 1){
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

         helper(['form']); 
      $request = service('request');
      $postData = $request->getPost();
 $data['title'] = 'TAHDCO - Import Contractors';
        $data['contractors_menu_open'] = 'menu-open';
        $data['contractors_menu_load'] = 'active';
        $data['divisions'] = $this->db->query('select * from divisions order by division_name ASC')->getResult();
        $data['districts'] = $this->db->query('select * from districts order by district_name ASC')->getResult();
        $data['community'] = $this->db->query('select * from community order by community_id ASC')->getResult();
        $data['category'] = $this->db->query('select * from contractor_category order by category_name ASC')->getResult();
        $data['class1'] = $this->db->query('select * from contractor_class order by class_name ASC')->getResult();
        $data['gender'] = $this->db->query('select * from gender order by gender_id ASC')->getResult();
      if(isset($postData['submit'])){
          $post_email  = $postData['contractor_email'];
         $rules = [
            'contractor_name' => 'required|min_length[3]',
            'contractor_email' => 'required|valid_email',
            'contractor_community' => 'required',
             'contractor_caste' => 'required',
              'contract_division' => 'required',
               'contract_district' => 'required',
                'contractor_category' => 'required',
                 'contractor_class' => 'required',
                 'contractor_company_district' => 'required'
            
        ];
            //$this->form_validation->set_message('check_duplicate_email', 'This email is already exist. Please write a new email.');
            if($this->check_duplicate_email($post_email)){
                 session()->setFlashdata('message', 'Duplicate email address');
               session()->setFlashdata('alert-class', 'alert-danger');
                //return redirect()->route('contractors/create')->withInput(); 
            }
         if($this->validate($rules)){
           
           $contractorsModel = new ContractorsModel();

          

            ## Insert Record
            // print_r($postData);die;
            if($contractorsModel->insert($postData)){
               session()->setFlashdata('message', 'Contractor details Added Successfully!');
               session()->setFlashdata('alert-class', 'alert-success');

               return redirect()->route('Contractors'); 
            }else{
               session()->setFlashdata('message', 'Data not saved!');
               session()->setFlashdata('alert-class', 'alert-danger');
               redirect()->to('contractors/create');     
                
            }  
        }else{
            $data['validation'] = $this->validator;
            // print_r($data);
        echo view('common/header',$data);
        echo view('contractors/create',$data);
        echo view('common/footer');
             
        }        
         

         
      }

   }
   public function generateContractorREGNO($contId){
       
       return $contId;
   }

  public function editold($id = 0){
      session();
    //   if($this->session->login_type != 1){
    //         throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    //     }
  helper(['form']); 
      ## Select record by id
      $contractorsModel = new ContractorsModel();
      $contractor = $contractorsModel->find($id);
        $data['title'] = 'TAHDCO - Import Contractors';
        $data['contractors_menu_open'] = 'menu-open';
        $data['contractors_menu_load'] = 'active';
    //  pr($contractor['contractor_email']); die();
      
        $data['community'] = $this->db->query('select * from community order by community_id ASC')->getResult();
        $data['category'] = $this->db->query('select * from contractor_category order by category_name ASC')->getResult();
        $data['class1'] = $this->db->query('select * from contractor_class where category_id = '.$contractor['contractor_category'])->getResult();
        $data['caste1'] = $this->db->query('select * from caste where community_id = '.$contractor['contractor_community'])->getResult();
        
      
 $data['divisions'] = $this->db->query('select * from divisions order by division_name ASC')->getResult();
        $data['districts'] = $this->db->query('select * from districts where division_id = '.$contractor['contractor_division'])->getResult();
        $data['districts1'] = $this->db->query('select * from districts order by district_name ASC')->getResult();
         $data['gender'] = $this->db->query('select * from gender order by gender_id ASC')->getResult();
      $data['contractor'] = $contractor;
      $data['newFileNamesolvency'] = $newFileNamesolvency;
    //   $data['perfomancedata']= $this->get_tender_by_contractor($contractor['contractor_email']);
    //   pr($data['perfomancedata']);die();
      echo view('common/header',$data);
      echo view('contractors/edit',$data);
      echo view('common/footer');
 
  }
  
  
  
   public function contractorsView($id = 0)
{
    session();
    helper(['form']);

    // Load the ContractorsModel
    $contractorsModel = new ContractorsModel();

    // Fetch the contractor record by ID
    $contractor = $contractorsModel->find($id);

    // If no contractor found, return 404
    if (!$contractor) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    // Initialize data for the view
    $data['title'] = 'Pixous - View Contractor';
    $data['contractors_menu_open'] = 'menu-open';
    $data['contractors_menu_load'] = 'active';

    // Fetch additional data
    $data['community'] = $this->db->query('SELECT * FROM community ORDER BY community_id ASC')->getResult();
    $data['category'] = $this->db->query('SELECT * FROM contractor_category ORDER BY category_name ASC')->getResult();
    $data['divisions'] = $this->db->query('SELECT * FROM divisions ORDER BY division_name ASC')->getResult();
    $data['districts1'] = $this->db->query('SELECT * FROM districts ORDER BY district_name ASC')->getResult();
    $data['gender'] = $this->db->query('SELECT * FROM gender ORDER BY gender_id ASC')->getResult();

    // Handle potential null values for contractor properties
    $contractorCategory = $contractor['contractor_category'] ?? 0; // Default to 0 if null
    $contractorCommunity = $contractor['contractor_community'] ?? 0; // Default to 0 if null
    $contractorDivision = $contractor['contractor_division'] ?? 0; // Default to 0 if null

    // Query data based on contractor properties
    $data['class1'] = $this->db->query('SELECT * FROM contractor_class WHERE category_id = ?', [$contractorCategory])->getResult();
    $data['caste1'] = $this->db->query('SELECT * FROM caste WHERE community_id = ?', [$contractorCommunity])->getResult();
    $data['districts'] = $this->db->query('SELECT * FROM districts WHERE division_id = ?', [$contractorDivision])->getResult();
    
    $historyModel = new ContractorHistoryModel();

    // $approvalHistory = $historyModel
    // ->where('contractor_id', $id)
    // ->orderBy('approved_at', 'DESC')
    // ->findAll();

    // // Add contractor data to the view
    // $data['contractor'] = $contractor;
    // $data['newFileNamesolvency'] = $newFileNamesolvency ?? null;

    // // Load the views
    // echo view('common/header', $data);
    // echo view('contractors/contractorsView', $data);
    // echo view('common/footer');
    // Fetch approval history
$approvalHistory = $historyModel
    ->where('contractor_id', $id)
    ->orderBy('approved_at', 'DESC')
    ->findAll();

$data['approval_history'] = $approvalHistory; // ✅ Fix applied

// Pass data to view
$data['contractor'] = $contractor;
$data['newFileNamesolvency'] = $newFileNamesolvency ?? null;

// Load the views
echo view('common/header', $data);
echo view('contractors/contractorsView', $data);
echo view('common/footer');
}

  public function edit($id = 0)
{
    session();
    helper(['form']);

    // Load the ContractorsModel
    $contractorsModel = new ContractorsModel();

    // Fetch the contractor record by ID
    $contractor = $contractorsModel->find($id);

    // If no contractor found, return 404
    if (!$contractor) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    // Initialize data for the view
    $data['title'] = 'Pixous - Edit Contractor';
    $data['contractors_menu_open'] = 'menu-open';
    $data['contractors_menu_load'] = 'active';

    // Fetch additional data
    $data['community'] = $this->db->query('SELECT * FROM community ORDER BY community_id ASC')->getResult();
    $data['category'] = $this->db->query('SELECT * FROM contractor_category ORDER BY category_name ASC')->getResult();
    $data['divisions'] = $this->db->query('SELECT * FROM divisions ORDER BY division_name ASC')->getResult();
    $data['districts1'] = $this->db->query('SELECT * FROM districts ORDER BY district_name ASC')->getResult();
    $data['gender'] = $this->db->query('SELECT * FROM gender ORDER BY gender_id ASC')->getResult();

    // Handle potential null values for contractor properties
    $contractorCategory = $contractor['contractor_category'] ?? 0; // Default to 0 if null
    $contractorCommunity = $contractor['contractor_community'] ?? 0; // Default to 0 if null
    $contractorDivision = $contractor['contractor_division'] ?? 0; // Default to 0 if null

    // Query data based on contractor properties
    $data['class1'] = $this->db->query('SELECT * FROM contractor_class WHERE category_id = ?', [$contractorCategory])->getResult();
    $data['caste1'] = $this->db->query('SELECT * FROM caste WHERE community_id = ?', [$contractorCommunity])->getResult();
    $data['districts'] = $this->db->query('SELECT * FROM districts WHERE division_id = ?', [$contractorDivision])->getResult();
    
    $historyModel = new ContractorHistoryModel();

    $approvalHistory = $historyModel
    ->where('contractor_id', $id)
    ->orderBy('approved_at', 'DESC')
    ->findAll();
    
    $data['approval_history'] = $approvalHistory;
    
    // Add contractor data to the view
    $data['contractor'] = $contractor;
    $data['newFileNamesolvency'] = $newFileNamesolvency ?? null;

    // Load the views
    echo view('common/header', $data);
    echo view('contractors/edit', $data);
    echo view('common/footer');
}

public function approve($id = 0){
    session();
    helper(['form']);

    // Load the ContractorsModel
    $contractorsModel = new ContractorsModel();


    // Fetch the contractor record by ID
    $contractor = $contractorsModel->find($id);

    // If no contractor found, return 404
    if (!$contractor) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    // Initialize data for the view
    $data['title'] = 'TAHDCO - Approve Contractors';
    $data['contractors_menu_open'] = 'menu-open';
    $data['contractors_menu_load'] = 'active';

    // Fetch additional data
    $data['community'] = $this->db->query('SELECT * FROM community ORDER BY community_id ASC')->getResult();
    $data['category'] = $this->db->query('SELECT * FROM contractor_category ORDER BY category_name ASC')->getResult();
    $data['divisions'] = $this->db->query('SELECT * FROM divisions ORDER BY division_name ASC')->getResult();
    $data['districts1'] = $this->db->query('SELECT * FROM districts ORDER BY district_name ASC')->getResult();
    $data['gender'] = $this->db->query('SELECT * FROM gender ORDER BY gender_id ASC')->getResult();

    // Handle potential null values for contractor properties
    $contractorCategory = $contractor['contractor_category'] ?? 0; // Default to 0 if null
    $contractorCommunity = $contractor['contractor_community'] ?? 0; // Default to 0 if null
    $contractorDivision = $contractor['contractor_division'] ?? 0; // Default to 0 if null

    // Query data based on contractor properties
    $data['class1'] = $this->db->query('SELECT * FROM contractor_class WHERE category_id = ?', [$contractorCategory])->getResult();
    $data['caste1'] = $this->db->query('SELECT * FROM caste WHERE community_id = ?', [$contractorCommunity])->getResult();
    $data['districts'] = $this->db->query('SELECT * FROM districts WHERE division_id = ?', [$contractorDivision])->getResult();
$historyModel = new ContractorHistoryModel();

    $approvalHistory = $historyModel
    ->where('contractor_id', $id)
    ->orderBy('approved_at', 'DESC')
    ->findAll();

// Format dates
// foreach ($approvalHistory as &$row) {
//     if (!empty($row['approved_at'])) {
//         $row['approved_at'] = date('d-m-Y', strtotime($row['approved_at']));
//     }
//     if (!empty($row['valid_to'])) {
//         $row['valid_to'] = date('d-m-Y', strtotime($row['valid_to']));
//     }
// }

$data['approval_history'] = $approvalHistory;
    // Add contractor data to the view
    $data['contractor'] = $contractor;
    $data['newFileNamesolvency'] = $newFileNamesolvency ?? null;

    // Load the views
    echo view('common/header', $data);
    echo view('contractors/approve', $data);
    echo view('common/footer');
}



  public function update($id = 0){
         
        $contractorsModel = new ContractorsModel();
        helper(['form']); 
      $request = service('request');
      $postData = $request->getPost();
      
      
 $data['community'] = $this->db->query('select * from community order by community_id ASC')->getResult();
        $data['category'] = $this->db->query('select * from contractor_category order by category_name ASC')->getResult();
        $data['class1'] = $this->db->query('select * from contractor_class order by class_name ASC')->getResult();
       
 $data['divisions'] = $this->db->query('select * from divisions order by division_name ASC')->getResult();
        $data['districts1'] = $this->db->query('select * from districts order by district_name ASC')->getResult();
         $data['gender'] = $this->db->query('select * from gender order by gender_id ASC')->getResult();
         $data['filter'] = $filter ?? (service('request')->getGet('filter') ?? '');

         
      if(isset($postData['update'])){
          $rules = [
             'contractor_community' => [
                "label" => "Contractor Community", 
                "rules" => "required"
            ],
             'contractor_caste' => [
                "label" => "Contractor Caste", 
                "rules" => "required"
            ],
             'contractor_division' => [
                "label" => "Contractor Division", 
                "rules" => "required"
            ],
              'contractor_district' => [
                "label" => "Contractor District", 
                "rules" => "required"
            ],
                'contractor_category' => [
                "label" => "Contractor Category", 
                "rules" => "required"
            ],
                 'contractor_class' => [
                "label" => "Contractor Class", 
                "rules" => "required"
            ],
            
            
            
            'contractor_name' => [
                "label" => "Contractor Name", 
                // "rules" => "required|regex_match[/^[a-zA-Z0-9_ ]*$/]"
                "rules" => "required"
            ],
          /* 'contractor_gender' => [
                "label" => "Contractor Gender", 
                "rules" => "required"
            ],*/
            'contractor_mobile' => [
                "label" => "Contractor Mobile", 
                "rules" => "required|regex_match[/^[0-9]{10}$/]"
            ],
          /*  'contractor_alt_mobile' => [
                "label" => "Contractor Alt Mobile", 
                "rules" => "regex_match[/^[0-9]{10}$/]"
            ],*/
             'contractor_community_ctf_number' => [
                "label" => "Contractor Certificate", 
                "rules" => "required|regex_match[/^[a-zA-Z0-9_ ]*$/]"
            ],
            
            'contractor_email' => [
                "label" => "Contractor Email", 
                "rules" => "required|valid_email"
            ],
            
            'contractor_companyname' => [
                "label" => "Contractor Company name", 
                // "rules" => "required|regex_match[/^[a-zA-Z0-9_ ]*$/]"
                "rules" => "required"
            ],
            
            'contractor_company_division' => [
                "label" => "Company division", 
                "rules" => "required"
            ],
            
            'contractor_company_district' => [
                "label" => "Company district", 
                "rules" => "required"
            ],
            
            'contractor_company_state' => [
                "label" => "Company state", 
                "rules" => "required"
            ],
            
            'contractor_company_pincode' => [
                "label" => "Company pincode", 
                "rules" => "required|regex_match[/^[a-zA-Z0-9]{6}$/]"
            ],
            
            'contractor_company_mobile1' => [
                "label" => "Company mobile1", 
                "rules" => "required"
            ],
            
            'contractor_solvency' => [
                "label" => "Contractor solvency", 
                "rules" => "required"
            ],
            
            'contractor_company_reg_date' => [
                "label" => "Company registration Date", 
                "rules" => "required"
            ],
            
         /*   'contractor_cin' => [
                "label" => "Contractor CIN/Registration number", 
                "rules" => "required|regex_match[/^[a-zA-Z0-9]{21}$/]"
            ],*/
            
            'contractor_pan' => [
                "label" => "Contractor PAN", 
                "rules" => "required|regex_match[/^[a-zA-Z0-9]{10}$/]"
            ],
          /*  'contractor_tin' => [
                "label" => "Contractor TIN", 
                "rules" => "required|regex_match[/^[a-zA-Z0-9]{10}$/]"
            ],*/
            
            'contractor_gstin' => [
                "label" => "Contractor GSTIN", 
                "rules" => "required|regex_match[/^[a-zA-Z0-9]{15}$/]"
            ],
            // GSTIN File
        ];
        
        
        $gstinFile = $this->request->getFile('contractor_gstin_doc_file');
if ($gstinFile && $gstinFile->isValid() && !$gstinFile->hasMoved()) {
    $uploadPath = 'uploads/contractgstin/';
    if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);
    $newFileName = 'contractgstin_' . $gstinFile->getRandomName();
    $gstinFile->move($uploadPath, $newFileName);
    $postData['contractor_gstin_doc'] = $uploadPath . $newFileName;
}

// PAN File
$panFile = $this->request->getFile('contractor_pan_doc');
if ($panFile && $panFile->isValid() && !$panFile->hasMoved()) {
    $uploadPath = 'uploads/contractpan/';
    if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);
    $newFileName = 'contractpan_' . $panFile->getRandomName();
    $panFile->move($uploadPath, $newFileName);
    $postData['contractor_pan_doc'] = $uploadPath . $newFileName;
}

// CIN File
$cinFile = $this->request->getFile('contractor_cin_doc');
if ($cinFile && $cinFile->isValid() && !$cinFile->hasMoved()) {
    $uploadPath = 'uploads/contractcin/';
    if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);
    $newFileName = 'contractcin_' . $cinFile->getRandomName();
    $cinFile->move($uploadPath, $newFileName);
    $postData['contractor_cin_doc'] = $uploadPath . $newFileName;
}

// Company Registration Date File
$companyregFile = $this->request->getFile('contractor_company_reg_date_doc');
if ($companyregFile && $companyregFile->isValid() && !$companyregFile->hasMoved()) {
    $uploadPath = 'uploads/contractcompanyreg/';
    if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);
    $newFileName = 'contractcompanyreg_' . $companyregFile->getRandomName();
    $companyregFile->move($uploadPath, $newFileName);
    $postData['contractor_date_of_registration_doc'] = $uploadPath . $newFileName;
}

// Solvency File
$solvencyFile = $this->request->getFile('contractor_solvency_doc');
if ($solvencyFile && $solvencyFile->isValid() && !$solvencyFile->hasMoved()) {
    $uploadPath = 'uploads/contractsolvency/';
    if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);
    $newFileName = 'contractsolvency_' . $solvencyFile->getRandomName();
    $solvencyFile->move($uploadPath, $newFileName);
    $postData['contractor_solvency_doc'] = $uploadPath . $newFileName;
}
$filter = $this->request->getVar('filter');

        
        
          $contractor = $contractorsModel->find($id);
        $data['title'] = 'TAHDCO - Import Contractors';
        $data['contractors_menu_open'] = 'menu-open';
        $data['contractors_menu_load'] = 'active';
     // pr($contractor); die();
      
        $data['community'] = $this->db->query('select * from community order by community_id ASC')->getResult();
        $data['category'] = $this->db->query('select * from contractor_category order by category_name ASC')->getResult();
        $data['class1'] = $this->db->query('select * from contractor_class order by class_name ASC')->getResult();
        $data['caste1'] = $this->db->query('select * from caste where community_id = '.$contractor['contractor_community'])->getResult();
        
      
 $data['divisions'] = $this->db->query('select * from divisions order by division_name ASC')->getResult();
        $data['districts'] = $this->db->query('select * from districts order by district_name ASC')->getResult();
      $data['contractor'] = $contractor;
        if($this->validate($rules)){
         // die('validated');
          $contractorsModel = new ContractorsModel();


/* 
$count_row = $this->db->query("select * from contractors Where contractor_email = '".trim($pData['contractor_email'])."' 
    OR contractor_mobile = '".trim($pData['contractor_mobile'])."' 
    OR contractor_companyname = '".trim($pData['contractor_companyname'])."'
    OR contractor_cin = '".trim($pData['contractor_cin'])."'
    OR contractor_tin = '".trim($pData['contractor_tin'])."'
    OR contractor_pan = '".trim($pData['contractor_pan'])."'
    OR contractor_gstin = '".trim($pData['contractor_gstin'])."'
    ")->getNumRows();
*/
 
          $duplicateEmail = $this->db->query("select * from contractors where contractor_email = '".trim($postData['contractor_email'])."' and contractor_id != ".$id)->getNumRows();
          if($duplicateEmail){
            session()->setFlashdata('message', 'Duplicate email address');
             session()->setFlashdata('alert-class', 'alert-success');
            // return redirect('contractors/update/'.$id);
          } 
          $postData['contractor_updated_at']=date('Y-m-d H:i:s');
                if($contractorsModel->update($id,$postData)){



              session()->setFlashdata('message', $contractor['contractor_number'] . ' Contractor Details Updated Successfully!');
              session()->setFlashdata('alert-class', 'alert-success');
              $sess = session()->get($ses_data);

               
              $mail_message='Dear '.$postData['contractor_name'].','. "\r\n";
                $mail_message.='<br><br>Your ' . cfg('brand.org_short') . ' Contractor account details are updated.<br>Please verify.';
                $mail_message.='<br>Please reach ' . cfg('brand.org_short') . ' admin if any update needed.';
                $mail_message.='<br><br>Thanks & Regards';
                $mail_message.='<br>' . cfg('brand.org_short') . ' Admin';  
        				/*Mail Code*/
				 
				//$mail1 = mail($to,$subject,$mail_message,$headers);

				
				$email = \Config\Services::email();

                $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
              // $email->setReplyTo(trim($sess["email"]), '[TAHDCO ADMIN]');
                $email->setTo(TOEMAIL);
                $email->setCC([trim($postData['contractor_email']),$sess['email']]);
               
                $email->setBCC(BCCEMAILS);
                
                $email->setSubject('Your ' . cfg('brand.org_short') . ' Contractor account is updated');
                $email->setMessage($mail_message);
                //pr($email);
                //die();
                $email->send();
                sleep(1);
                $contractor1 = $contractorsModel->find($id);

                $conID = $contractor1['contractor_id'];
                $user = $contractor1['contractor_id'];
                if($conID){

                    $userTable = [
                        
                        'useremail'       => trim($contractor1['contractor_email']),
                        'usermobile'       => trim($contractor1['contractor_mobile']),
                        'userstatus'      => $contractor1['contractor_status'],
                        'usercreated_by'  => $sess['id']
                            ];
               
                        
                        $this->db->table('users')->where('contractor_ref_id',$conID)->set($userTable)->update();
                $userDetails = $this->db->query("select * from users where contractor_ref_id = ".$conID)->getResultArray();
                if($userDetails){
                $username = $userDetails[0]['username'];
                }
                $cMobile = $contractor1['contractor_mobile'];
                if($cMobile){
              // pr($contractor1);
                $smstext = 'Dear Contractor, your username is '.$username.' and password is '.$username.'. -TAHDCO';
              // echo $smstext;
              sendSMSOG('1107167868930349226',$smstext,'91'.$cMobile);
            //   sendSMS1('1107168111582176274',$smstext,'91'.trim($cMobile));
                }

                }
                  //  die();
            //   return redirect()->route('Contractors'); 
              
                if ($filter === 'total') {
                    return redirect()->to('/ContractorsApproval?filter=total');
                } elseif ($filter === 'approved') {
                    return redirect()->to('/ContractorsApproval?filter=approved');
                } elseif ($filter === 'active') {
                    return redirect()->to('/ContractorsApproval?filter=active');
                }elseif ($filter === 'rejected') {
                    return redirect()->to('/ContractorsApproval?filter=rejected');
                }elseif ($filter === 'blocked') {
                    return redirect()->to('/ContractorsApproval?filter=blocked');
                }elseif ($filter === 'terminated') {
                    return redirect()->to('/ContractorsApproval?filter=terminated');
                } else {
                    return redirect()->to('/ContractorsApproval?filter=total');
                }             
            }else{
              session()->setFlashdata('message', 'Data not saved!');
              session()->setFlashdata('alert-class', 'alert-danger');

              return redirect()->route('contractors/edit/'.$id)->withInput();
            }
           
            ## Updadte Record
           
          
        }else{
          //  pr($this->validator);
          // die('elsevalidated');
            $data['validation'] = $this->validator;
             echo view('common/header',$data);
        echo view('contractors/edit',$data);
         echo view('common/footer');
             
        }        
          
      }
  
  }





   public function delete($id=0){
    if($this->session->login_type != 1){
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

       $contractorsModel = new ContractorsModel();

      ## Check record
      if($contractorsModel->find($id)){

         ## Delete record
         $contractorsModel->delete($id);

         session()->setFlashdata('message', 'Deleted Successfully!');
         session()->setFlashdata('alert-class', 'alert-success');
      }else{
         session()->setFlashdata('message', 'Record not found!');
         session()->setFlashdata('alert-class', 'alert-danger');
      }

      return redirect()->route('Contractors');

   }
    
    
    public function importCsvToDbView(){
          if($this->session->login_type != 1){
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
          $session = session();
        $data['title'] = 'TAHDCO - Import Contractors';
        $data['contractors_menu_open'] = 'menu-open';
        $data['contractors_menu_load'] = 'active';
            
        echo view('common/header',$data);
        echo view('contractors/import', $data); 
        echo view('common/footer');
    }
//     public function importCsvToDb() 
//     {
//         if($this->session->login_type != 1){
//             throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
//         }
//         $data['title'] = 'TAHDCO - Import Contractors';
//         $data['contractors_menu_open'] = 'menu-open';
//         $data['contractors_menu_load'] = 'active';
//         $input = $this->validate([
//             'file' => 'uploaded[file]|max_size[file,2048]|ext_in[file,csv,xls,xlsx],'
//         ]);
//         if (!$input) {
//             $data['validation'] = $this->validator;
//         session()->setFlashdata('message', 'Only CSV file format are allowed');
//           session()->setFlashdata('alert-class', 'alert-danger');
//         }else{
//             if($file = $this->request->getFile('file')) {
//             if ($file->isValid() && ! $file->hasMoved()) {
//                 $newName = $file->getRandomName();
//                 $file->move('../public/csvfile', $newName);
//                 $file = fopen("../public/csvfile/".$newName,"r");
//                 $i = 0;
//                 $numberOfFields = 35;
//                 $csvArr = array();
//                 $error = array();
//                 while (($filedata = fgetcsv($file, 4000, ",")) !== FALSE) {

//                     $num = count($filedata);
//                   // die($num);
//                     if($i > 0 && $num == $numberOfFields){ 
//                         //pr($filedata);die();
// $csvArr[$i]['contractor_community'] = $filedata[1];
// $csvArr[$i]['contractor_caste'] = $filedata[2];
// $csvArr[$i]['contractor_division'] = $filedata[3];
// $csvArr[$i]['contractor_district'] = $filedata[4];
// $csvArr[$i]['contractor_category'] = $filedata[5];
// $csvArr[$i]['contractor_class'] = $filedata[6];
// $csvArr[$i]['contractor_name'] = $filedata[7];
// $csvArr[$i]['contractor_district'] = $filedata[8];
// $csvArr[$i]['contractor_address'] = $filedata[9];
// $csvArr[$i]['contractor_mobile'] = $filedata[10];
// $csvArr[$i]['contractor_alt_mobile'] = $filedata[11];
// $csvArr[$i]['contractor_email'] = $filedata[12];
// $csvArr[$i]['contractor_community_ctf_number'] = $filedata[13];
// $csvArr[$i]['contractor_companyname'] = $filedata[14];
// $csvArr[$i]['valid_from'] = date('Y-m-d');
// $csvArr[$i]['valid_to'] = $filedata[15];
// $csvArr[$i]['contractor_partnersname1'] = $filedata[16];
// $csvArr[$i]['contractor_partnersname2'] = $filedata[17];
// $csvArr[$i]['contractor_partnersname3'] = $filedata[18];
// $csvArr[$i]['contractor_companystreet1'] = $filedata[19];
// $csvArr[$i]['contractor_companystreet2'] = $filedata[20];
// $csvArr[$i]['contractor_company_city'] = $filedata[21];
// $csvArr[$i]['contractor_company_division'] = $filedata[22];
// $csvArr[$i]['contractor_company_state'] = $filedata[23];
// $csvArr[$i]['contractor_company_pincode'] = $filedata[24];
// $csvArr[$i]['contractor_company_mobile1'] = $filedata[25];
// $csvArr[$i]['contractor_company_mobile2'] = $filedata[26];
// $csvArr[$i]['contractor_solvency'] = $filedata[27];
// $csvArr[$i]['contractor_company_reg_date'] = date("Y-m-d", strtotime($filedata[28]));
// $csvArr[$i]['contractor_company_reg_no'] = $filedata[29];
// $csvArr[$i]['contractor_cin'] = $filedata[30];
// $csvArr[$i]['contractor_tin'] = $filedata[31];
// $csvArr[$i]['contractor_pan'] = $filedata[32];
// $csvArr[$i]['contractor_gstin'] = $filedata[33];
// $csvArr[$i]['contractor_eligibility'] = $filedata[34];
// $csvArr[$i]['contractor_created_by'] = $this->session->id;
// $csvArr[$i]['contractor_status'] = $filedata[35];
// $csvArr[$i]['approved_status'] = $filedata[36];
// $csvArr[$i]['contractor_date_of_registration'] = date("Y-m-d");
// $csvArr[$i]['contractor_registration_source'] = 'import';
//      }
//                     $i++;
//                 }
//                 fclose($file);
//                 $count = 0;
//                 $k=0;
//                 foreach($csvArr as $userdata){
                    
                    
                    
//                   $contractors = new ContractorsModel();
//                     $findRecord = $contractors->where('contractor_email', $userdata['contractor_email'])->countAllResults();
                    
//                      if($this->check_duplicate($userdata)>0){
//                  session()->setFlashdata('message', $userdata.'Duplicate Email/PAN/CIN/TIN/GSTIN/Company names are not allowed');
//               session()->setFlashdata('alert-class', 'alert-danger');
                 
//             }else{
//                   $division = $this->getDivisionName($userdata['contractor_division']);
//                   // 10-05-2025 use district name instent of district code
//                 // $district = $this->getDistrictName($userdata['contractor_district']);
//                     $district = $this->getDistrictCode($userdata['contractor_district']);
                
//             $div3 = strtoupper(substr($division,0,3));
//             $dis3 = strtoupper(substr($district,0,3));
//           $userdata['contractor_number'] = 'TAHDCO/CTR/'.$div3.'/'.$dis3.'/'.rand ( 11111 , 99999 );
//                  if($contractors->insert($userdata)){
                     
                     
//                       $passwordplain  = rand(999999999,9999999999);
//                     $newpass = password_hash($passwordplain,PASSWORD_DEFAULT);
//       /* $this->auth_model->where('useremail', $user['useremail']);
//         $this->auth_model->update('users', $newpass); */
         
//         $username1 = strtolower(str_replace(' ', '_', $userdata['contractor_name']));
            
//             $userTable = [
//     'username'  => $username1,
//     'useremail'       => trim($userdata['contractor_email']),
//     'usermobile'       => trim($postData['contractor_mobile']),
//     'usertype'        => 5,
//     'userpassword'    => $newpass,
//     'userstatus'      => $userdata['contractor_status'],
//     'contractor_ref_id' => $contractors->getInsertID()
//         ];
//       // $this->auth_model->query("update users set userpassword='".$newpass."' where useremail ='".$email1."'");
//          $save = $this->auth_model->insert($userTable);
         
//         $mail_message='Dear '.$userdata['contractor_name'].','. "\r\n";
//         $mail_message.='Your login username : '.$username1.',<br> Your <b>Password</b> is <b>'.$passwordplain.'</b>'."\r\n";
       
//         $mail_message.='<br>Thanks & Regards';
//         $mail_message.='<br>' . cfg('brand.org_short') . ' Admin';  
			
// 				$email = \Config\Services::email();

//                 $email->setFrom(FROMEMAIL, 'TAHDCO aDMIN');
//                 $email->setTo(TOEMAIL);
//                 $email->setCC(trim($userdata['contractor_email']));
//                 $email->setBCC('senthiljii@gmail.com,tamilsap@gmail.com');

//                 $email->setSubject('Your ' . cfg('brand.org_short') . ' account is created');
//                 $email->setMessage($mail_message);

//                 $email->send();

//                 $cMobile = trim($userdata['contractor_mobile']);
//                 if($cMobile){
//               // pr($contractor1);
//                 $smstext = 'Dear Contractor, your username is '.$username1.' and password is '.$passwordplain.'. -TAHDCO';
//               // echo $smstext;
//                 sendSMSOG('1107167868930349226',$smstext,'91'.$cMobile);
//                 // sendSMS1('1107168111582176274',$smstext,'91'.trim($cMobile));
//                 }
//                             $count++;


//                  }
                
//             }
//                     $k++;
//                 }
//                 if($count>0){
//                 session()->setFlashdata('message', $count.' rows successfully added.');
//                 session()->setFlashdata('alert-class', 'alert-success');
//                 }else{
//                      session()->setFlashdata('message', 'No rows added.');
//                  session()->setFlashdata('alert-class', 'alert-danger');
//                 }
//             }
//             else{
//                 session()->setFlashdata('message', 'CSV file coud not be imported.');
//                 session()->setFlashdata('alert-class', 'alert-danger');
//             }
//             }else{
//             session()->setFlashdata('message', 'CSV file coud not be imported.');
//             session()->setFlashdata('alert-class', 'alert-danger');
//             }
//         }
//         return redirect()->route('uploadContractors');         
//     }


public function importCsvToDb() 
{
    if ($this->session->login_type != 1) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    $data['title'] = 'TAHDCO - Import Contractors';
    $data['contractors_menu_open'] = 'menu-open';
    $data['contractors_menu_load'] = 'active';

    $input = $this->validate([
        'file' => 'uploaded[file]|max_size[file,2048]|ext_in[file,csv,xls,xlsx]',
    ]);

    if (!$input) {
        session()->setFlashdata('message', 'Only CSV file format are allowed');
        session()->setFlashdata('alert-class', 'alert-danger');
        return redirect()->route('uploadContractors');
    }

    $file = $this->request->getFile('file');
    if ($file && $file->isValid() && !$file->hasMoved()) {
        $newName = $file->getRandomName();
        $file->move('../public/csvfile', $newName);
        $filePath = "../public/csvfile/" . $newName;

        if (($handle = fopen($filePath, 'r')) !== false) {
            $i = 0;
            $csvArr = [];
            $numberOfFields = 37; // Total columns including serial number column

            while (($filedata = fgetcsv($handle, 4000, ",")) !== false) {
                $num = count($filedata);

                if ($i > 0 && $num == $numberOfFields) {
                    // Skip first column (serial no)
                    $fields = array_slice($filedata, 1); // columns 1 to 36

                    // Append second column value again at the end
                    $fields[] = $fields[0];

                    $csvArr[] = [
                        'contractor_community' => $fields[0],
                        'contractor_caste' => $fields[1],
                        'contractor_division' => $fields[2],
                        'contractor_district' => $fields[3],
                        'contractor_category' => $fields[4],
                        'contractor_class' => $fields[5],
                        'contractor_name' => $fields[6],
                        'contractor_company_district' => $fields[7],
                        'contractor_address' => $fields[8],
                        'contractor_mobile' => $fields[9],
                        'contractor_alt_mobile' => $fields[10],
                        'contractor_email' => $fields[11],
                        'contractor_community_ctf_number' => $fields[12],
                        'contractor_companyname' => $fields[13],
                        'valid_to' => date("Y-m-d", strtotime($fields[14])),
                        'contractor_partnersname1' => $fields[15],
                        'contractor_partnersname2' => $fields[16],
                        'contractor_partnersname3' => $fields[17],
                        'contractor_companystreet1' => $fields[18],
                        'contractor_companystreet2' => $fields[19],
                        'contractor_company_city' => $fields[20],
                        'contractor_company_division' => $fields[21],
                        'contractor_company_state' => $fields[22],
                        'contractor_company_pincode' => $fields[23],
                        'contractor_company_mobile1' => $fields[24],
                        'contractor_company_mobile2' => $fields[25],
                        'contractor_solvency' => $fields[26],
                        'contractor_company_reg_date' => date("Y-m-d", strtotime($fields[27])),
                        'contractor_company_reg_no' => $fields[28],
                        'contractor_cin' => $fields[29],
                        'contractor_tin' => $fields[30],
                        'contractor_pan' => $fields[31],
                        'contractor_gstin' => $fields[32],
                        'contractor_eligibility' => $fields[33],
                        'contractor_created_by' => $this->session->id,
                        'contractor_status' => $fields[34],
                        'approved_status' => $fields[35],
                        'contractor_date_of_registration' => date("Y-m-d"),
                        'valid_from' => date("Y-m-d"),
                        'contractor_registration_source' => 'import',
                    ];
                }
                $i++;
            }
            fclose($handle);

            $contractorsModel = new ContractorsModel();
            $db = \Config\Database::connect();
            $count = 0;

            foreach ($csvArr as $userdata) {
                // Generate contractor_number BEFORE duplicate check
                $division = $this->getDivisionName($userdata['contractor_division']);
                $district = $this->getDistrictCode($userdata['contractor_district']);
                $div3 = strtoupper(substr($division, 0, 3));
                $dis3 = strtoupper(substr($district, 0, 3));
                $contractor_number = cfg('numbering.contractor_prefix') . '/CTR/' . $div3 . '/' . $dis3 . '/' . rand(11111, 99999);

                // Check duplicates on multiple fields including contractor_number
                $builder = $db->table('contractors');
                $dupFields = [];

                if ($builder->where('contractor_number', $contractor_number)->countAllResults() > 0) {
                    $dupFields[] = 'contractor_number';
                }
                if (!empty($userdata['contractor_email']) && $builder->where('contractor_email', $userdata['contractor_email'])->countAllResults() > 0) {
                    $dupFields[] = 'contractor_email';
                }
                if (!empty($userdata['contractor_cin']) && $builder->where('contractor_cin', $userdata['contractor_cin'])->countAllResults() > 0) {
                    $dupFields[] = 'contractor_cin';
                }
                if (!empty($userdata['contractor_pan']) && $builder->where('contractor_pan', $userdata['contractor_pan'])->countAllResults() > 0) {
                    $dupFields[] = 'contractor_pan';
                }
                if (!empty($userdata['contractor_gstin']) && $builder->where('contractor_gstin', $userdata['contractor_gstin'])->countAllResults() > 0) {
                    $dupFields[] = 'contractor_gstin';
                }

                if (!empty($dupFields)) {
                    // Skip this contractor due to duplicates
                    continue;
                }

                // Set the generated contractor_number in userdata before insert
                $userdata['contractor_number'] = $contractor_number;

                if ($contractorsModel->insert($userdata)) {
                    $insertId = $contractorsModel->getInsertID();
                    $passwordplain = rand(999999999, 9999999999);
                    $newpass = password_hash($passwordplain, PASSWORD_DEFAULT);
                    $username1 = strtolower(str_replace(' ', '_', $userdata['contractor_name']));

                    $userTable = [
                        'username'  => $username1,
                        'useremail' => trim($userdata['contractor_email']),
                        'usermobile' => trim($userdata['contractor_mobile']),
                        'usertype' => 5,
                        'userpassword' => $newpass,
                        'userstatus' => $userdata['contractor_status'],
                        'contractor_ref_id' => $insertId
                    ];

                    $this->auth_model->insert($userTable);

                    // Send email
                    $mail_message = 'Dear ' . $userdata['contractor_name'] . ',<br>';
                    $mail_message .= 'Your login username : ' . $username1 . ',<br> Your <b>Password</b> is <b>' . $passwordplain . '</b><br>';
                    $mail_message .= '<br>Thanks & Regards<br>' . cfg('brand.org_short') . ' Admin';

                    $email = \Config\Services::email();
                    $email->setFrom(FROMEMAIL, cfg('brand.org_short') . ' ADMIN');
                    $email->setTo(TOEMAIL);
                    $email->setCC(trim($userdata['contractor_email']));
                    $email->setBCC('senthiljii@gmail.com,tamilsap@gmail.com');
                    $email->setSubject('Your ' . cfg('brand.org_short') . ' account is created');
                    $email->setMessage($mail_message);
                    $email->send();

                    // Send SMS
                    $cMobile = trim($userdata['contractor_mobile']);
                    if ($cMobile) {
                        $smstext = 'Dear Contractor, your username is ' . $username1 . ' and password is ' . $passwordplain . '. -TAHDCO';
                        sendSMSOG('1107167868930349226', $smstext, '91' . $cMobile);
                    }

                    $count++;
                }
            }

            // Final flash message
            if ($count > 0) {
                session()->setFlashdata('message', $count . ' rows successfully added.');
                session()->setFlashdata('alert-class', 'alert-success');
            } else {
                session()->setFlashdata('message', 'No rows added or all rows are duplicates.');
                session()->setFlashdata('alert-class', 'alert-danger');
            }

        } else {
            session()->setFlashdata('message', 'Unable to open CSV file.');
            session()->setFlashdata('alert-class', 'alert-danger');
        }
    } else {
        session()->setFlashdata('message', 'No valid file uploaded.');
        session()->setFlashdata('alert-class', 'alert-danger');
    }

    return redirect()->route('uploadContractors');
}



     public function eligible(){
         $session = session();
        $data['title'] = 'TAHDCO - My Tenders';
        $data['contractors_menu_open'] = 'menu-open';
        $data['eligible'] = 'active';
        
// activity_type = 1 eligible,2 assigned,3 applied,4 awarded
 $data['eligibleTenders'] = $this->db->query('select * from tender_activities where contractor_id = "'.$this->session->id.'" and activity_type = 1 order by date_added DESC')->getResult();
        echo view('common/header',$data);
        echo view('contractors/eligible', $data); 
        echo view('common/footer');
         
         
     }
     
     public function assigned(){
          if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
         $session = session();
        $data['title'] = 'TAHDCO - My Tenders';
        $data['contractors_menu_open'] = 'menu-open';
        $data['eligible'] = 'active';
        
// activity_type = 1 eligible,2 assigned,3 applied,4 awarded
 
$sess = $session->get();
// print_r($sess);
// die();
//    pr($sess);
//    die();
 // echo 'select * from contractors_tenders where contractor_id='.$sess['contractor_id'];
        $assignedTendors = $this->db->query('select * from contractors_tenders where contractor_id='.$sess['contractor_id'])->getResult();
       
        // pr($assignedTendors);
       if($assignedTendors)
        {
            $contractors = getContractorDetailsArray($sess['contractor_id']);
         $com_division = $contractors['contractor_company_division'];
        for($i=0;$i<count($assignedTendors);$i++){
           $issubmitted =  $this->db->query('select * from contractor_submitted_tenders where contractor_id='.$sess['contractor_id'].' AND tender_id = '.$assignedTendors[$i]->tender_id)->getNumRows();
         //  if(!$issubmitted){
            $tenArray .= $assignedTendors[$i]->tender_id.',';
          // }
            
        }
        // pr($tenArray);
        $tenArray = rtrim($tenArray, ", ");
        // CHECK current date if any tendor not present in list
        $data['tender_initiation'] = $this->db->query('select * from tender_initiation where tender_initiation_id in ('.$tenArray.') and tender_last_date_submission >= CURDATE()  AND ( (tender_boq_amount < 20000000 )  OR (tender_boq_amount >= 20000000)) order by tender_last_date_submission ASC' )->getResult();
        }else{
            $data['tender_initiation'] = "";
        }
        $data['contractor'] = getContractorDetails($sess['contractor_id']);
        // pr($data);
        
        echo view('common/header',$data);
        echo view('contractors/assigned', $data); 
        echo view('common/footer');
         
         
     }
     public function assignedUR($tenderid){
        $session = session();
        $data['title'] = 'TAHDCO - My Tenders';
        $data['contractors_menu_open'] = 'menu-open';
        $data['eligible'] = 'active';
        
        echo view('common/header',$data);
        echo view('contractors/assignedUR', $data); 
        echo view('common/footer');
         
         
     }
     
     
      public function preBidmeeting(){
          if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
         $session = session();
        $data['title'] = 'TAHDCO - My Tenders';
        $data['contractors_menu_open'] = 'menu-open';
        $data['preBid'] = 'active';
        
// activity_type = 1 eligible,2 assigned,3 applied,4 awarded
 
$sess = $session->get();
   
 // echo 'select * from contractors_tenders where contractor_id='.$sess['contractor_id'];
        $assignedTendors = $this->db->query('select * from contractors_tenders where contractor_id='.$sess['contractor_id'])->getResult();
       // pr($sess);
       $contractors = getContractorDetailsArray($sess['contractor_id']);
         $com_division = $contractors['contractor_company_division'];
       if($assignedTendors)
        {
        for($i=0;$i<count($assignedTendors);$i++){
            $tenArray .= $assignedTendors[$i]->tender_id.',';
            
        }
        $tenArray = rtrim($tenArray, ", ");
        
         //$assignedTendors = $this->db->query('select * from contractors_tenders where contractor_id='.$sess['contractor_id'])->getResult();
         
        $data['tender_initiation'] = $this->db->query('select * from tender_initiation where tender_initiation_id in ('.$tenArray.')AND ((tender_boq_amount < 20000000 AND tender_division = '.$com_division.') OR (tender_boq_amount >= 20000000)) and (tender_financial_bid_opening_date >= CURDATE() OR tender_opening_date >=CURDATE())')->getResult();
        }else{
            $data['tender_initiation'] = "";
        }
        $data['contractor'] = getContractorDetails($sess['contractor_id']);
        echo view('common/header',$data);
        echo view('contractors/prebid', $data); 
        echo view('common/footer');
         
         
     }
     
     public function applied(){
         $session = session();
        $data['title'] = 'TAHDCO - My Tenders';
        $data['contractors_menu_open'] = 'menu-open';
        $data['applied'] = 'active';
        $sess = $session->get();
         
// activity_type details = 1 eligible,2 assigned,3 applied,4 awarded
 $tendersListCount = $this->db->query('select * from contractor_submitted_tenders where contractor_id = "'.$sess['contractor_id'].'" order by submission_id DESC')->getNumRows();
 if($tendersListCount){
     $tendersList = $this->db->query('select * from contractor_submitted_tenders where contractor_id = "'.$sess['contractor_id'].'" order by submission_id DESC')->getResult();
     
   
     for($i=0;$i<$tendersListCount;$i++){
        if(isPaid($tendersList[$i]->tender_id,$sess['contractor_id'])){
        //  $data['appliedTenders'][$i]->appliedat = $tendersList[$i]->created_at;
 $data['appliedTenders'][$i] = getTenderDetails($tendersList[$i]->tender_id); 
 //$data['appliedTenders'][$i]->created_at = '2023-03-'.rand(11,30).' 03:40:28';
    $builder = $this->db->table('contractor_submitted_tenders');
    $builder->select('*');
    $builder->where('contractor_id', $sess['contractor_id']);
    $builder->where('tender_id', $tendersList[$i]->tender_id);
    $cst =  $builder->get()->getRow();
  
 $data['appliedTenders'][$i]->submittedDetails = $cst;
        }
     }
     
 }else{
      $data['appliedTenders'] = "";
 }
// pr($data['appliedTenders']);
 $data['contractor'] = getContractorDetails($sess['contractor_id']);
        echo view('common/header',$data);
        echo view('contractors/applied', $data); 
        echo view('common/footer');
         
         
     }
     public function awarded(){
         $session = session();
        $data['title'] = 'TAHDCO - My Tenders';
        $data['contractors_menu_open'] = 'menu-open';
        $data['awarded'] = 'active';
         $sess = $session->get();
// activity_type = 1 eligible,2 assigned,3 applied,4 awarded
 $tendersListCount = $this->db->query('select * from tender_session_info where contractor_id = "'.$sess['contractor_id'].'" and session_step_name="tender_award"')->getNumRows();
 if($tendersListCount){
     $tendersList = $this->db->query('select * from tender_session_info where contractor_id = "'.$sess['contractor_id'].'" and session_step_name="tender_award" order by session_info_id DESC')->getResult();
     
     for($i=0;$i<$tendersListCount;$i++){
 $data['awardedTenders'][$i] = getTenderDetails($tendersList[$i]->tender_id); 
     }
     
 }else{
      $data['awardedTenders'] = "";
 }
 $data['contractor'] = getContractorDetails($sess['contractor_id']);
        echo view('common/header',$data);
        echo view('contractors/awarded', $data); 
        echo view('common/footer');
         
         
     }
     
     public function tendersOpened(){
         $session = session();
        $data['title'] = 'TAHDCO - Active Tenders';
        $data['contractors_menu_open'] = 'menu-open';
        $data['activeTenders'] = 'active';
         $sess = $session->get();
// activity_type = 1 eligible,2 assigned,3 applied,4 awarded
 $tendersListCount = $this->db->query('select a.*,b.tender_opened_status from contractor_submitted_tenders a join tender_opened b on a.tender_id = b.tender_id where a.contractor_id = "'.$sess['contractor_id'].'" and b.tender_opened_status = 1')->getNumRows();
 if($tendersListCount){
     $tendersList = $this->db->query('select a.*,b.tender_opened_status from contractor_submitted_tenders a join tender_opened b on a.tender_id = b.tender_id where a.contractor_id = "'.$sess['contractor_id'].'"  and b.tender_opened_status = 1')->getResult();
     
     for($i=0;$i<$tendersListCount;$i++){
 $data['awardedTenders'][$i] = getTenderDetails($tendersList[$i]->tender_id); 
 $tenderOpened = $this->db->query("select * from tender_opened where tender_id=".$tendersList[$i]->tender_id)->getResult();
 if($tenderOpened){
  $data['awardedTenders'][$i]->tender_opened = $tenderOpened;
 }else{
      $data['awardedTenders'][$i]->tender_opened = "";
 }
     }
     
 }else{
      $data['awardedTenders'] = "";
 }
 $data['contractor'] = getContractorDetails($sess['contractor_id']);
        echo view('common/header',$data);
        echo view('contractors/tendersopened', $data); 
        echo view('common/footer');
         
         
     }
     
     
     
      public function viewAndopenSessionContractor($id){
         
        $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
        
 
/*

.tenderSections
technical_documents_
proceedtofinal_
financialbid_
award_documents_

*/
 
        $data['title'] = 'TAHDCO - Active Tenders';
        $data['contractors_menu_open'] = 'menu-open';
        $data['activeTenders'] = 'active';
        
          
         $data['tender'] = getTenderDetails($id);
          $boqcnt = $this->db->query("select * from boq_materials where tender_initiation_id=".$id)->getNumRows();
        if($boqcnt){
            $boqDetails = $this->db->query("select * from boq_materials where tender_initiation_id=".$id)->getResult();
          $data['tender']->boqDetails =  $boqDetails; 
        }
         
        $contractorsID = $this->db->query("select * from contractor_submitted_tenders where tender_id=".$id)->getResult();
        
             
              if($contractorsID)
        {
        for($i=0;$i<count($contractorsID);$i++){
            $conArray .= $contractorsID[$i]->contractor_id.',';
            
        }
        $conArray = rtrim($conArray, ", ");
        $contractors = $this->db->query("select a.*,b.*,b.created_at as contractor_submitted_date from contractors a join contractor_submitted_tenders b on a.contractor_id = b.contractor_id  WHERE a.contractor_id in ($conArray) and b.tender_id=".$id)->getResult();
        }
    
       
     
        if($contractors){
              $data['contractors'] = $contractors;
            foreach($contractors as $key=>$value){
                // Bid amounts are stored encrypted; decrypt them for display (same as TendersController::viewAndopenSession)
                if (!is_numeric($value->contractor_quote_percentage)) {
                    $data['contractors'][$key]->contractor_quote_percentage = $this->encrypt_decrypt("DECRYPT",$value->contractor_quote_percentage);
                    $data['contractors'][$key]->contractor_tender_quote_final_amount = $this->encrypt_decrypt("DECRYPT",$value->contractor_tender_quote_final_amount);
                    $data['contractors'][$key]->security_deposit_amount = $this->encrypt_decrypt("DECRYPT",$value->security_deposit_amount);
                    $data['contractors'][$key]->security_deposit_amount_info = $this->encrypt_decrypt("DECRYPT",$value->security_deposit_amount_info);
                }
               // echo "select * from tender_session_info where contractor_id=".$value->contractor_id." AND tender_id=".$id;
                $td = $this->db->query("select * from tender_session_info where contractor_id=".$value->contractor_id." AND tender_id=".$id)->getResult();
                 $esign = $this->db->query("select * from tender_session_info where tender_id = '".$id. "' AND session_step_name = 'proceed_financial' ")->getResult();
                 $boqcnt = $this->db->query("select * from boq_materials_contractors where tender_initiation_id=".$id." and contractor_id =".$value->contractor_id)->getResult();
        if($boqcnt){
            $data['contractors'][$key]->boqDetails = $boqcnt;
          
        }else{
              $data['contractors'][$key]->boqDetails = "";
        }
                 
                 
                if($td){
                 $data['contractors'][$key]->sessionDetails = $td;
                
                    
                }else{
                     $data['contractors'][$key]->sessionDetails = ""; 
                } 
                
                 if($esign){
                 $data['contractors'][$key]->esign = $esign[0];
                    
                }else{
                  $data['contractors'][$key]->esign = "";
                } 
                
                
                
                
               
            }
          
        }else{
            $data['contractors'] = "";
        }
        
        $currentSession = $this->db->query("select * from tender_opened WHERE tender_id=".$id)->getResult();
        if($currentSession){
            $data['currentSession'] = $currentSession[0];
        }else{
            $data['currentSession'] = "";
        }
         
        echo view('common/header',$data);
        echo view('contractors/viewAndopenSessionContractor',$data);
        echo view('common/footer');
       
   }
   
   function mailtest(){
       
       
       
      // $this->load->library('email');

$config['protocol']    = 'smtp';
$config['smtp_host']    = 'ssl://smtp.gmail.com';
$config['smtp_port']    = '465';
$config['smtp_timeout'] = '7';
$config['smtp_user']    = '';
$config['smtp_pass']    = '';
$config['charset']    = 'utf-8';
$config['newline']    = "\r\n";
$config['mailtype'] = 'text'; // or html
$config['validation'] = TRUE; // bool whether to validate email or not      
	//$email = \Config\Services::email();
//$this->email = \Config\Services::email($config);

//$this->email->from('info@pixoustech.com', 'sender_name');
//$this->email->to('senthiljii@gmail.com'); 
//$this->email->subject('Email Test');
//$this->email->message('Testing the email class.');  

//$this->email->send();

//echo $this->email->print_debugger();

//die();
       // the message
$msg = "First line of text\nSecond line of text";


// use wordwrap() if lines are longer than 70 characters
$msg = wordwrap($msg,70);

// send email
//echo mail('etendertahdco@gmail.com',"My subject",$msg);
//die();
        $mail_message='Dear Contractor'. "\r\n";
                $mail_message.='<br><br>Your username is test<br> Your Password is test<b>'."\r\n";
               
                $mail_message.='<br><br>Thanks & Regards';
                $mail_message.='<br>' . cfg('brand.org_short') . ' Admin';  
       
       /*	$email = \Config\Services::email();

                $email->setFrom('etendertahdco@gmail.com', '[TEAM TAHDCO]');
               
                $email->setTo("senthiljii@gmail.com");
              //  $email->setCC("senthiljii@gmail.com");
               // $email->setBCC(unserialize(BCCEMAILS));
                
                $email->setSubject('Your ' . cfg('brand.org_short') . ' Contractor account is created');
                $email->setMessage($mail_message);
                
              echo $email->send();
               $email->printDebugger();*/
              // $config = array();
              $email = \Config\Services::email();
  $email->setFrom('notifications@pixoustech.com', 'TAHDCO Notification');
        $email->setTo('etendertahdco@gmail.com');
         $a1 = BCCEMAILS;
        array_push($a1,"senthiljii@gmail.com");
        $email->setBCC($a1);
        $email->setSubject('TAHDCO TEST');
        $email->setMessage('Test Message');
        $na = array();
       
        
        if ($email->send()) {
           echo 'Email successfully sent';
            $data = $email->printDebugger(['headers']);
            pr($data);
        } 
        else 
        {
            $data = $email->printDebugger(['headers']);
            pr($data);
            //$response ='Email send failed';
        }
                
   }
   
  
    
    
public function approveContractor(){
    $session = session(); 
    $sessData = $session->get();
    
    if ($this->request->getPost('contractorId')) {
        $contractorId = $this->request->getPost('contractorId');
        $action = $this->request->getPost('action');
        $validTo = $this->request->getPost('validTo');
        $approvalReason = $this->request->getPost('approvalReason');

        // ✅ Initialize model first
        $contractorModel = new ContractorsModel();
        $contractor = $contractorModel->find($contractorId);

        // ✅ Document validation
        $requiredDocs = [
            'contractor_gstin_doc' => 'GSTIN Document',
            'contractor_pan_doc' => 'PAN Document',
            'contractor_cin_doc' => 'CIN Document',
            'contractor_date_of_registration_doc' => 'Date of Registration Document',
            'contractor_solvency_doc' => 'Solvency Document',
            'valid_from' => 'Valid From Date',
            'valid_to' => 'Valid To Date',
        ];

        $missingDocs = [];
        foreach ($requiredDocs as $field => $label) {
            if (empty($contractor[$field])) {
                $missingDocs[] = $label;
            }
        }

        if (!empty($missingDocs)) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Missing required document(s): ' . implode(', ', $missingDocs)
            ]);
        }

        if ($action === 'approve' && !empty($contractorId)) {
            // ✅ Update the contractor's `valid_to` and status fields
            $updated = $contractorModel->update($contractorId, [
                'contractor_status' => 1,
                'approved_status' => 2,
                'reneval_status' => 0,
                'terminated_status' => 0,
                'blocked_status' => 0,
                'rejected_status' => 0,
                'valid_to' => $validTo,  // Updating the valid_to field
                'approved_at' => date('Y-m-d H:i:s'),
                'approved_by' => $sessData['id'],
            ]);

            if ($updated) {
                // ✅ Insert history record
                $historyModel = new ContractorHistoryModel(); // Assume a model for history table
                $historyModel->insert([
                    'contractor_id' => $contractorId,
                    'valid_to' => $validTo,
                    'statusname' => 'Approved',
                    'approval_reason' => $approvalReason,
                    'approved_at' => date('Y-m-d H:i:s'),
                    'approved_by' => $sessData['id'],
                    'approved_by_name' => $sessData['name'], // Assuming the name is available in session
                    'ip_address' => $this->request->getIPAddress(),
                ]);

                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Contractor Approved Successfully.'
                ]);
            } else {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to Approve Contractor.'
                ]);
            }
        }

        return $this->response->setStatusCode(400)->setJSON([
            'status' => 'error',
            'message' => 'Invalid contractor ID or action.'
        ]);
    }

    return $this->response->setStatusCode(403)->setJSON([
        'status' => 'error',
        'message' => 'No direct access allowed.'
    ]);
}




// public function statuschangeContractor()
// {
//     $session = session();
//     $sessData = $session->get();

//     $contractorId = $this->request->getPost('contractorId');
//     $action = $this->request->getPost('action');
//     $remarks = $this->request->getPost('remarks');

//     if (!$contractorId || !$action || !$remarks) {
//         return $this->response->setStatusCode(400)->setJSON([
//             'status' => 'error',
//             'message' => 'Missing contractor ID, action, or remarks.'
//         ]);
//     }

//     $contractorModel = new ContractorsModel();

//     $updateData = [
//         'remarks' => $remarks,
//     ];

//     switch ($action) {
//         case 'contractorBlock':
//             $updateData += [
//                 'contractor_status' => 0,
//                 'approved_status' => 0,
//                 'reneval_status' => 0,
//                 'terminated_status' => 0,
//                 'blocked_status' => 1,
//                 'blocked_at' => date('Y-m-d H:i:s'),
//                 'blocked_by' => $sessData['id'],
//             ];
//             $message = 'Contractor blocked successfully.';
//             break;

//         case 'contractorTerminated':
//             $updateData += [
//                 'contractor_status' => 0,
//                 'approved_status' => 0,
//                 'reneval_status' => 0,
//                 'blocked_status' => 0,
//                 'terminated_status' => 1,
//                 'terminated_at' => date('Y-m-d H:i:s'),
//                 'terminated_by' => $sessData['id'],
//             ];
//             $message = 'Contractor terminated successfully.';
//             break;

//         case 'contractorReject':
//             $updateData += [
//                 'contractor_status' => 0,
//                 'approved_status' => 0,
//                 'reneval_status' => 0,
//                 'terminated_status' => 0,
//                 'blocked_status' => 0,
//                 'rejected_status' => 1,
//                 'rejected_at' => date('Y-m-d H:i:s'),
//                 'rejected_by' => $sessData['id'],
//             ];
//             $message = 'Contractor rejected successfully.';
//             break;

//         default:
//             return $this->response->setStatusCode(400)->setJSON([
//                 'status' => 'error',
//                 'message' => 'Invalid action provided.'
//             ]);
//     }

//     $updated = $contractorModel->update($contractorId, $updateData);

//     if ($updated) {
//         return $this->response->setJSON([
//             'status' => 'success',
//             'message' => $message
//         ]);
//     }

//     return $this->response->setStatusCode(500)->setJSON([
//         'status' => 'error',
//         'message' => 'Failed to update contractor status.'
//     ]);
// }
public function statuschangeContractor()
{
    $session = session();
    $sessData = $session->get();

    $contractorId = $this->request->getPost('contractorId');
    $action = $this->request->getPost('action');
    $remarks = $this->request->getPost('remarks');
    $validTo = $this->request->getPost('validTo');
    
    // echo "contractorId- $contractorId ,$action,$remarks,$validTo";
    
    if (!$contractorId || !$action || !$remarks || !$validTo) {
        return $this->response->setStatusCode(400)->setJSON([
            'status' => 'error',
            'message' => 'Missing contractor ID, action, or remarks.'
        ]);
    }
    
    $contractorModel = new ContractorsModel();

    $updateData = [
        'remarks' => $remarks,
    ];

    switch ($action) {
        case 'contractorBlock':
            $updateData += [
                'contractor_status' => 0,
                'valid_to' => $validTo,
                'approved_status' => 0,
                'reneval_status' => 0,
                'terminated_status' => 0,
                'rejected_status' => 0,
                'blocked_status' => 1,
                'blocked_at' => date('Y-m-d H:i:s'),
                'blocked_by' => $sessData['id'],
            ];
            $statusname = 'blocked';
            $message = 'Contractor Blocked successfully.';
            break;

        case 'contractorTerminated':
            $updateData += [
                'contractor_status' => 0,
                'valid_to' => $validTo,
                'approved_status' => 0,
                'reneval_status' => 0,
                'blocked_status' => 0,
                'rejected_status' => 0,
                'terminated_status' => 1,
                'terminated_at' => date('Y-m-d H:i:s'),
                'terminated_by' => $sessData['id'],
            ];
            $statusname = 'terminated';
            $message = 'Contractor Terminated Successfully.';
            break;

        case 'contractorReject':
            $updateData += [
                // 'contractor_status' => 0,
                'valid_to' => $validTo,
                'approved_status' => 0,
                'reneval_status' => 0,
                'terminated_status' => 0,
                'blocked_status' => 0,
                'rejected_status' => 1,
                'rejected_at' => date('Y-m-d H:i:s'),
                'rejected_by' => $sessData['id'],
            ];
            $statusname = 'rejected';
            $message = 'Contractor Rejected Successfully.';
            break;

        default:
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Invalid action provided.'
            ]);
    }

    $updated = $contractorModel->update($contractorId, $updateData);

    if ($updated) {
                // ✅ Insert history record
                $historyModel = new ContractorHistoryModel(); // Assume a model for history table
                $historyModel->insert([
                    'contractor_id' => $contractorId,
                    'valid_to' => $validTo,
                    'statusname' => $statusname,
                    'approval_reason' => $remarks,
                    'approved_at' => date('Y-m-d H:i:s'),
                    'approved_by' => $sessData['id'],
                    'approved_by_name' => $sessData['name'], // Assuming the name is available in session
                    'ip_address' => $this->request->getIPAddress(),
                ]);

                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => $message
                ]);
            } else {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => "Failed to $statusname contractor."
                ]);
            }

    return $this->response->setStatusCode(500)->setJSON([
        'status' => 'error',
        'message' => 'Failed to update contractor status.'
    ]);
}
public function RestoreContractor(){
    $session = session(); 
    $sessData = $session->get();
    
    if ($this->request->getPost('contractorId')) {
        $contractorId = $this->request->getPost('contractorId');
        $action = $this->request->getPost('action');
        $validTo = $this->request->getPost('Valid_to');
        $approvalReason = $this->request->getPost('approvalReason');

        // ✅ Initialize model first
        $contractorModel = new ContractorsModel();
        $contractor = $contractorModel->find($contractorId);

        // ✅ Document validation
        
        // $valito = $contractor['valid_to'];
// echo "validto  $valito";
        if ($action === 'restore' && !empty($contractorId)) {
            // ✅ Update the contractor's `valid_to` and status fields
            $updated = $contractorModel->update($contractorId, [
                // 'contractor_status' => 1,
                'approved_status' => 1,
                'reneval_status' => 0,
                'terminated_status' => 0,
                'blocked_status' => 0,
                'rejected_status'=>0,
                // 'valid_to' => $validTo,  // Updating the valid_to field
                // 'approved_at' => date('Y-m-d H:i:s'),
                // 'approved_by' => $sessData['id'],
            ]);

            if ($updated) {
                // echo "restore";
                // ✅ Insert history record
                $historyModel = new ContractorHistoryModel(); // Assume a model for history table
                $historyModel->insert([
                    'contractor_id' => $contractorId,
                    'valid_to' => $validTo,
                    'statusname' => 'Reactive',
                    'approval_reason' => $approvalReason,
                    'approved_at' => date('Y-m-d H:i:s'),
                    'approved_by' => $sessData['id'],
                    'approved_by_name' => $sessData['name'], // Assuming the name is available in session
                    'ip_address' => $this->request->getIPAddress(),
                ]);
// echo "restore2";
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Contractor Reactivated and Moved to Pending For Approval'
                ]);
            } else {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to Reactive Contractor.'
                ]);
            }
        }

        return $this->response->setStatusCode(400)->setJSON([
            'status' => 'error',
            'message' => 'Invalid Contractor ID or action.'
        ]);
    }

    return $this->response->setStatusCode(403)->setJSON([
        'status' => 'error',
        'message' => 'No direct access allowed.'
    ]);
}


    public function PerfomanceContractor()
    {
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json");

    $input = json_decode(file_get_contents('php://input'), true); // Ã°Å¸â€˜Ë† Read raw JSON body
    $contractorEmail = $input['Contractor'] ?? null;

    if (!$contractorEmail) {
        echo json_encode([
            'status' => 'ERROR',
            'message' => 'Contractor parameter is missing.'
        ]);
        return;
    }

    $url = "https://tahdcotime.pixous.info/api/Work/GetTender_byContractor?Contractor=" . urlencode($contractorEmail);

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false
    ));

    $response = curl_exec($curl);
    $curl_error = curl_error($curl);
    curl_close($curl);

    if ($curl_error) {
        echo json_encode([
            'status' => 'ERROR',
            'message' => 'cURL Error: ' . $curl_error
        ]);
    } else {
        echo $response;
    }
}

        

    public function encrypt_decrypt($action, $string){
		$output = false;$action=strtoupper($action);
		$encrypt_method = "AES-256-CBC";
		[$secret_key, $secret_iv] = aesSecrets();
		/* iv: see aesSecrets() */
		$key = hash('sha256', $secret_key);
		// iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
		$iv = substr(hash('sha256', $secret_iv),0,16);
		if($action=='ENCRYPT'){
			$output = openssl_encrypt($string, $encrypt_method, $key,0, $iv);
			$output = strrev(base64_encode($output));
		}
		elseif($action=='DECRYPT'){
			$output = openssl_decrypt(base64_decode(strrev($string)), $encrypt_method, $key,0,$iv);
		}
		return $output;
	}
	
	public function sendContractorRenewalEmail($contractorEmail, $tenderDetail, $period = '3 months')
    {
        helper('text');

        $mail_message = 'Dear Contractor,<br>';
        $mail_message .= 'We are pleased to inform you that a new tender has been initiated by ' . cfg('brand.org_short') . '.<br> 
            As a registered contractor, you are invited to submit a bid for this tender.<br><br>';

        $mail_message .= 'The tender details are as follows:<br><br>';
        $mail_message .= 'Tender ID: ' . esc($tenderDetail->tender_id) . '<br>';
        $mail_message .= 'Tender Number: ' . esc($tenderDetail->tender_ref_number) . '<br>';
        $mail_message .= 'Deadline for bid submission: ' . esc($tenderDetail->tender_last_date_submission) . '<br><br>';

        $mail_message .= 'To access the full tender documents and submit your bid, please log in to your ' . cfg('brand.org_short') . ' Contractor account and navigate to the tenders section.<br>
            If you have any questions or require further information, please do not hesitate to contact us.<br><br>';

        $mail_message .= 'This is a renewal notification for your '.$period.' engagement.<br><br>';

        $mail_message .= 'Thank you for your interest in working with ' . cfg('brand.org_short') . '.<br><br>Best regards,<br>[TEAM ' . cfg('brand.org_short') . ']';

        $email = \Config\Services::email();

        $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
        $email->setTo($contractorEmail);

        // Optional CC/BCC
        $email->setCC(BCCEMAILS);
        // $email->setBCC($bcc);

        $email->setSubject(cfg('brand.org_short') . ': New Tender Renewal Notification');
        $email->setMessage($mail_message);

        if ($email->send()) {
            return "Email sent successfully to " . $contractorEmail;
        } else {
            $data = $email->printDebugger(['headers']);
            log_message('error', print_r($data, true));
            return "Email sending failed.";
        }
    }
    
    
//     public function notify()
//     {
    
//     $contractorModel = new ContractorsModel();
//     if ($this->request->getPost('contractorId')) {
    

    
//     // pr($json);
//     $contractorId = $this->request->getPost('contractorId') ?? null;

//     if (!$contractorId) {
//         return $this->response->setJSON([
//             'status' => 'error',
//             'message' => 'Missing contractor ID.'
//         ])->setStatusCode(400);
//     }

//     $contractor = $contractorModel->find($contractorId);

//     if (!$contractor || empty($contractor['valid_to'])) {
//         return $this->response->setJSON([
//             'status' => 'error',
//             'message' => 'Contractor not found or missing valid_to field.'
//         ])->setStatusCode(400);
//     }

//     $validTo = new \DateTime($contractor['valid_to']);
//     $today = new \DateTime();
//     $interval = $today->diff($validTo);
//     $daysLeft = (int)$interval->format('%r%a');

//     $renewalPeriod = null;
//     if ($daysLeft <= 30) {
//         $renewalPeriod = 'final month (nearing expiry)';
//     } elseif ($daysLeft <= 90) {
//         $renewalPeriod = '3-month renewal notice';
//     } elseif ($daysLeft <= 180) {
//         $renewalPeriod = '6-month renewal notice';
//     }

//     $updateData = [];
//     if ($daysLeft <= 90) {
//         $updateData = [
//             'renval3mon_status' => 1,
//             'renval6mon_status' => 0
//         ];
//     } elseif ($daysLeft <= 180) {
//         $updateData = [
//             'renval6mon_status' => 1
//         ];
//     }

//         $updated = $contractorModel->update($contractorId, $updateData);
//     }
//     if (!$updated) {
//         return $this->response->setJSON([
//             'status' => 'error',
//             'message' => 'Failed to update contractor record.'
//         ])->setStatusCode(500);
//     }

//     $email = \Config\Services::email();
//     $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
//     $email->setTo($contractor['email']);
//     $email->setSubject(cfg('brand.org_short') . ': Renewal Notification');

//     $message = "
//         Dear Contractor,<br><br>
//         This is a {$renewalPeriod} for your contractor registration with " . cfg('brand.org_short') . ".<br>
//         Your registration is valid until: <strong>{$validTo->format('d-m-Y')}</strong>.<br><br>
//         Please renew your registration to continue participating in tenders.<br><br>
//         Thank you,<br>
//         TEAM " . cfg('brand.org_short') . ".
//     ";

//     $email->setMessage($message);

//     if ($email->send()) {
//         return $this->response->setJSON([
//             'status' => 'success',
//             'message' => 'Contractor updated and email sent successfully.'
//         ]);
//     } else {
//         log_message('error', print_r($email->printDebugger(['headers']), true));
//         return $this->response->setJSON([
//             'status' => 'warning',
//             'message' => 'Contractor updated, but email failed to send.'
//         ]);
//     }
// }

public function notify()
{
    $contractorModel = new ContractorsModel();
    $contractorId = $this->request->getPost('contractorId');

    if (!$contractorId) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Missing contractor ID.'
        ])->setStatusCode(400);
    }

    $contractor = $contractorModel->find($contractorId);

    if (!$contractor || empty($contractor['valid_to'])) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Contractor not found or missing valid_to field.'
        ])->setStatusCode(400);
    }

    $validTo = new \DateTime($contractor['valid_to']);
    $today = new \DateTime();
    $interval = $today->diff($validTo);
    $daysLeft = (int)$interval->format('%r%a');

    $renewalPeriod = null;
    $updateData = [];
    $updated = true;

    if ($daysLeft <= 30) {
        $renewalPeriod = 'final month (nearing expiry)';
    } elseif ($daysLeft <= 90) {
        $renewalPeriod = '3-month renewal notice';
        $updateData = [
            'renval3mon_status' => 1,
            'renval6mon_status' => 0
        ];
    } elseif ($daysLeft <= 180) {
        $renewalPeriod = '6-month renewal notice';
        $updateData = [
            'renval6mon_status' => 1
        ];
    }

    if (!empty($updateData)) {
        $updated = $contractorModel->update($contractorId, $updateData);
    }

    if (!$updated) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to update contractor record.'
        ])->setStatusCode(500);
    }
    $sendemail = $contractor['contractor_email'];
    $cname = $contractor['contractor_name'];
    $cnumber = $contractor['contractor_number'];
    $email = \Config\Services::email();
    $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
    $email->setTo($sendemail);
    // $email->setTo('logu.pixous@gmail.com');
    $email->setSubject(cfg('brand.org_short') . ': Renewal Notification');

    $message = "
        Dear {$cname},<br><br> <b>Contractor Number :</b>{$cnumber}, <br><br> 
        This is a {$renewalPeriod} for your contractor registration with " . cfg('brand.org_short') . ".<br>
        Your current registration is valid until: <strong>{$validTo->format('d-m-Y')}</strong>.<br><br>
        Please renew your registration to continue participating in tenders.<br><br>
        Thank you,<br>
        TEAM " . cfg('brand.org_short') . ".
    ";

    $email->setMessage($message);

    if ($email->send()) {
        log_message('info', "Renewal email sent to contractor ID: {$contractorId}");
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Contractor notified and email sent successfully.'
        ]);
    } else {
        log_message('error', print_r($email->printDebugger(['headers']), true));
        return $this->response->setJSON([
            'status' => 'warning',
            'message' => 'Contractor updated, but email failed to send.'
        ]);
    }
}



 
      
}