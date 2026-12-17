<?php 
namespace App\Controllers; //viRfH*-bkNv.
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use App\Models\ContractorsModel;
use App\Models\GoModel;
use App\Models\GoPackageWorkModel;
use App\Models\TenderInitiationModel;
use CodeIgniter\Config\BaseConfig;
use App\Libraries\Curl;

class TendersController extends Controller
{
  public function __construct()
    {

        $this->request = \Config\Services::request();
        $this->session = session();
        $this->auth_model = new Auth;
        $this->data = ['session' => $this->session];
        // pr($this->data);
        $this->db = \Config\Database::connect();
        $this->GoPackageWorkModel = new GoPackageWorkModel();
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
            'title' => 'Pixous - Tender list',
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
       
    // Tender count and amount spent per GO are aggregated here in one query
    // (instead of 2 queries per row in the view), which kept timing out on a remote DB.
    $gorders = $this->db->query('Select a.*, b.department_name,
            COALESCE(t.total_spent, 0) as total_spent,
            COALESCE(t.tender_count, 0) as tender_count
        from govt_orders a
        join departments b on a.department_id = b.department_id
        left join (
            select tender_govt_id, SUM(tender_boq_amount) as total_spent, COUNT(tender_initiation_id) as tender_count
            from tender_initiation
            group by tender_govt_id
        ) t on t.tender_govt_id = a.govt_order_id
        order by a.go_date DESC')->getResultArray();
    $departments = $this->db->query('Select * from departments order by department_id ASC')->getResult();
         $data = [
            'title' => 'Pixous - GO list',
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
        $subworktype1 = $this->db->query('SELECT work_type_id,work_type_sub from work_type order by work_type_id ASC')->getResult();
        $divisions = $this->db->query('select * from divisions order by division_name ASC')->getResult();
        $data = [
            'title' => 'Pixous - Create new Order',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tender_golist_active' => 'active',
            'gorders' => $gorders,
            'departments' => $departments,
            'worktype' => $worktype,
            'subworktype' =>$subworktype1,
            'csrf' => $this->get_csrf_nonce(),
            'divisions' => $divisions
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
          $data['worktypesub'] = $this->db->query("Select * from work_type where work_type_main_id ='".$mid."' AND active_status = 1 order by work_type_sub ASC")->getResultArray(); 
       return json_encode($data['worktypesub']);
    }
    public function submitGO(){
        
          helper(['form']);
      $db = db_connect();
		$this->GoModel = new GoModel($db);

    $request = service('request');
    $postData = $request->getPost();

        
    $input = $this->validate([
            'userfile' => 'uploaded[userfile]',
            'department_id' => [
              "label" => "Department", 
              "rules" => "required"
          ],
          'go_number'  => [
            "label" => "GO Details", 
            "rules" => "required"
        ],
        
    //     'worktypcount'  => [
    //       "label" => "Work type details", 
    //       "rules" => "required"
    //   ],
      'go_package_number'  => [
          "label" => "Go package count", 
          "rules" => "required"
      ],
        'go_date'  => [
          "label" => "GO Date", 
          "rules" => "required"
      ],
      'go_amount'  => [
        "label" => "GO Amount", 
        "rules" => "required"
    ],
//     'tender_notofication_details'  => [
//       "label" => "Tender Notification Details", 
//       "rules" => "required"
//   ],
        //   'tender_announcement_date' => [
        //         "label" => "Tender announcement date", 
        //         "rules" => "required"
        //     ],
            
        //     'tender_pre_bid_meeting_date' => [
        //       "label" => "Tender announcement date", 
        //       "rules" => "required"
        //   ],
        //   'tender_available_from_date' => [
        //     "label" => "Tender available From date", 
        //     "rules" => "required"
        // ],
            // 'tender_available_to_date' => [
            //     "label" => "Tender available To date", 
            //     "rules" => "required"
            // ],
            
            
            // 'tender_last_date_submission' => [
            //     "label" => "Tender last date of submission",
            //     "rules" => "required"
            // ],
             
        /*  'tender_boq_document' => [
                'uploaded[tender_boq_document]' 
                
            ],*/
            
            'tender_document' => [
                'uploaded[tender_document]' 
            ],
            
            //     'tender_drawings_document' => [
            //   'uploaded[tender_drawings_document]' 
            // ],
            
            'tender_conditions_document' => [
                'uploaded[tender_conditions_document]' 
            ],
            
            'tender_paper_ad_document' => [
                'uploaded[tender_paper_ad_document]' 
            ],
            
            
        //   'tender_opening_date' => [
        //         "label" => "GOopening date", 
        //         "rules" => "required"
        //     ],
            
        ]);
     

         if (!$input) {
            $data['validation'] = $this->validator;
            $data = ['errors' => $this->validator->getErrors()];
            session()->setFlashdata('message', $data);
          session()->setFlashdata('alert-class', 'alert-danger');
        }else{
            
            if($file = $this->request->getFile('userfile')) {
                if ($file->isValid() && ! $file->hasMoved()) {
                    $newName = $file->getRandomName();
                    
                    $file->move('../public/uploads/godocument', $newName);
                   
                    $goamt = 0;
                    $gorevisedamount = 0;
                    $total_go_amount = 0;
                    
                
                    $rawGoAmt = str_replace(',', '', (string)($this->request->getVar('go_amount') ?? '0'));
                    $goamt = is_numeric($rawGoAmt) ? (float)$rawGoAmt : 0.0;

                    $rawRevisedAmt = str_replace(',', '', (string)($this->request->getVar('go_revised_amount') ?? '0'));
                    $gorevisedamount = is_numeric($rawRevisedAmt) ? (float)$rawRevisedAmt : 0.0;

                    $total_go_amount = $goamt + $gorevisedamount;

                    $rawFinalAmt = str_replace(',', '', (string)($this->request->getVar('go_final_amount') ?? ''));
                    $go_final_amount = is_numeric($rawFinalAmt) && (float)$rawFinalAmt > 0 ? (float)$rawFinalAmt : $total_go_amount;

               if($newName == ''){
                   //echo "logu new";
                   $data = [
                        'go_number' => $this->request->getVar('go_number'),
                        'go_date'  => formatDateYMD($this->request->getVar('go_date')),
                        'go_amount'  => $goamt,
                        'go_revised_amount'  => $gorevisedamount,
                        'go_final_amount'  => $go_final_amount,
                        
                        'department_id'  => $this->request->getVar('department_id'),
                        // 'go_attachment'  => $newName,
                        // 'notification_details' => $this->request->getVar('tender_notofication_details'),
                        'notification_details' =>  $this->request->getVar('go_number'),
                        'tender_announcement_date' => formatDateYMD(
                            $this->request->getVar('tender_announcement_date') ?: $this->request->getVar('notfi_date')
                        ),
                    
                        'tender_available_from_date' => formatDateYMD(
                            $this->request->getVar('tender_available_from_date') ?: $this->request->getVar('tender_period_from')
                        ),
                    
                        'tender_available_to_date' => formatDateYMD(
                            $this->request->getVar('tender_available_to_date') ?: $this->request->getVar('tender_period_to')
                        ),
                    
                        'tender_pre_bid_meeting_date' => formatDateYMD(
                            $this->request->getVar('tender_pre_bid_meeting_date') ?: $this->request->getVar('meeting_date')
                        ),
                    
                        'tender_last_date_submission' => formatDateYMD(
                            $this->request->getVar('tender_last_date_submission') ?: $this->request->getVar('submissing_date')
                        ),
                    
                        'tender_opening_date' => formatDateYMD(
                            $this->request->getVar('tender_opening_date') ?: $this->request->getVar('opening_date')
                        ),
                    
                        'tender_pre_bid_meeting_invite_link' => $this->request->getVar('tender_pre_bid_meeting_invite_link'),

                        'created_by' => $this->session->id,
                        'ipaddress' => $this->request->getIPAddress(),
                        'go_package_number'  => $this->request->getVar('go_package_number'),
                        'tender_pre_bid_meeting_date'  => $this->request->getVar('meeting_date'),
                        'extension_date' => formatDateYMD(
                            $this->request->getVar('extension_date') ?: $this->request->getVar('extension_date')
                        ),
                        ];
                           }else{
                               //echo "logu old";
                               $data = [
                        'go_number' => $this->request->getVar('go_number'),
                        'go_date'  => formatDateYMD($this->request->getVar('go_date')),
                        'go_amount'  => $goamt,
                        'go_revised_amount'  => $gorevisedamount,
                        'go_final_amount'  => $go_final_amount,
                        
                        'department_id'  => $this->request->getVar('department_id'),
                        'go_attachment'  => $newName,
                        'notification_details' => $this->request->getVar('tender_notofication_details'),
                        'tender_announcement_date' => formatDateYMD(
                            $this->request->getVar('tender_announcement_date') ?: $this->request->getVar('notfi_date')
                        ),
                    
                        'tender_available_from_date' => formatDateYMD(
                            $this->request->getVar('tender_available_from_date') ?: $this->request->getVar('tender_period_from')
                        ),
                    
                        'tender_available_to_date' => formatDateYMD(
                            $this->request->getVar('tender_available_to_date') ?: $this->request->getVar('tender_period_to')
                        ),
                    
                        'tender_pre_bid_meeting_date' => formatDateYMD(
                            $this->request->getVar('tender_pre_bid_meeting_date') ?: $this->request->getVar('meeting_date')
                        ),
                    
                        'tender_last_date_submission' => formatDateYMD(
                            $this->request->getVar('tender_last_date_submission') ?: $this->request->getVar('submissing_date')
                        ),
                    
                        'tender_opening_date' => formatDateYMD(
                            $this->request->getVar('tender_opening_date') ?: $this->request->getVar('opening_date')
                        ),
                    
                        'tender_pre_bid_meeting_invite_link' => $this->request->getVar('meeting_link'),
                        'extension_date' => formatDateYMD(
                            $this->request->getVar('extension_date') ?: $this->request->getVar('extension_date')
                        ),
                        'created_by' => $this->session->id,
                        'ipaddress' => $this->request->getIPAddress(),
                        'go_package_number'  => $this->request->getVar('go_package_number'),
                        'go_no_work'  => $this->request->getVar('go_work_number'),
                    ];
               } 
                
		 
	 
        // print_r($data); die();
		$govt_order_id = $this->GoModel->add($data);
		
		/*insert goverment_order_package_works  data based on $govt_order_id*/
		$package   = $this->request->getVar('package');
		$work      = $this->request->getVar('work');
        $division  = $this->request->getVar('division');
        $status    = $this->request->getVar('status');

        // Loop through each row to insert
        for ($i = 0; $i < count($package); $i++) {
            $this->GoPackageWorkModel->insert([
                'govt_order_id' => $govt_order_id,
                'package'       => $package[$i],
                'work'          => $work[$i],
                'division'      => $division[$i],
                'statics'       => 0,
                'status'        => $status[$i]
            ]);
        }
		  // echo "Start tender_document Document upload";
       /* Start tender_document Document upload */ 
   if($this->request->getFile('tender_document')) {
        $tenderDocument = $this->request->getFile('tender_document');
        // echo $tenderDocument;
        if ($tenderDocument->isValid() && ! $tenderDocument->hasMoved()){
        $tenderdocName = 'tenderDocument'.$tenderDocument->getRandomName();
       
          $tenderDocument->move('../public/uploads/Tender', $tenderdocName);
        $tenderDoc1 = [
             'govt_order_id' => $govt_order_id,
             'document_name' => $tenderdocName,
             'path' => 'uploads/Tender',
             'reference_type' => 'createGO',
             'department_id' => $postData['department_id'],
             'document_type' => 'tender',
             'ipaddress' => $this->request->getIPAddress(),
             'module_name' => 'admin_createGO',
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
     'govt_order_id' => $govt_order_id,
     'document_name' => $tenderDrawingName,
     'path' => 'uploads/drawings',
     'reference_type' => 'createGO',
     'department_id' => $postData['department_id'],
     'document_type' => 'drawings',
     'ipaddress' => $this->request->getIPAddress(),
     'module_name' => 'admin_createGO',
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
     'govt_order_id' => $govt_order_id,
     'document_name' => $tenderConditionsName,
     'path' => 'uploads/conditions',
     'reference_type' => 'createGO',
     'department_id' => $postData['department_id'],
     'document_type' => 'conditions',
     'ipaddress' => $this->request->getIPAddress(),
     'module_name' => 'admin_createGO',
     'created_by' => $this->session->id,
     
     ];
     $this->db->table('tender_documents')->insert($tenderConditions1);
        
        
    }
   }
    /* EOF tender_conditions_document Document upload */ 
    
    
    
     /* Start tender_paper_ad_document Document upload */ 
            if($this->request->getFile('tender_paper_ad_document')) {
                 $paperAd = $this->request->getFile('tender_paper_ad_document');
                 if ($paperAd->isValid() && ! $paperAd->hasMoved()){
                 $paperAdName = 'paperAd_'.$paperAd->getRandomName();
            
                  $paperAd->move('../public/uploads/paperAd', $paperAdName); 
                 
                  $paperAd1 = [
             'govt_order_id' => $govt_order_id,
             'document_name' => $paperAdName,
             'path' => 'uploads/paperAd',
             'reference_type' => 'createGO',
             'department_id' => $postData['department_id'],
             'document_type' => 'paperAd',
             'ipaddress' => $this->request->getIPAddress(),
             'module_name' => 'admin_createGO',
             'created_by' => $this->session->id,
             
              ];
              $this->db->table('tender_documents')->insert($paperAd1);
              
             }
            }
             /* EOF tender_paper_ad_document Document upload */ 
             
             
	
   // $govt_order_id = $this->GoModel->getInsertID();
		if($govt_order_id) {
            //  $postData['wt']=0;
            //   $wt = $postData['wt'];
           
            // //   $cnt1 = count($wt['a']); 
            // $cnt1 =0;
            //   if($cnt1 > 0){
            //     $batchID = rand(1111,9999);
            //     for($i=0;$i<$cnt1;$i++){
            //     if($wt['c'][$i]>0){
            //     $data2[] = [
            //      'work_type_fk' => $wt['a'][$i],
            //      'work_type_description' =>$wt['b'][$i],
            //      'work_type_count' => $wt['c'][$i],
            //      'govt_order_id' => $govt_order_id,
            //      'department_id' => $postData['department_id'],
            //       'batchid' => $batchID,
            //      'ipaddress' => $this->request->getIPAddress(),
            //      'created_by' => $this->session->id
            //      ];
            //   }
            // }
            // $this->db->table('work_type_go')->insertBatch($data2);
       /* Start tender_boq_document Document upload */ 
       /*
       if($this->request->getFile('tender_boq_document')) {
        $boq = $this->request->getFile('tender_boq_document');
        if ($boq->isValid() && ! $boq->hasMoved()){
        $boqName = 'BOQ_'.$boq->getRandomName();
         $boq->move('../public/uploads/BOQ', $boqName);
       
         $boq1 = [
     'govt_order_id' => $govt_order_id,
     'document_name' => $boqName,
     'path' => 'uploads/BOQ',
     'reference_type' => 'createGO',
     'department_id' => $postData['department_id'],
     'document_type' => 'boq',
     'ipaddress' => $this->request->getIPAddress(),
     'module_name' => 'admin_createGO',
     'created_by' => $this->session->id,
     
     ];
     $this->db->table('tender_documents')->insert($boq1);
    }
   }*/
    /* EOF tender_boq_document Document upload */ 
    
   
    // }
    $goNumbershow = $this->request->getVar('go_number');
    session()->setFlashdata('message', "GO Created Successfully - $goNumbershow");
    session()->setFlashdata('alert-class', 'alert-success');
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
            'title' => 'Pixous - Create new Order',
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
          $worktype = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
        $subworktype1 = $this->db->query('SELECT work_type_id,work_type_sub from work_type order by work_type_id ASC')->getResult();

        
        $data['subworktype'] = $subworktype1;


        echo view('common/header',$data);
        echo view('tender/createGO',$data);
        echo view('common/footer');
    } 
    public function editGO($goid){
      helper(['form']);
      $gorders = $this->db->query('Select * from govt_orders where govt_order_id = '.$goid.' order by govt_order_id ASC')->getResultArray();
    
        $departments = $this->db->query('Select * from departments order by department_id ASC')->getResult();
      
        $worktype = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
      //$subworktype = $this->db->query('Select * from work_type where work_type_main_id = '.$gorders[0]['work_type_main_cat_id'].' order by work_type_sub ASC')->getResult();
      $subworktype1 = $this->db->query('SELECT work_type_id,work_type_sub from work_type order by work_type_id ASC')->getResult();   
     // $subworktypego =    $this->db->query('SELECT * from work_type_go where govt_order_id = '.$goid.' order by work_type_id ASC')->getResult(); 
     $subworktypego =    $this->db->query('SELECT * from work_type_go where govt_order_id = '.$goid.' order by work_type_count asc')->getResult();   
     $Package = $this->db->query("SELECT gopackageNo ,tender_ref_number FROM tender_initiation WHERE gopackageNo <> '' AND tender_govt_id = " . (int)$goid)->getResult();
        $packageWorkList = $this->GoPackageWorkModel->where('govt_order_id', $goid)->orderBy('id', 'ASC')->findAll();
        $divisions = $this->db->query('select * from divisions order by division_name ASC')->getResult();
        

  //   case when MyDate is null then 1 else 0 end, MyDate
        $data = [
            'title' => 'Pixous - Edit Government Order',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tender_golist_active' => 'active',
            'gorders' => $gorders,
            'departments' => $departments,
            'worktype' => $worktype,
            'subworktype' => $subworktype1,
            'subworktypego'=>$subworktypego,
            'package'=>$Package,
            'packageCount' => count($packageWorkList),
            'csrf' => $this->get_csrf_nonce(),
            'packageWorkList' => $packageWorkList,
            'divisions' => $divisions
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
    //   pr($postData);

     /* pr($postData);
      die();*/
       $govt_order_id =  $this->request->getVar('govt_order_id');
       $department_id =  $this->request->getVar('department_id');
       $wt_batchid =  $this->request->getVar('wt_batchid');
       
       /*insert goverment_order_package_works  data based on $govt_order_id*/
        $id        = $this->request->getVar('id');
		$package   = $this->request->getVar('package');
		$work      = $this->request->getVar('work');
        $division  = $this->request->getVar('division');
        $status    = $this->request->getVar('status');
        
        $this->GoPackageWorkModel->where('govt_order_id', $govt_order_id)->whereNotIn('id', $id)->delete();

        // Loop through each row to insert
        for ($i = 0; $i < count($package); $i++) {
            if(!empty($id[$i])){
                $this->GoPackageWorkModel->update($id[$i], [
                    'package'  => $package[$i],
                    'work'     => $work[$i],
                    'division' => $division[$i]
                ]);
            }else{
                $this->GoPackageWorkModel->insert([
                    'govt_order_id' => $govt_order_id,
                    'package'       => $package[$i],
                    'work'          => $work[$i],
                    'division'      => $division[$i],
                    'statics'       => 0,
                    'status'        => $status[$i]
                ]);
            }
        }
        
           
        if($file = $this->request->getFile('userfile')) {
            if ($file->isValid() && ! $file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move('../public/uploads/godocument', $newName);
            }
                 }
                //$file->move('../public/uploads//csvfile', $newName);
              
                $rawGoAmt = str_replace(',', '', (string)($this->request->getVar('go_amount') ?? '0'));
                $goamt = is_numeric($rawGoAmt) ? (float)$rawGoAmt : 0.0;

                $rawRevisedAmt = str_replace(',', '', (string)($this->request->getVar('go_revised_amount') ?? '0'));
                $gorevisedamount = is_numeric($rawRevisedAmt) ? (float)$rawRevisedAmt : 0.0;

                $total_go_amount = $goamt + $gorevisedamount;

                $rawFinalAmt = str_replace(',', '', (string)($this->request->getVar('go_final_amount') ?? ''));
                $go_final_amount = is_numeric($rawFinalAmt) && (float)$rawFinalAmt > 0 ? (float)$rawFinalAmt : $total_go_amount;

                $wt = $postData['wt'] ?? null;
                if($wt){
                $batchID = rand(1111,9999);
                }else{
                  $batchID = "";
                } 
            
                $data = [
                  'go_number' => $this->request->getVar('go_number'),
                  'go_date'  => formatDateYMD($this->request->getVar('go_date')),
                  'go_amount'  => $goamt,
                  'go_revised_amount'  => $gorevisedamount,
                  'go_final_amount'  => $go_final_amount,
                  'department_id'  => $this->request->getVar('department_id'),
                //   'go_attachment'  => $newName,
                  'notification_details' => $this->request->getVar('tender_notofication_details'),
                  'extension_date' => formatDateYMD($this->request->getVar('extension_date')),
                  'tender_announcement_date' => formatDateYMD($this->request->getVar('tender_announcement_date')),
                  'tender_available_from_date' => formatDateYMD($this->request->getVar('tender_available_from_date')),
                  'tender_available_to_date' => formatDateYMD($this->request->getVar('tender_available_to_date')),
                  'tender_pre_bid_meeting_date' => formatDateYMD($this->request->getVar('tender_pre_bid_meeting_date')),
                //   'tender_pre_bid_meeting_invite_link' => $this->request->getVar('tender_pre_bid_meeting_invite_link'),
                  'tender_last_date_submission' => formatDateYMD($this->request->getVar('tender_last_date_submission')),
                  'tender_opening_date' => formatDateYMD($this->request->getVar('tender_opening_date')),
                  'created_by' => $this->session->id,
                  'ipaddress' => $this->request->getIPAddress(),
                  'go_package_number'  => $this->request->getVar('go_package_number'),
                  'go_no_work'  => $this->request->getVar('go_work_number'),
                  'tender_pre_bid_meeting_invite_link' => $this->request->getVar('tender_pre_bid_meeting_invite_link'),
                //   'extension_date'  => $this->request->getVar('extension_date'),
                  
        ];
               if (!empty($newName)) {
            $data['go_attachment'] = $newName;
        }
	 

		//$result = $this->GoModel->update($data);
		$result = $this->db->table('govt_orders')->where('govt_order_id',$govt_order_id)->set($data)->update();
		if($result) {
$oldextensiondate = formatDateYMD($this->request->getVar('extensionolddate'));
$newextensiondate = formatDateYMD($this->request->getVar('extension_date')); 
$gonumber = $this->request->getVar('go_number');
    
   // $govt_order_id = $this->GoModel->getInsertID();
		if($govt_order_id && $department_id) {
             if($this->request->getFile('tender_boq_document')) {
        $boq = $this->request->getFile('tender_boq_document');
        if ($boq->isValid() && ! $boq->hasMoved()){
          deleteGOAttachment($govt_order_id,$department_id,1);
        $boqName = 'BOQ_'.$boq->getRandomName();
         $boq->move('../public/uploads/BOQ', $boqName);
       
         $boq1 = [
     'govt_order_id' => $govt_order_id,
     'document_name' => $boqName,
     'path' => 'uploads/BOQ',
     'reference_type' => 'createGO',
     'department_id' => $postData['department_id'],
     'document_type' => 'boq',
     'ipaddress' => $this->request->getIPAddress(),
     'module_name' => 'admin_createGO',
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
          deleteGOAttachment($govt_order_id,$department_id,2);
        $tenderdocName = 'tenderDocument'.$tenderDocument->getRandomName();
       
          $tenderDocument->move('../public/uploads/Tender', $tenderdocName);
        $tenderDoc1 = [
     'govt_order_id' => $govt_order_id,
     'document_name' => $tenderdocName,
     'path' => 'uploads/Tender',
     'reference_type' => 'createGO',
     'department_id' => $postData['department_id'],
     'document_type' => 'tender',
     'ipaddress' => $this->request->getIPAddress(),
     'module_name' => 'admin_createGO',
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
          deleteGOAttachment($govt_order_id,$department_id,3);
        $tenderDrawingName = 'tenderDrawing_'.$tenderDrawing->getRandomName();
       
         $tenderDrawing->move('../public/uploads/drawings', $tenderDrawingName);
        
         $tenderDrawing1 = [
     'govt_order_id' => $govt_order_id,
     'document_name' => $tenderDrawingName,
     'path' => 'uploads/drawings',
     'reference_type' => 'createGO',
     'department_id' => $postData['department_id'],
     'document_type' => 'drawings',
     'ipaddress' => $this->request->getIPAddress(),
     'module_name' => 'admin_createGO',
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
          deleteGOAttachment($govt_order_id,$department_id,4);
        $tenderConditionsName = 'tenderConditions_'.$tenderConditions->getRandomName();
     
         $tenderConditions->move('../public/uploads/conditions', $tenderConditionsName);
          $tenderConditions1 = [
     'govt_order_id' => $govt_order_id,
     'document_name' => $tenderConditionsName,
     'path' => 'uploads/conditions',
     'reference_type' => 'createGO',
     'department_id' => $postData['department_id'],
     'document_type' => 'conditions',
     'ipaddress' => $this->request->getIPAddress(),
     'module_name' => 'admin_createGO',
     'created_by' => $this->session->id,
     
     ];
     $this->db->table('tender_documents')->insert($tenderConditions1);
        
        
    }
   }
    /* EOF tender_conditions_document Document upload */ 
    
    
    
    
     /* Start tender_paper_ad_document Document upload */ 
            if($this->request->getFile('tender_paper_ad_document')) {
                 $paperAd = $this->request->getFile('tender_paper_ad_document');
                 if ($paperAd->isValid() && ! $paperAd->hasMoved()){
                      deleteGOAttachment($govt_order_id,$department_id,5);
                 $paperAdName = 'paperAd_'.$paperAd->getRandomName();
            
                  $paperAd->move('../public/uploads/paperAd', $paperAdName); 
                 
                  $paperAd1 = [
             'govt_order_id' => $govt_order_id,
             'document_name' => $paperAdName,
             'path' => 'uploads/paperAd',
             'reference_type' => 'createGO',
             'department_id' => $postData['department_id'],
             'document_type' => 'paperAd',
             'ipaddress' => $this->request->getIPAddress(),
             'module_name' => 'admin_createGO',
             'created_by' => $this->session->id,
             
              ];
              $this->db->table('tender_documents')->insert($paperAd1);
              
             }
            }
             /* EOF tender_paper_ad_document Document upload */ 
             
    //   if($wt_batchid){
    //   $builder1 = $this->db->table('work_type_go');
    //   $builder1->where('govt_order_id', $govt_order_id);
    //   $builder1->where('department_id', $department_id);
    //   $builder1->where('batchid', $wt_batchid);
    //   $builder1->delete();
    //   }
      
   
    //   $cnt1 = count($wt['a']); 
    //   if($cnt1){
       
    // //   for($i=0;$i<$cnt1;$i++){
    // //     if($wt['c'][$i]>0){
    // //   $data2[] = [
    // //      'work_type_fk' => $wt['a'][$i],
    // //      'work_type_description' =>$wt['b'][$i],
    // //      'work_type_count' => $wt['c'][$i],
    // //      'govt_order_id' => $govt_order_id,
    // //      'department_id' => $postData['department_id'],
    // //       'batchid' => $batchID,
    // //      'ipaddress' => $this->request->getIPAddress(),
    // //      'created_by' => $this->session->id
    // //      ];
    // //   }
    // // }
    // // // print_r($data2);die;
    // // $this->db->table('work_type_go')->insertBatch($data2);
    //   /* Start tender_boq_document Document upload */ 
  
    // }
          
	 
		}
		$this->checkDateChangeAndNotify($oldextensiondate,$newextensiondate,$gonumber);
		$goNumbershow = $this->request->getVar('go_number');
		session()->setFlashdata('message', "Updated Successfully - $goNumbershow");
        session()->setFlashdata('alert-class', 'alert-success');
		return redirect()->route('governmentOrders');
		} else {
		session()->setFlashdata('message', 'Record not added');
                session()->setFlashdata('alert-class', 'alert-danger');
		}
             
       
          
                 $gorders = $this->db->query('Select * from govt_orders order by govt_order_id ASC')->getResultArray();
        $departments = $this->db->query('Select * from departments order by department_id ASC')->getResult();
        
       /* $data = [
            'title' => 'Pixous - Create new Order',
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
    public function initiateFromGO(){
      $session = session();
      $request = service('request');
      $tenderData = [
        'department_id'  => (string) ($request->getPost('department_id') ?? ''),
        'govt_order_id'  => (string) ($request->getPost('tender_govt_id') ?? ''),
        'initiateFromGO' => 'Y',
        'packagename'    => (string) ($request->getPost('packagename') ?? ''),
      ];

      $session->set('tenderData', $tenderData);
      $session->set($tenderData);

      return $this->response->setJSON([
        'status'     => 'success',
        'tenderData' => $tenderData,
      ]);
    }
    function checkDateChangeAndNotifyold($oldDate, $newDate,$Tenderid)
    {
    // Normalize empty or null dates
    if (empty($oldDate) || empty($newDate)) {
        return; // No action if either date is empty
    }

    // Convert to Y-m-d format for comparison
    $old = date('Y-m-d', strtotime($oldDate));
    $new = date('Y-m-d', strtotime($newDate));

    if ($old === $new) {
        return; // No action if dates are same
    }

    // Dates are different - send email
    $subject = " Tender Notification: Date has been Extended";
    
    
        $email = \Config\Services::email();
        $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
        $email->setTo($contractorEmail);
        $email->setSubject(cfg('brand.org_short') . ': ' . $subject);
         $message = "
        <p>Dear <strong>Contractor</strong>,</p>

        <p>We would like to inform you that the <strong>tender submission deadline has been extended</strong>.</p>

        <p>
            Updated Tender Deadline: [New Date]<br>
            Tender Reference Number:[Tender Reference No.]<br>
        </p><br>

        <p>Please ensure all submissions are completed before the new deadline. No further extensions may be granted.</p><br>

        <p>If you have already submitted your tender, you may update your submission before the revised date if necessary.</p><br>

        <p>For further details, you can log in to your contractor dashboard or contact the tendering authority.</p><br>

        <p>Thank you for your attention.</p><br>
        <strong>TEAM " . cfg('brand.org_short') . "</strong>.
    ";

    $email->setMessage($message);

}
//     function checkDateChangeAndNotify($oldDate, $newDate, $tenderRefNo)
// {
//     // Normalize empty or null dates
//     if (empty($oldDate) || empty($newDate)) {
//         return; // No action if either date is empty
//     }

//     // Format dates
//     $old = date('Y-m-d', strtotime($oldDate));
//     $new = date('Y-m-d', strtotime($newDate));

//     if ($old === $new) {
//         return; // No action if dates are same
//     }

//     // Get active contractors
//     $contractors = getActiveContractor();
//     if (!$contractors) return;

//     $subject = "Tender Notification Date has been Extended";

//     foreach ($contractors as $contractor) {
//         $contractorEmail = $contractor->contractor_email;

//         $email = \Config\Services::email();
//         $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
//         $email->setTo($contractorEmail);
//         $email->setSubject(cfg('brand.org_short') . ': ' . $subject);


//         $message = "
//             <p>Dear <strong>Contractor</strong>,</p>

//             <p>We would like to inform you that the <strong>tender submission deadline has been extended</strong>.</p>

//             <p>
//                 📌 <strong>Updated Tender Deadline:</strong> {$newDate}<br>
//                 📝 <strong>Tender Reference Number:</strong> {$tenderRefNo}
//             </p>

//             <p>Please ensure all submissions are completed before the new deadline. No further extensions may be granted.</p>

//             <p>If you have already submitted your tender, you may update your submission before the revised date if necessary.</p>

//             <p>For further details, you can log in to your contractor dashboard or contact the tendering authority.</p>

//             <p>Thank you for your attention.</p>
//             <strong>TEAM " . cfg('brand.org_short') . "</strong>
//         ";

//         $email->setMailType('html');
//         $email->setMessage($message);
//         $email->send(); // You may want to log success/failure
//     }
// }
function checkDateChangeAndNotify($oldDate, $newDate, $tenderRefNo,$batchSize = 50)
{
    if (empty($oldDate) || empty($newDate)) return;

    $old = date('Y-m-d', strtotime($oldDate));
    $new = date('Y-m-d', strtotime($newDate));

    if ($old === $new) return;

    // Get all active contractor emails
    $contractors = $this->getActiveContractor();
    if (!$contractors) return;
    // echo 'emailtest';
    $emails = [];
    foreach ($contractors as $contractor) {
        if (!empty($contractor->contractor_email)) {
            $emails[] = $contractor->contractor_email;
        }
    }
    // pr($emails);
    if (empty($emails)) return;

    $subject = "Tender Notification Date has been Extended";
    // echo $subject;
    // die();
    $totalEmails = count($emails);
    $batches = array_chunk($emails, $batchSize);
    foreach ($batches as $batch) {
    $email = \Config\Services::email();
    $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
    $email->setBCC($batch); // ✅ Send one email to all using BCC
    $email->setSubject(cfg('brand.org_short') . ': ' . $subject);

    $message = "
        <p>Dear <strong>Contractor</strong>,</p>

        <p>We would like to inform you that the <strong>tender submission deadline has been extended</strong>.</p>

        <p>
            📌 <strong>Updated Tender Deadline:</strong> {$newDate}<br>
            📝 <strong>Tender Reference Number:</strong> {$tenderRefNo}
        </p>

        <p>Please ensure all submissions are completed before the new deadline. No further extensions may be granted.</p>

        <p>If you have already submitted your tender, you may update your submission before the revised date if necessary.</p>

        <p>For further details, you can log in to your contractor dashboard or contact the tendering authority.</p>

        <p>Thank you for your attention.</p>
        <strong>TEAM " . cfg('brand.org_short') . "</strong>
    ";

    $email->setMailType('html');
    $email->setMessage($message);
    $email->send(); // Optionally log success/failure
            // Optional: sleep for 2 seconds between batches to avoid flooding

     sleep(2);
    }
}
public function getActiveContractor(){
        $db = db_connect();
    $contractor =  $db->query("select contractor_email from contractors where contractor_status =1 and approved_status=2")->getResult();
    if($contractor){
        
      return $contractor; 
    }else{
        return "";
    }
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
        $data['title'] = 'Pixous - Tender Initiation';
        $data['BA_menu_open'] = 'menu-open';
        $data['tender_initiate_active'] = 'active';
        $data['BA_menu_active'] = 'active';
        
        $tenderData = $session->get('tenderData') ?? [];
        
        $data['tenderData'] = $tenderData;
        
       
        
        if(!empty($tenderData['department_id'])){
          $data['golist'] = $db->query('select * from govt_orders where department_id = '.(int)$tenderData['department_id'].' order by govt_order_id ASC')->getResult();
        }else{
          $data['golist'] = $db->query('select * from govt_orders where department_id = 1 order by govt_order_id ASC')->getResult();
        }
        $gid = (int) ($tenderData['govt_order_id'] ?? 0);
// echo "SELECT gopackageNo  FROM `tender_initiation` WHERE gopackageNo <> '' and tender_govt_id = $gid ";
        
        $data['workType'] = $db->query('select * from work_type order by work_type_id ASC')->getResult();
        $data['bidType'] = $db->query('select * from bid_type order by bid_type_id ASC')->getResult();
        $data['districts'] = $db->query('select * from districts order by district_name ASC')->getResult();
        $data['divisions'] = $db->query('select * from divisions order by division_name ASC')->getResult();
        $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
        $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
        if($gid > 0){
            $data['packageWorkList'] = $this->GoPackageWorkModel->where('govt_order_id',$gid)->findAll();
        }
        
        
   
         if (!empty($tenderData['tender_initiation_id']) && !empty($tenderData['govt_order_id']) && !empty($tenderData['department_id'])) {  
            $data['tender_initiation'] = $this->db->query('Select * from tender_initiation where department_id='.(int)$tenderData['department_id'].' AND tender_govt_id='.(int)$tenderData['govt_order_id'])->getResult();      
         $data['goInfo'] = $db->query('select * from govt_orders where govt_order_id='.(int)$tenderData['govt_order_id'])->getResultArray();
             
         }
         if(!empty($tenderData['govt_order_id'])){
         $data['goInfo'] = $db->query('select * from govt_orders where govt_order_id='.(int)$tenderData['govt_order_id'])->getResultArray();
         $data['Package'] = $db->query("SELECT gopackageNo FROM tender_initiation WHERE gopackageNo <> '' AND tender_govt_id = " . (int)$gid)->getResultArray();

         }else{
          $data['goInfo'] = "";
          $data['Package']= '';
         }

      //   pr($data); die();
        echo view('common/header',$data);
        echo view('tender/initiate',$data);
        echo view('common/footer');
    }
    public function getpackageGOdetails($goId)
    {
    // Fetch GO info
    $goData = $this->db->query('SELECT * FROM govt_orders WHERE govt_order_id = ' . (int)$goId)->getRowArray();

    if ($goData) {
        // Build JSON response structure
        $response = [
            'go_package_number' => $goData['package_count'] ?? 0,
            'usedPackages'      => explode(',', $goData['used_packages'] ?? ''), // or fetch from another table
            'selectedPackage'   => $goData['selected_package'] ?? ''
        ];
    } else {
        // If no data found
        $response = [
            'go_package_number' => 0,
            'usedPackages'      => [],
            'selectedPackage'   => ''
        ];
    }

    return $this->response->setJSON($response);
}

    public function getGOdetails($goId){
        
        $data['goInfo'] = $this->db->query('select * from govt_orders where govt_order_id='.$goId)->getResultArray();
         echo view('tender/ajaxGOInfo',$data);
         
    }
    public function getGODates($goId){
        
      $goDates = $this->db->query('select tender_opening_date,tender_available_from_date,tender_announcement_date,tender_pre_bid_meeting_date,tender_pre_bid_meeting_invite_link,tender_available_to_date,tender_last_date_submission,extension_date from govt_orders where govt_order_id='.$goId)->getResultArray();
      if($goDates){
        $dateFormatjson['tender_opening_date'] = formatDateMDYGO($goDates[0]['tender_opening_date']);
        $dateFormatjson['tender_announcement_date'] = formatDateMDYGO($goDates[0]['tender_announcement_date']);
        $dateFormatjson['tender_pre_bid_meeting_date'] = formatDateMDYGO($goDates[0]['tender_pre_bid_meeting_date']);
        $dateFormatjson['tender_last_date_submission'] = formatDateMDYGO($goDates[0]['tender_last_date_submission']);
        $dateFormatjson['tender_available_from_date'] = formatDateMDYGO($goDates[0]['tender_available_from_date']);
        $dateFormatjson['tender_available_to_date'] = formatDateMDYGO($goDates[0]['tender_available_to_date']);
        $dateFormatjson['tender_pre_bid_meeting_invite_link'] = $goDates[0]['tender_pre_bid_meeting_invite_link'];
        $dateFormatjson['extension_date'] = formatDateMDYGO($goDates[0]['extension_date']);
        return json_encode($dateFormatjson);
      }else{
        return "";
      }
      
       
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
        
       $tenderData =   $session->get('tenderData') ?? [];
        $data['tenderData'] = $tenderData;
         if (!empty($tenderData['tender_initiation_id']) && !empty($tenderData['govt_order_id']) && !empty($tenderData['department_id'])) {  
            $data['tender_initiation'] = $this->db->query('Select * from tender_initiation where department_id='.$tenderData['department_id'].' AND tender_govt_id='.$tenderData['govt_order_id'])->getResult();      
         $data['goInfo'] = $this->db->query('select * from govt_orders where govt_order_id='.$tenderData['govt_order_id'])->getResultArray();
           $data['departmentInfo'] = $this->db->query('select * from departments where department_id='.$tenderData['department_id'])->getResultArray();
             
         }
        
          echo view('common/header',$data);
        echo view('tender/viewTendersByGO',$data);  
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
          $data['title'] = 'Pixous - Tender Initiation';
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
    //   pr($postData);
    //   die();
     }
    public function submitTenderInitiation(){
        helper(['form']);
        $request = service('request'); 
        $postData = $request->getPost();
        $action = $request->getPost('action');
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
        $tenderData =   $session->get('tenderData') ?? [];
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
         /*   'tender_title' => [
                "label" => "Tender Title", 
                "rules" => "required"
            ],*/
            'tender_emd' => [
                "label" => "EMD Cost", 
                "rules" => "required"
            ],
             'tender_boq_amount' => [
                "label" => "BOQ Amount", 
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
          /*  'tender_title' => [
                "label" => "Tender Title", 
                "rules" => "required"
            ],*/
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
            
           /* 'tender_publication_date_on_portal' => [
                "label" => "Tender publication", 
                "rules" => "required"
            ],*/
            'tender_available_from_date' => [
                "label" => "Tender available From date", 
                "rules" => "required"
            ],
            'tender_available_to_date' => [
                "label" => "Tender available To date", 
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
            'gopackage' => [
                "label" => "go package No",
                "rules" => "required"
            ],
            
         /*   'tender_document' => [
                'uploaded[tender_document]' 
            ],
            
                'tender_drawings_document' => [
               'uploaded[tender_drawings_document]' 
            ],
            
            'tender_conditions_document' => [
                'uploaded[tender_conditions_document]' 
            ],*/
       ];
            
        }
            
            if($this->validate($rules)){
       $tenderInitiateModel = new TenderInitiationModel();
         $division = $this->getDivisionName($postData['tender_division']);
                $district = $this->getDistrictName($postData['tender_district']);
                
                $goid = trim($postData['tender_govt_id']);
            $div3 = strtoupper(substr($division,0,3));
            $dis3 = strtoupper(substr($district,0,3));
            $workordermonth = date('n',strtotime($postData['tender_available_from_date']));
            $year1 = date('Y',strtotime($postData['tender_available_from_date']));
            // $swtid =  $postData['work_type_sub_cat_id'];
            // $swtmid = $postData['work_type_main_cat_id'];
            // $swt = getSWT($swtid, $swtmid);
            $swtid = $postData['work_type_sub_cat_id'];
            $swtmid = $postData['work_type_main_cat_id'];
        //     $swt = getSWT($swtid, $swtmid);
            
        //     print_r($swt);
            
        //     $wo2 =  $this->generatetenderNumber($workordermonth,$year1,$swt);
           
        //     print_r($wo2);
        //     echo 'TAHDCO/'.$goid.'/'.$div3.'/'.$dis3.'/'. $wo2;
        //     die();
           
        //   $postData['tender_ref_number'] = 'TAHDCO/'.$goid.'/'.$div3.'/'.$dis3.'/'. $wo2;
        
        $swt = getSWT($swtid, $swtmid);

// Extract sub_code safely
$subCode = is_array($swt) ? $swt['sub_code'] : $swt;
$swtId = is_array($swt) ? $swt['id'] : 0;

// Generate tender number using sub_code
$wo2 =  $this->generatetenderNumber($workordermonth, $year1, $subCode);

// Set the correct ID back to form data before saving
$postData['work_type_sub_cat_id'] = $swtId;

// Continue forming the ref number
$postData['tender_ref_number'] = cfg('numbering.tender_prefix') . '/' . $goid . '/' . $div3 . '/' . $dis3 . '/' . $wo2;

          $postData['tender_announcement_date'] = formatDateYMD($postData['tender_announcement_date']);
          $postData['tender_available_from_date'] = formatDateYMD($postData['tender_available_from_date']);
          $postData['tender_available_to_date'] = formatDateYMD($postData['tender_available_to_date']);
          $postData['tender_pre_bid_meeting_date'] = formatDateYMD($postData['tender_pre_bid_meeting_date']);
          $postData['tender_last_date_submission'] = formatDateYMD($postData['tender_last_date_submission']);
          $postData['tender_opening_date'] = formatDateYMD($postData['tender_opening_date']);
          $postData['tender_financial_bid_opening_date'] = formatDateYMD($postData['tender_financial_bid_opening_date']);
          $postData['tender_financial_bid_end_date'] = formatDateYMD($postData['tender_financial_bid_end_date']);
          $postData['extension_date'] = formatDateYMD($postData['extension_date']);
          $postData['gopackageNo'] ='Package ' .$postData['gopackage'];
        // Print_r($postData);
         $tenderInitiateModel->insert($postData);
       $last_insert_id = $tenderInitiateModel->getInsertID();
    //   Print_r($postData);echo "$last_insert_id"; die('logu');
       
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
               'module_name' => 'admin_initiateTender',
              'created_by' => $this->session->id,
               'ipaddress' => $this->request->getIPAddress(),
       
               ];
              $this->db->table('tender_documents')->insert($boq1);
             }
            }
             /* EOF tender_boq_document Document upload */ 
             
             
                /* Start tender_document Document upload */ 
           /* if($this->request->getFile('tender_document')) {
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
            }*/
             /* EOF tender_document Document upload */ 
             
               /* Start tender_drawings_document Document upload */ 
          /*  if($this->request->getFile('tender_drawings_document')) {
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
            }*/
             /* EOF tender_drawings_document Document upload */ 
             
             
               /* Start tender_conditions_document Document upload */ 
           /* if($this->request->getFile('tender_conditions_document')) {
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
            }*/
             /* EOF tender_conditions_document Document upload */ 
             
               /* Start tender_rfp_document Document upload */ 
            /*if($this->request->getFile('tender_rfp_document')) {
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
            }*/
             /* EOF tender_rfp_document Document upload */ 
             
               /* Start tender_paper_ad_document Document upload */ 
           /* if($this->request->getFile('tender_paper_ad_document')) {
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
            }*/
             /* EOF tender_paper_ad_document Document upload */ 
             
            //  if($this->request->getFile('other_tender_documents')) {
            //      $boq = $this->request->getFile('other_tender_documents');
            //      if ($boq->isValid() && ! $boq->hasMoved()){
            //       $newName1 = 'other_tender_documents_'.$file->getRandomName();
                   
            //          $file->move('../public/uploads/otherTender', $newName1); 
                    
            //         $otd = [
            //   'tender_id' => $last_insert_id,
            //   'document_name' => $newName1,
            //   'path' => 'uploads/otherTender',
            //   'reference_type' => 'tender_initiation',
            //   'document_type' => 'Tenderdocumentsandplans',
            //   'module_name' => 'admin_initiateTender',
            //   'created_by' => $this->session->id,
            //   'ipaddress' => $this->request->getIPAddress(),
       
            //   ];
            //   $this->db->table('tender_documents')->insert($otd);
            //  }
            // }
                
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
                      'document_type' => 'Tenderdocumentsandplans',
                      'module_name' => 'admin_initiateTender',
                      'created_by' => $this->session->id,
                      'ipaddress' => $this->request->getIPAddress(),
                      
                      ];
                        $this->db->table('tender_documents')->insert($otd);
              
              
            //       /* $data = [
            //             'filename' => $file->getClientName(),
            //             'filepath' => 'uploads/otherTender/' . $newName,
            //             'type' => $file->getClientExtension()
            //         ];*/
            //       //  $fileUploadModel = new FileUploadModel();
            //     //    $fileUploadModel->save($data);
            //       //  $filesUploaded++;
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
 
            $tenderGovtId   = $postData['tender_govt_id'];
            $packageNumber  = $postData['gopackage'];
            $status = $postData['status'];
            
            // Common condition
            $condition = [
                'govt_order_id' => $tenderGovtId,
                'package'       => $packageNumber,
            ];

            // Increment 'statics'
            $this->GoPackageWorkModel->where($condition)->increment('statics');

            // Update 'status'
            $this->GoPackageWorkModel->where($condition)->set('status', $status)->update();
            
            session()->setFlashdata('message', "Tender Initiated Successfully - " . $postData['tender_ref_number']);
            session()->setFlashdata('alert-class', 'alert-success');

            if ($action === 'submit') {
                return redirect()->route('viewTendersByGO', [$tenderGovtId, $packageNumber]);
            }elseif ($action === 'next') {
                return redirect()->route('tender/create');
            }else{
                return redirect()->route('tender/create');
            }     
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
        $data['districts'] = $db->query("select * from districts Where division_id = '".$divisionId."' AND active_status = 1 order by district_name ASC")->getResultArray();
        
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
    public function viewTendersByGO($goId="", $package = null){
        $data = [
            'title' => 'Pixous - GO list',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tender_golist_active' => 'active',
             
            ];
       
        if(!empty($goId)){
            $data['goInfo'] = $this->db->query('select * from govt_orders where govt_order_id='.$goId)->getResultArray();
            if($package != null){
                $data['tender_initiation'] = $this->db->query("select * from tender_initiation where tender_govt_id=".$goId." And gopackageNo='Package $package'")->getResult();
            }else{
                $data['tender_initiation'] = $this->db->query('select * from tender_initiation where tender_govt_id='.$goId)->getResult();
            }
        }else{
           
           $data['tender_initiation'] = "";
        }
      
       
         echo view('common/header',$data);
        echo view('tender/viewTendersByGO',$data);
        echo view('common/footer');
   }
    public function awardConfirmation(){
        $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
        $db = \Config\Database::connect();
         helper(['form']);
        $userData = $session->get();
       // pr($userData);
        if($userData['login_type']==3){

           $dd =  $db->query('select * from users where userid = '.$userData["id"])->getRow();
           $divisionAccess = $dd->divisionAccess;
            
        }
        $data = [
            'title' => 'Pixous - Award Confirmation',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tender_award_confirmation' => 'active',
             
            ];
    if($userData['login_type']==3){

           $tenderAwarded =   $this->db->query("select ts.* from tender_session_info ts left join tender_initiation ti on ts.tender_id=ti.tender_initiation_id where ts.session_step_name = 'tender_award' AND ti.tender_division in ('$divisionAccess')  ")->getResult();
            // print_r()
        }else{
            $tenderAwarded =   $this->db->query("select * from tender_session_info where session_step_name = 'tender_award'  ORDER BY created_at DESC limit 10")->getResult();
        }
//   $tenderAwarded =   $this->db->query("select * from tender_session_info where session_step_name = 'tender_award'")->getResult();
 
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

       // Publishing sends one SMS per contractor (hundreds of calls): let it finish, even if the browser tab is closed
       set_time_limit(0);
       ignore_user_abort(true);

       $request = service('request');
      $postData = $request->getPost();
     // pr($postData);
    // die();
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
      
        
      
      
      
      /* Logu Tender Range 15-10-2024 New contractros assign based on category and class apr 7*/
      
      //
     if($boqmount <= 5000000){
          // class - 6,5,4,3,2,1  within division/district
             $contractorDetails = $this->db->query('select * from contractors where contractor_division ='.$division. ' AND (contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3 OR contractor_class = 4 OR contractor_class = 5 OR contractor_class = 6) and contractor_status=1 ')->getResult();
      }
      if($boqmount > 5000000 && $boqmount <= 20000000){
        // class 6,4,3,2,1 within division/district
              $contractorDetails = $this->db->query('select * from contractors where contractor_division ='.$division. ' AND (contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3 OR contractor_class = 4 OR contractor_class = 6) and contractor_status=1  ')->getResult();
      }  
      
      
       if($boqmount > 20000000 && $boqmount <= 50000000){
        // class 6,3,2,1 within division/district
              $contractorDetails = $this->db->query('select * from contractors where  (contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3 OR contractor_class = 6) and contractor_status=1  ')->getResult();
      }  
      
      
       if($boqmount > 50000000 && $boqmount <= 100000000){
            // class 6,2,1 within division/district
              $contractorDetails = $this->db->query('select * from contractors where (contractor_class = 1 OR contractor_class = 2 OR contractor_class = 6) and contractor_status=1  ')->getResult();
      } 
      
       if($boqmount > 100000000){
           
           if($boqmount > 100000000 && $boqmount < 250000000){
            // class 1 within division/district
              $contractorDetails = $this->db->query('select * from contractors where  (contractor_class = 1 OR contractor_class = 6) and contractor_status=1  ' )->getResult();
      
           }else{ // above 25 crore 
             // global for class 1   
             $contractorDetails = $this->db->query('select * from contractors where  contractor_class = 6 and contractor_status=1  ')->getResult();   
           }
        } 
        
      
          
          
     
      
      
      /* New contractros assign based on category and class apr 7*/
    
      $sms = "";
      
       if($contractorDetails){
         //   echo 'TENDER REF NUMBER'.$tenderDetails->tender_ref_number;
            $bcc = [];
            $cmobile = "";
            $tenderDetail = getTenderDetails($tenderId);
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
              
                $bcc[] = trim($contractoDetails->contractor_email);
                $cmobile .= '91'.$contractoDetails->contractor_mobile.',';
                $sms = '91'.trim($contractoDetails->contractor_mobile);
           $con_name = $conDetails->contractor_companyname;
        //   $smstext = "Dear Contractor, your username is username and password is password. -TAHDCO"; 
         
           
        $smstextnew ="Hi ".$con_name.", New TAHDCO tender available. Access full documents and bid deadline in your Contractor account. For help, contact us. -TAHDCO";
         
           
               
            
        $cmobile = '91'.$contractoDetails->contractor_mobile;

      
      if($cmobile){
       sendSMSOG('1107169390123025740',$smstextnew,trim($cmobile));
      }

            }
          /*  $smstextnew ="Hi Contractor, New TAHDCO tender available. Access full documents and bid deadline in your Contractor account. For help, contact us. -TAHDCO";
               $cmobile = rtrim($cmobile, ',');
         // SMS    
             $requestParams = array(
              'apiKey' => 'pLhFKXebykSlzxpYqQQGfQ',
             'user' => 'TAHDCO',
             'password'=>'T@hdc0',
             'senderid'=>'TAHDCO',
             'channel'=>'Trans',
             'DCS'=>0,
             'flashsms'=>0,
             'number'=> $cmobile,
             'text'=>$smstextnew,
             'route'=>4,
             'peid'=>"1101634270000046830",
             'DLTTemplateId'=>"1107169390123025740");
      
$apiURL = "http://panel.smsmessenger.in/api/mt/SendSMS?"; 
foreach($requestParams as $key => $val){ 
    $apiURL .= $key.'='.urlencode($val).'&'; 
} 
$apiURL = rtrim($apiURL, "&"); */
 
// Send the GET request with cURL 
/*$ch = curl_init(); 
curl_setopt($ch, CURLOPT_URL, $apiURL); 
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
$response = curl_exec($ch); 
curl_close($ch); */

      /* pr($response);   
       echo $cmobile;
       echo '<br>';
       echo $apiURL;
       echo '<br>'; 
       pr($requestParams);
       die();*/
            
            
                // Email
                $mail_message='Dear Contractor,<br>';
                $mail_message.='
We are pleased to inform you that a new tender has been initiated by ' . cfg('brand.org_short') . '.<br> As a registered contractor, you are invited to submit a bid for this tender.<br>

The tender details are as follows:<br><br>

Tender ID: '.$tenderDetail->tender_id.'<br>
Tender number: '.$tenderDetail->tender_ref_number.'<br>
Deadline for bid submission: '.$tenderDetail->tender_last_date_submission.'<br><br>

To access the full tender documents and submit your bid, please log in to your ' . cfg('brand.org_short') . ' Contractor account and navigate to the tenders section.<br> If you have any questions or require further information, please do not hesitate to contact us.
<br><br>
Thank you for your interest in working with ' . cfg('brand.org_short') . '.<br><br>
Best regards<br>
[TEAM ' . cfg('brand.org_short') . ']';
                
		 		$email = \Config\Services::email();
                $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
                $email->setTo(TOEMAIL);
                $email->setBCC($bcc);
               // $email->setBCC($bcc);
                
                $email->setCC(BCCEMAILS);
                $email->setSubject(cfg('brand.org_short') . ' : New Tender has been published.');
                $email->setMessage($mail_message);
                
                $email->send();
                
                // SMS
                
                // SMS to Admin
                sleep(1);
                $session = session();
                $sesData =  $session->get();
                $sessionEmail = $sesData['email'];
                $emailids = getdivisionalAccessEmailByTender($tenderDetails->tender_initiation_id);
                $divsion = $this->db->query("select division_name from divisions where division_id = $tenderDetails->tender_division ")->getResult();
                
                  $mail_message1='Dear Admin(s),<br><br>';
                $mail_message1.='
New Tender has been Published. The tender details are as follows:<br><br>

Tender ID: '.$tenderDetail->tender_id.'<br>
Tender number: '.$tenderDetail->tender_ref_number.'<br>
Tender Division : '.$divsion[0]->division_name.'<br><br>

Best regards<br>
[TEAM ' . cfg('brand.org_short') . ']';
                
		 		$email1 = \Config\Services::email();
                $email1->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
                $email1->setTo(TOEMAIL);
                $email1->setCC($emailids,$sessionEmail);
                $email->setBCC($bcc);
                
                $email1->setSubject(cfg('brand.org_short') . ' : New Tender has been published - Admin.');
                $email1->setMessage($mail_message1);
                
                $email1->send();
                

             
      
                   
 
//print_r($result);

 $smsData = [
        'tender_id' => $tenderId,
        'response' => json_decode($result, true)
       
        
        
        ];
       // $smsid = $this->db->table('smsLog')->insert($smsData);
                
           // pr($contractorTenders);
            
        }else{
            echo 'No contractors_level2';
        }
        
        $tenderGovtId = $tenderDetails->tender_govt_id;
        $tenderPackage = (int) str_replace(['Package', ' '], '', $tenderDetails->gopackageNo);
        if(!empty($tenderGovtId) && !empty($tenderPackage)) {
            $this->GoPackageWorkModel->where('govt_order_id', $tenderGovtId)->where('package', $tenderPackage)->set('status', 'Tender Published')->update();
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
      session()->setFlashdata('message', 'Tender(s) Published Successfully!');
      session()->setFlashdata('alert-class', 'alert-success');
     return redirect()->route('publishedTenders');
       
   }
    public function publishedTendersold(){
       $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
        $db = \Config\Database::connect();
         helper(['form']);
        $userData = $session->get();
        // pr($userData);
        if($userData['login_type']==3){

           $dd =  $db->query('select * from users where userid = '.$userData["id"])->getRow();
           $divisionAccess = $dd->divisionAccess;
            
        }
        
        $data = [
            'title' => 'Pixous - Published Tenders ',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'publishedTenders' => 'active',
             
            ];
            if($userData['login_type']==3){
                $cntTenders = $this->db->query("select a.tender_initiation_id,MAX(a.tender_id) from tender_initiation a join contractors_tenders b on a.tender_initiation_id = b.tender_id  Where a.tender_division IN('$divisionAccess') group by b.tender_id")->getNumRows();
            }else
            {
                $cntTenders = $this->db->query("select a.tender_initiation_id,MAX(a.tender_id) from tender_initiation a join contractors_tenders b on a.tender_initiation_id = b.tender_id group by b.tender_id")->getNumRows();
            }
            if($cntTenders){
                //$tendersList = $this->db->query("select b.created_at,a.tender_boq_amount,a.tender_title,a.tender_ref_number,a.tender_initiation_id,MAX(a.tender_id) from tender_initiation a join contractors_tenders b on a.tender_initiation_id = b.tender_id")->getResult();
                 if($userData['login_type']==3){
                      $tendersList = $this->db->query("select distinct(a.tender_initiation_id),b.created_at,a.tender_boq_amount,a.tender_title,a.tender_ref_number,a.tender_division from tender_initiation a join contractors_tenders b on a.tender_initiation_id = b.tender_id where a.tender_division IN('$divisionAccess')   ")->getResult();
                 }else{
                      $tendersList = $this->db->query("select distinct(a.tender_initiation_id),b.created_at,a.tender_boq_amount,a.tender_title,a.tender_ref_number from tender_initiation a join contractors_tenders b on a.tender_initiation_id = b.tender_id ")->getResult();
                 }
                //  $tendersList = $this->db->query("select distinct(a.tender_initiation_id),b.created_at,a.tender_boq_amount,a.tender_title,a.tender_ref_number from tender_initiation a join contractors_tenders b on a.tender_initiation_id = b.tender_id")->getResult();
                // pr($divisionAccess);
                $data['tender_initiation'] = $tendersList;
                for($i=0;$i<count($tendersList);$i++)
                {
                    if($userData['login_type']==3){
                        // echo "Select contractor_id from contractors_tenders ct left join tender_initiation ti on ct.tender_id=ti.tender_initiation_id  where ti.tender_division IN('$divisionAccess') and ct.tender_id=$tendersList[$i]->tender_initiation_id "; die();
                        // pr($tendersList[$i]->tender_initiation_id);
                        
                        $contractors = $this->db->query("Select contractor_id,ti.tender_division from contractors_tenders ct left join tender_initiation ti on ct.tender_id=ti.tender_initiation_id  where ti.tender_division IN('$divisionAccess') and ct.tender_id=".$tendersList[$i]->tender_initiation_id  )->getResult();
                    }else{
                        $contractors = $this->db->query("Select contractor_id,ti.tender_division from contractors_tenders ct left join tender_initiation ti on ct.tender_id=ti.tender_initiation_id  where  ct.tender_id=".$tendersList[$i]->tender_initiation_id  )->getResult();
                    }
                    if($userData['login_type']==3){
                        if($contractors){
                           
                          $data['tender_initiation'][$i]->assignedContractors =  $contractors;
                        }else{
                          $data['tender_initiation'][$i]->assignedContractors =  "";  
                        }
                    }else{
                        if($contractors){
                          $data['tender_initiation'][$i]->assignedContractors =  $contractors;
                        }else{
                          $data['tender_initiation'][$i]->assignedContractors =  "";  
                        }
                    }
                }
             
            }else{
                $data['tender_initiation'] = "";
            }
        //   pr($data);
         echo view('common/header',$data);
        echo view('tender/publishedTenders',$data);
        echo view('common/footer');
   }
    public function publishedTenders(){
        $data = [
            'title' => 'Pixous - Published Tenders ',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'publishedTenders' => 'active',
             
            ];
        $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
       
         helper(['form']);
        $userData = $session->get();
        
        if($userData['login_type']==3){

           $dd =  $this->db->query('select * from users where userid = '.$userData["id"])->getRow();
           $divisionAccess = $dd->divisionAccess;
            
        }
        $datacheck ="";
        $data['tender_initiation'] ="";
        // The published-tenders table is loaded by the getPublishedTenders ajax call (server-side DataTables);
        // this view does not use a server-side list, so the former full tender x contractor join (350k+ rows, ~20 s) was removed.
        $datacheck = "";
        
        $data['tender_initiation'] = $datacheck;
        echo view('common/header',$data);
        echo view('tender/publishedTenders',$data);
        echo view('common/footer');
    }
//     public function getPublishedTenders()
// {
//     $session = session();

//     // Redirect if not logged in
//     if (!$session->get('isLoggedIn')) {
//         return redirect()->to('/');
//     }

//     // Load form helper
//     helper(['form']);
    
//     // Get session data and validate
//     $userData = $session->get();
//     if (!isset($userData['login_type'], $userData['id'])) {
//         return $this->response->setStatusCode(400)->setBody("Invalid session data.");
//     }

//     // Check for Division Access if login_type is 3
//     $divisionAccess = null;
//     if ($userData['login_type'] == 3) {
//         $user = $this->db->table('users')->select('divisionAccess')->where('userid', $userData['id'])->get()->getRow();
//         $divisionAccess = $user ? $user->divisionAccess : null;
//     }

//     $tenders = [];
//     try {
//         // Build login_type condition based on division access
//         $divisionCondition = $divisionAccess ? " AND ti.tender_division IN(:divisionAccess:)" : "";
        
//         // Main SQL Query with parameter binding
//         $query = "SELECT DISTINCT ti.tender_initiation_id,COALESCE(s.Sname, 'No Scheme Assigned') AS SchemeName, -- Fix for NULL scheme names,
//                          ti.tender_ref_number,
//                          FORMAT(ti.tender_boq_amount, 2, 'en_IND') AS work_value,
//                          DATE(ct.created_at) AS published_on,
//                          c.contractor_number,
//                          c.contractor_name,
//                          c.contractor_companyname,
//                          d.division_name,
//                          di.district_name,
//                          cc.category_name,
//                          ccl.class_name,
//                          c.contractor_mobile,
//                          ti.tender_title
//                   FROM tender_initiation ti
//                   LEFT JOIN contractors_tenders ct ON ti.tender_initiation_id = ct.tender_id
//                   LEFT JOIN contractors c ON ct.contractor_id = c.contractor_id AND c.contractor_status = 1
//                   LEFT JOIN divisions d ON c.contractor_division = d.division_id
//                   LEFT JOIN districts di ON c.contractor_district = di.district_id
//                   LEFT JOIN contractor_category cc ON c.contractor_category = cc.category_id
//                   LEFT JOIN contractor_class ccl ON c.contractor_class = ccl.class_id
// 				  LEFT JOIN scheme s ON ti.SchemeName = s.Sid
//                   WHERE c.contractor_status = 1 $divisionCondition";

//         // Run query with division access if available
//         $tenders = $this->db->query($query, ['divisionAccess' => $divisionAccess])->getResult();

//     } catch (\Exception $e) {
//         log_message('error', "Error fetching tenders: {$e->getMessage()}");
//         return $this->response->setStatusCode(500)->setBody("Error fetching tenders.");
//     }

//     return $this->response->setJSON($tenders);
// }


// public function getPublishedTenders()
// {
//     $request = service('request');
//     $session = session();

//     if (!$session->get('isLoggedIn')) {
//         return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
//     }

//     // DataTables parameters
//     $draw = $request->getPost('draw') ?? 1;
//     $start = $request->getPost('start') ?? 0;
//     $length = $request->getPost('length') ?? 10;
//     $searchValue = $request->getPost('search')['value'] ?? '';
//     $orderColumnIndex = $request->getPost('order')[0]['column'] ?? 0;
//     $orderDir = strtoupper($request->getPost('order')[0]['dir'] ?? 'ASC');

//     // Column map for ordering
//     $columns = [
//         'ti.tender_ref_number',
//         'SchemeName',
//         'ti.gopackageno',
//         'ti.tender_boq_amount',
//         'ct.created_at',
//         'c.contractor_number',
//         'c.contractor_name',
//         'c.contractor_companyname',
//         'd.division_name',
//         'di.district_name',
//         'cc.category_name',
//         'c.contractor_mobile'
//     ];

//     $orderColumn = $columns[$orderColumnIndex] ?? 'ct.created_at';

//     // Base SELECT
//     $builder = $this->db->table('tender_initiation ti')
//         ->select("
//             ti.tender_initiation_id,
//             COALESCE(s.Sname, 'No Scheme Assigned') AS SchemeName,
//             ti.tender_ref_number,
//             ti.gopackageno,
//             FORMAT(ti.tender_boq_amount, 2, 'en_IN') AS work_value,
//             DATE(ct.created_at) AS published_on,
//             c.contractor_number,
//             c.contractor_name,
//             c.contractor_companyname,
//             d.division_name,
//             di.district_name,
//             cc.category_name,
//             ccl.class_name,
//             c.contractor_mobile
//         ")
//         ->join('contractors_tenders ct', 'ti.tender_initiation_id = ct.tender_id', 'left')
//         ->join('contractors c', 'ct.contractor_id = c.contractor_id AND c.contractor_status = 1', 'left')
//         ->join('divisions d', 'c.contractor_division = d.division_id', 'left')
//         ->join('districts di', 'c.contractor_district = di.district_id', 'left')
//         ->join('contractor_category cc', 'c.contractor_category = cc.category_id', 'left')
//         ->join('contractor_class ccl', 'c.contractor_class = ccl.class_id', 'left')
//         ->join('scheme s', 'ti.SchemeName = s.Sid', 'left')
//         ->where('c.contractor_status', 1)
//         ->where('ct.created_at >=', date('Y-m-d', strtotime('-30 days'))); // ✅ Last 30 days only

//     // Filtering
//     if (!empty($searchValue)) {
//         $builder->groupStart()
//             ->like('ti.tender_ref_number', $searchValue)
//             ->orLike('c.contractor_name', $searchValue)
//             ->orLike('c.contractor_companyname', $searchValue)
//             ->orLike('d.division_name', $searchValue)
//             ->orLike('di.district_name', $searchValue)
//             ->orLike('cc.category_name', $searchValue)
//             ->orLike('ccl.class_name', $searchValue)
//         ->groupEnd();
//     }

//     // Total count before limit
//     $clonedBuilder = clone $builder;
//     $recordsTotal = $builder->countAllResults(false);

//     // Ordering & Pagination
//     $builder->orderBy($orderColumn, $orderDir)
//             ->limit($length, $start);

//     $query = $builder->get();
//     $data = $query->getResult();

//     // Return response
//     return $this->response->setJSON([
//         'draw' => intval($draw),
//         'recordsTotal' => $recordsTotal,
//         'recordsFiltered' => $recordsTotal,
//         'data' => $data
//     ]);
// }

public function getPublishedTenders()
{
    $request = service('request');
    $session = session();

    if (!$session->get('isLoggedIn')) {
        return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
    }

    
$draw = $request->getGet('draw') ?? 1;
$start = $request->getGet('start') ?? 0;
$length = $request->getGet('length') ?? 10;
$searchValue = $request->getGet('search')['value'] ?? '';
$orderColumnIndex = $request->getGet('order')[0]['column'] ?? 0;
$orderDir = strtoupper($request->getGet('order')[0]['dir'] ?? 'ASC');


    // Column index map
    $columns = [
        'ti.tender_ref_number',
        'SchemeName',
        'ti.gopackageno',
        'ti.tender_boq_amount',
        'ct.created_at',
        'c.contractor_number',
        'c.contractor_name',
        'c.contractor_companyname',
        'd.division_name',
        'di.district_name',
        'cc.category_name',
        'c.contractor_mobile'
    ];
    $orderColumn = $columns[$orderColumnIndex] ?? 'ct.created_at';

    $builder = $this->db->table('tender_initiation ti')
        ->select("
            ti.tender_initiation_id,
            COALESCE(s.Sname, 'No Scheme Assigned') AS SchemeName,
            ti.tender_ref_number,
            ti.gopackageno,
            FORMAT(ti.tender_boq_amount, 2, 'en_IN') AS work_value,
            DATE(ct.created_at) AS published_on,
            c.contractor_number,
            c.contractor_name,
            c.contractor_companyname,
            d.division_name,
            di.district_name,
            cc.category_name,
            ccl.class_name,
            c.contractor_mobile
        ")
        ->join('contractors_tenders ct', 'ti.tender_initiation_id = ct.tender_id', 'left')
        ->join('contractors c', 'ct.contractor_id = c.contractor_id AND c.contractor_status = 1', 'left')
        ->join('divisions d', 'c.contractor_division = d.division_id', 'left')
        ->join('districts di', 'c.contractor_district = di.district_id', 'left')
        ->join('contractor_category cc', 'c.contractor_category = cc.category_id', 'left')
        ->join('contractor_class ccl', 'c.contractor_class = ccl.class_id', 'left')
        ->join('scheme s', 'ti.SchemeName = s.Sid', 'left')
        ->where('c.contractor_status', 1)
        ->where('ct.created_at >=', date('Y-m-d', strtotime('-30 days')));  // Last 30 days

    // Search filter
    if (!empty($searchValue)) {
        $builder->groupStart()
            ->like('ti.tender_ref_number', $searchValue)
            ->orLike('c.contractor_name', $searchValue)
            ->orLike('c.contractor_companyname', $searchValue)
            ->orLike('d.division_name', $searchValue)
            ->orLike('di.district_name', $searchValue)
            ->orLike('cc.category_name', $searchValue)
            ->orLike('ccl.class_name', $searchValue)
        ->groupEnd();
    }

    // Clone before count
    $countBuilder = clone $builder;
    $recordsTotal = $countBuilder->countAllResults();

    // Apply ordering and pagination
    $builder->orderBy($orderColumn, $orderDir)
            ->limit($length, $start);

    $data = $builder->get()->getResult();

    return $this->response->setJSON([
        'draw' => intval($draw),
        'recordsTotal' => $recordsTotal,
        'recordsFiltered' => $recordsTotal,
        'data' => $data
    ]);
}





    public function RepublishedTenders(){
      $data = [
          'title' => 'Pixous - Reprocess Published Tender ',
          'BA_menu_open' => 'menu-open',
          'BA_menu_active' => 'active',
          'RepublishedTenders' => 'active',
           
          ];
      $session = session();
       if (!session()->get('isLoggedIn'))
      {
          return redirect()
              ->to('/');
      }
     
       helper(['form']);
      $userData = $session->get();
      
      if($userData['login_type']==3){

         $dd =  $this->db->query('select * from users where userid = '.$userData["id"])->getRow();
         $divisionAccess = $dd->divisionAccess;
          
      }
      $datacheck ="";
      $data['tender_initiation'] ="";
      try{
          if($userData['login_type']==3)
          {
              $login_type = " and ti.tender_division IN('$divisionAccess') ";
          }else{
              $login_type = "";
          }
              // Same result as before (a tender is listed when at least one active contractor is assigned), but
              // without joining every tender to all 370k+ assignment rows (that took ~4 s).
              $datacheck = $this->db->query("SELECT ti.tender_initiation_id,
                  ti.tender_ref_number,
                  COALESCE(s.Sname, 'No Scheme Assigned') AS SchemeName,
                  FORMAT(ti.tender_boq_amount,2,'en_IND') as work_value,
                  (SELECT DATE(MIN(ctp.created_at)) FROM contractors_tenders ctp WHERE ctp.tender_id=ti.tender_initiation_id) as published_on,
                  d.division_name,
                  di.district_name,
                  DATE_FORMAT(ti.tender_last_date_submission, '%d-%m-%Y') AS tender_last_date_submission,
                  ti.tender_initiation_id 
                  FROM tender_initiation ti 
                  LEFT JOIN divisions d on ti.tender_division=d.division_id
                  LEFT JOIN districts di on ti.tender_district=di.district_id
                  LEFT JOIN scheme s ON ti.SchemeName = s.Sid
                  WHERE EXISTS (SELECT 1 FROM contractors_tenders ct JOIN contractors c ON c.contractor_id=ct.contractor_id AND c.contractor_status=1 WHERE ct.tender_id=ti.tender_initiation_id)   $login_type")->getResult();
      }catch(Exception $e) {
      $error = $e->getMessage();
       throw new Exception("Error Saving file: message:  $e->getMessage()  code:  $e->getCode()");
      }
      
      $data['tender_initiation'] = $datacheck;
      echo view('common/header',$data);
      echo view('tender/RepublishedTenders',$data);
      echo view('common/footer');
  }
  public function reassignTendersToContractors()
  {
    $request = service('request');
    $postData = $request->getPost();
    $tenderIds = $postData['tenderIds'];

    if (empty($tenderIds)) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'No tenders selected']);
    }

    $successCount = 0;
    $errorCount = 0;

    foreach ($tenderIds as $tenderId) {
        $tenderDetails = $this->db->query('SELECT * FROM tender_initiation WHERE tender_initiation_id = ?', [$tenderId])->getRow();

        if (!$tenderDetails) {
            $errorCount++;
            continue;
        }

        $boqmount = (float) $tenderDetails->tender_boq_amount;
        $division = (int) $tenderDetails->tender_division;
        $eligibleContractors = [];

        // Determine contractor eligibility based on BOQ amount
        if ($boqmount <= 5000000) {
            // class - 6,5,4,3,2,1 within division/district
            $eligibleContractors = $this->db->query('select * from contractors where contractor_division = ' . $division . ' AND contractor_class IN (1, 2, 3, 4, 5, 6) and contractor_status = 1')->getResult();
        } elseif ($boqmount > 5000000 && $boqmount <= 20000000) {
            // class 6,4,3,2,1 within division/district
            $eligibleContractors = $this->db->query('select * from contractors where contractor_division = ' . $division . ' AND contractor_class IN (1, 2, 3, 4, 6) and contractor_status = 1')->getResult();
        } elseif ($boqmount > 20000000 && $boqmount <= 50000000) {
            // class 6,3,2,1 within division/district
            $eligibleContractors = $this->db->query('select * from contractors where contractor_class IN (1, 2, 3, 6) and contractor_status = 1')->getResult();
        } elseif ($boqmount > 50000000 && $boqmount <= 100000000) {
            // class 6,2,1 within division/district
            $eligibleContractors = $this->db->query('select * from contractors where contractor_class IN (1, 2, 6) and contractor_status = 1')->getResult();
        } elseif ($boqmount > 100000000) {
            if ($boqmount > 100000000 && $boqmount < 250000000) {
                // class 1 within division/district
                $eligibleContractors = $this->db->query('select * from contractors where contractor_class IN (1, 6) and contractor_status = 1')->getResult();
            } else { // above 25 crore 
                // global for class 1
                $eligibleContractors = $this->db->query('select * from contractors where contractor_class = 6 and contractor_status = 1')->getResult();   
            }
        } 

        if (empty($eligibleContractors)) {
            $errorCount++;
            continue;
        }

        foreach ($eligibleContractors as $contractor) {
            // Check if the contractor has already been assigned this tender
            $existingRecord = $this->db->table('contractors_tenders')
                ->where('contractor_id', $contractor->contractor_id)
                ->where('tender_id', $tenderDetails->tender_initiation_id)
                ->get()
                ->getRow();

            if (!$existingRecord) {
                // Insert contractor-tender assignment
                $contractorTenders = [
                    'tender_id' => $tenderDetails->tender_initiation_id,
                    'contractor_id' => $contractor->contractor_id,
                    'tender_assigned' => 1,
                    'created_by' => $this->session->id,
                ];
                $this->db->table('contractors_tenders')->insert($contractorTenders);

                // Send SMS to newly assigned contractors
                $smsText = "Hi " . $contractor->contractor_companyname . ", a new TAHDCO tender is available. Please check your account for details. -TAHDCO";
                sendSMSOG('1107169390123025740', $smsText, '91' . trim($contractor->contractor_mobile));

                // Add email to BCC list for notifications
                $bcc[] = trim($contractor->contractor_email);
            }
        }

        // Send email notifications to all eligible contractors
        if (!empty($bcc)) {
            $mailMessage = 'Dear Contractor,<br> A new ' . cfg('brand.org_short') . ' tender is now available. Log in to your account for details.';
            $email = \Config\Services::email();
            $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
            $email->setTo(TOEMAIL);
            $email->setBCC($bcc);
            $email->setSubject(cfg('brand.org_short') . ' : New Tender Published');
            $email->setMessage($mailMessage);
            $email->send();
        }

        $successCount++;
    }

    return $this->response->setJSON([
        'status' => 'success',
        'message' => "{$successCount} tenders republished successfully. {$errorCount} tenders could not be processed.",
    ]);
  }
  public function singlereassignTenderstoContractors()
    {
    // one SMS per newly assigned contractor: let it finish, even if the browser tab is closed
    set_time_limit(0);
    ignore_user_abort(true);
    $request = service('request');
    $postData = $request->getPost();
    $tenderId = $postData['tenderId'];

    if ($tenderId) {
        // Fetch the tender details
        $tenderDetails = $this->db->query('SELECT * FROM tender_initiation WHERE tender_initiation_id = ' . $tenderId)->getResult();
        $tenderDetails = $tenderDetails[0];
        $boqmount = $tenderDetails->tender_boq_amount;
        $bidType = $tenderDetails->tender_bid_type;
        $division = $tenderDetails->tender_division;

        // Determine eligible contractors based on `boqmount`
        if($boqmount <= 5000000){
          // class - 6,5,4,3,2,1  within division/district
             $contractorDetails = $this->db->query('select * from contractors where contractor_division ='.$division. ' AND (contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3 OR contractor_class = 4 OR contractor_class = 5 OR contractor_class = 6) and contractor_status=1  ')->getResult();
      }
      if($boqmount > 5000000 && $boqmount <= 20000000){
        // class 6,4,3,2,1 within division/district
              $contractorDetails = $this->db->query('select * from contractors where contractor_division ='.$division. ' AND (contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3 OR contractor_class = 4 OR contractor_class = 6) and contractor_status=1  ')->getResult();
      }  
      
      
       if($boqmount > 20000000 && $boqmount <= 50000000){
        // class 6,3,2,1 within division/district
              $contractorDetails = $this->db->query('select * from contractors where  (contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3 OR contractor_class = 6) and contractor_status=1  ')->getResult();
      }  
      
      
       if($boqmount > 50000000 && $boqmount <= 100000000){
            // class 6,2,1 within division/district
              $contractorDetails = $this->db->query('select * from contractors where (contractor_class = 1 OR contractor_class = 2 OR contractor_class = 6) and contractor_status=1  ')->getResult();
      } 
      
       if($boqmount > 100000000){
           
           if($boqmount > 100000000 && $boqmount < 250000000){
            // class 1 within division/district
              $contractorDetails = $this->db->query('select * from contractors where  (contractor_class = 1 OR contractor_class = 6) and contractor_status=1  ' )->getResult();
      
           }else{ // above 25 crore 
             // global for class 1   
             $contractorDetails = $this->db->query('select * from contractors where  contractor_class = 6 and contractor_status=1  ')->getResult();   
           }
        } 
        
      
          
          
     
            // pr($contractorDetails);
        if ($contractorDetails) {
            $bcc = [];
            $cmobile = "";
            $i=1;
            foreach ($contractorDetails as $conDetails) {
                // Check if this contractor and tender pair already exists
                $existingRecord = $this->db->table('contractors_tenders')
                    ->where('contractor_id', $conDetails->contractor_id)
                    ->where('tender_id', $tenderDetails->tender_initiation_id)
                    ->get()
                    ->getRow();

                // Only insert if no existing record is found
                if (!$existingRecord) {
                    
                    $contractorTenders = [
                        'tender_id' => $tenderDetails->tender_initiation_id,
                        'contractor_id' => $conDetails->contractor_id,
                        'tender_assigned' => 1,
                        'created_by' => $this->session->id,
                    ];
                    
                //   $status =$this->db->table('contractors_tenders')->insert($contractorTenders);
                    $insertResult = $this->db->table('contractors_tenders')->insert($contractorTenders);
                    if (!$insertResult) {
                        $error = $this->db->error(); // Get the last database error
                        return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to insert: ' . $error['message']]);
                    }else{
                         $i++;
                    }
                    
                }

                $contractoDetails = getContractorDetails($conDetails->contractor_id);
                $bcc[] = trim($contractoDetails->contractor_email);
                $cmobile .= '91' . $contractoDetails->contractor_mobile . ',';

                $smsText = "Hi " . $conDetails->contractor_companyname . ", New TAHDCO tender available. Access full documents and bid deadline in your Contractor account. For help, contact us. -TAHDCO";
                if (!$existingRecord) {
                    sendSMSOG('1107169390123025740', $smsText, trim('91' . $contractoDetails->contractor_mobile));
                }
            }

            // Send notification email to contractors
            $mailMessage = 'Dear Contractor,<br>We are pleased to inform you that a new tender has been initiated by ' . cfg('brand.org_short') . '. You are invited to submit a bid. <br>';
            $mailMessage .= 'Tender ID: ' . $tenderDetails->tender_initiation_id . '<br>';
            $mailMessage .= 'Deadline for bid submission: ' . $tenderDetails->tender_last_date_submission . '<br>';

            $email = \Config\Services::email();
            $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
            $email->setTo(TOEMAIL);
            $email->setBCC($bcc);
            $email->setSubject(cfg('brand.org_short') . ' : New Tender has been published.');
            $email->setMessage($mailMessage);
            $email->send();

            return $this->response->setJSON(['status' => 'success', 'message' => 'Tender published successfully! inserted count '.$i]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'No contractors found for this tender.']);
        }
    } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'No tender ID provided']);
    }
}
    public function controctorApply(){
        $data = [
            'title' => 'Pixous - Tender - Contractors Applied ',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'controctorApply' => 'active',
             
            ];
        $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
       
         helper(['form']);
        $userData = $session->get();
        
        if($userData['login_type']==3){

           $dd =  $this->db->query('select * from users where userid = '.$userData["id"])->getRow();
           $divisionAccess = $dd->divisionAccess;
            
        }
        $datacheck ="";
        $data['tender_initiation'] ="";
        try{
            if($userData['login_type']==3)
            {
                $login_type = " and ti.tender_division IN('$divisionAccess') ";
            }else{
                $login_type = "";
            }
                $datacheck = $this->db->query("SELECT 
    ti.tender_ref_number AS tref_number,
    COALESCE(s.Sname, 'No Scheme Assigned') AS SchemeName, -- Fix for NULL scheme names
    cst.boq_amount AS work_value,
    cst.created_at AS published_on,
    dt.division_name AS tender_division,
    dit.district_name AS tender_district,
    c.contractor_number AS con_number,
    c.contractor_name AS con_name,
    c.contractor_companyname AS con_com_name,
    d.division_name AS con_division,
    di.district_name AS con_district,
    cc.category_name AS cat_name,
    ccl.class_name AS class_name,
    c.contractor_mobile AS con_mobile
FROM contractor_submitted_tenders cst 
LEFT JOIN tender_initiation ti ON cst.tender_id = ti.tender_initiation_id
LEFT JOIN contractors c ON cst.contractor_id = c.contractor_id
LEFT JOIN divisions d ON c.contractor_company_division = d.division_id
LEFT JOIN districts di ON c.contractor_company_district = di.district_id
LEFT JOIN divisions dt ON ti.tender_division = dt.division_id
LEFT JOIN districts dit ON ti.tender_district = dit.district_id
LEFT JOIN contractor_category cc ON c.contractor_category = cc.category_id
LEFT JOIN contractor_class ccl ON c.contractor_class = ccl.class_id 
LEFT JOIN scheme s ON ti.SchemeName = s.Sid
WHERE c.contractor_status = 1 
AND ti.tender_ref_number IS NOT NULL
AND dt.division_name IS NOT NULL 
AND dit.district_name IS NOT NULL 
AND di.district_name IS NOT NULL
$login_type")->getResult();

                                                   
        }catch(Exception $e) {
        $error = $e->getMessage();
         throw new Exception("Error Saving file: message:  $e->getMessage()  code:  $e->getCode()");
        }
        
        $data['tender_initiation'] = $datacheck;
        echo view('common/header',$data);
        echo view('tender/controctorApply',$data);
        echo view('common/footer');
    }
    public function openTendersList(){
        $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
        $db = \Config\Database::connect();
         helper(['form']);
        $userData = $session->get();
      
        if($userData['login_type']==3){

           $dd =  $db->query('select * from users where userid = '.$userData["id"])->getRow();
           $divisionAccess = $dd->divisionAccess;
        }
        
       
         
      
        $data['title'] = 'Pixous - Open and Award Tenders';
        $data['BA_menu_open'] = 'menu-open';
        $data['openTender'] = 'active';
        $data['BA_menu_active'] = 'active';
        $data['golist'] = $db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
        $data['workType'] = $db->query('select * from work_type order by work_type_id ASC')->getResult();
        $data['bidType'] = $db->query('select * from bid_type order by bid_type_id ASC')->getResult();
        $data['districts'] = $db->query('select * from districts order by district_name ASC')->getResult();
        $data['divisions'] = $db->query('select * from divisions order by division_name ASC')->getResult();
        $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
       $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
        $tenderData =   $session->get('tenderData') ?? [];
        $data['tenderData'] = $tenderData;
         
          //  $data['tender_initiation'] = $this->db->query('Select * from tender_initiation where DATEDIFF(NOW(), tender_opening_date) <= 7')->getResult();      
            // $data['tender_initiation'] = $this->db->query('Select * from tender_initiation where DATEDIFF(NOW(), tender_opening_date) <= 7 or DATEDIFF(NOW(), tender_financial_bid_opening_date) <=7')->getResult(); 
            if($userData['login_type']==3){  
                $dd =  $db->query('select * from users where userid = '.$userData["id"])->getRow();
                if($dd){
                $divisionAccess = $dd->divisionAccess;
              //  echo 'Select a.* from tender_initiation a left join tender_opened b on a.tender_initiation_id = b.tender_id where a.tender_division in ('.$divisionAccess.') AND (DATEDIFF(NOW(), a.tender_opening_date) <= 7 or DATEDIFF(NOW(), a.tender_financial_bid_opening_date) <=7)   order by b.tender_opened_status DESC';
                $data['tender_initiation'] = $this->db->query('Select a.* from tender_initiation a left join tender_opened b on a.tender_initiation_id = b.tender_id where a.tender_division in ('.$divisionAccess.') AND (DATEDIFF(NOW(), a.tender_opening_date) <= 7 or DATEDIFF(NOW(), a.tender_financial_bid_opening_date) <=7)   order by b.tender_opened_status DESC')->getResult(); 
                }else{
                    $data['tender_initiation'] = $this->db->query('Select a.* from tender_initiation a left join tender_opened b on a.tender_initiation_id = b.tender_id where DATEDIFF(NOW(), a.tender_opening_date) <= 7 or DATEDIFF(NOW(), a.tender_financial_bid_opening_date) <=7 order by b.tender_opened_status DESC')->getResult();    
                }
            }else{
                $data['tender_initiation'] = $this->db->query('Select a.* from tender_initiation a left join tender_opened b on a.tender_initiation_id = b.tender_id where DATEDIFF(NOW(), a.tender_opening_date) <= 7 or DATEDIFF(NOW(), a.tender_financial_bid_opening_date) <=7 order by b.tender_opened_status DESC')->getResult(); 
            }
           
         
        echo view('common/header',$data);
        echo view('tender/openTendersList',$data);
        echo view('common/footer');
       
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
   public function viewAndopenSession($id){
        $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }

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
        $conArray = '';
        $contractors = [];
        if($contractorsID)
        {
        for($i=0;$i<count($contractorsID);$i++){
            $conArray .= $contractorsID[$i]->contractor_id.',';
            
        }
        $conArray = rtrim($conArray, ",");
        if(!empty($conArray)){
            $contractors = $this->db->query("select a.*,b.*,b.created_at as contractor_submitted_date from contractors a join contractor_submitted_tenders b on a.contractor_id = b.contractor_id  WHERE a.contractor_id in ($conArray) and b.tender_id=".$id)->getResult();
        }
        }
    
       
     
        if($contractors){
              $data['contractors'] = $contractors;
            foreach($contractors as $key=>$value){
                // pr($value);
                    $checknumber = is_numeric($value->contractor_quote_percentage);
    if($checknumber == ""){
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
        echo view('tender/viewAndopenSession',$data);
        echo view('common/footer');
       
   }
   public function viewAwardDetails($id){
        $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }

        $data['title'] = 'TAHDCO - Tender Award Details';
        $data['BA_menu_open'] = 'menu-open';
        $data['openTender'] = 'active';
        
          
         $data['tender'] = getTenderDetails($id);
         
          $boqcnt = $this->db->query("select * from boq_materials where tender_initiation_id=".$id)->getNumRows();
        if($boqcnt){
            $boqDetails = $this->db->query("select * from boq_materials where tender_initiation_id=".$id)->getResult();
          $data['tender']->boqDetails =  $boqDetails; 
        }
         
        $contractorsID = $this->db->query("select * from contractor_submitted_tenders where tender_id=".$id)->getResult();
        $conArray = '';
        $contractors = [];
        if($contractorsID)
        {
        for($i=0;$i<count($contractorsID);$i++){
            $conArray .= $contractorsID[$i]->contractor_id.',';
            
        }
        $conArray = rtrim($conArray, ",");
        if(!empty($conArray)){
            $contractors = $this->db->query("select a.*,b.*,b.created_at as contractor_submitted_date from contractors a join contractor_submitted_tenders b on a.contractor_id = b.contractor_id  WHERE a.contractor_id in ($conArray) and b.tender_id=".$id)->getResult();
        }
        }
    
       
     
        if($contractors){
              $data['contractors'] = $contractors;
            foreach($contractors as $key=>$value){
                // pr($value);
                    $checknumber = is_numeric($value->contractor_quote_percentage);
    if($checknumber == ""){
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
        echo view('tender/viewAwardDetails',$data);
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
  
  $query = $this->db->query('select * from tender_opened where  tender_id = '.$id)->getResult();
        // print_r($query);
        // 	$query = $this->db->query('select * from tender_opened where tender_opened_status=0 and tender_id = '.$id)->getResult();	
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
    //   pr($sees);die();
        

    $tenderData = [
       
        'tender_closed_datetime' => date('Y-m-d H:i:s'),
        'tender_opened_status' => 0,
        'tender_closed_by' => $this->session->id,
        'updated_at' => date('Y-m-d H:i:s')
        
        ];
      //$session->set($newdata);
        $this->db->table('tender_opened')->where('tender_id',$id)->set($tenderData)->update();
        // $this->db->table('tender_opened')->insert($tenderData);
           
        // echo view('tender/ajaxListBidders',$data);
        
       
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
	   // $query = $this->db->query('select * from tender_session_info where contractor_id ='.$postData['contractorID']. ' AND tender_id = '.$postData['tenderID']. ' AND session_step_name = '.$postData['sessionStep'])->getResult();	
       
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


   public function ajaxPostFinancialBidBOQ(){
    //$request = service('request');
   $postData = $this->request->getPost();
   
   
   $boqcount = $postData['totalitems'];
   
   if($boqcount){
for($i=0;$i<$boqcount;$i++){

$data2[$i] = [
   'tender_initiation_id' => $postData['tenderidboq'],
   //'department_id' => $postData['department_id'],
   //'govt_order_id' =>$postData['tender_govt_id'],
   'contractor_id' =>$postData['contractorIDboq'],
   'quantity' => $postData['boq_qty'][$i],
   'quantity_negotiated' => $postData['boq_qty_new'][$i],
   'measurement' => $postData['boq_measurement'][$i],
   'item' => $postData['boq_item_name'][$i],
   'item_reference' => $i+1,
   'description' => $postData['boq_item_description'][$i],
   'tnbp' => $postData['boq_tnbp'][$i],
   'nbc' => $postData['boq_nbc'][$i],
   'unit_price' =>$postData['boq_unit_price'][$i],
   'unit_price_negotiated' =>$postData['boq_unit_price_new'][$i],
   'units' =>$postData['boq_units'][$i],
   'sub_total' =>$postData['boq_sub_total'][$i],
   'sub_total_negotiated' =>$postData['boq_sub_total_new'][$i],
   'created_by' => $this->session->id
   ];


   //echo pr($data2);
   //die();



      }
      $this->db->table('boq_materials_contractors_negotiated')->insertBatch($data2);
      $data1 = [
        
        'tender_id' => $postData['tenderidboq'],
        'contractor_id' =>$postData['contractorIDboq'],
        'session_step_name'	=> 'boq_negotiation',
        'is_published' => 1,
        'session_step_details' => json_encode($postData),
         'created_by' => $this->session->id,

      ];
      $this->db->table('tender_session_info')->insert($data1);
   }
//echo pr($postData);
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
        
        
        $data = [
         'tender_opened_status' => 0,
           'is_awarded' => 1
          ];
          
        $this->db->table('tender_opened')->where('tender_id',$postData['tenderID'])->set($data)->update();
        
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
        
         $data = [
         'tender_opened_status' => 0,
         'is_awarded' => 1
          
          ];
          
        $this->db->table('tender_opened')->where('tender_id',$postData['tenderID'])->set($data)->update();
        
        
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
   

//   public function edit($id = 0){
//     //die($id);

//      $session = session();
//          if (!session()->get('isLoggedIn'))
//         {
//             return redirect()
//                 ->to('/');
//         }
//       // die($id);
//      $id = base64_decode($id);
//     //  die($id);
//     /*  echo base64_encode(123);  //MTIz
//  echo "<br>";
//  echo base64_decode(base64_encode(123)); //123*/
 
//         helper(['form']);
//       $tenderDetails = getTenderDetails($id);
//       //  pr($tenderDetails);die();
//         $db = \Config\Database::connect();
//         $data['title'] = 'Pixous - Open and Award Tenders';
//         $data['BA_menu_open'] = 'menu-open';
//         $data['tender_initiate_active'] = 'active';
//         $data['golist'] = $db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
//         $data['schame'] = $db->query('SELECT * FROM scheme ORDER BY Sname ASC')->getResult();
//         $data['workType'] = $db->query('select * from work_type order by work_type_id ASC')->getResult();
//         $data['bidType'] = $db->query('select * from bid_type order by bid_type_id ASC')->getResult();
//         // $data['districts'] = $db->query('select * from districts where division_id = '.$tenderDetails->tender_division)->getResult();
//         $data['divisions'] = $db->query('select * from divisions order by division_name ASC')->getResult();
//         // $data['districts'] = $db->query('select * from districts where division_id = '.$tenderDetails->tender_division)->getResult();
//         $builder = $db->table('districts');
// $data['districts'] = $builder->getWhere(['division_id' => $tenderDetails->tender_division])->getResult();
//         $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
//       $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
//         //  $data['subcategories'] = $this->db->query('Select * from work_type where work_type_main_id ='.$tenderDetails->work_type_main_cat_id.' order by work_type_sub ASC')->getResult();
//          $data['subcategories'] = $this->db
//     ->table('work_type')
//     ->where('work_type_main_id', $tenderDetails->work_type_main_cat_id)
//     ->orderBy('work_type_sub', 'ASC')
//     ->get()
//     ->getResult();
         
         
//         $tenderData =   $session->get('tenderData') ?? [];
//         $data['tenderData'] = $tenderData;
//          //if (!empty($tenderData['tender_initiation_id']) && !empty($tenderData['govt_order_id']) && !empty($tenderData['department_id'])) {  
//       //  $ti =  $this->db->query('Select * from tender_initiation where tender_initiation_id='.$id)->getResultArray();  
//       $ti = getTenderDetailsArray($id);
//          if($ti){
//             $data['tender_initiation'] = $ti; 
//               $boqcnt = $this->db->query("select * from boq_materials where tender_initiation_id=".$id)->getNumRows();
//             if($boqcnt){
//                 $boqDetails = $this->db->query("select * from boq_materials where tender_initiation_id=".$id)->getResultArray();
//               $data['tender_initiation']['boqDetails'] =  $boqDetails; 
//             }else{
//                 $data['tender_initiation']['boqDetails'] =  ""; 
//             }
//          }else{
//              $data['tender_initiation'] = "";
//          }
//         //  $Package = $this->db->query("SELECT gopackageNo ,tender_ref_number FROM tender_initiation WHERE gopackageNo <> '' AND tender_govt_id = " . (int)$ti['govt_order_id'])->getResult();
//     //   pr($Package); die();
//          if($ti['govt_order_id']){
//              $data['Package'] = $this->db->query("SELECT gopackageNo ,tender_ref_number FROM tender_initiation WHERE gopackageNo <> '' AND tender_govt_id = " . (int)$ti['govt_order_id'])->getResult();
//          $data['goInfo'] = $db->query('select * from govt_orders where govt_order_id='.$ti['govt_order_id'])->getResultArray();
//          }else{
//               $data['Package']= "";
//          $data['goInfo'] = "";
//          }
             
//          //}
//         //   Print_r($data['schame'][0]); 
      
//       echo view('common/header',$data);
//       echo view('tender/editTender',$data);
//       echo view('common/footer');
      
      
      
      

//   }

// public function edit($id = 0){
//     //die($id);

//      $session = session();
//          if (!session()->get('isLoggedIn'))
//         {
//             return redirect()
//                 ->to('/');
//         }
//       // die($id);
//      $id = base64_decode($id);
//     //  die($id);
//     /*  echo base64_encode(123);  //MTIz
//  echo "<br>";
//  echo base64_decode(base64_encode(123)); //123*/
 
//         helper(['form']);
//       $tenderDetails = getTenderDetails($id);
//       //  pr($tenderDetails);die();
//         $db = \Config\Database::connect();
//         $data['title'] = 'Pixous - Open and Award Tenders';
//         $data['BA_menu_open'] = 'menu-open';
//         $data['tender_initiate_active'] = 'active';
//         $data['golist'] = $db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
//         $data['workType'] = $db->query('select * from work_type order by work_type_id ASC')->getResult();
//         $data['bidType'] = $db->query('select * from bid_type order by bid_type_id ASC')->getResult();
//         // $data['districts'] = $db->query('select * from districts where division_id = '.$tenderDetails->tender_division)->getResult();
//         $data['divisions'] = $db->query('select * from divisions order by division_name ASC')->getResult();
        
//          $builder = $db->table('districts');
// $data['districts'] = $builder->getWhere(['division_id' => $tenderDetails->tender_division])->getResult();
//         $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
//       $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
        
//         $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
//     //   $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type_main_category')->getResult();
//         //  $data['subcategories'] = $this->db->query('Select * from work_type where work_type_main_id ='.$tenderDetails->work_type_main_cat_id.' order by work_type_sub ASC')->getResult();
//         $data['subcategories'] = $this->db
//     ->table('work_type')
//     ->where('work_type_main_id', $tenderDetails->work_type_main_cat_id)
//     ->orderBy('work_type_sub', 'ASC')
//     ->get()
//     ->getResult();
//         $tenderData =   $session->get('tenderData') ?? [];
//         $data['tenderData'] = $tenderData;
//          //if (!empty($tenderData['tender_initiation_id']) && !empty($tenderData['govt_order_id']) && !empty($tenderData['department_id'])) {  
//       //  $ti =  $this->db->query('Select * from tender_initiation where tender_initiation_id='.$id)->getResultArray();  
//       $ti = getTenderDetailsArray($id);
//          if($ti){
//             $data['tender_initiation'] = $ti; 
//               $boqcnt = $this->db->query("select * from boq_materials where tender_initiation_id=".$id)->getNumRows();
//             if($boqcnt){
//                 $boqDetails = $this->db->query("select * from boq_materials where tender_initiation_id=".$id)->getResultArray();
//               $data['tender_initiation']['boqDetails'] =  $boqDetails; 
//             }else{
//                 $data['tender_initiation']['boqDetails'] =  ""; 
//             }
//          }else{
//              $data['tender_initiation'] = "";
//          }
//       // pr($ti); die();
//          if($ti['govt_order_id']){
//          $data['goInfo'] = $db->query('select * from govt_orders where govt_order_id='.$ti['govt_order_id'])->getResultArray();
//          }else{
//          $data['goInfo'] = "";
//          }
             
//          //}
         
      
//       echo view('common/header',$data);
//       echo view('tender/editTender',$data);
//       echo view('common/footer');
//   }
  
  
// Prod edit function
public function edit($id = 0){
    

     $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
      
     
    //  $id = base64_decode($id);
     $decodedId = base64_decode($id);
    //  die($decodedId);
 $id = $decodedId;
//  die($id);
        helper(['form']);
      $tenderDetails = getTenderDetails($decodedId);
        //  pr($tenderDetails);die();
        $db = \Config\Database::connect();
        $data['title'] = 'Pixous - Open and Award Tenders';
        $data['BA_menu_open'] = 'menu-open';
        $data['tender_initiate_active'] = 'active';
        $data['golist'] = $db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
        $data['schame'] = $db->query('SELECT * FROM scheme ORDER BY Sname ASC')->getResult();
        $data['workType'] = $db->query('select * from work_type order by work_type_id ASC')->getResult();
        $data['bidType'] = $db->query('select * from bid_type order by bid_type_id ASC')->getResult();
        $data['divisions'] = $db->query('select * from divisions order by division_name ASC')->getResult();
        // $data['districts'] = $db->query('select * from districts where division_id = '.$tenderDetails->tender_division)->getResult();
        $builder = $db->table('districts');
        $data['districts'] = $builder->getWhere(['division_id' => $tenderDetails->tender_division])->getResult();
        
        $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
        $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
        //  $data['subcategories'] = $this->db->query('Select * from work_type where work_type_main_id ='.$tenderDetails->work_type_main_cat_id.' order by work_type_sub ASC')->getResult();
         
        $data['subcategories'] = $this->db
        ->table('work_type')
        ->where('work_type_main_id', $tenderDetails->work_type_main_cat_id)
        ->orderBy('work_type_sub', 'ASC')
        ->get()
        ->getResult(); 
         
        $tenderData =   $session->get('tenderData') ?? [];
        $data['tenderData'] = $tenderData;
         //if (!empty($tenderData['tender_initiation_id']) && !empty($tenderData['govt_order_id']) && !empty($tenderData['department_id'])) {  
        // $ti =  $this->db->query('Select * from tender_initiation where tender_initiation_id='.$id)->getResultArray();  
        //echo "logu $decodedId- $id";
    //   $ti = getTenderDetailsArray($decodedId);
    $cleanId = preg_replace('/\D/', '', $decodedId); // keep digits only
$ti = getTenderDetailsArray($decodedId);           // safe cast to int
    //  $ti = getTenderDetailsArray(trim(929));
    //   pr($ti);die();
         if($ti){
            $data['tender_initiation'] = $ti; 
              $boqcnt = $this->db->query("select * from boq_materials where tender_initiation_id=".$id)->getNumRows();
            if($boqcnt){
                $boqDetails = $this->db->query("select * from boq_materials where tender_initiation_id=".$id)->getResultArray();
              $data['tender_initiation']['boqDetails'] =  $boqDetails; 
            }else{
                $data['tender_initiation']['boqDetails'] =  ""; 
            }
         }else{
             $data['tender_initiation'] = "";
            // $data['tender_initiation'] = []; // ✅ use an empty array instead of string

         }
        //  $Package = $this->db->query("SELECT gopackageNo ,tender_ref_number FROM tender_initiation WHERE gopackageNo <> '' AND tender_govt_id = " . (int)$ti['govt_order_id'])->getResult();
    //   pr($ti); die();
         if(($ti) && $ti['govt_order_id']){
             $data['Package'] = $this->db->query("SELECT gopackageNo ,tender_ref_number FROM tender_initiation WHERE gopackageNo <> '' AND tender_govt_id = " . (int)$ti['govt_order_id'])->getResult();
         $data['goInfo'] = $db->query('select * from govt_orders where govt_order_id='.$ti['govt_order_id'])->getResultArray();
         }else{
              $data['Package']= "";
         $data['goInfo'] = "";
         }
             
         //}
        //   Print_r($data['schame'][0]); 
      
      echo view('common/header',$data);
      echo view('tender/editTender',$data);
      echo view('common/footer');
  }
   
    public function deleteTender()
    {
        $request = service('request');
        $postData = $request->getPost();
        
        $tenderInitiationId = $this->request->getVar('id');
        
        $result = $this->db->table('tender_initiation')->where('tender_initiation_id', $tenderInitiationId)->delete();
        
        
        $govtOrderId = $this->request->getVar('govt_id');
        $package = $this->request->getVar('package');
        
        if(!empty($govtOrderId) && !empty($package)){
            $condition = [
                'govt_order_id' => $govtOrderId,
                'package' => $package
            ];
        
            $this->GoPackageWorkModel->where($condition)->decrement('statics');
        
            $record = $this->GoPackageWorkModel->where($condition)->first();

            if ($record && $record['statics'] == 0) {
                $this->GoPackageWorkModel->where($condition)->set('status', 'Not Created')->update();
            }
        }
        
        return $this->response->setJSON(['status' => 'success',
        'message' => $result
        ]);
    }
   
   function tenderDatesChange(){
        $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
        $db = \Config\Database::connect();
         helper(['form']);
        $userData = $session->get();
       // pr($userData);
        if($userData['login_type']==3){

           $dd =  $db->query('select * from users where userid = '.$userData["id"])->getRow();
           $divisionAccess = $dd->divisionAccess;
            
        }
        
      
      $data = [
            'title' => 'Pixous - Tenders',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tenderDatesChange' => 'active',
             
            ];
            
            
            if($userData['login_type']==3){
            $cntTenders = $this->db->query("select t1.* from tender_initiation t1 left join tender_session_info t2 on t1.tender_initiation_id = t2.tender_id where t2.tender_id is null AND t1.tender_division IN('$divisionAccess')  ")->getNumRows();
            if($cntTenders){
               $data['tender_initiation'] = $this->db->query("select t1.* from tender_initiation t1 left join tender_session_info t2 on t1.tender_initiation_id = t2.tender_id where t2.tender_id is null AND t1.tender_division IN('$divisionAccess')  ")->getResult();
              
            }
            }
            else{
                 $cntTenders = $this->db->query("select t1.* from tender_initiation t1 left join tender_session_info t2 on t1.tender_initiation_id = t2.tender_id where t2.tender_id is null   ")->getNumRows();
            if($cntTenders){
               $data['tender_initiation'] = $this->db->query("select t1.* from tender_initiation t1 left join tender_session_info t2 on t1.tender_initiation_id = t2.tender_id where t2.tender_id is null   ")->getResult();
              
            }else{
                $data['tender_initiation'] = "";
                }
            }
         echo view('common/header',$data);
        echo view('tender/tenderDatesChange',$data);
        echo view('common/footer');
       
   }
   
   
      function editDate($id=0){
        $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
       $id = base64_decode($id);
    //  die($id);
    /*  echo base64_encode(123);  //MTIz
 echo "<br>";
 echo base64_decode(base64_encode(123)); //123*/
 
        helper(['form']);
        
       $tenderDetails = getTenderDetails($id);
      $data = [
            'title' => 'Pixous - Tenders',
            'BA_menu_open' => 'menu-open',
            'BA_menu_active' => 'active',
            'tenderDatesChange' => 'active',
             
            ];
            $ti =  $this->db->query('Select * from tender_initiation where tender_initiation_id='.$id)->getResultArray();  
         if($ti){
            $data['tender_initiation'] = getTenderDetails($id);
             
            
         }else{
             $data['tender_initiation'] = "";
         }
         echo view('common/header',$data);
        echo view('tender/editDate',$data);
        echo view('common/footer');
       
   }
   
   public function updateDates() {
        $request = service('request');
      $postData = $request->getPost();
      
       $id1 = $postData['tenderID'];
      
     
       if($postData['tenderBidType']==1){
          $data = [
        'tender_announcement_date' => $postData['tender_announcement_date'],
    'tender_publication_date_on_portal'  => $postData['tender_publication_date_on_portal'],
    'tender_available_to_date' => $postData['tender_available_to_date'],
    'tender_available_from_date' => $postData['tender_available_from_date'],
    'tender_pre_bid_meeting_date' => $postData['tender_pre_bid_meeting_date'],
    'tender_last_date_submission' => $postData['tender_last_date_submission'],
    'tender_opening_date' => $postData['tender_opening_date'],
    'extension_date' => $postData['extension_date'],
    
          
          ];
          
      }else{
          
           $data = [
        'tender_announcement_date' => $postData['tender_announcement_date'],
        'tender_publication_date_on_portal'  => $postData['tender_publication_date_on_portal'],
        'tender_available_to_date' => $postData['tender_available_to_date'],
        'tender_available_from_date' => $postData['tender_available_from_date'],
        'tender_pre_bid_meeting_date' => $postData['tender_pre_bid_meeting_date'],
        'tender_last_date_submission' => $postData['tender_last_date_submission'],
    
        'tender_financial_bid_opening_date' => $postData['tender_financial_bid_opening_date'],
        'tender_financial_bid_end_date' => $postData['tender_financial_bid_end_date'],
        'extension_date' => $postData['extension_date'],
          
          ];
          
      }
      $id1 = $postData['tenderID'];
      
      $this->db->table('tender_initiation')->update($data, ['tender_initiation_id' => $id1]);
      
        $tender = getTenderDetails($id1);
        
       $bidType= $tender->tender_bid_type;
       if($bidType==1){
           $openingDate = $tender->tender_opening_date;
           $endDate = "";
       }else{
           $openingDate = $tender->tender_financial_bid_opening_date;
           $endDate = $tender->tender_financial_bid_end_date;
       }
       
       
       
      $contractorsTenders =  $this->db->query("select a.contractor_id,b.contractor_mobile,b.contractor_email from contractors_tenders a join contractors b on a.contractor_id = b.contractor_id where a.tender_id='".$id1."'")->getResult();
       
      if($contractorsTenders){
         // pr($contractorsTenders);
          foreach($contractorsTenders as $conDetails){
           
                  
             
              
              // Send  notification mail to contractors with tender details 
              
                $bcc[] = trim($conDetails->contractor_email);
                $cmobile .= '91'.trim($conDetails->contractor_mobile).',';
            }
            
             // SMS
             $smstext = "Hi Contractor, Update: Tender ".$tender->tender_ref_number." last submission date changed to ".$tender->tender_last_date_submission." at ".$tender->tender_last_date_submission.". Contact us for any questions. -TAHDCO"; 
         
           
               
            
               $cmobile = rtrim($cmobile, ',');
      
             
             if($cmobile){
              sendSMSOG('1107168111646146752',$smstext,trim($cmobile));
             }
            
            
             // Email
                $mail_message ='Dear Contractor,';
                $mail_message.='
<br><br>We would like to inform you of a change in the tender dates "'.$tender->tender_ref_number.'". The new dates are: 
<br>Announcement Date :'.$tender->tender_announcement_date.'
<br>Available From date : '.$tender->tender_available_from_date.'
<br>Available To Date : '.$tender->tender_available_to_date.'
<br>Pre Bid Meeting Date : '.$tender->tender_pre_bid_meeting_date.'
<br>Last date for Submission : '.$tender->tender_last_date_submission.'
<br>Opening date : '.$openingDate.' , '. $endDate.'
              
<br><br>We apologize for any inconvenience this may have caused you. If you require any assistance or have any further questions, please do not hesitate to contact us.

<br><br>Thank you for your attention to this matter.
<br>Best regards,
<br>[TEAM ' . cfg('brand.org_short') . ']';

               // Send notification email to contractors
		 		$email = \Config\Services::email();
                $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
                $email->setTo(TOEMAIL);
                $email->setBCC($bcc);
                //$email->setBCC($bcc);
                
                $email->setSubject(cfg('brand.org_short') . ' : Updated tender dates available');
                $email->setMessage($mail_message);
                
               $ss =  $email->send();
            
  
                 
                
                
      }
      // ONLY FOR ADMINS
    // send notification email to different user types mapped with tender division
      
                $session = session();
                $sesData =  $session->get();
                $sessionEmail = $sesData['email'];
                
                 
                $emailids = getdivisionalAccessEmailByTender($tender->tender_initiation_id);
                $divsion = $this->db->query("select division_name from divisions where division_id = $tender->tender_division ")->getResult();
                
                  $mail_message1='Dear Admin(s),';
                $mail_message1.='
<br><br>We would like to inform you of a change in the tender dates "'.$tender->tender_ref_number.'". The new dates are: 
<br>Announcement Date :'.$tender->tender_announcement_date.'
<br>Available From date : '.$tender->tender_available_from_date.'
<br>Available To Date : '.$tender->tender_available_to_date.'
<br>Pre Bid Meeting Date : '.$tender->tender_pre_bid_meeting_date.'
<br>Last date for Submission : '.$tender->tender_last_date_submission.'
<br>Opening date : '.$openingDate.' , '. $endDate.'

<br><br>Best regards
<br>[TEAM ' . cfg('brand.org_short') . ']';
                
		 		$email1 = \Config\Services::email();
                $email1->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
                $email1->setTo(TOEMAIL);
                if($emailids){
                $emailids .= ','.$sessionEmail;
                $email1->setCC($emailids);
                }else{
                   $email1->setCC($sessionEmail);   
                }
                //$email->setBCC(BCCEMAILS);
                
                $email1->setSubject(cfg('brand.org_short') . ' : Updated tender dates available');
                $email1->setMessage($mail_message1);
                
                if($emailids){
                echo $emailids;
                }
                echo '<br>';
                 echo 'Session email'.$sessionEmail;
                $email1->send();
             //  pr($ss);
     // echo $mail_message;
      echo '<br>';
      echo $url;
    //  sleep(3);
     //die();
     
      
      session()->setFlashdata('message', 'Updated Successfully!');
             session()->setFlashdata('alert-class', 'alert-success');
     return redirect()->back()->withInput();    
 
	 
	}
   
   /* BOF view only tender*/
   public function viewTender($id = 0){
        $session = session();
         if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
      // die($id);
      $id = base64_decode($id);
    //  die($id);
    /*  echo base64_encode(123);  //MTIz
 echo "<br>";
 echo base64_decode(base64_encode(123)); //123*/
 
        helper(['form']);
       $tenderDetails = getTenderDetails($id);
         
        $db = \Config\Database::connect();
        $data['title'] = 'Pixous - Open and Award Tenders';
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
       
        $tenderData =   $session->get('tenderData') ?? [];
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
      echo view('tender/viewTender',$data);
      echo view('common/footer');
      
      
      
      
   }
   /* EOF view only tender */
/* update tenders after submit */


public function update1111($id = 0){
      $request = service('request');
      $postData = $request->getPost();

      if(isset($postData['submit'])){

        ## Validation
        $input = $this->validate([
          'name' => 'required|min_length[3]',
          'description' => 'required'
        ]);

        if (!$input) {
           return redirect()->route('subjects/edit/'.$id)->withInput()->with('validation',$this->validator); 
        } else {

           $subjects = new Subjects();

           $data = [
              'name' => $postData['name'],
              'description' => $postData['description']
           ];

           ## Update record
           if($subjects->update($id,$data)){
              session()->setFlashdata('message', 'Updated Successfully!');
              session()->setFlashdata('alert-class', 'alert-success');

              return redirect()->route('/'); 
           }else{
              session()->setFlashdata('message', 'Data not saved!');
              session()->setFlashdata('alert-class', 'alert-danger');

              return redirect()->route('subjects/edit/'.$id)->withInput(); 
           }

        }
      }

   }
   
   
   

// function update($id=0){
//      $request = service('request');
//       $postData = $request->getPost();
      
        
      
//       $session = session();
     
//       $db = \Config\Database::connect();
//         $tenderDetails = getTenderDetails($id);
//       $data['title'] = 'TAHDCO - Tender Initiation';
//         $data['BA_menu_open'] = 'menu-open';
//         $data['BA_menu_active'] = 'active';
//         $data['tender_initiate_active'] = 'active';
//         $data['golist'] = $db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
//         $data['workType'] = $db->query('select * from work_type order by work_type_id ASC')->getResult();
//         $data['bidType'] = $db->query('select * from bid_type order by bid_type_id ASC')->getResult();
//         $data['districts'] = $db->query('select * from districts order by district_name ASC')->getResult();
//         $data['divisions'] = $db->query('select * from divisions order by division_name ASC')->getResult();
//         $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
//       $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
//          $data['subcategories'] = $this->db->query('Select * from work_type where work_type_main_id ='.$tenderDetails->work_type_main_cat_id.' order by work_type_sub ASC')->getResult();
//         $tenderData =   $session->get('tenderData') ?? [];
//         $data['tenderData'] = $tenderData;
//          if (!empty($tenderData['tender_initiation_id']) && !empty($tenderData['govt_order_id']) && !empty($tenderData['department_id'])) {  
//             $data['tender_initiation'] = $this->db->query('Select * from tender_initiation where department_id='.$tenderData['department_id'].' AND tender_govt_id='.$tenderData['govt_order_id'])->getResult();      
//          $data['goInfo'] = $db->query('select * from govt_orders where govt_order_id='.$tenderData['govt_order_id'])->getResultArray();
             
//          }
      
      
      
        
//          if($postData['tender_bid_type']==2){
        
//       $rules = [
//              'department_id' => [
//                 "label" => "Department", 
//                 "rules" => "required"
//             ],
//              'tender_govt_id' => [
//                 "label" => "GO detail", 
//                 "rules" => "required"
//             ],
//              'tender_division' => [
//                 "label" => "Tender Division", 
//                 "rules" => "required"
//             ],
//               'tender_district' => [
//                 "label" => "Tender District", 
//                 "rules" => "required"
//             ],
//                 'work_type_main_cat_id' => [
//                 "label" => "Work Type", 
//                 "rules" => "required"
//             ],
//                  'work_type_sub_cat_id' => [
//                 "label" => "Sub Work type", 
//                 "rules" => "required"
//             ],
            
//           'tender_id' => [
//                 "label" => "Tender ID", 
//                 "rules" => "required"
//             ],
           
//             'tender_emd' => [
//                 "label" => "EMD Cost", 
//                 "rules" => "required"
//             ],
//              'tender_boq_amount' => [
//                 "label" => "BOQ Amount", 
//                  "rules" => "required"
//             ],
//           'tender_announcement_date' => [
//                 "label" => "Tender announcement date", 
//                 "rules" => "required"
//             ],
            
             
//             'tender_available_from_date' => [
//                 "label" => "Tender available From date", 
//                 "rules" => "required"
//             ],
            
//             'tender_available_to_date' => [
//                 "label" => "Tender available To date", 
//                 "rules" => "required"
//             ],
            
            
//             'tender_last_date_submission' => [
//                 "label" => "Tender last date of submission",
//                 "rules" => "required"
//             ],
             
          
            
//           'tender_financial_bid_opening_date' => [
//                 "label" => "Financial Bid opening date", 
//                 "rules" => "required"
//             ],
//             'tender_financial_bid_end_date' => [
//                 "label" => "Technical Financial Bid end date", 
//                 "rules" => "required"
//             ],
          
//           ];
//         } else{
            
//              $rules = [
//              'department_id' => [
//                 "label" => "Department", 
//                 "rules" => "required"
//             ],
//              'tender_govt_id' => [
//                 "label" => "GO detail", 
//                 "rules" => "required"
//             ],
//              'tender_division' => [
//                 "label" => "Tender Division", 
//                 "rules" => "required"
//             ],
//               'tender_district' => [
//                 "label" => "Tender District", 
//                 "rules" => "required"
//             ],
//                 'work_type_main_cat_id' => [
//                 "label" => "Work Type", 
//                 "rules" => "required"
//             ],
//                  'work_type_sub_cat_id' => [
//                 "label" => "Sub Work type", 
//                 "rules" => "required"
//             ],
            
//             'tender_id' => [
//                 "label" => "Tender ID", 
//                 "rules" => "required"
//             ],
            
//             'tender_emd' => [
//                 "label" => "EMD Cost", 
//                 "rules" => "required"
//             ],
//              'tender_boq_amount' => [
//                 "label" => "BOQ Amount", 
//                  "rules" => "required"
//             ],
//           'tender_announcement_date' => [
//                 "label" => "Tender announcement date", 
//                 "rules" => "required"
//             ],
            
//             'tender_available_from_date' => [
//                 "label" => "Tender available From date", 
//                 "rules" => "required"
//             ],
            
//             'tender_available_to_date' => [
//                 "label" => "Tender available To date", 
//                 "rules" => "required"
//             ],
//           'tender_last_date_submission' => [
//                 "label" => "Tender last date of submission",
//                 "rules" => "required"
//             ],
//              'tender_opening_date' => [
//                 "label" => "Tender opening date", 
//                 "rules" => "required"
//             ],
            
            
//       ];
            
//         }
            
//             if($this->validate($rules)){
//       $tenderInitiateModel = new TenderInitiationModel();
         
         
//           $postData['tender_announcement_date'] = formatDateYMD($postData['tender_announcement_date']);
//           $postData['tender_available_from_date'] = formatDateYMD($postData['tender_available_from_date']);
//           $postData['tender_available_to_date'] = formatDateYMD($postData['tender_available_to_date']);
//           $postData['tender_pre_bid_meeting_date'] = formatDateYMD($postData['tender_pre_bid_meeting_date']);
//           $postData['tender_last_date_submission'] = formatDateYMD($postData['tender_last_date_submission']);
//           $postData['tender_opening_date'] = formatDateYMD($postData['tender_opening_date']);
//           $postData['tender_financial_bid_opening_date'] = formatDateYMD($postData['tender_financial_bid_opening_date']);
//           $postData['tender_financial_bid_end_date'] = formatDateYMD($postData['tender_financial_bid_end_date']);
//           $postData['extension_date'] = formatDateYMD($postData['extension_date']);
//          $tenderInitiateModel->update($id,$postData);
         
         
//       $last_insert_id = $tenderInitiateModel->getInsertID();
       
       
//              /* Start tender_boq_document Document upload */ 
//             if($this->request->getFile('tender_boq_document')) {
                
//               //  unlink('../public/uploads/BOQ/'.$exboqname);
//                  $boq = $this->request->getFile('tender_boq_document');
//                  if ($boq->isValid() && ! $boq->hasMoved()){
//                  $boqName = 'BOQ_'.$boq->getRandomName();
//                   $boq->move('../public/uploads/BOQ', $boqName);
                
                 
//               $isatt = getTenderAttachmentforEdit($id,'tender_initiation','boq');
//               if($isatt){
//                   $boq2 = [
              
//               'document_name' => $boqName,
               
              
//               ];
//               if(file_exists('../public/uploads/BOQ/'.$isatt->document_name)){
//                   unlink('../public/uploads/BOQ/'.$isatt->document_name);
//               }
//              // pr($isatt);
//                   $id1 = $isatt->document_id;
//               $this->db->table('tender_documents')->update($boq2, ['document_id' => $id1]);
            
//               }else{
//                   $boq1 = [
//               'tender_id' => $id,
//               'document_name' => $boqName,
//               'path' => 'uploads/BOQ',
//               'reference_type' => 'tender_initiation',
//               'document_type' => 'boq',
//               'created_by' => $this->session->id,
              
//               ];
//               $this->db->table('tender_documents')->insert($boq1);   
//               }
              
//              }
//             }
//              /* EOF tender_boq_document Document upload */ 
             
             
//                 /* Start tender_document Document upload */ 
//           /*  if($this->request->getFile('tender_document')) {
//                  $tenderDocument = $this->request->getFile('tender_document');
//                  if ($tenderDocument->isValid() && ! $tenderDocument->hasMoved()){
//                  $tenderdocName = 'tenderDocument'.$tenderDocument->getRandomName();
                
//                   $tenderDocument->move('../public/uploads/Tender', $tenderdocName);
                   
//                 /* $tenderDoc1 = [
//               'tender_id' => $id,
//               'document_name' => $tenderdocName,
//               'path' => 'uploads/Tender',
//               'reference_type' => 'tender_initiation',
//               'document_type' => 'tender',
//               'created_by' => $this->session->id,
              
//               ];
              
//               $isatt = getTenderAttachmentforEdit($id,'tender_initiation','tender');
//               if($isatt){
//                   $attArray = [
              
//               'document_name' => $tenderdocName,
               
              
//               ];
//               if(file_exists('../public/uploads/Tender/'.$isatt->document_name)){
//                   unlink('../public/uploads/Tender/'.$isatt->document_name);
//               }
//              // pr($isatt);
//                   $id1 = $isatt->document_id;
//               $this->db->table('tender_documents')->update($attArray, ['document_id' => $id1]);
            
//               }else{
//                   $attArray = [
//               'tender_id' => $id,
//               'document_name' => $tenderdocName,
//               'path' => 'uploads/Tender',
//               'reference_type' => 'tender_initiation',
//               'document_type' => 'tender',
//               'created_by' => $this->session->id,
              
//               ];
//               $this->db->table('tender_documents')->insert($attArray);   
//               }
              
//           //   $this->db->table('tender_documents')->insert($tenderDoc1);
              
//              }
//             }*/
//              /* EOF tender_document Document upload */ 
             
//               /* Start tender_drawings_document Document upload */ 
//         /*    if($this->request->getFile('tender_drawings_document')) {
//                  $tenderDrawing = $this->request->getFile('tender_drawings_document');
//                  if ($tenderDrawing->isValid() && ! $tenderDrawing->hasMoved()){
//                  $tenderDrawingName = 'tenderDrawing_'.$tenderDrawing->getRandomName();
                
//                   $tenderDrawing->move('../public/uploads/drawings', $tenderDrawingName);
                 
//                 /*  $tenderDrawing1 = [
//               'tender_id' => $id,
//               'document_name' => $tenderDrawingName,
//               'path' => 'uploads/drawings',
//               'reference_type' => 'tender_initiation',
//               'document_type' => 'drawings',
//               'created_by' => $this->session->id,
              
//               ];
              
//               $isatt = getTenderAttachmentforEdit($id,'tender_initiation','drawings');
//               if($isatt){
//                   $attArray = [
              
//               'document_name' => $tenderDrawingName,
               
              
//               ];
//               if(file_exists('../public/uploads/drawings/'.$isatt->document_name)){
//                   unlink('../public/uploads/drawings/'.$isatt->document_name);
//               }
//              // pr($isatt);
//                   $id1 = $isatt->document_id;
//               $this->db->table('tender_documents')->update($attArray, ['document_id' => $id1]);
            
//               }else{
//                   $attArray = [
//               'tender_id' => $id,
//               'document_name' => $tenderDrawingName,
//               'path' => 'uploads/drawings',
//               'reference_type' => 'tender_initiation',
//               'document_type' => 'drawings',
//               'created_by' => $this->session->id,
              
//               ];
//               $this->db->table('tender_documents')->insert($attArray);   
//               }
              
              
              
//           //   $this->db->table('tender_documents')->insert($tenderDrawing1);
//              }
//             }*/
//              /* EOF tender_drawings_document Document upload */ 
             
             
//               /* Start tender_conditions_document Document upload */ 
//           /* if($this->request->getFile('tender_conditions_document')) {
//                  $tenderConditions = $this->request->getFile('tender_conditions_document');
//                  if ($tenderConditions->isValid() && ! $tenderConditions->hasMoved()){
//                  $tenderConditionsName = 'tenderConditions_'.$tenderConditions->getRandomName();
              
//                   $tenderConditions->move('../public/uploads/conditions', $tenderConditionsName);
                  
//                   /* $tenderConditions1 = [
//               'tender_id' => $id,
//               'document_name' => $tenderConditionsName,
//               'path' => 'uploads/conditions',
//               'reference_type' => 'tender_initiation',
//               'document_type' => 'conditions',
//               'created_by' => $this->session->id,
              
//               ];
              
//                 $isatt = getTenderAttachmentforEdit($id,'tender_initiation','conditions');
//               if($isatt){
//                   $attArray = [
              
//               'document_name' => $tenderConditionsName,
               
              
//               ];
//               if(file_exists('../public/uploads/conditions/'.$isatt->document_name)){
//                   unlink('../public/uploads/conditions/'.$isatt->document_name);
//               }
//              // pr($isatt);
//                   $id1 = $isatt->document_id;
//               $this->db->table('tender_documents')->update($attArray, ['document_id' => $id1]);
            
//               }else{
//                   $attArray = [
//               'tender_id' => $id,
//               'document_name' => $tenderConditionsName,
//               'path' => 'uploads/conditions',
//               'reference_type' => 'tender_initiation',
//               'document_type' => 'conditions',
//               'created_by' => $this->session->id,
              
//               ];
//               $this->db->table('tender_documents')->insert($attArray);   
//               }
              
              
//           //   $this->db->table('tender_documents')->insert($tenderConditions1);
                 
                 
//              }
//             }*/
//              /* EOF tender_conditions_document Document upload */ 
             
//               /* Start tender_rfp_document Document upload */ 
//           /* if($this->request->getFile('tender_rfp_document')) {
//                  $rfpDoc = $this->request->getFile('tender_rfp_document');
//                  if ($rfpDoc->isValid() && ! $rfpDoc->hasMoved()){
//                  $rfpName = 'rfpDoc_'.$rfpDoc->getRandomName();
               
//             $rfpDoc->move('../public/uploads/RFP', $rfpName);      
//                 /* $rfpDoc1 = [
//               'tender_id' => $id,
//               'document_name' => $rfpName,
//               'path' => 'uploads/RFP',
//               'reference_type' => 'tender_initiation',
//               'document_type' => 'rfp',
//               'created_by' => $this->session->id,
              
//               ];
              
              
//               $isatt = getTenderAttachmentforEdit($id,'tender_initiation','conditions');
//               if($isatt){
//                   $attArray = [
              
//               'document_name' => $rfpName,
               
              
//               ];
//               if(file_exists('../public/uploads/RFP/'.$isatt->document_name)){
//                   unlink('../public/uploads/RFP/'.$isatt->document_name);
//               }
//              // pr($isatt);
//                   $id1 = $isatt->document_id;
//               $this->db->table('tender_documents')->update($attArray, ['document_id' => $id1]);
            
//               }else{
//                   $attArray = [
//               'tender_id' => $id,
//               'document_name' => $rfpName,
//               'path' => 'uploads/RFP',
//               'reference_type' => 'tender_initiation',
//               'document_type' => 'rfp',
//               'created_by' => $this->session->id,
              
//               ];
//               $this->db->table('tender_documents')->insert($attArray);   
//               }
//              // $this->db->table('tender_documents')->insert($rfpDoc1);
              
//              }
//             }*/
//              /* EOF tender_rfp_document Document upload */ 
             
//               /* Start tender_paper_ad_document Document upload */ 
//           /* if($this->request->getFile('tender_paper_ad_document')) {
//                  $paperAd = $this->request->getFile('tender_paper_ad_document');
//                  if ($paperAd->isValid() && ! $paperAd->hasMoved()){
//                  $paperAdName = 'paperAd_'.$paperAd->getRandomName();
            
//                   $paperAd->move('../public/uploads/paperAd', $paperAdName); 
                 
//                  /* $paperAd1 = [
//              'tender_id' => $id,
//               'document_name' => $paperAdName,
//               'path' => 'uploads/paperAd',
//               'reference_type' => 'tender_initiation',
//               'document_type' => 'paperAd',
//               'created_by' => $this->session->id,
              
//               ];
              
//               $isatt = getTenderAttachmentforEdit($id,'tender_initiation','paperAd');
//               if($isatt){
//                   $attArray = [
              
//               'document_name' => $paperAdName,
               
              
//               ];
//               if(file_exists('../public/uploads/paperAd/'.$isatt->document_name)){
//                   unlink('../public/uploads/paperAd/'.$isatt->document_name);
//               }
//              // pr($isatt);
//                   $id1 = $isatt->document_id;
//               $this->db->table('tender_documents')->update($attArray, ['document_id' => $id1]);
            
//               }else{
//                   $attArray = [
//               'tender_id' => $id,
//               'document_name' => $paperAdName,
//               'path' => 'uploads/paperAd',
//               'reference_type' => 'tender_initiation',
//               'document_type' => 'paperAd',
//               'created_by' => $this->session->id,
              
//               ];
//               $this->db->table('tender_documents')->insert($attArray);   
//               }
              
              
          
              
//              }
//             }*/
//              /* EOF tender_paper_ad_document Document upload */ 
             
             
                
//           /* multiple file upload */    
           
//         //   if(isset($this->request->getFile('other_tender_documents'))) {
//         //       $otd = [
//         //       'tender_id' => $id,
//         //               'document_name' => $newName1,
//         //               'path' => 'uploads/otherTender',
//         //               'reference_type' => 'tender_initiation',
//         //               'document_type' => 'Tenderdocumentsandplans ',
//         //               'created_by' => $this->session->id,
               
       
//         //       ];
//         //       $this->db->table('tender_documents')->where('tender_id',$id)->where('document_type','Tenderdocumentsandplans')->delete();
//         //          $boq = $this->request->getFile('other_tender_documents');
//         //          if ($boq->isValid() && ! $boq->hasMoved()){
//         //           $newName1 = 'other_tender_documents_'.$boq->getRandomName();
                   
//         //              $boq->move('../public/uploads/otherTender', $newName1); 
                    
//         //             $otd = [
//         //       'tender_id' => $id,
//         //               'document_name' => $newName1,
//         //               'path' => 'uploads/otherTender',
//         //               'reference_type' => 'tender_initiation',
//         //               'document_type' => 'Tenderdocumentsandplans ',
//         //               'created_by' => $this->session->id,
               
       
//         //       ];
//         //       $this->db->table('tender_documents')->insert($otd);
//         //      }
//         //     }
//           if ($this->request->getFile('other_tender_documents')) {
//     $boq = $this->request->getFile('other_tender_documents');

//     if ($boq->isValid() && !$boq->hasMoved()) {

//         // Delete old document entry first
//         $this->db->table('tender_documents')
//             ->where('tender_id', $id)
//             ->where('document_type', 'Tenderdocumentsandplans')
//             ->delete();

//         // Generate new file name
//         $newName = 'other_tender_documents_' . $boq->getRandomName();

//         // Move file to the upload directory
//         $boq->move('../public/uploads/otherTender', $newName);

//         // Prepare data to insert
//         $otd = [
//             'tender_id' => $id,
//             'document_name' => $newName,
//             'path' => 'uploads/otherTender',
//             'reference_type' => 'tender_initiation',
//             'document_type' => 'Tenderdocumentsandplans',
//             'created_by' => $this->session->id
//         ];

//         // Insert new record
//         $this->db->table('tender_documents')->insert($otd);
//     }
// }

//         //  if($this->request->getFileMultiple('other_tender_documents'))
//         // {
//         //     $files = $this->request->getFileMultiple('other_tender_documents');
 
//         //     // foreach ($files as $file) {
 
//         //         if ($file->isValid() && ! $file->hasMoved())
//         //         {
//         //             $newName1 = 'other_tender_documents_'.$file->getRandomName();
                   
//         //              $file->move('../public/uploads/otherTender', $newName1); 
                    
//         //             $otd = [
//         //              'tender_id' => $id,
//         //               'document_name' => $newName1,
//         //               'path' => 'uploads/otherTender',
//         //               'reference_type' => 'tender_initiation',
//         //               'document_type' => 'Tenderdocumentsandplans ',
//         //               'created_by' => $this->session->id,
              
//         //       ];
//         //      $this->db->table('tender_documents')->insert($otd);
              
             
//         //      }
//         //     // }    
    
//         // }
       
//     //   if($this->request->getFile('other_tender_documents')) {
//     //             // echo "1";
//     //           //  unlink('../public/uploads/BOQ/'.$exboqname);
//     //              $boq = $this->request->getFile('tender_boq_document');
//     //              if ($boq->isValid() && ! $boq->hasMoved()){
//     //              $newName1 = 'other_tender_documents_'.$boq->getRandomName();
//     //               $boq->move('../public/uploads/otherTender', $newName1);
                
                 
//     //           $isatt = getTenderAttachmentforEdit($id,'tender_initiation','Tenderdocumentsandplans');
//     //           if($isatt){
//     //               $boq2 = [
              
//     //           'document_name' => $newName1,
               
              
//     //           ];
//     //           if(file_exists('../public/uploads/otherTender/'.$isatt->document_name)){
//     //               unlink('../public/uploads/otherTender/'.$isatt->document_name);
//     //           }
              
//     //          // pr($isatt);
//     //               $id1 = $isatt->document_id;
//     //           $this->db->table('tender_documents')->update($boq2, ['document_id' => $id1]);
            
//     //           }else{
                   
                    
//     //                 $otd = [
//     //             'tender_id' => $id,
//     //           'document_name' => $newName1,
//     //           'path' => 'uploads/otherTender',
//     //           'reference_type' => 'tender_initiation',
//     //           'document_type' => 'Tenderdocumentsandplans ',
//     //           'created_by' => $this->session->id,
              
//     //           ];
//     //          $this->db->table('tender_documents')->insert($otd);
//     //           }
              
//     //          }
//     //         }
            
     
       
//       $boqcount = $postData['totalitems'];
//       if($boqcount){
//           echo "DELETE from boq_materials where tender_initiation_id=".$id;
//           $this->db->query("DELETE from boq_materials where tender_initiation_id=".$id);
//       //  pr($postData);
//       for($i=0;$i<$boqcount;$i++){
           
//           $data1[$i] = [
//               'tender_initiation_id' => $id,
//               'department_id' => $postData['department_id'],
//               'govt_order_id' =>$postData['tender_govt_id'],
//               'quantity' => $postData['boq_qty'][$i],
//               'measurement' => $postData['boq_measurement'][$i],
//               'item' => $postData['boq_item_name'][$i],
//               'item_reference' => $i+1,
//               'description' => $postData['boq_item_description'][$i],
//               'tnbp' => $postData['boq_tnbp'][$i],
//               'nbc' => $postData['boq_nbc'][$i],
//               'unit_price' =>$postData['boq_unit_price'][$i],
//               'units' =>$postData['boq_units'][$i],
//               'sub_total' =>$postData['boq_sub_total'][$i],
//               'created_by' => $this->session->id
//               ];
 

// // pr($data1[$i]);
//  $this->db->table('boq_materials')->insert($data1[$i]);
	 
//       }
//       }
      
     
// /*$tenderData = [
//     'department_id'  => $postData['department_id'],
//     'govt_order_id'     => $postData['tender_govt_id'],
//     'tender_initiation_id' => $last_insert_id,
// ];

// $session->set($tenderData);*/
// //die();
// session()->setFlashdata('message', 'Updated Successfully!');
//               session()->setFlashdata('alert-class', 'alert-success');
//      return redirect()->back()->withInput();     
//             }else{
                
//                 $data['validation'] = $this->validator;
//                 $valli = $this->validator;
//                 pr($valli->getErrors());
//             $data['postdata'] = $postData;
//               session()->setFlashdata('message', $valli->getErrors());
//               session()->setFlashdata('alert-class', 'alert-danger');
//             // return redirect()->back()->withInput();
//             // return redirect()->route('tender/edit/'.$id)->withInput(); 
//         /*  echo view('common/header',$data);
//         echo view('tender/editTender',$data);
//          echo view('common/footer');*/
                
//             }
    
// }
/*
EOF 

*/
 
//  Prod Update Function
 function update($id=0){
     $request = service('request');
      $postData = $request->getPost();
      
        
      
      $session = session();
     
      $db = \Config\Database::connect();
        $tenderDetails = getTenderDetails($id);
        pr($tenderDetails);
        
      $data['title'] = 'TAHDCO - Tender Initiation';
        $data['BA_menu_open'] = 'menu-open';
        $data['BA_menu_active'] = 'active';
        $data['tender_initiate_active'] = 'active';
        $data['golist'] = $db->query('select * from govt_orders order by govt_order_id ASC')->getResult();
        $data['workType'] = $db->query('select * from work_type order by work_type_id ASC')->getResult();
        $data['bidType'] = $db->query('select * from bid_type order by bid_type_id ASC')->getResult();
        $data['districts'] = $db->query('select * from districts order by district_name ASC')->getResult();
        $data['divisions'] = $db->query('select * from divisions order by division_name ASC')->getResult();
        $data['departments'] = $this->db->query('Select * from departments order by department_id ASC')->getResult();
      $data['categories'] = $this->db->query('SELECT DISTINCT work_type_main_id,work_type_main from work_type')->getResult();
        //  $data['subcategories'] = $this->db->query('Select * from work_type where work_type_main_id ='.$tenderDetails->work_type_main_cat_id.' order by work_type_sub ASC')->getResult();
        $data['subcategories'] = [];

if (!empty($tenderDetails->work_type_main_cat_id)) {
    $data['subcategories'] = $this->db->table('work_type')
        ->where('work_type_main_id', $tenderDetails->work_type_main_cat_id)
        ->orderBy('work_type_sub', 'ASC')
        ->get()
        ->getResult();
}

        $tenderData =   $session->get('tenderData') ?? [];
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
            
             
            'tender_available_from_date' => [
                "label" => "Tender available From date", 
                "rules" => "required"
            ],
            
            'tender_available_to_date' => [
                "label" => "Tender available To date", 
                "rules" => "required"
            ],
            
            
            'tender_last_date_submission' => [
                "label" => "Tender last date of submission",
                "rules" => "required"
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
            
            'tender_available_from_date' => [
                "label" => "Tender available From date", 
                "rules" => "required"
            ],
            
            'tender_available_to_date' => [
                "label" => "Tender available To date", 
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
            
            
      ];
            
        }
        // Load helper if not already loaded
helper('text');

// Work Type "Others" handling
$swtid = $postData['work_type_sub_cat_id'];
$swtmid = $postData['work_type_main_cat_id'];

if (!empty($swtid)) {
    if (!is_numeric($swtid)) {
        // "Others" case – insert and get ID
        $swt = getSWT($swtid, $swtmid);
        $postData['work_type_sub_cat_id'] = $swt['id']; // Replace text with new ID
    }
}

            
            if($this->validate($rules)){
      $tenderInitiateModel = new TenderInitiationModel();
         
         
          $postData['tender_announcement_date'] = formatDateYMD($postData['tender_announcement_date']);
          $postData['tender_available_from_date'] = formatDateYMD($postData['tender_available_from_date']);
          $postData['tender_available_to_date'] = formatDateYMD($postData['tender_available_to_date']);
          $postData['tender_pre_bid_meeting_date'] = formatDateYMD($postData['tender_pre_bid_meeting_date']);
          $postData['tender_last_date_submission'] = formatDateYMD($postData['tender_last_date_submission']);
          $postData['tender_opening_date'] = formatDateYMD($postData['tender_opening_date']);
          $postData['tender_financial_bid_opening_date'] = formatDateYMD($postData['tender_financial_bid_opening_date']);
          $postData['tender_financial_bid_end_date'] = formatDateYMD($postData['tender_financial_bid_end_date']);
          $postData['extension_date'] = formatDateYMD($postData['extension_date']);
         $tenderInitiateModel->update($id,$postData);
         
         
      $last_insert_id = $tenderInitiateModel->getInsertID();
       
       
             /* Start tender_boq_document Document upload */ 
            if($this->request->getFile('tender_boq_document')) {
                
              //  unlink('../public/uploads/BOQ/'.$exboqname);
                 $boq = $this->request->getFile('tender_boq_document');
                 if ($boq->isValid() && ! $boq->hasMoved()){
                 $boqName = 'BOQ_'.$boq->getRandomName();
                  $boq->move('../public/uploads/BOQ', $boqName);
                
                 
              $isatt = getTenderAttachmentforEdit($id,'tender_initiation','boq');
              if($isatt){
                  $boq2 = [
              
              'document_name' => $boqName,
               
              
              ];
              if(file_exists('../public/uploads/BOQ/'.$isatt->document_name)){
                  unlink('../public/uploads/BOQ/'.$isatt->document_name);
              }
             // pr($isatt);
                  $id1 = $isatt->document_id;
              $this->db->table('tender_documents')->update($boq2, ['document_id' => $id1]);
            
              }else{
                  $boq1 = [
              'tender_id' => $id,
              'document_name' => $boqName,
              'path' => 'uploads/BOQ',
              'reference_type' => 'tender_initiation',
              'document_type' => 'boq',
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('tender_documents')->insert($boq1);   
              }
              
             }
            }
             /* EOF tender_boq_document Document upload */ 
             
             
                /* Start tender_document Document upload */ 
          /*  if($this->request->getFile('tender_document')) {
                 $tenderDocument = $this->request->getFile('tender_document');
                 if ($tenderDocument->isValid() && ! $tenderDocument->hasMoved()){
                 $tenderdocName = 'tenderDocument'.$tenderDocument->getRandomName();
                
                  $tenderDocument->move('../public/uploads/Tender', $tenderdocName);
                   
                /* $tenderDoc1 = [
              'tender_id' => $id,
              'document_name' => $tenderdocName,
              'path' => 'uploads/Tender',
              'reference_type' => 'tender_initiation',
              'document_type' => 'tender',
              'created_by' => $this->session->id,
              
              ];
              
              $isatt = getTenderAttachmentforEdit($id,'tender_initiation','tender');
              if($isatt){
                  $attArray = [
              
              'document_name' => $tenderdocName,
               
              
              ];
              if(file_exists('../public/uploads/Tender/'.$isatt->document_name)){
                  unlink('../public/uploads/Tender/'.$isatt->document_name);
              }
             // pr($isatt);
                  $id1 = $isatt->document_id;
              $this->db->table('tender_documents')->update($attArray, ['document_id' => $id1]);
            
              }else{
                  $attArray = [
              'tender_id' => $id,
              'document_name' => $tenderdocName,
              'path' => 'uploads/Tender',
              'reference_type' => 'tender_initiation',
              'document_type' => 'tender',
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('tender_documents')->insert($attArray);   
              }
              
          //   $this->db->table('tender_documents')->insert($tenderDoc1);
              
             }
            }*/
             /* EOF tender_document Document upload */ 
             
              /* Start tender_drawings_document Document upload */ 
        /*    if($this->request->getFile('tender_drawings_document')) {
                 $tenderDrawing = $this->request->getFile('tender_drawings_document');
                 if ($tenderDrawing->isValid() && ! $tenderDrawing->hasMoved()){
                 $tenderDrawingName = 'tenderDrawing_'.$tenderDrawing->getRandomName();
                
                  $tenderDrawing->move('../public/uploads/drawings', $tenderDrawingName);
                 
                /*  $tenderDrawing1 = [
              'tender_id' => $id,
              'document_name' => $tenderDrawingName,
              'path' => 'uploads/drawings',
              'reference_type' => 'tender_initiation',
              'document_type' => 'drawings',
              'created_by' => $this->session->id,
              
              ];
              
              $isatt = getTenderAttachmentforEdit($id,'tender_initiation','drawings');
              if($isatt){
                  $attArray = [
              
              'document_name' => $tenderDrawingName,
               
              
              ];
              if(file_exists('../public/uploads/drawings/'.$isatt->document_name)){
                  unlink('../public/uploads/drawings/'.$isatt->document_name);
              }
             // pr($isatt);
                  $id1 = $isatt->document_id;
              $this->db->table('tender_documents')->update($attArray, ['document_id' => $id1]);
            
              }else{
                  $attArray = [
              'tender_id' => $id,
              'document_name' => $tenderDrawingName,
              'path' => 'uploads/drawings',
              'reference_type' => 'tender_initiation',
              'document_type' => 'drawings',
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('tender_documents')->insert($attArray);   
              }
              
              
              
          //   $this->db->table('tender_documents')->insert($tenderDrawing1);
             }
            }*/
             /* EOF tender_drawings_document Document upload */ 
             
             
              /* Start tender_conditions_document Document upload */ 
          /* if($this->request->getFile('tender_conditions_document')) {
                 $tenderConditions = $this->request->getFile('tender_conditions_document');
                 if ($tenderConditions->isValid() && ! $tenderConditions->hasMoved()){
                 $tenderConditionsName = 'tenderConditions_'.$tenderConditions->getRandomName();
              
                  $tenderConditions->move('../public/uploads/conditions', $tenderConditionsName);
                  
                  /* $tenderConditions1 = [
              'tender_id' => $id,
              'document_name' => $tenderConditionsName,
              'path' => 'uploads/conditions',
              'reference_type' => 'tender_initiation',
              'document_type' => 'conditions',
              'created_by' => $this->session->id,
              
              ];
              
                $isatt = getTenderAttachmentforEdit($id,'tender_initiation','conditions');
              if($isatt){
                  $attArray = [
              
              'document_name' => $tenderConditionsName,
               
              
              ];
              if(file_exists('../public/uploads/conditions/'.$isatt->document_name)){
                  unlink('../public/uploads/conditions/'.$isatt->document_name);
              }
             // pr($isatt);
                  $id1 = $isatt->document_id;
              $this->db->table('tender_documents')->update($attArray, ['document_id' => $id1]);
            
              }else{
                  $attArray = [
              'tender_id' => $id,
              'document_name' => $tenderConditionsName,
              'path' => 'uploads/conditions',
              'reference_type' => 'tender_initiation',
              'document_type' => 'conditions',
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('tender_documents')->insert($attArray);   
              }
              
              
          //   $this->db->table('tender_documents')->insert($tenderConditions1);
                 
                 
             }
            }*/
             /* EOF tender_conditions_document Document upload */ 
             
              /* Start tender_rfp_document Document upload */ 
          /* if($this->request->getFile('tender_rfp_document')) {
                 $rfpDoc = $this->request->getFile('tender_rfp_document');
                 if ($rfpDoc->isValid() && ! $rfpDoc->hasMoved()){
                 $rfpName = 'rfpDoc_'.$rfpDoc->getRandomName();
               
            $rfpDoc->move('../public/uploads/RFP', $rfpName);      
                /* $rfpDoc1 = [
              'tender_id' => $id,
              'document_name' => $rfpName,
              'path' => 'uploads/RFP',
              'reference_type' => 'tender_initiation',
              'document_type' => 'rfp',
              'created_by' => $this->session->id,
              
              ];
              
              
              $isatt = getTenderAttachmentforEdit($id,'tender_initiation','conditions');
              if($isatt){
                  $attArray = [
              
              'document_name' => $rfpName,
               
              
              ];
              if(file_exists('../public/uploads/RFP/'.$isatt->document_name)){
                  unlink('../public/uploads/RFP/'.$isatt->document_name);
              }
             // pr($isatt);
                  $id1 = $isatt->document_id;
              $this->db->table('tender_documents')->update($attArray, ['document_id' => $id1]);
            
              }else{
                  $attArray = [
              'tender_id' => $id,
              'document_name' => $rfpName,
              'path' => 'uploads/RFP',
              'reference_type' => 'tender_initiation',
              'document_type' => 'rfp',
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('tender_documents')->insert($attArray);   
              }
             // $this->db->table('tender_documents')->insert($rfpDoc1);
              
             }
            }*/
             /* EOF tender_rfp_document Document upload */ 
             
              /* Start tender_paper_ad_document Document upload */ 
          /* if($this->request->getFile('tender_paper_ad_document')) {
                 $paperAd = $this->request->getFile('tender_paper_ad_document');
                 if ($paperAd->isValid() && ! $paperAd->hasMoved()){
                 $paperAdName = 'paperAd_'.$paperAd->getRandomName();
            
                  $paperAd->move('../public/uploads/paperAd', $paperAdName); 
                 
                 /* $paperAd1 = [
             'tender_id' => $id,
              'document_name' => $paperAdName,
              'path' => 'uploads/paperAd',
              'reference_type' => 'tender_initiation',
              'document_type' => 'paperAd',
              'created_by' => $this->session->id,
              
              ];
              
              $isatt = getTenderAttachmentforEdit($id,'tender_initiation','paperAd');
              if($isatt){
                  $attArray = [
              
              'document_name' => $paperAdName,
               
              
              ];
              if(file_exists('../public/uploads/paperAd/'.$isatt->document_name)){
                  unlink('../public/uploads/paperAd/'.$isatt->document_name);
              }
             // pr($isatt);
                  $id1 = $isatt->document_id;
              $this->db->table('tender_documents')->update($attArray, ['document_id' => $id1]);
            
              }else{
                  $attArray = [
              'tender_id' => $id,
              'document_name' => $paperAdName,
              'path' => 'uploads/paperAd',
              'reference_type' => 'tender_initiation',
              'document_type' => 'paperAd',
              'created_by' => $this->session->id,
              
              ];
              $this->db->table('tender_documents')->insert($attArray);   
              }
              
              
          
              
             }
            }*/
             /* EOF tender_paper_ad_document Document upload */ 
             
             
                
          /* multiple file upload */    
           
        //   if(isset($this->request->getFile('other_tender_documents'))) {
        //       $otd = [
        //       'tender_id' => $id,
        //               'document_name' => $newName1,
        //               'path' => 'uploads/otherTender',
        //               'reference_type' => 'tender_initiation',
        //               'document_type' => 'Tenderdocumentsandplans ',
        //               'created_by' => $this->session->id,
               
       
        //       ];
        //       $this->db->table('tender_documents')->where('tender_id',$id)->where('document_type','Tenderdocumentsandplans')->delete();
        //          $boq = $this->request->getFile('other_tender_documents');
        //          if ($boq->isValid() && ! $boq->hasMoved()){
        //           $newName1 = 'other_tender_documents_'.$boq->getRandomName();
                   
        //              $boq->move('../public/uploads/otherTender', $newName1); 
                    
        //             $otd = [
        //       'tender_id' => $id,
        //               'document_name' => $newName1,
        //               'path' => 'uploads/otherTender',
        //               'reference_type' => 'tender_initiation',
        //               'document_type' => 'Tenderdocumentsandplans ',
        //               'created_by' => $this->session->id,
               
       
        //       ];
        //       $this->db->table('tender_documents')->insert($otd);
        //      }
        //     }
          if ($this->request->getFile('other_tender_documents')) {
    $boq = $this->request->getFile('other_tender_documents');

    if ($boq->isValid() && !$boq->hasMoved()) {

        // Delete old document entry first
        $this->db->table('tender_documents')
            ->where('tender_id', $id)
            ->where('document_type', 'Tenderdocumentsandplans')
            ->delete();

        // Generate new file name
        $newName = 'other_tender_documents_' . $boq->getRandomName();

        // Move file to the upload directory
        $boq->move('../public/uploads/otherTender', $newName);

        // Prepare data to insert
        $otd = [
            'tender_id' => $id,
            'document_name' => $newName,
            'path' => 'uploads/otherTender',
            'reference_type' => 'tender_initiation',
            'document_type' => 'Tenderdocumentsandplans',
            'created_by' => $this->session->id
        ];

        // Insert new record
        $this->db->table('tender_documents')->insert($otd);
    }
}

        //  if($this->request->getFileMultiple('other_tender_documents'))
        // {
        //     $files = $this->request->getFileMultiple('other_tender_documents');
 
        //     // foreach ($files as $file) {
 
        //         if ($file->isValid() && ! $file->hasMoved())
        //         {
        //             $newName1 = 'other_tender_documents_'.$file->getRandomName();
                   
        //              $file->move('../public/uploads/otherTender', $newName1); 
                    
        //             $otd = [
        //              'tender_id' => $id,
        //               'document_name' => $newName1,
        //               'path' => 'uploads/otherTender',
        //               'reference_type' => 'tender_initiation',
        //               'document_type' => 'Tenderdocumentsandplans ',
        //               'created_by' => $this->session->id,
              
        //       ];
        //      $this->db->table('tender_documents')->insert($otd);
              
             
        //      }
        //     // }    
    
        // }
       
    //   if($this->request->getFile('other_tender_documents')) {
    //             // echo "1";
    //           //  unlink('../public/uploads/BOQ/'.$exboqname);
    //              $boq = $this->request->getFile('tender_boq_document');
    //              if ($boq->isValid() && ! $boq->hasMoved()){
    //              $newName1 = 'other_tender_documents_'.$boq->getRandomName();
    //               $boq->move('../public/uploads/otherTender', $newName1);
                
                 
    //           $isatt = getTenderAttachmentforEdit($id,'tender_initiation','Tenderdocumentsandplans');
    //           if($isatt){
    //               $boq2 = [
              
    //           'document_name' => $newName1,
               
              
    //           ];
    //           if(file_exists('../public/uploads/otherTender/'.$isatt->document_name)){
    //               unlink('../public/uploads/otherTender/'.$isatt->document_name);
    //           }
              
    //          // pr($isatt);
    //               $id1 = $isatt->document_id;
    //           $this->db->table('tender_documents')->update($boq2, ['document_id' => $id1]);
            
    //           }else{
                   
                    
    //                 $otd = [
    //             'tender_id' => $id,
    //           'document_name' => $newName1,
    //           'path' => 'uploads/otherTender',
    //           'reference_type' => 'tender_initiation',
    //           'document_type' => 'Tenderdocumentsandplans ',
    //           'created_by' => $this->session->id,
              
    //           ];
    //          $this->db->table('tender_documents')->insert($otd);
    //           }
              
    //          }
    //         }
            
     
       
      $boqcount = $postData['totalitems'];
      if($boqcount){
          echo "DELETE from boq_materials where tender_initiation_id=".$id;
          $this->db->query("DELETE from boq_materials where tender_initiation_id=".$id);
      //  pr($postData);
      for($i=0;$i<$boqcount;$i++){
           
          $data1[$i] = [
              'tender_initiation_id' => $id,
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
 

// pr($data1[$i]);
 $this->db->table('boq_materials')->insert($data1[$i]);
	 
      }
      }
      
     
/*$tenderData = [
    'department_id'  => $postData['department_id'],
    'govt_order_id'     => $postData['tender_govt_id'],
    'tender_initiation_id' => $last_insert_id,
];

$session->set($tenderData);*/
//die();
session()->setFlashdata('message', 'Updated Successfully!');
              session()->setFlashdata('alert-class', 'alert-success');
     return redirect()->back()->withInput();     
            }else{
                
                $data['validation'] = $this->validator;
                $valli = $this->validator;
                pr($valli->getErrors());
            $data['postdata'] = $postData;
              session()->setFlashdata('message', $valli->getErrors());
              session()->setFlashdata('alert-class', 'alert-danger');
            // return redirect()->back()->withInput();
            // return redirect()->route('tender/edit/'.$id)->withInput(); 
        /*  echo view('common/header',$data);
        echo view('tender/editTender',$data);
         echo view('common/footer');*/
                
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
    
    
    function randomStringUpdate(){
        
         $tenderIds =  $this->db->query("select * from tender_initiation")->getResult();
            
         foreach($tenderIds as $tids){
             
             echo 'update tender_initiation set tender_slug = '.random_strings(7).' where tender_initiation_id = '.$tids->tender_initiation_id;
             echo '<br>';
             $str = "";
         }
       // $this->db->query("update set tender_slug =  from boq_materials where tender_initiation_id=".$id)->getNumRows();
      
    }

    function sendEmail(){

      $mail_message='Dear Contractor,';
                $mail_message.='Test email message
Best regards
[TEAM ' . cfg('brand.org_short') . ']';
                
		 		$email = \Config\Services::email();
              //  $email->setFrom('meet@pixous.tech', '[TEAM TAHDCO]');
                $email->setFrom('elamaran.pixous@outlook.com', '[TEAM TAHDCO]');
               

                $email->setTo('tamilsap@gmail.com');
                $email->setCC('info@pixoustech.com');
               // $email->setBCC($bcc);
               $email->setBCC('senthiljii@gmail.com');
              //$email->setBCC(BCCEMAILS);
                
                $email->setSubject('TAHDCO : Email test from Admin.');
                $email->setMessage($mail_message);
                
                echo $email->send();
                
    }
    
    function smsSend($url){
        if($url){
  $ch = curl_init();
  curl_setopt($ch, CURLOPT_TIMEOUT, 5);
  curl_setopt($ch, CURLOPT_URL, $url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
  if(FALSE === ($retval = curl_exec($ch))) {
    pr(curl_error($ch));
  } else {
    pr($retval);
    echo stripslashes($retval);
  }
}
    }
    
    public function getsinglepackagedetails()
    {
        $request = service('request');
        $postData = $request->getPost();
        $filterData = [
            'govt_order_id' => $this->request->getVar('govt_order_id'),
            'package' => $this->request->getVar('package')
        ];
        $data = $this->GoPackageWorkModel->where($filterData)->first();
        return $this->response->setJSON([
            'status' => 'success',
            'data' =>$data,
        ]);
    }
    
    public function getpackagedetails()
    {
        $request = service('request');
        $postData = $request->getPost();
        $filterData = [
            'govt_order_id' => $this->request->getVar('govt_order_id')
        ];
        $data = $this->GoPackageWorkModel->where($filterData)->findAll();
        return $this->response->setJSON($data);
    }
        
    function generatetenderNumber($m="",$y="",$swt=""){
      //$m = 10;
      //$y = date('Y');
      //$y = 2024;
      //$swt = '100H';
      if(isset($m) && isset($y) && isset($swt)){
      $wo = $this->db->query("select * from workorder where month1 = '".$m."' AND year1 = '".$y."'")->getResult();
      //pr($wo);
      $month2 = $m;
      $year2 = $y;
       
      $s = 1;
      $nn = 1;
      if($wo){
      foreach($wo as $woo1){
        $id1 = $woo1->wid;
     /* echo $woo1->month1;
      echo '<br>';
      echo $woo1->year1;
      echo '<br>';
      echo $woo1->number1;*/
     // echo '<br>';
      //echo str_pad($woo->number, 3, "0", STR_PAD_LEFT); 
      
      if($woo1->month1==$month2 && $woo1->year1==$year2){
       $nn = $woo1->number1 + 1;
      
       $workorder = [
      'month1' => $m,
      'year1' => $y,
      'number1' => $nn
      ];

      
      $result = $this->db->table('workorder')->where('wid',$id1)->set($workorder)->update();
        return str_pad($woo1->month1, 2, "0", STR_PAD_LEFT).'/'.$woo1->year1.'/'.$swt.'/'.(str_pad($nn, 4, "0", STR_PAD_LEFT));

      }else{


        $workorder = [
          'month1' => $m,
          'year1' => $y,
          'number1' => $nn
          ];

        $this->db->table('workorder')->insert($workorder);
        return str_pad($month2, 2, "0", STR_PAD_LEFT).'/'.$woo1->year1.'/'.$swt.'/'.(str_pad($nn, 4, "0", STR_PAD_LEFT));
      }
      }
    }else{
      $workorder = [
        'month1' => $m,
        'year1' => $y,
        'number1' => $nn
        ];
      $this->db->table('workorder')->insert($workorder);
      return str_pad($month2, 2, "0", STR_PAD_LEFT).'/'.$year2.'/'.$swt.'/'.(str_pad($s, 4, "0", STR_PAD_LEFT));
    }
     // echo date('m/Y');
  }
    }
    
    
    function smstest(){
        
        
        $str = "order_id=743249&tracking_id=312009687527&bank_ref_no=1684474873223&order_status=Success&failure_message=&payment_mode=Net Banking&card_name=AvenuesTest&status_code=null&status_message=Y&currency=INR&amount=427.00&billing_name=Senthil&billing_address=Coimbatore&billing_city=&billing_state=TN&billing_zip=641001&billing_country=India&billing_tel=9999999999&billing_email=senthiljii@gmail.com&delivery_name=&delivery_address=&delivery_city=&delivery_state=&delivery_zip=&delivery_country=&delivery_tel=&merchant_param1=2&merchant_param2=online-online&merchant_param3=127_300&merchant_param4=12&merchant_param5=61&vault=N&offer_type=null&offer_code=null&discount_value=0.0&mer_amount=427.00&eci_value=null&retry=N&response_code=0&billing_notes=&trans_date=19\/05\/2023 11:11:12&bin_country=\u000f\u000f\u000f\u000f\u000f\u000f\u000f\u000f\u000f\u000f\u000f\u000f\u000f\u000f\u000f";
        $stra = explode("&",$str);
       //$divEmail =  getdivisionalAccessEmailByTender(56);
       
       //echo json_encode($stra);

      // pr($stra);
       $a1 = [];
       foreach($stra as $key=>$value){
         $exp =  explode("=",$value);
        $a1[$exp[0]] = $exp[1];
       // echo '<br>';

        
       }
       echo json_encode($a1);

       die();
        
        
        $requestParams = array('apiKey' => 'pLhFKXebykSlzxpYqQQGfQ','user' => 'TAHDCO','password'=>'T@hdc0','senderid'=>'TAHDCO','channel'=>'Trans','DCS'=>0,'flashsms'=>0,'number'=>919597979750,'text'=>'Dear 111, your username is 222 and password is 234. -TAHDCO','route'=>4,'peid'=>"1101634270000046830",'DLTTemplateId'=>"1107167868930349226");
        // Request parameters array 
        /*$requestParams = array( 
    'apiKey' => 'YOUR_API_KEY', 
    'senderID' => 'CODEXW', 
    'receipientno' => 'XXXXXXXXXXXX', 
    'message' => 'Insert sms content' 
); */
$apiURL = "http://panel.smsmessenger.in/api/mt/SendSMS?"; 
foreach($requestParams as $key => $val){ 
    $apiURL .= $key.'='.urlencode($val).'&'; 
} 
$apiURL = rtrim($apiURL, "&"); 
 
// Send the GET request with cURL 
$ch = curl_init(); 
curl_setopt($ch, CURLOPT_URL, $apiURL); 
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
$response = curl_exec($ch); 
curl_close($ch); 

pr($response);

die();
        $data = [
            "apiKey" => "pLhFKXebykSlzxpYqQQGfQ",
            "user" => "TAHDCO",
            "password" =>"T@hdc0",
            "senderid" => "TAHDCO",
            "channel" => "Trans",
            "DCS" => 0,
            "flashsms" => 0,
            "number" => 919597979750,
            "text" => "Dear Senthil, your username is bp and password is password. -TAHDCO",
            "route" => 4,
            "peid" => 1101634270000046830,
            "DLTTemplateId" => 1107167868930349226
            ];
       $auth_basic = base64_encode("tahdco:T@hdc0");
    $ch = curl_init();

curl_setopt($ch, CURLOPT_URL,'http://panel.smsmessenger.in/api/mt/SendSMS');
curl_setopt($ch, CURLOPT_POST, 1);
//curl_setopt($ch, CURLOPT_POSTFIELDS,"user=tahdco&password=T@hdc0&senderid=TAHDCO&channel=Trans&DCS=0&flashsms=0&number=919597979750&text=Dear Senthil, your username is bp and password is password. -TAHDCO&route=4&peid=1101634270000046830&DLTTemplateId=1107167868930349226");

// In real life you should use something like:

$postParameter = array('apiKey' => 'pLhFKXebykSlzxpYqQQGfQ','user' => 'TAHDCO','password'=>'T@hdc0','senderid'=>'TAHDCO','channel'=>'Trans','DCS'=>0,'flashsms'=>0,'number'=>919597979750,'text'=>'Dear Senthil, your username is bp and password is password. -TAHDCO','route'=>4,'peid'=>1101634270000046830,'DLTTemplateId'=>1107167868930349226);
curl_setopt($ch, CURLOPT_HTTPHEADER , array(
    "Authorization: Basic ".$auth_basic,
    "Cache-Control: no-cache",
    "Content-Type: application/json"
  ));
curl_setopt($ch, CURLOPT_POSTFIELDS,http_build_query($postParameter));
//curl_setopt($ch, CURLOPT_POSTFIELDS,http_build_query($data));

// Receive server response ...
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$server_output = curl_exec($ch);

curl_close($ch);

pr($server_output);

                 /*   $url2 = "http://panel.smsmessenger.in/api/mt/SendSMS?user=tahdco&password=T@hdc0&senderid=TAHDCO&channel=Trans&DCS=0&flashsms=0&number=919597979750&text=Dear Senthil, your username is bp and password is password. -TAHDCO&route=4&peid=1101634270000046830&DLTTemplateId=1107167868930349226";

$url = rawurlencode($url2);
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $url2);
                    $result=curl_exec($ch);
                    $curlerrno = curl_errno($ch);
                    curl_close($ch);
                    pr($result);
                    print $curlerrno;
*/
// Further processing ...
//if ($server_output == "OK") { ... } else { ... }

      /*  $url = SMSURL."&number=919597979750&text=Dear Senthil, your username is bp and password is password. -TAHDCO&route=4&peid=1101634270000046830&DLTTemplateId=1107167868930349226";
       // https://www.the-art-of-web.com/php/http-get-contents/
       // function http_get_contents($url)
//{
if($url){
  $ch = curl_init();
  curl_setopt($ch, CURLOPT_TIMEOUT, 5);
  curl_setopt($ch, CURLOPT_URL, $url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
  if(FALSE === ($retval = curl_exec($ch))) {
    pr(curl_error($ch));
  } else {
    pr($retval);
    echo stripslashes($retval);
  }
}*/
//}

      //  echo '<img src="http://panel.smsmessenger.in/api/mt/SendSMS?user=tahdco&password=T@hdc0&senderid=TAHDCO&channel=Trans&DCS=0&flashsms=0&number=919597979750&text=Dear Senthil, your username is bp and password is password. -TAHDCO&route=4&peid=1101634270000046830&DLTTemplateId=1107167868930349226" width=1 height="1">';
        die();
         // $this->curl = new Curl();
         
       /* $client = \Config\Services::curlrequest();*/
       
      //$url = SMSURL."&number=919597979750&text=Dear Senthil, your username is bp and password is password. -TAHDCO&route=4&peid=1101634270000046830&DLTTemplateId=1107167868930349226";
     // file_get_contents(urlencode($url));
      
     //  $response = $client->get($url);
      // $response = $client->get('http://panel.smsmessenger.in/api/mt/SendSMS?user=tahdco&password=T@hdc0&senderid=TAHDCO&channel=Trans&DCS=0&flashsms=0&number=919597979750&text=Dear Senthil, your username is bp and password is password. -TAHDCO&route=4&peid=1101634270000046830&DLTTemplateId=1107167868930349226');
     
    

      /*  $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, urlencode($url));
        $agent=$_SERVER["HTTP_USER_AGENT"];
        curl_setopt($ch,CURLOPT_USERAGENT, $agent); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
         curl_setopt($ch,CURLOPT_SSL_VERIFYPEER, false);

        $data = curl_exec($ch);
        curl_close($ch);
        //return $data;
       // echo $url;
       // die();
        //$smsLog = sendsms($url);
        pr($data);*/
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
        
        /* multiple sms 
        
        http://panel.smsmessenger.in/api/mt/SendSMS?user=demo&password=demo123&senderid=WEBSMS&channel=Promo&DCS=0&flashsms=0&number=91989xxxxxxx,91999xxxxxxx&text=test message&route=##&peid=##&DLTTemplateId=231315454xxxxxxx
        
        */
}