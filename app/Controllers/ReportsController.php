<?php 
namespace App\Controllers; //viRfH*-bkNv.
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use App\Models\ContractorsModel;
use App\Models\GoModel;
use App\Models\ReportsModel;
use App\Models\TenderInitiationModel;
class ReportsController extends Controller
{
  public function __construct()
    {
        
         $this->db = \Config\Database::connect();
        $this->request = \Config\Services::request();
        $this->session = session();
        $this->auth_model = new Auth;
        $reportModel = new ReportsModel();
        
        $this->data = ['session' => $this->session];
        
         helper('tender');
       
    }
    
      public function index(){
          if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
  
      //  $data['csrf'] = $this->get_csrf_nonce();
      $db = \Config\Database::connect();
      $reportModel = new ReportsModel();
         $conditions = array();
          $golist = $reportModel->fetchData('govt_orders');
        
        $golist = $golist['results'];  
        $data = [
            'title' => 'Pixous - Analytics Dashboard',
            'analytics_menu_open' => 'menu-open',
            'reports' => 'active',
            'dashboardAnalytics' => 'active',
            'golist' => $golist,
             'tenders' => $golist,
              'contractors' => $golist
             
            ];
            
              $districts = $reportModel->fetchData('districts','','',array('district_name','ASC'),'');
              $districts = $districts['results'];  
              for($i=0;$i<count($districts);$i++){
                  $districts[$i]->contractorCount = $this->db->query("select * from contractors where contractor_district=".$districts[$i]->district_id)->getNumRows();
                   
              }
            //  $data['districts'] = json_encode($districts); 
            $donutchartData = array();
              foreach($districts as $dt){
                $lables[] = $dt->district_name;
                /* $conditions = [
                     'contractor_district' => $dt->district_id
                 ];
                  $conditions = [
                     'contractor_community' => 2
                 ];*/
                 $conditions = 'contractor_district = '.$dt->district_id;
                  if($this->request->getGet('status')){
                  $conditions .= ' AND contractor_status = '.$this->request->getGet('status');   
                 }
                 
                 if($this->request->getGet('contractor_category')){
                  $conditions .= ' AND contractor_category = '.$this->request->getGet('contractor_category');   
                 }
                
                  if($this->request->getGet('community')){
                  $conditions .= ' AND contractor_community = '.$this->request->getGet('community');   
                 }
                  if($this->request->getGet('caste')){
                  $conditions .= ' AND contractor_caste = '.$this->request->getGet('caste');   
                 }
                  if($this->request->getGet('contractor_class')){
                  $conditions .= ' AND contractor_class = '.$this->request->getGet('contractor_class');   
                 }
                  if($this->request->getGet('gender')){
                  $conditions .= ' AND contractor_gender = '.$this->request->getGet('gender');   
                 }
                 if($this->request->getGet('districts')){
                  $conditions .= ' AND contractor_district = '.$this->request->getGet('districts');   
                 }
                 if($this->request->getGet('divisions')){
                  $conditions .= ' AND contractor_division = '.$this->request->getGet('divisions');   
                 }
                 
                 
                 $contractorcnt1 =  $reportModel->fetchData('contractors',$conditions);
                 $contractorcnt[] = round($contractorcnt1['rowCount']);
                $datasets['backgroundColor'][] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
              }
              $donutchartData = array(
                  'labels' => [$lables],
                  'datasets' => [$datasets]
                  );
                  
             $data['donutchartData'] = json_encode($donutchartData);
           
             $data['initiated'] = exeQcnt("SELECT tender_initiation_id FROM tender_initiation");
            $data['submitted'] = exeQcnt("SELECT DISTINCT(tender_id) FROM contractor_submitted_tenders");
            $data['awarded'] = exeQcnt("SELECT session_info_id FROM tender_session_info WHERE session_step_name LIKE 'tender_award'");
           
            $data['Acontractors'] = exeQcnt("SELECT contractor_id FROM contractors where contractor_status = 1");
            $data['INAcontractors'] = exeQcnt("SELECT contractor_id FROM contractors where contractor_status != 1");

            $data['AGO'] = exeQcnt("SELECT govt_order_id FROM govt_orders where go_status = 1");
            $data['INAGO'] = exeQcnt("SELECT govt_order_id FROM govt_orders where go_status != 1");

            $data['AU'] = exeQcnt("SELECT userid FROM users where userstatus = 1");
            $data['INAU'] = exeQcnt("SELECT userid FROM users where userstatus != 1");

             /*$data['jsonDistricts'] = json_encode($lables);
             $data['contractorcnt'] = json_encode($contractorcnt);*/
        
        echo view('common/header',$data);
        echo view('reports/dashboard',$data);
        echo view('common/footer_r',$data);
         
    }
    
//     public function index()
// {
//     if (!session()->get('isLoggedIn')) {
//         return redirect()->to('/');
//     }

//     $db = \Config\Database::connect();
//     $reportModel = new ReportsModel();

//     // Fetch dropdown data
//     $golist = $reportModel->fetchData('govt_orders');
//     $golist = $golist['results'];

//     $districts = $reportModel->fetchData('districts', '', '', ['district_name', 'ASC'], '');
//     $districts = $districts['results'];

//     // Initialize data array
//     $data = [
//         'title' => 'Pixous - Analytics Dashboard',
//         'analytics_menu_open' => 'menu-open',
//         'reports' => 'active',
//         'dashboardAnalytics' => 'active',
//         'golist' => $golist,
//         'tenders' => $golist,  // Consider renaming if different from GO list
//         'contractors' => $golist // Same note as above
//     ];

//     // Donut Chart Data
//     $labels = [];
//     $contractorcnt = [];
//     $datasets = ['backgroundColor' => []];

//     foreach ($districts as $dt) {
//         $labels[] = $dt->district_name;

//         // Build filter conditions
//         $conditions = "contractor_district = {$dt->district_id}";

//         $filters = [
//             'status' => 'contractor_status',
//             'contractor_category' => 'contractor_category',
//             'community' => 'contractor_community',
//             'caste' => 'contractor_caste',
//             'contractor_class' => 'contractor_class',
//             'gender' => 'contractor_gender',
//             'districts' => 'contractor_district',
//             'divisions' => 'contractor_division'
//         ];

//         foreach ($filters as $param => $field) {
//             $value = $this->request->getGet($param);
//             if ($value !== null && $value !== '') {
//                 $conditions .= " AND $field = " . $db->escape($value);
//             }
//         }

//         $contractorcnt1 = $reportModel->fetchData('contractors', $conditions);
//         $contractorcnt[] = round($contractorcnt1['rowCount']);

//         // Generate a random color
//         $datasets['backgroundColor'][] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
//     }

//     $donutchartData = [
//         'labels' => $labels,
//         'datasets' => [[
//             'data' => $contractorcnt,
//             'backgroundColor' => $datasets['backgroundColor']
//         ]]
//     ];
//     $data['donutchartData'] = json_encode($donutchartData);

//     // Summary Counts
//     $data['initiated'] = exeQcnt("SELECT tender_initiation_id FROM tender_initiation");
//     $data['submitted'] = exeQcnt("SELECT DISTINCT(tender_id) FROM contractor_submitted_tenders");
//     $data['awarded'] = exeQcnt("SELECT session_info_id FROM tender_session_info WHERE session_step_name LIKE 'tender_award'");

//     $data['Acontractors'] = exeQcnt("SELECT contractor_id FROM contractors WHERE contractor_status = 1");
//     $data['INAcontractors'] = exeQcnt("SELECT contractor_id FROM contractors WHERE contractor_status != 1");

//     $data['AGO'] = exeQcnt("SELECT govt_order_id FROM govt_orders WHERE go_status = 1");
//     $data['INAGO'] = exeQcnt("SELECT govt_order_id FROM govt_orders WHERE go_status != 1");

//     $data['AU'] = exeQcnt("SELECT userid FROM users WHERE userstatus = 1");
//     $data['INAU'] = exeQcnt("SELECT userid FROM users WHERE userstatus != 1");

//     // Load views
//     echo view('common/header', $data);
//     echo view('reports/dashboard', $data);
//     echo view('common/footer_r', $data);
// }

     public function analytics()
    {
          if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
         $reportModel = new ReportsModel();
         $conditions = array();
         //fetchData($tbl="",$conditions=array(),$group=array(),$sort=array(),$limit1=array())
      //  $contractors = $reportModel->fetchData('contractors',$conditions,array('contractor_district'),array('contractor_id','DESC'),array(10));
        $golist = $reportModel->fetchData('govt_orders');
        $tenders = $reportModel->fetchData('tender_initiation');
     //   pr($go);
        $session = session();
          $data['title'] = 'TAHDCO - Analytics Dashboard';   
          $data['analytics_menu_open'] = 'menu-open';
        $data['reports'] = 'active';
          $data['goAnalytics'] = 'active';
        
        $data['golist'] = $this->db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
        $data['workType'] = $this->db->query('select * from work_type order by work_type_id ASC')->getResult();
        $data['bidType'] = $this->db->query('select * from bid_type order by bid_type_id ASC')->getResult();
        $data['districts'] = $this->db->query('select * from districts order by district_name ASC')->getResult();
        $data['divisions'] = $this->db->query('select * from divisions order by division_name ASC')->getResult();
        $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
        $data['categories'] = $this->db->query('Select work_type_main,	work_type_sub,work_type_main_id,MAX(work_type_id) from work_type group by work_type_main_id order by work_type_main ASC')->getResult();
        
    
            $data['tender_initiation'] = $this->db->query('Select * from tender_initiation')->getNumRows();      
        // $data['goInfo'] = $this->db->query('select * from govt_orders where govt_order_id='.$tenderData['govt_order_id'])->getResultArray();
        //   $data['departmentInfo'] = $this->db->query('select * from departments where department_id='.$tenderData['department_id'])->getResultArray();
            $data['golist'] = $golist;  
             $data['tenders'] = $tenders;  
            //  $data['contractors'] = $contractors;  
               $districts = $reportModel->fetchData('districts','','',array('district_name','ASC'),'');
               $districts = $districts['results'];  
               for($i=0;$i<count($districts);$i++){
                   $districts[$i]->contractorCount = $this->db->query("select * from contractors where contractor_district=".$districts[$i]->district_id)->getNumRows();
                   
               }
            //  $data['districts'] = json_encode($districts); 
            $donutchartData = array();
              foreach($districts as $dt){
                $lables[] = $dt->district_name;
                /* $conditions = [
                     'contractor_district' => $dt->district_id
                 ];
                  $conditions = [
                     'contractor_community' => 2
                 ];*/
                 $conditions = 'contractor_district = '.$dt->district_id;
                  if($this->request->getGet('status')){
                  $conditions .= ' AND contractor_status = '.$this->request->getGet('status');   
                 }
                 
                 if($this->request->getGet('contractor_category')){
                  $conditions .= ' AND contractor_category = '.$this->request->getGet('contractor_category');   
                 }
                
                  if($this->request->getGet('community')){
                  $conditions .= ' AND contractor_community = '.$this->request->getGet('community');   
                 }
                  if($this->request->getGet('caste')){
                  $conditions .= ' AND contractor_caste = '.$this->request->getGet('caste');   
                 }
                  if($this->request->getGet('contractor_class')){
                  $conditions .= ' AND contractor_class = '.$this->request->getGet('contractor_class');   
                 }
                  if($this->request->getGet('gender')){
                  $conditions .= ' AND contractor_gender = '.$this->request->getGet('gender');   
                 }
                 if($this->request->getGet('districts')){
                  $conditions .= ' AND contractor_district = '.$this->request->getGet('districts');   
                 }
                 if($this->request->getGet('divisions')){
                  $conditions .= ' AND contractor_division = '.$this->request->getGet('divisions');   
                 }
                 
                 
                 $contractorcnt1 =  $reportModel->fetchData('contractors',$conditions);
                 $contractorcnt[] = round($contractorcnt1['rowCount']);
                $datasets['backgroundColor'][] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
              }
              $donutchartData = array(
                  'labels' => [$lables],
                  'datasets' => [$datasets]
                  );
                  
             $data['donutchartData'] = json_encode($donutchartData);
            
             $data['jsonDistricts'] = json_encode($lables);
             $data['contractorcnt'] = json_encode($contractorcnt);
            
        
          echo view('common/header',$data);
        echo view('reports/reports',$data);
        echo view('common/footer_r',$data);
    }
    
    
    // TENDER ANALYTICS
    
//     public function tenderAnalytics()
// {
//     // 1) Check if user is authenticated
//     if (!session()->get('isLoggedIn')) {
//         return redirect()->to('/');
//     }

//     // 2) Clear filters
//     if ($this->request->getGet('clearFilters')) {
//         return redirect()->to(current_url());
//     }

//     $reportModel = new ReportsModel();

//     // 3) Load initial view data
//     $data = [
//         'title'               => 'TAHDCO - Tender Analytics',
//         'analytics_menu_open' => 'menu-open',
//         'reports'             => 'active',
//         'tenderAnalytics'     => 'active',
//         'golist'              => $reportModel->fetchData('govt_orders'),
//         'schemes'             => $reportModel->fetchData('scheme', ['ActiveStatus' => 1]),
        
//     ];

//     // 4) Filter conditions
//     $conds = ['1=1']; // default true condition

//     // Government Order filter
//     if ($v = $this->request->getGet('govt_orders')) {
//         $conds[] = 'tender_govt_id = ' . $this->db->escape($v);
//     }
// if ($v = $this->request->getGet('scheme')) {
//         $conds[] = 'SchemeName = ' . $this->db->escape($v);
//     }
//     // Scheme filter
//     // if ($schemeId = $this->request->getGet('scheme')) {
//     //     $scheme = $this->db->table('scheme')->where('Sid', $schemeId)->get()->getRow();
//     //     if ($scheme) {
//     //         $conds[] = 'LOWER(SchemeName) = ' . $this->db->escape(strtolower($scheme->Sname));
//     //     }
//     // }

//     // Date filters
//     if ($v = $this->request->getGet('dateFrom')) {
//         $conds[] = 'DATE(tender_created_at) >= ' . $this->db->escape($v);
//     }
//     if ($v = $this->request->getGet('dateTo')) {
//         $conds[] = 'DATE(tender_created_at) <= ' . $this->db->escape($v);
//     }

//     // Division and District filters
//     if ($v = $this->request->getGet('divisions')) {
//         $conds[] = 'tender_division = ' . $this->db->escape($v);
//     }
//     if ($v = $this->request->getGet('districts')) {
//         $conds[] = 'tender_district = ' . $this->db->escape($v);
//     }
    
//     $filtersApplied = count($conds) > 1;
//     $data['filtersApplied'] = $filtersApplied;

//     $whereClause = 'WHERE ' . implode(' AND ', $conds);

//     // 5) Fetch tenders based on filters
//     // $data['tender_initiation'] = $this->db
//     //     ->query("SELECT * FROM tender_initiation $whereClause")
//     //     ->getResult();
    
//     $data['tender_initiation'] = $this->db->query("
//     SELECT ti.*, 
//           dv.division_name, 
//           d.district_name, 
//           dept.department_name, 
//           s.Sname AS SchemeName, 
//           go.govt_order_name, go_number, go_date,go_final_amount, go_package_number,
//           wt.work_type_main, wt.work_type_sub
//     FROM tender_initiation ti
//     LEFT JOIN divisions dv ON dv.division_id = ti.tender_division
//     LEFT JOIN districts d ON d.district_id = ti.tender_district
//     LEFT JOIN departments dept ON dept.department_id = ti.department_id
//     LEFT JOIN scheme s ON s.Sid = ti.SchemeName
//     LEFT JOIN govt_orders go ON go.govt_order_id = ti.tender_govt_id
//     LEFT JOIN work_type wt ON wt.work_type_id = ti.work_type_sub_cat_id
//     $whereClause
// ")->getResult();

// // echo "SELECT ti.*, 
// //           dv.division_name, 
// //           d.district_name, 
// //           dept.department_name, 
// //           s.Sname AS SchemeName, 
// //           go.govt_order_name
// //     FROM tender_initiation ti
// //     LEFT JOIN divisions dv ON dv.division_id = ti.tender_division
// //     LEFT JOIN districts d ON d.district_id = ti.tender_district
// //     LEFT JOIN departments dept ON dept.department_id = ti.department_id
// //     LEFT JOIN scheme s ON s.Sid = ti.SchemeName
// //     LEFT JOIN govt_orders go ON go.govt_order_id = ti.tender_govt_id
// //     $whereClause";
// //     die();
//     // 6) Get list of districts (filtered by division if selected)
//     $districtQuery = 'SELECT district_id, district_name FROM districts';
//     if ($divisionId = $this->request->getGet('divisions')) {
//         $districtQuery .= ' WHERE division_id = ' . $this->db->escape($divisionId);
//     }
//     $districtQuery .= ' ORDER BY district_name ASC';

//     $districts = $this->db->query($districtQuery)->getResult();

//     // 7) Count of tenders per district
//     $labels = [];
//     $counts = [];

//     foreach ($districts as $district) {
//         $labels[] = $district->district_name;

//         $countQuery = "SELECT COUNT(*) AS cnt FROM tender_initiation 
//               WHERE " . implode(' AND ', array_merge($conds, ["tender_district = {$district->district_id}"]));

//         $count = $this->db->query($countQuery)->getRow()->cnt;
//         $counts[] = (int) $count;
//     }

//     $data['jsonDistrictLabels'] = json_encode($labels);
//     $data['jsonDistrictCounts'] = json_encode($counts);

//     // 8) BOQ amount per year per district
//     $yearRows = $this->db
//         ->query("SELECT DISTINCT YEAR(tender_created_at) AS yr FROM tender_initiation $whereClause")
//         ->getResultArray();

//     $amountSeries = [];

//     foreach ($yearRows as $yearRow) {
//         $year = $yearRow['yr'];
//         $series = [];

//         foreach ($districts as $district) {
//     $amountQuery = "SELECT IFNULL(SUM(tender_boq_amount), 0) AS total
//         FROM tender_initiation
//         WHERE " . implode(' AND ', array_merge($conds, [
//             "tender_district = {$district->district_id}",
//             "YEAR(tender_created_at) = $year"
//         ]));

//     $total = $this->db->query($amountQuery)->getRow()->total;
//     $series[] = (int) $total;
// }


//         $amountSeries[] = [
//             'name' => $year,
//             'data' => $series,
//         ];
//     }

//     $data['tenderAmountByYearDistrict'] = json_encode($amountSeries);

//     // 9) Load views
//     echo view('common/header', $data);
//     echo view('reports/tenderAnalytics', $data);
//     echo view('common/footer_r', $data);
// }


// public function tenderAnalytics()
// {
//     // 1) Check if user is authenticated
//     if (!session()->get('isLoggedIn')) {
//         return redirect()->to('/');
//     }

//     // 2) Clear filters
//     if ($this->request->getGet('clearFilters')) {
//         return redirect()->to(current_url());
//     }

//     $reportModel = new ReportsModel();

//     // 3) Load initial view data
//     $data = [
//         'title'               => 'TAHDCO - Tender Analytics',
//         'analytics_menu_open' => 'menu-open',
//         'reports'             => 'active',
//         'tenderAnalytics'     => 'active',
//         'golist'              => $reportModel->fetchData('govt_orders'),
//         'schemes'             => $reportModel->fetchData('scheme', ['ActiveStatus' => 1]),
//     ];

//     // 4) Detect filter & request state
//     $hasGetRequest = count($this->request->getGet()) > 0;
//     $filtersApplied = false;
//     $conds = ['1=1'];

//     // Apply filters
//     if ($v = $this->request->getGet('govt_orders')) {
//         $conds[] = 'tender_govt_id = ' . $this->db->escape($v);
//         $filtersApplied = true;
//     }
//     if ($v = $this->request->getGet('scheme')) {
//         $conds[] = 'SchemeName = ' . $this->db->escape($v);
//         $filtersApplied = true;
//     }
    // if ($v = $this->request->getGet('dateFrom')) {
    //     $conds[] = 'DATE(tender_created_at) >= ' . $this->db->escape($v);
    //     $filtersApplied = true;
    // }
    // if ($v = $this->request->getGet('dateTo')) {
    //     $conds[] = 'DATE(tender_created_at) <= ' . $this->db->escape($v);
    //     $filtersApplied = true;
    // }
//     if ($v = $this->request->getGet('divisions')) {
//         $conds[] = 'tender_division = ' . $this->db->escape($v);
//         $filtersApplied = true;
//     }
//     if ($v = $this->request->getGet('districts')) {
//         $conds[] = 'tender_district = ' . $this->db->escape($v);
//         $filtersApplied = true;
//     }
//     if ($v = $this->request->getGet('package')) {
//         $conds[] = 'gopackageNo = ' . $this->db->escape($v);
//         $filtersApplied = true;
//     }  

//     $data['filtersApplied'] = $filtersApplied;
//     $whereClause = 'WHERE ' . implode(' AND ', $conds);

//     // Only run data queries if GET request is present (with or without filters)
//     if ($hasGetRequest) {

//         // 5) Fetch tender data
//         $data['tender_initiation'] = $this->db->query("
//             SELECT ti.*, 
//                 dv.division_name, 
//                 d.district_name, 
//                 dept.department_name,
//                 s.Sname AS SchemeName, 
//                 go.govt_order_name, go_number, go_date, go_final_amount, go_package_number,
//                 wt.work_type_main, wt.work_type_sub
//             FROM tender_initiation ti
//             LEFT JOIN divisions dv ON dv.division_id = ti.tender_division
//             LEFT JOIN districts d ON d.district_id = ti.tender_district
//             LEFT JOIN departments dept ON dept.department_id = ti.department_id
//             LEFT JOIN scheme s ON s.Sid = ti.SchemeName
//             LEFT JOIN govt_orders go ON go.govt_order_id = ti.tender_govt_id
//             LEFT JOIN work_type wt ON wt.work_type_id = ti.work_type_sub_cat_id
//             $whereClause
//         ")->getResult();

//         // 6) Get districts (filtered if division selected)
//         $districtQuery = 'SELECT district_id, district_name FROM districts';
//         if ($divisionId = $this->request->getGet('divisions')) {
//             $districtQuery .= ' WHERE division_id = ' . $this->db->escape($divisionId);
//         }
//         $districtQuery .= ' ORDER BY district_name ASC';

//         $districts = $this->db->query($districtQuery)->getResult();
        
//         $divisionQuery = "
//     SELECT division_id, division_name 
//     FROM divisions 
//     ORDER BY division_name ASC
// ";

// $division = $this->db->query($divisionQuery)->getResult();


//         // 7) Chart: Tenders count per district
//         $labels = [];
//         $counts = [];
//         $lablesdivision = [];
//         $countdivision = [];

//         foreach ($districts as $district) {
//             $labels[] = $district->district_name;

//             $countQuery = "SELECT COUNT(*) AS cnt FROM tender_initiation 
//                 WHERE " . implode(' AND ', array_merge($conds, ["tender_district = {$district->district_id}"]));

//             $count = $this->db->query($countQuery)->getRow()->cnt;
//             $counts[] = (int) $count;
//         }
        
//         foreach ($division as $divisions) {
//     $lablesdivision[] = $divisions->division_name;

//     $countQuerydivision = "SELECT COUNT(*) AS cnt FROM tender_initiation 
//         WHERE " . implode(' AND ', array_merge($conds, ["tender_division = {$divisions->division_id}"]));

//     $countdiv = $this->db->query($countQuerydivision)->getRow()->cnt;
//     $countdivision[] = (int) $countdiv;
// }


//         $data['jsonDistrictLabels'] = json_encode($labels);
//         $data['jsonDistrictCounts'] = json_encode($counts);
        
//         $data['jsonDivisionLabels'] = json_encode($lablesdivision);
//         $data['jsonDivisionCounts'] = json_encode($countdivision);

//         // 8) Chart: BOQ amount per year per district
//         $yearRows = $this->db
//             ->query("SELECT DISTINCT YEAR(tender_created_at) AS yr FROM tender_initiation $whereClause")
//             ->getResultArray();

//         $amountSeries = [];

//         foreach ($yearRows as $yearRow) {
//             $year = $yearRow['yr'];
//             $series = [];

//             foreach ($districts as $district) {
//                 $amountQuery = "SELECT IFNULL(SUM(tender_boq_amount), 0) AS total
//                     FROM tender_initiation
//                     WHERE " . implode(' AND ', array_merge($conds, [
//                         "tender_district = {$district->district_id}",
//                         "YEAR(tender_created_at) = $year"
//                     ]));

//                 $total = $this->db->query($amountQuery)->getRow()->total;
//                 $series[] = (int) $total;
//             }

//             $amountSeries[] = [
//                 'name' => $year,
//                 'data' => $series,
//             ];
//         }

//         $data['tenderAmountByYearDistrict'] = json_encode($amountSeries);
//     }

//     // 9) Load views
//     echo view('common/header', $data);
//     echo view('reports/tenderAnalytics', $data);
//     echo view('common/footer_r', $data);
// }


// public function tenderAnalytics()
// {
//     if (!session()->get('isLoggedIn')) {
//         return redirect()->to('/');
//     }

//     // Handle AJAX dependent dropdowns
//   if ($this->request->isAJAX() && $this->request->getGet('type')) {
//     $type = $this->request->getGet('type');
//     $parentId = $this->request->getGet('parent_id');

//     $reportModel = new ReportsModel();

//     switch ($type) {
//         case 'tender_ref':
//             return $this->response->setJSON($reportModel->getTenderRefsByPackage($parentId));

//         case 'sub_work_type':
//             return $this->response->setJSON($reportModel->getSubWorkTypesByWorkType($parentId));

//         case 'category':
//             return $this->response->setJSON($reportModel->getCategoriesByServiceType($parentId));

//         case 'package':
//             return $this->response->setJSON($reportModel->getPackagesByGovtOrder($parentId));

//         case 'districts_by_division':
//             if (!$parentId) {
//                 return $this->response->setBody('<option value="">Select District</option>');
//             }

//             $query = $this->db->query(
//                 'SELECT district_id, district_name FROM districts WHERE division_id = ? ORDER BY district_name ASC',
//                 [$parentId]
//             )->getResult();

//             $htmlOptions = '<option value="">Select District</option>';
//             foreach ($query as $row) {
//                 $htmlOptions .= '<option value="' . $row->district_id . '">' . htmlspecialchars($row->district_name) . '</option>';
//             }

//             return $this->response->setBody($htmlOptions);

//         default:
//             return $this->response->setBody('Invalid type');
//     }
// }


//     // Handle clearing filters
//     if ($this->request->getGet('clearFilters')) {
//         return redirect()->to(current_url());
//     }

//     $reportModel = new ReportsModel();

//     // Load dropdown data
//     $data = [
//         'title'               => 'TAHDCO - Tender Analytics',
//         'analytics_menu_open' => 'menu-open',
//         'reports'             => 'active',
//         'tenderAnalytics'     => 'active',
//         'golist'              => $reportModel->fetchData('govt_orders'),
//         'schemes'             => $reportModel->fetchData('scheme', ['ActiveStatus' => 1]),
//         'categories'          => $this->db->query('SELECT DISTINCT work_type_main_id, work_type_main FROM work_type')->getResult(),
//         'departments'         => $reportModel->fetchData('departments'),
//         'divisions'           => $reportModel->fetchData('divisions'),
//         'districts'           => $reportModel->fetchData('districts'),
//         'service_types'       => $reportModel->fetchData('tender_service_type'),
//         'categories_list'     => $reportModel->fetchData('tender_category_type'),
//     ];

//     // Filters
//     $hasGetRequest = count($this->request->getGet()) > 0;
//     $filtersApplied = false;

//     // 2 filter arrays: with alias (for JOIN query) and without alias (for simple counts)
//     $condsAlias = ['1=1'];
//     $condsPlain = ['1=1'];

//     // Define filter mapping once
//     $filterMap = [
//         'govt_orders'       => 'tender_govt_id',
//         'scheme'            => 'SchemeName',
//         'dateFrom'          => 'DATE(tender_created_at)',
//         'dateTo'            => 'DATE(tender_created_at)',
//         'divisions'          => 'tender_division',
//         'districts'          => 'tender_district',
//         'package'           => 'gopackageNo',
//         'tender_ref_no'     => 'tender_ref_number',
//         'departments'       => 'department_id',
//         'work_type'         => 'work_type_main_cat_id',
//         'sub_work_type'     => 'work_type_sub_cat_id',
//         'service_type'      => 'work_Service_type',
//         'category'          => 'work_type_cat',
//         'notification_date' => 'DATE(tender_announcement_date)',
//     ];

//     // Build WHERE conditions
//     foreach ($filterMap as $getKey => $column) {
//         $value = $this->request->getGet($getKey);
//         if ($value !== null && $value !== '') {
//             $condsAlias[] = "ti.$column = " . $this->db->escape($value);
//             $condsPlain[] = "$column = " . $this->db->escape($value);
//             $filtersApplied = true;
//         }
//     }

//     $data['filtersApplied'] = $filtersApplied;
//     $whereClauseAlias = 'WHERE ' . implode(' AND ', $condsAlias);
//     $whereClausePlain = 'WHERE ' . implode(' AND ', $condsPlain);

//     // Main Report Query
//     if ($hasGetRequest) {
//         $data['tender_initiation'] = $this->db->query("
//             SELECT 
//                 ti.*,
//                 dv.division_name, 
//                 d.district_name, 
//                 dept.department_name,
//                 s.Sname AS SchemeName, 
//                 go.govt_order_name, 
//                 go_number, 
//                 go_date, 
//                 go_final_amount, 
//                 go_package_number,
//                 wt_main.work_type_main AS work_type_main_name,
//                 wt_sub.work_type_sub AS work_type_sub_name,
//                 service.service_type_main AS service_type_name,
//                 cat.category_type_main AS category_name
//             FROM tender_initiation ti
//             LEFT JOIN divisions dv ON dv.division_id = ti.tender_division
//             LEFT JOIN districts d ON d.district_id = ti.tender_district
//             LEFT JOIN departments dept ON dept.department_id = ti.department_id
//             LEFT JOIN scheme s ON s.Sid = ti.SchemeName
//             LEFT JOIN govt_orders go ON go.govt_order_id = ti.tender_govt_id
//             LEFT JOIN work_type wt_sub ON wt_sub.work_type_id = ti.work_type_sub_cat_id
//             LEFT JOIN work_type wt_main ON wt_main.work_type_id = ti.work_type_main_cat_id
//             LEFT JOIN tender_service_type service ON service.service_type_main = ti.work_Service_type
//             LEFT JOIN tender_category_type cat ON cat.category_type_main_id = ti.work_type_cat
//             $whereClauseAlias
//         ")->getResult();

//         // District and Division Breakdown
//         $divisionId = $this->request->getGet('division');
//         $districtQuery = 'SELECT district_id, district_name FROM districts';
//         if ($divisionId) {
//             $districtQuery .= ' WHERE division_id = ' . $this->db->escape($divisionId);
//         }
//         $districtQuery .= ' ORDER BY district_name ASC';

//         $districts = $this->db->query($districtQuery)->getResult();
//         $divisions = $this->db->query('SELECT division_id, division_name FROM divisions ORDER BY division_name ASC')->getResult();

//         $districtLabels = [];
//         $districtCounts = [];
//         foreach ($districts as $district) {
//             $districtLabels[] = $district->district_name;
//             $query = "SELECT COUNT(*) AS cnt FROM tender_initiation $whereClausePlain AND tender_district = " . $this->db->escape($district->district_id);
//             $districtCounts[] = (int) $this->db->query($query)->getRow()->cnt;
//         }

//         $divisionLabels = [];
//         $divisionCounts = [];
//         foreach ($divisions as $div) {
//             $divisionLabels[] = $div->division_name;
//             $query = "SELECT COUNT(*) AS cnt FROM tender_initiation $whereClausePlain AND tender_division = " . $this->db->escape($div->division_id);
//             $divisionCounts[] = (int) $this->db->query($query)->getRow()->cnt;
//         }

//         $data['jsonDistrictLabels'] = json_encode($districtLabels);
//         $data['jsonDistrictCounts'] = json_encode($districtCounts);
//         $data['jsonDivisionLabels'] = json_encode($divisionLabels);
//         $data['jsonDivisionCounts'] = json_encode($divisionCounts);

//         // Yearly Tender Amount Chart
//         $years = $this->db->query("SELECT DISTINCT YEAR(tender_created_at) AS yr FROM tender_initiation $whereClausePlain")->getResultArray();
//         $amountSeries = [];
//         foreach ($years as $y) {
//             $year = $y['yr'];
//             $seriesData = [];
//             foreach ($districts as $district) {
//                 $query = "SELECT IFNULL(SUM(tender_boq_amount), 0) AS total FROM tender_initiation $whereClausePlain AND tender_district = " . $this->db->escape($district->district_id) . " AND YEAR(tender_created_at) = $year";
//                 $seriesData[] = (int) $this->db->query($query)->getRow()->total;
//             }
//             $amountSeries[] = ['name' => $year, 'data' => $seriesData];
//         }

//         $data['tenderAmountByYearDistrict'] = json_encode($amountSeries);
//     }

//     // Load views
//     echo view('common/header', $data);
//     echo view('reports/tenderAnalytics', $data);
//     echo view('common/footer_r', $data);
// }


public function tenderAnalytics()
{  
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/');
    }

    // --------------------------------------------------------------------
    // 1️⃣ Handle AJAX dependent dropdowns
    // --------------------------------------------------------------------
    if ($this->request->isAJAX() && $this->request->getGet('type')) {
        $type = $this->request->getGet('type');
        $parentId = $this->request->getGet('parent_id');
        $reportModel = new ReportsModel();

        switch ($type) {
    case 'tender_ref':
    $packageNo = $this->request->getGet('parent_id');
    $govtId = $this->request->getGet('govt_id');

    if (!$packageNo || !$govtId) {
        return $this->response->setJSON([]);
    }

    // No modification to $packageNo
    $query = $this->db->query(
        "SELECT DISTINCT tender_ref_number
         FROM tender_initiation
         WHERE gopackageNo LIKE ?
          AND tender_govt_id = ?
         ORDER BY tender_ref_number ASC",
        [$packageNo . '%', $govtId]
    )->getResult();

    return $this->response->setJSON($query);



    case 'sub_work_type':
        $query = $this->db->query(
            "SELECT work_type_id, work_type_sub FROM work_type WHERE work_type_main_id = ? ORDER BY work_type_sub ASC",
            [$parentId]
        )->getResult();

        return $this->response->setJSON($query);

    case 'package':
        $query = $this->db->query(
            "SELECT go_package_number FROM govt_orders WHERE govt_order_id = ? ORDER BY go_package_number ASC",
            [$parentId]
        )->getResult();

        return $this->response->setJSON($query);

    case 'districts_by_division':
        if (!$parentId) {
            return $this->response->setBody('<option value="">Select District</option>');
        }

        $query = $this->db->query(
            'SELECT district_id, district_name FROM districts WHERE division_id = ? ORDER BY district_name ASC',
            [$parentId]
        )->getResult();

        $htmlOptions = '<option value="">Select District</option>';
        foreach ($query as $row) {
            $htmlOptions .= '<option value="' . $row->district_id . '">' . htmlspecialchars($row->district_name) . '</option>';
        }

        return $this->response->setBody($htmlOptions);

    default:
        return $this->response->setBody('Invalid type');
}

    }

    // --------------------------------------------------------------------
    // 2️⃣ Handle clearing filters
    // --------------------------------------------------------------------
    if ($this->request->getGet('clearFilters')) {
        return redirect()->to(current_url());
    }

    // --------------------------------------------------------------------
    // 3️⃣ Load base dropdown data for the view
    // --------------------------------------------------------------------
    $reportModel = new ReportsModel();
    $data = [
        'title'               => 'TAHDCO - Tender Analytics',
        'analytics_menu_open' => 'menu-open',
        'reports'             => 'active',
        'tenderAnalytics'     => 'active',
        'golist'              => $reportModel->fetchData('govt_orders'),
        'schemes'             => $reportModel->fetchData('scheme', ['ActiveStatus' => 1]),
        'categories'          => $this->db->query('SELECT DISTINCT work_type_main_id, work_type_main FROM work_type')->getResult(),
        'departments'         => $reportModel->fetchData('departments'),
        'divisions'           => $reportModel->fetchData('divisions'),
        'districts'           => $reportModel->fetchData('districts'),
        'service_types' => $reportModel->fetchData('tender_service_type'),
        'categories_list' => $reportModel->fetchData('tender_category_type'),
    ];

    // --------------------------------------------------------------------
    // 4️⃣ Build filter conditions for SQL
    // --------------------------------------------------------------------
    $hasGetRequest = count($this->request->getGet()) > 0;
    $filtersApplied = false;

    // these will become WHERE clauses
    $condsAlias = ['1=1'];
    $condsPlain = ['1=1'];

    /**
     * Filter map:
     * - key = GET param name
     * - value = [column in JOINed query (with ti. if needed), column in plain]
     */
    $filterMap = [
        'govt_orders'       => ['ti.tender_govt_id', 'tender_govt_id'],
        'scheme'            => ['ti.SchemeName', 'SchemeName'],
        'dateFrom'          => ['DATE(ti.tender_created_at)', 'DATE(tender_created_at)'],
        'dateTo'            => ['DATE(ti.tender_created_at)', 'DATE(tender_created_at)'],
        'divisions'         => ['ti.tender_division', 'tender_division'],
        'districts'         => ['ti.tender_district', 'tender_district'],
        'package'           => ['ti.gopackageNo', 'gopackageNo'],
        'tender_ref_number'     => ['ti.tender_ref_number', 'tender_ref_number'],  
        'departments'       => ['ti.department_id', 'department_id'],
        // 'work_type'         => ['ti.work_type_main_cat_id', 'work_type_main_cat_id'],
        // 'sub_work_type'     => ['ti.work_type_sub_cat_id', 'work_type_sub_cat_id'],
        // 'service_type'      => ['ti.work_Service_type', 'work_Service_type'],
        // 'category'          => ['ti.work_type_cat', 'work_type_cat'],
        'service_type' => ['service.service_type_main', 'work_Service_type'],
'category' => ['cat.category_type_main', 'work_type_cat'],
        'work_type_main_cat_id' => ['ti.work_type_main_cat_id', 'work_type_main_cat_id'],
        'work_type_sub_cat_id'  => ['ti.work_type_sub_cat_id', 'work_type_sub_cat_id'],
        'notification_date' => ['DATE(ti.tender_announcement_date)', 'DATE(tender_announcement_date)'],
    ];

//     foreach ($filterMap as $getKey => [$aliasColumn, $plainColumn]) {
//     $value = $this->request->getGet($getKey);
//     if ($value !== null && $value !== '') {
//         if ($getKey === 'dateFrom') {
//             $condsAlias[] = "$aliasColumn >= " . $this->db->escape($value);
//             $condsPlain[] = "$plainColumn >= " . $this->db->escape($value);
//         } elseif ($getKey === 'dateTo') {
//             $condsAlias[] = "$aliasColumn <= " . $this->db->escape($value);
//             $condsPlain[] = "$plainColumn <= " . $this->db->escape($value);
//         } else {
//             $condsAlias[] = "$aliasColumn = " . $this->db->escape($value);
//             $condsPlain[] = "$plainColumn = " . $this->db->escape($value);
//         }
//         $filtersApplied = true;
//     }
// }
foreach ($filterMap as $getKey => [$aliasColumn, $plainColumn]) {
    $value = $this->request->getGet($getKey);
    if ($value !== null && $value !== '') {

        if ($getKey === 'dateFrom') {
            $condsAlias[] = "$aliasColumn >= " . $this->db->escape($value);
            $condsPlain[] = "$plainColumn >= " . $this->db->escape($value);
        } elseif ($getKey === 'dateTo') {
            $condsAlias[] = "$aliasColumn <= " . $this->db->escape($value);
            $condsPlain[] = "$plainColumn <= " . $this->db->escape($value);
        } elseif ($getKey === 'service_type') {
            // translate ID -> Name
            $serviceName = $this->db
                ->query('SELECT service_type_main FROM tender_service_type WHERE service_type_main_id = ?', [$value])
                ->getRow('service_type_main');
            if ($serviceName) {
                $condsAlias[] = "$aliasColumn = " . $this->db->escape($serviceName);
                $condsPlain[] = "$plainColumn = " . $this->db->escape($serviceName);
                $filtersApplied = true;
            }
        } elseif ($getKey === 'category') {
            // translate ID -> Name
            $categoryName = $this->db
                ->query('SELECT category_type_main FROM tender_category_type WHERE category_type_main_id = ?', [$value])
                ->getRow('category_type_main');
            if ($categoryName) {
                $condsAlias[] = "$aliasColumn = " . $this->db->escape($categoryName);
                $condsPlain[] = "$plainColumn = " . $this->db->escape($categoryName);
                $filtersApplied = true;
            }
        } else {
            $condsAlias[] = "$aliasColumn = " . $this->db->escape($value);
            $condsPlain[] = "$plainColumn = " . $this->db->escape($value);
            $filtersApplied = true;
        }
    }
}



    $data['filtersApplied'] = $filtersApplied;
    $whereClauseAlias = 'WHERE ' . implode(' AND ', $condsAlias);
    $whereClausePlain = 'WHERE ' . implode(' AND ', $condsPlain);

    // --------------------------------------------------------------------
    // 5️⃣ Main Report Query
    // --------------------------------------------------------------------
    if ($hasGetRequest) {
        $data['tender_initiation'] = $this->db->query("
            SELECT 
                ti.*,
                dv.division_name, 
                d.district_name, 
                dept.department_name,
                s.Sname AS SchemeName, 
                go.govt_order_name, 
                go_number, 
                go_date, 
                go_final_amount, 
                go_package_number,
                wt_main.work_type_main AS work_type_main_name,
                wt_sub.work_type_sub AS work_type_sub_name,
                service.service_type_main AS service_type_name,
                cat.category_type_main AS category_name
            FROM tender_initiation ti
            LEFT JOIN divisions dv ON dv.division_id = ti.tender_division
            LEFT JOIN districts d ON d.district_id = ti.tender_district
            LEFT JOIN departments dept ON dept.department_id = ti.department_id
            LEFT JOIN scheme s ON s.Sid = ti.SchemeName
            LEFT JOIN govt_orders go ON go.govt_order_id = ti.tender_govt_id
            LEFT JOIN work_type wt_sub ON wt_sub.work_type_id = ti.work_type_sub_cat_id
            LEFT JOIN work_type wt_main ON wt_main.work_type_id = ti.work_type_main_cat_id
            LEFT JOIN tender_service_type service ON service.service_type_main = ti.work_Service_type
LEFT JOIN tender_category_type cat ON cat.category_type_main = ti.work_type_cat

            $whereClauseAlias
        ")->getResult();

        // ----------------------------------------------------------------
        // District and Division Breakdown for charts
        // ----------------------------------------------------------------
        $divisionId = $this->request->getGet('division') ?: $this->request->getGet('divisions');
        $districtQuery = 'SELECT district_id, district_name FROM districts';
        if ($divisionId) {
            $districtQuery .= ' WHERE division_id = ' . $this->db->escape($divisionId);
        }
        $districtQuery .= ' ORDER BY district_name ASC';

        $districts = $this->db->query($districtQuery)->getResult();
        $divisions = $this->db->query('SELECT division_id, division_name FROM divisions ORDER BY division_name ASC')->getResult();

        // Chart Data for District Counts
        $districtLabels = [];
        $districtCounts = [];
        foreach ($districts as $district) {
            $districtLabels[] = $district->district_name;
            $countQuery = "SELECT COUNT(*) AS cnt FROM tender_initiation $whereClausePlain AND tender_district = " . $this->db->escape($district->district_id);
            $districtCounts[] = (int) $this->db->query($countQuery)->getRow()->cnt;
        }

        // Chart Data for Division Counts
        $divisionLabels = [];
        $divisionCounts = [];
        foreach ($divisions as $div) {
            $divisionLabels[] = $div->division_name;
            $countQuery = "SELECT COUNT(*) AS cnt FROM tender_initiation $whereClausePlain AND tender_division = " . $this->db->escape($div->division_id);
            $divisionCounts[] = (int) $this->db->query($countQuery)->getRow()->cnt;
        }

        $data['jsonDistrictLabels'] = json_encode($districtLabels);
        $data['jsonDistrictCounts'] = json_encode($districtCounts);
        $data['jsonDivisionLabels'] = json_encode($divisionLabels);
        $data['jsonDivisionCounts'] = json_encode($divisionCounts);

        // ----------------------------------------------------------------
        // Yearly Tender Amount Chart
        // ----------------------------------------------------------------
        $years = $this->db->query("SELECT DISTINCT YEAR(tender_created_at) AS yr FROM tender_initiation $whereClausePlain")->getResultArray();
        $amountSeries = [];
        foreach ($years as $y) {
            $year = $y['yr'];
            $seriesData = [];
            foreach ($districts as $district) {
                $sumQuery = "SELECT IFNULL(SUM(tender_boq_amount), 0) AS total FROM tender_initiation $whereClausePlain AND tender_district = " . $this->db->escape($district->district_id) . " AND YEAR(tender_created_at) = $year";
                $seriesData[] = (int) $this->db->query($sumQuery)->getRow()->total;
            }
            $amountSeries[] = ['name' => $year, 'data' => $seriesData];
        }
        $data['tenderAmountByYearDistrict'] = json_encode($amountSeries);
    }

    $data['jsonDistrictLabels'] = $data['jsonDistrictLabels'] ?? json_encode([]);
    $data['jsonDistrictCounts'] = $data['jsonDistrictCounts'] ?? json_encode([]);
    $data['jsonDivisionLabels'] = $data['jsonDivisionLabels'] ?? json_encode([]);
    $data['jsonDivisionCounts'] = $data['jsonDivisionCounts'] ?? json_encode([]);
    $data['tenderAmountByYearDistrict'] = $data['tenderAmountByYearDistrict'] ?? json_encode([]);
    $data['tender_initiation'] = $data['tender_initiation'] ?? [];

    // --------------------------------------------------------------------
    // 6️⃣ Load Views
    // --------------------------------------------------------------------
    echo view('common/header', $data);
    echo view('reports/tenderAnalytics', $data);
    echo view('common/footer_r', $data);
}





 // GOVT ORDERS ANALYTICS
    
//      public function goAnalytics()
//     {
//           if (!session()->get('isLoggedIn'))
//         {
//             return redirect()
//                 ->to('/');
//         }
//         // 2) Clear filters
//     if ($this->request->getGet('clearFilters')) {
//         return redirect()->to(current_url());
//     }
//          $reportModel = new ReportsModel();
//          $conditions = array();
//          //fetchData($tbl="",$conditions=array(),$group=array(),$sort=array(),$limit1=array())
//       // $contractors = $reportModel->fetchData('contractors',$conditions,array('contractor_district'),array('contractor_id','DESC'),array(10));
//         $golist = $reportModel->fetchData('govt_orders');
//         $tenders = $reportModel->fetchData('tender_initiation');
//      //   pr($go);
//         $session = session();
//           $data['title'] = 'TAHDCO - Analytics Dashboard';   
//           $data['analytics_menu_open'] = 'menu-open';
          
//         $data['reports'] = 'active';
//           $data['goAnalytics'] = 'active';
		  
//         $data['reportgolist']= $this->db->query("SELECT  d.department_name DepName,ti.tender_boq_amount boq_amount,g.go_revised_amount rev_amt,g.go_date gdate,g.go_amount gamt,g.govt_order_name go_name,g.go_number go_num FROM govt_orders g
//                                                     LEFT JOIN departments d on g.department_id=d.department_id
//                                                     LEFT join tender_initiation ti on g.govt_order_id = ti.tender_govt_id  where d.department_name !=''")->getResult();
//         $data['golist'] = $this->db->query('select * from govt_orders')->getResult();
//         $data['workType'] = $this->db->query('select * from work_type ')->getResult();
//         $data['bidType'] = $this->db->query('select * from bid_type ')->getResult();
//         $data['districts'] = $this->db->query('select * from districts ')->getResult();
//         $data['divisions'] = $this->db->query('select * from divisions ')->getResult();
//         $data['departments'] = $this->db->query('Select * from departments ')->getResult();
//         $data['categories'] = $this->db->query('SELECT distinct(work_type_main_id),work_type_main FROM `work_type`')->getResult();
//         $data['reportgolist']= $this->db->query("SELECT  d.department_name DepName,ti.tender_boq_amount boq_amount,g.go_revised_amount rev_amt,g.go_date gdate,g.go_amount gamt,g.govt_order_name go_name,g.go_number go_num FROM govt_orders g
//                                                     LEFT JOIN departments d on g.department_id=d.department_id
//                                                     LEFT join tender_initiation ti on g.govt_order_id = ti.tender_govt_id  where d.department_name !=''")->getResult();
    
//             $data['tender_initiation'] = $this->db->query('Select * from tender_initiation')->getNumRows();      
//         // $data['goInfo'] = $this->db->query('select * from govt_orders where govt_order_id='.$tenderData['govt_order_id'])->getResultArray();
//         //   $data['departmentInfo'] = $this->db->query('select * from departments where department_id='.$tenderData['department_id'])->getResultArray();
//             $data['golist'] = $golist;  
//              $data['tenders'] = $tenders;  
//              // $data['contractors'] = $contractors;  
//               $districts = $reportModel->fetchData('districts','','',array('district_name','ASC'),'');
//               $districts = $districts['results'];  
//               for($i=0;$i<count($districts);$i++){
//                   $districts[$i]->contractorCount = $this->db->query("select * from contractors where contractor_district=".$districts[$i]->district_id)->getNumRows();
                   
//               }
//             //  $data['districts'] = json_encode($districts); 
//             $donutchartData = array();
//               foreach($districts as $dt){
//                 $lables[] = $dt->district_name;
//                 /* $conditions = [
//                      'contractor_district' => $dt->district_id
//                  ];
//                   $conditions = [
//                      'contractor_community' => 2
//                  ];*/
//                  $conditions = 'go_status IS NOT NULL';
//                   if($this->request->getGet('departments')){
//                   $conditions .= ' AND department_id = '.$this->request->getGet('departments');   
//                  }
                 
//                  if($this->request->getGet('dateFrom')){
//                   $conditions .= ' AND go_date >= '.$this->request->getGet('dateFrom');   
//                  }
                
//                   if($this->request->getGet('dateTo')){
//                   $conditions .= ' OR go_date  <= '.$this->request->getGet('dateTo');   
//                  }
                 
//                   if($this->request->getGet('work_type')){
//                   $conditions .= ' AND work_type_main_cat_id = '.$this->request->getGet('work_type');   
//                  }
//                     if($this->request->getGet('work_type_sub')){
//                   $conditions .= ' AND work_type_sub_cat_id LIKE %'.$this->request->getGet('work_type_sub').'%';   
//                  }
                  
                 
                 
//                  $contractorcnt1 =  $reportModel->fetchData('govt_orders',$conditions);
//                  $contractorcnt[] = round($contractorcnt1['rowCount']);
//                 $datasets['backgroundColor'][] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
//               }
              
            
//              $data['jsonDistricts'] = json_encode($lables);
//              $data['contractorcnt'] = json_encode($contractorcnt);
//              $groupby = array('department_id');
//              $conditions1 = 'go_status = 1';
//               if($this->request->getGet('departments')){
//                   $conditions1 .= ' AND department_id = '.$this->request->getGet('departments');   
//                  }
                 
//                  if($this->request->getGet('dateFrom')){
//                   $conditions1 .= ' AND DATE_FORMAT(go_date, "%Y-%m-%d") >= "'.$this->request->getGet('dateFrom').'"';  
//                  }
                
//                   if($this->request->getGet('dateTo')){
//                   $conditions1 .= ' AND DATE_FORMAT(go_date, "%Y-%m-%d") <= "'.$this->request->getGet('dateTo').'"';  
//                  }
//               /*  if($this->request->getGet('work_type_sub')){
//                     $conditions1 .= ' AND work_type_sub_cat_id LIKE "%'.$this->request->getGet('work_type_sub').'%"';   
//                   }*/
//             // $activeGo =  $reportModel->fetchData('govt_orders',$conditions1,$groupby);
            
//             $activeGo =  $this->db->query("select department_id,MAX(govt_order_id) FROM govt_orders WHERE ".$conditions1." group by department_id")->getNumRows();
//              $activeGocnt =  json_encode($activeGo);
             
             
//               $conditions2 = 'go_status = 0';
//                 if($this->request->getGet('departments')){
//                   $conditions2 .= ' AND department_id = '.$this->request->getGet('departments');   
//                  }
                 
//                  if($this->request->getGet('dateFrom')){
//                   $conditions2 .= ' AND DATE_FORMAT(go_date, "%Y-%m-%d") >= "'.$this->request->getGet('dateFrom').'"';   
//                  }
                
//                   if($this->request->getGet('dateTo')){
//                   $conditions2 .= ' AND DATE_FORMAT(go_date, "%Y-%m-%d") <= "'.$this->request->getGet('dateTo').'"';  
//                  }
//                  /*if($this->request->getGet('work_type_sub')){
//                     $conditions2 .= ' AND work_type_sub_cat_id LIKE "%'.$this->request->getGet('work_type_sub').'%"';   
//                   }*/
//                 // echo "select department_id,MAX(govt_order_id) FROM govt_orders WHERE ".$conditions2." group by department_id";
//              $inactiveGo =   $this->db->query("select department_id,MAX(govt_order_id) FROM govt_orders WHERE ".$conditions2." group by department_id")->getNumRows();
//              $inactiveGocnt =  json_encode($inactiveGo);
             
//              $data['activeGocnt'] = $activeGocnt;
//              $data['inactiveGocnt'] = $inactiveGocnt;
             
//               $departments =  $this->db->query("select department_id,MAX(govt_order_id) FROM govt_orders WHERE ".$conditions1." group by department_id")->getResult();
              
//               $departmenChartData = $departments;
//              // pr($departmenChartData);
//              // echo '<br>';
//               foreach($departmenChartData as $dchart){
//                  // $goamt = $this->db->query("select YEAR(go_date) as Year, SUM(go_final_amount) as finalAmt from govt_orders where department_id = ".$dchart->department_id." GROUP BY YEAR(go_date)")->getResult();
              
//                 $goamt = $this->db->query("select YEAR(go_date) as Year from govt_orders GROUP BY YEAR(go_date)")->getResult();
//               //  pr($goamt);
//                  foreach($goamt as $goamount){
//                  // echo "select YEAR(go_date) as Year, SUM(go_final_amount) as finalAmt from govt_orders where department_id = ".$dchart->department_id." and Year(go_date) = ".$goamt->Year." GROUP BY YEAR(go_date)"; 
//                   $goamt1 = $this->db->query("select YEAR(go_date) as Year, SUM(go_final_amount) as finalAmt from govt_orders where department_id = ".$dchart->department_id." and YEAR(go_date) = ".$goamount->Year." GROUP BY YEAR(go_date)")->getResult();
//                      //if(!empty($goamount->finalAmt)){
//                  // $gmt1[] = round($goamount->finalAmt/1000000);
//                  if(empty($goamt1[0]->finalAmt)){
//                   $famt = 0;
//                  }else{
//                   $famt = round($goamt1[0]->finalAmt);
//                  }
//                   $gmt1[] = $famt;
//                   //   }
//                  }
//               //  pr($goamt);
//                  $chart[] = array(
//                      'name' => getDepartmentNamebyid($dchart->department_id),
//                      'data'=> $gmt1
//                      );
                     
//                      unset($gmt1);
//               }
//               $data['departmentsChart'] = json_encode($chart);
//              //$data['departments'] = $chart;

//               //pr($data['departments']);
//               //die();
//               $grpbyyear = $this->db->query("select YEAR(go_date) as Year,MAX(govt_order_id) from govt_orders GROUP BY YEAR(go_date)")->getResult();
//               foreach($grpbyyear as $gby){
//                   $grpbyyear1[] = round($gby->Year);
//               }
//               $data['yearGrp'] = json_encode($grpbyyear1);
//       //  pr($data['departments']); die();
//               $gocountbydept = $this->db->query("SELECT COUNT(a.govt_order_id) gocount,b.department_name FROM govt_orders a join departments b on a.department_id = b.department_id group by a.department_id
// ")->getResult();
// foreach($gocountbydept as $fff){
//     $chart4[] =  $fff->department_name;
//     $chart3[] =  $fff->gocount;
                     
   
    
// }
//           // echo json_encode($chart4);die();
//              $data['gocntBydepartmentlabels'] = json_encode($chart4);
//               $data['gocntBydepartmentdata'] = json_encode($chart3);
              
//              // work typ chart  
//              $wt =  $this->db->query("SELECT count(a.govt_order_id) gocount1, a.work_type_main_cat_id FROM govt_orders a where a.work_type_main_cat_id is not null group by a.work_type_main_cat_id")->getResult();
             
//              foreach($wt as $wty){
//     $chart5[] =  getworkTypebyid($wty->work_type_main_cat_id);
//     $chart6[] =  $wty->gocount1;
     
// }
//          $data['gocntByworktypelabels'] = json_encode($chart5);
//               $data['gocntByworktypedata'] = json_encode($chart6);
              
//               // sub work type
//              /*  $wt =  $this->db->query("SELECT count(a.govt_order_id) gocount1, a.work_type_sub_cat_id FROM govt_orders a group by a.work_type_sub_cat_id
// ")->getResult();
             
//              foreach($wt as $wty){
//     $chart7[] =  getsubworkTypebyid($wty->work_type_id);
//     $chart8[] =  $wty->gocount1;
     
// }
//          $data['gocntBysubworktypelabels'] = json_encode($chart7);
//               $data['gocntBysubworktypedata'] = json_encode($chart8);*/
              
//             //   pr($data);
//           echo view('common/header',$data);
//         echo view('reports/goAnalytics',$data);
//         echo view('common/footer_r',$data);
//     }
    
// New Function
// public function goAnalytics()
// {
//     // Check session
//     if (!session()->get('isLoggedIn')) {
//         return redirect()->to('/');
//     }

//     // Clear filters
//     if ($this->request->getGet('clearFilters')) {
//         return redirect()->to(current_url());
//     }

//     $reportModel = new ReportsModel();
//     $session = session();
//     $data = [
//         'title' => 'Pixous - Analytics Dashboard',
//         'analytics_menu_open' => 'menu-open',
//         'reports' => 'active',
//         'goAnalytics' => 'active'
//     ];

//     // Load master data
//     $data['workType'] = $this->db->query('SELECT * FROM work_type')->getResult();
//     $data['bidType'] = $this->db->query('SELECT * FROM bid_type')->getResult();
//     $data['districts'] = $this->db->query('SELECT * FROM districts')->getResult();
//     $data['divisions'] = $this->db->query('SELECT * FROM divisions')->getResult();
//     $data['departments'] = $this->db->query('SELECT * FROM departments')->getResult();
//     $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id, work_type_main FROM work_type')->getResult();

//     // GO list with departments and tender amount
//     $data['reportgolist'] = $this->db->query("
//         SELECT d.department_name AS DepName, 
//               ti.tender_boq_amount AS boq_amount, 
//               g.go_revised_amount AS rev_amt, 
//               g.go_date AS gdate, 
//               g.go_amount AS gamt, 
//               g.govt_order_name AS go_name, 
//               g.go_number AS go_num 
//         FROM govt_orders g
//         LEFT JOIN departments d ON g.department_id = d.department_id
//         LEFT JOIN tender_initiation ti ON g.govt_order_id = ti.tender_govt_id  
//         WHERE d.department_name != ''
//     ")->getResult();

//     $data['golist'] = $reportModel->fetchData('govt_orders');
//     $data['tenders'] = $reportModel->fetchData('tender_initiation');
//     $data['tender_initiation'] = $this->db->query('SELECT * FROM tender_initiation')->getNumRows();

//     // Donut chart data (district-wise contractor counts with filters)
//     $districts = $reportModel->fetchData('districts', '', '', ['district_name', 'ASC'], '')['results'];
//     $lables = [];
//     $contractorcnt = [];
//     $datasets = ['backgroundColor' => []];

//     foreach ($districts as $district) {
//         $lables[] = $district->district_name;
//         $this->db->query("SELECT * FROM contractors WHERE contractor_district = ?", [$district->district_id]);
//         $district->contractorCount = $this->db->affectedRows();

//         // Dynamic filter conditions
//         $conditions = 'go_status IS NOT NULL';

//         if ($deptId = $this->request->getGet('departments')) {
//             $conditions .= ' AND department_id = ' . (int)$deptId;
//         }
//         if ($dateFrom = $this->request->getGet('dateFrom')) {
//             $conditions .= ' AND go_date >= "' . $dateFrom . '"';
//         }
//         if ($dateTo = $this->request->getGet('dateTo')) {
//             $conditions .= ' AND go_date <= "' . $dateTo . '"';
//         }
//         if ($workType = $this->request->getGet('work_type')) {
//             $conditions .= ' AND work_type_main_cat_id = ' . (int)$workType;
//         }
//         if ($subType = $this->request->getGet('work_type_sub')) {
//             $conditions .= ' AND work_type_sub_cat_id LIKE "%' . $subType . '%"';
//         }

//         $countData = $reportModel->fetchData('govt_orders', $conditions);
//         $contractorcnt[] = round($countData['rowCount']);
//         $datasets['backgroundColor'][] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
//     }

//     $data['jsonDistricts'] = json_encode($lables);
//     $data['contractorcnt'] = json_encode($contractorcnt);

//     // Active and inactive GO counts
//     $conditions1 = 'go_status = 1';
//     $conditions2 = 'go_status = 0';

//     foreach (['departments' => 'department_id', 'dateFrom' => 'go_date >=', 'dateTo' => 'go_date <='] as $key => $clause) {
//         $value = $this->request->getGet($key);
//         if ($value) {
//             $op = strpos($clause, '>=') !== false ? '>=' : (strpos($clause, '<=') !== false ? '<=' : '=');
//             $field = trim(str_replace([$op, ' '], '', $clause));
//             $conditions1 .= " AND $field $op \"$value\"";
//             $conditions2 .= " AND $field $op \"$value\"";
//         }
//     }

//     $data['activeGocnt'] = json_encode($this->db->query("SELECT department_id FROM govt_orders WHERE $conditions1 GROUP BY department_id")->getNumRows());
//     $data['inactiveGocnt'] = json_encode($this->db->query("SELECT department_id FROM govt_orders WHERE $conditions2 GROUP BY department_id")->getNumRows());

//     // Department-wise yearly GO final amount chart
//     $chart = [];
//     $years = $this->db->query("SELECT DISTINCT YEAR(go_date) AS Year FROM govt_orders")->getResult();
//     $grpbyyear1 = [];

//     foreach ($years as $yearObj) {
//         $grpbyyear1[] = $yearObj->Year;
//     }

//     $departmentsData = $this->db->query("SELECT DISTINCT department_id FROM govt_orders WHERE $conditions1")->getResult();

//     foreach ($departmentsData as $dept) {
//         $yearlyAmt = [];
//         foreach ($grpbyyear1 as $yr) {
//             $res = $this->db->query("
//                 SELECT SUM(go_final_amount) AS finalAmt 
//                 FROM govt_orders 
//                 WHERE department_id = {$dept->department_id} AND YEAR(go_date) = {$yr}
//             ")->getResult();

//             $finalAmt = !empty($res[0]->finalAmt) ? round($res[0]->finalAmt) : 0;
//             $yearlyAmt[] = $finalAmt;
//         }

//         $chart[] = [
//             'name' => getDepartmentNamebyid($dept->department_id),
//             'data' => $yearlyAmt
//         ];
//     }

//     $data['departmentsChart'] = json_encode($chart);
//     $data['yearGrp'] = json_encode($grpbyyear1);

//     // GO count by department
//     $gocountbydept = $this->db->query("
//         SELECT COUNT(a.govt_order_id) AS gocount, b.department_name 
//         FROM govt_orders a 
//         JOIN departments b ON a.department_id = b.department_id 
//         GROUP BY a.department_id
//     ")->getResult();

//     $chart3 = $chart4 = [];
//     foreach ($gocountbydept as $row) {
//         $chart4[] = $row->department_name;
//         $chart3[] = $row->gocount;
//     }

//     $data['gocntBydepartmentlabels'] = json_encode($chart4);
//     $data['gocntBydepartmentdata'] = json_encode($chart3);

//     // GO count by work type
//     $wtData = $this->db->query("
//         SELECT COUNT(govt_order_id) AS gocount1, work_type_main_cat_id 
//         FROM govt_orders 
//         WHERE work_type_main_cat_id IS NOT NULL 
//         GROUP BY work_type_main_cat_id
//     ")->getResult();

//     $chart5 = $chart6 = [];
//     foreach ($wtData as $wt) {
//         $chart5[] = getworkTypebyid($wt->work_type_main_cat_id);
//         $chart6[] = $wt->gocount1;
//     }

// // Sample logic to build chart data
// $chart5 = ['Construction', 'Repair', 'Maintenance'];  // make sure these are from actual DB
// $chart6 = [30, 50, 20];

// // Debug here to confirm
// // echo '<pre>';
// // print_r($chart5);
// // print_r($chart6);
// // exit; // stop execution to just check output

//     $data['gocntByworktypelabels'] = json_encode($chart5);
//     $data['gocntByworktypedata'] = json_encode($chart6);

//     // Load views
//     echo view('common/header', $data);
//     echo view('reports/goAnalytics', $data);
//     echo view('common/footer_r', $data);
// }


// Filter Updated
// public function goAnalytics()
// {
//     // Check user session
//     if (!session()->get('isLoggedIn')) {
//         return redirect()->to('/');
//     }

//     // Clear filters redirect (put this first)
//     if ($this->request->getGet('clearFilters')) {
//         return redirect()->to(current_url());
//     }

//     // Get filters safely
//     $department = $this->request->getGet('departments');
//     $dateFrom = $this->request->getGet('dateFrom');
//     $dateTo = $this->request->getGet('dateTo');
//     $workType = $this->request->getGet('work_type'); // added to apply filter

//     $filterColumns = [
//         'departments' => 'g.department_id',
//         'divisions' => 'g.division_id',
//         'districts' => 'g.district_id',
//         'work_type' => 'g.work_type_main_cat_id',
//         'work_type_sub' => 'g.work_type_sub_cat_id',
//     ];

//     // Load master data for dropdowns
//     $data = [
//         'title' => 'Pixous - Analytics Dashboard',
//         'analytics_menu_open' => 'menu-open',
//         'reports' => 'active',
//         'goAnalytics' => 'active',
//         'departments' => $department,
//         'dateFrom' => $dateFrom,
//         'dateTo' => $dateTo,
//         'work_type' => $workType,
//         'workType' => $this->db->table('work_type')->get()->getResult(),
//         'bidType' => $this->db->table('bid_type')->get()->getResult(),
//         'districts' => $this->db->table('districts')->get()->getResult(),
//         'divisions' => $this->db->table('divisions')->get()->getResult(),
//         'departmentsList' => $this->db->table('departments')->get()->getResult(),
//         'categories' => $this->db->query('SELECT DISTINCT work_type_main_id, work_type_main FROM work_type')->getResult(),
//         'govtorders' => $this->db->table('govt_orders')->get()->getResult(),
//     ];

//     // Prepare base query builder for govt_orders with alias 'g'
//     $builder = $this->db->table('govt_orders g');

//     // Apply filters dynamically
//     foreach ($filterColumns as $getKey => $columnName) {
//         $val = $this->request->getGet($getKey);
//         if (!empty($val)) {
//             if ($getKey == 'work_type_sub') {
//                 $builder->like($columnName, $val);
//             } else {
//                 $builder->where($columnName, $val);
//             }
//         }
//     }

//     // Date filters
//     if (!empty($dateFrom)) {
//         $builder->where('g.go_date >=', $dateFrom);
//     }
//     if (!empty($dateTo)) {
//         $builder->where('g.go_date <=', $dateTo);
//     }

//     // Select needed fields and joins
//     $builder->select('d.department_name AS DepName, 
//                       ti.tender_boq_amount AS boq_amount, 
//                       g.go_revised_amount AS rev_amt, 
//                       g.go_date AS gdate, 
//                       g.go_amount AS gamt, 
//                       g.govt_order_name AS go_name, 
//                       g.go_number AS go_num');

//     $builder->join('departments d', 'g.department_id = d.department_id', 'left');
//     $builder->join('tender_initiation ti', 'g.govt_order_id = ti.tender_govt_id', 'left');

//     // Final filtered result
//     $data['reportgolist'] = $builder->get()->getResult();

//     $reportModel = new ReportsModel();

//     // Base counts if you need them
//     $data['golist'] = $reportModel->fetchData('govt_orders');
//     $data['tenders'] = $reportModel->fetchData('tender_initiation');
//     $data['tender_initiation'] = $this->db->table('tender_initiation')->countAllResults();

//     // --- Prepare GO Count by Department with filters ---
//     $deptBuilder = $this->db->table('govt_orders g')
//         ->select('d.department_name, COUNT(g.govt_order_id) AS gocount')
//         ->join('departments d', 'g.department_id = d.department_id')
//         ->groupBy('g.department_id');

//     // Apply same filters for department count
//     foreach ($filterColumns as $getKey => $columnName) {
//         $val = $this->request->getGet($getKey);
//         if (!empty($val)) {
//             if ($getKey == 'work_type_sub') {
//                 $deptBuilder->like($columnName, $val);
//             } else {
//                 $deptBuilder->where($columnName, $val);
//             }
//         }
//     }
//     if (!empty($dateFrom)) {
//         $deptBuilder->where('g.go_date >=', $dateFrom);
//     }
//     if (!empty($dateTo)) {
//         $deptBuilder->where('g.go_date <=', $dateTo);
//     }

//     $gocountbydept = $deptBuilder->get()->getResult();

//     $chart4 = [];
//     $chart3 = [];
//     foreach ($gocountbydept as $row) {
//         $chart4[] = $row->department_name;
//         $chart3[] = (int)$row->gocount;
//     }

//     $data['gocntBydepartmentlabels'] = json_encode($chart4);
//     $data['gocntBydepartmentdata'] = json_encode($chart3);

//     // --- Prepare GO Count by Work Type with filters ---
//     $wtBuilder = $this->db->table('govt_orders g')
//         ->select('work_type_main_cat_id, COUNT(govt_order_id) AS gocount1')
//         ->where('work_type_main_cat_id IS NOT NULL')
//         ->groupBy('work_type_main_cat_id');

//     // Apply filters for work_type count too
//     foreach ($filterColumns as $getKey => $columnName) {
//         $val = $this->request->getGet($getKey);
//         if (!empty($val)) {
//             if ($getKey == 'work_type_sub') {
//                 $wtBuilder->like($columnName, $val);
//             } else {
//                 $wtBuilder->where($columnName, $val);
//             }
//         }
//     }
//     if (!empty($dateFrom)) {
//         $wtBuilder->where('g.go_date >=', $dateFrom);
//     }
//     if (!empty($dateTo)) {
//         $wtBuilder->where('g.go_date <=', $dateTo);
//     }

//     $wtData = $wtBuilder->get()->getResult();

//     // Prepare labels and data
//     $chart5 = [];
//     $chart6 = [];

//     foreach ($wtData as $wt) {
//         $chart5[] = getworkTypebyid($wt->work_type_main_cat_id);  // your helper function
//         $chart6[] = (int)$wt->gocount1;
//     }

//     $data['gocntByworktypelabels'] = json_encode($chart5);
//     $data['gocntByworktypedata'] = json_encode($chart6);

//     // Load views with data
//     echo view('common/header', $data);
//     echo view('reports/goAnalytics', $data);
//     echo view('common/footer_r', $data);
// }

// public function goAnalytics()
// {
//     if (!session()->get('isLoggedIn')) {
//         return redirect()->to('/');
//     }

//     if ($this->request->getGet('clearFilters')) {
//         return redirect()->to(current_url());
//     }

//     // --- Filter Definitions ---
//     $filterColumns = [
//         'departments'        => 'g.department_id',
//         'divisions'          => 'g.division_id',
//         'districts'          => 'g.district_id',
//         'work_type'          => 'g.work_type_main_cat_id',
//         'work_type_sub'      => 'g.work_type_sub_cat_id',
//         'govt_orders'        => 'g.govt_order_id',
//         'min_amount'         => 'g.go_amount >=',
//         'max_amount'         => 'g.go_amount <=',
//         'notification_date'  => 'g.tender_announcement_date',
//         'dateFrom'           => 'g.go_date >=',
//         'dateTo'             => 'g.go_date <=',
//     ];

//     $filters = [];
//     foreach (array_keys($filterColumns) as $key) {
//         $filters[$key] = $this->request->getGet($key);
//     }

//     // --- Static Data Setup ---
//     $data = [
//         'title'               => 'TAHDCO - Analytics Dashboard',
//         'analytics_menu_open' => 'menu-open',
//         'reports'             => 'active',
//         'goAnalytics'         => 'active',
//         'departments'         => $filters['departments'],
//         'dateFrom'            => $filters['dateFrom'],
//         'dateTo'              => $filters['dateTo'],
//         'work_type'           => $filters['work_type'],
//         'workType'            => $this->db->table('work_type')->get()->getResult(),
//         'bidType'             => $this->db->table('bid_type')->get()->getResult(),
//         'districts'           => $this->db->table('districts')->get()->getResult(),
//         'divisions'           => $this->db->table('divisions')->get()->getResult(),
//         'departmentsList'     => $this->db->table('departments')->get()->getResult(),
//         'categories'          => $this->db->query('SELECT DISTINCT work_type_main_id, work_type_main FROM work_type')->getResult(),
//         'govtorders'          => $this->db->table('govt_orders')->get()->getResult(),
//     ];

//     // --- Main Query: Govt Orders with Filters ---
//     $builder = $this->db->table('govt_orders g')
//         ->select('g.*, d.department_name, ti.tender_boq_amount')
//         ->join('departments d', 'g.department_id = d.department_id', 'left'); 

//     foreach ($filterColumns as $key => $column) {
//         $val = $filters[$key];
//         if (!empty($val)) {
//             if (strpos($column, '>=') !== false) {
//     $builder->where(str_replace(' >=', '', $column), $val);
// } elseif (strpos($column, '<=') !== false) {
//     $builder->where(str_replace(' <=', '', $column), $val);
// }
//  elseif ($key === 'work_type_sub') {
//                 $builder->like($column, $val);
//             } else {
//                 $builder->where($column, $val);
//             }
//         }
//     }
// //     echo $builder->getCompiledSelect();
// // exit;

//     $data['reportgolist'] = $builder->get()->getResult() ?? [];
//     $data['goorders'] = $data['reportgolist']; // For frontend table

//     // --- Summary Data ---
//     $reportModel = new ReportsModel();
//     $data['golist'] = $reportModel->fetchData('govt_orders');
//     $data['tenders'] = $reportModel->fetchData('tender_initiation');
//     $data['tender_initiation'] = $this->db->table('tender_initiation')->countAllResults();

//     // --- GO Count by Department ---
//     $deptBuilder = $this->db->table('govt_orders g')
//         ->select('d.department_name, COUNT(g.govt_order_id) AS gocount')
//         ->join('departments d', 'g.department_id = d.department_id')
//         ->groupBy('g.department_id');

//     foreach ($filterColumns as $key => $column) {
//         $val = $filters[$key];
//         if (!empty($val)) {
//             $key === 'work_type_sub' ? $deptBuilder->like($column, $val) : $deptBuilder->where($column, $val);
//         }
//     }

//     $deptResult = $deptBuilder->get()->getResult() ?? [];
//     $data['gocntBydepartmentlabels'] = json_encode(array_column($deptResult, 'department_name'));
//     $data['gocntBydepartmentdata']   = json_encode(array_map(fn($row) => (int)$row->gocount, $deptResult));

//     // --- GO Count by Work Type ---
//     $wtBuilder = $this->db->table('govt_orders g')
//         ->select('g.work_type_main_cat_id, COUNT(g.govt_order_id) AS gocount1')
//         ->where('g.work_type_main_cat_id IS NOT NULL')
//         ->groupBy('g.work_type_main_cat_id');

//     foreach ($filterColumns as $key => $column) {
//         $val = $filters[$key];
//         if (!empty($val)) {
//             $key === 'work_type_sub' ? $wtBuilder->like($column, $val) : $wtBuilder->where($column, $val);
//         }
//     }

//     $wtResult = $wtBuilder->get()->getResult() ?? [];
//     $wtLabels = [];
//     $wtCounts = [];

//     foreach ($wtResult as $row) {
//         $wtLabels[] = getworkTypebyid($row->work_type_main_cat_id); // ⚠️ Ensure helper exists
//         $wtCounts[] = (int)$row->gocount1;
//     }

//     $data['gocntByworktypelabels'] = json_encode($wtLabels);
//     $data['gocntByworktypedata']   = json_encode($wtCounts);

//     // --- Views ---
//     echo view('common/header', $data);
//     echo view('reports/goAnalytics', $data);
//     echo view('common/footer_r', $data);
// }
 
public function goAnalytics()
{
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/');
    }

    if ($this->request->getGet('clearFilters')) {
        return redirect()->to(current_url());
    }

    $reportModel = new ReportsModel();

    // Check if the user clicked "Get" (i.e., if any GET parameter exists)
    $hasGetRequest = count($this->request->getGet()) > 0;

    // Filter mapping
    $filterColumns = [
        'departments'        => 'g.department_id',
        'divisions'          => 'g.division_id',
        'districts'          => 'g.district_id',
        'work_type'          => 'g.work_type_main_cat_id',
        'work_type_sub'      => 'g.work_type_sub_cat_id',
        'govt_orders'        => 'g.govt_order_id',
        // 'notification_date'  => 'g.tender_announcement_date',
    ];

    $commonConditions = "WHERE 1=1";

    foreach ($filterColumns as $key => $column) {
        $val = $this->request->getGet($key);
        if ($val !== null && $val !== '') {
            $commonConditions .= " AND $column = " . $this->db->escape($val);
        }
    }

    // Date range filter
    $dateFrom = $this->request->getGet('dateFrom');
    $dateTo   = $this->request->getGet('dateTo');
    $notification_date = $this->request->getGet('notification_date');
    if (!empty($dateFrom)) {
        $commonConditions .= " AND g.go_date >= " . $this->db->escape($dateFrom);
    }

    if (!empty($dateTo)) {
        $commonConditions .= " AND g.go_date <= " . $this->db->escape($dateTo);
    }
    
    if (!empty($notification_date)) {
    $commonConditions .= " AND g.tender_announcement_date BETWEEN " .
        $this->db->escape($notification_date . ' 00:00:00') . " AND " .
        $this->db->escape($notification_date . ' 23:59:59');
}



    // Amount filter
    $minAmount = $this->request->getGet('min_amount');
    $maxAmount = $this->request->getGet('max_amount');

    if (!empty($minAmount)) {
        $commonConditions .= " AND g.go_final_amount >= " . $this->db->escape($minAmount);
    }

    if (!empty($maxAmount)) {
        $commonConditions .= " AND g.go_final_amount <= " . $this->db->escape($maxAmount);
    }
    
    $package = $this->request->getGet('package'); // Assuming it's coming from the request
    $packageConditions = !empty($package) ? ' AND gp.package = ' . $this->db->escape($package) : '';

    // --- Static Data ---
    $data = [
        'title'               => 'Pixous - Analytics Dashboard',
        'analytics_menu_open' => 'menu-open',
        'reports'             => 'active',
        'goAnalytics'         => 'active',
        'departments'         => $this->request->getGet('departments'),
        'dateFrom'            => $dateFrom,
        'dateTo'              => $dateTo,
        'work_type'           => $this->request->getGet('work_type'),
        'workType'            => $this->db->table('work_type')->get()->getResult(),
        'bidType'             => $this->db->table('bid_type')->get()->getResult(),
        'districts'           => $this->db->table('districts')->get()->getResult(),
        'divisions'           => $this->db->table('divisions')->get()->getResult(),
        'departmentsList'     => $this->db->table('departments')->get()->getResult(),
        'categories'          => $this->db->query('SELECT DISTINCT work_type_main_id, work_type_main FROM work_type')->getResult(),
        'govtorders'          => [],
        'hasGetRequest'       => $hasGetRequest,
    ];
    
$goOrders = [];
if ($hasGetRequest) {
    // --- Main Data Fetch ---
    $query = "
    SELECT g.*, d.department_name, gp.package, gp.work
    FROM govt_orders g 
    LEFT JOIN goverment_order_package_works gp ON g.govt_order_id = gp.govt_order_id AND gp.deleted_at IS NULL
    LEFT JOIN departments d ON g.department_id = d.department_id 
    $commonConditions $packageConditions
";
$goOrders = $this->db->query($query)->getResult();
}
$data['goorders'] = $goOrders;
// Only show charts if GET clicked
    if ($hasGetRequest) {
    // Summary Data
    $data['tenders'] = $reportModel->fetchData('tender_initiation');
    $data['tender_initiation'] = $this->db->table('tender_initiation')->countAllResults();

    // Department-wise GO Count Chart
    $chartQuery = "
        SELECT d.department_name, COUNT(g.govt_order_id) AS gocount 
        FROM govt_orders g
        JOIN departments d ON g.department_id = d.department_id 
        $commonConditions 
        GROUP BY g.department_id
    ";

    $deptResult = $this->db->query($chartQuery)->getResult();

    $data['gocntBydepartmentlabels'] = json_encode(array_column($deptResult, 'department_name'));
    $data['gocntBydepartmentdata']   = json_encode(array_map(fn($row) => (int)$row->gocount, $deptResult));
}
    $data['gocntBydepartmentlabels'] = $data['gocntBydepartmentlabels'] ?? json_encode([]);
    $data['gocntBydepartmentdata']   = $data['gocntBydepartmentdata'] ?? json_encode([]);
    // Views
    echo view('common/header', $data);
    echo view('reports/goAnalytics', $data);
    echo view('common/footer_r', $data);
}



// Optimized code
// public function goAnalytics()
// {
//     if (!session()->get('isLoggedIn')) {
//         return redirect()->to('/');
//     }

//     if ($this->request->getGet('clearFilters')) {
//         return redirect()->to(current_url());
//     }

//     // --- Filters from GET ---
//     $filters = [
//         'departments' => $this->request->getGet('departments'),
//         'dateFrom'    => $this->request->getGet('dateFrom'),
//         'dateTo'      => $this->request->getGet('dateTo'),
//         'min_amount'  => $this->request->getGet('min_amount'),
//         'max_amount'  => $this->request->getGet('max_amount'),
//     ];

//     // --- Build GO Orders Query ---
//     $builder = $this->db->table('govt_orders g')
//         ->select('g.*, d.department_name')
//         ->join('departments d', 'g.department_id = d.department_id', 'left');

//     if (!empty($filters['departments'])) {
//         $builder->where('g.department_id', $filters['departments']);
//     }

//     if (!empty($filters['dateFrom'])) {
//         $builder->where('g.go_date >=', $filters['dateFrom']);
//     }

//     if (!empty($filters['dateTo'])) {
//         $builder->where('g.go_date <=', $filters['dateTo']);
//     }

//     if (!empty($filters['min_amount']) && empty($filters['max_amount'])) {
//         $builder->where('g.go_amount >=', $filters['min_amount']);
//     } elseif (empty($filters['min_amount']) && !empty($filters['max_amount'])) {
//         $builder->where('g.go_amount <=', $filters['max_amount']);
//     } elseif (!empty($filters['min_amount']) && !empty($filters['max_amount'])) {
//         $builder->where('g.go_amount >=', $filters['min_amount']);
//         $builder->where('g.go_amount <=', $filters['max_amount']);
//     }

//     $data['goorders'] = $builder->get()->getResult();

//     // --- Chart Data (GO Count by Department) ---
//     $chartBuilder = $this->db->table('govt_orders g')
//         ->select('d.department_name AS label, COUNT(g.govt_order_id) AS count')
//         ->join('departments d', 'g.department_id = d.department_id')
//         ->groupBy('g.department_id');

//     if (!empty($filters['dateFrom'])) {
//         $chartBuilder->where('g.go_date >=', $filters['dateFrom']);
//     }

//     if (!empty($filters['dateTo'])) {
//         $chartBuilder->where('g.go_date <=', $filters['dateTo']);
//     }

//     if (!empty($filters['min_amount']) && empty($filters['max_amount'])) {
//         $chartBuilder->where('g.go_amount >=', $filters['min_amount']);
//     } elseif (empty($filters['min_amount']) && !empty($filters['max_amount'])) {
//         $chartBuilder->where('g.go_amount <=', $filters['max_amount']);
//     } elseif (!empty($filters['min_amount']) && !empty($filters['max_amount'])) {
//         $chartBuilder->where('g.go_amount >=', $filters['min_amount']);
//         $chartBuilder->where('g.go_amount <=', $filters['max_amount']);
//     }

//     $chartData = $chartBuilder->get()->getResult();

//     $chartLabels = [];
//     $chartCounts = [];

//     foreach ($chartData as $row) {
//         $chartLabels[] = $row->label;
//         $chartCounts[] = (int)$row->count;
//     }

//     // --- View Data ---
//     $data = [
//         'title'       => 'GO Analytics',
//         'goorders'    => $goorders,
//         'departments' => $this->db->table('departments')->get()->getResult(),
//         'selected_dept' => $filters['departments'],
//         'dateFrom'    => $filters['dateFrom'],
//         'dateTo'      => $filters['dateTo'],
//         'min_amount'  => $filters['min_amount'],
//         'max_amount'  => $filters['max_amount'],
//         'gocntBydepartmentlabels' => json_encode($chartLabels),
//         'gocntBydepartmentdata'   => json_encode($chartCounts),
//     ];

//     // --- Load Views ---
//     echo view('common/header', $data);
//     echo view('reports/goAnalytics', $data);
//     echo view('common/footer_r');
// }


// public function goAnalytics()
// {
//     // Redirect to login if user not logged in
//     if (!session()->get('isLoggedIn')) {
//         return redirect()->to('/');
//     }

//     // Clear filters
//     if ($this->request->getGet('clearFilters')) {
//         return redirect()->to(current_url());
//     }

//     $reportModel = new ReportsModel();

//     // View page data
//     $data = [
//         'title' => 'Pixous - Analytics Dashboard',
//         'analytics_menu_open' => 'menu-open',
//         'reports' => 'active',
//         'goAnalytics' => 'active'
//     ];

//     // Load master data
//     $data['workType'] = $this->db->query('SELECT * FROM work_type')->getResult();
//     $data['bidType'] = $this->db->query('SELECT * FROM bid_type')->getResult();
//     $data['districts'] = $this->db->query('SELECT * FROM districts')->getResult();
//     $data['divisions'] = $this->db->query('SELECT * FROM divisions')->getResult();
//     $data['departments'] = $this->db->query('SELECT * FROM departments')->getResult();

//     // ------------------- Filter Logic -------------------
//     $conditions = ['go_status IS NOT NULL'];

//     if ($deptId = $this->request->getGet('departments')) {
//         $conditions[] = 'department_id = ' . (int)$deptId;
//     }

//     if ($dateFrom = $this->request->getGet('dateFrom')) {
//         $conditions[] = 'go_date >= "' . $dateFrom . '"';
//     }

//     if ($dateTo = $this->request->getGet('dateTo')) {
//         $conditions[] = 'go_date <= "' . $dateTo . '"';
//     }

//     if ($workType = $this->request->getGet('work_type')) {
//         $conditions[] = 'work_type_main_cat_id = ' . (int)$workType;
//     }

//     if ($subType = $this->request->getGet('work_type_sub')) {
//         $conditions[] = 'work_type_sub_cat_id LIKE "%' . $subType . '%"';
//     }

//     $whereCondition = implode(' AND ', $conditions);

//     // ------------------- Donut Chart (District-wise Contractor Count) -------------------
//     $districts = $reportModel->fetchData('districts', '', '', ['district_name', 'ASC'], '')['results'];
//     $labels = [];
//     $contractorCnt = [];
//     $backgroundColors = [];

//     foreach ($districts as $district) {
//         $labels[] = $district->district_name;

//         $result = $this->db->query("SELECT COUNT(*) as cnt FROM contractors WHERE contractor_district = ?", [$district->district_id])->getRow();
//         $contractorCnt[] = $result->cnt;

//         // Generate random color
//         $backgroundColors[] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
//     }

//     $data['jsonDistricts'] = json_encode($labels);
//     $data['contractorcnt'] = json_encode($contractorCnt);
//     $data['districtColors'] = json_encode($backgroundColors);

//     // ------------------- Department-wise GO Final Amount (Yearly) -------------------
//     $years = $this->db->query("SELECT DISTINCT YEAR(go_date) AS Year FROM govt_orders")->getResult();
//     $yearGrp = array_map(fn($y) => $y->Year, $years);

//     $departmentsData = $this->db->query("SELECT DISTINCT department_id FROM govt_orders WHERE $whereCondition")->getResult();
//     $departmentsChart = [];

//     foreach ($departmentsData as $dept) {
//         $yearlyAmt = [];
//         foreach ($yearGrp as $yr) {
//             $res = $this->db->query("
//                 SELECT SUM(go_final_amount) AS finalAmt 
//                 FROM govt_orders 
//                 WHERE department_id = ? AND YEAR(go_date) = ?
//             ", [$dept->department_id, $yr])->getRow();

//             $yearlyAmt[] = $res->finalAmt ? round($res->finalAmt) : 0;
//         }

//         $departmentsChart[] = [
//             'name' => getDepartmentNamebyid($dept->department_id),
//             'data' => $yearlyAmt
//         ];
//     }

//     $data['departmentsChart'] = json_encode($departmentsChart);
//     $data['yearGrp'] = json_encode($yearGrp);

//     // ------------------- GO Count by Department -------------------
//     $gocountByDept = $this->db->query("
//         SELECT COUNT(a.govt_order_id) AS gocount, b.department_name 
//         FROM govt_orders a 
//         JOIN departments b ON a.department_id = b.department_id 
//         GROUP BY a.department_id
//     ")->getResult();

//     $deptLabels = array_column($gocountByDept, 'department_name');
//     $deptData = array_column($gocountByDept, 'gocount');

//     $data['gocntBydepartmentlabels'] = json_encode($deptLabels);
//     $data['gocntBydepartmentdata'] = json_encode($deptData);

//     // ------------------- GO Count by Work Type -------------------
//     $wtData = $this->db->query("
//         SELECT COUNT(govt_order_id) AS gocount1, work_type_main_cat_id 
//         FROM govt_orders 
//         WHERE work_type_main_cat_id IS NOT NULL 
//         GROUP BY work_type_main_cat_id
//     ")->getResult();

//     $workTypeLabels = [];
//     $workTypeData = [];

//     foreach ($wtData as $wt) {
//         $workTypeLabels[] = getworkTypebyid($wt->work_type_main_cat_id);
//         $workTypeData[] = $wt->gocount1;
//     }

//     $data['gocntByworktypelabels'] = json_encode($workTypeLabels);
//     $data['gocntByworktypedata'] = json_encode($workTypeData);

//     // ------------------- Load Views -------------------
//     echo view('common/header', $data);
//     echo view('reports/goAnalytics', $data);
//     echo view('common/footer_r', $data);
// }

    
     public function analyticsAjax()
    {
          if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
         $reportModel = new ReportsModel();
         $conditions = array();
         //fetchData($tbl="",$conditions=array(),$group=array(),$sort=array(),$limit1=array())
        $contractors = $reportModel->fetchData('contractors',$conditions,array('contractor_district'),array('contractor_id','DESC'),array(10));
        $golist = $reportModel->fetchData('govt_orders');
        $tenders = $reportModel->fetchData('tender_initiation');
     //   pr($go);
        $session = session();
       
               $districts = $reportModel->fetchData('districts');
               $districts = $districts['results'];  
               for($i=0;$i<count($districts);$i++){
                   $districts[$i]->contractorCount = $this->db->query("select * from contractors where contractor_district=".$districts[$i]->district_id)->getNumRows();
                   
               }
            //  $data['districts'] = json_encode($districts); 
            $donutchartData = array();
              foreach($districts as $dt){
                $lables[] = $dt->district_name;
                /* $conditions = [
                     'contractor_district' => $dt->district_id
                 ];
                  $conditions = [
                     'contractor_community' => 2
                 ];*/
                 $conditions = 'contractor_district = '.$dt->district_id;
                 if($this->request->getGet('contractor_category')){
                  $conditions .= ' AND contractor_category = '.$this->request->getGet('contractor_category');   
                 }
                 
                 $contractorcnt1 =  $reportModel->fetchData('contractors',$conditions);
                 $contractorcnt[] = round($contractorcnt1['rowCount']);
                $datasets['backgroundColor'][] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
              }
              $donutchartData = array(
                  'labels' => [$lables],
                  'datasets' => [$datasets]
                  );
                  
            // $data['donutchartData'] = json_encode($donutchartData);
            
             $data['jsonDistricts'] = $lables;
             $data['contractorcnt'] = $contractorcnt;
            
        
           
       return json_encode($data);
        
    }
    
    
      // CONTRACTOR ANALYTICS
    
//      public function contractorAnalytics()
//     {
//           if (!session()->get('isLoggedIn'))
//         {
//             return redirect()
//                 ->to('/');
//         }
//     //          echo "<pre>";
//     // print_r($this->request->getGet());
//     // echo "</pre>";
//     // exit;
        
//          $reportModel = new ReportsModel();
//          $conditions = array();
//          //fetchData($tbl="",$conditions=array(),$group=array(),$sort=array(),$limit1=array())
//       // $contractors = $reportModel->fetchData('contractors',$conditions,array('contractor_district'),array('contractor_id','DESC'),array(10));
//         $golist = $reportModel->fetchData('govt_orders');
//         $tenders = $reportModel->fetchData('tender_initiation');
//      //   pr($go);
//         $session = session();
//           $data['title'] = 'TAHDCO - Analytics Dashboard';   
//           $data['analytics_menu_open'] = 'menu-open';
//         $data['reports'] = 'active';
//           $data['contractorAnalytics'] = 'active';
        
      
    
//             $data['tender_initiation'] = $this->db->query('Select * from tender_initiation')->getNumRows();      
//         // $data['goInfo'] = $this->db->query('select * from govt_orders where govt_order_id='.$tenderData['govt_order_id'])->getResultArray();
//         //   $data['departmentInfo'] = $this->db->query('select * from departments where department_id='.$tenderData['department_id'])->getResultArray();
//             $data['golist'] = $golist;  
//              $data['tenders'] = $tenders;  
//               //$data['contractors'] = $contractors;  
//               $districts = $reportModel->fetchData('districts','','',array('district_name','ASC'),'');
//               $districts = $this->db->query("select district_id,district_name from districts order by district_name ASC")->getResult();  
//               for($i=0;$i<count($districts);$i++){
//                   $districts[$i]->contractorCount = $this->db->query("select * from contractors where contractor_district=".$districts[$i]->district_id)->getNumRows();
                   
//               }
//             //  $data['districts'] = json_encode($districts); 
//             $donutchartData = array();
//               foreach($districts as $dt){
//                 $lables[] = $dt->district_name;
//                 /* $conditions = [
//                      'contractor_district' => $dt->district_id
//                  ];
//                   $conditions = [
//                      'contractor_community' => 2
//                  ];*/
//               //  $conditions = 'contractor_district = '.$dt->district_id;
//                  $conditions = "where 1=1 ";
//                   if($this->request->getGet('status')){
//                   $conditions .= ' AND contractor_status = '.$this->request->getGet('status');   
//                  }
//                  if($this->request->getGet('AppStatus')){
//                      $appstatus = $this->request->getGet('AppStatus');
//                      if($appstatus ==1 ){
//                          $conditions .= ' AND approved_status = '.$appstatus;   
//                      }else if($appstatus ==2){
//                          $conditions .= ' AND approved_status = '.$appstatus; 
//                      }else if($appstatus ==3){
//                          $conditions .= ' AND blocked_status = 1 '; 
//                      }else if($appstatus == 4){
//                          $conditions .= ' AND terminated_status = 1'; 
//                      }else if($appstatus == 5){
//                          $conditions .= ' AND rejected_status = 1'; 
//                      }
//                 //   $conditions .= ' AND contractor_status = '.$this->request->getGet('status');   
//                  }
                 
//                  if($this->request->getGet('contractor_category')){
//                   $conditions .= ' AND contractor_category = '.$this->request->getGet('contractor_category');   
//                  }

                
//                   if($this->request->getGet('community')){
//                   $conditions .= ' AND contractor_community = '.$this->request->getGet('community');   
//                  }
//                   if($this->request->getGet('caste')){
//                   $conditions .= ' AND contractor_caste = '.$this->request->getGet('caste');   
//                  }
//                   if($this->request->getGet('contractor_class')){
//                   $conditions .= ' AND contractor_class = '.$this->request->getGet('contractor_class');   
//                  }
//                   if($this->request->getGet('gender')){
//                   $conditions .= ' AND contractor_gender = '.$this->request->getGet('gender');   
//                  }
//                  if($this->request->getGet('districts')){
//                   $conditions .= ' AND contractor_district = '.$this->request->getGet('districts');   
//                  }
//                  if($this->request->getGet('divisions')){
//                   $conditions .= ' AND contractor_division = '.$this->request->getGet('divisions');   
//                  }
                 
                 
//                 // $contractorcnt1 =  $reportModel->fetchData('contractors',$conditions);
//                  $contractorcnt[] = round($contractorcnt1['rowCount']);
//                 $datasets['backgroundColor'][] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
//               }
             
             
            
//              $data['jsonDistrictsContractor'] = json_encode($lables);
//                 $data['jsonDistricts1'] = json_encode($lables);
//              $data['contractorcnt2'] = json_encode($contractorcnt);
             
// //              $lables = [];
// // $contractorcnt = [];

// // foreach($districts as $dt){
// //     $conditions = "where contractor_district = ".$dt->district_id;

// //     if($this->request->getGet('status')){
// //         $conditions .= ' AND contractor_status = '.$this->request->getGet('status');
// //     }
// //     if($this->request->getGet('AppStatus')){
// //         $appstatus = $this->request->getGet('AppStatus');
// //         if($appstatus ==1 ){
// //             $conditions .= ' AND approved_status = 1';   
// //         } else if($appstatus ==2){
// //             $conditions .= ' AND approved_status = 2'; 
// //         } else if($appstatus ==3){
// //             $conditions .= ' AND blocked_status = 1'; 
// //         } else if($appstatus == 4){
// //             $conditions .= ' AND terminated_status = 1'; 
// //         } else if($appstatus == 5){
// //             $conditions .= ' AND rejected_status = 1'; 
// //         }
// //     }
// //     if($this->request->getGet('contractor_category')){
// //         $conditions .= ' AND contractor_category = '.$this->request->getGet('contractor_category');
// //     }
// //     if($this->request->getGet('community')){
// //         $conditions .= ' AND contractor_community = '.$this->request->getGet('community');
// //     }
// //     if($this->request->getGet('caste')){
// //         $conditions .= ' AND contractor_caste = '.$this->request->getGet('caste');
// //     }
// //     if($this->request->getGet('contractor_class')){
// //         $conditions .= ' AND contractor_class = '.$this->request->getGet('contractor_class');
// //     }
// //     if($this->request->getGet('gender')){
// //         $conditions .= ' AND contractor_gender = '.$this->request->getGet('gender');
// //     }
// //     if($this->request->getGet('divisions')){
// //         $conditions .= ' AND contractor_division = '.$this->request->getGet('divisions');
// //     }

// //     // Now query with full condition
    
// // }
// // $contractorcnt1 = $this->db->query("SELECT * FROM contractors $conditions")->getNumRows();
    
// //     $contractorcnt[] = $contractorcnt1;
// //     $lables[] = $dt->district_name;

// //   $data['jsonDistrictsContractor'] = json_encode($labels);
// // $data['contractorcnt2'] = json_encode($contractorcnt);           
             
//              /* new code */

// /* contractors by district */

// $conditions = "where 1=1 ";
//                   if($this->request->getGet('status')){
//                   $conditions .= ' AND contractor_status = '.$this->request->getGet('status');   
//                  }
                 
//                  if($this->request->getGet('contractor_category')){
//                   $conditions .= ' AND contractor_category = '.$this->request->getGet('contractor_category');   
//                  }

                
//                   if($this->request->getGet('community')){
//                   $conditions .= ' AND contractor_community = '.$this->request->getGet('community');   
//                  }
//                   if($this->request->getGet('caste')){
//                 //   $conditions .= ' AND contractor_caste = '.$this->request->getGet('caste');   
//                  }
//                   if($this->request->getGet('contractor_class')){
//                   $conditions .= ' AND contractor_class = '.$this->request->getGet('contractor_class');   
//                  }
//                   if($this->request->getGet('gender')){
//                   $conditions .= ' AND contractor_gender = '.$this->request->getGet('gender');   
//                  }
//                  if($this->request->getGet('districts')){
//                   $conditions .= ' AND contractor_district = '.$this->request->getGet('districts');   
//                  }
//                  if($this->request->getGet('divisions')){
//                   $conditions .= ' AND contractor_division = '.$this->request->getGet('divisions');   
//                  }

//  //  $year1 = $this->db->query("select YEAR(contractor_created_at) as tYear,COUNT(contractor_id) from contractors ".$conditions." group by YEAR(contractor_created_at)")->getResultArray();
// //  echo "select YEAR(contractor_created_at) as tYear,COUNT(contractor_id) from contractors ".$conditions." group by YEAR(contractor_created_at)";
// // exit;
//  $year1 = $this->db->query("select YEAR(contractor_created_at) as tYear,COUNT(contractor_id) from contractors ".$conditions." group by YEAR(contractor_created_at)")->getResultArray();
          
//   $districts1 = $this->db->query("select * from districts order by district_name ASC")->getResultArray();
//         $dt1 = array();
//         $cnt=array();
//           $str="";
//           for($j=0;$j<count($year1);$j++){
          
             
//               for($i=0;$i<count($districts1);$i++){
            
              
//     $data11[] = exeQcnt("select contractor_id 
//     from contractors where contractor_district = ".$districts1[$i]['district_id']."  and YEAR(contractor_created_at) = ".$year1[$j]['tYear']);
//               }
//               $name1[$j]['name'] =  $year1[$j]['tYear']; 
//               $name1[$j]['data'] =  $data11;
//               unset($data11);
//               //$name[$j] = $data11[$name[$j]];
               
              
             
//           }
          

//             $data['countOfcontractorsBydistrict'] = json_encode($name1);
//           // echo json_encode($name1);
//       /* EOF contractors by district */      
          
//             /* Contractors by division */
            
            
//             $year2 = $this->db->query("select YEAR(contractor_created_at) as tYear,MAX(contractor_id) from contractors ".$conditions." group by YEAR(contractor_created_at)")->getResultArray();
//           $divisions = exeQ("select division_id,division_name from divisions order by division_name ASC",'array');
     
//         $dt1 = array();
//         $cnt=array();
//           $str="";
//           $ccnntt = count($year2);
//           if(!empty($ccnntt)){
//           for($j=0;$j<count($year2);$j++){
          
             
//               for($i=0;$i<count($divisions);$i++){
            
              
//     $data12[] = exeQcnt("select contractor_id 
//     from contractors 
//     where contractor_division = ".$divisions[$i]['division_id']." 
//     and YEAR(contractor_created_at) = ".$year2[$j]['tYear']);
//               }
//               $name2[$j]['name'] =  $year2[$j]['tYear']; 
//               $name2[$j]['data'] =  $data12;
//               unset($data12);
//               //$name[$j] = $data11[$name[$j]];
               
              
             
//           }
//         }
//           $divisions1 = $this->db->query("select division_id,division_name from divisions order by division_name ASC")->getResult();
           
//              foreach($divisions1 as $dt){
//                 $lables2[] = $dt->division_name;
//              }
//           $data['jsonDivisionsContractors'] = json_encode($lables2);
//             $data['countOfcontractorsBydivision'] = json_encode($name2);
            
//             //echo json_encode($name2);
//           //  die();
            
            
//             /* contractors by division*/
        
//           echo view('common/header',$data);
//         echo view('reports/contractorAnalytics',$data);
//         echo view('common/footer_r',$data);
//     }
public function contractorAnalytics()
{
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/');
    }

    if ($this->request->getGet('clearFilters')) {
        return redirect()->to(current_url());
    }

    $reportModel = new ReportsModel();

    // Check if the user clicked "Get" (i.e., if any GET parameter exists)
    $hasGetRequest = count($this->request->getGet()) > 0;

    $filterColumns = [
        'status' => 'contractor_status',
        'contractor_category' => 'contractor_category',
        'community' => 'contractor_community',
        'caste' => 'contractor_caste',
        'contractor_class' => 'contractor_class',
        'gender' => 'contractor_gender',
        'districts' => 'contractor_district',
        'divisions' => 'contractor_division',
    ];

    $commonConditions = "WHERE 1=1";
    // $filtersApplied = false;

    foreach ($filterColumns as $key => $column) {
        $val = $this->request->getGet($key);
        if ($val !== null && $val !== '') {
            $commonConditions .= " AND $column = " . $this->db->escape($val);
            // $filtersApplied = true;
        }
    }

    $appStatus = $this->request->getGet('AppStatus');
    if (!empty($appStatus)) {
        // $filtersApplied = true;
        switch ($appStatus) {
            case 1: $commonConditions .= ' AND approved_status = 1'; break;
            case 2: $commonConditions .= ' AND approved_status = 2'; break;
            case 3: $commonConditions .= ' AND blocked_status = 1'; break;
            case 4: $commonConditions .= ' AND terminated_status = 1'; break;
            case 5: $commonConditions .= ' AND rejected_status = 1'; break;
        }
    }

    // Initial Data
    $contractors = [];

    if ($hasGetRequest) {
        // Only fetch contractors if GET request exists
        $query = $this->db->query("
            SELECT c.*,
                   div.division_name,
                   dist.district_name,
                   cat.category_name,
                   cls.class_name,
                   com.community_name,
                   cas.caste_name,
                   comp_dist.district_name as company_district_name,
                   comp_div.division_name as company_division_name
            FROM contractors c
            LEFT JOIN divisions div ON div.division_id = c.contractor_division
            LEFT JOIN districts dist ON dist.district_id = c.contractor_district
            LEFT JOIN contractor_category cat ON cat.category_id = c.contractor_category
            LEFT JOIN contractor_class cls ON cls.class_id = c.contractor_class
            LEFT JOIN community com ON com.community_id = c.contractor_community
            LEFT JOIN caste cas ON cas.caste_id = c.contractor_caste
            LEFT JOIN districts comp_dist ON comp_dist.district_id = c.contractor_company_district
            LEFT JOIN divisions comp_div ON comp_div.division_id = c.contractor_company_division
            $commonConditions
        ");
        $contractors = $query->getResult();
    }

    $filtersApplied = !empty($hasGetRequest);

    // Basic page data
    $data = [
        'title' => 'Pixous - Analytics Dashboard',
        'analytics_menu_open' => 'menu-open',
        'reports' => 'active',
        'contractorAnalytics' => 'active',
        'golist' => $reportModel->fetchData('govt_orders'),
        'tenders' => $reportModel->fetchData('tender_initiation'),
        'tender_initiation' => $this->db->query('SELECT * FROM tender_initiation')->getNumRows(),
        'contractors' => $contractors,
        'filtersApplied' => $filtersApplied,
        'hasGetRequest' => $hasGetRequest,
    ];

    // District filter
    $selectedDivision = $this->request->getGet('divisions');
    $districtQuery = "SELECT district_id, district_name FROM districts";
    if (!empty($selectedDivision)) {
        $districtQuery .= " WHERE division_id = " . $this->db->escape($selectedDivision);
    }
    $districtQuery .= " ORDER BY district_name ASC";
    $districts = $this->db->query($districtQuery)->getResult();

    // Only show charts if GET clicked
    if ($hasGetRequest) {
        // District bar chart (filtered or all)
        $labels = [];
        $contractorcnt = [];
        $datasets['backgroundColor'] = [];

        foreach ($districts as $dt) {
            $labels[] = $dt->district_name;
            $conditions = $commonConditions . " AND contractor_district = {$dt->district_id}";
            $count = $this->db->query("SELECT COUNT(*) as rowCount FROM contractors $conditions")->getRow();
            $contractorcnt[] = (int)$count->rowCount;
            $datasets['backgroundColor'][] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
        }

        $data['jsonDistrictsContractor'] = json_encode($labels);
        $data['jsonDistricts1'] = json_encode($labels);
        $data['contractorcnt2'] = json_encode($contractorcnt);

        // District Year-wise chart
        $districts1 = $this->db->query($districtQuery)->getResultArray();
        $districtYearQuery = "
            SELECT 
                d.district_name,
                c.contractor_district,
                YEAR(c.contractor_created_at) AS year,
                COUNT(c.contractor_id) AS total_contractors
            FROM contractors c
            JOIN districts d ON d.district_id = c.contractor_district
            $commonConditions
            GROUP BY c.contractor_district, YEAR(c.contractor_created_at)
            ORDER BY year ASC
        ";
        $districtResults = $this->db->query($districtYearQuery)->getResultArray();

        $allYears = [];
        $districtMap = [];

        foreach ($districtResults as $row) {
            $year = $row['year'];
            $districtId = $row['contractor_district'];
            $districtMap[$districtId]['name'] = $row['district_name'];
            $districtMap[$districtId]['data'][$year] = $row['total_contractors'];

            if (!in_array($year, $allYears)) {
                $allYears[] = $year;
            }
        }

        sort($allYears);
        $districtChart = [];

        foreach ($allYears as $year) {
            $dataRow = [];
            foreach ($districts1 as $district) {
                $id = $district['district_id'];
                $dataRow[] = isset($districtMap[$id]['data'][$year]) ? (int)$districtMap[$id]['data'][$year] : 0;
            }
            $districtChart[] = [
                'name' => $year,
                'data' => $dataRow
            ];
        }

        $data['countOfcontractorsBydistrict'] = json_encode($districtChart);

        // Division Year-wise chart
        $divisions = exeQ("SELECT division_id, division_name FROM divisions ORDER BY division_name ASC", 'array');
        $yearDivData = $this->db->query("SELECT YEAR(contractor_created_at) as tYear, COUNT(contractor_id) FROM contractors $commonConditions GROUP BY YEAR(contractor_created_at)")->getResultArray();

        $divisionChart = [];
        foreach ($yearDivData as $yearRow) {
            $year = $yearRow['tYear'];
            $data12 = [];
            foreach ($divisions as $division) {
                $count = exeQcnt("SELECT contractor_id FROM contractors $commonConditions AND contractor_division = {$division['division_id']} AND YEAR(contractor_created_at) = $year");
                $data12[] = $count;
            }
            $divisionChart[] = [
                'name' => $year,
                'data' => $data12
            ];
        }

        $labels2 = array_column($divisions, 'division_name');
        $data['jsonDivisionsContractors'] = json_encode($labels2);
        $data['countOfcontractorsBydivision'] = json_encode($divisionChart);
    }

    $data['jsonDistrictsContractor'] = $data['jsonDistrictsContractor'] ?? json_encode([]);
    $data['jsonDistricts1'] = $data['jsonDistricts1'] ?? json_encode([]);
    $data['contractorcnt2'] = $data['contractorcnt2'] ?? json_encode([]);
    $data['countOfcontractorsBydistrict'] = $data['countOfcontractorsBydistrict'] ?? json_encode([]);
    $data['jsonDivisionsContractors'] = $data['jsonDivisionsContractors'] ?? json_encode([]);
    $data['countOfcontractorsBydivision'] = $data['countOfcontractorsBydivision'] ?? json_encode([]);

    echo view('common/header', $data);
    echo view('reports/contractorAnalytics', $data);
    echo view('common/footer_r', $data);
}




// public function contractorAnalytics()
// {
//     if (!session()->get('isLoggedIn')) {
//         return redirect()->to('/');
//     }

//     if ($this->request->getGet('clearFilters')) {
//         return redirect()->to(current_url());
//     }

//     $reportModel = new ReportsModel();

//     // 1. Prepare filter logic FIRST
//     $filterColumns = [
//         'status' => 'contractor_status',
//         'contractor_category' => 'contractor_category',
//         'community' => 'contractor_community',
//         'caste' => 'contractor_caste',
//         'contractor_class' => 'contractor_class',
//         'gender' => 'contractor_gender',
//         'districts' => 'contractor_district',
//         'divisions' => 'contractor_division',
//     ];

//     $commonConditions = "WHERE 1=1";
//     $filtersApplied = false;

//     foreach ($filterColumns as $key => $column) {
//         $val = $this->request->getGet($key);
//         if ($val !== null && $val !== '') {
//             $commonConditions .= " AND $column = " . $this->db->escape($val);
//             $filtersApplied = true;
//         }
//     }

//     $appStatus = $this->request->getGet('AppStatus');
//     if (!empty($appStatus)) {
//         $filtersApplied = true;
//         switch ($appStatus) {
//             case 1: $commonConditions .= ' AND approved_status = 1'; break;
//             case 2: $commonConditions .= ' AND approved_status = 2'; break;
//             case 3: $commonConditions .= ' AND blocked_status = 1'; break;
//             case 4: $commonConditions .= ' AND terminated_status = 1'; break;
//             case 5: $commonConditions .= ' AND rejected_status = 1'; break;
//         }
//     }

//     // 2. Now fetch contractors after filter applied
//     $query = $this->db->query("SELECT * FROM contractors $commonConditions");
//     $contractors = $query->getResult();

//     // 3. Prepare default data
//     $data = [
//         'title' => 'Pixous - Analytics Dashboard',
//         'analytics_menu_open' => 'menu-open',
//         'reports' => 'active',
//         'contractorAnalytics' => 'active',
//         'golist' => $reportModel->fetchData('govt_orders'),
//         'tenders' => $reportModel->fetchData('tender_initiation'),
//         'tender_initiation' => $this->db->query('SELECT * FROM tender_initiation')->getNumRows(),
//         'contractors' => $contractors,
//         'filtersApplied' => $filtersApplied
//     ];

//     // 4. Apply filter logic to district charts too
//     $selectedDivision = $this->request->getGet('divisions');
//     $districtQuery = "SELECT district_id, district_name FROM districts";
//     if (!empty($selectedDivision)) {
//         $districtQuery .= " WHERE division_id = " . $this->db->escape($selectedDivision);
//     }
//     $districtQuery .= " ORDER BY district_name ASC";
//     $districts = $this->db->query($districtQuery)->getResult();

//     if ($filtersApplied) {
//         $labels = [];
//         $contractorcnt = [];
//         $datasets['backgroundColor'] = [];

//         foreach ($districts as $dt) {
//             $labels[] = $dt->district_name;
//             $conditions = $commonConditions . " AND contractor_district = {$dt->district_id}";
//             $count = $this->db->query("SELECT COUNT(*) as rowCount FROM contractors $conditions")->getRow();
//             $contractorcnt[] = (int)$count->rowCount;
//             $datasets['backgroundColor'][] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
//         }

//         $data['jsonDistrictsContractor'] = json_encode($labels);
//         $data['jsonDistricts1'] = json_encode($labels);
//         $data['contractorcnt2'] = json_encode($contractorcnt);

//         $districts1 = $this->db->query($districtQuery)->getResultArray();

//         $districtYearQuery = "
//             SELECT 
//                 d.district_name,
//                 c.contractor_district,
//                 YEAR(c.contractor_created_at) AS year,
//                 COUNT(c.contractor_id) AS total_contractors
//             FROM contractors c
//             JOIN districts d ON d.district_id = c.contractor_district
//             $commonConditions
//             GROUP BY c.contractor_district, YEAR(c.contractor_created_at)
//             ORDER BY year ASC
//         ";
//         $districtResults = $this->db->query($districtYearQuery)->getResultArray();

//         $allYears = [];
//         $districtMap = [];

//         foreach ($districtResults as $row) {
//             $year = $row['year'];
//             $districtId = $row['contractor_district'];

//             $districtMap[$districtId]['name'] = $row['district_name'];
//             $districtMap[$districtId]['data'][$year] = $row['total_contractors'];

//             if (!in_array($year, $allYears)) {
//                 $allYears[] = $year;
//             }
//         }

//         sort($allYears);
//         $districtChart = [];

//         foreach ($allYears as $year) {
//             $dataRow = [];
//             foreach ($districts1 as $district) {
//                 $id = $district['district_id'];
//                 $dataRow[] = isset($districtMap[$id]['data'][$year]) ? (int)$districtMap[$id]['data'][$year] : 0;
//             }
//             $districtChart[] = [
//                 'name' => $year,
//                 'data' => $dataRow
//             ];
//         }

//         $data['countOfcontractorsBydistrict'] = json_encode($districtChart);

//         $divisions = exeQ("SELECT division_id, division_name FROM divisions ORDER BY division_name ASC", 'array');
//         $yearDivData = $this->db->query("SELECT YEAR(contractor_created_at) as tYear, COUNT(contractor_id) FROM contractors $commonConditions GROUP BY YEAR(contractor_created_at)")->getResultArray();

//         $divisionChart = [];
//         foreach ($yearDivData as $yearRow) {
//             $year = $yearRow['tYear'];
//             $data12 = [];
//             foreach ($divisions as $division) {
//                 $count = exeQcnt("SELECT contractor_id FROM contractors $commonConditions AND contractor_division = {$division['division_id']} AND YEAR(contractor_created_at) = $year");
//                 $data12[] = $count;
//             }
//             $divisionChart[] = [
//                 'name' => $year,
//                 'data' => $data12
//             ];
//         }

//         $labels2 = array_column($divisions, 'division_name');
//         $data['jsonDivisionsContractors'] = json_encode($labels2);
//         $data['countOfcontractorsBydivision'] = json_encode($divisionChart);
//     }

//     echo view('common/header', $data);
//     echo view('reports/contractorAnalytics', $data);
//     echo view('common/footer_r', $data);
// }


    
    // contractor count ajax 
    function contractorCountByDistrictbyYear(){
        $year1 = exeQ("select YEAR(contractor_created_at) as tYear,MAX(contractor_id) from contractors group by YEAR(contractor_created_at)",'array');
           $districts1 = exeQ("select * from districts order by district_name ASC",'array');
         
        $dt1 = array();
        $cnt=array();
          $str="";
          for($j=0;$j<count($year1);$j++){
               for($i=0;$i<count($districts1);$i++){
               
    $data11[] = exeQcnt("select contractor_id 
    from contractors 
    where contractor_district = ".$districts1[$i]['district_id']." 
    and YEAR(contractor_created_at) = ".$year1[$j]['tYear']);
               }
               $name1[$j]['name'] =  $year1[$j]['tYear']; 
               $name1[$j]['data'] =  $data11;
               unset($data11);
              //$name[$j] = $data11[$name[$j]];
               
              
             
          }
          
           echo json_encode($name1);
    }
    
    public function getDistrictsByDivision()
{
    $divisionId = $this->request->getGet('division_id');

    if ($divisionId) {
        $districts = $this->db->query(
            "SELECT district_id, district_name FROM districts WHERE division_id = ?",
            [$divisionId]
        )->getResult();

        echo '<option value="">-- Select District --</option>';
        foreach ($districts as $district) {
            echo "<option value='{$district->district_id}'>{$district->district_name}</option>";
        }
    } else {
        echo '<option value="">-- Select District --</option>';
    }
}

 public function DistrictsByDivision()
{
    $divisionId = $this->request->getGet('division_id');

    if ($divisionId) {
        $districts = $this->db->query(
            "SELECT district_id, district_name FROM districts WHERE division_id = ?",
            [$divisionId]
        )->getResult();

        echo '<option value="">-- Select District --</option>';
        foreach ($districts as $district) {
            echo "<option value='{$district->district_id}'>{$district->district_name}</option>";
        }
    } else {
        echo '<option value="">-- Select District --</option>';
    }
}  
    
    
    
    
}