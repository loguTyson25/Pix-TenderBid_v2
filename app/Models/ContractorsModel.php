<?php 
namespace App\Models;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
 
class ContractorsModel extends Model
{
    
    protected $table = 'contractors';
    protected $primaryKey = 'contractor_id'; 
    protected $useAutoIncrement = true; 
    protected $insertID = 0; 
    protected $returnType = 'array'; 
    protected $useSoftDeletes = false; 
    protected $protectFields = true; 
    protected $allowedFields = [
        'contractor_community',
        'contractor_caste',
        'contractor_class',
'contractor_category',
'contractor_gender',
'contractor_companyname',
'contractor_company_reg_no',
'contractor_company_reg_date',
'contractor_company_contact',
'contractor_company_state',
'contractor_company_division',
'contractor_company_district',
'contractor_company_city',
'contractor_company_pincode',
'contractor_company_mobile1',
'contractor_company_mobile2',
'contractor_partnersname1',
'contractor_partnersname2',
'contractor_partnersname3',
'contractor_companystreet1',
'contractor_companystreet2',
'contractor_number',
'contractor_name',
'contractor_partnersname',
'contractor_division',
'contractor_district',
'contractor_address',
'contractor_mobile',
'contractor_alt_mobile',
'contractor_email',
'contractor_solvency',
'contractor_tin',
'contractor_cin',
'contractor_pan',
'contractor_gstin',
'contractor_date_of_registration',
'contractor_community_ctf',
'contractor_community_ctf_number',
'contractor_eligibility',
'contract_division',
'contract_district',
'contractor_created_at',
'contractor_updated_at',
'contractor_created_by',
'contractor_updated_by',
'contractor_is_deleted',
'contractor_status',
'contractor_status',
'approved_status',
'reneval_status',
'blocked_status',
'terminated_status',
'contractor_userid',
'contractor_registration_source',
'approved_by',
'approved_at',
'renval_req_at',
'renval_accept_at',
'renval_accept_by',
'blocked_by',
'blocked_at',
'blocked_reason',
'valid_from',
'valid_to',
'profile',
'joinprofile1',
'joinprofile2',
'contractor_gstin_doc',
'contractor_pan_doc',
'contractor_date_of_registration_doc',
'contractor_cin_doc',
'contractor_solvency_doc',
'remarks',
'terminated_at',
'terminated_by',
'renval6mon_status',
'renval3mon_status',
'rejected_status',
'rejected_at',
'rejected_by',
'rejected_remark'
];

public function getOrConditionContractors()
{
    return $this->builder()
        ->groupStart()
            ->where('contractor_status', 1)
            ->orWhere('approved_status', 1)
            ->orWhere('reneval_status', 1)
            ->orWhere('terminated_status', 1)
        ->groupEnd()
        ->get()
        ->getResultArray();
}
// Replace with your actual table name
    

    public function getAllContractors()
    {
        return $this->findAll();
    }

    public function getApprovedContractors()
    {
        return $this->where('contractor_status', 1)->findAll();
    }

    public function getActiveContractors()
    {
        return $this->where('approved_status', 1)->findAll();
    }

    public function getTerminatedContractors()
    {
        return $this->where('terminated_status', 1)->findAll();
    }

    public function getActiveCount()
    {
        return $this->where('approved_status', 1)->countAllResults();
    }

    public function getAwaitingApprovalCount()
    {
        return $this->where('approved_status', 0)->countAllResults();
    }

    public function getTerminatedCount()
    {
        return $this->where('terminated_status', 1)->countAllResults();
    }
 
}