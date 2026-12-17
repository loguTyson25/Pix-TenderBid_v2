<?php 
namespace App\Models;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;


class ContractorHistoryModel extends Model
{
    protected $table      = 'contractor_history';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'contractor_id', 'valid_to', 'approval_reason', 
        'approved_at', 'approved_by', 'approved_by_name', 
        'ip_address','statusname'
    ];
    protected $useTimestamps = false;
}

 
