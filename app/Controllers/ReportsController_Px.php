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
            'title' => 'TAHDCO - Analytics Dashboard',
            'analytics_menu_open' => 'menu-open',
            'reports' => 'active',
            'dashboardAnalytics' => 'active',
            'golist' => $golist,
             'tenders' => $golist,
              'contractors' => $golist
             
            ];
            
              $data['contractors'] = $contractors;  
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
    
     public function tenderAnalytics()
    {
          if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
         $reportModel = new ReportsModel();
         $conditions = array();
         //fetchData($tbl="",$conditions=array(),$group=array(),$sort=array(),$limit1=array())
        $contractors = $reportModel->fetchData('contractors',$conditions,"",array('contractor_id','DESC'),array(10));
        $golist = $reportModel->fetchData('govt_orders');
        //$tenders = $reportModel->fetchData('tender_initiation');
        $conditions = "WHERE 1=1";
          if($this->request->getGet('govt_orders')){
            $conditions .= ' AND tender_govt_id = '.$this->request->getGet('govt_orders');   
           }
        $tenders = $this->db->query('Select * from tender_initiation '.$conditions)->getResult();    
        
     //   pr($go);
        $session = session();
          $data['title'] = 'TAHDCO - Analytics Dashboard';   
          $data['analytics_menu_open'] = 'menu-open';
        $data['reports'] = 'active';
          $data['tenderAnalytics'] = 'active';
        
          
    //echo 'Select * from tender_initiation '.$conditions;
            $reportsTenderTable = $this->db->query('Select * from tender_initiation '.$conditions)->getResult();    
            
            if($reportsTenderTable){
           foreach($reportsTenderTable as $ta){
             $tender[] = getTenderDetailsforReport($ta->tender_initiation_id);
           }
       $data['tender_initiation'] = $tender;    
  }else{
      $data['tender_initiation'] = "";
  }
        // $data['goInfo'] = $this->db->query('select * from govt_orders where govt_order_id='.$tenderData['govt_order_id'])->getResultArray();
        //   $data['departmentInfo'] = $this->db->query('select * from departments where department_id='.$tenderData['department_id'])->getResultArray();
            $data['golist'] = $golist;  
             $data['tenders'] = $tenders;  
             // $data['contractors'] = $contractors;  
               $districts = $reportModel->fetchData('districts','','',array('district_name','ASC'),'');
               $districts = $districts['results'];  
               for($i=0;$i<count($districts);$i++){
                   $districts[$i]->TenderCount = $this->db->query("select * from tender_initiation where tender_district=".$districts[$i]->district_id)->getNumRows();
                   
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
                 $conditions = 'tender_district = '.$dt->district_id;

               /*  if($this->request->getGet('govt_orders')){
                    $conditions .= ' AND tender_govt_id = '.$this->request->getGet('govt_orders');   
                   }*/
                 /* if($this->request->getGet('status')){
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
                 }*/
                 
                 
                 $tendercnt1 =  $reportModel->fetchData('tender_initiation',$conditions);

             //  $tendercnt1 = $this->db->query('Select * from tender_initiation '.$conditions)->getResult();    
                 $tendercnt[] = round($tendercnt1['rowCount']);
                $datasets['backgroundColor'][] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
              }
              $donutchartData = array(
                  'labels' => [$lables],
                  'datasets' => [$datasets]
                  );
                  
             //$data['donutchartData'] = json_encode($donutchartData);
            
             $data['jsonDistricts1'] = json_encode($lables);
             $data['tendercnt'] = json_encode($tendercnt);
           /* pr($data['tendercnt']);
        die();*/
        //select count(*),year(tender_created_at) from tender_initiation group by year(tender_created_at)
        //select s, age, count(*) as Cnt from t group by s, age
        $conditions7 = "where 1=1";
          if($this->request->getGet('govt_orders')){
                    $conditions7 .= ' AND tender_govt_id = '.$this->request->getGet('govt_orders');   
                   }

                  // $conditions8 = "where 1=1";
                   if($this->request->getGet('districts')){
                             $conditions7 .= ' AND tender_district = '.$this->request->getGet('districts');   
                            }

                            if($this->request->getGet('divisions')){
                                $conditions7 .= ' AND tender_division = '.$this->request->getGet('divisions');   
                               }


                               if($this->request->getGet('dateFrom')){
                                $conditions7 .= ' AND DATE_FORMAT(tender_created_at, "%Y-%m-%d") >= "'.$this->request->getGet('dateFrom').'"';  
                               }
                              
                                if($this->request->getGet('dateTo')){
                                $conditions7 .= ' AND DATE_FORMAT(tender_created_at, "%Y-%m-%d") <= "'.$this->request->getGet('dateTo').'"';  
                               }

          $year1 = exeQ("select YEAR(tender_created_at) as tYear,MAX(tender_id) from tender_initiation ".$conditions7." group by YEAR(tender_created_at)",'array');

 
           $districts1 = exeQ("select * from districts order by district_name ASC",'array');
        //  pr($year1); die();
        $dt1 = array();
        $cnt=array();
          $str="";
          if(!empty($year1)){
          for($j=0;$j<count($year1);$j++){
              // name = $ty->tYear
             //echo $ty['tYear'];
            // pr($ty);
           
             
               for($i=0;$i<count($districts1);$i++){
              /*  $str .=   exeQcnt("select tender_initiation_id from tender_initiation where tender_district = ".$districts1[$i]['district_id']); 
                $str .= ',';*/
             //   $data11[$name[$j]][$i] = $districts1[$i]['district_id']; // working
              
    $data11[] = exeQcnt("select tender_initiation_id 
    from tender_initiation 
    where tender_district = ".$districts1[$i]['district_id']." 
    and YEAR(tender_created_at) = ".$year1[$j]['tYear']);
               }
               $name1[$j]['name'] =  $year1[$j]['tYear']; 
               $name1[$j]['data'] =  $data11;
               unset($data11);
              //$name[$j] = $data11[$name[$j]];
               
              
            }  // if count($year1)
          }
          
          if(!empty($year1)){
            for($j=0;$j<count($year1);$j++){
              // name = $ty->tYear
             //echo $ty['tYear'];
            // pr($ty);
           
             
               for($i=0;$i<count($districts1);$i++){
              /*  $str .=   exeQcnt("select tender_initiation_id from tender_initiation where tender_district = ".$districts1[$i]['district_id']); 
                $str .= ',';*/
             //   $data11[$name[$j]][$i] = $districts1[$i]['district_id']; // working
              
   $amt = exeQ("select SUM(tender_boq_amount) as totalAmt
    from tender_initiation 
    where tender_district = ".$districts1[$i]['district_id']." 
    and YEAR(tender_created_at) = ".$year1[$j]['tYear']);
    
     $data12[] = number_format($amt[0]->totalAmt,0,"","");
               }
               $name2[$j]['name'] =  $year1[$j]['tYear']; 
               $name2[$j]['data'] =  $data12;
               unset($data12);
              //$name[$j] = $data11[$name[$j]];
               
              
             
            } // if count($year1)
          }
          
            $data['countOftendersBydistrict'] = json_encode($name1);
            $data['sumOftendersamountBydistrict'] = json_encode($name2);
            
        // pr($data);
         //die();
          
        
          echo view('common/header',$data);
        echo view('reports/tenderAnalytics',$data);
        echo view('common/footer_r',$data);
    }
    
    
    
    // GOVT ORDERS ANALYTICS
    
     public function goAnalytics()
    {
          if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
         $reportModel = new ReportsModel();
         $conditions = array();
         //fetchData($tbl="",$conditions=array(),$group=array(),$sort=array(),$limit1=array())
       // $contractors = $reportModel->fetchData('contractors',$conditions,array('contractor_district'),array('contractor_id','DESC'),array(10));
        $golist = $reportModel->fetchData('govt_orders');
        $tenders = $reportModel->fetchData('tender_initiation');
     //   pr($go);
        $session = session();
          $data['title'] = 'TAHDCO - Analytics Dashboard';   
          $data['analytics_menu_open'] = 'menu-open';
          
        $data['reports'] = 'active';
          $data['goAnalytics'] = 'active';
        $data['reportgolist']= $this->db->query('SELECT d.department_name DepName,g.govt_order_name go_name,g.go_number go_num,SUM(ti.tender_boq_amount) boq_amount,g.go_revised_amount rev_amt,g.go_date gdate,g.go_amount gamt FROM govt_orders g
                                                    LEFT JOIN departments d on g.department_id=d.department_id
                                                    LEFT join tender_initiation ti on g.govt_order_id = ti.tender_govt_id')->getResult();
        $data['golist'] = $this->db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
        $data['workType'] = $this->db->query('select * from work_type order by work_type_id ASC')->getResult();
        $data['bidType'] = $this->db->query('select * from bid_type order by bid_type_id ASC')->getResult();
        $data['districts'] = $this->db->query('select * from districts order by district_name ASC')->getResult();
        $data['divisions'] = $this->db->query('select * from divisions order by division_name ASC')->getResult();
        $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
        $data['categories'] = $this->db->query('SELECT distinct(work_type_main_id),work_type_main FROM `work_type`')->getResult();
        $data['reportgolist']= $this->db->query('SELECT d.department_name DepName,g.govt_order_name go_name,g.go_number go_num,SUM(ti.tender_boq_amount) boq_amount,g.go_revised_amount rev_amt,g.go_date gdate,g.go_amount gamt FROM govt_orders g
                                                    LEFT JOIN departments d on g.department_id=d.department_id
                                                    LEFT join tender_initiation ti on g.govt_order_id = ti.tender_govt_id')->getResult();
    
            $data['tender_initiation'] = $this->db->query('Select * from tender_initiation')->getNumRows();      
        // $data['goInfo'] = $this->db->query('select * from govt_orders where govt_order_id='.$tenderData['govt_order_id'])->getResultArray();
        //   $data['departmentInfo'] = $this->db->query('select * from departments where department_id='.$tenderData['department_id'])->getResultArray();
            $data['golist'] = $golist;  
             $data['tenders'] = $tenders;  
             // $data['contractors'] = $contractors;  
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
                 $conditions = 'go_status IS NOT NULL';
                  if($this->request->getGet('departments')){
                  $conditions .= ' AND department_id = '.$this->request->getGet('departments');   
                 }
                 
                 if($this->request->getGet('dateFrom')){
                  $conditions .= ' AND go_date >= '.$this->request->getGet('dateFrom');   
                 }
                
                  if($this->request->getGet('dateTo')){
                  $conditions .= ' OR go_date  <= '.$this->request->getGet('dateTo');   
                 }
                 
                  if($this->request->getGet('work_type')){
                  $conditions .= ' AND work_type_main_cat_id = '.$this->request->getGet('work_type');   
                 }
                    if($this->request->getGet('work_type_sub')){
                  $conditions .= ' AND work_type_sub_cat_id LIKE %'.$this->request->getGet('work_type_sub').'%';   
                 }
                  
                 
                 
               //  $contractorcnt1 =  $reportModel->fetchData('govt_orders',$conditions);
                 $contractorcnt[] = round($contractorcnt1['rowCount']);
                $datasets['backgroundColor'][] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
              }
              
            
             $data['jsonDistricts'] = json_encode($lables);
             $data['contractorcnt'] = json_encode($contractorcnt);
             $groupby = array('department_id');
             $conditions1 = 'go_status = 1';
              if($this->request->getGet('departments')){
                  $conditions1 .= ' AND department_id = '.$this->request->getGet('departments');   
                 }
                 
                 if($this->request->getGet('dateFrom')){
                  $conditions1 .= ' AND DATE_FORMAT(go_date, "%Y-%m-%d") >= "'.$this->request->getGet('dateFrom').'"';  
                 }
                
                  if($this->request->getGet('dateTo')){
                  $conditions1 .= ' AND DATE_FORMAT(go_date, "%Y-%m-%d") <= "'.$this->request->getGet('dateTo').'"';  
                 }
               /*  if($this->request->getGet('work_type_sub')){
                    $conditions1 .= ' AND work_type_sub_cat_id LIKE "%'.$this->request->getGet('work_type_sub').'%"';   
                   }*/
            // $activeGo =  $reportModel->fetchData('govt_orders',$conditions1,$groupby);
            
            $activeGo =  $this->db->query("select department_id,MAX(govt_order_id) FROM govt_orders WHERE ".$conditions1." group by department_id")->getNumRows();
             $activeGocnt =  json_encode($activeGo);
             
             
               $conditions2 = 'go_status = 0';
                if($this->request->getGet('departments')){
                  $conditions2 .= ' AND department_id = '.$this->request->getGet('departments');   
                 }
                 
                 if($this->request->getGet('dateFrom')){
                  $conditions2 .= ' AND DATE_FORMAT(go_date, "%Y-%m-%d") >= "'.$this->request->getGet('dateFrom').'"';   
                 }
                
                  if($this->request->getGet('dateTo')){
                  $conditions2 .= ' AND DATE_FORMAT(go_date, "%Y-%m-%d") <= "'.$this->request->getGet('dateTo').'"';  
                 }
                 /*if($this->request->getGet('work_type_sub')){
                    $conditions2 .= ' AND work_type_sub_cat_id LIKE "%'.$this->request->getGet('work_type_sub').'%"';   
                   }*/
                // echo "select department_id,MAX(govt_order_id) FROM govt_orders WHERE ".$conditions2." group by department_id";
             $inactiveGo =   $this->db->query("select department_id,MAX(govt_order_id) FROM govt_orders WHERE ".$conditions2." group by department_id")->getNumRows();
             $inactiveGocnt =  json_encode($inactiveGo);
             
             $data['activeGocnt'] = $activeGocnt;
             $data['inactiveGocnt'] = $inactiveGocnt;
             
              $departments =  $this->db->query("select department_id,MAX(govt_order_id) FROM govt_orders WHERE ".$conditions1." group by department_id")->getResult();
              
              $departmenChartData = $departments;
             // pr($departmenChartData);
             // echo '<br>';
              foreach($departmenChartData as $dchart){
                 // $goamt = $this->db->query("select YEAR(go_date) as Year, SUM(go_final_amount) as finalAmt from govt_orders where department_id = ".$dchart->department_id." GROUP BY YEAR(go_date)")->getResult();
              
                $goamt = $this->db->query("select YEAR(go_date) as Year from govt_orders GROUP BY YEAR(go_date)")->getResult();
               //  pr($goamt);
                 foreach($goamt as $goamount){
                 // echo "select YEAR(go_date) as Year, SUM(go_final_amount) as finalAmt from govt_orders where department_id = ".$dchart->department_id." and Year(go_date) = ".$goamt->Year." GROUP BY YEAR(go_date)"; 
                  $goamt1 = $this->db->query("select YEAR(go_date) as Year, SUM(go_final_amount) as finalAmt from govt_orders where department_id = ".$dchart->department_id." and YEAR(go_date) = ".$goamount->Year." GROUP BY YEAR(go_date)")->getResult();
                     //if(!empty($goamount->finalAmt)){
                 // $gmt1[] = round($goamount->finalAmt/1000000);
                 if(empty($goamt1[0]->finalAmt)){
                  $famt = 0;
                 }else{
                  $famt = round($goamt1[0]->finalAmt);
                 }
                  $gmt1[] = $famt;
                  //   }
                 }
               //  pr($goamt);
                 $chart[] = array(
                     'name' => getDepartmentNamebyid($dchart->department_id),
                     'data'=> $gmt1
                     );
                     
                     unset($gmt1);
              }
              $data['departmentsChart'] = json_encode($chart);
             //$data['departments'] = $chart;

              //pr($data['departments']);
              //die();
              $grpbyyear = $this->db->query("select YEAR(go_date) as Year,MAX(govt_order_id) from govt_orders GROUP BY YEAR(go_date)")->getResult();
              foreach($grpbyyear as $gby){
                  $grpbyyear1[] = round($gby->Year);
              }
               $data['yearGrp'] = json_encode($grpbyyear1);
      //  pr($data['departments']); die();
              $gocountbydept = $this->db->query("SELECT COUNT(a.govt_order_id) gocount,b.department_name FROM govt_orders a join departments b on a.department_id = b.department_id group by a.department_id
")->getResult();
foreach($gocountbydept as $fff){
    $chart4[] =  $fff->department_name;
    $chart3[] =  $fff->gocount;
                     
   
    
}
           // echo json_encode($chart4);die();
             $data['gocntBydepartmentlabels'] = json_encode($chart4);
              $data['gocntBydepartmentdata'] = json_encode($chart3);
              
             // work typ chart  
             $wt =  $this->db->query("SELECT count(a.govt_order_id) gocount1, a.work_type_main_cat_id FROM govt_orders a where a.work_type_main_cat_id is not null group by a.work_type_main_cat_id")->getResult();
             
             foreach($wt as $wty){
    $chart5[] =  getworkTypebyid($wty->work_type_main_cat_id);
    $chart6[] =  $wty->gocount1;
     
}
         $data['gocntByworktypelabels'] = json_encode($chart5);
              $data['gocntByworktypedata'] = json_encode($chart6);
              
              // sub work type
             /*  $wt =  $this->db->query("SELECT count(a.govt_order_id) gocount1, a.work_type_sub_cat_id FROM govt_orders a group by a.work_type_sub_cat_id
")->getResult();
             
             foreach($wt as $wty){
    $chart7[] =  getsubworkTypebyid($wty->work_type_id);
    $chart8[] =  $wty->gocount1;
     
}
         $data['gocntBysubworktypelabels'] = json_encode($chart7);
              $data['gocntBysubworktypedata'] = json_encode($chart8);*/
              
            //   pr($data);
          echo view('common/header',$data);
        echo view('reports/goAnalytics',$data);
        echo view('common/footer_r',$data);
    }
    
    
    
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
    
     public function contractorAnalytics()
    {
          if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
         $reportModel = new ReportsModel();
         $conditions = array();
         //fetchData($tbl="",$conditions=array(),$group=array(),$sort=array(),$limit1=array())
       // $contractors = $reportModel->fetchData('contractors',$conditions,array('contractor_district'),array('contractor_id','DESC'),array(10));
        $golist = $reportModel->fetchData('govt_orders');
        $tenders = $reportModel->fetchData('tender_initiation');
     //   pr($go);
        $session = session();
          $data['title'] = 'TAHDCO - Analytics Dashboard';   
          $data['analytics_menu_open'] = 'menu-open';
        $data['reports'] = 'active';
          $data['contractorAnalytics'] = 'active';
        
      
    
            $data['tender_initiation'] = $this->db->query('Select * from tender_initiation')->getNumRows();      
        // $data['goInfo'] = $this->db->query('select * from govt_orders where govt_order_id='.$tenderData['govt_order_id'])->getResultArray();
        //   $data['departmentInfo'] = $this->db->query('select * from departments where department_id='.$tenderData['department_id'])->getResultArray();
            $data['golist'] = $golist;  
             $data['tenders'] = $tenders;  
              //$data['contractors'] = $contractors;  
               $districts = $reportModel->fetchData('districts','','',array('district_name','ASC'),'');
               $districts = $this->db->query("select district_id,district_name from districts order by district_name ASC")->getResult();  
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
               //  $conditions = 'contractor_district = '.$dt->district_id;
                 $conditions = "where 1=1 ";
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
                 
                 
                // $contractorcnt1 =  $reportModel->fetchData('contractors',$conditions);
                 $contractorcnt[] = round($contractorcnt1['rowCount']);
                $datasets['backgroundColor'][] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
              }
             
             
            
             $data['jsonDistrictsContractor'] = json_encode($lables);
                $data['jsonDistricts1'] = json_encode($lables);
             $data['contractorcnt2'] = json_encode($contractorcnt);
             
             
             
             /* new code */

/* contractors by district */

$conditions = "where 1=1 ";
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

 //  $year1 = $this->db->query("select YEAR(contractor_created_at) as tYear,COUNT(contractor_id) from contractors ".$conditions." group by YEAR(contractor_created_at)")->getResultArray();
 $year1 = $this->db->query("select YEAR(contractor_created_at) as tYear,COUNT(contractor_id) from contractors ".$conditions." group by YEAR(contractor_created_at)")->getResultArray();
          
   $districts1 = $this->db->query("select * from districts order by district_name ASC")->getResultArray();
        $dt1 = array();
        $cnt=array();
          $str="";
          for($j=0;$j<count($year1);$j++){
          
             
               for($i=0;$i<count($districts1);$i++){
            
              
    $data11[] = exeQcnt("select contractor_id 
    from contractors where contractor_district = ".$districts1[$i]['district_id']."  and YEAR(contractor_created_at) = ".$year1[$j]['tYear']);
               }
               $name1[$j]['name'] =  $year1[$j]['tYear']; 
               $name1[$j]['data'] =  $data11;
               unset($data11);
              //$name[$j] = $data11[$name[$j]];
               
              
             
          }
          

            $data['countOfcontractorsBydistrict'] = json_encode($name1);
           // echo json_encode($name1);
      /* EOF contractors by district */      
          
            /* Contractors by division */
            
            
            $year2 = $this->db->query("select YEAR(contractor_created_at) as tYear,MAX(contractor_id) from contractors ".$conditions." group by YEAR(contractor_created_at)")->getResultArray();
           $divisions = exeQ("select division_id,division_name from divisions order by division_name ASC",'array');
     
        $dt1 = array();
        $cnt=array();
          $str="";
          $ccnntt = count($year2);
          if(!empty($ccnntt)){
          for($j=0;$j<count($year2);$j++){
          
             
               for($i=0;$i<count($divisions);$i++){
            
              
    $data12[] = exeQcnt("select contractor_id 
    from contractors 
    where contractor_division = ".$divisions[$i]['division_id']." 
    and YEAR(contractor_created_at) = ".$year2[$j]['tYear']);
               }
               $name2[$j]['name'] =  $year2[$j]['tYear']; 
               $name2[$j]['data'] =  $data12;
               unset($data12);
              //$name[$j] = $data11[$name[$j]];
               
              
             
          }
        }
           $divisions1 = $this->db->query("select division_id,division_name from divisions order by division_name ASC")->getResult();
           
             foreach($divisions1 as $dt){
                $lables2[] = $dt->division_name;
             }
           $data['jsonDivisionsContractors'] = json_encode($lables2);
            $data['countOfcontractorsBydivision'] = json_encode($name2);
            
            //echo json_encode($name2);
          //  die();
            
            
            /* contractors by division*/
        
          echo view('common/header',$data);
        echo view('reports/contractorAnalytics',$data);
        echo view('common/footer_r',$data);
    }
    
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
    
    
   
    
    
    
    
}