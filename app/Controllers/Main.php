<?php

namespace App\Controllers;
use App\Models\Auth;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use Config\Services;

class Main extends BaseController
{   
    protected $request;

    public function __construct()
    {
        $this->request = \Config\Services::request();
        $this->session = session();
        
        $this->auth_model = new Auth;
        $this->data = ['session' => $this->session];
          helper('tender');
    }

    public function index()
    {
        $session = session();
        $this->data['page_title']="Home";
       
        //pr($this->data);
        
        return view('pages/loginsuccess', $this->data);
    }

    // public function users(){
    //     $db= db_connect();
    //     if($this->session->login_type != 1){
    //         throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    //     }
    //   //  pr($this->session);
    //     $this->data['page_title']="Users";
    //     $this->data['userManagement']="active";
        
    //     $this->data['page'] =  !empty($this->request->getVar('page')) ? $this->request->getVar('page') : 1;
    //     // $this->data['perPage'] =  100;
    //     $this->data['perPage'] = !empty($this->request->getVar('perPage')) ? $this->request->getVar('perPage') : 100;
    //     $this->data['total'] =  $this->auth_model->where("userid != '{$this->session->id}'")->countAllResults();
    //      $this->data['active'] =  $this->auth_model->where("userstatus",1)->countAllResults();
    //   // $this->data['users'] = $this->auth_model->where("userid != '{$this->session->id}'")->paginate($this->data['perPage']);
    //     $this->data['users'] = $this->auth_model->where("userid != '{$this->session->id}'")->paginate($this->data['perPage']);
    //     $this->data['total_res'] = is_array($this->data['users'])? count($this->data['users']) : 0;
    //     $this->data['pager'] = $this->auth_model->pager;
    //       $this->data['activeUsers1'] =$db->query("Select * from users where userstatus =1 and userid != ".$this->session->id)->getNumRows();
    //           $this->data['inactiveUsers1'] = $db->query("Select * from users where userstatus=0")->getNumRows();
    //           $this->data['title'] = "Pixous - User Management";
    //      echo view('common/header',$this->data);
    //     echo view('users/listusers',$this->data);
    //      echo view('common/footer');
         
    // }
    
    public function users() {
    $db= db_connect();
    if($this->session->login_type != 1){
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    $this->data['page_title'] = "Users";
    $this->data['userManagement'] = "active";

    // Fetch all users
    $this->data['users'] = $this->auth_model
        ->where("userid != '{$this->session->id}'")
        ->findAll();

    $this->data['total'] = count($this->data['users']);
    $this->data['active'] = $this->auth_model->where("userstatus",1)->countAllResults();
    $this->data['activeUsers1'] = $db->query("SELECT * FROM users WHERE userstatus = 1 AND userid != ".$this->session->id)->getNumRows();
    $this->data['inactiveUsers1'] = $db->query("SELECT * FROM users WHERE userstatus = 0")->getNumRows();
    $this->data['title'] = "Pixous - User Management";

    echo view('common/header',$this->data);
    echo view('users/listusers',$this->data);
    echo view('common/footer');
}

    public function editUser($id=0){
        $db= db_connect();
        if(!empty($id) && isAdmin()){
            $this->data['title'] = "Pixous - User Management";
            $this->data['userManagement']="active";
            $this->data['divisions']= $db->query('select * from divisions order by division_name ASC')->getResult();
            $uid = base64_decode($id);
            $this->data['userDetails']= exeQ('select * from users where userid = '.$uid);
            $this->data['userTypes']= exeQ('select * from user_type where display = 1');
            echo view('common/header',$this->data);
            echo view('users/editUser',$this->data);
             echo view('common/footer');
        }else{
            return redirect()
            ->to('/userManagement');
        }
        
    }
    public function register(){
         $db= db_connect();
          $this->data['title'] = "Pixous - User Management";
          $this->data['userManagement']="active";
          $this->data['divisions']= $db->query('select * from divisions order by division_name ASC')->getResult();
         echo view('common/header',$this->data);
        echo view('users/create',$this->data);
         echo view('common/footer');
    }
    
//     public function attemptRegister()
// 	{
// 		helper('text');
// 		// save new user, validation happens in the model
	 
// 		$getRule = $this->auth_model->getRule('registration');
// 		$this->auth_model->setValidationRules($getRule);

       
//         $passwordplain  = rand(999999999,9999999999);
//         $newpass = password_hash($passwordplain,PASSWORD_DEFAULT);
//         $username1 = url_title(trim($this->request->getPost('username')));
//         $cMobile = trim($this->request->getPost('mobile'));
//         $emailaddress1 = trim($this->request->getPost('emailaddress'));
//         $user = [
//             'username'          	=> $username1,
//             'usermobile'          	=> $cMobile,
//             'usertype'          	=> $this->request->getPost('user_type'),
//             'divisionAccess'        => implode(",",$this->request->getPost('divisions')),
//             'useremail'         	=> $emailaddress1,
//             'userpassword'     		=> $newpass,
//           // 'password_confirm'     		=> $newpass2,
//           'usercreated_by'  => 1,
//           'userstatus' => 1
            
//         ];
       
         

//         if (!$this->auth_model->save($user)) {
// 			return redirect()->back()->withInput()->with('errors', $this->auth_model->errors());
			  
//         }else{

// 		// send activation email //
// 		// send email activation is commented no email support //
		
// 		// helper('auth'); 
//         // send_activation_email($user['email'], $user['activate_hash']);

// 		// success
//         $smstext = 'Dear Contractor, your username is '.$username1.' and password is '.$passwordplain.'. -Pixous';
//         // echo $smstext;
//          sendSMSOG('1107167868930349226',$smstext,'91'.$cMobile);

//          $mail_message='Dear '.$username1.','. "\r\n<br><br>";
//          $mail_message.='Your login username : '.$username1.'<br> Your Password is <b>'.$passwordplain.'</b>'."\r\n";
        
//          $mail_message.='<br><br>Thanks & Regards';
//          $mail_message.='<br>' . cfg('brand.org_short') . ' Admin';  
             
//                  $email = \Config\Services::email();
 
//                  $email->setFrom(FROMEMAIL, cfg('brand.org_short') . ' Admin');
//                  $email->setTo(TOEMAIL);
//                  $email->setCC($emailaddress1);
//                  $email->setBCC('senthiljii@gmail.com,tamilsap@gmail.com');
 
//                  $email->setSubject('Your ' . cfg('brand.org_short') . ' account is created');
//                  $email->setMessage($mail_message);
 
//                  $email->send();

//          return redirect()
//                 ->to('/userManagement');
//         }
// 	}


    public function attemptRegister()
	{
		helper('text');
		// save new user, validation happens in the model

		$getRule = $this->auth_model->getRule('registration');
		$this->auth_model->setValidationRules($getRule);

        $passwordplain  = rand(999999999,9999999999);
        $newpass = password_hash($passwordplain,PASSWORD_DEFAULT);
        $username1 = url_title(trim($this->request->getPost('username')));
        $cMobile = trim($this->request->getPost('mobile'));
        $emailaddress1 = trim($this->request->getPost('emailaddress'));
        $user = [
            'username'          	=> $username1,
            'usermobile'          	=> $cMobile,
            'usertype'          	=> $this->request->getPost('user_type'),
            'divisionAccess'        => implode(",",$this->request->getPost('divisions')),
            'useremail'         	=> $emailaddress1,
            'userpassword'     		=> $newpass,
          'usercreated_by'  => 1,
          'userstatus' => 1
        ];

        // 1) Register with SSO / One Portal FIRST.
        //    If SSO fails, stop here and do NOT create the local account.
        $sso = new \App\Services\SsoService();
        log_message('debug', 'SSO key loaded: ' . substr(config('Sso')->apiKey, 0, 8));  // <-- add this line

        $ssoResult = $sso->createUser([
            'name'          => $username1,
            'email'         => $emailaddress1,
            'phone_number'  => $cMobile,
            'username'      => $emailaddress1,   // <-- was $username1; SSO requires username == email
            'source_portal' => 'TIPS',
        ]);

        if (!$ssoResult['success']) {
            log_message('warning', 'SSO createUser failed for ' . $emailaddress1 . ' — ' . json_encode($ssoResult['body']));

            // TEMPORARY debug — remove after diagnosing
            echo '<pre>';
            echo 'STATUS: '; var_dump($ssoResult['status']);
            echo 'ERROR: ';  var_dump($ssoResult['error']);
            echo 'BODY: ';   var_dump($ssoResult['body']);
            echo '</pre>';
            die();
        }

        // 2) SSO succeeded — now save the local account.
        if (!$this->auth_model->save($user)) {
			return redirect()->back()->withInput()->with('errors', $this->auth_model->errors());
        }else{
		// success — local account created after SSO confirmed

        $smstext = 'Dear Contractor, your username is '.$username1.' and password is '.$passwordplain.'. -Pixous';
         sendSMSOG('1107167868930349226',$smstext,'91'.$cMobile);
         $mail_message='Dear '.$username1.','. "\r\n<br><br>";
         $mail_message.='Your login username : '.$username1.'<br> Your Password is <b>'.$passwordplain.'</b>'."\r\n";
         $mail_message.='<br><br>Thanks & Regards';
         $mail_message.='<br>' . cfg('brand.org_short') . ' Admin';

                 $email = \Config\Services::email();
                 $email->setFrom(FROMEMAIL, cfg('brand.org_short') . ' Admin');
                 $email->setTo(TOEMAIL);
                 $email->setCC($emailaddress1);
                 $email->setBCC('senthiljii@gmail.com,tamilsap@gmail.com');
                 $email->setSubject('Your ' . cfg('brand.org_short') . ' account is created');
                 $email->setMessage($mail_message);
                 $email->send();
         return redirect()
                ->to('/userManagement');
        }
	}


    public function attemptupdate()
	{
		helper('text');
		// save new user, validation happens in the model
	 pr($this->request->getPost());
     $userid = $this->request->getPost('userid');
    // die();
		$getRule = $this->auth_model->getRule('registration');
		$this->auth_model->setValidationRules($getRule);
	 	
        $user = [
            
            'usermobile'          	=> $this->request->getPost('mobile'),
            'usertype'          	=> $this->request->getPost('user_type'),
            'divisionAccess'          	=> implode(",",$this->request->getPost('divisions')),
            'useremail'         	=> $this->request->getPost('emailaddress'),
            'userstatus'         	=> $this->request->getPost('userstatus'),
            
          'userupdated_by'  => 1,
          'ipaddress' =>  $this->request->getIPAddress(),
            
        ];
        
        
         

        if (!$this->auth_model->update($userid,$user)) {
			return redirect()->back()->withInput()->with('errors', $this->auth_model->errors());
			  
        }else{

		// send activation email //
		// send email activation is commented no email support //
		
		// helper('auth'); 
        // send_activation_email($user['email'], $user['activate_hash']);

		// success
        session()->setFlashdata('message', 'User Details updated Successfully!');
               session()->setFlashdata('alert-class', 'alert-success');
         return redirect()
                ->to('/userManagement');
        }
	}
    public function user_edit($id=''){
        if($this->session->login_type != 1){
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if(empty($id))
        return redirect()->to('Main/users');
        if($this->request->getMethod() == 'post'){
            extract($this->request->getPost());
            if($password !== $cpassword){
                $this->session->setFlashdata('error',"Password does not match.");
            }else{
                $udata= [];
                $udata['name'] = $name;
                $udata['email'] = $email;
                $udata['type'] = $type;
                $udata['status'] = $status;
                if(!empty($password))
                $udata['password'] = password_hash($password, PASSWORD_DEFAULT);
                $update = $this->auth_model->where('id',$id)->set($udata)->update();
                if($update){
                    $this->session->setFlashdata('success',"User Details has been updated successfully.");
                    return redirect()->to('Main/user_edit/'.$id);
                }else{
                    $this->session->setFlashdata('error',"User Details has failed to update.");
                }
            }
        }
  $this->data['divisions']= $db->query('select * from divisions order by division_name ASC')->getResult();
        $this->data['page_title']="Users";
        $this->data['user'] = $this->auth_model->where("id ='{$id}'")->first();
        return view('pages/users/edit', $this->data);
    }
    
    public function user_delete($id=''){
        if($this->session->login_type != 1){
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if(empty($id)){
                $this->session->setFlashdata('main_error',"user Deletion failed due to unknown ID.");
                return redirect()->to('Main/users');
        }
        $delete = $this->auth_model->where('id', $id)->delete();
        if($delete){
            $this->session->setFlashdata('main_success',"User has been deleted successfully.");
        }else{
            $this->session->setFlashdata('main_error',"user Deletion failed due to unknown ID.");
        }
        return redirect()->to('Main/users');
    }
}
