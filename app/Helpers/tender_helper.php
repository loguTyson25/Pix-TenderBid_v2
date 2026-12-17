<?php 
function generateWO($tenderId=""){
    if(!empty($tenderId)){
        $t = getTenderDetails($tenderId);
        if($t){
           $division = getDivisionName($t->tender_division);
           $district = getDistrictName($t->tender_district);

           $div3 = strtoupper(substr($division,0,3));
            $dis3 = strtoupper(substr($district,0,3));
            $str = 'W-ID/'.$div3.'/'.$dis3.'/'.date('MM').'/'.date('yy').'/'.rand(11111,99999);
            return strtoupper($str);
        }else{
            return "";
        }
    }else{
        return "";
    }
}

function getDivisionName($divid=""){
    if(!empty($divid)){
    $db = db_connect();
    if(!empty($divid)){
    return $db->query('select * from divisions where division_id='.$divid)->getRow()->division_name;
    }else{
 return "";
    }
}else{
    return "";
}
}

function getDistrictName($id){
    $db = db_connect();  
    if(!empty($id)){
   return $db->query('select * from districts where district_id='.$id)->getRow()->district_name;
    }else{
 return "";
    }
}


function formatBOQ($number=""){
    if ($number === "" || $number === null) {
        return "";
    }
    $num = (float)$number;
    if ($num == 0) {
        return "0.00";
    }
    $isNegative = $num < 0;
    $absNum = abs($num);

    $parts = explode('.', sprintf("%.2f", $absNum));
    $intPart = $parts[0];
    $decPart = $parts[1] ?? '00';

    $len = strlen($intPart);
    if ($len <= 3) {
        $formattedInt = $intPart;
    } else {
        $last3 = substr($intPart, -3);
        $rest = substr($intPart, 0, $len - 3);
        $formattedRest = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest);
        $formattedInt = $formattedRest . ',' . $last3;
    }

    $res = ($isNegative ? '-' : '') . $formattedInt;
    if ($decPart !== '00') {
        $res .= '.' . $decPart;
    }
    return $res;
}
     function encrypt_decrypt($action, $string){
		$output = false;$action=strtoupper($action);
		$encrypt_method = "AES-256-CBC";
		[$secret_key, $secret_iv] = aesSecrets();
		/* iv: see aesSecrets() */
		$key = hash('sha256', $secret_key);
		// iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
		$iv = substr(hash('sha256', $secret_iv),0,16);
		if($action=='ENCRYPT'){
			$output = openssl_encrypt($string, $encrypt_method, $key,0, $iv);
			$output = strrev(base64_encode($output));
		}
		elseif($action=='DECRYPT'){
			$output = openssl_decrypt(base64_decode(strrev($string)), $encrypt_method, $key,0,$iv);
		}
		return $output;
	}   
function getIndianCurrency($number)
{
    // echo $number;
    $checknumber = is_numeric($number);
    // echo $checknumber;
    if($checknumber == ""){
        // $number = $this->encrypt_decrypt('DECRYPT',$number);
        $action='DECRYPT';
        	$output = false;$action=strtoupper($action);
		$encrypt_method = "AES-256-CBC";
		[$secret_key, $secret_iv] = aesSecrets();
		/* iv: see aesSecrets() */
		$key = hash('sha256', $secret_key);
		// iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
		$iv = substr(hash('sha256', $secret_iv),0,16);
			$number = openssl_decrypt(base64_decode(strrev($number)), $encrypt_method, $key,0,$iv);
        if($number>0){
        $decimal = round($number - ($no = floor($number)), 2) * 100;
        $hundred = null;
        $digits_length = strlen($no);
        $i = 0;
        $str = array();
        $words = array(0 => '', 1 => 'one', 2 => 'two',
            3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
            7 => 'seven', 8 => 'eight', 9 => 'nine',
            10 => 'ten', 11 => 'eleven', 12 => 'twelve',
            13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
            16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
            19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
            40 => 'forty', 50 => 'fifty', 60 => 'sixty',
            70 => 'seventy', 80 => 'eighty', 90 => 'ninety');
        $digits = array('', 'hundred','thousand','lakh', 'crore');
        while( $i < $digits_length ) {
            $divider = ($i == 2) ? 10 : 100;
            $number = floor($no % $divider);
            $no = floor($no / $divider);
            $i += $divider == 10 ? 1 : 2;
            if ($number) {
                $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
            } else $str[] = null;
        }
        $Rupees = implode('', array_reverse($str));
        $paise = ($decimal > 0) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
        return ($Rupees ? ucwords($Rupees) . 'Rupees ' : '') . $paise;
        }else{
        return "";
    }
    }else{
         if($number>0){
        $decimal = round($number - ($no = floor($number)), 2) * 100;
        $hundred = null;
        $digits_length = strlen($no);
        $i = 0;
        $str = array();
        $words = array(0 => '', 1 => 'one', 2 => 'two',
            3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
            7 => 'seven', 8 => 'eight', 9 => 'nine',
            10 => 'ten', 11 => 'eleven', 12 => 'twelve',
            13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
            16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
            19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
            40 => 'forty', 50 => 'fifty', 60 => 'sixty',
            70 => 'seventy', 80 => 'eighty', 90 => 'ninety');
        $digits = array('', 'hundred','thousand','lakh', 'crore');
        while( $i < $digits_length ) {
            $divider = ($i == 2) ? 10 : 100;
            $number = floor($no % $divider);
            $no = floor($no / $divider);
            $i += $divider == 10 ? 1 : 2;
            if ($number) {
                $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
            } else $str[] = null;
        }
        $Rupees = implode('', array_reverse($str));
        $paise = ($decimal > 0) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
        return ($Rupees ? ucwords($Rupees) . 'Rupees ' : '') . $paise;
        }else{
        return "";
    }
    }
      
   
}
function getIndianCurrencyold(float $number)
{
   if($number>0){
    $decimal = round($number - ($no = floor($number)), 2) * 100;
    $hundred = null;
    $digits_length = strlen($no);
    $i = 0;
    $str = array();
    $words = array(0 => '', 1 => 'one', 2 => 'two',
        3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
        7 => 'seven', 8 => 'eight', 9 => 'nine',
        10 => 'ten', 11 => 'eleven', 12 => 'twelve',
        13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
        16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
        19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
        40 => 'forty', 50 => 'fifty', 60 => 'sixty',
        70 => 'seventy', 80 => 'eighty', 90 => 'ninety');
    $digits = array('', 'hundred','thousand','lakh', 'crore');
    while( $i < $digits_length ) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
        } else $str[] = null;
    }
    $Rupees = implode('', array_reverse($str));
    $paise = ($decimal > 0) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
    return ($Rupees ? ucwords($Rupees) . 'Rupees ' : '') . $paise;
}else{
    return "";
}
}


/* contractor details - tables used *** contractors,contractor_category,contractor_class,divisions,districts,community,caste */
// function getActiveContractor(){
//         $db = db_connect();
//     $contractor =  $db->query("select contractor_email from contractors where contractor_status=1")->getResult();
//     if($contractor){
//       return $contractor; 
//     }else{
//         return "";
//     }
// }
function getContractorDetails($id){
        $db = db_connect();
         if(!empty($id)){
         $contractor =  $db->query("select a.*,
        b.category_name,c.class_name,d.division_name,e.district_name,f.community_name,g.caste_name,h.gender
        from contractors a 
        left join contractor_category b on a.contractor_category = b.category_id
        left join contractor_class c on a.contractor_class = c.class_id
        left join divisions d on a.contractor_division = d.division_id
        left join districts e on a.contractor_district = e.district_id
        left join community f on a.contractor_community	 = f.community_id
        left join caste g on a.contractor_caste = g.caste_id
         left join gender h on a.contractor_gender = h.gender_id
        where contractor_id =".$id)->getResult();
        if($contractor)
        return $contractor[0];
        else{
            return "";
        }
        }else{
            
            return "";
        }
          
}


function getContractorDetailsArray($id){
        $db = db_connect();
         if(!empty($id)){
         $contractor =  $db->query("select a.*,
        b.category_name,c.class_name,d.division_name,e.district_name,f.community_name,g.caste_name ,h.gender
        from contractors a 
        left join contractor_category b on a.contractor_category = b.category_id
        left join contractor_class c on a.contractor_class = c.class_id
        left join divisions d on a.contractor_division = d.division_id
        left join districts e on a.contractor_district = e.district_id
        left join community f on a.contractor_community	 = f.community_id
        left join caste g on a.contractor_caste = g.caste_id
         left join gender h on a.contractor_gender = h.gender_id
        where contractor_id =".$id)->getResultArray();
        if($contractor)
        return $contractor[0];
        else{
            return "";
        }
        }else{
            
            return "";
        }
          
}
// function getSWT($swtid=""){
   
//     $db = db_connect();
   
//     if(!empty($swtid > 0)){
//     $swtid =  $db->query("Select * from work_type where work_type_id =".$swtid)->getResult();
//      if($swtid){
//   return $swtid[0]->work_type_sub_code;
//      }else{
//       return "$swtid"; 
//   }
   
//   }else{
       
//       return "";
//   }

// }

// function getSWT($swtid = "", $swtmid = "")
// {
//     $db = db_connect();

//     if (!empty($swtid)) {
//         // If it's numeric, do the query
//         if (is_numeric($swtid)) {
//             try {
//                 $query = $db->query("SELECT * FROM work_type WHERE work_type_id = " . intval($swtid));
//                 $result = $query->getResult();

//                 if ($result) {
//                     return $result['']->work_type_sub_code;
//                 } else {
//                     return '';
//                 }
//             } catch (\Exception $e) {
//                 log_message('error', 'Error in getSWT: ' . $e->getMessage());
//                 return '';
//             }
//         } else {
//             // It’s a custom value from "Others"
//             return $swtid;
//         }
//     }

//     return '';
// }

function getSWT($swtid = "", $swtmid = "")
{
    $db = db_connect();

    if (!empty($swtid)) {
        // If it's numeric (existing work_type ID), fetch sub code
        if (is_numeric($swtid)) {
            try {
                $query = $db->query("SELECT * FROM work_type WHERE work_type_id = " . intval($swtid));
                $result = $query->getRow();

                if ($result) {
                    return [
                        'sub_code' => $result->work_type_sub_code,
                        'id' => $result->work_type_id
                    ];
                } else {
                    return ['sub_code' => '', 'id' => 0];
                }
            } catch (\Exception $e) {
                log_message('error', 'Error in getSWT (fetch): ' . $e->getMessage());
                return ['sub_code' => '', 'id' => 0];
            }
        } else {
            // It’s a custom value from "Others"
            try {
                $builder = $db->table('work_type');

                $data = [
                    'work_type_main_id' => intval($swtmid),
                    'work_type_main' => 'Others',
                    'work_type_sub' => $swtid,
                    'work_type_sub_code' => strtoupper(preg_replace('/\s+/', '', substr($swtid, 0, 10))), // ex: "CustomSub"
                    // 'created_by' => session()->get('user_id'), // optional
                    // 'created_date' => date('Y-m-d H:i:s')
                ];

                $builder->insert($data);
                $newId = $db->insertID();

                return [
                    'sub_code' => $data['work_type_sub_code'],
                    'id' => $newId
                ];
            } catch (\Exception $e) {
                log_message('error', 'Error in getSWT (insert): ' . $e->getMessage());
                return ['sub_code' => '', 'id' => 0];
            }
        }
    }

    return ['sub_code' => '', 'id' => 0];
}


// function getTenderDetails($id){
//         $db = db_connect();
//          if(!empty($id)){
//          $tender =  $db->query("select a.*,COALESCE(s.Sname, 'No Scheme Assigned') AS SchemeName,b.govt_order_id,b.govt_order_name,b.go_number,b.go_amount,b.go_date,c.division_id,c.division_name,d.district_id,d.district_name,e.work_type_id,e.work_type_main,e.work_type_sub,f.bid_type
//          FROM tender_initiation a 
//          join govt_orders b on a.tender_govt_id = b.govt_order_id 
//          join divisions c on a.tender_division = c.division_id 
//          join districts d on a.tender_district = d.district_id 
//          join work_type e on a.work_type_sub_cat_id = e.work_type_id
//          join bid_type f on a.tender_bid_type = f.bid_type_id
//          LEFT JOIN scheme s ON a.SchemeName = s.Sid
//          where a.tender_initiation_id =".$id)->getResult();
//           if($tender)
//         return $tender[0];
//         else{
//             return "";
//         }
        
//         }else{
            
//             return "";
//         }
            
// }

function getTenderDetails($id) {
    $db = db_connect();

    // Validate ID
    if (!empty($id) && is_numeric($id)) {
        $sql = "SELECT a.*,
                       COALESCE(s.Sname, 'No Scheme Assigned') AS SchemeName,
                       b.govt_order_id, b.govt_order_name, b.go_number, b.go_amount, b.go_date,
                       c.division_id, c.division_name,
                       d.district_id, d.district_name,
                       e.work_type_id, e.work_type_main, e.work_type_sub,
                       f.bid_type
                FROM tender_initiation a
                JOIN govt_orders b ON a.tender_govt_id = b.govt_order_id
                JOIN divisions c ON a.tender_division = c.division_id
                JOIN districts d ON a.tender_district = d.district_id
                JOIN work_type e ON a.work_type_sub_cat_id = e.work_type_id
                JOIN bid_type f ON a.tender_bid_type = f.bid_type_id
                LEFT JOIN scheme s ON a.SchemeName = s.Sid
                WHERE a.tender_initiation_id = ?";

        $query = $db->query($sql, [$id]);
        return $query->getRow(); // returns null if not found
    }

    return null;
}

// function getTenderDetailsArray($id){
//         $db = db_connect();
//          if(!empty($id)){
//          $tender =  $db->query("select a.*,b.govt_order_id,b.govt_order_name,b.go_number,b.go_amount,b.go_date,c.division_id,c.division_name,d.district_id,d.district_name,e.work_type_id,e.work_type_main,e.work_type_sub,f.bid_type,b.go_package_number
//          FROM tender_initiation a 
//          join govt_orders b on a.tender_govt_id = b.govt_order_id 
//          join divisions c on a.tender_division = c.division_id 
//          join districts d on a.tender_district = d.district_id 
//          join work_type e on a.work_type_sub_cat_id = e.work_type_id
//          join bid_type f on a.tender_bid_type = f.bid_type_id
//          where a.tender_initiation_id =".$id)->getResultArray();
//           if($tender)
//         return $tender[0];
//         else{
//             return "";
//         }
        
//         }else{
            
//             return "";
//         }
          
// }
function getTenderDetailsArray($id) {
    $db = db_connect();

    if (!empty($id) && is_numeric($id)) {
        $sql = "
            SELECT 
                a.*, 
                b.govt_order_id, b.govt_order_name, b.go_number, b.go_amount, b.go_date, b.go_package_number,
                c.division_id, c.division_name, 
                d.district_id, d.district_name,
                e.work_type_id, e.work_type_main, e.work_type_sub,
                f.bid_type
            FROM tender_initiation a
            LEFT JOIN govt_orders b ON a.tender_govt_id = b.govt_order_id
            LEFT JOIN divisions c ON a.tender_division = c.division_id
            LEFT JOIN districts d ON a.tender_district = d.district_id
            LEFT JOIN work_type e ON a.work_type_sub_cat_id = e.work_type_id
            LEFT JOIN bid_type f ON a.tender_bid_type = f.bid_type_id
            WHERE a.tender_initiation_id =  ?
        ";

        $result = $db->query($sql, [$id])->getResultArray();

        // Debug line (optional)
        // pr($result);

        if (!empty($result)) {
            return $result[0]; // Return only the first row
        }
    }

    return null; // Return null if ID is invalid or no result
}

function getTenderDetailsforReport($id){
        $db = db_connect();
         if(!empty($id)){
         $tender =  $db->query("select a.*,b.govt_order_name,b.go_number,b.go_amount,b.go_date,c.division_id,c.division_name,d.district_id,d.district_name,e.work_type_id,e.work_type_main,e.work_type_sub,f.bid_type,g.department_name
         FROM tender_initiation a 
         join govt_orders b on a.tender_govt_id = b.govt_order_id 
         join divisions c on a.tender_division = c.division_id 
         join districts d on a.tender_district = d.district_id 
         join work_type e on a.work_type_sub_cat_id = e.work_type_id
         join bid_type f on a.tender_bid_type = f.bid_type_id
         join departments g on b.department_id = g.department_id
         where a.tender_initiation_id =".$id)->getResult();
          if($tender)
        return $tender[0];
        else{
            return "";
        }
        
        }else{
            
            return "";
        }
          
}

function getTendetInitiationDocs($tenderId=""){
     $db = db_connect();
       if(!empty($tenderId)){
           //echo "select * from tender_documents where reference_type = 'tender_initiation' AND tender_id=".$tenderId;
         $docs1 =  $db->query("select * from tender_documents where reference_type = 'tender_initiation' AND tender_id=".$tenderId)->getResult();
         if($docs1){
        return $docs1;
        }else{
            return "";
        }
        
         }else{
            return ""; 
         }
}
function docAvailable($docid="",$document_type=""){
    $db = db_connect();
     if(!empty($docid) && !empty($document_type)){
        /* echo "select * 
         from tender_documents 
         where reference_type = 'tender_initiation' 
         AND document_id = ".$docid."
         AND document_type = ".$document_type;*/
        
         $docs =  $db->query('select * 
         from tender_documents 
         where reference_type = "tender_initiation" 
         AND document_id = '.$docid.'
         AND document_type = "'.$document_type.'"')->getNumRows();
         if($docs){
             return 'Yes';
         }else{
            return 'No'; 
         }
     }else{
         return "No";
     }
     
}
function exeQ($q="",$output=""){
    $db = db_connect();
    if($q){
        $res = $db->query($q)->getNumRows();
        if($res){
            if($output=='array'){
           $res1 =  $db->query($q)->getResultArray();
            }else{
             $res1 =  $db->query($q)->getResult();    
            }
            return $res1;
        }
    
    }else{
        return "";
    }
}

function exeQcnt($q=""){
    $db = db_connect();
    if($q){
        $res = $db->query($q)->getNumRows();
        if($res){
             
            return abs($res);
        }else{
            return abs(0);
        }
    
    }else{
        return abs(0);
    }
}

 function isContractsAvailableForTender($tenderId){ // validate contractorss before publish
       $db = db_connect();
       $contractorDetails = [];
       $contractorCount = 0;
      
      if($tenderId){
        $tenderDetails =  $db->query('select * from tender_initiation where tender_initiation_id ='.$tenderId)->getResult();
           $tenderDetails = $tenderDetails[0];
          $boqmount = $tenderDetails->tender_boq_amount;
          $bidType = $tenderDetails->tender_bid_type;
         
          
          $division = $tenderDetails->tender_division;
          $district = $tenderDetails->tender_district;
          /*    1.div distr
      2 bid type < 2c 
       3 match boq amount - category , class 
       
        CATEGORY (A) - CLASS 1    * > 2C
        CATEGORY (B) - CLASS 2,3  * > 75L AND < 2C
        CATEGORY (C) - CLASS 4,5  * < 75L
       
       */
           if($boqmount <= 5000000){
          // class - 5,4,3,2,1  within division/district
             $contractorDetails = $db->query('select * from contractors where contractor_division ='.$division. ' AND (contractor_class = 6 OR contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3 OR contractor_class = 4 OR contractor_class = 5 ) and contractor_status=1  and approved_status=2')->getResult();
      }
      if($boqmount > 5000000 && $boqmount <=20000000 ){
        // class 4,3,2,1 within division/district
              $contractorDetails = $db->query('select * from contractors where contractor_division ='.$division. ' AND (contractor_class = 6 OR contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3 OR contractor_class = 4 ) and contractor_status=1  and approved_status=2')->getResult();
      }  
      
      
       if($boqmount > 20000000 && $boqmount <= 50000000){
        // class 3,2,1 within division/district
            //LOGU 17-10-2024   $contractorDetails = $db->query('select * from contractors where contractor_division ='.$division. ' AND (contractor_class = 6 OR contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3)')->getResult();
            $contractorDetails = $db->query('select * from contractors where  (contractor_class = 6 OR contractor_class = 1 OR contractor_class = 2 OR contractor_class = 3)  and contractor_status=1  and approved_status=2')->getResult();

           
       }  
      
      
       if($boqmount > 50000000 && $boqmount <= 100000000){
            // class 2,1 within division/district
              //LOGU 17-10-2024  $contractorDetails = $db->query('select * from contractors where contractor_division ='.$division. ' AND (contractor_class = 6 OR contractor_class = 1 OR contractor_class = 2)')->getResult();
                $contractorDetails = $db->query('select * from contractors where (contractor_class = 6 OR contractor_class = 1 OR contractor_class = 2 ) and contractor_status=1  and approved_status=2')->getResult();
           
       } 
      
       if($boqmount > 100000000){
           
           if($boqmount > 100000000 && $boqmount < 250000000){
            // class 1 within division/district
            //LOGU 17-10-2024  $contractorDetails = $db->query('select * from contractors where contractor_division ='.$division. ' AND contractor_class = 6 OR contractor_class = 1')->getResult();
                        $contractorDetails = $db->query('select * from contractors where  contractor_class = 6 OR contractor_class = 1 and contractor_status=1  and approved_status=2')->getResult();
           }else{ // above 2 crore 
             // global for class 1   
             $contractorDetails = $db->query('select * from contractors where contractor_class = 6 and contractor_status=1  and approved_status=2')->getResult();   
           }
        } 
        
     
       if($contractorDetails){
             foreach($contractorDetails as $conDetails){
           $contractorCount++;
                   
            }
             
        } 
       } 
       if(count($contractorDetails)>0){
           $contract['rows'] = count($contractorDetails);
            $contract['results'] = $contractorDetails;
           return $contract;
       }else{
           $contract['rows'] = 0;
            $contract['results'] = "";
           return $contract;
       }
}

function getTadhoDocument($filename="",$path=""){
    if(file_exists($path.'/'.$filename)){
        $doc = explode("/",$path);
        if($doc[1] == "otherTender"){
            $doc[1]="Tenderdocumentsandplans";
        }
    echo '<a target=_blank href='.base_url().'/'.$path.'/'.$filename.'><i class="fa fa-file" style="font-size:15px;color:blue"></i>&nbsp'.ucfirst($doc[1]).'</a>';
    }else{
        return '';
    }
}

function getContractorsAttachment($tenderid="",$contractorid="",$doc=""){
     $db = db_connect();
     $dtype = "";
    if(!empty($tenderid) && !empty($contractorid) && !empty($doc)){
        if($doc==1){
            $dtype = 'liveCertificate';
        }
        if($doc==2){
            $dtype = 'workExp';
        }
        if($doc==3){
            $dtype = 'annualTurnover';
        }
        if($doc==4){
            $dtype = 'emd';
        }
        if($doc==5){
            $dtype = 'shareCapital';
        }
        if($doc==6){
            $dtype = 'contractHistory';
        }
        if($doc==7){
            $dtype = 'manPower';
        }
        if($doc==8){
            $dtype = 'contractorsBOQDocument';
        }
        if($doc==9){
            $dtype = 'ContractorOtherDocuments';
        }
      //  echo "select * from tender_documents where tender_id=".$tenderid." AND created_by =".$contractorid." AND reference_type = 'contractor_submission' AND document_type = '".$dtype."'";
        $doc1 = $db->query("select * from tender_documents where tender_id=".$tenderid." AND created_by =".$contractorid." AND reference_type = 'contractor_submission' AND document_type = '".$dtype."'")->getResult();
        if($doc1){
        $link = $doc1[0];
        return '<a target=_blank href='.base_url().'/'.$link->path.'/'.$link->document_name.'><i class="fa fa-file" aria-hidden="true"></i></a>';
        }else{
            return "NA";
        }
    }else{
        return "NA";
    }
    
}


function getGOAttachment($goID="",$departmentId="",$doc=""){
    $db = db_connect();
    $dtype = "";
   if(!empty($goID) && !empty($departmentId) && !empty($doc)){
       if($doc==1){
           $dtype = 'boq';
       }
       if($doc==2){
           $dtype = 'tender';
       }
       if($doc==3){
           $dtype = 'drawings';
       }
       if($doc==4){
           $dtype = 'conditions';
       }
        if($doc==5){
           $dtype = 'paperAd';
       }
       
       
       $doc1 = $db->query("select * from tender_documents where govt_order_id=".$goID." AND department_id =".$departmentId." AND reference_type = 'createGO' AND document_type = '".$dtype."'")->getResult();
       if($doc1){
       $link = $doc1[0];
       return '<a target=_blank href='.base_url().'/'.$link->path.'/'.$link->document_name.'><i class="fa fa-file" aria-hidden="true"></i></a>';
       }else{
           return "No Attachment";
       }
   }else{
    return "No Attachment";
   }
   
}


function populateDropdown($tbl="",$oval="",$display="",$grpby="",$required="",$get1=""){
    
      $db = db_connect();
      $str = "";
      if($grpby){
      $dd = $db->query("select * from ".$tbl." group by ".$grpby)->getResult();
      }else{
       $dd = $db->query("select * from ".$tbl)->getResult();   
      }
      if($dd){
      $str.= '<select '.$required.' name='.$tbl.' id='.$tbl.' class="form-control ajaxContractorChart">';
       $str.= '<option value="">--Select---</option>';
       foreach($dd as $d){
        if(!empty($get1)){
        if($get1==$d->$oval) {$std1 = 'selected';
        
        }
    }
    
      $str.= '<option  value='.$d->$oval.'>'.$d->$display.'</option>';
       }
       $str.= '</select>';  
       
      }else{
      $str = "";
      }
      return $str;
      
}


function populateDropdownAnalytics($tbl="",$oval="",$display="",$grpby="",$required="",$get1=""){
    
    $db = db_connect();
    $str = "";
    if($grpby){
    $dd = $db->query("select * from ".$tbl." group by ".$grpby)->getResult();
    }else{
     $dd = $db->query("select * from ".$tbl)->getResult();   
    }
    if($dd){
    $str.= '<select '.$required.' name='.$tbl.' id='.$tbl.' class="form-control ajaxContractorChart">';
     $str.= '<option value="">--Select---</option>';
     foreach($dd as $d){
      $std1 = '';
      if(!empty($get1) && $get1 == $d->$oval){
          $std1 = 'selected';
      }
      $str.= '<option '.$std1.' value='.$d->$oval.'>'.$d->$display.'</option>';
     }
     $str.= '</select>';  
     
    }else{
    $str = "";
    }
    return $str;
    
}



function isAdmin(){
    $session = session();
    $sess = $session->get();
    if(!empty($sess['login_type']) && in_array($sess['login_type'], [1, 2, 3])){
        return 1;
    }else{
        return 0;
    }
}

function sendSMS1($DLTTemplateId,$smstext,$mobilenumbers){

    if(!empty($DLTTemplateId) && !empty($smstext) && !empty($mobilenumbers)){
    $requestParams = array(
        'apiKey' => 'pLhFKXebykSlzxpYqQQGfQ',
        'user' => 'TAHDCO',
        'password'=>'T@hdc0',
        'senderid'=>'TAHDCO',
        'channel'=>'Trans',
        'DCS'=>0,'flashsms'=>0,
        'number'=>$mobilenumbers,
        'text'=> $smstext,
        'route'=>4,
        'peid'=> '1101634270000046830',
        'DLTTemplateId'=> $DLTTemplateId);
  
        $apiURL = "http://panel.smsmessenger.in/api/mt/SendSMS?"; 
        foreach($requestParams as $key => $val){ 
            $apiURL .= $key.'='.urlencode($val).'&'; 
        } 
        $apiURL = rtrim($apiURL, "&"); 
      //  echo $apiURL;
        // Send the GET request with cURL 
       $ch = curl_init(); 
        curl_setopt($ch, CURLOPT_URL, $apiURL); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
        $response = curl_exec($ch); 
      //  pr($response);
        curl_close($ch);
    }else{
        return "not_sent";
    }
}

function populateDropdownwt($tbl="",$oval="",$display="",$grpby="",$required="",$get2=""){
    
      $db = db_connect();
      $str = "";
      if($grpby){
      $dd = $db->query("SELECT DISTINCT work_type_main_id,work_type_main from work_type")->getResult();
      }else{
       $dd = $db->query("SELECT DISTINCT work_type_main_id,work_type_main from work_type")->getResult(); 
      }
      if($dd){
      $str.= '<select '.$required.' name='.$tbl.' id='.$tbl.' class="form-control ajaxContractorChart">';
       $str.= '<option value="">--Select---</option>';
       foreach($dd as $d){
        if(!empty($get2)){
            if($get2==$d->work_type_main_id) {$std2 = 'selected';
          //  echo $get2;
            }
        }
         
      $str.= '<option  value='.$d->$oval.'>'.$d->$display.'</option>';
       }
       $str.= '</select>';  
       
      }else{
      $str = "";
      }
      return $str;
      
}



function populateDropdownusers($tbl="",$oval="",$display=""){
    
      $db = db_connect();
      $str = "";
      
       $dd = $db->query("select * from ".$tbl." where display = 1 ")->getResult();   
      
      if($dd){
      $str.= '<select required name='.$tbl.' id='.$tbl.' class="form-control ajaxContractorChart">';
       $str.= '<option value="">--Select---</option>';
       foreach($dd as $d){
      $str.= '<option  value='.$d->$oval.'>'.$d->$display.'</option>';
       }
       $str.= '</select>';  
       
      }else{
      $str = "";
      }
      return $str;
      
}

function populateDropdownworktype($tbl="",$oval="",$display="",$grpby="",$get1=""){
    
      $db = db_connect();
      $str = "";
      if($grpby){
      $dd = $db->query("select * from ".$tbl." group by ".$grpby)->getResult();
      }else{
       $dd = $db->query("select * from ".$tbl)->getResult();   
      }
      if($dd){
      $str.= '<select name=work_type_sub id=work_type_sub class="form-control ajaxContractorChart">';
       $str.= '<option value="">--Select---</option>';
       foreach($dd as $d){
        if(!empty($get1)){
            if($get1==$d->$oval) {$std1 = 'selected';
            
            }
        }
      $str.= '<option  value='.$d->$oval.'>'.$d->$display.'</option>';
       }
       $str.= '</select>';  
       
      }else{
      $str = "";
      }
      return $str;
      
}

function getDepartmentNamebyid($deptid=""){
     if($deptid){
      $db = db_connect();
      $str = "";
      $dd = $db->query("select department_name from departments where department_id = ".$deptid)->getResult();
      if($dd){
     $str =  $dd[0]->department_name;
       
      }else{
      $str = "";
      }
      return $str;
    }else{
        return "";
    }
      
}

function getworkTypebyid($wtid=""){
    if($wtid){
      $db = db_connect();
      $str = "";
      $dd = $db->query("select work_type_main from work_type where work_type_main_id = ".$wtid)->getResult();
      if($dd){
     $str =  $dd[0]->work_type_main;
       
      }else{
      $str = "";
      }
      return $str;
    }else{
        return "";
    }
      
}
function getsubworkTypebyid($wtid=""){
    if($wtid){
      $db = db_connect();
      $str = "";
      $dd = $db->query("select work_type_sub from work_type where work_type_id = ".$wtid)->getResult();
      if($dd){
     $str =  $dd[0]->work_type_sub;
       
      }else{
      $str = "";
      }
      return $str;
    }else{
        return "";
    }
      
}
function getTenderAttachmentforEdit($tenderid="",$refType="",$docType=""){
    $db = db_connect();
    if(isset($tenderid) && isset($refType) && isset($docType)){
        echo "SELECT * FROM tender_documents WHERE tender_id = ".$tenderid." and reference_type = '".$refType."' and document_type = '".$docType."'";
   $isdoc =  $db->query("SELECT * FROM tender_documents WHERE tender_id = ".$tenderid." and reference_type = '".$refType."' and document_type = '".$docType."'")->getResult();
   if($isdoc){
       return $isdoc[0];
   }else{
       return "";
   }
    
    }else{
        return "";
    }
}

function random_strings($length_of_string) {
     
    // md5 the timestamps and returns substring
    // of specified length
    return substr(md5(time()), 0, $length_of_string);
}
  
 function no_to_words($no)
{
    if($no == 0) {
        return ' ';

    }else {
        $n =  strlen($no); // 7
        switch ($n) {
            case 3:
                $val = $no/100;
                $val = round($val, 2);
                $finalval =  $val ." hundred";
                break;
            case 4:
                $val = $no/1000;
                $val = round($val, 2);
                $finalval =  $val ." thousand";
                break;
            case 5:
                $val = $no/1000;
                $val = round($val, 2);
                $finalval =  $val ." thousand";
                break;
            case 6:
                $val = $no/100000;
                $val = round($val, 2);
                $finalval =  $val ." lakh";
                break;
            case 7:
                $val = $no/100000;
                $val = round($val, 2);
                $finalval =  $val ." lakh";
                break;
            case 8:
                $val = $no/10000000;
                $val = round($val, 2);
                $finalval =  $val ." crore";
                break;
            case 9:
                $val = $no/10000000;
                $val = round($val, 2);
                $finalval =  $val ." crore";
                break;

            default:
                echo "";
        }
        return $finalval;

    }
}

function getdivisionalAccessEmailByTender($tenderId=0){
    $db = db_connect();
    if($tenderId){
        
      $divid = $db->query("select tender_division from tender_initiation where tender_initiation_id =".$tenderId)->getResult();
      if($divid){
      $divid = $divid[0];
     /* echo "select * from users 
      where divisionAccess LIKE '%".$divid->tender_division."%'
      AND usertype IN(1,2,3)"; */
      $userIds = $db->query("select useremail from users 
      where divisionAccess LIKE '%".$divid->tender_division."%'
      AND usertype IN(1,2,3,4)")->getResult();
      if($userIds){
          $em = "";
          foreach($userIds as $uid){
            $em .= $uid->useremail.',';
          }
          return rtrim($em,",");
      }else{
          return "";
      }
      
      }else{
          
          return "";
      }
          
          
      }else{ return "";}
    
    
}
function showOpeningDate($tid){
    if($tid !=""){
$db = db_connect();
$tenderDetails =  $db->query("select * from tender_initiation where tender_initiation_id =".$tid);
$ti = $tenderDetails->getFirstRow(); // which will give you an object
    if($ti){
      if($ti->tender_bid_type==1){
        $dt = $ti->tender_opening_date;
            
        }else{
         $dt = $ti->tender_financial_bid_opening_date;    
        }
        
        $fod = date('d F Y',strtotime($dt));
        return $fod;
    }else{
        return "";
    }
    }else{
        return "";
    }
}
function sendsms($url) {
	
	
 
 $client = \Config\Services::curlrequest();
       
      
       $response = $client->get($url,['debug' => true]);
 
pr($response);
	
	
}
function checkEMDPaymentStatus($tenderID,$contractorid){
    $db = db_connect();
    if(!empty($tenderID) && !empty($contractorid)){
       $check1= $db->query("select * from payments where tender_id = ".$tenderID." 
       AND contractor_id = ".$contractorid." AND emd_payment_status = 'Success' ")->getNumRows();
       if($check1){
        return $check1;
       }else{
        return 0;
       }

    }else{
        return 0;
    }
}
function checkASDPaymentStatus($tenderID,$contractorid){
    $db = db_connect();
    if(!empty($tenderID) && !empty($contractorid)){
       $check1= $db->query("select * from payments where tender_id = ".$tenderID." 
       AND contractor_id = ".$contractorid." AND asd_payment_status = 'Success' ")->getNumRows();
       if($check1){
        return $check1;
       }else{
        return 0;
       }

    }else{
        return 0;
    }
}


function showEMDPaymentMode($tenderID,$contractorid){
    $db = db_connect();
    if(!empty($tenderID) && !empty($contractorid)){
       $check1= $db->query("select * from payments where tender_id = ".$tenderID." 
       AND contractor_id = ".$contractorid." AND emd_payment_status = 'Success' ")->getNumRows();
       
       if($check1){
           $emd = $db->query("select * from payments where tender_id = ".$tenderID." 
       AND contractor_id = ".$contractorid." AND emd_payment_status = 'Success' ")->getResult();
        return "EMD Payment Mode : ".strtoupper($emd[0]->emd_payment_mode);
       }else{
        return "";
       }

    }else{
        return "";
    }
} 


function showASDPaymentMode($tenderID,$contractorid){
    $db = db_connect();
    if(!empty($tenderID) && !empty($contractorid)){
       $check1= $db->query("select * from payments where tender_id = ".$tenderID." 
       AND contractor_id = ".$contractorid." AND asd_payment_status = 'Success' ")->getNumRows();
       
       if($check1){
           $asd = $db->query("select * from payments where tender_id = ".$tenderID." 
       AND contractor_id = ".$contractorid." AND asd_payment_status = 'Success' ")->getResult();
        return "ASD Payment Mode : ".strtoupper($asd[0]->asd_payment_mode);
       }else{
        return "";
       }

    }else{
        return "";
    }
} 
function isPaid($tenderID,$contractorID){
    $db = db_connect();
    if(!empty($contractorID) && !empty($tenderID)){
        
         $builder = $db->table('contractor_submitted_tenders');
    $builder->where('contractor_id', $contractorID);
    $builder->where('tender_id', $tenderID);

$submissionDetails   = $builder->get()->getResult();
$submissionDetails = $submissionDetails[0];

 
$asdAmount = $submissionDetails->security_deposit_amount;
$asdAmount = encrypt_decrypt('DECRYPT',$submissionDetails->security_deposit_amount);

        $asd = checkASDPaymentStatus($tenderID,$contractorID);
        $emd = checkEMDPaymentStatus($tenderID,$contractorID);
        if(($asd || $asdAmount==0) && $emd){
            return 1;
        }else{
            return 0;
        }

    }else{
        return 0;
    }
}

function showPaymentDetails($tenderID,$contractorID){
    $db = db_connect();
    if(!empty($contractorID) && !empty($tenderID)){

       /* $builder = $db->table('payments');
    $builder->where('contractor_id', $contractorID);
    $builder->where('tender_id', $tenderID);

    $submissionDetails   = $builder->get()->getResult();


if($submissionDetails){
    return $submissionDetails;
}else{
    return "nodata";
}*/

$asd = $db->query("select * from payments where tender_id = ".$tenderID." 
       AND contractor_id = ".$contractorID." AND asd_payment_status = 'Success' ")->getResult();
       if($asd){
       echo "<h3>ASD</h3>";
      
       $asdInfo = $asd[0];
       if($asdInfo->asd_payment_mode == 'dd'){ // if ASD payment method is DD
        echo "ASD Payment mode : DD<br>";
        $jsondcodeASd = json_decode($asdInfo->asd_payment_details);
        echo "ASD Amount : ".formatBOQ($jsondcodeASd->security_deposit_amount);
        echo " (".getIndianCurrency($jsondcodeASd->security_deposit_amount).")";
        echo "<br>";
        
       
        $asdddinfo = $db->query("SELECT * FROM tender_documents WHERE tender_id = ".$tenderID." AND reference_type = 'payment_asd' AND created_by = ".$contractorID." ")->getResult();
       if($asdddinfo){
        //pr($asdddinfo);
        echo 'Receipt : <a target=_blank href='.base_url().'/'.$asdddinfo[0]->path.'/'.$asdddinfo[0]->document_name.'><i class="fa fa-file" aria-hidden="true"></i></a>';
       }

       }else{ // If payment method id online (CCavenue)
       
        echo "ASD Payment mode : Online<br>";
        $jsondcodeASd = json_decode($asdInfo->asd_payment_details);
        echo "ASD Amount : ".formatBOQ($jsondcodeASd->amount);
        echo " (".getIndianCurrency($jsondcodeASd->amount).")";
        echo "<br>";

       }
       }

       $emd = $db->query("select * from payments where tender_id = ".$tenderID." 
       AND contractor_id = ".$contractorID." AND emd_payment_status = 'Success' ")->getResult();
       if($emd){
        echo "<br><br><h3>EMD</h3>";
        $emdInfo = $emd[0];
        if($emdInfo->emd_payment_mode == 'dd'){ // if payment method is DD

            echo "EMD Payment mode : DD<br>";
            $jsondcodeEMD = json_decode($emdInfo->emd_payment_details);
            echo "EMD Amount : ".formatBOQ($jsondcodeEMD->EMD_amount_info);
            echo " (".getIndianCurrency($jsondcodeEMD->EMD_amount_info).")";
            echo "<br>";

        $emdddinfo = $db->query("SELECT * FROM tender_documents WHERE tender_id = ".$tenderID." AND reference_type = 'payment_emd' AND created_by = ".$contractorID." ")->getResult();
        if($emdddinfo){
            echo 'Receipt : <a target=_blank href='.base_url().'/'.$emdddinfo[0]->path.'/'.$emdddinfo[0]->document_name.'><i class="fa fa-file" aria-hidden="true"></i></a>';
           }
        }else{

           // pr(json_decode($emdInfo->emd_payment_details));  

            echo "EMD Payment mode : Online<br>";
            $jsondcodeEMD = json_decode($emdInfo->emd_payment_details);
            echo "EMD Amount : ".formatBOQ($jsondcodeEMD->amount);
            echo " (".getIndianCurrency($jsondcodeEMD->amount).")";
            echo "<br>";

        }
         
       }
    }else{
        return "nodata";
    }
}

function checkcontractorSubmitted($tenderID,$contractorid){
    $db = db_connect();
    if(!empty($tenderID) && !empty($contractorid)){
       $check1= $db->query("select * from contractor_submitted_tenders where tender_id = ".$tenderID." 
       AND contractor_id = ".$contractorid)->getNumRows();
       if($check1){
        return $check1;
       }else{
        return 0;
       }

    }else{
        return 0;
    }
}
// CCAVENUE ENCRYPT / DECRYPT
// OpenSSL version: the former mcrypt code (removed from PHP 7.2) was AES-128 (Rijndael-128) CBC with PKCS5 padding, which is exactly what this does.
function encrypt($plainText, $key)
{
    $secretKey = hextobin(md5($key));
    $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
    return bin2hex(openssl_encrypt($plainText, 'AES-128-CBC', $secretKey, OPENSSL_RAW_DATA, $initVector));
}

function decrypt($encryptedText, $key)
{
    $secretKey = hextobin(md5($key));
    $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
    $cipher = hextobin($encryptedText);
    $plain = openssl_decrypt($cipher, 'AES-128-CBC', $secretKey, OPENSSL_RAW_DATA, $initVector);
    if ($plain === false) {
        // data padded with zero bytes instead of PKCS7 (what the old mcrypt code assumed)
        $plain = rtrim((string) openssl_decrypt($cipher, 'AES-128-CBC', $secretKey, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $initVector), "\0");
    }
    return $plain;
}
// *********** Padding Function *********************
function pkcs5_pad($plainText, $blockSize)
{
    $session = session();
    $pad = $blockSize - (strlen($plainText) % $blockSize);
    return $plainText . str_repeat(chr($pad), $pad);
}

// ********** Hexadecimal to Binary function for php 4.0 version ********
function hextobin($hexString)
{
    $session = session();
    $length = strlen($hexString);
    $binString = "";
    $count = 0;
    while ($count < $length) {
        $subString = substr($hexString, $count, 2);
        $packedString = pack("H*", $subString);
        if ($count == 0) {
            $binString = $packedString;
        } 
        else {
            $binString .= $packedString;
        }
        
        $count += 2;
    }
    return $binString;
}

// work type 
function workTypeGO($worktype="",$subworktypego="",$wtcnt=""){
    echo'
    <div class="card">
    <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
       <h3 class="card-title" style="font-weight:bold!important;">  
       WORK TYPE
                                                       </h3>
       <div class="card-tools">
         <!-- Collapse Button -->
         <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
       </div>
       <!-- /.card-tools -->
     </div>
     <!-- /.card-header -->
     <div class="card-body text-xs">
         <div class="row">
            
                          <div class="container-fluid">
                       
                          
                           <div class="col-lg-12 col-xs-12">
                             
                           <div class="col-lg-12 col-xs-12 ">
                                     
                                    <input class="form-control" type="hidden"  name="worktypcount" id="worktypcount" required  value="'.$wtcnt.'">
                                     <div class="card card-primary">
                                     <div class="card-header d-none" style="background-color:#050354;Color:#FFFFFF;   font-size:10px;   font-weight:bold!important;">
       <!--h3 class="card-title" style="font-weight:bold!important; ">  
                                                        Work type details <span class="text-red">*</span>
                                                       </h3-->
       <!--div class="card-tools">
         
         <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
       </div-->
       <!-- /.card-tools -->
     </div>
                                       <div class="card-body" style="height:350px; overflow-y: scroll;">
                                      
                                     <table class="table">
                                       <tr class="table-info"><th>Work type</th><th>Description</th><th>Count</th></tr>';
                                    
                                      
                                     
                                    foreach($worktype as $swt){
                                        $qty = "";
                                        $notes = "";
                                        if($subworktypego){
                                        foreach($subworktypego as $wtgo){
                                          if($wtgo->work_type_fk==$swt->work_type_id){
                                            $qty = $wtgo->work_type_count;
                                            $notes = $wtgo->work_type_description;
                                          }/*else{
                                            $qty = ""; 
                                          }*/
                                        } 
                                        }
                                    
                                    echo '<tr><td>'.$swt->work_type_sub.'
                                    <input class="form-control" type="hidden" value="'.$swt->work_type_id.'" name="wt[a][]wtIds[]">
                                   </td><td><input type="text" class="form-control form-control-sm" name="wt[b][]description[]" value="'.$notes.'"></td>
                                    <td><input class="form-control form-control-sm countnumbers" type="number" min="0" max="99999" name="wt[c][]numbers1[]" value="'.$qty.'"></td></tr>';
                                    }

                                    echo' </table>  
                                    </div>
                                     </div>
                                   </div>
   
   
                                
   
   
   
                                      
                           </div>
   
                           </div>
                           </div>                                                            
                           </div>                                                            
                           </div>';
}



function workTypeGOEdit($worktype="",$subworktypego="",$wtcnt=""){
    echo'
    <div class="card">
    <div class="card-header" style="background-color:#050354;Color:#FFFFFF;   font-size:16px;   font-weight:bold!important;">
       <h3 class="card-title" style="font-weight:bold!important;">  
       WORK TYPE
                                                       </h3>
       <div class="card-tools">
         <!-- Collapse Button -->
         <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
       </div>
       <!-- /.card-tools -->
     </div>
     <!-- /.card-header -->
     <div class="card-body text-xs">
         <div class="row">
            
                          <div class="container-fluid">
                       
                          
                           <div class="col-lg-12 col-xs-12">
                             
                           <div class="col-lg-12 col-xs-12 ">
                                     
                                    <input class="form-control" type="hidden"  name="worktypcount" id="worktypcount" required  value="'.$wtcnt.'">
                                     <div class="card card-primary">
                                     <div class="card-header d-none" style="background-color:#050354;Color:#FFFFFF;   font-size:10px;   font-weight:bold!important;">
       <!--h3 class="card-title" style="font-weight:bold!important; ">  
                                                        Work type details <span class="text-red">*</span>
                                                       </h3-->
       <!--div class="card-tools">
         
         <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
       </div-->
       <!-- /.card-tools -->
     </div>
                                       <div class="card-body" style="height:350px; overflow-y: scroll;">
                                      
                                     <table class="table">
                                       <tr class="table-info"><th>Work type</th><th>Description</th><th>Count</th></tr>';
                                    
                                     
                                     
                                    foreach($worktype as $swt){
   
                                    
                                    echo '<tr><td>'.$swt->work_type_sub.'
                                    <input class="form-control" type="hidden" value="'.$swt->work_type_id.'" name="wt[a][]wtIds[]">
                                   </td><td><input type="text" class="form-control form-control-sm" name="wt[b][]description[]"></td>
                                    <td><input class="form-control form-control-sm countnumbers" type="number" min="0" max="99999" name="wt[c][]numbers1[]"></td></tr>';
                                    }

                                    echo' </table>  
                                    </div>
                                     </div>
                                   </div>
   
   
                                
   
   
   
                                      
                           </div>
   
                           </div>
                           </div>                                                            
                           </div>                                                            
                           </div>';
}


 function deleteGOAttachment($goID="",$departmentId="",$doc=""){
   
    $db = db_connect();
    $dtype = "";
   if(!empty($goID) && !empty($departmentId) && !empty($doc)){
       if($doc==1){
           $dtype = 'boq';
           $path = 'uploads/BOQ';
       }
       if($doc==2){
           $dtype = 'tender';
           $path = 'uploads/Tender';
       }
       if($doc==3){
           $dtype = 'drawings';
           $path = 'uploads/drawings';
       }
       if($doc==4){
           $dtype = 'conditions';
           $path = 'uploads/conditions';
       }
        if($doc==5){
           $dtype = 'paperAd';
           $path = 'uploads/paperAd';
       }
     
        $builder1 = $db->table('tender_documents');
        $builder1->where('govt_order_id', $goID);
        $builder1->where('department_id', $departmentId);
        $builder1->where('reference_type', 'createGO');
        $builder1->where('document_type', $dtype);
        $builder1->delete();

        
       // base_url().'/'.$path.'/'.$gorders[0]['go_attachment'];
    }
 }

function formatDateYMD($v=""){
    if($v){
        //return date('Y-m-d',strtotime($v));
        return date('Y-m-d\TH:i',strtotime($v));
    }else{
        return "";
    }
}
function DBformatDateYMD($v=""){
    if($v){
        return date('Y-m-d',strtotime($v));
        // return date('Y-m-d\TH:i',strtotime($v));
    }else{
        return "";
    }
}
function formatDateMDY($v=""){
    if($v){
        return date('m/d/Y',strtotime($v));
    }else{
        return "";
    }
}

function formatDateMDYGO($v=""){
    if($v){
     //   return date('m/d/Y',strtotime($v));
     return date("Y-m-d\TH:i", strtotime($v)); 
    }else{
        return "";
    }
}
function formatDateMDYGONew($v=""){
    if($v){
     //   return date('m/d/Y',strtotime($v));
     return date("Y-m-d", strtotime($v)); 
    }else{
        return "";
    }
}

function eVar($v){
    if(!empty($v)){
        return $v;
    }else{
        return "";
    }
}

function isTenderAwarded($tenderid=""){
    if(!empty($tenderid)){
         $db = db_connect();
   $c = $db->query("select * from tender_session_info where tender_id = ".$tenderid." AND session_step_name = 'tender_award'")->getNumRows();    
    return $c;
    }else{
        return 0;
    }
}

function reportDateFormat($dt=""){
    if(!empty($dt)){
        return date('Y-m-d',strtotime($dt));
    }else{
        return "";
    }

}

function sendSMSOG($DLTTemplateId, $smstext, $mobilenumbers)
{
    // Never send real SMS from a local development environment (CI_ENVIRONMENT = local in .env): it would reach real contractors.
    if (defined('ENVIRONMENT') && ENVIRONMENT === 'local') {
        log_message('info', 'SMS not sent (local environment) to ' . $mobilenumbers);
        return 'local_not_sent';
    }

    // Guard: Skip sending if the phone number has been truncated / last digit removed
    $digitsOnly = preg_replace('/\D/', '', (string)$mobilenumbers);
    if (strlen($digitsOnly) < 10 || (str_starts_with($digitsOnly, '91') && strlen($digitsOnly) < 12)) {
        log_message('info', 'SMS skipped due to truncated/invalid phone number: ' . $mobilenumbers);
        return 'truncated_phone_skipped';
    }

    if (!empty($DLTTemplateId) && !empty($smstext) && !empty($mobilenumbers)) {
        $requestParams = array(
            'apiKey' => 'pLhFKXebykSlzxpYqQQGfQ',
            'user' => 'TAHDCO',
            'password' => 'T@hdc0',
            'senderid' => 'TAHDCO',
            'channel' => 'Trans',
            'DCS' => 0,
            'flashsms' => 0,
            'number' => $mobilenumbers,
            'text' => $smstext,  // Correctly pass the SMS text
            'route' => 6,
            'peid' => '1101634270000046830',
            'DLTTemplateId' => $DLTTemplateId
        );

        // API URL
        $apiURL = "http://panel.smsmessenger.in/api/mt/SendSMS?";

        // Build the query string
        foreach ($requestParams as $key => $val) {
            $apiURL .= $key . '=' . urlencode($val) . '&';
        }
        $apiURL = rtrim($apiURL, '&');

        // Initialize cURL and make the request
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiURL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        // a slow or unreachable gateway must not hang the whole request
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        $response = curl_exec($ch);

        // Check for cURL errors (logged instead of echoed, so pages and redirects are not broken)
        if (curl_errno($ch)) {
            log_message('error', 'SMS gateway error: ' . curl_error($ch));
        }

        curl_close($ch);
        return $response;  // Return the API response

    } else {
        return "not_sent";
    }
}

/**
 * Name lookup for list pages, cached per request: each distinct id is queried once instead of once per table row.
 * Returns '-' when the id is empty or unknown. Only the four lookup tables used by the contractor lists are allowed.
 */
function lookupName($table, $idCol, $nameCol, $id)
{
    static $allowed = [
        'divisions'           => ['division_id', 'division_name'],
        'districts'           => ['district_id', 'district_name'],
        'contractor_category' => ['category_id', 'category_name'],
        'contractor_class'    => ['class_id', 'class_name'],
    ];
    static $cache = [];
    if (!isset($allowed[$table]) || $allowed[$table] !== [$idCol, $nameCol] || $id === null || $id === '' || !is_numeric($id)) {
        return '-';
    }
    $key = $table . ':' . (int) $id;
    if (!array_key_exists($key, $cache)) {
        $row = db_connect()->table($table)->select($nameCol)->where($idCol, (int) $id)->get()->getRow();
        $cache[$key] = $row ? $row->$nameCol : '-';
    }
    return $cache[$key];
}
?>