<?php


use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\AutoProcessController;
use App\Http\Controllers\Admin\DpsCloseController;
use App\Http\Controllers\Admin\DpsController;
use App\Http\Controllers\Admin\DpsMemberController;
use App\Http\Controllers\Admin\DpsReceiveController;
use App\Http\Controllers\Admin\DpsReportController;
use App\Http\Controllers\Admin\DpsSettingController;
use App\Http\Controllers\Admin\DpsWithdrawlController;
use App\Http\Controllers\Admin\EmployeReportController;
use App\Http\Controllers\Admin\EmployeSalaryController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ExpensesReportController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\InstallmentPercentageController;
use App\Http\Controllers\Admin\InvestmentController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\Admin\LoanLimitController;
use App\Http\Controllers\Admin\LoanReceiveController;
use App\Http\Controllers\Admin\LoanReportController;
use App\Http\Controllers\Admin\LoanSavingsWithdrawalController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;


Route::get('auth/{provider}', [WebsiteController::class, 'redirect'])->name('social.redirect');
Route::get('auth/{provider}/callback', [WebsiteController::class, 'callback'])->name('social.callback');


Route::get('/cmd',function(){
    Artisan::call('storage:link');
    Artisan::call('optimize:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('cache:clear');
    return 'Done';
});



Route::get('/', [WebsiteController::class, 'home'])->name('index');

Route::get('/login', function(){
    return redirect()->route('admin.login.form');
});


Auth::routes(['verify' => true]);




Route::middleware(['auth', 'no.admin', 'verified'])->group(function () {
    Route::get('/home', function () {
        return view('home');
    })->name('home');

    Route::get('settings', [HomeController::class, 'settings'])->name('user.settings');
    Route::get('profile', [HomeController::class, 'profile'])->name('user.profile');
    Route::get('profile/edit', [HomeController::class, 'profileEdit'])->name('user.profile.edit');
    Route::put('/profile/update', [HomeController::class, 'update'])->name('user.profile.update');
    Route::get('password/edit', [HomeController::class, 'passwordEdit'])->name('user.password.edit');
    Route::post('/password-update', [HomeController::class, 'updatePassword'])->name('user.password.update');
});



// Admin Auth
Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login.form');
Route::post('/admin/login', [LoginController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');


Route::prefix('admin')
    // ->middleware(['auth:admin', 'admin.only', 'role:super-admin'])
    ->middleware(['auth:admin', 'admin.only', 'admin.has.role'])
    ->name('admin.')
    ->group(function () {


        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/profile/settings', [AdminProfileController::class, 'settings'])->name('profile.settings');
        Route::put('/profile/settings', [AdminProfileController::class, 'updateSettings'])->name('profile.settings.update');

        Route::get('/change-password', [AdminProfileController::class, 'changePassword'])->name('change.password');
        Route::put('/change-password', [AdminProfileController::class, 'updatePassword'])->name('change.password.update');


        Route::resource('settings', SettingController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('users', UserController::class);
        
        Route::resource('groups', GroupController::class);
        Route::post('groups/status-update', [GroupController::class, 'updateStatus'])->name('groups.status.update');
        
        Route::resource('reports', ReportController::class);
 

        // Loan Member

        Route::resource('members', MemberController::class);
        Route::post('members/status-update', [MemberController::class, 'updateStatus'])->name('members.status.update');


        Route::resource('loans', LoanController::class);
        Route::post('loans/status-update', [LoanController::class, 'updateStatus'])->name('loans.status.update');

        Route::resource('loan-receive', LoanReceiveController::class);
        Route::post('loan-receive/status-update', [LoanReceiveController::class, 'updateStatus'])->name('loan-receive.status.update');


        // Route::get('loan-receive/member/{member}', [LoanReceiveController::class, 'getMemberLoans'])->name('get-member-loans');
        // Route::get('loan-receive/details/{loan}', [LoanReceiveController::class, 'getLoanDetails'])->name('loan-receive.member-details');


        // routes/web.php
        Route::get('/group/{group}/loan-members', [LoanReceiveController::class, 'getLoanMembers']);
        Route::get('/member/{member}/loans', [LoanReceiveController::class, 'getMemberLoans']);
        Route::get('/loan/{loan}/details', [LoanReceiveController::class, 'getLoanDetails']);


        Route::resource('loan-savings-withdrawal', LoanSavingsWithdrawalController::class);
        Route::get('/loan-savings-withdrawal/pdf/{loanId}', [LoanSavingsWithdrawalController::class, 'downloadPdf'])->name('admin.loan-savings-withdrawal.pdf');

        // routes/web.php
        Route::get('/get-member-loans/{member_id}', [LoanSavingsWithdrawalController::class, 'getMemberLoan']);
        
        Route::get('/get-loan-receives/{loan_id}', [LoanSavingsWithdrawalController::class, 'getLoanReceives']);

        Route::get('/member-loans/{memberId}', [LoanSavingsWithdrawalController::class, 'getMemberLoans']);
        Route::get('/loan-summary/{loanId}', [LoanSavingsWithdrawalController::class, 'getLoanSummary']);


        Route::resource('loan-reports',LoanReportController::class);
        Route::get('/loan-installments/details', [LoanReportController::class, 'fetchLoanDetails'])->name('loanInstallments.details');




        Route::resource('dps-members', DpsMemberController::class);
        Route::post('dps-members/status-update', [DpsMemberController::class, 'updateStatus'])->name('dps-members.status.update');

        Route::resource('dps',DpsController::class);
        Route::post('dps/status-update', [DpsController::class, 'updateStatus'])->name('dps.status.update');
        Route::get('/get-percentages/{loan_limit_id}', [DpsController::class, 'getPercentages']);


        Route::resource('dps-receive',DpsReceiveController::class);
        Route::post('dps-receive/status-update', [DpsReceiveController::class, 'updateStatus'])->name('dps-receive.status.update');

        // routes/web.php
        Route::get('/dps-member/{member}/dps-details', [DpsReceiveController::class, 'memberDpsDetails']);


        // AJAX route to get member's DPS list
        Route::get('/dps-member/{member}/dps', [DpsReceiveController::class, 'getMemberDp']);
        
        // AJAX route to get DPS details
        Route::get('/dps/{dps}/details', [DpsReceiveController::class, 'getDpsDetails']);



        Route::resource('dps-withdrawal',DpsWithdrawlController::class);
        Route::get('/get-member-dps/{member_id}', [DpsWithdrawlController::class, 'getMemberDps']);
        Route::get('/get-dps-receives/{dps_id}', [DpsWithdrawlController::class, 'getDpsReceives']);
        Route::get('/dps-summary/{dpsId}', [DpsWithdrawlController::class, 'getDPSSummary']);

        Route::resource('dps-close',DpsCloseController::class);
        
        Route::get('/get-dps-amount/{dpsId}', [DpsCloseController::class, 'getDpsAmount']);



        Route::resource('dps-reports',DpsReportController::class);
        Route::get('/get-member-dps/{memberId}', [DpsReportController::class, 'getMemberDps']);
        Route::get('/dps-installments/details', [DpsReportController::class, 'fetchDpsDetails'])->name('dpsInstallments.details');



        Route::resource('employe-salary', EmployeSalaryController::class);
        Route::post('employe-salary/status-update', [EmployeSalaryController::class, 'updateStatus'])->name('employe-salary.status.update');

        Route::resource('employe-reports',EmployeReportController::class);
        Route::get('employe-salaries-pdf', [EmployeReportController::class, 'exportPdf'])->name('employe-salaries.pdf');

        Route::resource('expenses', ExpenseController::class);
        Route::post('expenses/status-update', [ExpenseController::class, 'updateStatus'])->name('expenses.status.update');

        Route::resource('expenses-reports',ExpensesReportController::class);
        Route::get('expenses-reports-pdf', [ExpensesReportController::class, 'exportPdf'])->name('expenses-reports.pdf');



        Route::resource('percentages', InstallmentPercentageController::class);
        Route::post('percentages/status-update', [InstallmentPercentageController::class, 'updateStatus'])->name('percentages.status.update');

        Route::resource('investments', InvestmentController::class);
        Route::post('investments/status-update', [InvestmentController::class, 'updateStatus'])->name('investments.status.update');


        Route::resource('loan-limits', LoanLimitController::class);
        Route::post('loan-limits/status-update', [LoanLimitController::class, 'updateStatus'])->name('loan-limits.status.update');

        Route::resource('dps-settings',DpsSettingController::class);
        Route::post('dps-setting/status-update', [DpsSettingController::class, 'updateStatus'])->name('dps-settings.status.update');


        Route::get('/process-loan',[AutoProcessController::class,'loan'])->name('process-loan');
        Route::post('/auto-loan-receive', [AutoProcessController::class, 'storeFromAutoLoan'])->name('auto.loan.receive');


        Route::get('/process-dps',[AutoProcessController::class,'dps'])->name('process-dps');
        Route::post('/auto-dps-receive', [AutoProcessController::class, 'storeFromAutoDps'])->name('auto.dps.receive');




    });


// php artisan migrate:refresh --path=database/migrations/2025_05_12_061213_create_dps_members_table.php
