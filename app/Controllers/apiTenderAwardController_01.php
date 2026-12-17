<?php 
namespace App\Controllers; //viRfH*-bkNv.
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use App\Models\ContractorsModel;
use App\Models\GoModel;
use App\Models\TenderInitiationModel;
use CodeIgniter\Config\BaseConfig;
use App\Libraries\Curl;

class apiTenderAwardController extends Controller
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
    
      public function index(){
            $request = \Config\Services::request();
            $postData = $request->getPost();
         
          $fdate = DBformatDateYMD($postData['Fdate']);
          $Tdate = DBformatDateYMD($postData['Tdate']);
        //  echo $fdate;
         $datefilterQuery ="";
        if($fdate != '' && $Tdate!= ''){
            $datefilterQuery = "and (date(si.created_at) >= '$fdate' and date(si.created_at) <= '$Tdate')";
        }
        $tenders = $this->db->query("select DISTINCT(si.tender_id), a.*,co.*,b.govt_order_id,b.govt_order_name,b.go_number,b.go_amount,b.go_final_amount,b.go_date,c.division_id,c.division_name,d.district_id,d.district_name,e.work_type_id,e.work_type_main,e.work_type_sub,f.bid_type,dep.department_name, ccc.category_name,
                    cccl.class_name,cond.division_name con_division,cdi.district_name con_district,ccc.category_name con_category,si.created_at Tender_Awarded_Date,dep.department_id dept_id,dep.department_name dept_name,dep.department_abv dept_code
         FROM tender_initiation a 
         join govt_orders b on a.tender_govt_id = b.govt_order_id 
         join divisions c on a.tender_division = c.division_id 
         join districts d on a.tender_district = d.district_id 
         join work_type e on a.work_type_sub_cat_id = e.work_type_id
         join bid_type f on a.tender_bid_type = f.bid_type_id
         left join tender_session_info si on a.tender_initiation_id=si.tender_id
         left join contractors co on si.contractor_id=co.contractor_id
         left join departments dep on b.department_id=dep.department_id
          LEFT JOIN divisions cond on co.contractor_division=cond.division_id
                    LEFT JOIN districts cdi on co.contractor_district=cdi.district_id
                    LEFT JOIN contractor_category ccc on co.contractor_category=ccc.category_id
                    LEFT join contractor_class cccl on co.contractor_class=cccl.class_id 
                    LEFT JOIN contractor_submitted_tenders cst on co.contractor_id=cst.contractor_id
         WHERE si.session_step_name = 'tender_award' AND co.contractor_name is not null AND co.contractor_email IS NOT NULL AND co.contractor_address IS NOT NULL AND co.contractor_mobile IS NOT NULL AND co.contractor_address IS NOT NULL AND co.contractor_alt_mobile IS NOT NULL AND co.contractor_companystreet1 IS NOT NULL AND co.contractor_company_mobile1 IS NOT NULL AND co.contractor_companyname IS NOT NULL   $datefilterQuery ")->getResultArray();
       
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
    
}
?>