<?php 
namespace App\Models;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
 
class TenderInitiationModel extends Model
{
    protected $table = 'tender_initiation';
    protected $primaryKey = 'tender_initiation_id'; 
    protected $useAutoIncrement = true; 
    protected $insertID = 0; 
    protected $returnType = 'array'; 
    protected $useSoftDeletes = false; 
    protected $protectFields = true; 
    protected $allowedFields = [
        'tender_name',
        'tender_desciption',
        'department_id',
        'tender_govt_id',
        'tender_ref_number',
        'tender_id',
        'tender_slug',
        'tender_title',
        'tender_document_cost',
        'tender_emd',
        'tender_announcement_date',
        'tender_publication_date_on_portal',
'tender_go_number',
'tender_go_amount',
'tender_pre_bid_meeting_invite_link',
'tender_go_document',
'tender_go_date',
'tender_division',
'tender_district',
'tender_worktype',
'work_type_main_cat_id',
'work_type_sub_cat_id',
'tender_boq_amount',
'tender_bid_type',
'tender_available_from_date',
'tender_available_to_date',
'tender_last_date_submission',
'tender_financial_bid_opening_date',
'tender_financial_bid_end_date',
'tender_pre_bid_meeting_date',
'tender_opening_date',
'tender_contact_name',
'tender_contact_designation',
'tender_contact_mobile',
'tender_contact_address',
'tender_contact_email',
'tender_boq_document',
'tender_document',
'tender_rfp_document',
'tender_paper_ad_document',
'tender_misc_document',
'tender_conditions_document',
'SchemeName',
'Workserialno',
'work_Service_type',
'work_type_cat',
'Strength',
'Count',
'occtype',
'gopackageNo',
'extension_date'
];
 
}