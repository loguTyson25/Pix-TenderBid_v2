<?php 
namespace App\Models;
use CodeIgniter\Model;
use CodeIgniter\Database\ConnectionInterface;

class GoPackageWorkModel extends Model {
    
	protected $table            = 'goverment_order_package_works';
    protected $primaryKey       = 'id';
    protected $useSoftDeletes   = true;
    protected $deletedField     = 'deleted_at';
    
    protected $allowedFields    = [
        'govt_order_id',
        'package',
        'work',
        'division',
        'statics',
        'status',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    // Enable automatic timestamps
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
	
}