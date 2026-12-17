<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
 
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');
// $routes->get('/login', 'Login::index');
$routes->get('/Main', 'Main::index');
$routes->post('auth', 'Auth::index');
$routes->get('logout', 'Auth::logout');
$routes->get('auth/callback', 'Auth::callback');

$routes->get('otpCheck', 'Auth::otpCheck');
$routes->post('storeOTP', 'Auth::storeOTP');
$routes->post('ValidateOTP', 'Auth::ValidateOTP');
$routes->post('ValidateOTPcon', 'Auth::ValidateOTPcon');
$routes->post('ccavRequestHandler', 'Auth::ccavRequestHandler');
$routes->post('redirectCheck', 'Auth::redirectCheck');




//$routes->get('ForgotPassword', 'Auth::ForgotPassword');
$routes->match(['get', 'post'], 'ForgotPassword', 'Auth::ForgotPassword');
$routes->match(['get', 'post'], 'ChangePassword', 'Auth::ChangePassword');
   $routes->post('register', 'Main::attemptRegister');
   $routes->get('register', 'Main::register', ['as' => 'register']);
 
// contractors
// CRUD RESTful Routes
$routes->get('contractors-list', 'ContractorsController::list');
//$routes->get('contractor-form', 'ContractorsController::create');
//$routes->post('submit-form', 'ContractorsController::store');
//$routes->get('edit-view/(:num)', 'ContractorsController::singleUser/$1');
//$routes->post('update', 'ContractorsController::update');
//$routes->get('delete/(:num)', 'ContractorsController::delete/$1');

 
 
$routes->get('Contractors', 'ContractorsController::index');
$routes->get('RestoreContractor', 'ContractorsController::RestoreContractor');
$routes->get('ContractorsApproval', 'ContractorsController::ContractorsApproval');
$routes->get('ContractorsReneval', 'ContractorsController::ContractorsReneval');
$routes->get('ContractorsBlock', 'ContractorsController::ContractorsBlock');
$routes->get('ContractorsHistory', 'ContractorsController::ContractorsHistory');
$routes->get('uploadContractors', 'ContractorsController::importCsvToDbView');
$routes->post('uploadContractorsFile', 'ContractorsController::importCsvToDb');
//$routes->get('contractors/create', 'ContractorsController::create');
// $routes->post('contractors/create', 'ContractorsController::checkDuplicate');
$routes->post('contractors/check-duplicates', 'ContractorsController::check_duplicates_ajax');
$routes->match(['get', 'post'], 'contractors/create', 'ContractorsController::create');
// $routes->post('approve-contractor', 'ContractorsController::approvecontractor');
$routes->post('contractor/RestoreContractor', 'ContractorsController::RestoreContractor');
$routes->post('contractor/approveContractor', 'ContractorsController::approveContractor');
$routes->post('contractor/statuschangeContractor', 'ContractorsController::statuschangeContractor');
$routes->post('contractor/PerfomanceContractor', 'ContractorsController::PerfomanceContractor');
//$routes->post('contractors/store', 'ContractorsController::store');
$routes->match(['get', 'post'], 'contractors/store', 'ContractorsController::store');
$routes->get('getDistrict/(:num)', 'ContractorsController::getDistrict/$1');
$routes->get('getCaste/(:num)', 'ContractorsController::getCaste/$1');
$routes->post('contractors/notify', 'ContractorsController::notify');
//11-03-2025 Route getScheme Loganathan R

$routes->get('getScheme', 'ContractorsController::getScheme');

$routes->get('contractors/edit/(:num)', 'ContractorsController::edit/$1');
$routes->get('contractors/approve/(:num)', 'ContractorsController::approve/$1');
$routes->get('contractors/contractorsView/(:num)', 'ContractorsController::contractorsView/$1');
$routes->post('contractors/update/(:num)', 'ContractorsController::update/$1');

$routes->get('contractors/delete/(:num)', 'ContractorsController::delete/$1');
$routes->get('eligibletoApply', 'ContractorsController::assigned');
$routes->get('eligibletoApplyUR/(:num)', 'ContractorsController::assignedUR/$1');
$routes->get('assignedTenders', 'ContractorsController::assigned');
$routes->get('appliedTenders', 'ContractorsController::applied');
$routes->get('awardedTenders', 'ContractorsController::awarded');
$routes->get('accept_workorder', 'ContractorsController::acceptWorkorder');
$routes->get('preBidmeeting', 'ContractorsController::preBidmeeting');
$routes->get('tendersOpened', 'ContractorsController::tendersOpened');

$routes->get('contractorView/(:any)', 'ContractorsController::singleUser/$1');


$routes->get('getClassByCategory/(:num)', 'ContractorsController::getClassByCategory/$1');
//$routes->get('viewAndapplyTender/(:num)', 'ContractorsController::viewAndapplyTender/$1');
$routes->match(['get', 'post'],'viewAndapplyTender', 'ContractorsController::viewAndapplyTender');
$routes->match(['get', 'post'],'viewAndapplyTenderUR', 'ContractorsController::viewAndapplyTenderUR');
$routes->match(['get', 'post'],'processPayment', 'ContractorsController::processPayment');
$routes->match(['get', 'post'],'PaidprocessPayment', 'ContractorsController::PaidprocessPayment');
$routes->post('setTendersession', 'ContractorsController::setTendersession');
//Unregister Contractors
$routes->post('setTendersessionUR', 'ContractorsController::setTendersessionUR');
$routes->get('setTendersessionUR/(:num)', 'ContractorsController::setTendersessionUR/$1');
$routes->match(['get', 'post'],'ESignature','ContractorsController::ESignature');


$routes->post('appliedSubmitted', 'ContractorsController::appliedSubmitted');
$routes->post('appliedSubmittedUR', 'ContractorsController::appliedSubmittedUR');
$routes->post('appliedSubmittedPdf', 'ContractorsController::appliedSubmittedPdf');
$routes->post('calculateASD', 'ContractorsController::calculateASD');



$routes->get('viewAndopenSessionContractor/(:num)', 'ContractorsController::viewAndopenSessionContractor/$1');


$routes->get('TendersList', 'TendersController::index');
$routes->get('tender/create', 'TendersController::create');
$routes->post('initiateFromGO', 'TendersController::initiateFromGO');

$routes->get('tender/create1', 'TendersController::create1');
$routes->post('submitTenderInitiation', 'TendersController::submitTenderInitiation');
$routes->post('updateTenderInitiation', 'TendersController::updateTenderInitiation');
$routes->post('tender/update/(:num)', 'TendersController::update/$1');


$routes->post('submitTenderInitiation1', 'TendersController::submitTenderInitiation1');
$routes->post('tender/get-single-package-details', 'TendersController::getsinglepackagedetails', ['as' => 'getSinglePackageDetails']);
$routes->post('tender/get-package-details', 'TendersController::getpackagedetails', ['as' => 'getPackageDetails']);
$routes->get('tender/edit/(:any)', 'TendersController::edit/$1');
$routes->post('tender/delete', 'TendersController::deleteTender');
$routes->get('tender/editDate/(:any)', 'TendersController::editDate/$1');
$routes->post('tender/updateDates', 'TendersController::updateDates');
$routes->get('tender/view/(:any)', 'TendersController::viewTender/$1');
$routes->get('governmentOrders', 'TendersController::governmentOrders');
$routes->get('tender/createGO', 'TendersController::createGO');
$routes->get('tender/editGO/(:num)', 'TendersController::editGO/$1');
$routes->get('publishedTenders', 'TendersController::publishedTenders');
$routes->match(['get', 'post'], 'getPublishedTenders', 'TendersController::getPublishedTenders');
$routes->match(['get', 'post'], '/getPublishedTenders', 'TendersController::getPublishedTenders');
$routes->match(['get', 'post'], 'tender/getPublishedTenders', 'TendersController::getPublishedTenders');
$routes->match(['get', 'post'], 'publishedTenders/getData', 'TendersController::getPublishedTenders');
$routes->get('RepublishedTenders', 'TendersController::RepublishedTenders');
$routes->get('controctorApply', 'TendersController::controctorApply');
$routes->get('FiltercontroctorApply', 'TendersController::FiltercontroctorApply');

// $routes->get('publishedTendersNew', 'TendersController::publishedTenders');
$routes->get('awardConfirmation', 'TendersController::awardConfirmation');
$routes->get('tenderDatesChange', 'TendersController::tenderDatesChange');
$routes->get('isContractsAvailableForTender/(:num)', 'TendersController::isContractsAvailableForTender/$1');
$routes->get('randomStringUpdate', 'TendersController::randomStringUpdate');






//$routes->get('reports', 'TendersController::reports');
//$routes->get('reports', 'ReportsController::reports'); 
$routes->get('analyticsDashboard', 'ReportsController::index');
$routes->get('contractorAnalytics', 'ReportsController::contractorAnalytics');
$routes->get('tenderAnalytics', 'ReportsController::tenderAnalytics');
$routes->get('reports/getDependentOptions', 'Reports::getDependentOptions');
$routes->get('goAnalytics', 'ReportsController::goAnalytics');
$routes->get('analytics', 'ReportsController::analytics');
$routes->get('analyticsAjax', 'ReportsController::analyticsAjax');
$routes->get('ajaxcontractorCountByDistrictbyYear', 'ReportsController::contractorCountByDistrictbyYear');
$routes->get('GoAnalytics/fetch_data', 'ReportsController::fetch_data');
$routes->get('reports/DistrictsByDivision', 'ReportsController::DistrictsByDivision');






$routes->post('tender/submitGO', 'TendersController::submitGO');
$routes->post('tender/submiteditGO', 'TendersController::submiteditGO');
$routes->get('getGObyDepartment/(:num)', 'TendersController::getGObyDepartment/$1');
$routes->get('getsubCatWork/(:num)', 'TendersController::getsubCatWork/$1');
$routes->get('generatetenderNumber', 'TendersController::generatetenderNumber');


$routes->get('getGOdetails/(:num)', 'TendersController::getGOdetails/$1');
$routes->get('getpackageGOdetails/(:num)', 'TendersController::getpackageGOdetails/$1');
$routes->get('getGODates/(:num)', 'TendersController::getGODates/$1');
$routes->get('viewCart', 'TendersController::viewCart');
$routes->get('viewTendersByGO/(:num)', 'TendersController::viewTendersByGO/$1');
$routes->get('viewTendersByGO/(:num)/(:segment)', 'TendersController::viewTendersByGO/$1/$2', ['as' => 'viewTendersByGO']);
$routes->post('assignTenderstoContractors', 'TendersController::assignTenderstoContractors');
$routes->post('reassignTenderstoContractors', 'TendersController::reassignTenderstoContractors');
$routes->post('singlereassignTenderstoContractors', 'TendersController::singlereassignTenderstoContractors');
$routes->get('openTendersList', 'TendersController::openTendersList');
$routes->get('viewAndopenSession/(:num)', 'TendersController::viewAndopenSession/$1');
$routes->get('viewAwardDetails/(:num)', 'TendersController::viewAwardDetails/$1');
$routes->get('ajaxOpenSession/(:num)', 'TendersController::ajaxOpenSession/$1');
$routes->get('ajaxCloseSession/(:num)', 'TendersController::ajaxCloseSession/$1');
$routes->post('ajaxPostTechnicaldocumentsinfo', 'TendersController::ajaxPostTechnicaldocumentsinfo');
$routes->post('ajaxPostTechnicaldocumentsinfoPublish', 'TendersController::ajaxPostTechnicaldocumentsinfoPublish');
$routes->post('ajaxPostProceedFinancials', 'TendersController::ajaxPostProceedFinancials');
$routes->post('ajaxPostProceedFinancialsPublish', 'TendersController::ajaxPostProceedFinancialsPublish');

$routes->post('ajaxPostFinancialBid', 'TendersController::ajaxPostFinancialBid');
$routes->post('ajaxPostFinancialBidBOQ', 'TendersController::ajaxPostFinancialBidBOQ');

$routes->post('ajaxPostFinancialBidPublish', 'TendersController::ajaxPostFinancialBidPublish');
$routes->post('ajaxawardTender', 'TendersController::ajaxawardTender');
$routes->post('withdrawReason', 'TendersController::withdrawReason');



// Mail & sms test 
$routes->get('sendEmail', 'TendersController::sendEmail');
$routes->get('smstest', 'TendersController::smstest');
$routes->get('mailtest', 'ContractorsController::mailtest');


// Admin user management
$routes->get('userManagement', 'Main::users');
$routes->get('users/create', 'Main::create');
$routes->get('editUser/(:any)', 'Main::editUser/$1');
$routes->post('attemptupdate', 'Main::attemptupdate');



//settings 

$routes->get('siteSettings', 'Settings::index');
$routes->get('/siteSettings', 'Settings::index');
$routes->post('updateDistrict', 'Settings::updateDistrict');
$routes->post('updatesubworktype', 'Settings::updatesubworktype');
$routes->post('updateworktype', 'Settings::updateworktype');
$routes->post('createworktype', 'Settings::createworktype');
$routes->post('createsubworktype', 'Settings::createsubworktype');
$routes->post('updateservicetype', 'Settings::updateservicetype');
 
$routes->post('createservicetype', 'Settings::createservicetype');
$routes->post('updatecategorytype', 'Settings::updatecategorytype');
$routes->post('createcategorytype', 'Settings::createcategorytype');
$routes->post('updateschemetype', 'Settings::updateschemetype');
$routes->post('updateschemetype', 'Settings::updateschemetype');
$routes->post('createschemetype', 'Settings::createschemetype');
$routes->post('saveGeneralSetting', 'Settings::saveGeneralSetting');
$routes->post('resetGeneralSetting', 'Settings::resetGeneralSetting');
$routes->match(['get', 'post'], 'truncateContractorContacts', 'Settings::truncateContractorContacts');
$routes->get('images/branding/(:any)', 'Settings::serveBrandImage/$1');
$routes->get('/images/branding/(:any)', 'Settings::serveBrandImage/$1');
$routes->get('public/images/branding/(:any)', 'Settings::serveBrandImage/$1');
$routes->get('/public/images/branding/(:any)', 'Settings::serveBrandImage/$1');
$routes->get('dependentList', 'Settings::dependentList');
$routes->post('saveDependent', 'Settings::saveDependent');
$routes->post('setDependentStatus', 'Settings::setDependentStatus');








//doc upload 


// $routes->get('Doc-upload', 'DocumentUploadController::index');
$routes->get('Doc-upload/(:num)', 'DocumentUploadController::Docupload/$1');
$routes->post('Docuploadfile', 'DocumentUploadController::Docuploadfile');

// echo "logu -route";
$routes->post('/tenderAward','apiTenderAwardController::Index');
$routes->get('/tenderAward','apiTenderAwardController::Index');
// $routes->post('/getDivDis','apiTenderAwardController::getdivisionbydis');
// $routes->post('/getDept','apiTenderAwardController::getDeptment');
$routes->match(['get','post'], '/getDivDis', 'apiTenderAwardController::getdivisionbydis');
$routes->match(['get','post'], '/getDept','apiTenderAwardController::getDeptment');
$routes->get('/getschemeDetails','apiTenderAwardController::schemeDetails');
$routes->get('/contractorReminders','apiTenderAwardController::contractorReminders');
/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
