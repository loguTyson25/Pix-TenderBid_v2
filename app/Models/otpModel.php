<?php 
namespace App\Models;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
 
class otpModel extends Model
{
    protected $table = 'otp';
    protected $db;
    /*public function __construct(ConnectionInterface &$db) {
		$this->db =& $db;
	}*/
    protected $allowedFields = [
        'type', 
        'otp', 
        'email',
        'mobile',
        'userType','userID','tender_id','isUsed','created_at','ipaddress'
    ];
    
}
?>