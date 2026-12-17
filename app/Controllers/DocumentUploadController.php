<?php 
namespace App\Controllers; //viRfH*-bkNv.
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use App\Models\ContractorsModel;
use App\Models\GoModel;
use App\Models\TenderInitiationModel;
use CodeIgniter\Config\BaseConfig;
use App\Libraries\Curl;

class DocumentUploadController extends Controller
{
    public function __construct()
    {

        $this->request = \Config\Services::request();
        $this->session = session();
        $this->auth_model = new Auth;
        $this->data = ['session' => $this->session];
        // pr($this->data);
        $this->db = \Config\Database::connect();
         helper('tender');
       
    }
    
      public function index(){
          if (!session()->get('isLoggedIn'))
        {
            return redirect()
                ->to('/');
        }
  
       //  $data['csrf'] = $this->get_csrf_nonce();
       $db = \Config\Database::connect();
        $tenders = $db->query('select * from tender_initiation order by tender_name ASC')->getResultArray();
        $data = [
                    'title' => 'AHDCO - Tender list',
                    'BA_menu_open' => 'menu-open',
                    'BA_menu_active' => 'active',
                    'tender_initiate_active' => 'active',
                    'tenders' => $tenders
                ];
            
        
        echo view('common/header',$data);
        echo view('DocmentUpload/home',$data);
        echo view('common/footer');
         
    }
    public function Docupload($id){
         if (!session()->get('isLoggedIn'))
            {
                return redirect()->to('/');
            }
            $tenders = $this->db->query("select cst.contractor_id,cst.tender_id,ti.tender_initiation_id,ti.tender_ref_number from tender_initiation ti
            left join contractor_submitted_tenders cst on ti.tender_initiation_id=cst.tender_id
            
            where ti.tender_initiation_id= $id")->getResult();
        $data = [
                    'title' => 'TAHDCO - Tender Document Upload',
                    'BA_menu_open' => 'menu-open',
                    'BA_menu_active' => 'active',
                    'tender_initiate_active' => 'active',
                    'tenders' => $tenders
                ];
            
        
        echo view('common/header',$data);
        echo view('DocmentUpload/home',$data);
        echo view('common/footer');
            
    }
    // public function Docuploadfile(){
        
    //     try{
    //         if (!session()->get('isLoggedIn'))
    //         {
    //             return redirect()->to('/');
    //         }
           
    //         $imgworkorder="";
    //         $imgNegotiation="";
    //         $imgOther="";
    //         $valid_extensions = array('jpeg', 'jpg', 'png', 'gif', 'bmp' , 'pdf' , 'doc' , 'ppt'); // valid extensions
            
    //         $dir = 'uploads/tenderdocument/'; // upload directory
    //         if($_FILES['imgworkorder'])
    //             {
    //                 // echo 'Success-1';
    //                 $img = $_FILES['imgworkorder']['name'];
    //                 $tmp = $_FILES['imgworkorder']['tmp_name'];
    //                 $final_image = rand(1000,1000000).$img;
    //                 if (!file_exists( $dir)) {
    //                     // echo 'Success-check-dir-1';
    //                     mkdir( $dir, 0777, true);
                        
    //                 }
    //                 // echo "Success-2 ";
    //                 $path = $dir.strtolower($final_image); 
    //                     if(move_uploaded_file($tmp,$path)) 
    //                     {
    //                         $imgworkorder = $path;
    //                     //   echo "Success-3 - $imgworkorder"; 
    //                     }else{
    //                         $result =  array('status'=>false,'message'=>"work order document upload filed");
    //                     }
				
    //             }
    //         if($_FILES['imgNegotiation'])
    //             {
    //                 $img = $_FILES['imgNegotiation']['name'];
    //                 $tmp = $_FILES['imgNegotiation']['tmp_name'];
    //                 // get uploaded file's extension
    //                 $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
    //                 // can upload same image using rand function
    //                 $final_image = rand(1000,1000000).$img;
    //                 // check's valid format
    //                 // if(in_array($ext, $valid_extensions)) 
    //                 // { 
    //                     $path = $dir.strtolower($final_image); 
    //                     if(move_uploaded_file($tmp,$path)) 
    //                     {
    //                         $imgNegotiation = $path;
                            
    //                     }else{
    //                         $result =  array('status'=>false,'message'=>"Negotiation document upload filed");
    //                     }
    //                 // } 
    //                 // else {echo 'invalid';}
    //             }
    //             if($_FILES['imgOther'])
    //             {
    //                 $img = $_FILES['imgOther']['name'];
    //                 $tmp = $_FILES['imgOther']['tmp_name'];
    //                 // get uploaded file's extension
    //                 $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
    //                 // can upload same image using rand function
    //                 $final_image = rand(1000,1000000).$img;
    //                 // check's valid format
    //                 // if(in_array($ext, $valid_extensions)) 
    //                 // { 
    //                     $path = $dir.strtolower($final_image); 
    //                     if(move_uploaded_file($tmp,$path)) 
    //                     {
    //                         $imgOther = $path;
                            
    //                     }else{
    //                         $result =  array('status'=>false,'message'=>"Other document upload filed");
    //                     }
    //                 // } 
    //                 // else {echo 'invalid';}
    //             }
                
    //         if($imgworkorder == "" && $imgNegotiation == "" && $imgOther==""){
    //           $result =  array('status'=>false,'message'=>"Document all emepty..!");
    //         }else{
    //             // echo "test-1";
    //             $conid = $_POST['contractor_id'];
    //             $tenderid= $_POST['tender_id'];
    //             // $result = $this->db->query('Select * from tenderawared_doc order by department_id ASC')->getResult();
    //             $result = $this->db->query("Select * from tenderawared_doc where contractor_id= $conid and tender_initiation = $tenderid ")->getResult();
    //             // $result = $this->db->table('tenderawared_doc')->where('contractor_id',$_POST['contractor_id'])->where('tender_initiation',$_POST['tender_id'])->where('tender_ref_number',$_POST['tender_ref_number'])->getResult();
    //         //   pr($result);
    //             if($result == ''){
    //                 $tenderDoc1 = [
    //                  'contractor_id' => $_POST['contractor_id'],
    //                  'tender_initiation' => $_POST['tender_id'],
    //                  'tender_ref_number' => $_POST['tender_ref_number'],
    //                  'wo_signed_doc' => $imgworkorder,
    //                  'Negotiation_signed_doc' => $imgNegotiation,
    //                  'others_doc' => $imgOther,
    //                  'CreatedBy' => $this->session->id,
                     
    //                  ];
                
    //                 $status = $this->db->table('tenderawared_doc')->insert($tenderDoc1);
                    
    //             }else{
    //                 //  echo "test-2";
    //                  $dataresult = $result[0];
    //                 //  echo "test-3";
    //                 if($imgworkorder ==''){
                      
    //                   $imgworkorder= $dataresult->wo_signed_doc;
    //                 //   echo $imgworkorder;
    //                 }
    //                 if($imgNegotiation ==''){
    //                   $imgNegotiation= $dataresult->Negotiation_signed_doc;
    //                 }
    //                 if($imgOther ==''){
    //                   $imgOther= $dataresult->others_doc;
    //                 }
    //                 // echo "test-1";
    //                     $temptenderDoc1 = [
    //                      'wo_signed_doc' => $imgworkorder,
    //                      'Negotiation_signed_doc' => $imgNegotiation,
    //                      'others_doc' => $imgOther,
    //                      'UpdatedOn'=>date("Y-m-d H:i:s"),
    //                      'UpdatedBy' => $this->session->id,
    //                      ];
    //                 //  pr($temptenderDoc1);
    //                  $status = $this->db->table('tenderawared_doc')->where('wod_id',$dataresult->wod_id)->set($temptenderDoc1)->update();
    //                 //  echo "starus-$status";
    //             }
    //             // echo $status;
    //             if($status == 1  || $status == TRUE){
    //                 $result = array('status'=>TRUE,'message'=>"Award document successfully uploaded..!");
    //                 // echo json_encode($result);
    //             }
                
    //         }     
                
    //           echo json_encode( $result);
            
    //     }catch(Exception $e) {
    //         echo json_encode( array('status'=>false,'message'=>"Award document upload filed..!"));
    //     }
        
    // }
    
    
//     public function Docuploadfile(){
//     try {
//         if (!session()->get('isLoggedIn')) {
//             return redirect()->to('/');
//         }

//         $imgworkorder = "";
//         $imgNegotiation = "";
//         $imgOther = "";

//         $valid_extensions = ['jpeg', 'jpg', 'png', 'gif', 'bmp', 'pdf', 'doc', 'ppt'];
//         $dir = 'uploads/tenderdocument/';

//         // Helper function for file upload
//         function handleUpload($fileKey, $dir, $valid_extensions) {
//             if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
//                 return "";
//             }

//             $img = $_FILES[$fileKey]['name'];
//             $tmp = $_FILES[$fileKey]['tmp_name'];
//             $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));

//             if (!in_array($ext, $valid_extensions)) {
//                 return ""; // Or handle invalid extension
//             }

//             if (!file_exists($dir)) {
//                 mkdir($dir, 0777, true);
//             }

//             $final_image = rand(1000, 1000000) . '_' . $img;
//             $path = $dir . strtolower($final_image);

//             if (move_uploaded_file($tmp, $path)) {
//                 return $path;
//             }

//             return "";
//         }

//         $imgworkorder = handleUpload('imgworkorder', $dir, $valid_extensions);
//         $imgNegotiation = handleUpload('imgNegotiation', $dir, $valid_extensions);
//         $imgOther = handleUpload('imgOther', $dir, $valid_extensions);

//         if ($imgworkorder === "" && $imgNegotiation === "" && $imgOther === "") {
//             return json_encode(['status' => false, 'message' => "All document uploads are empty or failed."]);
//         }

//         $conid = $_POST['contractor_id'];
//         $tenderid = $_POST['tender_id'];
//         $tenderref = $_POST['tender_ref_number'];

//         $existing = $this->db->query("SELECT * FROM tenderawared_doc WHERE contractor_id = $conid AND tender_initiation = $tenderid")->getResult();

//         if (empty($existing)) {
//             // Insert
//             $insertData = [
//                 'contractor_id' => $conid,
//                 'tender_initiation' => $tenderid,
//                 'tender_ref_number' => $tenderref,
//                 'wo_signed_doc' => $imgworkorder,
//                 'Negotiation_signed_doc' => $imgNegotiation,
//                 'others_doc' => $imgOther,
//                 'CreatedBy' => session()->get('id'),
//             ];
//             $status = $this->db->table('tenderawared_doc')->insert($insertData);
//         } else {
//             // Update
//             $existingRecord = $existing[0];

//             $updateData = [
//                 'wo_signed_doc' => $imgworkorder ?: $existingRecord->wo_signed_doc,
//                 'Negotiation_signed_doc' => $imgNegotiation ?: $existingRecord->Negotiation_signed_doc,
//                 'others_doc' => $imgOther ?: $existingRecord->others_doc,
//                 'UpdatedOn' => date("Y-m-d H:i:s"),
//                 'UpdatedBy' => session()->get('id'),
//             ];
//             $status = $this->db->table('tenderawared_doc')->where('wod_id', $existingRecord->wod_id)->update($updateData);
//         }

//         if ($status) {
//             echo json_encode(['status' => true, 'message' => "Award document uploaded successfully."]);
//         } else {
//             echo json_encode(['status' => false, 'message' => "Database operation failed."]);
//         }

//     } catch (Exception $e) {
//         echo json_encode(['status' => false, 'message' => "Error: " . $e->getMessage()]);
//     }
// }

public function Docuploadfile(){
        try {
    // Check if user is logged in
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/');
    }

    // Initialize variables
    $imgworkorder = "";
    $imgNegotiation = "";
    $imgOther = "";
    $valid_extensions = array('jpeg', 'jpg', 'png', 'gif', 'bmp', 'pdf', 'doc', 'ppt'); // valid extensions
    $dir = 'uploads/tenderdocument/'; // upload directory

    // Handle file upload for imgworkorder
    if (!empty($_FILES['imgworkorder']['name'])) {
        $img = $_FILES['imgworkorder']['name'];
        $tmp = $_FILES['imgworkorder']['tmp_name'];
        $final_image = rand(1000, 1000000) . $img;

        // Create directory if it doesn't exist
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }

        $path = $dir . strtolower($final_image);
        if (move_uploaded_file($tmp, $path)) {
            $imgworkorder = $path;
        } else {
            $result = array('status' => false, 'message' => "Work order document upload failed.");
            echo json_encode($result);
            return; // Stop execution if file upload fails
        }
    }

    // Handle file upload for imgNegotiation
    if (!empty($_FILES['imgNegotiation']['name'])) {
        $img = $_FILES['imgNegotiation']['name'];
        $tmp = $_FILES['imgNegotiation']['tmp_name'];
        $final_image = rand(1000, 1000000) . $img;
        $path = $dir . strtolower($final_image);

        if (move_uploaded_file($tmp, $path)) {
            $imgNegotiation = $path;
        } else {
            $result = array('status' => false, 'message' => "Negotiation document upload failed.");
            echo json_encode($result);
            return; // Stop execution if file upload fails
        }
    }

    // Handle file upload for imgOther
    if (!empty($_FILES['imgOther']['name'])) {
        $img = $_FILES['imgOther']['name'];
        $tmp = $_FILES['imgOther']['tmp_name'];
        $final_image = rand(1000, 1000000) . $img;
        $path = $dir . strtolower($final_image);

        if (move_uploaded_file($tmp, $path)) {
            $imgOther = $path;
        } else {
            $result = array('status' => false, 'message' => "Other document upload failed.");
            echo json_encode($result);
            return; // Stop execution if file upload fails
        }
    }

    // Check if all files are empty
    if ($imgworkorder == "" && $imgNegotiation == "" && $imgOther == "") {
        $result = array('status' => false, 'message' => "All documents are empty.");
        echo json_encode($result);
        return;
    }

    // Fetch contractor and tender IDs from POST data
    $conid = $_POST['contractor_id'];
    $tenderid = $_POST['tender_id'];

    // Check if there's an existing record for the contractor and tender
    $result = $this->db->query("SELECT * FROM tenderawared_doc WHERE contractor_id = $conid AND tender_initiation = $tenderid")->getResult();

    if (sizeof($result) == 0) {
        // No record exists, so insert new one
        $tenderDoc1 = [
            'contractor_id' => $conid,
            'tender_initiation' => $tenderid,
            'tender_ref_number' => $_POST['tender_ref_number'],
            'wo_signed_doc' => $imgworkorder,
            'Negotiation_signed_doc' => $imgNegotiation,
            'others_doc' => $imgOther,
            'CreatedBy' => $this->session->id,
        ];

        $status = $this->db->table('tenderawared_doc')->insert($tenderDoc1);

        // Check if insertion was successful
        if ($status) {
            $result = array('status' => true, 'message' => "Award document successfully uploaded!");
        } else {
            // Log the SQL error for debugging
            $dbError = $this->db->error();
            $result = array('status' => false, 'message' => "Database insert failed: " . $dbError['message']);
        }

    } else {
        // Update existing record
        $dataresult = $result[0];
        
        if ($imgworkorder == '') {
            $imgworkorder = $dataresult->wo_signed_doc;
        }
        if ($imgNegotiation == '') {
            $imgNegotiation = $dataresult->Negotiation_signed_doc;
        }
        if ($imgOther == '') {
            $imgOther = $dataresult->others_doc;
        }

        $temptenderDoc1 = [
            'wo_signed_doc' => $imgworkorder,
            'Negotiation_signed_doc' => $imgNegotiation,
            'others_doc' => $imgOther,
            'UpdatedOn' => date("Y-m-d H:i:s"),
            'UpdatedBy' => $this->session->id,
        ];

        $status = $this->db->table('tenderawared_doc')->where('wod_id', $dataresult->wod_id)->update($temptenderDoc1);

        // Check if update was successful
        if ($status) {
            $result = array('status' => true, 'message' => "Award document successfully updated!");
        } else {
            // Log the SQL error for debugging
            $dbError = $this->db->error();
            $result = array('status' => false, 'message' => "Database update failed: " . $dbError['message']);
        }
    }

    // Return final result
    echo json_encode($result);

} catch (Exception $e) {
    // Log the exception error
    echo json_encode(array('status' => false, 'message' => "Exception: " . $e->getMessage()));
}

        
    }

    
    
//   public function Docuploadfile() {
//     try {
//         if (!session()->get('isLoggedIn')) {
//             return redirect()->to('/');
//         }

//         $imgworkorder = "";
//         $imgNegotiation = "";
//         $imgOther = "";
//         $valid_extensions = array('jpeg', 'jpg', 'png', 'gif', 'bmp', 'pdf', 'doc', 'ppt'); // valid extensions
//         $dir = 'uploads/tenderdocument/'; // upload directory

//         // Function to handle file upload
//         function handleFileUpload($fileKey, &$imgVar, $dir, $valid_extensions) {
//             if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] == 0) {
//                 $img = $_FILES[$fileKey]['name'];
//                 $tmp = $_FILES[$fileKey]['tmp_name'];
//                 $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));

//                 // Check if the file extension is valid
//                 if (in_array($ext, $valid_extensions)) {
//                     $final_image = rand(1000, 1000000) . $img;
//                     if (!file_exists($dir)) {
//                         mkdir($dir, 0777, true);
//                     }
//                     $path = $dir . strtolower($final_image);
//                     if (move_uploaded_file($tmp, $path)) {
//                         $imgVar = $path;
//                     } else {
//                         return array('status' => false, 'message' => "$fileKey document upload failed");
//                     }
//                 } else {
//                     return array('status' => false, 'message' => "Invalid file type for $fileKey");
//                 }
//             }
//             return array('status' => true);
//         }

//         // Handle file uploads
//         $result = handleFileUpload('imgworkorder', $imgworkorder, $dir, $valid_extensions);
//         if (!$result['status']) return $this->respond($result);

//         $result = handleFileUpload('imgNegotiation', $imgNegotiation, $dir, $valid_extensions);
//         if (!$result['status']) return $this->respond($result);

//         $result = handleFileUpload('imgOther', $imgOther, $dir, $valid_extensions);
//         if (!$result['status']) return $this->respond($result);

//         // Check if all images are empty
//         if ($imgworkorder == "" && $imgNegotiation == "" && $imgOther == "") {
//             return $this->respond(['status' => false, 'message' => "All documents are empty!"]);
//         }

//         // Prepare data for database operation
//         $conid = $_POST['contractor_id'];
//         $tenderid = $_POST['tender_id'];
//         $result = $this->db->query("SELECT * FROM tenderawared_doc WHERE contractor_id = $conid AND tender_initiation = $tenderid")->getResult();

//         if (empty($result)) {
//             // Insert new record
//             $tenderDoc1 = [
//                 'contractor_id' => $conid,
//                 'tender_initiation' => $tenderid,
//                 'tender_ref_number' => $_POST['tender_ref_number'],
//                 'wo_signed_doc' => $imgworkorder,
//                 'Negotiation_signed_doc' => $imgNegotiation,
//                 'others_doc' => $imgOther,
//                 'CreatedBy' => $this->session->id,
//             ];
//             $status = $this->db->table('tenderawared_doc')->insert($tenderDoc1);
//         } else {
//             // Update existing record
//             $existingRow = $result[0];
//             $updateData = [
//                 'wo_signed_doc' => $imgworkorder ?: $existingRow->wo_signed_doc,
//                 'Negotiation_signed_doc' => $imgNegotiation ?: $existingRow->Negotiation_signed_doc,
//                 'others_doc' => $imgOther ?: $existingRow->others_doc,
//                 'UpdatedBy' => session()->get('id'),
//                 'UpdatedOn' => date("Y-m-d H:i:s")
//             ];
//             $status = $this->db->table('tenderawared_doc')
//                 ->where('wod_id', $existingRow->wod_id)
//                 ->update($updateData);
//         }

//         // Return result
//         if ($status) {
//             return $this->respond(['status' => true, 'message' => "Award document successfully uploaded!"]);
//         } else {
//             $dbError = $this->db->error();
//             return $this->respond(['status' => false, 'message' => "Database operation failed", 'error' => $dbError]);
//         }

//     } catch (Exception $e) {
//         return $this->respond(['status' => false, 'message' => "Exception occurred: " . $e->getMessage()]);
//     }
// }

// public function Docuploadfile() {
//     try {
//         if (!session()->get('isLoggedIn')) {
//             return redirect()->to('/');
//         }

//         $imgworkorder = "";
//         $imgNegotiation = "";
//         $imgOther = "";
//         $valid_extensions = array('jpeg', 'jpg', 'png', 'gif', 'bmp', 'pdf', 'doc', 'ppt'); // valid extensions
//         $dir = 'uploads/tenderdocument/'; // upload directory

//         // Function to handle file upload
//         function handleFileUpload($fileKey, &$imgVar, $dir, $valid_extensions) {
//             if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] == 0) {
//                 $img = $_FILES[$fileKey]['name'];
//                 $tmp = $_FILES[$fileKey]['tmp_name'];
//                 $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));

//                 // Check if the file extension is valid
//                 if (in_array($ext, $valid_extensions)) {
//                     $final_image = rand(1000, 1000000) . $img;
//                     if (!file_exists($dir)) {
//                         mkdir($dir, 0777, true);
//                     }
//                     $path = $dir . strtolower($final_image);
//                     if (move_uploaded_file($tmp, $path)) {
//                         $imgVar = $path;
//                     } else {
//                         return array('status' => false, 'message' => "$fileKey document upload failed");
//                     }
//                 } else {
//                     return array('status' => false, 'message' => "Invalid file type for $fileKey");
//                 }
//             }
//             return array('status' => true);
//         }

//         // Handle file uploads
//         $result = handleFileUpload('imgworkorder', $imgworkorder, $dir, $valid_extensions);
//         if (!$result['status']) return $this->respond($result);

//         $result = handleFileUpload('imgNegotiation', $imgNegotiation, $dir, $valid_extensions);
//         if (!$result['status']) return $this->respond($result);

//         $result = handleFileUpload('imgOther', $imgOther, $dir, $valid_extensions);
//         if (!$result['status']) return $this->respond($result);

//         // Check if all images are empty
//         if ($imgworkorder == "" && $imgNegotiation == "" && $imgOther == "") {
//             return $this->respond(['status' => false, 'message' => "All documents are empty!"]);
//         }

//         // Prepare data for database operation
//         $conid = $_POST['contractor_id'];
//         $tenderid = $_POST['tender_id'];
//         $result = $this->db->query("SELECT * FROM tenderawared_doc WHERE contractor_id = ? AND tender_initiation = ?", [$conid, $tenderid])->getResult();

//         if (empty($result)) {
//             // Insert new record
//             $tenderDoc1 = [
//                 'contractor_id' => $conid,
//                 'tender_initiation' => $tenderid,
//                 'tender_ref_number' => $_POST['tender_ref_number'],
//                 'wo_signed_doc' => $imgworkorder,
//                 'Negotiation_signed_doc' => $imgNegotiation,
//                 'others_doc' => $imgOther,
//                 'CreatedBy' => $this->session->id,
//             ];
//             $status = $this->db->table('tenderawared_doc')->insert($tenderDoc1);
//         } else {
//             // Update existing record
//             $existingRow = $result[0];
//             $updateData = [
//                 'wo_signed_doc' => $imgworkorder ?: $existingRow->wo_signed_doc,
//                 'Negotiation_signed_doc' => $imgNegotiation ?: $existingRow->Negotiation_signed_doc,
//                 'others_doc' => $imgOther ?: $existingRow->others_doc,
//                 'UpdatedBy' => session()->get('id'),
//                 'UpdatedOn' => date("Y-m-d H:i:s")
//             ];
//             $status = $this->db->table('tenderawared_doc')
//                 ->where('wod_id', $existingRow->wod_id)
//                 ->update($updateData);
//         }

//         // Return result
//         if ($status) {
//             return $this->respond(['status' => true, 'message' => "Award document successfully uploaded!"]);
//         } else {
//             $dbError = $this->db->error();
//             return $this->respond(['status' => false, 'message' => "Database operation failed", 'error' => $dbError]);
//         }

//     } catch (Exception $e) {
//         return $this->respond(['status' => false, 'message' => "Exception occurred: " . $e->getMessage()]);
//     }
// }




     public function get_csrf_nonce()
    {
        helper('text');

        $key = random_string('alnum', 8);
        $value = random_string('alnum', 20);
        $this->session->setFlashdata('csrfkey', $key);
        $this->session->setFlashdata('csrfvalue', $value);

        return [$key => $value];
    }
}
?>