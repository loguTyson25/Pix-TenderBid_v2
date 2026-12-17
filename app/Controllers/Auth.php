<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Auth as Auth_Model;
use App\Models\otpModel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Auth extends BaseController
{
    protected $request;
    protected $auth_model;

    public function __construct()
    {
        $this->request = \Config\Services::request();
        $this->auth_model = new Auth_Model;
        $this->db = \Config\Database::connect();
       // $this->session = \Config\Services::session();
       $session = session();
     //  $session()->get('username');

     helper('tender');
          
        
    }
    
    public function callback()
    {
        $session = session();
        $token   = $this->request->getGet('token');

        if (!$token) {
            $session->setFlashdata('error', 'Missing SSO token.');
            return redirect()->to('/');
        }

        // 1) Verify the token against the SSO provider.
        $sso    = new \App\Services\SsoService();
        $verify = $sso->verifyToken($token);

        if (!$verify['success']) {
            log_message('warning', 'SSO verify-token rejected: ' . json_encode($verify['body']));
            $session->setFlashdata('error', 'Your login session is invalid or expired. Please log in again.');
            return redirect()->to('/');
        }

        // 2) Decode the JWT payload to read the user's details.
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            $session->setFlashdata('error', 'Malformed login token.');
            return redirect()->to('/');
        }

        $payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);

        if (!$payload || empty($payload['username'])) {
            $session->setFlashdata('error', 'Could not read your login details.');
            return redirect()->to('/');
        }

        // SSO uses email as the username (username == email rule), so this is the email.
        $email   = $payload['username'];
        $portals = $payload['portals'] ?? [];

        // 3) Confirm this SSO user has access to THIS app (TIPS portal).
        $hasAccess = false;
        foreach ($portals as $p) {
            if (isset($p['portal_name']) && strtoupper($p['portal_name']) === 'TIPS') {
                $hasAccess = true;
                break;
            }
        }

        if (!$hasAccess) {
            $session->setFlashdata('error', 'Your account does not have access to TIPS.');
            return redirect()->to('/');
        }

        // 4) Match to a local account by email, applying the same status
        //    rules as your normal username/password login in index().
        $user = $this->auth_model->where('useremail', $email)->first();

        if (!$user) {
            $session->setFlashdata('error', 'No matching account found.');
            return redirect()->to('/');
        }

        if ($user['userstatus'] == 2) {
            $session->setFlashdata('error', 'Your Account has been banned.');
            return redirect()->to('/');
        }

        if ($user['userstatus'] == 1 || $user['userstatus'] == 0) {
            // Status OK — log them in, no password needed (SSO already verified).
            $cid = $user['contractor_ref_id'] ? $user['contractor_ref_id'] : "";

            $ses_data = [
                'id'            => $user['userid'],
                'name'          => $user['username'],
                'email'         => $user['useremail'],
                'isLoggedIn'    => TRUE,
                'login_type'    => $user['usertype'],
                'contractor_id' => $cid,
                'division'      => $user['divisionAccess'],
            ];
            $session->set($ses_data);

            return redirect()->to('/Contractors');
        }

        $session->setFlashdata('error', 'User Account Status invalid.');
        return redirect()->to('/');
    }



    public function index()
    {   
        $session = session();
        
         if ($session->get('isLoggedIn'))
        {
            
            return redirect()->to('/Contractors');
        }else{
       
        $data=[];
        $data['page_title']="Login";
        $data['data']=$this->request;
        
        if($this->request->getMethod() == 'post'){
           
            $user = $this->auth_model->where('username', $this->request->getPost('username'))->first();
          
            if($user){

                /*pr($user);
                echo '<br>';
                echo $this->request->getPost('userpassword');
               // die();*/
                $verify_password  = password_verify($this->request->getPost('userpassword'),$user['userpassword']);
                  
                if($verify_password){
                    // if($user['userstatus'] == 0){
                    //     $session->setFlashdata('error','Your Account is Inactive.');
                    // }else
                    if($user['userstatus'] == 2 ){
                        $session->setFlashdata('error','Your Account has been banned.');
                    }elseif($user['userstatus'] == 1 || $user['userstatus'] == 0){
                        if($user['contractor_ref_id']){
                            $cid = $user['contractor_ref_id'];
                        }else{
                            $cid = "";
                        }
                        $ses_data = [
                    'id' => $user['userid'],
                    'name' => $user['username'],
                    'email' => $user['useremail'],
                    'isLoggedIn' => TRUE,
                    'login_type' => $user['usertype'],
                    'contractor_id' => $cid,
                    'division' => $user['divisionAccess']
                ];
                $session->set($ses_data);
                        /*foreach($user as $k => $v){
                            $session->set('login_'.$k, $v);
                        }*/
                        return redirect()->to('/Contractors');
                    }else{
                        $session->setFlashdata('error','User Account Status invalid.');
                    }
                }else{
                    $session->setFlashdata('error','Incorrect Password');
                }
            }else{
                $session->setFlashdata('error','Incorrect Username or Password');
            }
        }
        $data['session'] = $session;
       // pr($session);exit;
         return redirect()->to('/');
        }
    }
    public function logout(){
        $session = session();
        $session->destroy();
        $this->session = session();
         $this->session->id = "";
        return redirect()->to('/');
    }
     public function ForgotPassword()
   {
       
        /* $email = $this->request->getPost('useremail');      
         $findemail = $this->auth_model->ForgotPassword($email);  
         if($findemail){
         $this->auth_model->sendpassword($findemail);        
           }else{
          $this->session->set_flashdata('msg',' Email not found!');
          return redirect()->to('/');
      }*/
       $data['title'] = 'Forgot Password';
      if($this->request->getMethod() == 'post'){
          
          $rules = [
              'useremail' => [
                  'label' => 'Email',
                  'rules' => 'required',
                  'errors' => [
                      'required' => '{field} field required',
                      'valid_email' => 'Valid {email} required'
                      ],
                ],
              ];
              if($this->validate($rules)){
                  

        $user = $this->auth_model->where('useremail', $this->request->getPost('useremail'))->first();
         if (null === $user) {
             $data['nouser'] = 'No user found';
           return view('forgotpassword',$data);
        }else{
            $email1 = $this->request->getPost('useremail');
          // $user = $this->auth_model->where('useremail', $this->request->getPost('useremail'))->first();
		//pr($user);
            if((!strcmp($this->request->getPost('useremail'), $user['useremail']))){
			$pass=$user['userpassword'];
			$passwordplain = "";
        $passwordplain  = rand(999999999,9999999999);
        $newpass = password_hash($passwordplain,PASSWORD_DEFAULT);
       /* $this->auth_model->where('useremail', $user['useremail']);
        $this->auth_model->update('users', $newpass); */
        
        $this->auth_model->query("update users set userpassword='".$newpass."' where useremail ='".$email1."'");
        $mail_message='Dear '.$user['username'].','. "\r\n";
        $mail_message.='<br>Thanks for contacting regarding to forgot password,<br> Your <b>Password</b> is <b>'.$passwordplain.'</b>'."\r\n";
        $mail_message.='<br>Please Update your password.';
        $mail_message.='<br>Thanks & Regards';
        $mail_message.='<br>Team ' . cfg('brand.org_short');  
				/*Mail Code*/
				$to = $email1;
				$subject = "Password";
				$txt = "Your password is $pass .";
				$headers = "From: info@pixoustech.com" . "\r\n" .
				"CC: logu.pixous@gmail.com";
			    $headers .= "Reply-To: " . strip_tags($_POST['req-email']) . "\r\n";

				$headers .= "MIME-Version: 1.0\r\n";
                $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            $username1 = $user['username'];
				//$mail1 = mail($to,$subject,$mail_message,$headers);
				$smstext = 'Dear Contractor, your username is '.$username1.' and password is '.$passwordplain.'. -TAHDCO';
				// test its woring fine "Dear Logu, your username is Logu and password is Logu. -TAHDCO	
                // echo $smstext;
                sendSMSOG('1107167868930349226',$smstext,'91'.$user['usermobile']);
				// sendSMS1('1107168111582176274',$smstext,'91'.trim($user['usermobile']));
					$email = \Config\Services::email();

$email->setFrom(FROMEMAIL, cfg('brand.org_short') . ' Admin');
$email->setTo(trim($email1));
$email->setCC('senthiljii@gmail.com');


$email->setBCC(BCCEMAILS);

$email->setSubject('Your ' . cfg('brand.org_short') . ' new password');
$email->setMessage($mail_message);

$email->send();

				/*if($email->send()){
				 $data['reset'] = 'Your password details sent to your email';
				}else{
				$data['nouser'] = 'Email send error!!!';
				}*/
				session()->setFlashdata('success1', 'Your New login details sent to your Email & SMS');
              
           return view('forgotpassword',$data);
				}
			else{
			 $data['nouser'] = 'No user found';
           return view('forgotpassword',$data);}
                
        }
                  
              }else{
                  $data['validation'] = $this->validator;
              }
     
      
         }
  
           return view('forgotpassword',$data);
   
   }
   
   
   
   
    public function ChangePassword()
   {
         $session = session();
        if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
        
      helper(['form']);
        $request = service('request');
       $data['title'] = 'Change Password';
      if($this->request->getMethod() == 'post'){
           
      $postData = $request->getPost();
         // pr($postData); die();
          
          $rules = [
              /*'oldpass' => [
                "label" => "Old Password", 
                "rules" => "required"
            ],*/
               'newpass' => [
                   'label' =>'New password',
                   'rules' =>'required|min_length[6]|max_length[10]',
                 ],
                 
               'passconf' => [
                   'label' =>'Confirm password',
                   'rules' =>'required|matches[newpass]',
                 ]
              
              ];
              if($this->validate($rules)){
                 // pr($this->request);die();
                    $sessdata = $session->get($ses_data);
                 
                  $uid =  $sessdata['id'];
                    
                    $newpass = password_hash($this->request->getPost('newpass'),PASSWORD_DEFAULT);
                   $this->auth_model->query("update users set userpassword='".$newpass."' where userid ='".$uid."'");

  $user = $this->auth_model->where('userid', $uid)->first();
$username1 = $user['username'];
$passwordplain = $this->request->getPost('newpass');
$cmobile = $user['usermobile'];
$smstext = 'Dear Contractor, your username is '.$username1.' and password is '.$passwordplain.'. -TAHDCO';
               // echo $smstext;
                sendSMSOG('1107167868930349226',$smstext,'91'.trim($cmobile));
                
                   
        $session->destroy();
       session()->setFlashdata('success', 'Your New login details sent to your Email & SMS');
        return redirect()->to('/'); 
                  
              }else{
                  $data['validation'] = $this->validator;
              }
     
      
         } 
            echo view('common/header',$data);
        echo view('users/changepassword',$data);
         echo view('common/footer');
        
   
   }
   
   
    
     



function send(){
        // Load PHPMailer library
        $this->load->library('phpmailer_lib');
        
        // PHPMailer object
        $mail = $this->phpmailer_lib->load();
        
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host     = 'smtp.example.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'user@example.com';
        $mail->Password = '********';
        $mail->SMTPSecure = 'ssl';
        $mail->Port     = 465;
        
        $mail->setFrom('info@example.com', 'CodexWorld');
        $mail->addReplyTo('info@example.com', 'CodexWorld');
        
        // Add a recipient
        $mail->addAddress('john.doe@gmail.com');
        
        // Add cc or bcc 
        $mail->addCC('cc@example.com');
        $mail->addBCC('bcc@example.com');
        
        // Email subject
        $mail->Subject = 'Send Email via SMTP using PHPMailer in CodeIgniter';
        
        // Set email format to HTML
        $mail->isHTML(true);
        
        // Email body content
        $mailContent = "<h1>Send HTML Email using SMTP in CodeIgniter</h1>
            <p>This is a test email sending using SMTP mail server with PHPMailer.</p>";
        $mail->Body = $mailContent;
        
        // Send email
        if(!$mail->send()){
            echo 'Message could not be sent.';
            echo 'Mailer Error: ' . $mail->ErrorInfo;
        }else{
            echo 'Message has been sent';
        }
    }
    

    public function register(){
        $session = session();
        $data=[];
        $data['session'] = $session;
        $data['data'] = $this->request;
        $data['page_title'] = "Registraion";
        if($this->request->getMethod() == 'post'){
            $name = $this->request->getPost('name');
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');
            $cpassword = $this->request->getPost('cpassword');
            $checkEmail = $this->auth_model->where('email', $email)->countAllResults();
            if($checkEmail > 0){
                $session->setFlashdata('error','Email is already taken.');
            }elseif($password !== $cpassword){
                $session->setFlashdata('error','Password do not match.');
            }else{
                $idata = ['name' => $name,
                           'email' => $email,
                           'password' => password_hash($password, PASSWORD_DEFAULT),
                           'status' => 0,
                           'type' =>2     
                        ];
                $save = $this->auth_model->save($idata);
                if($save){
                    $session->setFlashdata('success','Your Account has been register sucessfully.');
                    return redirect()->to('/');
                }
            }
        }
        return view('auth/register', $data);
    }

    public function update_user(){
        $session = session();
        if($this->request->getMethod() == 'post'){
            extract($this->request->getPost());
            $verify_password = password_verify($current_password, $session->login_password);
            if($password !== $cpassword){
                $session->setFlashdata('error',"Password does not match.");
            }elseif(!$verify_password){
                $session->setFlashdata('error',"Current Password is Incorrect.");
            }else{
                $udata= [];
                $udata['name'] = $name;
                $udata['email'] = $email;
                if(!empty($password))
                $udata['password'] = password_hash($password, PASSWORD_DEFAULT);
                $update = $this->auth_model->where('id',$session->login_id)->set($udata)->update();
                if($update){
                    $session->setFlashdata('success',"Your Account has been updated successfully.");
                    $user = $this->auth_model->where("id ='{$session->login_id}'")->first();
                    foreach($user as $k => $v){
                        $session->set('login_'.$k, $v);
                    }
                    return redirect()->to('update_user');
                }else{
                    $session->setFlashdata('error',"Your Account has failed to update.");
                }
            }
        }

        $this->data['session']=$session;
        $this->data['page_title']="Users";
        $this->data['user'] = $this->auth_model->where("id ='{$session->login_id}'")->first();
        return view('pages/users/update_account', $this->data);
    }
    
    function otpCheck(){
		
		
         $request = service('request');
        $request->getIPAddress();
		
          $this->data['session']=$session;
        $this->data['page_title']="Users";
		
          $data['title'] = 'OTP';
            echo view('common/header',$data);
        echo view('users/otpcheck',$data);
         echo view('common/footer');
        
        
    }
	function storeOTP(){
		 $request = service('request');
		 $postData = $request->getPost();
         if(isset($postData["userID"])){
		 $userDetails = $this->db->query("select * from users where userid=".$postData["userID"])->getResultArray();
         if($postData['tenderID']){
                $tenderDetails = getTenderDetails($postData['tenderID']);
         }
		 if($userDetails){
            $otp =  rand(1111,9999);
            if($postData['tenderID']){
            $data = [
                'otp' =>$otp, 
                'type' =>  $postData['otpType'],
                'email' => $postData["userEmail"],
                'mobile' => $userDetails[0]["usermobile"],
                'userType' => $userDetails[0]["usertype"],
                'userID' => $postData["userID"],
                'tender_id' => $postData['tenderID'],
                'isUsed' => 0,
                'ipaddress' => $request->getIPAddress()
                ];
    }else{
		 $data = [
		'otp' =>$otp, 
        'type' =>  $postData['otpType'],
        'email' => $postData["userEmail"],
        'mobile' => $userDetails[0]["usermobile"],
        'userType' => $userDetails[0]["usertype"],
		'userID' => $postData["userID"],
		
		'isUsed' => 0,
		'ipaddress' => $request->getIPAddress()
		];
    }
        $otpModel = new otpModel();
		$otpModel->insert($data);
        // SMS 
        if($postData['DLTTemplateId']==1107168111685942519){ // Publish tender OTP
            $DLTTemplateId = 1107168111685942519;
            $smstext = "Hi TAHDCO, Please use OTP ".$otp." to publish the tender initiated. -TAHDCO";
        }elseif($postData['DLTTemplateId']==1107168111674529766){ // OTP for Tender Submission Process
          //  $DLTTemplateId = 1107168111674529766; // old 
            $DLTTemplateId = 1107169390093182694; // new
           // $smstext = "Hi ".$userDetails[0]["username"].", OTP has been generated for Tender ".$tenderDetails->tender_ref_number." Submission process. Use OTP code ".$otp." to complete the process. Contact us for assistance. -TAHDCO";
           $smstext = "Hi ".$userDetails[0]["username"].", Use OTP ".$otp." for Tender ".$tenderDetails->tender_ref_number." Submission. Contact us for assistance. -TAHDCO";
           
                //Hi {#var#}, Use OTP {#var#} for Tender {#var#} Submission. Contact us for assistance. -TAHDCO
        }elseif($postData['DLTTemplateId']==1107169390086699077){ // OTP for Tender opening session login
            // $DLTTemplateId = 1107168111666010736; // old
            $DLTTemplateId = 1107169390086699077;
            //$smstext = "Hi ".$userDetails[0]["username"].", OTP has been generated for Tender ".$tenderDetails->tender_ref_number." opening process. Use OTP code ".$otp." to complete the process. Contact us for assistance. -TAHDCO";
            // Hi {#var#}, Use OTP {#var#} for Tender {#var#} Open and Award. Contact us for assistance. -TAHDCO
            $smstext = "Hi ".$userDetails[0]["username"].", Use OTP ".$otp." for Tender ".$tenderDetails->tender_ref_number." Open and Award. Contact us for assistance. -TAHDCO";
        }   
       
        // Email
        if($postData['otpType']=='admin_publish_tender'){ // PUBLISH TENDER BY ADMIN
             $mail_message = $smstext;
        $subject1 = "OTP Generated to publish Tender";
        $bcc = $userDetails[0]["useremail"];
       
}elseif($postData['otpType']=='contractor_submit_tender'){ // CONTRACTOR SUBMIT RENDER
    $mail_message = $smstext;
    $subject1 = "OTP Generated for Tender Submission";
    $bcc = $userDetails[0]["useremail"];

}elseif($postData['otpType']=='admin_open_session'){ // TENDER OPEN SESSION BY ADMINS
    $mail_message = $smstext;
    $subject1 = "OTP Generated for Tender Session Open/Award";
    $bcc = $userDetails[0]["useremail"];

}

       // Send notification email to contractors
         $email = \Config\Services::email();
        $email->setFrom(FROMEMAIL, '[TEAM ' . cfg('brand.org_short') . ']');
        $email->setTo(TOEMAIL);
        if($bcc){
        $email->setCC($bcc);
        //$email->setBCC($bcc);
        }
        $email->setSubject(cfg('brand.org_short') . ' : '.$subject1);
        $email->setMessage($mail_message);
        
       $ss =  $email->send();
       $sensmsmobile = $userDetails[0]["usermobile"];
       sendSMSOG($DLTTemplateId,$smstext,'91'.$sensmsmobile);

        // $requestParams = array(
        //     'apiKey' => 'pLhFKXebykSlzxpYqQQGfQ',
        //     'user' => 'TAHDCO',
        //     'password'=>'T@hdc0',
        //     'senderid'=>'TAHDCO',
        //     'channel'=>'Trans',
        //     'DCS'=>0,'flashsms'=>0,
        //     'number'=> $userDetails[0]["usermobile"],
        //     'text'=> $smstext,
        //     'route'=>4,
        //     'peid'=> '1101634270000046830',
        //     'DLTTemplateId'=> $DLTTemplateId );
      
        //     $apiURL = "http://panel.smsmessenger.in/api/mt/SendSMS?"; 
        //     foreach($requestParams as $key => $val){ 
        //         $apiURL .= $key.'='.urlencode($val).'&'; 
        //     } 
        //     $apiURL = rtrim($apiURL, "&"); 
            
        //     // Send the GET request with cURL 
        //     $ch = curl_init(); 
        //     curl_setopt($ch, CURLOPT_URL, $apiURL); 
        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
        //     $response = curl_exec($ch); 
        //     curl_close($ch);

            

		}
        //echo $apiURL;
		//pr($postData);
// 		die();
        }
	}

    function ValidateOTP(){
        $request = service('request');
        $postData = $request->getPost();
        if(isset($postData["userID"])){
        $userDetails = $this->db->query("select * from users where userid=".$postData["userID"])->getResultArray();
        if($userDetails){
            if($postData['tenderID']){
        $whereData = array(
       'otp' => $postData['OTP'], 
       'type' =>  $postData['otpType'],
       'email' => $postData["userEmail"],
       'mobile' => $userDetails[0]["usermobile"],
       'userType' => $userDetails[0]["usertype"],
       'userID' => $postData["userID"],
       'tender_id' => $postData['tenderID'],
       'isUsed' => 0,
      // 'ipaddress' => $request->getIPAddress()
        );
    }else{
        $whereData = array(
            'otp' => $postData['OTP'], 
            'type' =>  $postData['otpType'],
            'email' => $postData["userEmail"],
            'mobile' => $userDetails[0]["usermobile"],
            'userType' => $userDetails[0]["usertype"],
            'userID' => $postData["userID"],
            'isUsed' => 0,
           // 'ipaddress' => $request->getIPAddress()
             );

    }

        $builder = $this->db->table('otp');
        $result = $builder->select('*')
        ->where($whereData)
        ->get()->getNumRows();
      
        if($result){
            $result1 =  1;
            $otparr = $builder->select('*')
        ->where($whereData)
        ->get()->getResult();
        $otparr = $otparr[0];
            $builder->set('isUsed', 1, false);
$builder->where('otp_id', $otparr->otp_id);
$builder->update();
        }else{
            $result1 = 'OTP Expired/invalid';
        }
       
      
       }
       echo $result1;
       // die();
      
       }
   }
    function ValidateOTPcon(){
        $request = service('request');
        $postData = $request->getPost();
        if(isset($postData["userID"])){
        $userDetails = $this->db->query("select * from users where userid=".$postData["userID"])->getResultArray();
        if($userDetails){
            if($postData['tenderID']){
        $whereData = array(
       'otp' => $postData['OTP'], 
       'type' =>  $postData['otpType'],
       'email' => $postData["userEmail"],
       'mobile' => $userDetails[0]["usermobile"],
       'userType' => $userDetails[0]["usertype"],
       'userID' => $postData["userID"],
       'tender_id' => $postData['tenderID'],
       'isUsed' => 0,
      // 'ipaddress' => $request->getIPAddress()
        );
    }else{
        $whereData = array(
            'otp' => $postData['OTP'], 
            'type' =>  $postData['otpType'],
            'email' => $postData["userEmail"],
            'mobile' => $userDetails[0]["usermobile"],
            'userType' => $userDetails[0]["usertype"],
            'userID' => $postData["userID"],
            'isUsed' => 0,
           // 'ipaddress' => $request->getIPAddress()
             );

    }

        $builder = $this->db->table('otp');
        $result = $builder->select('*')
        ->where($whereData)
        ->get()->getNumRows();
      
        if($result){
            $result1 =  1;
            $otparr = $builder->select('*')
        ->where($whereData)
        ->get()->getResult();
        $otparr = $otparr[0];
            $builder->set('isUsed', 1, false);
$builder->where('otp_id', $otparr->otp_id);
$builder->update();
        }else{
            $result1 = 'OTP Expired/invalid';
        }
       
      
       }
       echo $result1;
       // die();
      
       }
   }
    
    
    function processMobileVerification()
    {
        switch ($_POST["action"]) {
            case "send_otp":
                
                $mobile_number = $_POST['mobile_number'];
                
                $apiKey = urlencode('YOUR_API_KEY');
                $Textlocal = new Textlocal(false, false, $apiKey);
                
                $numbers = array(
                    $mobile_number
                );
                $sender = 'PHPPOT';
                $otp = rand(100000, 999999);
                $_SESSION['session_otp'] = $otp;
                $message = "Your One Time Password is " . $otp;
                
                try{
                    $response = $Textlocal->sendSms($numbers, $message, $sender);
                    require_once ("verification-form.php");
                    exit();
                }catch(Exception $e){
                    die('Error: '.$e->getMessage());
                }
                break;
                
            case "verify_otp":
                $otp = $_POST['otp'];
                
                if ($otp == $_SESSION['session_otp']) {
                    unset($_SESSION['session_otp']);
                    echo json_encode(array("type"=>"success", "message"=>"Your mobile number is verified!"));
                } else {
                    echo json_encode(array("type"=>"error", "message"=>"Mobile number verification failed"));
                }
                break;
        }
    }

    public function ccavRequestHandler(){
        $session = session();
        $request = service('request');
        $postData = $request->getPost();
        if($postData['merchant_param2'] != 'dd-dd'){


            /* BOF if any DD **/
             /* EMD */
             if($this->request->getFile('EMD_amount_dd') && ($postData['merchant_param2'] == 'dd-paid' || $postData['merchant_param2'] == 'dd-online')) {
                $emdDoc = $this->request->getFile('EMD_amount_dd');
                if ($emdDoc->isValid() && ! $emdDoc->hasMoved()){
                $emdName = 'emddd_'.$emdDoc->getRandomName();
              
           $emdDoc->move('../public/uploads/payments', $emdName);      
                $emdDoc1 = [
             'tender_id' => $postData['merchant_param5'],
             'document_name' => $emdName,
             'path' => 'uploads/payments',
             'reference_type' => 'payment_emd',
             'document_type' => 'emd',
             'created_by' => $postData['merchant_param4'],
             'module_name' => 'contractor_submission',
             'ipaddress' =>  $request->getIPAddress()
             
             ];
             $id = $this->db->table('tender_documents')->insert($emdDoc1);

             if($id){ // insert into payment table 

                $emdinfo = [
                    'EMD_amount_info' => $postData['EMD_amount'],
                    'EMD_date' => $postData['EMD_date'],
                    'EMD_bank_issued' => $postData['EMD_bank_issued']
                ];
                $emdpayment = [
                    'emd_payment_mode' => 'dd',
                    'emd_payment_details' => json_encode($emdinfo),
                    'emd_payment_status' => 'Success',
                    'tender_id' => $postData['merchant_param5'],
                    'contractor_id' =>  $postData['merchant_param4'],
                    'amount' => $postData['EMD_amount_info'],
                    'created_by' => $postData['merchant_param4'],
                    'ipaddress' =>  $request->getIPAddress()
                    
                    ];
                    $id = $this->db->table('payments')->insert($emdpayment);
             }
             
            }
            $emdpaymentStatus = checkEMDPaymentStatus($postData['merchant_param5'],$postData['merchant_param4']);
            $asdpaymentStatus = checkASDPaymentStatus($postData['merchant_param5'],$postData['merchant_param4']);
            if($emdpaymentStatus && $asdpaymentStatus){
              session()->setFlashdata('allpaid', 'Tender Submitted Successfully');
              session()->setFlashdata('alert-class', 'alert-success');
            }
           } // EMD ends 
             /* ASD */
             if($postData['security_deposit_amount']>0){
             if($this->request->getFile('security_deposit_amount_dd') && ($postData['merchant_param2'] == 'paid-dd' || $postData['merchant_param2'] == 'online-dd')) {
                $asdDoc = $this->request->getFile('security_deposit_amount_dd');
                if ($asdDoc->isValid() && ! $asdDoc->hasMoved()){
                $asdName = 'asddd_'.$asdDoc->getRandomName();
              
           $asdDoc->move('../public/uploads/payments', $asdName);      
                $asdDoc1 = [
             'tender_id' => $postData['merchant_param5'],
             'document_name' => $asdName,
             'path' => 'uploads/payments',
             'reference_type' => 'payment_asd',
             'document_type' => 'asd',
             'created_by' => $postData['merchant_param4'],
             'module_name' => 'contractor_submission',
             'ipaddress' =>  $request->getIPAddress()
             
             ];
             $id = $this->db->table('tender_documents')->insert($asdDoc1);

             if($id){ // insert into payment table 

                $asdinfo = [
                    'security_deposit_amount' => $postData['security_deposit_amount'],
                    'security_deposit_bank_issued' => $postData['security_deposit_bank_issued'],
                    'security_deposit_date' => $postData['security_deposit_date']
                ];
                $asdpayment = [
                    'asd_payment_mode' => 'dd',
                    'asd_payment_details' => json_encode($asdinfo),
                    'asd_payment_status' => 'Success',
                    'tender_id' => $postData['merchant_param5'],
                    'contractor_id' =>  $postData['merchant_param4'],
                    'amount' => $postData['security_deposit_amount'],
                    'created_by' => $postData['merchant_param4'],
                    'ipaddress' =>  $request->getIPAddress()
                    
                    ];

                    $id = $this->db->table('payments')->insert($asdpayment);
             }
             
            }
           } 
           $emdpaymentStatus = checkEMDPaymentStatus($postData['merchant_param5'],$postData['merchant_param4']);
           $asdpaymentStatus = checkASDPaymentStatus($postData['merchant_param5'],$postData['merchant_param4']);
           if($emdpaymentStatus && $asdpaymentStatus){
             session()->setFlashdata('allpaid', 'Tender Submitted Successfully');
             session()->setFlashdata('alert-class', 'alert-success');
           }
        }// ASD ends
            /** EOF if any DD */
            if($postData['amount']>0){
        $merchant_data='';
        $working_key = ccavenueConfig()['workingKey'];
        $access_code = ccavenueConfig()['accessCode'];
        foreach ($postData as $key => $value){
            $merchant_data.=$key.'='.$value.'&';
        }
        //	$merchant_data .= "order_id=".$orderId;
        $merchant_data .= "order_id=".rand(22222,888888);
        $encrypted_data=encrypt($merchant_data,$working_key);

        echo '<form method="post" name="redirect" action="https://test.ccavenue.com/transaction/transaction.do?command=initiateTransaction"> 
            <input type="hidden" name="encRequest" value='.$encrypted_data.'>
            <input type="hidden" name="access_code" value='.$access_code.'>
           </form>
           <script language="javascript">document.redirect.submit();</script>';
        }else{
            return redirect()->route('processPayment');    
        }
        }
        else
        { // emd dd or asd dd or both dd
                 /* EMD */
                 if($this->request->getFile('EMD_amount_dd')) {
                    $emdDoc = $this->request->getFile('EMD_amount_dd');
                    if ($emdDoc->isValid() && ! $emdDoc->hasMoved()){
                    $emdName = 'emddd_'.$emdDoc->getRandomName();
                  
               $emdDoc->move('../public/uploads/payments', $emdName);      
                    $emdDoc1 = [
                 'tender_id' => $postData['merchant_param5'],
                 'document_name' => $emdName,
                 'path' => 'uploads/payments',
                 'reference_type' => 'payment_emd',
                 'document_type' => 'emd',
                 'created_by' => $postData['merchant_param4'],
                 'module_name' => 'contractor_submission',
                 'ipaddress' =>  $request->getIPAddress()
                 
                 ];
                 $id = $this->db->table('tender_documents')->insert($emdDoc1);

                 if($id){ // insert into payment table 

                    $emdinfo = [
                        'EMD_amount_info' => $postData['EMD_amount'],
                        'EMD_date' => $postData['EMD_date'],
                        'EMD_bank_issued' => $postData['EMD_bank_issued']
                    ];
                    $emdpayment = [
                        'emd_payment_mode' => 'dd',
                        'emd_payment_details' => json_encode($emdinfo),
                        'emd_payment_status' => 'Success',
                        'tender_id' => $postData['merchant_param5'],
                        'contractor_id' =>  $postData['merchant_param4'],
                        'amount' => $postData['EMD_amount_info'],
                        'created_by' => $postData['merchant_param4'],
                        'ipaddress' =>  $request->getIPAddress()
                        
                        ];
                        $id = $this->db->table('payments')->insert($emdpayment);
                 }
                 
                }
                $emdpaymentStatus = checkEMDPaymentStatus($postData['merchant_param5'],$postData['merchant_param4']);
                $asdpaymentStatus = checkASDPaymentStatus($postData['merchant_param5'],$postData['merchant_param4']);
                if($emdpaymentStatus && $asdpaymentStatus){
                  session()->setFlashdata('allpaid', 'Tender Submitted Successfully');
                  session()->setFlashdata('alert-class', 'alert-success');
                }
               } // EMD ends 
                 /* ASD */
                 if($postData['security_deposit_amount']>0){
                 if($this->request->getFile('security_deposit_amount_dd')) {
                    $asdDoc = $this->request->getFile('security_deposit_amount_dd');
                    if ($asdDoc->isValid() && ! $asdDoc->hasMoved()){
                    $asdName = 'asddd_'.$asdDoc->getRandomName();
                  
               $asdDoc->move('../public/uploads/payments', $asdName);      
                    $asdDoc1 = [
                 'tender_id' => $postData['merchant_param5'],
                 'document_name' => $asdName,
                 'path' => 'uploads/payments',
                 'reference_type' => 'payment_asd',
                 'document_type' => 'asd',
                 'created_by' => $postData['merchant_param4'],
                 'module_name' => 'contractor_submission',
                 'ipaddress' =>  $request->getIPAddress()
                 
                 ];
                 $id = $this->db->table('tender_documents')->insert($asdDoc1);

                 if($id){ // insert into payment table 

                    $asdinfo = [
                        'security_deposit_amount' => $postData['security_deposit_amount'],
                        'security_deposit_bank_issued' => $postData['security_deposit_bank_issued'],
                        'security_deposit_date' => $postData['security_deposit_date']
                    ];
                    $asdpayment = [
                        'asd_payment_mode' => 'dd',
                        'asd_payment_details' => json_encode($asdinfo),
                        'asd_payment_status' => 'Success',
                        'tender_id' => $postData['merchant_param5'],
                        'contractor_id' =>  $postData['merchant_param4'],
                        'amount' => $postData['security_deposit_amount'],
                        'created_by' => $postData['merchant_param4'],
                        'ipaddress' =>  $request->getIPAddress()
                        
                        ];

                        $id = $this->db->table('payments')->insert($asdpayment);
                 }
                 
                }
               } 
            
               $emdpaymentStatus = checkEMDPaymentStatus($postData['merchant_param5'],$postData['merchant_param4']);
               $asdpaymentStatus = checkASDPaymentStatus($postData['merchant_param5'],$postData['merchant_param4']);
               if($emdpaymentStatus && $asdpaymentStatus){
                 session()->setFlashdata('allpaid', 'Tender Submitted Successfully');
                 session()->setFlashdata('alert-class', 'alert-success');
               }

            } // ASD ends
               $amt1 = $postData['security_deposit_amount'] + $postData['EMD_amount_info'];
               $payment_response = array(
                'PaymentStatus'=> 'Success',
                'PaymentMode' => 'Demand Draft',
                'Currency' => 'INR',
                'Amount' => $amt1,
                'TransationDate' => date("Y-m-d H:i:s")
                );
                session()->setFlashdata('payment_message', $payment_response);
                $emdpaymentStatus = checkEMDPaymentStatus($postData['merchant_param5'],$postData['merchant_param4']);
                $asdpaymentStatus = checkASDPaymentStatus($postData['merchant_param5'],$postData['merchant_param4']);
                if($emdpaymentStatus && $asdpaymentStatus){
                  session()->setFlashdata('allpaid', 'Tender Submitted Successfully');
                  session()->setFlashdata('alert-class', 'alert-success');
                }
                return redirect()->route('processPayment'); 
        }

    }

    public function redirectCheck(){
        $request = service('request');
        $postData = $request->getPost();
        pr($postData);
        pr($request);
       // die('ccavenue');


    }
    
}
