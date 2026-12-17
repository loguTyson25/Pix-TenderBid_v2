<?php

namespace App\Models;

use CodeIgniter\Model;

class Auth_Model extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'users';
    protected $primaryKey       = 'userid';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    //protected $protectFields    = true;
    protected $allowedFields    = ['username','useremail','usertype','userpassword','userstatus','contractor_ref_id','divisionAccess','admincomments','userdeleted','usercreated_at','usercreated_by','userupdated_at','userlastlogin','userdeleted_at','usermobile'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'usercreated_at';
    protected $updatedField  = 'userupdated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
   
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
   
    protected $afterInsert    = [];
     
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
    
     protected $dynamicRules = [
		'registration' => [
			'username' 		=> 'required|min_length[5]',
			
			//'password_confirm'	=> 'matches[userpassword]',
				'usermobile' 			=> 'required',
			'usertype' 				=> 'required',
			'divisionAccess' 				=> 'required',
			//'useremail' 			=> 'required|valid_email|is_unique[users.useremail,userid,{userid}]'
			'useremail' 			=> 'required|valid_email'
			
		
		],
		
	 
            
            
		'updateAccount' => [
			'id'	=> 'required|is_natural',
			'name'	=> 'required|alpha_space|min_length[2]'
		],
		'updateProfile' => [
			'id'	=> 'required|is_natural',
			'name'	=> 'required|alpha_space|min_length[2]',
			'firstname'	=> 'required|alpha_space|min_length[2]',
			'lastname'	=> 'required|alpha_space|min_length[2]',
			'email'	=> 'required|valid_email|is_unique[users.email,id,{id}]',
			'active'	=> 'required|integer',
		],
		'changeEmail' => [
			'id'			=> 'required|is_natural',
			'new_email'		=> 'required|valid_email|is_unique[users.email]',
			'activate_hash'	=> 'required'
		],
		'enableuser' => [
			'id'	=> 'required|is_natural',
			'active'	=> 'required|integer'
		]
	];

	protected $validationMessages = [];

	protected $skipValidation = false;

	// this runs after field validation
	protected $beforeInsert = [];
	protected $beforeUpdate = [];


    //--------------------------------------------------------------------

    /**
     * Retrieves validation rule
     */
	public function getRule(string $rule)
	{
		return $this->dynamicRules[$rule];
	}

    //--------------------------------------------------------------------

    /**
     * Hashes the password after field validation and before insert/update
     */
/*	protected function hashPassword(array $data)
	{
		if (! isset($data['data']['userpassword'])) return $data;

		$data['data']['userpassword'] = password_hash($data['data']['userpassword'], PASSWORD_DEFAULT);
		unset($data['data']['userpassword']);
		unset($data['data']['password_confirm']);

		return $data;
	}*/
	
	protected function hashPassword(array $data) {
        if(isset($data['data']['userpassword']))
            $data['data']['userpassword'] = password_hash($data['data']['userpassword'], PASSWORD_DEFAULT);
        return $data;
    } 
}

