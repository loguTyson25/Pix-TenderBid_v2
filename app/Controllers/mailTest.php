<?php 
namespace App\Controllers;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use App\Models\ContractorsModel;
use App\Models\Auth as Auth_Model;

class mailTest extends Controller
{
    
    public function testMail(){
     $mail_message="Hi";
       
        $mail_message.='<br>Thanks & Regards';
        $mail_message.='<br>TAHDCO Admin';  
				 
				$email = \Config\Services::email();

$email->setFrom('notifications@etender.pixoustech.com', 'TAHDCO aDMIN');
$email->setTo('senthiljii@gmail.com');
 
$email->setBCC('gokila.g@gmail.com');

$email->setSubject('Your TAHDCO account is created');
$email->setMessage($mail_message);

$email->send();

}
}
?>