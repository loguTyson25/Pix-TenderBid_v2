<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class ApiTenderAwardController extends Controller
{
    protected $db;
    protected $request;

    public function __construct()
    {
        $this->db      = \Config\Database::connect();
        $this->request = \Config\Services::request();
        helper('tender');
    }

    /* =====================================================
       COMMON ENCRYPT / DECRYPT
    ===================================================== */
    private function decryptIfNeeded($value)
    {
        if (!empty($value) && !is_numeric($value)) {
            return $this->encrypt_decrypt('DECRYPT', $value);
        }
        return $value;
    }

    public function encrypt_decrypt($action, $string)
    {
        $action = strtoupper($action);
        $encrypt_method = "AES-256-CBC";
        [$secret_key, $secret_iv] = aesSecrets();
        /* iv: see aesSecrets() */

        $key = hash('sha256', $secret_key);
        $iv  = substr(hash('sha256', $secret_iv), 0, 16);

        if ($action == 'ENCRYPT') {
            return strrev(base64_encode(
                openssl_encrypt($string, $encrypt_method, $key, 0, $iv)
            ));
        }

        if ($action == 'DECRYPT') {
            return openssl_decrypt(
                base64_decode(strrev($string)),
                $encrypt_method,
                $key,
                0,
                $iv
            );
        }

        return false;
    }

    /* =====================================================
       MAIN TENDER AWARD API
    ===================================================== */
    public function index()
{
    $postData = $this->request->getPost();

    $fdateInput = $postData['Fdate'] ?? '';
    $tdateInput = $postData['Tdate'] ?? '';

    $fdate = $fdateInput ? DBformatDateYMD($fdateInput) : '';
    $Tdate = $tdateInput ? DBformatDateYMD($tdateInput) : '';

    $datefilterQuery = "";
    if ($fdate && $Tdate) {
        $datefilterQuery = " 
            AND DATE(si.created_at) >= " . $this->db->escape($fdate) . "
            AND DATE(si.created_at) <= " . $this->db->escape($Tdate);
    }

    $baseUrl = rtrim(base_url(), '/') . '/';

    $sql = "
        SELECT DISTINCT a.*,
              co.*,
              cst.*,
              a.tender_id,
              b.govt_order_id, b.govt_order_name, b.go_number,
              b.go_amount, b.go_final_amount, b.go_date,
              b.go_no_work AS Go_no_works,
              b.go_package_number AS go_package_count,
              c.division_id, c.division_name,
              d.district_id, d.district_name,
              e.work_type_id, e.work_type_main, e.work_type_sub,
              f.bid_type,
              dep.department_id AS dept_id,
              dep.department_name,
              dep.department_abv AS dept_code,
              a.work_Service_type AS service_type_main,
              a.work_type_cat AS category_type_main,
              ccc.category_name AS con_category,
              cccl.class_name,
              cond.division_name AS con_division,
              cdi.district_name AS con_district,
              si.created_at AS Tender_Awarded_Date,
              COALESCE(sd.Sname, 'No Scheme Assigned') AS TSchemeName,
              COALESCE(sd.Scode, 'No Scheme Assigned') AS TSchemeCode,
              COALESCE(sd.Sid, 'No Scheme Assigned') AS TSchemeID,

              IF(taw.wo_signed_doc IS NOT NULL AND taw.wo_signed_doc != '',
                  CONCAT('$baseUrl', taw.wo_signed_doc),
                  'not upload') AS workorder

        FROM tender_initiation a
        JOIN govt_orders b ON a.tender_govt_id = b.govt_order_id
        JOIN divisions c ON a.tender_division = c.division_id
        JOIN districts d ON a.tender_district = d.district_id
        JOIN work_type e ON a.work_type_sub_cat_id = e.work_type_id
        JOIN bid_type f ON a.tender_bid_type = f.bid_type_id
        LEFT JOIN tender_session_info si ON a.tender_initiation_id = si.tender_id
        LEFT JOIN contractors co ON si.contractor_id = co.contractor_id
        LEFT JOIN departments dep ON b.department_id = dep.department_id
        LEFT JOIN divisions cond ON co.contractor_division = cond.division_id
        LEFT JOIN districts cdi ON co.contractor_district = cdi.district_id
        LEFT JOIN contractor_category ccc ON co.contractor_category = ccc.category_id
        LEFT JOIN contractor_class cccl ON co.contractor_class = cccl.class_id
        LEFT JOIN contractor_submitted_tenders cst 
            ON co.contractor_id = cst.contractor_id 
            AND a.tender_initiation_id = cst.tender_id
        LEFT JOIN tenderawared_doc taw ON a.tender_initiation_id = taw.tender_initiation
        LEFT JOIN scheme sd ON a.SchemeName = sd.Sid

        WHERE si.session_step_name = 'tender_award'
          AND co.contractor_name IS NOT NULL
          AND co.contractor_email IS NOT NULL
          $datefilterQuery
    ";

    // Optional paging (the default response is unchanged): send limit (1-1000) and page (1,2,...) to receive the data in pieces.
    $limit = (int) ($postData['limit'] ?? $this->request->getGet('limit') ?? 0);
    $page  = max(1, (int) ($postData['page'] ?? $this->request->getGet('page') ?? 1));
    if ($limit > 0) {
        $limit = min($limit, 1000);
        $sql .= ' ORDER BY si.created_at DESC, si.session_info_id DESC LIMIT ' . (($page - 1) * $limit) . ', ' . $limit;
    }
    $tenders = $this->db->query($sql)->getResultArray();

    // 🔓 Decrypt safely
    if (!empty($tenders)) {
        foreach ($tenders as $key => $row) {

            $fieldsToDecrypt = [
                'contractor_quote_percentage',
                'contractor_tender_quote_final_amount',
                'security_deposit_amount',
                'security_deposit_amount_info'
            ];

            foreach ($fieldsToDecrypt as $field) {
                if (!empty($row[$field]) && !is_numeric($row[$field])) {
                    $tenders[$key][$field] =
                        $this->encrypt_decrypt('DECRYPT', $row[$field]);
                }
            }
        }
    }

    return $this->response->setJSON([
        'status'  => !empty($tenders),
        'message' => !empty($tenders)
                        ? 'Tender Award Data retrieved Successfully'
                        : 'No Data Found',
        'data'    => $tenders
    ] + ($limit > 0 ? ['page' => $page, 'limit' => $limit, 'count' => count($tenders)] : []));
}

// public function index()
// {
//     $postData = $this->request->getPost();

//     $fdateInput = $postData['Fdate'] ?? '';
//     $tdateInput = $postData['Tdate'] ?? '';

//     $fdate = $fdateInput ? DBformatDateYMD($fdateInput) : '';
//     $tdate = $tdateInput ? DBformatDateYMD($tdateInput) : '';

//     $datefilterQuery = "";
//     if (!empty($fdate) && !empty($tdate)) {

//         // Use full datetime range instead of DATE()
//         $fromDateTime = $fdate . " 00:00:00";
//         $toDateTime   = $tdate . " 23:59:59";

//         $datefilterQuery = "
//             AND si.created_at >= " . $this->db->escape($fromDateTime) . "
//             AND si.created_at <= " . $this->db->escape($toDateTime);
//     }

//     $baseUrl = rtrim(base_url(), '/') . '/';

//     $sql = "
//         SELECT 
//             a.*,
//             co.*,
//             cst.*,

//             b.govt_order_id, b.govt_order_name, b.go_number,
//             b.go_amount, b.go_final_amount, b.go_date,
//             b.go_no_work AS Go_no_works,
//             b.go_package_number AS go_package_count,

//             c.division_id, c.division_name,
//             d.district_id, d.district_name,

//             e.work_type_id, e.work_type_main, e.work_type_sub,
//             f.bid_type,

//             dep.department_id AS dept_id,
//             dep.department_name,
//             dep.department_abv AS dept_code,

//             a.work_Service_type AS service_type_main,
//             a.work_type_cat AS category_type_main,

//             ccc.category_name AS con_category,
//             cccl.class_name,

//             cond.division_name AS con_division,
//             cdi.district_name AS con_district,

//             si.created_at AS Tender_Awarded_Date,

//             COALESCE(sd.Sname, 'No Scheme Assigned') AS TSchemeName,
//             COALESCE(sd.Scode, 'No Scheme Assigned') AS TSchemeCode,
//             COALESCE(sd.Sid, 'No Scheme Assigned') AS TSchemeID,

//             IF(taw.wo_signed_doc IS NOT NULL AND taw.wo_signed_doc != '',
//               CONCAT('$baseUrl', taw.wo_signed_doc),
//               'not upload') AS workorder

//         FROM tender_initiation a

//         INNER JOIN govt_orders b 
//             ON a.tender_govt_id = b.govt_order_id

//         INNER JOIN divisions c 
//             ON a.tender_division = c.division_id

//         INNER JOIN districts d 
//             ON a.tender_district = d.district_id

//         INNER JOIN work_type e 
//             ON a.work_type_sub_cat_id = e.work_type_id

//         INNER JOIN bid_type f 
//             ON a.tender_bid_type = f.bid_type_id

//         LEFT JOIN tender_session_info si 
//             ON si.tender_id = a.tender_initiation_id

//         LEFT JOIN contractors co 
//             ON co.contractor_id = si.contractor_id

//         LEFT JOIN contractor_submitted_tenders cst 
//             ON cst.contractor_id = co.contractor_id
//             AND cst.tender_id = a.tender_initiation_id

//         LEFT JOIN departments dep 
//             ON dep.department_id = b.department_id

//         LEFT JOIN divisions cond 
//             ON cond.division_id = co.contractor_division

//         LEFT JOIN districts cdi 
//             ON cdi.district_id = co.contractor_district

//         LEFT JOIN contractor_category ccc 
//             ON ccc.category_id = co.contractor_category

//         LEFT JOIN contractor_class cccl 
//             ON cccl.class_id = co.contractor_class

//         LEFT JOIN tenderawared_doc taw 
//             ON taw.tender_initiation = a.tender_initiation_id

//         LEFT JOIN scheme sd 
//             ON sd.Sid = a.SchemeName

//         WHERE si.session_step_name = 'tender_award'
//         AND co.contractor_name IS NOT NULL
//         AND co.contractor_email IS NOT NULL
//         $datefilterQuery
//     ";

//     $tenders = $this->db->query($sql)->getResultArray();

//     // 🔓 Safe Decryption
//     if (!empty($tenders)) {

//         $fieldsToDecrypt = [
//             'contractor_quote_percentage',
//             'contractor_tender_quote_final_amount',
//             'security_deposit_amount',
//             'security_deposit_amount_info'
//         ];

//         foreach ($tenders as $key => $row) {
//             foreach ($fieldsToDecrypt as $field) {

//                 if (isset($row[$field]) && 
//                     !empty($row[$field]) && 
//                     !is_numeric($row[$field])) {

//                     $tenders[$key][$field] =
//                         $this->encrypt_decrypt('DECRYPT', $row[$field]);
//                 }
//             }
//         }
//     }

//     return $this->response->setJSON([
//         'status'  => !empty($tenders),
//         'message' => !empty($tenders)
//                         ? 'Tender Award Data retrieved Successfully'
//                         : 'No Data Found',
//         'data'    => $tenders
//     ]);
// }



    /* =====================================================
       DIVISION + DISTRICT
    ===================================================== */
    public function getdivisionbydis()
    {
        $divisions = $this->db->table('divisions')->get()->getResultArray();

        foreach ($divisions as &$div) {
            $div['Districts'] = $this->db
                ->table('districts')
                ->where('division_id', $div['division_id'])
                ->get()
                ->getResultArray();
        }

        return $this->response->setJSON([
            'status'  => !empty($divisions),
            'message' => !empty($divisions) ? 'Division retrieved Successfully' : 'No Data Found',
            'data'    => $divisions
        ]);
    }

    /* =====================================================
       DEPARTMENT LIST
    ===================================================== */
    public function getDeptment()
    {
        $departments = $this->db->table('departments')->get()->getResultArray();

        return $this->response->setJSON([
            'status'  => !empty($departments),
            'message' => !empty($departments) ? 'Departments retrieved Successfully' : 'No Data Found',
            'data'    => $departments
        ]);
    }

    /* =====================================================
       SCHEME LIST
    ===================================================== */
    public function schemeDetails()
    {
        $scheme = $this->db->table('scheme')->get()->getResultArray();

        return $this->response->setJSON([
            'status'  => !empty($scheme),
            'message' => !empty($scheme) ? 'Scheme retrieved Successfully' : 'No Data Found',
            'data'    => $scheme
        ]);
    }
}
