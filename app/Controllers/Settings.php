<?php

namespace App\Controllers;
use App\Models\Auth;
use App\Models\ReportsModel;
class Settings extends BaseController
{   
    protected $request;

    public function __construct()
    {
        $this->request = \Config\Services::request();
        $this->session = session();
        $this->db = \Config\Database::connect();
        $this->auth_model = new Auth;
        $this->data = ['session' => $this->session];
        helper('tender');
        helper('branding');

        // Settings is for the Full Access administrator only (the menu already hides it from everyone else).
        // Public image serving route (serveBrandImage) is allowed for everyone.
        $method = '';
        try {
            $method = service('router')->methodName();
        } catch (\Throwable $e) {}
        
        $path = '';
        try {
            $path = trim(service('request')->getUri()->getPath(), '/');
        } catch (\Throwable $e) {}

        $isImageServing = ($method === 'serveBrandImage') || (strpos($path, 'images/branding') !== false);

        if (! $isImageServing && (! $this->session->get('isLoggedIn') || (int) $this->session->get('login_type') !== 1)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    public function index()
    {
        try {
            // Automatically purge legacy Tamil and Adi Dravidar entries from appvariables table
            $this->db->table('appvariables')->where('varname', 'cfg.brand.org_legal_tamil')->delete();
            $this->db->query("UPDATE appvariables SET value1 = 'Pixous Technologies' WHERE varname IN ('cfg.brand.org_legal', 'cfg.brand.org_copyright') AND (value1 LIKE '%Adi%Dravidar%' OR value1 LIKE '%TAHDCO%')");
            $this->db->query("UPDATE appvariables SET value1 = 'PIXOUS' WHERE varname = 'cfg.brand.org_short' AND value1 LIKE '%TAHDCO%'");
        } catch (\Throwable $e) {}

        $reportModel = new ReportsModel();
            
        $session = session();
        $data['title']= "Pixous - Site Variables";
        $data['siteVariables']= "active";
       
        //pr($this->data);
         $appVariables =  $reportModel->fetchData('appvariables');
      $worktype =  $reportModel->fetchData('work_type_main_category');
      $subworktype =  $reportModel->fetchData('work_type');
      $categories =  $reportModel->fetchData('contractor_category');
       $classes =  $reportModel->fetchData('contractor_class');
         $divisions =  $reportModel->fetchData('divisions');
           $bidType =  $reportModel->fetchData('bid_type');
           
           $servicetype =  $reportModel->fetchData('tender_service_type');
      $subserveicetype =  $reportModel->fetchData('work_type');
           
           
     
      $data['bidType'] =  $bidType['results'];
      $data['appVariables'] =  $appVariables['results'];
        $data['categories'] =  $categories['results'];
        $data['classes1'] =  $classes['results'];
  //  $data['worktype'] =  $this->db->query('Select work_type_main,work_type_sub,work_type_main_id,MAX(work_type_id) from work_type group by work_type_main_id order by work_type_main ASC')->getResult();
  $data['worktype'] =  $this->db->query('Select distinct(work_type_main),work_type_main_id from work_type_main_category')->getResult();
 //$data['subworktype'] =  $this->db->query('Select work_type_main,work_type_sub,work_type_main_id,MAX(work_type_id) from work_type group by work_type_main_id order by work_type_main ASC')->getResult();
 $data['subworktype'] =  $this->db->query('Select work_type_sub_code,work_type_main,work_type_sub,work_type_main_id,work_type_id,service_type_main,category_type_main from work_type order by created_at DESC')->getResult();
          
  $data['servicetype'] =  $this->db->query('Select distinct(service_type_main),service_type_main_id from tender_service_type')->getResult();

  $data['categorytype'] =  $this->db->query('Select distinct(category_type_main),category_type_main_id from tender_category_type')->getResult();
    
  $data['schemetype'] =  $this->db->query('Select distinct(Sname),Scode,Sid from scheme')->getResult();
        
           $data['divisions'] =  $divisions['results'];
           $data['districts'] =   $this->db->query("select a.district_id,a.district_name,b.division_id,b.division_name from districts a join divisions b on a.division_id = b.division_id order by b.division_name ASC")->getResult();
           
             $data['classes1'] =   $this->db->query("select a.*,b.* from contractor_class a join contractor_category b on a.category_id = b.category_id order by a.maxi DESC")->getResult();
             
      /*$data['subworktype'] =  $reportModel->fetchData('work_type');
      $data['subworktype'] =  $reportModel->fetchData('work_type');
      $data['appVariables'] =  $reportModel->fetchData('appVariables');*/
      
      
      
      
                  
          echo view('common/header',$data);
        echo view('settings/home',$data);
        echo view('common/footer',$data);
    }

    public function updateDistrict(){

      $request = \Config\Services::request();
     $postData = $request->getPost();
    //  pr($postData);
if($postData['district'] && $postData['division']){
     $data = [      
      'division_id'  => $postData['division']
      ];



//$result = $this->GoModel->update($data);
$result = $this->db->table('districts')->where('district_id',$postData['district'])->set($data)->update();
    
}
echo "true";     

    }



   public function updatesubworktype() {
    $request = \Config\Services::request();
    $postData = $request->getPost();

    if (
        isset($postData['swtid']) &&
        isset($postData['wtid']) &&
        isset($postData['swt_code']) &&
        isset($postData['swt']) &&
        isset($postData['work_type_main_id'])
    ) {
        $swtid = $postData['swtid'];
        $wtid = $postData['wtid'];
        $swt_code = trim($postData['swt_code']);
        $swt = trim($postData['swt']);
        $work_type_main_id = $postData['work_type_main_id'];

        // Normalize for duplicate check
        $normalizedCode = strtolower($swt_code);
        $normalizedName = strtolower($swt);
        $normalizedMain = strtolower($wtid);

        $duplicate = $this->db->table('work_type')
            ->where('LOWER(TRIM(work_type_sub))', $normalizedName)
            ->where('LOWER(TRIM(work_type_sub_code))', $normalizedCode)
            ->where('LOWER(TRIM(work_type_main))', $normalizedMain)
            ->where('work_type_id !=', $swtid)
            ->countAllResults();

        if ($duplicate > 0) {
            return $this->response->setJSON([
                'status' => 'duplicate',
                'message' => 'This Sub Work Type already exists.'
            ]);
        }

        // Update the record
        $data = [
            'work_type_sub' => $swt,
            'work_type_sub_code' => $swt_code,
            'work_type_main' => $wtid,
            'work_type_main_id' => $work_type_main_id
        ];

        $result = $this->db->table('work_type')
            ->where('work_type_id', $swtid)
            ->update($data);

        if ($result) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Sub Work Type updated successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Update failed.'
            ]);
        }
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Missing required fields.'
        ]);
    }
}





    public function createSWT(){
        $data['worktype'] =  $this->db->query('Select distinct(work_type_main),work_type_main_id from work_type')->getResult();
        echo view('common/header',$data);
        echo view('settings/add_SWT',$data);
        echo view('common/footer',$data);
    }
    
public function createworktype()
{
    $request = \Config\Services::request();
    $postData = $request->getPost();

    if (!empty($postData['work_type_main'])) {
        // Normalize input: trim and lowercase for duplicate check
        $workTypeInput = trim($postData['work_type_main']);
        $normalizedInput = strtolower($workTypeInput);

        // Check for duplicates
        $builder = $this->db->table('work_type_main_category');
        $builder->select('work_type_main');
        $builder->where('LOWER(TRIM(work_type_main))', $normalizedInput);
        $query = $builder->get();

        if ($query->getNumRows() > 0) {
            return $this->response->setJSON(['status' => 'duplicate']);
        } else {
            // Insert original value (preserving original casing)
            $data = [
                'work_type_main' => $workTypeInput
            ];

            if ($this->db->table('work_type_main_category')->insert($data)) {
                return $this->response->setJSON(['status' => 'success']);
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Insert failed.']);
            }
        }
    } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Input is empty.']);
    }
}



public function createservicetype(){
    $request = \Config\Services::request();
    $postData = $request->getPost();

    if (!empty($postData['service_type_main'])) {
        // Normalize input (trim and lowercase)
        $serviceNameInput = trim($postData['service_type_main']);
        $normalizedInput = strtolower($serviceNameInput);

        // Check for duplicate
        $builder = $this->db->table('tender_service_type');
        $builder->select('service_type_main');
        $builder->where('LOWER(TRIM(service_type_main))', $normalizedInput);
        $query = $builder->get();

        if ($query->getNumRows() > 0) {
            return $this->response->setJSON(['status' => 'duplicate']);
        } else {
            // Insert new entry
            $data = [
                'service_type_main' => $serviceNameInput
            ];

            if ($this->db->table('tender_service_type')->insert($data)) {
                return $this->response->setJSON(['status' => 'success']);
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Database insert failed']);
            }
        }
    } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Service type input is empty']);
    }
}



public function createschemetype()
{
    $request = \Config\Services::request();
    $postData = $request->getPost();

    if (!empty($postData['scheme_type_main'])) {
        // Normalize input
        $schemeNameInput = trim($postData['scheme_type_main']);
        $normalizedInput = strtolower($schemeNameInput);

        // Check for duplicates
        $builder = $this->db->table('scheme');
        $builder->select('Sname');
        $builder->where('LOWER(TRIM(Sname))', $normalizedInput);
        $query = $builder->get();

        if ($query->getNumRows() > 0) {
            // Duplicate found
            return $this->response->setJSON(['status' => 'duplicate']);
        } else {
            // Insert
            $data = [
                'Sname' => $schemeNameInput
            ];

            if ($this->db->table('scheme')->insert($data)) {
                return $this->response->setJSON(['status' => 'success']);
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Insert failed.']);
            }
        }
    } else {
        // Invalid input
        return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid input.']);
    }
}





public function createcategorytype()
{
    $request = \Config\Services::request();
    $postData = $request->getPost();

    if (!empty($postData['category_type_main'])) {
        // Normalize input: trim and lowercase
        $categoryNameInput = trim($postData['category_type_main']);
        $normalizedInput = strtolower($categoryNameInput);

        // Check for duplicate entry
        $builder = $this->db->table('tender_category_type');
        $builder->select('category_type_main');
        $builder->where('LOWER(TRIM(category_type_main))', $normalizedInput);
        $query = $builder->get();

        if ($query->getNumRows() > 0) {
            // Duplicate found
            return $this->response->setJSON(['status' => 'duplicate']);
        } else {
            // Insert new value
            $data = [
                'category_type_main' => $categoryNameInput
            ];

            if ($this->db->table('tender_category_type')->insert($data)) {
                return $this->response->setJSON(['status' => 'success']);
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Insert failed.']);
            }
        }
    } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Category input is empty.']);
    }
}







public function updateworktype() {
    $request = \Config\Services::request();
    $postData = $request->getPost();

    if (isset($postData['wtid']) && isset($postData['work_type_main'])) {
        $wtid = $postData['wtid'];
        $workTypeMain = trim($postData['work_type_main']);

        // Check for duplicates (excluding the current row)
        $duplicate = $this->db->table('work_type_main_category')
            ->where('work_type_main', $workTypeMain)
            ->where('work_type_main_id !=', $wtid)
            ->countAllResults();

        if ($duplicate > 0) {
            echo "duplicate"; // Duplicate exists
            return;
        }

        // Proceed to update
        $data = ['work_type_main' => $workTypeMain];
        $result = $this->db->table('work_type_main_category')
            ->where('work_type_main_id', $wtid)
            ->update($data);

        echo $result ? "true" : "false";
    } else {
        echo "false";
    }
}



public function updateservicetype() {
    $request = \Config\Services::request();
    $postData = $request->getPost();

    if (isset($postData['stid']) && isset($postData['service_type_main'])) {
        $stid = $postData['stid'];
        $serviceTypeMain = trim($postData['service_type_main']);

        // Check for duplicate entry (excluding current record)
        $duplicate = $this->db->table('tender_service_type')
            ->where('service_type_main', $serviceTypeMain)
            ->where('service_type_main_id !=', $stid)
            ->countAllResults();

        if ($duplicate > 0) {
            echo "duplicate";  // Duplicate name exists
            return;
        }

        // No duplicates - proceed with update
        $data = ['service_type_main' => $serviceTypeMain];
        $result = $this->db->table('tender_service_type')
            ->where('service_type_main_id', $stid)
            ->update($data);

        echo $result ? "true" : "false";
    } else {
        echo "false";
    }
}



public function updatecategorytype() {
    $request = \Config\Services::request();
    $postData = $request->getPost();

    if (isset($postData['ctid']) && isset($postData['category_type_main'])) {
        $ctid = $postData['ctid'];
        $categoryTypeMain = trim($postData['category_type_main']);

        // Check for duplicates (excluding the current row)
        $duplicate = $this->db->table('tender_category_type')
            ->where('category_type_main', $categoryTypeMain)
            ->where('category_type_main_id !=', $ctid)
            ->countAllResults();

        if ($duplicate > 0) {
            echo "duplicate"; // Duplicate exists
            return;
        }

        // Proceed to update
        $data = ['category_type_main' => $categoryTypeMain];
        $result = $this->db->table('tender_category_type')
            ->where('category_type_main_id', $ctid)
            ->update($data);

        echo $result ? "true" : "false";
    } else {
        echo "false";
    }
}


public function updateschemetype() {
    $request = \Config\Services::request();
    $postData = $request->getPost();

    if (isset($postData['Sid']) && isset($postData['Sname'])) {
        $sid = $postData['Sid'];
        $sname = trim($postData['Sname']);

        // Check for duplicate Sname (excluding the current record)
        $duplicate = $this->db->table('scheme')
            ->where('Sname', $sname)
            ->where('Sid !=', $sid) 
            ->countAllResults();

        if ($duplicate > 0) {
            echo "duplicate"; // Custom response for duplicate
            return;
        }

        // Update since no duplicate exists
        $data = ['Sname' => $sname];
        $result = $this->db->table('scheme')
            ->where('Sid', $sid)
            ->update($data);

        echo $result ? "true" : "false";
    } else {
        echo "false";
    }
}





// public function createsubworktype() {
//     $request = \Config\Services::request();
//     $postData = $request->getPost();

//     // Ensure the required fields are present
//     if (isset($postData['wtid']) && isset($postData['work_type_main']) && isset($postData['work_type_sub'])) {
//         // Prepare data for insertion (work_type_id is auto-increment, no need to handle manually)
//         $data = [
//             'work_type_main' => $postData['work_type_main'],  // Storing the work type main value
//             'work_type_sub' => $postData['work_type_sub'],  // Sub work type name
//             'work_type_main_id' => $postData['wtid']  // Storing the selected work type main ID
//         ];

//         // Insert the new record into the database
//         $result = $this->db->table('work_type')->insert($data);

//         if ($result) {
//             echo "true";  // Insertion successful
//         } else {
//             echo "false";  // Insertion failed
//         }
//     } else {
//         echo "false";  // Missing required fields
//     }
// }



public function createsubworktype()
{
    $request = \Config\Services::request();
    $postData = $request->getPost();

    // Proper validation: check each field individually
    if (
        !empty($postData['work_type_sub']) &&
        !empty($postData['work_type_sub_code']) &&
        !empty($postData['work_type_main']) &&
        !empty($postData['work_type_main_id'])
    ) {
        $subWorkType     = trim($postData['work_type_sub']);
        $subWorkTypeCode = trim($postData['work_type_sub_code']);
        $workTypeMain    = trim($postData['work_type_main']);
        $workTypeMainId  = trim($postData['work_type_main_id']);

        // Normalize for duplicate check
        $normalizedCode = strtolower($subWorkTypeCode);
        $normalizedName = strtolower($subWorkType);
        $normalizedMain = strtolower($workTypeMain);

        // Duplicate check on combination: sub name + sub code + main type
        $duplicate = $this->db->table('work_type')
            ->where('LOWER(TRIM(work_type_sub))', $normalizedName)
            ->where('LOWER(TRIM(work_type_sub_code))', $normalizedCode)
            ->where('LOWER(TRIM(work_type_main))', $normalizedMain)
            ->countAllResults();

        if ($duplicate > 0) {
            return $this->response->setJSON(['status' => 'duplicate']);
        }

        // Insert if no duplicate found
        $data = [
            'work_type_sub'      => $subWorkType,
            'work_type_sub_code' => $subWorkTypeCode,
            'work_type_main'     => $workTypeMain,
            'work_type_main_id'  => $workTypeMainId,  // Assuming foreign key or relation
        ];

        if ($this->db->table('work_type')->insert($data)) {
            return $this->response->setJSON(['status' => 'success']);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Database insert failed'
            ]);
        }

    } else {
        // If any field is missing
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Missing required fields'
        ]);
    }
}

    // =====================================================================================
    // General Configuration (branding, contact, letters, number prefixes) - see Helpers/branding_helper.php
    // =====================================================================================

    private function jsonOut(array $data, int $status = 200)
    {
        return $this->response->setStatusCode($status)->setJSON($data);
    }

    private function cfgState(string $key): array
    {
        $field = cfgCatalogue()[$key];
        $value = cfg($key);
        return [
            'ok'      => true,
            'key'     => $key,
            'value'   => $value,
            'default' => (string) $field['default'],
            'changed' => $value !== (string) $field['default'],
            'image'   => $field['type'] === 'image' ? base_url(cfgImagePath($key)) : null,
        ];
    }

    /** Removes an uploaded branding picture from disk (never a shipped default). */
    private function dropUploadedImage(string $key): void
    {
        $path = ltrim(cfgOverrides()[$key] ?? '', '/');
        if ($path !== '' && strpos($path, 'images/branding/') === 0) {
            if (is_file(ROOTPATH . $path)) {
                @unlink(ROOTPATH . $path);
            }
            if (is_file(ROOTPATH . 'public/' . $path)) {
                @unlink(ROOTPATH . 'public/' . $path);
            }
            if (is_file(FCPATH . $path)) {
                @unlink(FCPATH . $path);
            }
        }
    }

    public function saveGeneralSetting()
    {
        $key = (string) $this->request->getPost('key');
        $field = cfgCatalogue()[$key] ?? null;
        if ($field === null) {
            return $this->jsonOut(['ok' => false, 'message' => 'Unknown setting.'], 422);
        }
        $userId = (int) $this->session->get('id');

        if ($field['type'] === 'image') {
            $file = $this->request->getFile('file');
            if (! $file || ! $file->isValid() || $file->hasMoved()) {
                return $this->jsonOut(['ok' => false, 'message' => 'Choose a picture to upload.'], 422);
            }
            if ($file->getSize() > 2 * 1024 * 1024) {
                return $this->jsonOut(['ok' => false, 'message' => 'The picture must be 2 MB or smaller.'], 422);
            }
            $allowed = ['png' => IMAGETYPE_PNG, 'jpg' => IMAGETYPE_JPEG, 'jpeg' => IMAGETYPE_JPEG, 'webp' => IMAGETYPE_WEBP];
            $ext = strtolower($file->getClientExtension());
            $tmp = $file->getTempName();
            $isIco = false;
            if ($key === 'brand.favicon' && $ext === 'ico') {
                $head = (string) file_get_contents($tmp, false, null, 0, 4);
                $isIco = ($head === "\x00\x00\x01\x00");
            }
            if (! $isIco) {
                $info = isset($allowed[$ext]) ? @getimagesize($tmp) : false;
                if (! $info || $info[2] !== $allowed[$ext]) {
                    return $this->jsonOut(['ok' => false, 'message' => 'Use a real PNG, JPG or WebP picture' . ($key === 'brand.favicon' ? ' (or ICO)' : '') . '.'], 422);
                }
            }
            $targetDirs = array_unique([
                ROOTPATH . 'images/branding/',
                ROOTPATH . 'public/images/branding/',
                FCPATH . 'images/branding/'
            ]);
            $name = preg_replace('/[^a-z0-9]+/', '_', strtolower($key)) . '_' . time() . '.' . $ext;
            $moved = false;
            $savedIn = '';

            foreach ($targetDirs as $d) {
                if (! is_dir($d)) {
                    @mkdir($d, 0755, true);
                }
                if (! $moved && $file->isValid() && ! $file->hasMoved()) {
                    if (@$file->move($d, $name)) {
                        $moved = true;
                        $savedIn = $d;
                    }
                }
            }
            if (! $moved) {
                return $this->jsonOut(['ok' => false, 'message' => 'The picture could not be saved. Please check directory permissions.'], 500);
            }
            foreach ($targetDirs as $d) {
                if ($d !== $savedIn && is_file($savedIn . $name) && ! is_file($d . $name)) {
                    @copy($savedIn . $name, $d . $name);
                }
            }
            $this->dropUploadedImage($key);
            cfgStore($key, 'images/branding/' . $name, $userId);
            return $this->jsonOut($this->cfgState($key) + ['message' => 'Logo uploaded and saved successfully!']);
        }

        [$ok, $message, $clean] = cfgValidate($key, (string) $this->request->getPost('value'));
        if (! $ok) {
            return $this->jsonOut(['ok' => false, 'message' => $message], 422);
        }
        cfgStore($key, $clean, $userId);
        return $this->jsonOut($this->cfgState($key) + ['message' => 'Saved.']);
    }

    public function resetGeneralSetting()
    {
        $key = (string) $this->request->getPost('key');
        if (! isset(cfgCatalogue()[$key])) {
            return $this->jsonOut(['ok' => false, 'message' => 'Unknown setting.'], 422);
        }
        $this->dropUploadedImage($key);
        cfgReset($key);
        return $this->jsonOut($this->cfgState($key) + ['message' => 'Back to the default.']);
    }

    /**
     * Resilient brand image delivery fallback for IIS.
     * When IIS rewrites missing /images/branding/ requests to index.php, this serves the file
     * from public/images/branding/ or other candidate folders with 200 OK.
     */
    public function serveBrandImage(string $filename = '')
    {
        $filename = basename($filename);
        if ($filename === '') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $candidates = [
            ROOTPATH . 'public/images/branding/' . $filename,
            ROOTPATH . 'images/branding/' . $filename,
            FCPATH . 'images/branding/' . $filename,
            WRITEPATH . 'uploads/branding/' . $filename,
        ];

        $filePath = null;
        foreach ($candidates as $cand) {
            if (is_file($cand)) {
                $filePath = $cand;
                break;
            }
        }

        if ($filePath === null) {
            // Check default tipslogo
            if (is_file(ROOTPATH . 'images/tipslogo.png')) {
                $filePath = ROOTPATH . 'images/tipslogo.png';
            } elseif (is_file(ROOTPATH . 'public/images/tipslogo.png')) {
                $filePath = ROOTPATH . 'public/images/tipslogo.png';
            } elseif (is_file(FCPATH . 'images/tipslogo.png')) {
                $filePath = FCPATH . 'images/tipslogo.png';
            }
        }

        if ($filePath === null || ! is_file($filePath)) {
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="160" height="80" viewBox="0 0 160 80"><rect width="100%" height="100%" fill="#f8fafc" stroke="#cbd5e1" stroke-width="1" rx="6"/><text x="50%" y="45%" dominant-baseline="middle" text-anchor="middle" fill="#64748b" font-family="sans-serif" font-size="13" font-weight="bold">Pixous Logo</text><text x="50%" y="70%" dominant-baseline="middle" text-anchor="middle" fill="#94a3b8" font-family="sans-serif" font-size="10">Upload to replace</text></svg>';
            return $this->response->setHeader('Content-Type', 'image/svg+xml')->setBody($svg);
        }

        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $mimes = [
            'png'  => 'image/png',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'gif'  => 'image/gif',
            'ico'  => 'image/x-icon',
            'svg'  => 'image/svg+xml',
        ];
        $mime = $mimes[$ext] ?? 'image/png';

        $body = (string) file_get_contents($filePath);
        return service('response')
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Length', (string) strlen($body))
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody($body);
    }

    // =====================================================================================
    // Dependent Configuration: values that belong to a parent value
    //   District  -> Division      Sub Work Type -> Work Type      Caste -> Community
    // =====================================================================================

    private function dependentDefs(): array
    {
        return [
            'district' => [
                'label' => 'District', 'parentLabel' => 'Division',
                'table' => 'districts', 'id' => 'district_id', 'name' => 'district_name', 'code' => 'district_code', 'parentCol' => 'division_id', 'active' => 'active_status',
                'parents' => ['table' => 'divisions', 'id' => 'division_id', 'name' => 'division_name', 'where' => null],
            ],
            'subworktype' => [
                'label' => 'Sub Work Type', 'parentLabel' => 'Work Type',
                'table' => 'work_type', 'id' => 'work_type_id', 'name' => 'work_type_sub', 'code' => 'work_type_sub_code', 'parentCol' => 'work_type_main_id', 'active' => 'active_status',
                'parents' => ['table' => 'work_type_main_category', 'id' => 'work_type_main_id', 'name' => 'work_type_main', 'where' => null],
            ],
            'caste' => [
                'label' => 'Caste', 'parentLabel' => 'Community',
                'table' => 'caste', 'id' => 'caste_id', 'name' => 'caste_name', 'code' => null, 'parentCol' => 'community_id', 'active' => 'active_status',
                'parents' => ['table' => 'community', 'id' => 'community_id', 'name' => 'community_name', 'where' => ['community_status' => 1]],
            ],
        ];
    }

    private function dependentParents(array $def): array
    {
        $p = $def['parents'];
        if ($p['table'] === 'work_type_main_category') {
            // The tender forms take their Work Type list from work_type itself (e.g. "General" = id 1 with its sub types), while the
            // master list has other ids. Use the ids the sub types really hang on, plus master entries that have no sub type yet.
            return $this->db->query(
                'SELECT work_type_main_id AS id, work_type_main AS name FROM work_type GROUP BY work_type_main_id, work_type_main '
                . 'UNION SELECT m.work_type_main_id, m.work_type_main FROM work_type_main_category m '
                . 'WHERE LOWER(TRIM(m.work_type_main)) NOT IN (SELECT LOWER(TRIM(work_type_main)) FROM work_type) ORDER BY name'
            )->getResultArray();
        }
        $q = $this->db->table($p['table'])->select($p['id'] . ' AS id, ' . $p['name'] . ' AS name')->orderBy($p['name'], 'ASC');
        if ($p['where']) {
            $q->where($p['where']);
        }
        return $q->get()->getResultArray();
    }

    public function dependentList()
    {
        $defs = $this->dependentDefs();
        $cat = (string) $this->request->getGet('category');
        if (! isset($defs[$cat])) {
            return $this->jsonOut(['ok' => false, 'message' => 'Unknown category.'], 422);
        }
        $def = $defs[$cat];
        $parent = (int) $this->request->getGet('parent');
        $out = ['ok' => true, 'parentLabel' => $def['parentLabel'], 'hasCode' => (bool) $def['code'], 'parents' => $this->dependentParents($def), 'items' => []];
        if ($parent > 0) {
            $cols = $def['id'] . ' AS id, ' . $def['name'] . ' AS name, ' . $def['active'] . ' AS active' . ($def['code'] ? ', ' . $def['code'] . ' AS code' : '');
            $out['items'] = $this->db->table($def['table'])->select($cols)->where($def['parentCol'], $parent)->orderBy($def['name'], 'ASC')->get()->getResultArray();
            $on = count(array_filter($out['items'], fn($i) => (int) $i['active'] === 1));
            $out['counts'] = ['active' => $on, 'inactive' => count($out['items']) - $on];
        }
        return $this->jsonOut($out);
    }

    /** Activate / deactivate a dependent value. Inactive values disappear from the pick-lists used for NEW selections; records that already use them are untouched. */
    public function setDependentStatus()
    {
        $defs = $this->dependentDefs();
        $cat = (string) $this->request->getPost('category');
        if (! isset($defs[$cat])) {
            return $this->jsonOut(['ok' => false, 'message' => 'Unknown category.'], 422);
        }
        $def = $defs[$cat];
        $id = (int) $this->request->getPost('id');
        $active = (int) $this->request->getPost('active') === 1 ? 1 : 0;
        if ($id <= 0 || $this->db->table($def['table'])->where($def['id'], $id)->countAllResults() === 0) {
            return $this->jsonOut(['ok' => false, 'message' => 'That record no longer exists.'], 404);
        }
        $this->db->table($def['table'])->where($def['id'], $id)->update([$def['active'] => $active]);
        return $this->jsonOut(['ok' => true, 'message' => $def['label'] . ($active ? ' activated.' : ' deactivated. It is hidden from new selections; existing records keep it.')]);
    }

    public function saveDependent()
    {
        $defs = $this->dependentDefs();
        $cat = (string) $this->request->getPost('category');
        if (! isset($defs[$cat])) {
            return $this->jsonOut(['ok' => false, 'message' => 'Unknown category.'], 422);
        }
        $def = $defs[$cat];
        $id = (int) $this->request->getPost('id');
        $parent = (int) $this->request->getPost('parent');
        $name = trim(preg_replace('/\s+/u', ' ', (string) $this->request->getPost('name')));
        $code = trim((string) $this->request->getPost('code'));

        $parents = array_column($this->dependentParents($def), 'name', 'id');
        if (! isset($parents[$parent])) {
            return $this->jsonOut(['ok' => false, 'message' => 'Choose the ' . strtolower($def['parentLabel']) . ' first.'], 422);
        }
        if ($name === '' || mb_strlen($name) > 100) {
            return $this->jsonOut(['ok' => false, 'message' => 'Enter a name of up to 100 characters.'], 422);
        }
        if ($def['code']) {
            if (($cat === 'subworktype' && $code === '') || mb_strlen($code) > 10 || ($code !== '' && ! preg_match('/^[A-Za-z0-9_-]+$/', $code))) {
                return $this->jsonOut(['ok' => false, 'message' => 'Enter a short code of letters and digits (up to 10).'], 422);
            }
        }

        // the same name may not appear twice under the same parent
        $dup = $this->db->table($def['table'])->where('LOWER(TRIM(' . $def['name'] . '))', mb_strtolower($name))->where($def['parentCol'], $parent);
        if ($id > 0) {
            $dup->where($def['id'] . ' !=', $id);
        }
        if ($dup->countAllResults() > 0) {
            return $this->jsonOut(['ok' => false, 'message' => 'That name already exists under this ' . strtolower($def['parentLabel']) . '.'], 409);
        }

        $row = [$def['name'] => $name, $def['parentCol'] => $parent];
        if ($def['code']) {
            $row[$def['code']] = $code;
        }
        if ($cat === 'subworktype') {
            $row['work_type_main'] = $parents[$parent];            // the table also keeps the work type's name
        }
        if ($cat === 'caste') {
            $row['community_name'] = $parents[$parent];            // the table also keeps the community's name
        }

        if ($id > 0) {
            if ($this->db->table($def['table'])->where($def['id'], $id)->countAllResults() === 0) {
                return $this->jsonOut(['ok' => false, 'message' => 'That record no longer exists.'], 404);
            }
            $this->db->table($def['table'])->where($def['id'], $id)->update($row);
            return $this->jsonOut(['ok' => true, 'message' => $def['label'] . ' updated.']);
        }

        if ($cat === 'subworktype') {
            $row += ['created_by' => (int) $this->session->get('id'), 'created_at' => date('Y-m-d H:i:s'), 'status' => 0];   // work_type_id is auto-increment
        } else {
            // districts.district_id and caste.caste_id are not auto-increment: take the next free number
            $row[$def['id']] = (int) ($this->db->table($def['table'])->selectMax($def['id'], 'm')->get()->getRow()->m ?? 0) + 1;
        }
        $this->db->table($def['table'])->insert($row);
        return $this->jsonOut(['ok' => true, 'message' => $def['label'] . ' added.']);
    }

    /**
     * One-click tool: Removes the last digit from all contractor mobile numbers
     * and appends '.test' to contractor emails so testing never contacts real contractors.
     */
    public function truncateContractorContacts()
    {
        if (! $this->session->get('isLoggedIn') || (int) $this->session->get('login_type') !== 1) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // 1. Remove last digit from primary mobile numbers (>= 10 digits)
        $this->db->query("UPDATE contractors 
            SET contractor_mobile = SUBSTRING(TRIM(contractor_mobile), 1, LENGTH(TRIM(contractor_mobile)) - 1) 
            WHERE contractor_mobile IS NOT NULL AND LENGTH(TRIM(contractor_mobile)) >= 10");

        // 2. Remove last digit from alternate mobile numbers (>= 10 digits)
        $this->db->query("UPDATE contractors 
            SET contractor_alt_mobile = SUBSTRING(TRIM(contractor_alt_mobile), 1, LENGTH(TRIM(contractor_alt_mobile)) - 1) 
            WHERE contractor_alt_mobile IS NOT NULL AND LENGTH(TRIM(contractor_alt_mobile)) >= 10");

        // 3. Invalidate emails to prevent outbound emails
        $this->db->query("UPDATE contractors 
            SET contractor_email = CONCAT(contractor_email, '.test') 
            WHERE contractor_email IS NOT NULL AND contractor_email != '' AND contractor_email NOT LIKE '%.test'");

        return $this->jsonOut([
            'ok' => true,
            'message' => 'Successfully removed the last digit of all contractor phone numbers and disabled real email delivery (.test appended).'
        ]);
    }

}
