<?php 
namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\ConnectionInterface;

class ReportsModel extends Model {
	
  
	
	public function __construct() {
	$db = \Config\Database::connect();
	}

	function fetchData($tbl="",$conditions=array(),$group=array(),$sort=array(),$limit1=array()) {
	    /*
	    $this->db->select('*');
$this->db->from('TableA AS A');// I use aliasing make joins easier
$this->db->join('TableC AS C', 'A.ID = C.TableAId', 'INNER');
$this->db->join('TableB AS B', 'B.ID = C.TableBId', 'INNER');

$this->db->group_by('nom_dept'); 
	    */
	     $db = \Config\Database::connect();
	 $builder = $db->table($tbl);
	 if($conditions){
	 $builder->where($conditions);
	 //$builder->where('created_by', 1);
	 }
	  if($sort){
	     $builder->orderBy($sort[0],$sort[1]); 
	 }
	 if($group){
	     $builder->groupBy($group[0]); 
	 }
	 if($limit1){
	     $builder->limit($limit1[0]);
	 }
	 
        $query   = $builder->get();   
       // echo $db->getLastQuery();
        if($query){
            $returnData['rowCount'] = $query->getNumRows();
            $returnData['results'] = $query->getResult();
        return $returnData;
        

        }else{
        return "";    
        }
	}
	
	
 
	
	function contractorsList() {
	     $db = \Config\Database::connect();
	   
		return $db->query("select * from govt_orders")->getResult();
                         
	}
	
	function scheme() {
	     $db = \Config\Database::connect();
	   
		return $db->query("select * from scheme")->getResult();
                         
	}
	
}