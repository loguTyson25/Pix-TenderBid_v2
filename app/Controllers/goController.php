<?php 
namespace App\Controllers; //viRfH*-bkNv.
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use App\Models\ContractorsModel;
use App\Models\GoModel;
use App\Models\TenderInitiationModel;
class goController extends Controller
{
  public function __construct()
    {
        
         
        $this->request = \Config\Services::request();
        $this->session = session();
        $this->auth_model = new Auth;
        $this->data = ['session' => $this->session];
        $this->db = \Config\Database::connect();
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
        $tenders = $db->query('select * from tender_initiation order by tender_name ASC')->getResultArray();
        $data = [
            'title' => 'AHDCO - Tender list',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tender_initiate_active' => 'active',
            'tenders' => $tenders
             
            ];
            
        
        echo view('common/header',$data);
        echo view('tender/home',$data);
        echo view('common/footer');
         
    }
     public function get_csrf_nonce()
    {
        helper('text');

        $key = random_string('alnum', 8);
        $value = random_string('alnum', 20);
        $this->session->setFlashdata('csrfkey', $key);
        $this->session->setFlashdata('csrfvalue', $value);

        return [$key => $value];
    }
     public function list(){
      $contractors = new ContractorsModel();
        $data['contractors'] = $contractors->orderBy('contractor_id', 'DESC')->findAll();
        return view('list_contractor', $data);
    } 
    
    
     public function governmentOrders(){
      if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
       
    $gorders = $this->db->query('Select a.*,b.department_name from govt_orders a join departments b on a.department_id = b.department_id order by govt_order_id ASC')->getResultArray();
    $departments = $this->db->query('Select * from departments order by department_id ASC')->getResult();
         $data = [
            'title' => 'TAHDCO - GO list',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tender_golist_active' => 'active',
            'gorders' => $gorders,
            'departments' => $departments,
            'csrf' => $this->get_csrf_nonce()
            ];
            
        echo view('common/header',$data);
        echo view('tender/listGo',$data);
        echo view('common/footer');
    } 
    
     public function createGO(){
      if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
        helper(['form']);
        $gorders = $this->db->query('Select * from govt_orders order by govt_order_id ASC')->getResultArray();
        $departments = $this->db->query('Select * from departments order by department_id ASC')->getResult();
      //  $worktype = $this->db->query('Select * from work_type group by work_type_main_id order by work_type_main ASC')->getResult();
      
        $worktype = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
        
        $data = [
            'title' => 'TAHDCO - Create new Order',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tender_golist_active' => 'active',
            'gorders' => $gorders,
            'departments' => $departments,
            'worktype' => $worktype,
            'csrf' => $this->get_csrf_nonce()
            ];
       //  $data['csrf'] = $this->get_csrf_nonce();
       
       
         
        echo view('common/header',$data);
        echo view('tender/createGO',$data);
        echo view('common/footer');
    } 
    public function getGObyDepartment($did=""){
      
       $data['gorders'] = $this->db->query("Select * from govt_orders where department_id ='".$did."' order by govt_order_id ASC")->getResultArray(); 
       return json_encode($data['gorders']);
       
        
    }
    public function getsubCatWork($mid=""){
          $data['worktypesub'] = $this->db->query("Select * from work_type where work_type_main_id ='".$mid."' order by work_type_sub ASC")->getResultArray(); 
       return json_encode($data['worktypesub']);
    }
        
     
    public function submitGO(){
          helper(['form']);
      $db = db_connect();
		$this->GoModel = new GoModel($db);
        
    $input = $this->validate([
            'userfile' => 'uploaded[userfile]|max_size[userfile,500048]|ext_in[userfile,pdf],'
        ]);
     
 $request = service('request');
      $postData = $request->getPost();
         if (!$input) {
            $data['validation'] = $this->validator;
            $data = ['errors' => $this->validator->getErrors()];
        session()->setFlashdata('message', 'Only PDF file format are allowed');
          session()->setFlashdata('alert-class', 'alert-danger');
        }else{
            if($file = $this->request->getFile('userfile')) {
            if ($file->isValid() && ! $file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move('../public/uploads/godocument', $newName);
               
                $goamt = 0;
                $gorevisedamount = 0;
                $total_go_amount = 0;
                
            
                $goamt = number_format($this->request->getVar('go_amount'),2);
                if($this->request->getVar('go_revised_amount')!=""){
                $gorevisedamount = number_format($this->request->getVar('go_revised_amount'),2);
                }
                if(!empty($gorevisedamount))
                {
                $total_go_amount = number_format($goamt,2) + number_format($gorevisedamount,2);
                }else{
                    $total_go_amount = number_format($goamt,2); 
                }
               
                $data = [
            'go_number' => $this->request->getVar('go_number'),
            'govt_order_name' => $this->request->getVar('govt_order_name'),
            'go_date'  => $this->request->getVar('go_date'),
            'go_amount'  => $this->request->getVar('go_amount'),
            'go_revised_amount'  => $this->request->getVar('go_revised_amount'),
            'go_final_amount'  => number_format($total_go_amount,2),
            'department_id'  => $this->request->getVar('department_id'),
            'work_type_main_cat_id'  => $this->request->getVar('work_type_main_cat_id'),
            'work_type_sub_cat_id'  => implode(",",$this->request->getVar('work_type_sub_cat_id')),
             'go_attachment'  => $newName,
        ];
		 
	 

		$result = $this->GoModel->add($data);
		if($result) {
		return redirect()->route('governmentOrders');
		} else {
		session()->setFlashdata('message', 'Record not added');
                session()->setFlashdata('alert-class', 'alert-danger');
		}
            }
            else{
                session()->setFlashdata('message', 'PDF file coud not be imported.');
                session()->setFlashdata('alert-class', 'alert-danger');
            }
            }else{
            session()->setFlashdata('message', 'PDF file coud not be imported.');
            session()->setFlashdata('alert-class', 'alert-danger');
            }
        }
          
                 $gorders = $this->db->query('Select * from govt_orders order by govt_order_id ASC')->getResultArray();
        $departments = $this->db->query('Select * from departments order by department_id ASC')->getResult();
        
       /* $data = [
            'title' => 'TAHDCO - Create new Order',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tender_golist_active' => 'active',
            'gorders' => $gorders,
            'departments' => $departments,
            'csrf' => $this->get_csrf_nonce()
            ];*/
            
        $data['title'] = 'TAHDCO - Create new Order';
        $data['tender_menu_open'] = 'menu-open';
        $data['tender_golist_active'] = 'active';
        $data['departments'] = $departments;
       //  $data['csrf'] = $this->get_csrf_nonce();
         $data['gorders'] = $this->db->query('Select * from govt_orders order by govt_order_id ASC')->getResultArray();
         
           $worktype = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
          $data['worktype'] = $worktype;
        echo view('common/header',$data);
        echo view('tender/createGO',$data);
        echo view('common/footer');
    } 
    
    public function editGO($goid){
        
      $gorders = $this->db->query('Select * from govt_orders where govt_order_id = '.$goid.' order by govt_order_id ASC')->getResultArray();
    
        $departments = $this->db->query('Select * from departments order by department_id ASC')->getResult();
      
        $worktype = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
      $subworktype = $this->db->query('Select * from work_type where work_type_main_id = '.$gorders[0]['work_type_main_cat_id'].' order by work_type_sub ASC')->getResult();
         
        
        $data = [
            'title' => 'TAHDCO - Create new Order',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tender_golist_active' => 'active',
            'gorders' => $gorders,
            'departments' => $departments,
            'worktype' => $worktype,
             'subworktype' => $subworktype,
            'csrf' => $this->get_csrf_nonce()
            ];
       //  $data['csrf'] = $this->get_csrf_nonce();
       
       
         
        echo view('common/header',$data);
        echo view('tender/editGO',$data);
        echo view('common/footer');
    }
    
    
    
    public function submiteditGO(){
        
      $db = db_connect();
		$this->GoModel = new GoModel($db);
        
    
        
     
 $request = service('request');
      $postData = $request->getPost();
       $govt_order_id =  $this->request->getVar('govt_order_id');
        
           
                 if($file = $this->request->getFile('userfile')) {
            if ($file->isValid() && ! $file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move('../public/uploads/godocument', $newName);
            }
                 }
                //$file->move('../public/uploads//csvfile', $newName);
              
                $goamt = 0;
                $gorevisedamount = 0;
                $total_go_amount = 0;
                
            
                $goamt = number_format($this->request->getVar('go_amount'),2);
                if($this->request->getVar('go_revised_amount')!=""){
                $gorevisedamount = number_format($this->request->getVar('go_revised_amount'),2);
                }
                if(!empty($gorevisedamount))
                {
                $total_go_amount = $goamt +$gorevisedamount;
                }else{
                    $total_go_amount = $goamt; 
                }
              
               
                $data = [
            'go_number' => $this->request->getVar('go_number'),
            'govt_order_name' => $this->request->getVar('govt_order_name'),
            'go_date'  => $this->request->getVar('go_date'),
            'go_amount'  => $this->request->getVar('go_amount'),
            'go_revised_amount'  => $this->request->getVar('go_revised_amount'),
             'go_status'  => $this->request->getVar('go_status'),
            'go_final_amount'  => $total_go_amount,
            'department_id'  => $this->request->getVar('department_id'),
            'work_type_main_cat_id'  => $this->request->getVar('work_type_main_cat_id'),
            'work_type_sub_cat_id'  => implode(",",$this->request->getVar('work_type_sub_cat_id')),
             'go_attachment'  => $newName,
        ];
		 
	 

		//$result = $this->GoModel->update($data);
		$result = $this->db->table('govt_orders')->where('govt_order_id',$govt_order_id)->set($data)->update();
		if($result) {
		return redirect()->route('governmentOrders');
		} else {
		session()->setFlashdata('message', 'Record not added');
                session()->setFlashdata('alert-class', 'alert-danger');
		}
             
       
          
                 $gorders = $this->db->query('Select * from govt_orders order by govt_order_id ASC')->getResultArray();
        $departments = $this->db->query('Select * from departments order by department_id ASC')->getResult();
        
       /* $data = [
            'title' => 'TAHDCO - Create new Order',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tender_golist_active' => 'active',
            'gorders' => $gorders,
            'departments' => $departments,
            'csrf' => $this->get_csrf_nonce()
            ];*/
            
        $data['title'] = 'TAHDCO - Create new Order';
        $data['tender_menu_open'] = 'menu-open';
        $data['tender_golist_active'] = 'active';
        $data['departments'] = $departments;
       //  $data['csrf'] = $this->get_csrf_nonce();
         $data['gorders'] = $this->db->query('Select * from govt_orders where govt_order_id = '.$govt_order_id)->getResultArray();
        echo view('common/header',$data);
        echo view('tender/editGO',$data);
        echo view('common/footer');
    }
 
// add user form
    public function create(){
         $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
         helper(['form']);
      
         
        $db = \Config\Database::connect();
        $data['title'] = 'TAHDCO - Tender Initiation';
        $data['BA_menu_open'] = 'menu-open';
        $data['tender_initiate_active'] = 'active';
        $data['golist'] = $db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
        $data['workType'] = $db->query('select * from work_type order by work_type_id ASC')->getResult();
        $data['bidType'] = $db->query('select * from bid_type order by bid_type_id ASC')->getResult();
        $data['districts'] = $db->query('select * from districts order by district_name ASC')->getResult();
        $data['divisions'] = $db->query('select * from divisions order by division_name ASC')->getResult();
        $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
        $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
          
        $tenderData =   $session->get($tenderData);
        $data['tenderData'] = $tenderData;
         if (!empty($tenderData['tender_initiation_id']) && !empty($tenderData['govt_order_id']) && !empty($tenderData['department_id'])) {  
            $data['tender_initiation'] = $this->db->query('Select * from tender_initiation where department_id='.$tenderData['department_id'].' AND tender_govt_id='.$tenderData['govt_order_id'])->getResult();      
         $data['goInfo'] = $db->query('select * from govt_orders where govt_order_id='.$tenderData['govt_order_id'])->getResultArray();
             
         }
        echo view('common/header',$data);
        echo view('tender/initiate',$data);
        echo view('common/footer');
    }
    public function getGOdetails($goId){
        
        $data['goInfo'] = $this->db->query('select * from govt_orders where govt_order_id='.$goId)->getResultArray();
         echo view('tender/ajaxGOInfo',$data);
         
    }
    public function viewCart()
    {
        
        $session = session();
          $data['BA_menu_open'] = 'menu-open';
        $data['BA_menu_active'] = 'active';
        $data['golist'] = $this->db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
        $data['workType'] = $this->db->query('select * from work_type order by work_type_id ASC')->getResult();
        $data['bidType'] = $this->db->query('select * from bid_type order by bid_type_id ASC')->getResult();
        $data['districts'] = $this->db->query('select * from districts order by district_name ASC')->getResult();
        $data['divisions'] = $this->db->query('select * from divisions order by division_name ASC')->getResult();
        $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
         $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
        
       $tenderData =   $session->get($tenderData);
        $data['tenderData'] = $tenderData;
         if (!empty($tenderData['tender_initiation_id']) && !empty($tenderData['govt_order_id']) && !empty($tenderData['department_id'])) {  
            $data['tender_initiation'] = $this->db->query('Select * from tender_initiation where department_id='.$tenderData['department_id'].' AND tender_govt_id='.$tenderData['govt_order_id'])->getResult();      
         $data['goInfo'] = $this->db->query('select * from govt_orders where govt_order_id='.$tenderData['govt_order_id'])->getResultArray();
           $data['departmentInfo'] = $this->db->query('select * from departments where department_id='.$tenderData['department_id'])->getResultArray();
             
         }
        
          echo view('common/header',$data);
        echo view('tender/cart',$data);
        echo view('common/footer');
    }
    
    
    public function reports()
    {
        
        $session = session();
          $data['title'] = 'TAHDCO - Reports';   
        $data['reports'] = 'active';
        $data['golist'] = $this->db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
        $data['workType'] = $this->db->query('select * from work_type order by work_type_id ASC')->getResult();
        $data['bidType'] = $this->db->query('select * from bid_type order by bid_type_id ASC')->getResult();
        $data['districts'] = $this->db->query('select * from districts order by district_name ASC')->getResult();
        $data['divisions'] = $this->db->query('select * from divisions order by division_name ASC')->getResult();
        $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
       $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
        
    
            $data['tender_initiation'] = $this->db->query('Select * from tender_initiation')->getNumRows();      
        // $data['goInfo'] = $this->db->query('select * from govt_orders where govt_order_id='.$tenderData['govt_order_id'])->getResultArray();
        //   $data['departmentInfo'] = $this->db->query('select * from departments where department_id='.$tenderData['department_id'])->getResultArray();
              
        
          echo view('common/header',$data);
        echo view('tender/reports',$data);
        echo view('common/footer');
    }
    
    public function create1(){
         $session = session();
          $data['title'] = 'TAHDCO - Tender Initiation';
        $data['BA_menu_open'] = 'menu-open';
        $data['tender_initiate_active'] = 'active'; 
        echo view('common/header',$data);
        echo view('tender/boqtest',$data);
        echo view('common/footer');
    }
     public function submitTenderInitiation1(){
        helper(['form']);
        $request = service('request'); 
      $postData = $request->getPost();
      pr($postData);
      die();
     }
    
    public function submitTenderInitiation(){
        helper(['form']);
        $request = service('request'); 
      $postData = $request->getPost();
      $session = session();
     
       $db = \Config\Database::connect();
       $data['title'] = 'TAHDCO - Tender Initiation';
        $data['BA_menu_open'] = 'menu-open';
        $data['BA_menu_active'] = 'active';
        $data['golist'] = $this->db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
        $data['workType'] = $this->db->query('select * from work_type order by work_type_id ASC')->getResult();
        $data['bidType'] = $this->db->query('select * from bid_type order by bid_type_id ASC')->getResult();
        $data['districts'] = $this->db->query('select * from districts order by district_name ASC')->getResult();
        $data['divisions'] = $this->db->query('select * from divisions order by division_name ASC')->getResult();
        $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
         $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
        $tenderData =   $session->get($tenderData);
        $data['tenderData'] = $tenderData;
         if (!empty($tenderData['tender_initiation_id']) && !empty($tenderData['govt_order_id']) && !empty($tenderData['department_id'])) {  
            $data['tender_initiation'] = $this->db->query('Select * from tender_initiation where department_id='.$tenderData['department_id'].' AND tender_govt_id='.$tenderData['govt_order_id'])->getResult();      
         $data['goInfo'] = $db->query('select * from govt_orders where govt_order_id='.$tenderData['govt_order_id'])->getResultArray();
             
         }
      
      
      
        
         if($postData['tender_bid_type']==2){
        
      $rules = [
             'department_id' => [
                "label" => "Department", 
                "rules" => "required"
            ],
             'tender_govt_id' => [
                "label" => "GO detail", 
                "rules" => "required"
            ],
             'tender_division' => [
                "label" => "Tender Division", 
                "rules" => "required"
            ],
               'tender_district' => [
                "label" => "Tender District", 
                "rules" => "required"
            ],
                'work_type_main_cat_id' => [
                "label" => "Work Type", 
                "rules" => "required"
            ],
                 'work_type_sub_cat_id' => [
                "label" => "Sub Work type", 
                "rules" => "required"
            ],
            
          'tender_id' => [
                "label" => "Tender ID", 
                "rules" => "required"
            ],
            'tender_title' => [
                "label" => "Tender Title", 
                "rules" => "required"
            ],
            'tender_emd' => [
                "label" => "EMD Cost", 
                "rules" => "required"
            ],
             'tender_boq_amount' => [
                "label" => "BOQ Amount", 
                 "rules" => "required"
            ],
           'tender_announcement_date' => [
                "label" => "Tender announcement date", 
                "rules" => "required"
            ],
            
            'tender_publication_date_on_portal' => [
                "label" => "Tender publication", 
                "rules" => "required"
            ],
            
            'tender_available_to_date' => [
                "label" => "Tender available date", 
                "rules" => "required"
            ],
            
            
            'tender_last_date_submission' => [
                "label" => "Tender last date of submission",
                "rules" => "required"
            ],
             
          'tender_boq_document' => [
                'uploaded[tender_boq_document]' 
                
            ],
            
            'tender_document' => [
                'uploaded[tender_document]' 
            ],
            
                'tender_drawings_document' => [
               'uploaded[tender_drawings_document]' 
            ],
            
            'tender_conditions_document' => [
                'uploaded[tender_conditions_document]' 
            ],
            
           'tender_financial_bid_opening_date' => [
                "label" => "Financial Bid opening date", 
                "rules" => "required"
            ],
            'tender_financial_bid_end_date' => [
                "label" => "Technical Financial Bid end date", 
                "rules" => "required"
            ],
          
          ];
        } else{
            
             $rules = [
             'department_id' => [
                "label" => "Department", 
                "rules" => "required"
            ],
             'tender_govt_id' => [
                "label" => "GO detail", 
                "rules" => "required"
            ],
             'tender_division' => [
                "label" => "Tender Division", 
                "rules" => "required"
            ],
               'tender_district' => [
                "label" => "Tender District", 
                "rules" => "required"
            ],
                'work_type_main_cat_id' => [
                "label" => "Work Type", 
                "rules" => "required"
            ],
                 'work_type_sub_cat_id' => [
                "label" => "Sub Work type", 
                "rules" => "required"
            ],
            
            'tender_id' => [
                "label" => "Tender ID", 
                "rules" => "required"
            ],
            'tender_title' => [
                "label" => "Tender Title", 
                "rules" => "required"
            ],
            'tender_emd' => [
                "label" => "EMD Cost", 
                "rules" => "required"
            ],
             'tender_boq_amount' => [
                "label" => "BOQ Amount", 
                 "rules" => "required"
            ],
           'tender_announcement_date' => [
                "label" => "Tender announcement date", 
                "rules" => "required"
            ],
            
            'tender_publication_date_on_portal' => [
                "label" => "Tender publication", 
                "rules" => "required"
            ],
            
            'tender_available_to_date' => [
                "label" => "Tender available date", 
                "rules" => "required"
            ],
           'tender_last_date_submission' => [
                "label" => "Tender last date of submission",
                "rules" => "required"
            ],
             'tender_opening_date' => [
                "label" => "Tender opening date", 
                "rules" => "required"
            ],
            
            'tender_boq_document' => [
                'uploaded[tender_boq_document]' 
                
            ],
            
            'tender_document' => [
                'uploaded[tender_document]' 
            ],
            
                'tender_drawings_document' => [
               'uploaded[tender_drawings_document]' 
            ],
            
            'tender_conditions_document' => [
                'uploaded[tender_conditions_document]' 
            ],
       ];
            
        }
            
            if($this->validate($rules)){
       $tenderInitiateModel = new TenderInitiationModel();
         $division = $this->getDivisionName($postData['tender_division']);
                $district = $this->getDistrictName($postData['tender_district']);
                
                
            $div3 = strtoupper(substr($division,0,3));
            $dis3 = strtoupper(substr($district,0,3));
          $postData['tender_ref_number'] = 'THADCO/TDRREF/'.$div3.'/'.$dis3.'/'.rand ( 11111 , 99999 );
          
         $tenderInitiateModel->insert($postData);
       $last_insert_id = $tenderInitiateModel->getInsertID();
       
       
             /* Start tender_boq_document Document upload */ 
            if($this->request->getFile('tender_boq_document')) {
                 $boq = $this->request->getFile('tender_boq_document');
                 if ($boq->isValid() && ! $boq->hasMoved()){
                 $boqName = 'BOQ_'.$boq->getRandomName();
                  $boq->move('../public/uploads/BOQ', $boqName);
                
                  $boq1 = [
              'tender_id' => $last_insert_id,
              'document_name' => $boqName,
              'path' => 'uploads/BOQ',
              'reference_type' => 'tender_initiation',
              'document_type' => 'boq',
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('tender_documents')->insert($boq1);
             }
            }
             /* EOF tender_boq_document Document upload */ 
             
             
                /* Start tender_document Document upload */ 
            if($this->request->getFile('tender_document')) {
                 $tenderDocument = $this->request->getFile('tender_document');
                 if ($tenderDocument->isValid() && ! $tenderDocument->hasMoved()){
                 $tenderdocName = 'tenderDocument'.$tenderDocument->getRandomName();
                
                   $tenderDocument->move('../public/uploads/Tender', $tenderdocName);
                 $tenderDoc1 = [
              'tender_id' => $last_insert_id,
              'document_name' => $tenderdocName,
              'path' => 'uploads/Tender',
              'reference_type' => 'tender_initiation',
              'document_type' => 'tender',
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('tender_documents')->insert($tenderDoc1);
              
             }
            }
             /* EOF tender_document Document upload */ 
             
               /* Start tender_drawings_document Document upload */ 
            if($this->request->getFile('tender_drawings_document')) {
                 $tenderDrawing = $this->request->getFile('tender_drawings_document');
                 if ($tenderDrawing->isValid() && ! $tenderDrawing->hasMoved()){
                 $tenderDrawingName = 'tenderDrawing_'.$tenderDrawing->getRandomName();
                
                  $tenderDrawing->move('../public/uploads/drawings', $tenderDrawingName);
                 
                  $tenderDrawing1 = [
              'tender_id' => $last_insert_id,
              'document_name' => $tenderDrawingName,
              'path' => 'uploads/drawings',
              'reference_type' => 'tender_initiation',
              'document_type' => 'drawings',
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('tender_documents')->insert($tenderDrawing1);
             }
            }
             /* EOF tender_drawings_document Document upload */ 
             
             
               /* Start tender_conditions_document Document upload */ 
            if($this->request->getFile('tender_conditions_document')) {
                 $tenderConditions = $this->request->getFile('tender_conditions_document');
                 if ($tenderConditions->isValid() && ! $tenderConditions->hasMoved()){
                 $tenderConditionsName = 'tenderConditions_'.$tenderConditions->getRandomName();
              
                  $tenderConditions->move('../public/uploads/conditions', $tenderConditionsName);
                   $tenderConditions1 = [
              'tender_id' => $last_insert_id,
              'document_name' => $tenderConditionsName,
              'path' => 'uploads/conditions',
              'reference_type' => 'tender_initiation',
              'document_type' => 'conditions',
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('tender_documents')->insert($tenderConditions1);
                 
                 
             }
            }
             /* EOF tender_conditions_document Document upload */ 
             
               /* Start tender_rfp_document Document upload */ 
            if($this->request->getFile('tender_rfp_document')) {
                 $rfpDoc = $this->request->getFile('tender_rfp_document');
                 if ($rfpDoc->isValid() && ! $rfpDoc->hasMoved()){
                 $rfpName = 'rfpDoc_'.$rfpDoc->getRandomName();
               
            $rfpDoc->move('../public/uploads/RFP', $rfpName);      
                 $rfpDoc1 = [
              'tender_id' => $last_insert_id,
              'document_name' => $rfpName,
              'path' => 'uploads/RFP',
              'reference_type' => 'tender_initiation',
              'document_type' => 'rfp',
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('tender_documents')->insert($rfpDoc1);
              
             }
            }
             /* EOF tender_rfp_document Document upload */ 
             
               /* Start tender_paper_ad_document Document upload */ 
            if($this->request->getFile('tender_paper_ad_document')) {
                 $paperAd = $this->request->getFile('tender_paper_ad_document');
                 if ($paperAd->isValid() && ! $paperAd->hasMoved()){
                 $paperAdName = 'paperAd_'.$paperAd->getRandomName();
            
                  $paperAd->move('../public/uploads/paperAd', $paperAdName); 
                 
                  $paperAd1 = [
              'tender_id' => $last_insert_id,
              'document_name' => $paperAdName,
              'path' => 'uploads/paperAd',
              'reference_type' => 'tender_initiation',
              'document_type' => 'paperAd',
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('tender_documents')->insert($paperAd1);
              
             }
            }
             /* EOF tender_paper_ad_document Document upload */ 
             
             
                
           /* multiple file upload */      
         if($this->request->getFileMultiple('other_tender_documents'))
        {
            $files = $this->request->getFileMultiple('other_tender_documents');
 
            foreach ($files as $file) {
 
                if ($file->isValid() && ! $file->hasMoved())
                {
                    $newName1 = 'other_tender_documents_'.$file->getRandomName();
                   
                     $file->move('../public/uploads/otherTender', $newName1); 
                    
                    $otd = [
              'tender_id' => $last_insert_id,
              'document_name' => $newName1,
              'path' => 'uploads/otherTender',
              'reference_type' => 'tender_initiation',
              'document_type' => 'otherTenderDocs',
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('tender_documents')->insert($otd);
              
              
                   /* $data = [
                        'filename' => $file->getClientName(),
                        'filepath' => 'uploads/otherTender/' . $newName,
                        'type' => $file->getClientExtension()
                    ];*/
                  //  $fileUploadModel = new FileUploadModel();
                //    $fileUploadModel->save($data);
                  //  $filesUploaded++;
                }
                 
            }
 
        } 
 
        /* if($filesUploaded <= 0) {
            return redirect()->back()->with('error', 'Choose files to upload.');
        } 
  /* multiple file upload */
       // return redirect()->back()->with('success', $filesUploaded . ' File/s uploaded successfully.');
 
    
    
     
       
       
     
       
       $boqcount = $postData['totalitems'];
       for($i=0;$i<$boqcount;$i++){
           
          $data1[$i] = [
              'tender_initiation_id' => $last_insert_id,
              'department_id' => $postData['department_id'],
              'govt_order_id' =>$postData['tender_govt_id'],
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
 

 
		$this->db->table('boq_materials')->insert($data1[$i]);
	 
       }
      
     
$tenderData = [
    'department_id'  => $postData['department_id'],
    'govt_order_id'     => $postData['tender_govt_id'],
    'tender_initiation_id' => $last_insert_id,
];

$session->set($tenderData);
 
     return redirect()->route('tender/create');        
            }else{
                
                $data['validation'] = $this->validator;
            $data['postdata'] = $postData;
             
          echo view('common/header',$data);
        echo view('tender/initiate',$data);
         echo view('common/footer');
                
            }
          
       //
  
    
    }
     
    
     public function getDistrict($divisionId){
        $db = \Config\Database::connect();
        // $data['divisions'] = $db->query('select * from districts order by district_name ASC')->getResult();
        $data['districts'] = $db->query("select * from districts Where division_id = '".$divisionId."' order by district_name ASC")->getResultArray();
        
        return json_encode($data['districts']);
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
   
   public function viewTendersByGO($goId=""){
        $data = [
            'title' => 'TAHDCO - GO list',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tender_golist_active' => 'active',
             
            ];
       
       if(!empty($goId)){
      $data['goInfo'] = $this->db->query('select * from govt_orders where govt_order_id='.$goId)->getResultArray();
                     $data['tender_initiation'] = $this->db->query('select * from tender_initiation where tender_govt_id='.$goId)->getResult();
       }else{
           
           $data['tender_initiation'] = "";
       }
      
       
         echo view('common/header',$data);
        echo view('tender/viewTendersByGO',$data);
        echo view('common/footer');
   }
   
   
    public function awardConfirmation(){
        $data = [
            'title' => 'TAHDCO - Award Confirmation',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tender_award_confirmation' => 'active',
             
            ];
    
  $tenderAwarded =   $this->db->query("select * from tender_session_info where session_step_name = 'tender_award'")->getResult();
 
  if($tenderAwarded){
           foreach($tenderAwarded as $ta){
             $tender[] = getTenderDetails($ta->tender_id);
           }
       $data['tender_initiation'] = $tender;    
  }else{
      $data['tender_initiation'] = "";
  }
    
      //  pr($data['tender_initiation']); die();
         echo view('common/header',$data);
        echo view('tender/awardConfirmation',$data);
        echo view('common/footer');
   }
   
   
   public function assignTenderstoContractors(){ // Publish Tenders from View cart page or View Tenders by GO page
       $request = service('request');
      $postData = $request->getPost();
     
      $tenderIds = $postData['tenderIds'];
      if($tenderIds){
     //  pr($tenderIds);
      for($i=0;$i<count($tenderIds);$i++){
          $details = explode("_",$tenderIds[$i]);
        //  pr($details );
          $tenderId = $details[0];
          $bidType = $details[1];
          $division = $details[2];
          $district = $details[3];
          
           $tenderDetails =  $this->db->query('select * from tender_initiation where tender_initiation_id ='.$tenderId)->getResult();
           $tenderDetails = $tenderDetails[0];
          $boqmount = $tenderDetails->tender_boq_amount;
          $bidType = $tenderDetails->tender_bid_type;
         
          
          /*    1.div distr
      2 bid type < 2c 
       3 match boq amount - category , class 
       
        CATEGORY (A) - CLASS 1    * > 2C
        CATEGORY (B) - CLASS 2,3  * > 75L AND < 2C
        CATEGORY (C) - CLASS 4,5  * < 75L
       
       */
       // echo 'select contractor_id from contractors where contractor_division ='.$division. ' AND contractor_district = '.$district;
     
     $contractorlevel1Check = $this->db->query('select contractor_id from contractors where contractor_division ='.$division. ' AND contractor_district = '.$district)->getNumRows();
      
        //pr(count($contractorlevel1Check));  die();
   //  if($contractorlevel1Check){
          /* if($boqmount >= 20000000){
          // $Conclass = 1 - A;
             $contractorDetails =  $this->db->query('select * from contractors where contractor_status = 1 AND contractor_category = 1 AND contractor_class = 1')->getResult();
      }
      if($boqmount < 20000000){
          //$Conclass = '2,3 - B';
             // $contractorDetails = $this->db->query('select * from contractors where contractor_division ='.$division. ' AND (contractor_category = 1 OR contractor_category = 2) AND (contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3)')->getResult();
                  
        if($boqmount < 2500000){
        // $Conclass = '4,5 - C';
                $contractorDetails = $this->db->query('select * from contractors where 
                contractor_division ='.$division. ' 
                AND (contractor_category = 1 
                OR contractor_category = 2 
                OR contractor_category = 3)')->getResult();
         
            }else{
                
                    $contractorDetails = $this->db->query('select * from contractors where 
                    contractor_division ='.$division. ' 
                    AND (contractor_category = 1 
                    OR contractor_category = 2) 
                    AND (contractor_class = 1 
                    OR contractor_class = 2 
                    OR contractor_class = 3)')->getResult();
            }
      
          
          
      }*/
      
      
      
      /* New contractros assign based on category and class apr 7*/
      
      
     if($boqmount <= 600000){
          // class - 5,4,3,2,1  within division/district
             $contractorDetails = $this->db->query('select * from contractors where contractor_division ='.$division. ' AND (contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3 OR contractor_class = 4 OR contractor_class = 5)')->getResult();
      }
      if($boqmount > 600000 && $boqmount <= 1500000){
        // class 4,3,2,1 within division/district
              $contractorDetails = $this->db->query('select * from contractors where contractor_division ='.$division. ' AND (contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3 OR contractor_class = 4)')->getResult();
      }  
      
      
       if($boqmount > 1500000 && $boqmount <= 3000000){
        // class 3,2,1 within division/district
              $contractorDetails = $this->db->query('select * from contractors where contractor_division ='.$division. ' AND (contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3)')->getResult();
      }  
      
      
       if($boqmount > 3000000 && $boqmount <= 7500000){
            // class 2,1 within division/district
              $contractorDetails = $this->db->query('select * from contractors where contractor_division ='.$division. ' AND (contractor_class = 1 OR contractor_class = 2)')->getResult();
      } 
      
       if($boqmount > 7500000){
           
           if($boqmount > 7500000 && $boqmount < 20000000){
            // class 1 within division/district
              $contractorDetails = $this->db->query('select * from contractors where contractor_division ='.$division. ' AND contractor_class = 1')->getResult();
      
           }else{ // above 2 crore 
             // global for class 1   
             $contractorDetails = $this->db->query('select * from contractors where contractor_class = 1')->getResult();   
           }
        } 
        
      
          
          
     
      
      
      /* New contractros assign based on category and class apr 7*/
    
      
      
       if($contractorDetails){
         //   echo 'TENDER REF NUMBER'.$tenderDetails->tender_ref_number;
            
            foreach($contractorDetails as $conDetails){
           
                   $contractorTenders = [
              'tender_id' => 	$tenderDetails->tender_initiation_id,
              'contractor_id' => $conDetails->contractor_id,
              'tender_assigned' => 1 ,
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('contractors_tenders')->insert($contractorTenders);
              
              $contractoDetails = getContractorDetails($conDetails->contractor_id);
              $tenderDetails = getTenderDetails($tenderDetails->tender_initiation_id);
              
              // Send  notification mail to contractors with tender details 
              
                $mail_message='Dear '.$contractoDetails->contractor_name.','. "\r\n";
                $mail_message.='You can elegible to apply for this tender  : '.ucwords($tenderDetails->tender_title)."\r\n";
                $mail_message.='<br>Thanks & Regards';
                $mail_message.='<br>TAHDCO Admin';  
		 		$email = \Config\Services::email();
                $email->setFrom('notifications@etender.pixoustech.com', 'TAHDCO aDMIN');
                $email->setTo('senthiljii@gmail.com');
                $email->setCC(trim($contractoDetails->contractor_email));
                $email->setBCC('gokila.g@gmail.com');
                
                $email->setSubject('TAHDCO :: New Tender is available for you to apply');
                $email->setMessage($mail_message);
                
               // $email->send();
            }
           // pr($contractorTenders);
            
        }else{
            echo 'No contractors_level2';
        }
         
    /* }else{
        
            echo 'No contractors_level1';
       
         
     }*/
       
        
         // contractor_division
         //	contractor_district
         // contractor_category
         //contractor_class
         
          //$getContractors = $this->db->query('select * from tender_initiation where tender_initiation_id='.$tenderId)->getRow()->tender_ref_number;
          echo '<br>';
       
   
      }
      }else{
          echo "No Tenders to publish";
      }
     return redirect()->route('publishedTenders');
       
   }
   
   
   
  
   
   public function publishedTenders(){
        $data = [
            'title' => 'TAHDCO - Published Tenders',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'publishedTenders' => 'active',
             
            ];
            $cntTenders = $this->db->query("select a.tender_initiation_id,MAX(a.tender_id) from tender_initiation a join contractors_tenders b on a.tender_initiation_id = b.tender_id group by b.tender_id")->getNumRows();
            if($cntTenders){
                $tendersList = $this->db->query("select b.created_at,a.tender_boq_amount,a.tender_title,a.tender_ref_number,a.tender_initiation_id,MAX(a.tender_id) from tender_initiation a join contractors_tenders b on a.tender_initiation_id = b.tender_id group by b.tender_id order by b.created_at DESC")->getResult();
               // pr($tendersList);
                $data['tender_initiation'] = $tendersList;
                for($i=0;$i<count($tendersList);$i++)
                {
                    $contractors = $this->db->query("Select contractor_id from contractors_tenders where tender_id=".$tendersList[$i]->tender_initiation_id)->getResult();
                    if($contractors){
                      $data['tender_initiation'][$i]->assignedContractors =  $contractors;
                    }else{
                      $data['tender_initiation'][$i]->assignedContractors =  "";  
                    }
                }
             
            }else{
                $data['tender_initiation'] = "";
            }
         echo view('common/header',$data);
        echo view('tender/publishedTenders',$data);
        echo view('common/footer');
   }
   public function openTendersList(){
        $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
         helper(['form']);
      
         
        $db = \Config\Database::connect();
        $data['title'] = 'TAHDCO - Tender Initiation';
        $data['BA_menu_open'] = 'menu-open';
        $data['openTender'] = 'active';
        $data['golist'] = $db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
        $data['workType'] = $db->query('select * from work_type order by work_type_id ASC')->getResult();
        $data['bidType'] = $db->query('select * from bid_type order by bid_type_id ASC')->getResult();
        $data['districts'] = $db->query('select * from districts order by district_name ASC')->getResult();
        $data['divisions'] = $db->query('select * from divisions order by division_name ASC')->getResult();
        $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
       $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
        $tenderData =   $session->get($tenderData);
        $data['tenderData'] = $tenderData;
         
          //  $data['tender_initiation'] = $this->db->query('Select * from tender_initiation where DATEDIFF(NOW(), tender_opening_date) <= 7')->getResult();      
            // $data['tender_initiation'] = $this->db->query('Select * from tender_initiation where DATEDIFF(NOW(), tender_opening_date) <= 7 or DATEDIFF(NOW(), tender_financial_bid_opening_date) <=7')->getResult(); 
              $data['tender_initiation'] = $this->db->query('Select a.* from tender_initiation a left join tender_opened b on a.tender_initiation_id = b.tender_id where DATEDIFF(NOW(), a.tender_opening_date) <= 7 or DATEDIFF(NOW(), a.tender_financial_bid_opening_date) <=7 order by b.tender_opened_status DESC')->getResult(); 
       
           
         
        echo view('common/header',$data);
        echo view('tender/openTendersList',$data);
        echo view('common/footer');
       
   }
   
   
   public function viewAndopenSession($id){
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
 
        $data['title'] = 'TAHDCO - Tender Open and Award';
        $data['BA_menu_open'] = 'menu-open';
        $data['openTender'] = 'active';
        
          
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
        echo view('tender/viewAndopenSession',$data);
        echo view('common/footer');
       
   }
   
   
   /* Ajax open session and load bidders who applied for tender */
   public function ajaxOpenSession($id){
    $data['title'] = 'TAHDCO - Tender Initiation';
        $data['BA_menu_open'] = 'menu-open';
        $data['openTender'] = 'active';
        $session = session();
        
        $sess = getTenderDetails($id);
    
        
/*tender_id 
tender_division
tender_district
tender_bid_type
tender_opened_datetime
tender_opened_status
tender_closed_datetime
tender_opened_by
created_at 
is_awarded 
awarded_to 
updated_at */
  
        
        	$query = $this->db->query('select * from tender_opened where tender_id = '.$id)->getResult();	
	if(count($query)){
	    
	     $data = [
         'tender_opened_status' => 1,
          
          ];
          
        $this->db->table('tender_opened')->where('tender_opened_pk',$query[0]->tender_opened_pk)->set($data)->update();
	}else{
	      $tenderData = [
        'tender_id' => $id,
        'tender_division' => $sess->tender_division,
        'tender_district' => $sess->tender_district,
        'tender_bid_type' => $sess->tender_bid_type,
        'tender_opened_datetime' => date('Y-m-d H:i:s'),
        'tender_opened_status' => 1,
        'tender_opened_by' => $this->session->id
        
        
        ];
        $openedid= $this->db->table('tender_opened')->insert($tenderData);
	}
        
        
       
         
         
             
        $newdata = [
    'tenderID'  => $id,
    'tenderDivision' => $sess->tender_division,
    'tenderDistrict' => $sess->tender_district,
    'tenderBidType' => $sess->tender_bid_type,
    'tenderopenedId' =>$openedid
   
];

$session->set($newdata);
           
      //  echo view('tender/ajaxListBidders',$data);
        
       
   }
   
   
   /* Ajax open session and load bidders who applied for tender */
   public function ajaxCloseSession($id){
    
        $session = session();
        $sess = getTenderDetails($id);
       
        
/*tender_id 
tender_division
tender_district
tender_bid_type
tender_opened_datetime
tender_opened_status
tender_closed_datetime
tender_opened_by
created_at 
is_awarded 
awarded_to 
updated_at */
    $tenderData = [
       
        'tender_closed_datetime' => date('Y-m-d H:i:s'),
        'tender_opened_status' => 0,
        'tender_closed_by' => $this->session->id,
        'updated_at' => date('Y-m-d H:i:s')
        
        ];
      //$session->set($newdata);
        $this->db->table('tender_opened')->where('tender_id',$id)->set($tenderData)->update();
        // $this->db->table('tender_opened')->insert($tenderData);
           
      //  echo view('tender/ajaxListBidders',$data);
        
       
   }
   
   /* ajax post technical documents data*/
   
   public function ajaxPostTechnicaldocumentsinfo(){
       //$request = service('request');
      $postData = $this->request->getPost();
     
  		$query = $this->db->query('select * from tender_session_info where contractor_id ='.$postData['contractorID']. ' AND tender_id = '.$postData['tenderID']. ' AND session_step_name = "technical_documents"')->getResult();	
	if(count($query)){
	    
	     $data = [
         'tender_id' => $postData['tenderID'],
         'contractor_id' => $postData['contractorID'],
         'tender_opened_id' => $postData['tendersessionID'],
         'session_step_name' => $postData['sessionStep'],
         'session_step_details' => json_encode($postData),
          'updated_by' => $this->session->id,
          
          ];
          
        $this->db->table('tender_session_info')->where('session_info_id',$query[0]->session_info_id)->set($data)->update();
	}else{
	     $data = [
         'tender_id' => $postData['tenderID'],
         'contractor_id' => $postData['contractorID'],
         'tender_opened_id' => $postData['tendersessionID'],
         'session_step_name' => $postData['sessionStep'],
         'session_step_details' => json_encode($postData),
          'created_by' => $this->session->id,
          
          ];
        $openedid= $this->db->table('tender_session_info')->insert($data);
	}
      	echo "true";
   }
   
   
    public function ajaxPostTechnicaldocumentsinfoPublish(){
      
      $postData =  $_POST;
    
     
 		$query = $this->db->query('select * from tender_session_info where contractor_id ='.$postData['contractorID']. ' AND tender_id = '.$postData['tenderID']. ' AND session_step_name = "technical_documents"')->getResult();	
	if(count($query)){
	    
	     $data = [
         'is_published' => 1
         ];
          
        $this->db->table('tender_session_info')->where('session_info_id',$query[0]->session_info_id)->set($data)->update();
	}  
      	echo "true";
   }
   
   
   /* Proceed to finalcials post AJAX call */
   
   
   public function ajaxPostProceedFinancials(){
       //$request = service('request');
      $postData = $this->request->getPost();
      
  		$query = $this->db->query('select * from tender_session_info where contractor_id ='.$postData['contractorID']. ' AND tender_id = '.$postData['tenderID']. ' AND session_step_name = "proceed_financial"')->getResult();	
	if(count($query)){
	    
	     $data = [
         'tender_id' => $postData['tenderID'],
         'contractor_id' => $postData['contractorID'],
         'tender_opened_id' => $postData['tendersessionID'],
         'session_step_name' => $postData['sessionStep'],
         'session_step_details' => json_encode($postData),
          'is_published' => 1,
          'updated_by' => $this->session->id,
          
          ];
          
        $this->db->table('tender_session_info')->where('session_info_id',$query[0]->session_info_id)->set($data)->update();
	}else{
	     $data = [
         'tender_id' => $postData['tenderID'],
         'contractor_id' => $postData['contractorID'],
         'tender_opened_id' => $postData['tendersessionID'],
         'session_step_name' => $postData['sessionStep'],
         'session_step_details' => json_encode($postData),
          'is_published' => 1,
          'created_by' => $this->session->id,
          
          ];
        $openedid= $this->db->table('tender_session_info')->insert($data);
	}
      	echo "true";
   }
   
   
   
    public function ajaxPostProceedFinancialsPublish(){
      
      $postData =  $_POST;
    
     
 		$query = $this->db->query('select * from tender_session_info where contractor_id ='.$postData['contractorID']. ' AND tender_id = '.$postData['tenderID']. ' AND session_step_name = "proceed_financial"')->getResult();	
	if(count($query)){
	    
	     $data = [
         'is_published' => 1
         ];
          
        $this->db->table('tender_session_info')->where('session_info_id',$query[0]->session_info_id)->set($data)->update();
	}  
		echo "true";
      
   }
   
   
   
   
    public function ajaxPostFinancialBid(){
       //$request = service('request');
      $postData = $this->request->getPost();
      
  		$query = $this->db->query('select * from tender_session_info where contractor_id ='.$postData['contractorID']. ' AND tender_id = '.$postData['tenderID']. ' AND session_step_name = "financial_bid"')->getResult();	
	if(count($query)){
	    
	     $data = [
         'tender_id' => $postData['tenderID'],
         'contractor_id' => $postData['contractorID'],
         'tender_opened_id' => $postData['tendersessionID'],
         'session_step_name' => $postData['sessionStep'],
          'is_published' => 1,
         'session_step_details' => json_encode($postData),
          'updated_by' => $this->session->id,
          
          ];
          
        $this->db->table('tender_session_info')->where('session_info_id',$query[0]->session_info_id)->set($data)->update();
	}else{
	     $data = [
         'tender_id' => $postData['tenderID'],
         'contractor_id' => $postData['contractorID'],
         'tender_opened_id' => $postData['tendersessionID'],
         'session_step_name' => $postData['sessionStep'],
         'session_step_details' => json_encode($postData),
          'is_published' => 1,
          'created_by' => $this->session->id,
          
          ];
        $openedid= $this->db->table('tender_session_info')->insert($data);
	}
	echo "true";
     
   }
   
   /* Award tender */
   
    public function ajaxawardTender(){
       //$request = service('request');
      $postData = $this->request->getPost();
      echo json_encode($postData);
  		$query = $this->db->query('select * from tender_session_info where contractor_id ='.$postData['contractorID']. ' AND tender_id = '.$postData['tenderID']. ' AND session_step_name = "tender_award"')->getResult();	
	if(count($query)){
	    
	     $data = [
         'tender_id' => $postData['tenderID'],
         'contractor_id' => $postData['contractorID'],
         'tender_opened_id' => $postData['tendersessionID'],
         'session_step_name' => 'tender_award',
          'is_published' => 1,
         'session_step_details' => json_encode($postData),
          'updated_by' => $this->session->id,
          
          ];
          
        $this->db->table('tender_session_info')->where('session_info_id',$query[0]->session_info_id)->set($data)->update();
	}else{
	     $data = [
         'tender_id' => $postData['tenderID'],
         'contractor_id' => $postData['contractorID'],
         'tender_opened_id' => $postData['tendersessionID'],
         'session_step_name' => 'tender_award',
          'is_published' => 1,
         'session_step_details' => json_encode($postData),
          'created_by' => $this->session->id,
          
          ];
        $openedid= $this->db->table('tender_session_info')->insert($data);
	}
      	echo "true";
   }
   
   
   
   public function store(){
         helper(['form']); 
      $request = service('request');
      $postData = $request->getPost();

      if(isset($postData['submit'])){
          
         

        $rules = [
            'contractor_name' => 'required|min_length[3]',
            'contractor_email' => 'required|valid_email',
            'contractor_mobile' => 'required|numeric|max_length[10]'
        ];
          
        if($this->validate($rules)){
          
           $contractorsModel = new ContractorsModel();

          /*  $data = [
               'name' => $postData['contractor_name'],
               'description' => $postData['description']
            ];*/

            ## Insert Record
            if($contractorsModel->insert($postData)){
               session()->setFlashdata('message', 'Added Successfully!');
               session()->setFlashdata('alert-class', 'alert-success');

               return redirect()->route('Contractors'); 
            }else{
               session()->setFlashdata('message', 'Data not saved!');
               session()->setFlashdata('alert-class', 'alert-danger');

               return redirect()->route('contractors/create')->withInput(); 
            }  
        }else{
            $data['validation'] = $this->validator;
             echo view('common/header',$data);
        echo view('contractors/create',$data);
         echo view('common/footer');
             
        }        
         

         
      }

   }

   public function edit($id = 0){

     $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
       
      
        helper(['form']);
       $tenderDetails = getTenderDetails($id);
         
        $db = \Config\Database::connect();
        $data['title'] = 'TAHDCO - Tender Initiation';
        $data['BA_menu_open'] = 'menu-open';
        $data['tender_initiate_active'] = 'active';
        $data['golist'] = $db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
        $data['workType'] = $db->query('select * from work_type order by work_type_id ASC')->getResult();
        $data['bidType'] = $db->query('select * from bid_type order by bid_type_id ASC')->getResult();
        $data['districts'] = $db->query('select * from districts order by district_name ASC')->getResult();
        $data['divisions'] = $db->query('select * from divisions order by division_name ASC')->getResult();
        $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
       $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
         $data['subcategories'] = $this->db->query('Select * from work_type where work_type_main_id ='.$tenderDetails->work_type_main_cat_id.' order by work_type_sub ASC')->getResult();
       
        $tenderData =   $session->get($tenderData);
        $data['tenderData'] = $tenderData;
         //if (!empty($tenderData['tender_initiation_id']) && !empty($tenderData['govt_order_id']) && !empty($tenderData['department_id'])) {  
        $ti =  $this->db->query('Select * from tender_initiation where tender_initiation_id='.$id)->getResultArray();  
         if($ti){
            $data['tender_initiation'] = $ti[0]; 
              $boqcnt = $this->db->query("select * from boq_materials where tender_initiation_id=".$id)->getNumRows();
            if($boqcnt){
                $boqDetails = $this->db->query("select * from boq_materials where tender_initiation_id=".$id)->getResultArray();
              $data['tender_initiation']['boqDetails'] =  $boqDetails; 
            }else{
                $data['tender_initiation']['boqDetails'] =  ""; 
            }
         }else{
             $data['tender_initiation'] = "";
         }
         //$data['goInfo'] = $db->query('select * from govt_orders where govt_order_id='.$tenderData['govt_order_id'])->getResultArray();
         $data['goInfo'] = "";
             
         //}
         
      
       echo view('common/header',$data);
      echo view('tender/editTender',$data);
      echo view('common/footer');
      
      
      
      

   }

   public function update($id = 0){
     
      
      
      
         helper(['form']); 
      $request = service('request');
      $postData = $request->getPost();

      if(isset($postData['update'])){
          
         

        $rules = [
            'contractor_name' => 'required|min_length[3]',
            'contractor_email' => 'required|valid_email',
            'contractor_mobile' => 'required|numeric|max_length[10]'
        ];
          
        if($this->validate($rules)){
          
           $contractorsModel = new ContractorsModel();

          /*  $data = [
               'name' => $postData['contractor_name'],
               'description' => $postData['description']
            ];*/

            ## Insert Record
            if($contractorsModel->update($id,$postData)){
               session()->setFlashdata('message', 'Added Successfully!');
               session()->setFlashdata('alert-class', 'alert-success');

               return redirect()->route('Contractors'); 
            }else{
               session()->setFlashdata('message', 'Data not saved!');
               session()->setFlashdata('alert-class', 'alert-danger');

               return redirect()->route('contractors/edit/'.$id)->withInput();
            }  
        }else{
            $data['validation'] = $this->validator;
             echo view('common/header',$data);
        echo view('contractors/create',$data);
         echo view('common/footer');
             
        }        
         

         
      }
      
      
      

       

   }

   public function delete($id=0){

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
          $session = session();
        $data['title'] = 'TAHDCO - Import Contractors';
        $data['contractors_menu_open'] = 'menu-open';
        $data['contractors_menu_load'] = 'active';
            
        echo view('common/header',$data);
        return view('contractors/import', $data); 
        echo view('common/footer');
    }
    public function importCsvToDb()
    {
        
        $session = session();
         $data['title'] = 'TAHDCO - Import Contractors';
        $data['contractors_menu_open'] = 'menu-open';
        $data['contractors_menu_load'] = 'active';
        $input = $this->validate([
            'file' => 'uploaded[file]|max_size[file,2048]|ext_in[file,csv],'
        ]);
        if (!$input) {
            $data['validation'] = $this->validator;
        session()->setFlashdata('message', 'Invalid format, CSV only allowed');
          session()->setFlashdata('alert-class', 'alert-danger');
        }else{
            if($file = $this->request->getFile('file')) {
            if ($file->isValid() && ! $file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move('../public/csvfile', $newName);
                $file = fopen("../public/csvfile/".$newName,"r");
                $i = 0;
                $numberOfFields = 21;
                $csvArr = array();
                
                while (($filedata = fgetcsv($file, 4000, ",")) !== FALSE) {
                   // while (($filedata = fgetcsv($file)) !== FALSE) {
               //  pr($file);
                    $num = count($filedata);
                   // die($num);
                    if($i > 0 && $num == $numberOfFields){ 
                        //pr($filedata);die();
$csvArr[$i]['contractor_community'] = $filedata[1];
$csvArr[$i]['contractor_class'] = $filedata[2];
$csvArr[$i]['contractor_companyname'] = $filedata[3];
$csvArr[$i]['contractor_name'] = $filedata[4];
$csvArr[$i]['contractor_partnersname'] = $filedata[5];
$csvArr[$i]['contractor_division'] = $filedata[6];
$csvArr[$i]['contractor_district'] = $filedata[7];
$csvArr[$i]['contractor_address'] = $filedata[8];
$csvArr[$i]['contractor_mobile'] = $filedata[10];
$csvArr[$i]['contractor_alt_mobile'] = $filedata[11];
$csvArr[$i]['contractor_email'] = $filedata[12];
$csvArr[$i]['contractor_solvency'] = $filedata[13];
$csvArr[$i]['contractor_cin'] = $filedata[14];
$csvArr[$i]['contractor_pan'] = $filedata[15];
$csvArr[$i]['contractor_gstin'] = $filedata[16];
$csvArr[$i]['contractor_company_reg_no'] = $filedata[17];
$csvArr[$i]['contractor_date_of_registration'] = date("d/m/Y", strtotime($filedata[18]));
$csvArr[$i]['contractor_community_ctf_number'] = $filedata[19];
$csvArr[$i]['contractor_eligibility'] = $filedata[20];
$csvArr[$i]['contractor_status'] = 0;
$csvArr[$i]['contractor_registration_source'] = 'import';




        }
                    $i++;
                }
                fclose($file);
                $count = 0;
                foreach($csvArr as $userdata){
                    $contractors = new ContractorsModel();
                    $findRecord = $contractors->where('contractor_email', $userdata['contractor_email'])->countAllResults();
                    if($findRecord == 0){
                        if($contractors->insert($userdata)){
                            $count++;
                        }
                    }
                }
                session()->setFlashdata('message', $count.' rows successfully added.');
                session()->setFlashdata('alert-class', 'alert-success');
            }
            else{
                session()->setFlashdata('message', 'CSV file coud not be imported.');
                session()->setFlashdata('alert-class', 'alert-danger');
            }
            }else{
            session()->setFlashdata('message', 'CSV file coud not be imported.');
            session()->setFlashdata('alert-class', 'alert-danger');
            }
        }
        return redirect()->route('uploadContractors');         
    }
   
    public function is_logged_in()
    {
    /*$CI =& get_instance();
    $is_logged_in = $CI->session->userdata('is_logged_in');
       if(!isset($is_logged_in) || $is_logged_in != true)
       {
        echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';    
        die();      
       }  */
        if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
        
    }
/* SMS template details 
Contractor login trigger 
DLT template id : 1107167868930349226
DLT PE id : 1101634270000046830
DLT sender ID : 1101634270000046830 / TAHDCO / Transactional
Template 
Dear {#var#}, your username is {#var#} and password is {#var#}. -TAHDCO

Received successfully
http://panel.smsmessenger.in/api/mt/SendSMS?user=tahdco&password=T@hdc0&senderid=TAHDCO&channel=Trans&DCS=0&flashsms=0&number=919597979750&text=Dear Senthil, your username is bp and password is password. -TAHDCO&route=4&peid=1101634270000046830&DLTTemplateId=1107167868930349226

*/    
}