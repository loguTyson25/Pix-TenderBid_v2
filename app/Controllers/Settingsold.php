<?php

namespace App\Controllers;
use App\Models\Auth;
use App\Models\ReportsModel;
class Settings extends BaseController
{   
    protected $request;

    public function __construct()
    {
        $this->request = \Config\Services::request();
        $this->session = session();
        $this->db = \Config\Database::connect();
        $this->auth_model = new Auth;
        $this->data = ['session' => $this->session];
        helper('tender');

    }

    public function index()
    {
         
          $reportModel = new ReportsModel();
            
        $session = session();
        $data['title']= "TAHDCO - Site Variables";
        $data['siteVariables']= "active";
       
        //pr($this->data);
         $appVariables =  $reportModel->fetchData('appVariables');
      $worktype =  $reportModel->fetchData('work_type');
      $subworktype =  $reportModel->fetchData('work_type');
      $categories =  $reportModel->fetchData('contractor_category');
       $classes =  $reportModel->fetchData('contractor_class');
         $divisions =  $reportModel->fetchData('divisions');
           $bidType =  $reportModel->fetchData('bid_type');
     
      $data['bidType'] =  $bidType['results'];
       $data['appVariables'] =  $appVariables['results'];
        $data['categories'] =  $categories['results'];
        $data['classes1'] =  $classes['results'];
  //  $data['worktype'] =  $this->db->query('Select work_type_main,work_type_sub,work_type_main_id,MAX(work_type_id) from work_type group by work_type_main_id order by work_type_main ASC')->getResult();
  $data['worktype'] =  $this->db->query('Select distinct(work_type_main_id),work_type_main from work_type')->getResult();
 //$data['subworktype'] =  $this->db->query('Select work_type_main,work_type_sub,work_type_main_id,MAX(work_type_id) from work_type group by work_type_main_id order by work_type_main ASC')->getResult();
 $data['subworktype'] =  $this->db->query('Select work_type_main,work_type_sub,work_type_main_id,work_type_id from work_type order by work_type_sub ASC')->getResult();
          
            
        
           $data['divisions'] =  $divisions['results'];
           $data['districts'] =   $this->db->query("select a.district_id,a.district_name,b.division_id,b.division_name from districts a join divisions b on a.division_id = b.division_id order by b.division_name ASC")->getResult();
           
             $data['classes1'] =   $this->db->query("select a.*,b.* from contractor_class a join contractor_category b on a.category_id = b.category_id")->getResult();
             
      /*$data['subworktype'] =  $reportModel->fetchData('work_type');
      $data['subworktype'] =  $reportModel->fetchData('work_type');
      $data['appVariables'] =  $reportModel->fetchData('appVariables');*/
      
      
      
      
                  
          echo view('common/header',$data);
        echo view('settings/home',$data);
        echo view('common/footer',$data);
    }

    public function updateDistrict(){

      $request = \Config\Services::request();
     $postData = $request->getPost();
     pr($postData);
if($postData['district'] && $postData['division']){
     $data = [      
      'division_id'  => $postData['division']
      ];



//$result = $this->GoModel->update($data);
$result = $this->db->table('districts')->where('district_id',$postData['district'])->set($data)->update();
    
}
echo "true";     

    }
}