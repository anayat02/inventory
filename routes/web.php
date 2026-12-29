<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\backend\{TeacherController, ResponsibleController, StudentController, ForQrCodeController, ToPdfController, WriteOffController, ImportController,CategoryController, UserController,SynchronizeController, DitInvertoryController,DahrInvertoryController,MoveAndChangeController, AllDatabaseController, PropertiesController};
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\backend\RoleController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/transmissions/confirm', [HomeController::class, 'showConfirmPage'])->name('transmissions.confirm');
Route::post('/transmissions/accept', [HomeController::class, 'accept'])->name('transmissions.accept');

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class,'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/authenticateViaToken', [LoginController::class, 'authenticateViaToken'])->name('authenticateViaToken');
Route::get('/saveToken', [LoginController::class, 'saveToken'])->name('saveToken');

Route::middleware(['auth', 'role:admin'])->prefix('admin/users')->name('admin.users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::post('/import', [UserController::class, 'import'])->name('import');
    Route::get('/{user}/roles', [UserController::class, 'edit'])->name('edit');
    Route::put('/{user}/roles', [UserController::class, 'update'])->name('update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin/roles')->name('admin.roles.')->group(function () {
    Route::get('/', [RoleController::class, 'index'])->name('index');
    Route::get('/create', [RoleController::class, 'create'])->name('create');
    Route::post('/', [RoleController::class, 'store'])->name('store');
    Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit');
    Route::put('/{role}', [RoleController::class, 'update'])->name('update');
});

//Типа роли так организовал(эти ссылки открываются только разрешенным пользователям)
Route::middleware(['auth'])->group(function () {
    Route::get('list_name', [CategoryController::class, 'CategoryList'])->name('category');
    Route::get('/add_name', [CategoryController::class, 'CategoryAdd'])->name('categoryadd');
    Route::post('/insert_name', [CategoryController::class, 'CategoryInsert'])->name('categoryinsert');
    Route::get('/edit_name/{id}', [CategoryController::class, 'EditCategory'])->name('EditCategory');
    Route::post('/update_name/{id}', [CategoryController::class, 'UpdateCategory'])->name('UpdateCategory');
    Route::delete('/delete_name/{id}', [CategoryController::class, 'DeleteCategory'])->name('DeleteCategory');

    Route::get('list_properties', [PropertiesController::class, 'ProperityList'])->name('properties');
    Route::get('/add_properties', [PropertiesController::class, 'ProperityAdd'])->name('propertiesadd');
    Route::post('/insert_properties', [PropertiesController::class, 'ProperityInsert'])->name('propertiesinsert');
    Route::get('/edit_properties/{id}', [PropertiesController::class, 'EditProperity'])->name('EditProperity');
    Route::post('/update_properties/{id}', [PropertiesController::class, 'UpdateProperity'])->name('UpdateProperity');
    Route::delete('/delete_properties/{id}', [PropertiesController::class, 'DeleteProperity'])->name('DeleteProperity');

    Route::get('/write_off', [WriteOffController::class,'write_off'])->name('write_off');
    Route::post('/write_off_save', [WriteOffController::class,'write_off_save'])->name('write_off_save');
    Route::get('/write_off_list', [WriteOffController::class,'write_off_list'])->name('write_off_list');
    Route::get('/write_off/doc_view/{id}', [WriteOffController::class,'doc_view'])->name('doc_view');

    Route::get('/export', [AllDatabaseController::class,'export'])->name('export');
    Route::get('/for_qr_inv', [ForQrCodeController::class,'for_qr_list_inv'])->name('for_qr_list_inv');
    Route::get('/for_qr_auditory', [ForQrCodeController::class,'for_qr_list_auditory'])->name('for_qr_list_auditory');
    Route::post('/qr_pdf_inv', [ForQrCodeController::class,'qr_generate_inv'])->name('qr_generate_inv');
    Route::post('/qr_pdf_auditory', [ForQrCodeController::class,'qr_generate_auditory'])->name('qr_generate_auditory');
    Route::get('/scan', [ForQrCodeController::class,'qr_scan'])->name('qr_scan');

    Route::get('/responsible', [ResponsibleController::class,'index_responsible'])->name('index_responsible');
    Route::post('/responsible/synchronize', [ResponsibleController::class,'synchronize'])->name('synchronize');

    Route::get('/synchronize_dit', [SynchronizeController::class,'synchronize_dit'])->name('synchronize_dit');
    Route::post('/synchronize_complete', [SynchronizeController::class,'synchronize_complete'])->name('synchronize_complete');

    Route::get('/analytics/anomalies', [App\Http\Controllers\backend\AnalyticsController::class, 'anomalies'])->name('analytics.anomalies');
    Route::get('/analytics/predictive', [App\Http\Controllers\backend\AnalyticsController::class, 'predictive'])->name('analytics.predictive');

    Route::get('/classroom-checks/history', [App\Http\Controllers\backend\ClassroomCheckController::class, 'adminHistory'])->name('classroom_checks.admin_history');

    Route::get('/copy-characteristics', [MoveAndChangeController::class, 'copyCharacteristicsForm'])->name('copyCharacteristics.form');
    Route::get('/copy-characteristics/products/{auditoryID}', [MoveAndChangeController::class, 'productsInAuditory'])->name('copyCharacteristics.products');
    Route::get('/copy-characteristics/characteristics/{id_product}', [MoveAndChangeController::class, 'productCharacteristics'])->name('copyCharacteristics.characteristics');
    Route::get('/copy-characteristics/names/{auditoryID}', [MoveAndChangeController::class, 'productNamesInAuditory'])->name('copyCharacteristics.names');
    Route::post('/copy-characteristics', [MoveAndChangeController::class, 'copyCharacteristicsSync'])->name('copyCharacteristics.sync');

    Route::get('/issuance', [TeacherController::class,'issuance'])->name('issuance');
    Route::post('/issuance/send', [TeacherController::class,'laptop_for_teachers'])->name('laptop_for_teachers');

});

Route::middleware(['auth'])->group(function () {
    Route::get('/classroom-checks/form/{auditoryID}/{checkType}', [App\Http\Controllers\backend\ClassroomCheckController::class, 'showCheckForm'])->name('classroom_checks.form');
    Route::post('/classroom-checks/store', [App\Http\Controllers\backend\ClassroomCheckController::class, 'storeCheck'])->name('classroom_checks.store');
});

Route::get('/dit_create', [DitInvertoryController::class,'CreateDit'])->name('createDit');

Route::get('/get-product-form/{id}', [DitInvertoryController::class,'getForm'])->name('getForm');
Route::post('/dit_create/addAll', [DitInvertoryController::class,'addAll'])->name('addAll');
Route::get('/get-auditories/{building}', [DitInvertoryController::class,'forBuilding'])->name('forBuilding');

Route::get('/dahr_create', [DahrInvertoryController::class,'CreateDahr'])->name('createDahr');

Route::get('/all', [AllDatabaseController::class,'all'])->name('all');
Route::get('/filter', [AllDatabaseController::class,'filter'])->name('filter');
Route::get('/noSorted', [AllDatabaseController::class,'noSorted'])->name('noSorted');
Route::get('/noNumber', [AllDatabaseController::class,'noNumber'])->name('noNumber');

Route::get('/all/{id}', [MoveAndChangeController::class,'editAll'])->name('editAll');
Route::get('/characteristic/{id}', [MoveAndChangeController::class,'editCharacteristic'])->name('editCharacteristic');
Route::post('/products/{id}/characteristics', [MoveAndChangeController::class, 'store'])->name('characteristics.store');
Route::post('/all/{id_product}', [MoveAndChangeController::class, 'updateAll'])->name('updateAll');
Route::post('/all/confirm/{id}', [MoveAndChangeController::class,'confirmStatus'])->name('confirmStatus');
Route::post('/all/refuse/{id}', [MoveAndChangeController::class, 'refuseStatus'])->name('refuseStatus');
Route::get('/get-product-form/{id}', [MoveAndChangeController::class,'getForm'])->name('getForm');
Route::get('/change', [MoveAndChangeController::class,'change_tutor'])->name('change_tutor');
Route::get('/search', [MoveAndChangeController::class, 'search_item'])->name('search_item');
Route::get('/edit/{id}', [MoveAndChangeController::class,'editChange'])->name('editChange');
Route::post('/insert/{id}', [MoveAndChangeController::class,'insert'])->name('insert');
Route::get('/story/{id}', [MoveAndChangeController::class,'story'])->name('story');
Route::get('/doc_view/{id}', [MoveAndChangeController::class,'move_view'])->name('move_view');
Route::get('/transmission', [MoveAndChangeController::class,'transmission_send'])->name('transmission_send');
Route::post('/transmission/send', [MoveAndChangeController::class,'store_trans'])->name('store_trans');
Route::get('/transmission/pdf/preview', [MoveAndChangeController::class, 'showPdfTransmission'])->name('showPdfTransmission');

Route::post('/import', [ImportController::class, 'import'])->name('import');

Route::get('/open_pdf', [ToPdfController::class, 'open_pdf'])->name('open_pdf');

Route::post('/generate-pdf', [ToPdfController::class, 'generatePdf'])->name('generate.pdf');

Route::get('/student', [StudentController::class,'student'])->name('student');
Route::get('/laptop_list', [StudentController::class,'laptop_list'])->name('laptop_list');
Route::post('/student/confirm/{id}', [StudentController::class,'confirm'])->name('confirm');
Route::post('/student/release/{id}', [StudentController::class,'release'])->name('release');
Route::get('/student/act/{id}', [StudentController::class,'act'])->name('act');



Route::middleware([])->group(function () {
    Route::get('/qr_scan_list/{id_product}', [ForQrCodeController::class,'qr_scan_list'])->name('qr_scan_list');
});

// Apply the same permissions to page routes and their related actions.
$routePermissions = [];
foreach (config('role_access.permissions') as $permission => $definition) {
    foreach ($definition['routes'] as $name) {
        $routePermissions[$name] = $permission;
    }
}

foreach (Route::getRoutes() as $route) {
    $name = $route->getName();
    if (isset($routePermissions[$name])) {
        $route->middleware(['auth', 'can:' . $routePermissions[$name]]);
    } elseif (isset(config('role_access.shared_routes')[$name])) {
        $route->middleware(['auth', 'permission:' . implode('|', config('role_access.shared_routes')[$name])]);
    }
}
