# Pix-TenderBid Web — Unit Test Document

**Project:** `Pix-TenderBid_Web` (CodeIgniter 4 / PHP)  
**Test Framework:** PHPUnit `^9.1` (`CodeIgniter\Test\CIUnitTestCase`, `FeatureTestTrait`)  
**Configuration:** `phpunit.xml.dist` | `composer.json`

---

## 1. Purpose & Scope

This document defines the unit test specification, test cases, mocking boundaries, and executable PHPUnit skeletons for the core backend helpers, controllers, routes, and regression fixes in `Pix-TenderBid_Web`:

1. **Branding & Configuration Helper** (`app/Helpers/branding_helper.php`)
2. **Settings & Brand Media Controller** (`app/Controllers/Settings.php`)
3. **Government Orders (GO) & Tender Initiation** (`app/Controllers/TendersController.php`, `app/Views/tender/editGO.php`)
4. **Published Tenders, Reprocessing, Applied Contractors & Award Workflow** (`app/Controllers/TendersController.php`, `app/Config/Routes.php`, `app/Views/tender/*`)
5. **Analytics & Reports Module** (`app/Controllers/ReportsController.php`, `app/Views/reports/*`, `app/Views/common/footer_r.php`)

---

## 2. Test Environment & Execution

### 2.1 Existing Test Setup
- **PHPUnit Version:** `^9.1` (with `fakerphp/faker: ^1.9` and `mikey179/vfsstream: ^1.6` in `require-dev`)
- **Test Bootstrap:** `system/Test/bootstrap.php`
- **Test Suite Directory:** `./tests` (existing smoke test: `tests/unit/HealthTest.php`)
- **Coverage Scope:** `./app` (excluding `./app/Views` and `./app/Config/Routes.php`)

### 2.2 Commands to Run Tests
From the repository root (`d:\GitHub\Pix-TenderBid_Web`):

```bash
# Run the full test suite
vendor/bin/phpunit

# Run via Composer script
composer test

# Run a single unit test file
vendor/bin/phpunit tests/unit/BrandingHelperTest.php

# Generate HTML coverage report (requires Xdebug or PCOV)
vendor/bin/phpunit --coverage-html build/logs/html
```

---

## 3. Unit Test Cases by Module

### 3.1 Branding & General Configuration Helper
**Target File:** `app/Helpers/branding_helper.php`

| Test ID | Function / Method | Scenario & Input | Expected Result |
| :--- | :--- | :--- | :--- |
| **UT-BR-01** | `cfgCatalogue()` | Call `cfgCatalogue()` | Returns non-empty associative array containing `brand.*`, `contact.*`, `documents`/`doc.*`, and `numbering.*` keys with `key`, `group`, `section`, `label`, `type`, `default`. |
| **UT-BR-02** | `cfg(string $key)` | Unoverridden key (e.g. `brand.org_short`) | Returns `'PIXOUS'`. |
| **UT-BR-03** | `cfg(string $key)` | Legacy TAHDCO strings stored in override | Sanitizes `TAHDCO`, `Tamil Nadu Adi Dravidar Housing & Development Corporation`, `தமிழ்நாடு ஆதிதிராவிடர் வீட்டு வசதி மற்றும் மேம்பாட்டு கழகம்`, `tahdco.com`, `tahdcoheadoffice@gmail.com` to Pixous equivalents / empty string. |
| **UT-BR-04** | `brandTitle($title)` | `'TAHDCO - Tender Initiation'` | Replaces leading `TAHDCO` with `cfg('brand.org_short')` (`'PIXOUS - Tender Initiation'`). |
| **UT-BR-05** | `cfgImagePath(string $key)` | Configured path does not exist on disk | Falls back to catalogue default (`images/tipslogo.png` or `images/nodes2.gif`) if found, otherwise returns `'images/tipslogo.png'`. |
| **UT-BR-06** | `cfgValidate()` | Unknown key or `image` type key (`'brand.logo'`) | Returns `[false, 'Unknown setting.', '']`. |
| **UT-BR-07** | `cfgValidate()` | Required field empty (`'brand.app_name'`, `'   '`) vs optional empty (`'contact.website'`, `''`) | Returns `[false, 'This value is required.', '']` for required; `[true, '', '']` for optional. |
| **UT-BR-08** | `cfgValidate()` | Input containing HTML angle brackets (`'<script>'`) | Returns `[false, 'The characters < and > are not allowed.', '']`. |
| **UT-BR-09** | `cfgValidate()` | Color field (`'brand.header_color'`): `'#084298'`, `'#ABCDEF'`, `'red'` | Uppercase `'#ABCDEF'` normalized to `'#abcdef'` (`ok = true`); `'red'` returns `ok = false`. |
| **UT-BR-10** | `cfgValidate()` | Email field (`'contact.email'`): invalid email `'bad@'` | Returns `[false, 'Enter a valid e-mail address.', '']`. |
| **UT-BR-11** | `cfgValidate()` | URL field (`'social.facebook'`): `'#'`, `'https://example.com'`, `'ftp://bad'` | `'#'` and `'https://...'` return `ok = true`; `'ftp://bad'` returns `ok = false`. |
| **UT-BR-12** | `cfgValidate()` | Prefix field (`'numbering.tender_prefix'`): `'PIX_01'`, `'PIX/01'`, 21 chars | `'PIX_01'` passes; `'PIX/01'` and >20 chars return `ok = false`. |
| **UT-BR-13** | `cfgValidate()` | Copyright year regex (`'footer.copyright_year'`): `'2026'`, `'2023-2026'`, `'abcd'` | `'2026'` and `'2023-2026'` pass; `'abcd'` returns `[false, 'This value is not in the expected format.', '']`. |
| **UT-BR-14** | `cfgStore()` / `cfgReset()` | Save non-default value, save default value, reset key | Non-default inserts/updates `appvariables` (`varname = 'cfg.<key>'`); saving default or calling `cfgReset()` deletes row and refreshes `cfgOverrides(true)`. |
| **UT-BR-15** | `aesSecrets()` / `ccavenueConfig()` | Default environment (no overrides) | Returns expected 2-element AES `[key, iv]` array and CCAvenue config keys (`workingKey`, `accessCode`, `merchantId`). |

---

### 3.2 Settings Controller & Brand Image Serving
**Target File:** `app/Controllers/Settings.php`

| Test ID | Method / Endpoint | Scenario & Input | Expected Result |
| :--- | :--- | :--- | :--- |
| **UT-ST-01** | `__construct()` | Unauthenticated or `login_type != 1` accesses `/siteSettings` | Throws `CodeIgniter\Exceptions\PageNotFoundException` (HTTP 404). |
| **UT-ST-02** | `__construct()` | Unauthenticated user accesses `GET /images/branding/test.png` (`serveBrandImage`) | Allowed (bypasses admin guard cleanly). |
| **UT-ST-03** | `saveGeneralSetting()` | Upload file > 2 MB (`2 * 1024 * 1024 + 1` bytes) | Returns HTTP `422` JSON `['ok' => false, 'message' => 'The picture must be 2 MB or smaller.']`. |
| **UT-ST-04** | `saveGeneralSetting()` | Upload spoofed `.png` containing plain text / invalid image bytes | `@getimagesize()` fails; returns HTTP `422` JSON rejecting invalid image format. |
| **UT-ST-05** | `saveGeneralSetting()` | Valid PNG image uploaded for `brand.logo` | Stores file in branding dir, updates `cfg.brand.logo`, returns HTTP `200` with `['ok' => true, 'message' => 'Logo uploaded and saved successfully!']`. |
| **UT-ST-06** | `resetGeneralSetting()` | Valid key `'brand.logo'` vs unknown key `'invalid.key'` | Valid key deletes uploaded image, resets DB override, returns `200`; unknown key returns `422`. |
| **UT-ST-07** | `serveBrandImage()` | Missing image file on disk (`nonexistent_logo_123.png`) and no fallback PNG | Returns HTTP `200` with `Content-Type: image/svg+xml` containing `'Pixous Logo'` SVG fallback (no 404 broken image). |
| **UT-ST-08** | `serveBrandImage()` | Empty filename (`''`) | Throws `PageNotFoundException`. |
| **UT-ST-09** | `dependentList()` | Invalid category (`'unknown'`) vs valid `'district'` with `parent=1` | `'unknown'` returns HTTP `422`; valid returns HTTP `200` with `parents`, `items`, and `counts`. |
| **UT-ST-10** | `saveDependent()` | Duplicate name under same parent | Returns HTTP `409` JSON `['ok' => false, 'message' => 'That name already exists under this ...']`. |
| **UT-ST-11** | `saveDependent()` | Sub work type with invalid code (`'bad code!'` or >10 chars) | Returns HTTP `422` JSON validation error. |
| **UT-ST-12** | `setDependentStatus()` | Nonexistent record ID (`999999`) | Returns HTTP `404` JSON `['ok' => false, 'message' => 'That record no longer exists.']`. |
| **UT-ST-13** | `truncateContractorContacts()` | Admin (`login_type === 1`) executes endpoint | Removes last digit on `contractor_mobile` / `contractor_alt_mobile` (`LENGTH(TRIM(...)) >= 10`) and appends `.test` to active emails not already ending in `.test`; returns `['ok' => true]`. |

---

### 3.3 Government Orders (GO) & Tender Initiation
**Target Files:** `app/Controllers/TendersController.php`, `app/Views/tender/editGO.php`

| Test ID | Method / View | Scenario & Input | Expected Result |
| :--- | :--- | :--- | :--- |
| **UT-GO-01** | `createGO()` | Unauthenticated session | Redirects to `/`. |
| **UT-GO-02** | `submitGO()` | Missing required fields (`department_id`, `go_number`, `go_package_number`, `go_date`, `go_amount`, `userfile`) | Fails CI4 validation; does not insert into `govt_orders`. |
| **UT-GO-03** | `submiteditGO()` | `go_amount = "1,25,000"`, `go_revised_amount = "25,000"`, `go_final_amount = ""` | Regression test for line 706 `ErrorException`: strips commas, casts to float (`125000.0 + 25000.0`), computes `go_final_amount = 150000.0` without `A non-numeric value encountered`. |
| **UT-GO-04** | `submiteditGO()` | Non-numeric string `go_amount = "N/A"`, `go_revised_amount = ""` | `is_numeric()` guard safely coerces to `0.0` without throwing PHP 8 `ErrorException`. |
| **UT-GO-05** | `editGO()` / `editGO.php` | Render edit view for GO with package count | Regression test: no `Undefined variable $packageCount` exception; `getIndianCurrency()` safely handles `0` and NaN inputs. |
| **UT-GO-06** | `getGObyDepartment($did)` / `getsubCatWork($mid)` | Valid department / work type IDs | Returns valid JSON array of active records (`active_status = 1` for sub-work types). |
| **UT-GO-07** | `create1()` | Authenticated admin visits `/tender/create1` | Sets `$data['title'] = 'Pixous - Tender Initiation'`. |

---

### 3.4 Published Tenders, Reprocessing, Applied Contractors & Award Workflow
**Target Files:** `app/Controllers/TendersController.php`, `app/Config/Routes.php`, `app/Views/tender/viewAwardDetails.php`

| Test ID | Method / Route | Scenario & Input | Expected Result |
| :--- | :--- | :--- | :--- |
| **UT-TD-01** | `Routes.php` | Route resolution for `getPublishedTenders`, `tender/getPublishedTenders`, `publishedTenders/getData` | All resolve to `TendersController::getPublishedTenders`. |
| **UT-TD-02** | `getPublishedTenders()` | Unauthenticated AJAX GET | Returns HTTP `401` JSON `['error' => 'Unauthorized']`. |
| **UT-TD-03** | `getPublishedTenders()` | Authenticated GET with `draw=2`, `start=0`, `length=10`, `order[0][column]=99` (out-of-bounds index) | Safely falls back to default sort `'ct.created_at'`; returns JSON containing `draw: 2`, `recordsTotal`, `recordsFiltered`, `data`. |
| **UT-TD-04** | `getPublishedTenders()` | Authenticated GET with `search[value]=Chennai` | Applies grouped `LIKE` / `OR LIKE` query across reference no., contractor name/company, division, district, category, and class. |
| **UT-TD-05** | `reassignTendersToContractors()` | Empty `tenderIds` (`[]` or missing) | Returns JSON `['status' => 'error', 'message' => 'No tenders selected']`. |
| **UT-TD-06** | `reassignTendersToContractors()` | Nonexistent tender ID (`999999`) | Increments `$errorCount` cleanly without crashing on null `$tenderDetails`. |
| **UT-TD-07** | `reassignTendersToContractors()` | BOQ Tier Eligibility Matrix (`$boqmount`): `<= 50L`, `50L–2Cr`, `2Cr–5Cr`, `5Cr–10Cr`, `10Cr–25Cr`, `>25Cr` | Regression test for `$boqmount` / `$eligibleContractors` bug: executes correct division & class filters `(1..6)`, `(1,2,3,4,6)`, `(1,2,3,6)`, `(1,2,6)`, `(1,6)`, and class `6` global respectively. |
| **UT-TD-08** | `reassignTendersToContractors()` | Contractor already exists in `contractors_tenders` for `tender_id` | Does not insert duplicate row and does not send duplicate SMS (`if (!$existingRecord)`). |
| **UT-TD-09** | `RepublishedTenders()` / `controctorApply()` | User with `login_type == 3` vs `login_type == 1` | Division-level user (`login_type == 3`) restricts SQL results to `ti.tender_division IN ('$divisionAccess')`. |
| **UT-TD-10** | `openTendersList()` / `openTendersList.php` | Tender with missing optional `work_type_sub_cat_id`, `tender_division`, or empty `tender_opened` session | `$currentSession = ...->getRow()` and null checks (`if ($bt)`, `if ($wt)`, `if ($dv)`, `if ($dis)`) render cleanly without PHP 8 errors. |
| **UT-TD-11** | `viewAwardDetails($id)` / `viewAwardDetails.php` | Render awarded Two-Cover (`tender_bid_type == 2`) and Single-Cover (`tender_bid_type == 1`) tenders | Regression test for HTTP 500 at line 40 (`Undefined variable $ti`): uses `$tender->tender_bid_type`, displays `tender_financial_bid_opening_date` for Two-Cover and `tender_opening_date` for Single-Cover. |
| **UT-TD-12** | `viewAndopenSession($id)` / `viewAwardDetails($id)` | Encrypted `contractor_quote_percentage` (non-numeric ciphertext) vs plain numeric string | Decrypts via `encrypt_decrypt("DECRYPT", ...)` only when `is_numeric($value->contractor_quote_percentage)` is false. |

---

### 3.5 Analytics & Reports Module
**Target Files:** `app/Controllers/ReportsController.php`, `app/Views/common/footer_r.php`, `app/Views/reports/*`

| Test ID | Method / View | Scenario & Input | Expected Result |
| :--- | :--- | :--- | :--- |
| **UT-AN-01** | `ReportsController::index()` | Unauthenticated vs authenticated GET `/analyticsDashboard` | Unauthenticated redirects to `/`; authenticated passes `$initiated`, `$submitted`, `$awarded`, `$Acontractors`, `$INAcontractors`, `$AGO`, `$INAGO`, `$AU`, `$INAU` and renders HTTP `200` without `Undefined variable $activeGocnt` in `footer_r.php`. |
| **UT-AN-02** | `ReportsController::goAnalytics()` | GET `/goAnalytics` with **no** query parameters | Regression test for `Undefined array key "departments"` / `"dateFrom"` / `"dateTo"`: controller initializes `$gocntBydepartmentlabels = '[]'` and `$gocntBydepartmentdata = '[]'`; view renders HTTP `200` with prompt `"Please click 'Get' to view the GO analytics."`. |
| **UT-AN-03** | `ReportsController::goAnalytics()` | GET `/goAnalytics` with `dateFrom`, `dateTo`, `min_amount`, `max_amount`, `notification_date`, `package` | Applies SQL filters (`go_date >=`, `go_date <=`, `go_final_amount >=`, `go_final_amount <=`, `tender_announcement_date BETWEEN`), populates `$goorders` and chart arrays. |
| **UT-AN-04** | `ReportsController::goAnalytics()` | GET `/goAnalytics?clearFilters=1` | Redirects cleanly to `current_url()`. |
| **UT-AN-05** | `ReportsController::tenderAnalytics()` | GET `/tenderAnalytics` without filters | Regression test for `Undefined variable $initiated` at `footer_r.php:343`: initializes empty JSON defaults and renders HTTP `200`. |
| **UT-AN-06** | `ReportsController::tenderAnalytics()` | AJAX GET with `type=districts_by_division&parent_id=1` and `parent_id=""` | Valid `parent_id` returns `<option>` HTML list for division's districts; empty `parent_id` returns `<option value="">Select District</option>`. |
| **UT-AN-07** | `ReportsController::tenderAnalytics()` | AJAX GET with `type=tender_ref`, `type=sub_work_type`, `type=package` | Returns JSON arrays matching DB records; invalid `type` returns `'Invalid type'`. |
| **UT-AN-08** | `ReportsController::tenderAnalytics()` | Filtered GET `/tenderAnalytics?divisions=1` | Supports both `division` and `divisions` query params, filtering districts and chart series to division `1`. |
| **UT-AN-09** | `ReportsController::contractorAnalytics()` | GET `/contractorAnalytics` with no query params | Renders HTTP `200` with empty JSON chart defaults (`contractorcnt2`, `countOfcontractorsBydistrict`, `countOfcontractorsBydivision`) and zero PHP notices. |
| **UT-AN-10** | `ReportsController::contractorAnalytics()` | Filtered GET `/contractorAnalytics?status=1` containing contractor rows with `NULL` / empty foreign keys | Regression test for MySQL `#1064` syntax error: `LEFT JOIN` query succeeds and view renders `'-'` for null relations without running inline row queries. |
| **UT-AN-11** | `ReportsController::contractorAnalytics()` | `AppStatus` filter values `1..5` | Maps cleanly to `approved_status = 1`, `approved_status = 2`, `blocked_status = 1`, `terminated_status = 1`, `rejected_status = 1`. |
| **UT-AN-12** | `footer_r.php` | Render `footer_r.php` on any report page (`goAnalytics`, `tenderAnalytics`, `contractorAnalytics`) | Only executes dashboard Polar/Donut scripts when `!empty($dashboardAnalytics)`; checks `document.querySelector(...)` before instantiating ApexCharts. |

---

## 4. Executable PHPUnit Test Suite Templates

### 4.1 `tests/unit/BrandingHelperTest.php`
```php
<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;

final class BrandingHelperTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('branding');
    }

    public function testCatalogueContainsExpectedKeys(): void
    {
        $catalogue = cfgCatalogue();
        $this->assertIsArray($catalogue);
        $this->assertArrayHasKey('brand.org_short', $catalogue);
        $this->assertArrayHasKey('brand.logo', $catalogue);
        $this->assertArrayHasKey('contact.email', $catalogue);
        $this->assertArrayHasKey('numbering.tender_prefix', $catalogue);
    }

    public function testCfgValidateRejectsInvalidColorsAndAllowsValidHex(): void
    {
        [$okInvalid] = cfgValidate('brand.header_color', 'not-a-color');
        $this->assertFalse($okInvalid);

        [$okValid, , $cleaned] = cfgValidate('brand.header_color', '#084298');
        $this->assertTrue($okValid);
        $this->assertSame('#084298', $cleaned);

        [$okUpper, , $cleanedLower] = cfgValidate('brand.header_color', '#AABBCC');
        $this->assertTrue($okUpper);
        $this->assertSame('#aabbcc', $cleanedLower);
    }

    public function testCfgValidateRejectsHtmlTagsAndImageKeys(): void
    {
        [$okHtml] = cfgValidate('brand.app_name', '<script>alert(1)</script>');
        $this->assertFalse($okHtml);

        [$okImage] = cfgValidate('brand.logo', 'images/custom.png');
        $this->assertFalse($okImage);
    }

    public function testCfgValidatePrefixEmailAndUrlRules(): void
    {
        $this->assertFalse(cfgValidate('contact.email', 'invalid-email')[0]);
        $this->assertTrue(cfgValidate('contact.email', 'admin@pixoustech.com')[0]);

        $this->assertFalse(cfgValidate('numbering.tender_prefix', 'PIX/123')[0]);
        $this->assertTrue(cfgValidate('numbering.tender_prefix', 'PIX_2026')[0]);

        $this->assertTrue(cfgValidate('social.facebook', '#')[0]);
        $this->assertFalse(cfgValidate('social.facebook', 'javascript:void(0)')[0]);
    }

    public function testBrandTitleReplacesLegacyOrgNames(): void
    {
        $this->assertStringStartsWith(cfg('brand.org_short'), brandTitle('TAHDCO - Tender Initiation'));
        $this->assertStringNotContainsString('TAHDCO', brandTitle('TAHDCO - Award Details'));
    }
}
```

### 4.2 `tests/unit/AnalyticsFeatureTest.php`
```php
<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class AnalyticsFeatureTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    private array $adminSession = [
        'isLoggedIn' => true,
        'id'         => 1,
        'login_type' => 1,
    ];

    public function testAnalyticsRoutesRedirectWhenLoggedOut(): void
    {
        foreach (['/analyticsDashboard', '/goAnalytics', '/tenderAnalytics', '/contractorAnalytics'] as $route) {
            $result = $this->get($route);
            $result->assertRedirectTo('/');
        }
    }

    public function testGoAnalyticsLoadsWithoutQueryParams(): void
    {
        $result = $this->withSession($this->adminSession)->get('/goAnalytics');
        $result->assertOK();
        $result->assertSee('GO Analytics');
        $result->assertSee('Please click "Get" to view the GO analytics.');
    }

    public function testTenderAnalyticsLoadsWithoutQueryParams(): void
    {
        $result = $this->withSession($this->adminSession)->get('/tenderAnalytics');
        $result->assertOK();
        $result->assertSee('Tender Analytics');
    }

    public function testContractorAnalyticsHandlesActiveFilterSafely(): void
    {
        $result = $this->withSession($this->adminSession)->get('/contractorAnalytics?status=1');
        $result->assertOK();
        $result->assertSee('Contractor Analytics');
    }
}
```

### 4.3 `tests/unit/TenderWorkflowTest.php`
```php
<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class TenderWorkflowTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    private array $adminSession = [
        'isLoggedIn' => true,
        'id'         => 1,
        'login_type' => 1,
    ];

    public function testGetPublishedTendersRequiresAuthentication(): void
    {
        $result = $this->get('/getPublishedTenders');
        $result->assertStatus(401);
        $result->assertJSONFragment(['error' => 'Unauthorized']);
    }

    public function testGetPublishedTendersReturnsDatatablesContract(): void
    {
        $result = $this->withSession($this->adminSession)
            ->get('/getPublishedTenders?draw=1&start=0&length=10');

        $result->assertOK();
        $json = json_decode($result->getJSON(), true);
        $this->assertArrayHasKey('draw', $json);
        $this->assertArrayHasKey('recordsTotal', $json);
        $this->assertArrayHasKey('recordsFiltered', $json);
        $this->assertArrayHasKey('data', $json);
    }

    public function testReassignTendersRejectsEmptySelection(): void
    {
        $result = $this->withSession($this->adminSession)
            ->post('/reassignTenderstoContractors', ['tenderIds' => []]);

        $result->assertOK();
        $result->assertJSONFragment([
            'status'  => 'error',
            'message' => 'No tenders selected',
        ]);
    }

    public function testServeBrandImageReturnsSvgFallbackForMissingFile(): void
    {
        $result = $this->get('/images/branding/missing_test_asset_999.png');
        $result->assertOK();
        $this->assertStringContainsString('<svg', $result->getBody());
    }
}
```

---

## 5. Pass / Exit Criteria
1. All unit & feature tests in `tests/unit/` pass under PHP 8.x with `vendor/bin/phpunit` returning exit code `0`.
2. Zero PHP `ErrorException` (undefined variable / undefined array key / non-numeric value encountered) or `DatabaseException #1064` across any view or controller endpoint.
3. Access control checks return HTTP `404` for unauthorized `/siteSettings` mutations and HTTP `401` for unauthenticated DataTable AJAX calls.
