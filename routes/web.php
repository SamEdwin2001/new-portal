<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;

use App\Http\Controllers\ClientController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VatRegistrationController;
use App\Http\Controllers\CorporateTaxRegistrationController;
use App\Http\Controllers\CustomRegistrationController;
use App\Http\Controllers\GoAmlRegistrationController;
use App\Http\Controllers\VatReturnFilingController;
use App\Http\Controllers\CorporateTaxReturnFilingController;
use App\Http\Controllers\BusinessSetupNewToCountryController;
use App\Http\Controllers\BusinessSetupUaeResidentController;
use App\Http\Controllers\TradeLicenseRenewalController;
use App\Http\Controllers\CompanyBankAccountMainlandController;
use App\Http\Controllers\CompanyBankAccountFreezoneController;
use App\Http\Controllers\VisaApplicationController;
use App\Http\Controllers\MyServicesController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\BookKeepingBacklogController;
use App\Http\Controllers\BookKeepingServiceController;
use App\Http\Controllers\BookKeepingVatfilingController;
use App\Http\Controllers\BookKeepingCtfilingController;

use App\Http\Controllers\ErpSaaSController;
use App\Http\Controllers\MessengerController;

/*
Route::get('/', function () {
    return view('welcome');
});
*/

// Route::get('/messenger', [MessengerController::class, 'index'])->name('messenger.index');
// // AJAX endpoints
// Route::post('/messenger/open', [MessengerController::class, 'open'])->name('messenger.open');
// Route::post('/messenger/send', [MessengerController::class, 'send'])->name('messenger.send');



Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// routes/web.php
Route::get('/verify-otp', [AuthController::class, 'showOtpForm'])->name('otp.verify.form');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify');

// client routes
Route::get('/client-dashboard', [ClientController::class, 'index'])->name('client.dashboard')->middleware('client.auth');

Route::get('/erpsaas', [ErpSaaSController::class, 'index'])->name('erpsaas');

Route::middleware('client.auth')->name('client.vatregistration.')->group(function () {
    Route::get ('/vatregistration',          [VatRegistrationController::class,'index' ])->name('index');
    Route::get('/vatregistration/create/{doc}', [VatRegistrationController::class, 'create'])->name('create');
    Route::post('/vatregistration',          [VatRegistrationController::class,'store'  ])->name('store');
    Route::get('/vatregistration/edit/{doc}', [VatRegistrationController::class, 'edit'])->name('edit');
    Route::put('/vatregistration/update/{doc}', [VatRegistrationController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->name('client.corporatetaxregistration.')->group(function () {
    Route::get('/corporatetaxregistration',             [CorporateTaxRegistrationController::class, 'index'])->name('index');
    Route::get('/corporatetaxregistration/create/{doc}', [CorporateTaxRegistrationController::class, 'create'])->name('create');
    Route::post('/corporatetaxregistration',            [CorporateTaxRegistrationController::class, 'store'])->name('store');
    Route::get('/corporatetaxregistration/edit/{doc}',  [CorporateTaxRegistrationController::class, 'edit'])->name('edit');
    Route::put('/corporatetaxregistration/update/{doc}', [CorporateTaxRegistrationController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->prefix('customregistration')->name('client.customregistration.')->group(function () {
    Route::get('/', [CustomRegistrationController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [CustomRegistrationController::class, 'create'])->name('create');
    Route::post('/', [CustomRegistrationController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [CustomRegistrationController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [CustomRegistrationController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->prefix('goamlregistration')->name('client.goamlregistration.')->group(function () {
    Route::get('/', [GoAmlRegistrationController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [GoAmlRegistrationController::class, 'create'])->name('create');
    Route::post('/', [GoAmlRegistrationController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [GoAmlRegistrationController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [GoAmlRegistrationController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->prefix('vatreturnfiling')->name('client.vatreturnfiling.')->group(function () {
    Route::get('/', [VatReturnFilingController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [VatReturnFilingController::class, 'create'])->name('create');
    Route::post('/', [VatReturnFilingController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [VatReturnFilingController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [VatReturnFilingController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->prefix('audit')->name('client.audit.')->group(function () {
    Route::get('/', [AuditController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [AuditController::class, 'create'])->name('create');
    Route::post('/', [AuditController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [AuditController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [AuditController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->prefix('corporatetaxreturnfiling')->name('client.corporatetaxreturnfiling.')->group(function () {
    Route::get('/', [CorporateTaxReturnFilingController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [CorporateTaxReturnFilingController::class, 'create'])->name('create');
    Route::post('/', [CorporateTaxReturnFilingController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [CorporateTaxReturnFilingController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [CorporateTaxReturnFilingController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->prefix('businesssetupnewtocountry')->name('client.businesssetupnewtocountry.')->group(function () {
    Route::get('/', [BusinessSetupNewToCountryController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [BusinessSetupNewToCountryController::class, 'create'])->name('create');
    Route::post('/', [BusinessSetupNewToCountryController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [BusinessSetupNewToCountryController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [BusinessSetupNewToCountryController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->prefix('businesssetupuaeresident')->name('client.businesssetupuaeresident.')->group(function () {
    Route::get('/', [BusinessSetupUaeResidentController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [BusinessSetupUaeResidentController::class, 'create'])->name('create');
    Route::post('/', [BusinessSetupUaeResidentController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [BusinessSetupUaeResidentController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [BusinessSetupUaeResidentController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->prefix('tradelicenserenewal')->name('client.tradelicenserenewal.')->group(function () {
    Route::get('/', [TradeLicenseRenewalController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [TradeLicenseRenewalController::class, 'create'])->name('create');
    Route::post('/', [TradeLicenseRenewalController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [TradeLicenseRenewalController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [TradeLicenseRenewalController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->prefix('companybankaccountmainland')->name('client.companybankaccountmainland.')->group(function () {
    Route::get('/', [CompanyBankAccountMainlandController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [CompanyBankAccountMainlandController::class, 'create'])->name('create');
    Route::post('/', [CompanyBankAccountMainlandController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [CompanyBankAccountMainlandController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [CompanyBankAccountMainlandController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->prefix('companybankaccountfreezone')->name('client.companybankaccountfreezone.')->group(function () {
    Route::get('/', [CompanyBankAccountFreezoneController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [CompanyBankAccountFreezoneController::class, 'create'])->name('create');
    Route::post('/', [CompanyBankAccountFreezoneController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [CompanyBankAccountFreezoneController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [CompanyBankAccountFreezoneController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->prefix('visaapplication')->name('client.visaapplication.')->group(function () {
    Route::get('/', [VisaApplicationController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [VisaApplicationController::class, 'create'])->name('create');
    Route::post('/', [VisaApplicationController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [VisaApplicationController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [VisaApplicationController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->prefix('book')->name('client.bookkeepingbacklog.')->group(function () {
    Route::get('/', [BookKeepingBacklogController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [BookKeepingBacklogController::class, 'create'])->name('create');
    Route::post('/', [BookKeepingBacklogController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [BookKeepingBacklogController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [BookKeepingBacklogController::class, 'update'])->name('update');
});

Route::middleware('client.auth')->prefix('service')->name('client.bookkeepingservices.')->group(function () {
    Route::get('/', [BookKeepingServiceController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [BookKeepingServiceController::class, 'create'])->name('create');
    Route::post('/', [BookKeepingServiceController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [BookKeepingServiceController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [BookKeepingServiceController::class, 'update'])->name('update');
    
});

Route::middleware('client.auth')->prefix('vatfiling')->name('client.bookkeepingvatfiling.')->group(function () {
    Route::get('/', [BookKeepingVatfilingController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [BookKeepingVatfilingController::class, 'create'])->name('create');
    Route::post('/', [BookKeepingVatfilingController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [BookKeepingVatfilingController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [BookKeepingVatfilingController::class, 'update'])->name('update');
    
});

Route::middleware('client.auth')->prefix('ctfiling')->name('client.bookkeepingctfiling.')->group(function () {
    Route::get('/', [BookKeepingCtfilingController::class, 'index'])->name('index');
    Route::get('/create/{doc}', [BookKeepingCtfilingController::class, 'create'])->name('create');
    Route::post('/', [BookKeepingCtfilingController::class, 'store'])->name('store');
    Route::get('/edit/{doc}', [BookKeepingCtfilingController::class, 'edit'])->name('edit');
    Route::put('/update/{doc}', [BookKeepingCtfilingController::class, 'update'])->name('update');
    
});

Route::middleware('client.auth')->prefix('myservices')->name('client.myservices.')->group(function () {
    Route::get('/', [MyServicesController::class, 'index'])->name('index');
});


/*
|------------------------------------------------------------
| CLIENT portal
|------------------------------------------------------------
*/
Route::middleware(['web','auth:client'])->as('client.')->group(function () {
    Route::get ('/messenger',       [MessengerController::class, 'index'])->name('messenger.index');
    Route::post('/messenger/open',  [MessengerController::class, 'open'])->name('messenger.open');
    Route::post('/messenger/send',  [MessengerController::class, 'send'])->name('messenger.send');
    Route::post('/messenger/ack-delivered', [MessengerController::class,'ackDelivered'])->name('messenger.ack');
    Route::post('/messenger/mark-read',     [MessengerController::class,'markRead'])->name('messenger.read');
    Route::post('/messenger/upload', [MessengerController::class,'upload'])->name('messenger.upload');
});

/*
|------------------------------------------------------------
| EMPLOYEE portal
|  -> /employee/messenger
|------------------------------------------------------------
*/
Route::prefix('employee')->middleware(['web','auth:employee'])->as('employee.')->group(function () {
    Route::get ('/messenger',       [MessengerController::class, 'index'])->name('messenger.index');
    Route::post('/messenger/open',  [MessengerController::class, 'open'])->name('messenger.open');
    Route::post('/messenger/send',  [MessengerController::class, 'send'])->name('messenger.send');
    Route::post('/messenger/ack-delivered', [MessengerController::class,'ackDelivered'])->name('messenger.ack');
    Route::post('/messenger/mark-read',     [MessengerController::class,'markRead'])->name('messenger.read');
    Route::post('/messenger/upload', [MessengerController::class,'upload'])->name('messenger.upload');
});


// employee routes
Route::middleware('employee.auth')->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeeController::class, 'index'])->name('dashboard');
    // Employee CRUD
    Route::get('/employees', [EmployeeController::class, 'employees'])->name('employees');
    Route::get('/employees/create', [EmployeeController::class, 'createEmployee'])->name('employees.create');
    Route::post('/employees/store', [EmployeeController::class, 'storeEmployee'])->name('employees.store');
    Route::get('/employees/{id}/edit', [EmployeeController::class, 'editEmployee'])->name('employees.edit');
    Route::put('/employees/{id}/update', [EmployeeController::class, 'updateEmployee'])->name('employees.update');
    Route::delete('/employees/{id}', [EmployeeController::class, 'deleteEmployee'])->name('employees.delete');
    
    // assign staff
    Route::post('/assign-staff', [EmployeeController::class, 'assignStaff'])->name('assign.staff');
    
    // Client CRUD
    Route::get('/client', [EmployeeController::class, 'client'])->name('client');
    Route::get('/client/{id}/edit', [EmployeeController::class, 'editClient'])->name('client.edit');
    Route::put('/client/{id}/update', [EmployeeController::class, 'updateClient'])->name('client.update');
    Route::delete('/client/{id}', [EmployeeController::class, 'deleteClient'])->name('client.delete');
    
    // Vat Registration
    Route::get('/vat-registration', [EmployeeController::class, 'VatRegistration'])->name('vatregistration');
    Route::get('/vat-registration/{id}/details', [EmployeeController::class, 'VatRegistrationDetails'])->name('vatregistration.details');
    Route::put('/vat-registration/{id}/update-status', [EmployeeController::class, 'VatRegistrationUpdateStatus'])->name('vatregistration.updatestatus');
    Route::post('/vat-registration/{id}/upload-certificate', [EmployeeController::class, 'VatRegistrationUploadCertificate'])->name('vatregistration.uploadcertificate');
    Route::delete('/vat-registration/{id}/certificate-delete', [EmployeeController::class, 'VatRegistrationDeleteCertificateFile'])->name('vatregistration.certificate.delete');
    
    // corporatetaxregistration
    Route::get('/corporatetaxregistration', [EmployeeController::class, 'CorporateTaxRegistration'])->name('corporatetaxregistration');
    Route::get('/corporatetaxregistration/{id}/details', [EmployeeController::class, 'CorporateTaxRegistrationDetails'])->name('corporatetaxregistration.details');
    Route::put('/corporatetaxregistration/{id}/update-status', [EmployeeController::class, 'CorporateTaxRegistrationUpdateStatus'])->name('corporatetaxregistration.updatestatus');
    Route::post('/corporatetaxregistration/{id}/upload-certificate', [EmployeeController::class, 'CorporateTaxRegistrationUploadCertificate'])->name('corporatetaxregistration.uploadcertificate');
    Route::delete('/corporatetaxregistration/{id}/certificate-delete', [EmployeeController::class, 'CorporateTaxRegistrationDeleteCertificateFile'])->name('corporatetaxregistration.certificate.delete');
    
    //Custom Registration
    Route::get('/customregistration', [EmployeeController::class, 'CustomRegistration'])->name('customregistration');
    Route::get('/customregistration/{id}/details', [EmployeeController::class, 'CustomRegistrationDetails'])->name('customregistration.details');
    Route::put('/customregistration/{id}/update-status', [EmployeeController::class, 'CustomRegistrationUpdateStatus'])->name('customregistration.updatestatus');
    Route::post('/customregistration/{id}/upload-certificate', [EmployeeController::class, 'CustomRegistrationUploadCertificate'])->name('customregistration.uploadcertificate');
    Route::delete('/customregistration/{id}/certificate-delete', [EmployeeController::class, 'CustomRegistrationDeleteCertificateFile'])->name('customregistration.certificate.delete');
    
    //GoAml Registration
    Route::get('/goamlregistration', [EmployeeController::class, 'GoAmlRegistration'])->name('goamlregistration');
    Route::get('/goamlregistration/{id}/details', [EmployeeController::class, 'GoAmlRegistrationDetails'])->name('goamlregistration.details');
    Route::put('/goamlregistration/{id}/update-status', [EmployeeController::class, 'GoAmlRegistrationUpdateStatus'])->name('goamlregistration.updatestatus');
    Route::post('/goamlregistration/{id}/upload-certificate', [EmployeeController::class, 'GoAmlRegistrationUploadCertificate'])->name('goamlregistration.uploadcertificate');
    Route::delete('/goamlregistration/{id}/certificate-delete', [EmployeeController::class, 'GoAmlRegistrationDeleteCertificateFile'])->name('goamlregistration.certificate.delete');
    
    //Vat Return Filing
    Route::get('/vatreturnfiling', [EmployeeController::class, 'VatReturnFiling'])->name('vatreturnfiling');
    Route::get('/vatreturnfiling/{id}/details', [EmployeeController::class, 'VatReturnFilingDetails'])->name('vatreturnfiling.details');
    Route::put('/vatreturnfiling/{id}/update-status', [EmployeeController::class, 'VatReturnFilingUpdateStatus'])->name('vatreturnfiling.updatestatus');
    Route::post('/vatreturnfiling/{id}/upload-certificate', [EmployeeController::class, 'VatReturnFilingUploadCertificate'])->name('vatreturnfiling.uploadcertificate');
    Route::delete('/vatreturnfiling/{id}/certificate-delete', [EmployeeController::class, 'VatReturnFilingDeleteCertificateFile'])->name('vatreturnfiling.certificate.delete');
    
    // Audit
    Route::get('/audit', [EmployeeController::class, 'Audit'])->name('audit');
    Route::get('/audit/{id}/details', [EmployeeController::class, 'AuditDetails'])->name('audit.details');
    Route::put('/audit/{id}/update-status', [EmployeeController::class, 'AuditUpdateStatus'])->name('audit.updatestatus');
    Route::post('/audit/{id}/upload-certificate', [EmployeeController::class, 'AuditUploadCertificate'])->name('audit.uploadcertificate');
    Route::delete('/audit/{id}/certificate-delete', [EmployeeController::class, 'AuditDeleteCertificateFile'])->name('audit.certificate.delete');
    
    //Ct Return Filing
    Route::get('/ctreturnfiling', [EmployeeController::class, 'CoporateTaxReturnFiling'])->name('ctreturnfiling');
    Route::get('/ctreturnfiling/{id}/details', [EmployeeController::class, 'CoporateTaxReturnFilingDetails'])->name('ctreturnfiling.details');
    Route::put('/ctreturnfiling/{id}/update-status', [EmployeeController::class, 'CoporateTaxReturnFilingUpdateStatus'])->name('ctreturnfiling.updatestatus');
    Route::post('/ctreturnfiling/{id}/upload-certificate', [EmployeeController::class, 'CoporateTaxReturnFilingUploadCertificate'])->name('ctreturnfiling.uploadcertificate');
    Route::delete('/ctreturnfiling/{id}/certificate-delete', [EmployeeController::class, 'CoporateTaxReturnFilingDeleteCertificateFile'])->name('ctreturnfiling.certificate.delete');
    
    //Business Setup New to Country
    Route::get('/businesssetupnewtocountry', [EmployeeController::class, 'BusinessSetupNewToCountry'])->name('businesssetupnewtocountry');
    Route::get('/businesssetupnewtocountry/{id}/details', [EmployeeController::class, 'BusinessSetupNewToCountryDetails'])->name('businesssetupnewtocountry.details');
    Route::put('/businesssetupnewtocountry/{id}/update-status', [EmployeeController::class, 'BusinessSetupNewToCountryUpdateStatus'])->name('businesssetupnewtocountry.updatestatus');
    Route::post('/businesssetupnewtocountry/{id}/upload-certificate', [EmployeeController::class, 'BusinessSetupNewToCountryUploadCertificate'])->name('businesssetupnewtocountry.uploadcertificate');
    Route::delete('/businesssetupnewtocountry/{id}/certificate-delete', [EmployeeController::class, 'BusinessSetupNewToCountryDeleteCertificateFile'])->name('businesssetupnewtocountry.certificate.delete');
    
    //Business Setup UAE Resident
    Route::get('/businesssetupuaeresident', [EmployeeController::class, 'BusinessSetupUaeResident'])->name('businesssetupuaeresident');
    Route::get('/businesssetupuaeresident/{id}/details', [EmployeeController::class, 'BusinessSetupUaeResidentDetails'])->name('businesssetupuaeresident.details');
    Route::put('/businesssetupuaeresident/{id}/update-status', [EmployeeController::class, 'BusinessSetupUaeResidentUpdateStatus'])->name('businesssetupuaeresident.updatestatus');
    Route::post('/businesssetupuaeresident/{id}/upload-certificate', [EmployeeController::class, 'BusinessSetupUaeResidentUploadCertificate'])->name('businesssetupuaeresident.uploadcertificate');
    Route::delete('/businesssetupuaeresident/{id}/certificate-delete', [EmployeeController::class, 'BusinessSetupUaeResidentDeleteCertificateFile'])->name('businesssetupuaeresident.certificate.delete');
    
    //Trade License Renewal
    Route::get('/tradelicenserenewal', [EmployeeController::class, 'TradeLicenseRenewal'])->name('tradelicenserenewal');
    Route::get('/tradelicenserenewal/{id}/details', [EmployeeController::class, 'TradeLicenseRenewalDetails'])->name('tradelicenserenewal.details');
    Route::put('/tradelicenserenewal/{id}/update-status', [EmployeeController::class, 'TradeLicenseRenewalUpdateStatus'])->name('tradelicenserenewal.updatestatus');
    Route::post('/tradelicenserenewal/{id}/upload-certificate', [EmployeeController::class, 'TradeLicenseRenewalUploadCertificate'])->name('tradelicenserenewal.uploadcertificate');
    Route::delete('/tradelicenserenewal/{id}/certificate-delete', [EmployeeController::class, 'TradeLicenseRenewalDeleteCertificateFile'])->name('tradelicenserenewal.certificate.delete');
    
    //Company Bank Account Mainland
    Route::get('/companybankaccountmainland', [EmployeeController::class, 'CompanyBankAccountMainland'])->name('companybankaccountmainland');
    Route::get('/companybankaccountmainland/{id}/details', [EmployeeController::class, 'CompanyBankAccountMainlandDetails'])->name('companybankaccountmainland.details');
    Route::put('/companybankaccountmainland/{id}/update-status', [EmployeeController::class, 'CompanyBankAccountMainlandUpdateStatus'])->name('companybankaccountmainland.updatestatus');
    Route::post('/companybankaccountmainland/{id}/upload-certificate', [EmployeeController::class, 'CompanyBankAccountMainlandUploadCertificate'])->name('companybankaccountmainland.uploadcertificate');
    Route::delete('/companybankaccountmainland/{id}/certificate-delete', [EmployeeController::class, 'CompanyBankAccountMainlandDeleteCertificateFile'])->name('companybankaccountmainland.certificate.delete');
    
    //Company Bank Account Freezone
    Route::get('/companybankaccountfreezone', [EmployeeController::class, 'CompanyBankAccountFreezone'])->name('companybankaccountfreezone');
    Route::get('/companybankaccountfreezone/{id}/details', [EmployeeController::class, 'CompanyBankAccountFreezoneDetails'])->name('companybankaccountfreezone.details');
    Route::put('/companybankaccountfreezone/{id}/update-status', [EmployeeController::class, 'CompanyBankAccountFreezoneUpdateStatus'])->name('companybankaccountfreezone.updatestatus');
    Route::post('/companybankaccountfreezone/{id}/upload-certificate', [EmployeeController::class, 'CompanyBankAccountFreezoneUploadCertificate'])->name('companybankaccountfreezone.uploadcertificate');
    Route::delete('/companybankaccountfreezone/{id}/certificate-delete', [EmployeeController::class, 'CompanyBankAccountFreezoneDeleteCertificateFile'])->name('companybankaccountfreezone.certificate.delete');
    
    // Visa Application
    Route::get('/visaapplication', [EmployeeController::class, 'VisaApplication'])->name('visaapplication');
    Route::get('/visaapplication/{id}/details', [EmployeeController::class, 'VisaApplicationDetails'])->name('visaapplication.details');
    Route::put('/visaapplication/{id}/update-status', [EmployeeController::class, 'VisaApplicationUpdateStatus'])->name('visaapplication.updatestatus');
    Route::post('/visaapplication/{id}/upload-certificate', [EmployeeController::class, 'VisaApplicationUploadCertificate'])->name('visaapplication.uploadcertificate');
    Route::delete('/visaapplication/{id}/certificate-delete', [EmployeeController::class, 'VisaApplicationeDeleteCertificateFile'])->name('visaapplication.certificate.delete');

    // Book Keeping - Backlog
    Route::get('/backlog', [EmployeeController::class, 'BookKeepingbacklog'])->name('backlog');
    Route::get('/backlog/{id}/details', [EmployeeController::class, 'BookKeepingbacklogDetails'])->name('backlog.details');
    Route::put('/backlog/{id}/update-status', [EmployeeController::class, 'BookKeepingbacklogUpdateStatus'])->name('backlog.updatestatus');
    Route::post('/backlog/{id}/upload-certificate', [EmployeeController::class, 'BookKeepingbacklogUploadCertificate'])->name('backlog.uploadcertificate');
    Route::delete('/backlog/{id}/certificate-delete', [EmployeeController::class, 'BookKeepingbacklogDeleteCertificateFile'])->name('backlog.certificate.delete');

    // Book Keeping - Services
    Route::get('/services', [EmployeeController::class, 'BookKeepingservices'])->name('services');
    Route::get('/services/{id}/details', [EmployeeController::class, 'BookKeepingservicesDetails'])->name('services.details');
    Route::put('/services/{id}/update-status', [EmployeeController::class, 'BookKeepingservicesUpdateStatus'])->name('services.updatestatus');
    Route::post('/services/{id}/upload-certificate', [EmployeeController::class, 'BookKeepingservicesUploadCertificate'])->name('services.uploadcertificate');
    Route::delete('/services/{id}/certificate-delete', [EmployeeController::class, 'BookKeepingservicesDeleteCertificateFile'])->name('services.certificate.delete');

    // Book Keeping - VAT Filing
    Route::get('/vatfiling', [EmployeeController::class, 'BookKeepingVATFiling'])->name('vatfiling');
    Route::get('/vatfiling/{id}/details', [EmployeeController::class, 'BookKeepingVATFilingDetails'])->name('vatfiling.details');
    Route::put('/vatfiling/{id}/update-status', [EmployeeController::class, 'BookKeepingVATFilingUpdateStatus'])->name('vatfiling.updatestatus');
    Route::post('/vatfiling/{id}/upload-certificate', [EmployeeController::class, 'BookKeepingVATFilingUploadCertificate'])->name('vatfiling.uploadcertificate');
    Route::delete('/vatfiling/{id}/certificate-delete', [EmployeeController::class, 'BookKeepingVATFilingDeleteCertificateFile'])->name('vatfiling.certificate.delete');
    
    // Book Keeping - CT Filing
    Route::get('/ctfiling', [EmployeeController::class, 'BookKeepingCTFiling'])->name('ctfiling');
    Route::get('/ctfiling/{id}/details', [EmployeeController::class, 'BookKeepingCTFilingDetails'])->name('ctfiling.details');
    Route::put('/ctfiling/{id}/update-status', [EmployeeController::class, 'BookKeepingCTFilingUpdateStatus'])->name('ctfiling.updatestatus');
    Route::post('/ctfiling/{id}/upload-certificate', [EmployeeController::class, 'BookKeepingCTFilingUploadCertificate'])->name('ctfiling.uploadcertificate');
    Route::delete('/ctfiling/{id}/certificate-delete', [EmployeeController::class, 'BookKeepingCTFilingDeleteCertificateFile'])->name('ctfiling.certificate.delete');
    
});

// admin routes
Route::middleware('admin.auth')->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/messenger', [MessengerController::class, 'index'])->name('messenger.index');
    // AJAX endpoints
    Route::post('/messenger/open', [MessengerController::class, 'open'])->name('messenger.open');
    Route::post('/messenger/send', [MessengerController::class, 'send'])->name('messenger.send');


    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    // Employee CRUD
    Route::get('/employees', [AdminController::class, 'employees'])->name('employees');
    Route::get('/employees/create', [AdminController::class, 'createEmployee'])->name('employees.create');
    Route::post('/employees/store', [AdminController::class, 'storeEmployee'])->name('employees.store');
    Route::get('/employees/{id}/edit', [AdminController::class, 'editEmployee'])->name('employees.edit');
    Route::put('/employees/{id}/update', [AdminController::class, 'updateEmployee'])->name('employees.update');
    Route::delete('/employees/{id}', [AdminController::class, 'deleteEmployee'])->name('employees.delete');
    
    // assign staff
    Route::post('/assign-staff', [AdminController::class, 'assignStaff'])->name('employees.assign.staff');
    
    // Client CRUD
    Route::get('/client', [AdminController::class, 'client'])->name('client');
    Route::get('/client/{id}/edit', [AdminController::class, 'editClient'])->name('client.edit');
    Route::put('/client/{id}/update', [AdminController::class, 'updateClient'])->name('client.update');
    Route::delete('/client/{id}', [AdminController::class, 'deleteClient'])->name('client.delete');
    
    // Vat Registration
    Route::get('/vat-registration', [AdminController::class, 'VatRegistration'])->name('vatregistration');
    Route::get('/vat-registration/{id}/details', [AdminController::class, 'VatRegistrationDetails'])->name('vatregistration.details');
    Route::put('/vat-registration/{id}/update-status', [AdminController::class, 'VatRegistrationUpdateStatus'])->name('vatregistration.updatestatus');
    Route::post('/vat-registration/{id}/upload-certificate', [AdminController::class, 'VatRegistrationUploadCertificate'])->name('vatregistration.uploadcertificate');
    Route::delete('/vat-registration/{id}/certificate-delete', [AdminController::class, 'VatRegistrationDeleteCertificateFile'])->name('vatregistration.certificate.delete');
    
    // corporatetaxregistration
    Route::get('/corporatetaxregistration', [AdminController::class, 'CorporateTaxRegistration'])->name('corporatetaxregistration');
    Route::get('/corporatetaxregistration/{id}/details', [AdminController::class, 'CorporateTaxRegistrationDetails'])->name('corporatetaxregistration.details');
    Route::put('/corporatetaxregistration/{id}/update-status', [AdminController::class, 'CorporateTaxRegistrationUpdateStatus'])->name('corporatetaxregistration.updatestatus');
    Route::post('/corporatetaxregistration/{id}/upload-certificate', [AdminController::class, 'CorporateTaxRegistrationUploadCertificate'])->name('corporatetaxregistration.uploadcertificate');
    Route::delete('/corporatetaxregistration/{id}/certificate-delete', [AdminController::class, 'CorporateTaxRegistrationDeleteCertificateFile'])->name('corporatetaxregistration.certificate.delete');
    
    // Custom Registration
    Route::get('/customregistration', [AdminController::class, 'CustomRegistration'])->name('customregistration');
    Route::get('/customregistration/{id}/details', [AdminController::class, 'CustomRegistrationDetails'])->name('customregistration.details');
    Route::put('/customregistration/{id}/update-status', [AdminController::class, 'CustomRegistrationUpdateStatus'])->name('customregistration.updatestatus');
    Route::post('/customregistration/{id}/upload-certificate', [AdminController::class, 'CustomRegistrationUploadCertificate'])->name('customregistration.uploadcertificate');
    Route::delete('/customregistration/{id}/certificate-delete', [AdminController::class, 'CustomRegistrationDeleteCertificateFile'])->name('customregistration.certificate.delete');
    
    //GoAml Registration
    Route::get('/goamlregistration', [AdminController::class, 'GoAmlRegistration'])->name('goamlregistration');
    Route::get('/goamlregistration/{id}/details', [AdminController::class, 'GoAmlRegistrationDetails'])->name('goamlregistration.details');
    Route::put('/goamlregistration/{id}/update-status', [AdminController::class, 'GoAmlRegistrationUpdateStatus'])->name('goamlregistration.updatestatus');
    Route::post('/goamlregistration/{id}/upload-certificate', [AdminController::class, 'GoAmlRegistrationUploadCertificate'])->name('goamlregistration.uploadcertificate');
    Route::delete('/goamlregistration/{id}/certificate-delete', [AdminController::class, 'GoAmlRegistrationDeleteCertificateFile'])->name('goamlregistration.certificate.delete');
    
    // Vat Return Filing
    Route::get('/vatreturnfiling', [AdminController::class, 'VatReturnFiling'])->name('vatreturnfiling');
    Route::get('/vatreturnfiling/{id}/details', [AdminController::class, 'VatReturnFilingDetails'])->name('vatreturnfiling.details');
    Route::put('/vatreturnfiling/{id}/update-status', [AdminController::class, 'VatReturnFilingUpdateStatus'])->name('vatreturnfiling.updatestatus');
    Route::post('/vatreturnfiling/{id}/upload-certificate', [AdminController::class, 'VatReturnFilingUploadCertificate'])->name('vatreturnfiling.uploadcertificate');
    Route::delete('/vatreturnfiling/{id}/certificate-delete', [AdminController::class, 'VatReturnFilingDeleteCertificateFile'])->name('vatreturnfiling.certificate.delete');
    
    // Audit
    Route::get('/audit', [AdminController::class, 'Audit'])->name('audit');
    Route::get('/audit/{id}/details', [AdminController::class, 'AuditDetails'])->name('audit.details');
    Route::put('/audit/{id}/update-status', [AdminController::class, 'AuditUpdateStatus'])->name('audit.updatestatus');
    Route::post('/audit/{id}/upload-certificate', [AdminController::class, 'AuditUploadCertificate'])->name('audit.uploadcertificate');
    Route::delete('/audit/{id}/certificate-delete', [AdminController::class, 'AuditDeleteCertificateFile'])->name('audit.certificate.delete');
    
    
    // CT Return Filing
    Route::get('/corporatetaxreturnfiling', [AdminController::class, 'CTReturnFiling'])->name('ctreturnfiling');
    Route::get('/corporatetaxreturnfiling/{id}/details', [AdminController::class, 'CTReturnFilingDetails'])->name('ctreturnfiling.details');
    Route::put('/corporatetaxreturnfiling/{id}/update-status', [AdminController::class, 'CTReturnFilingUpdateStatus'])->name('ctreturnfiling.updatestatus');
    Route::post('/corporatetaxreturnfiling/{id}/upload-certificate', [AdminController::class, 'CTReturnFilingUploadCertificate'])->name('ctreturnfiling.uploadcertificate');
    Route::delete('/corporatetaxreturnfiling/{id}/certificate-delete', [AdminController::class, 'CTReturnFilingDeleteCertificateFile'])->name('ctreturnfiling.certificate.delete');
    
    // Business Setup New Country
    Route::get('/business-setup/newcountry', [AdminController::class, 'NewCountry'])->name('newcountry');
    Route::get('/business-setup/newcountry/{id}/details', [AdminController::class, 'NewCountryDetails'])->name('newcountry.details');
    Route::put('/business-setup/newcountry/{id}/update-status', [AdminController::class, 'NewCountryUpdateStatus'])->name('newcountry.updatestatus');
    Route::post('/business-setup/newcountry/{id}/upload-certificate', [AdminController::class, 'NewCountryUploadCertificate'])->name('newcountry.uploadcertificate');
    Route::delete('/business-setup/newcountry/{id}/certificate-delete', [AdminController::class, 'NewCountryDeleteCertificateFile'])->name('newcountry.certificate.delete');
    
    // Business Setup UAE Resident
    Route::get('/business-setup/uaeresident', [AdminController::class, 'UaeResident'])->name('uaeresident');
    Route::get('/business-setup/uaeresident/{id}/details', [AdminController::class, 'UaeResidentDetails'])->name('uaeresident.details');
    Route::put('/business-setup/uaeresident/{id}/update-status', [AdminController::class, 'UaeResidentUpdateStatus'])->name('uaeresident.updatestatus');
    Route::post('/business-setup/uaeresident/{id}/upload-certificate', [AdminController::class, 'UaeResidentUploadCertificate'])->name('uaeresident.uploadcertificate');
    Route::delete('/business-setup/uaeresident/{id}/certificate-delete', [AdminController::class, 'UaeResidentDeleteCertificateFile'])->name('uaeresident.certificate.delete');
    
    // Business Setup Trade License Renewal
    Route::get('/business-setup/tradelicenserenewal', [AdminController::class, 'TradeLicenseRenewal'])->name('tradelicenserenewal');
    Route::get('/business-setup/tradelicenserenewal/{id}/details', [AdminController::class, 'TradeLicenseRenewalDetails'])->name('tradelicenserenewal.details');
    Route::put('/business-setup/tradelicenserenewal/{id}/update-status', [AdminController::class, 'TradeLicenseRenewalUpdateStatus'])->name('tradelicenserenewal.updatestatus');
    Route::post('/business-setup/tradelicenserenewal/{id}/upload-certificate', [AdminController::class, 'TradeLicenseRenewalUploadCertificate'])->name('tradelicenserenewal.uploadcertificate');
    Route::delete('/business-setup/tradelicenserenewal/{id}/certificate-delete', [AdminController::class, 'TradeLicenseRenewalDeleteCertificateFile'])->name('tradelicenserenewal.certificate.delete');
    
    // Business Setup Company Bank Account Mainland
    Route::get('/business-setup/company-bankaccount-mainland', [AdminController::class, 'Mainland'])->name('mainland');
    Route::get('/business-setup/company-bankaccount-mainland/{id}/details', [AdminController::class, 'MainlandDetails'])->name('mainland.details');
    Route::put('/business-setup/company-bankaccount-mainland/{id}/update-status', [AdminController::class, 'MainlandUpdateStatus'])->name('mainland.updatestatus');
    Route::post('/business-setup/company-bankaccount-mainland/{id}/upload-certificate', [AdminController::class, 'MainlandUploadCertificate'])->name('mainland.uploadcertificate');
    Route::delete('/business-setup/company-bankaccount-mainland/{id}/certificate-delete', [AdminController::class, 'MainlandDeleteCertificateFile'])->name('mainland.certificate.delete');
    
    // Business Setup Company Bank Account Freezone
    Route::get('/business-setup/company-bankaccount-freezone', [AdminController::class, 'Freezone'])->name('freezone');
    Route::get('/business-setup/company-bankaccount-freezone/{id}/details', [AdminController::class, 'FreezoneDetails'])->name('freezone.details');
    Route::put('/business-setup/company-bankaccount-freezone/{id}/update-status', [AdminController::class, 'FreezoneUpdateStatus'])->name('freezone.updatestatus');
    Route::post('/business-setup/company-bankaccount-freezone/{id}/upload-certificate', [AdminController::class, 'FreezoneUploadCertificate'])->name('freezone.uploadcertificate');
    Route::delete('/business-setup/company-bankaccount-freezone/{id}/certificate-delete', [AdminController::class, 'FreezoneDeleteCertificateFile'])->name('freezone.certificate.delete');
    
    // Business Setup Visa Application
    Route::get('/business-setup/visa-application', [AdminController::class, 'VisaApplication'])->name('visaapplication');
    Route::get('/business-setup/visa-application/{id}/details', [AdminController::class, 'VisaApplicationDetails'])->name('visaapplication.details');
    Route::put('/business-setup/visa-application/{id}/update-status', [AdminController::class, 'VisaApplicationUpdateStatus'])->name('visaapplication.updatestatus');
    Route::post('/business-setup/visa-application/{id}/upload-certificate', [AdminController::class, 'VisaApplicationUploadCertificate'])->name('visaapplication.uploadcertificate');
    Route::delete('/business-setup/visa-application/{id}/certificate-delete', [AdminController::class, 'VisaApplicationDeleteCertificateFile'])->name('visaapplication.certificate.delete');
    
    // Role Permission
    Route::get('/roles', [RolePermissionController::class, 'index'])->name('roles.index');
    Route::get('/roles/create', [RolePermissionController::class, 'create'])->name('roles.create');
    Route::post('/roles/store', [RolePermissionController::class, 'store'])->name('roles.store');
    Route::get('/roles/{id}/edit', [RolePermissionController::class, 'edit'])->name('roles.edit');
    Route::put('/roles/{id}', [RolePermissionController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{role}', [RolePermissionController::class, 'destroy'])->name('roles.destroy');
    
    // Book Keeping - Backlog
    Route::get('/backlog', [AdminController::class, 'BookKeepingbacklog'])->name('bookkeepingbacklog');
    Route::get('/backlog/{id}/details', [AdminController::class, 'BookKeepingDetails'])->name('backlog.details');
    Route::put('/backlog/{id}/update-status', [AdminController::class, 'BookKeepingUpdateStatus'])->name('backlog.updatestatus');
    Route::post('/backlog/{id}/upload-certificate', [AdminController::class, 'BookKeepingUploadCertificate'])->name('backlog.uploadcertificate');
    Route::delete('/backlog/{id}/certificate-delete', [AdminController::class, 'BookKeepingDeleteCertificateFile'])->name('backlog.certificate.delete');
    
    // Book Keeping - Services
    Route::get('/services', [AdminController::class, 'BookKeepingServices'])->name('bookkeepingservices');
    Route::get('/services/{id}/details', [AdminController::class, 'BookKeepingServicesDetails'])->name('services.details');
    Route::put('/services/{id}/update-status', [AdminController::class, 'BookKeepingServicesUpdateStatus'])->name('services.updatestatus');
    Route::post('/services/{id}/upload-certificate', [AdminController::class, 'BookKeepingServicesUploadCertificate'])->name('services.uploadcertificate');
    Route::delete('/services/{id}/certificate-delete', [AdminController::class, 'BookKeepingServicesDeleteCertificateFile'])->name('services.certificate.delete');
    
    // Book Keeping - VAT Filing
    Route::get('/vatfiling', [AdminController::class, 'VATFiling'])->name('bookkeepingvatfiling');
    Route::get('/vatfiling/{id}/details', [AdminController::class, 'VATFilingDetails'])->name('vatfiling.details');
    Route::put('/vatfiling/{id}/update-status', [AdminController::class, 'VATFilingUpdateStatus'])->name('vatfiling.updatestatus');
    Route::post('/vatfiling/{id}/upload-certificate', [AdminController::class, 'VATFilingUploadCertificate'])->name('vatfiling.uploadcertificate');
    Route::delete('/vatfiling/{id}/certificate-delete', [AdminController::class, 'VATFilingDeleteCertificateFile'])->name('vatfiling.certificate.delete');
    
    // Book Keeping - CT Filing
    Route::get('/ctfiling', [AdminController::class, 'CTFiling'])->name('bookkeepingctfiling');
    Route::get('/ctfiling/{id}/details', [AdminController::class, 'CTFilingDetails'])->name('ctfiling.details');
    Route::put('/ctfiling/{id}/update-status', [AdminController::class, 'CTFilingUpdateStatus'])->name('ctfiling.updatestatus');
    Route::post('/ctfiling/{id}/upload-certificate', [AdminController::class, 'CTFilingUploadCertificate'])->name('ctfiling.uploadcertificate');
    Route::delete('/ctfiling/{id}/certificate-delete', [AdminController::class, 'CTFilingDeleteCertificateFile'])->name('ctfiling.certificate.delete');
    
});



