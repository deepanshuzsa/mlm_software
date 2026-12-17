<?php

use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProjectDemoController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ProjectDemoController;
use App\Http\Controllers\TempController;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\DemoStudioAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'home'])->name('frontend.home');
Route::get('/services', [FrontendController::class, 'services'])->name('frontend.services');
Route::get('/about', [FrontendController::class, 'about'])->name('frontend.about');
// Route::get('/platform', [FrontendController::class, 'platform'])->name('frontend.platform');
// Route::get('/packages', [FrontendController::class, 'packages'])->name('frontend.packages');
Route::get('/mobile-app', [FrontendController::class, 'mobileApp'])->name('frontend.mobile-app');
Route::get('/contact', [FrontendController::class, 'contact'])->name('frontend.contact');
Route::get('/pricing', [FrontendController::class, 'pricing'])->name('frontend.pricing');
Route::get('/quote', [FrontendController::class, 'quote'])->name('frontend.quote');
Route::post('/contact-details', [FrontendController::class, 'contactDetails'])->name('frontend.contact-details');
Route::post('/blog-project-details', [FrontendController::class, 'blogProjectDetails'])->name('frontend.blog-project-details');
Route::post('/checklist-request', [FrontendController::class, 'checklistRequest'])->name('frontend.checklist_request');
Route::post('/get-demo', [FrontendController::class, 'getDemo'])->name('frontend.get-demo');
Route::get('/blog', [FrontendController::class, 'blog'])->name('frontend.blog');
Route::get('/blog/{slug}', [FrontendController::class, 'blogDetails'])->name('frontend.blog.details');
Route::get('/projects', [ProjectDemoController::class, 'index'])->name('frontend.projects');
Route::get('/projects/{slug}', [ProjectDemoController::class, 'show'])->name('frontend.projects.show');
Route::view('/mlm-software-company-meerut', 'frontend.mlm-software-company-meerut')->name('frontend.meerut');
Route::view('/ai-integration', 'frontend.ai-integration')->name('frontend.ai-integration');


Route::get('/admin', [AdminController::class, 'index']);
Route::get('/send-admin-otp', [AdminController::class, 'sendAdminOtp']);
Route::post('adminLogin', [AdminController::class, 'authenticate'])->name('adminLogin');

//forget password
Route::get('/forget-password', [AdminController::class, 'forgetPassword']);
Route::post('/retrivePassword', [AdminController::class, 'retrivePassword'])->name('retrivePassword');
Route::middleware([AdminAuth::class])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/admin/logout', [AdminController::class, 'logout']);
    Route::get('/admin/member-details', [AdminController::class, 'details']);
    Route::post('/getMemberDetails', [AdminController::class, 'getMemberDetails'])->name('getMemberDetails');
    Route::get('/admin/company-wise-member', [AdminController::class, 'companyWiseMember'])->name('admin.company-wise-member');
    Route::post('/getCompanyWiseMember', [AdminController::class, 'getCompanyWiseMember'])->name('getCompanyWiseMember');
    Route::get('/resetStatus', [AdminController::class, 'resetStatus'])->name('resetStatus');
    Route::post('/admin/mail/send', [TempController::class, 'runMailProcess'])->name('admin.mail.send');
    Route::post('/admin/mail/reset-status', [AdminController::class, 'resetStatus'])->name('admin.mail.reset-status');

    Route::get('/setEmailDetail', [TempController::class, 'setEmailDetail']);
    Route::get('/sendUserMail', [TempController::class, 'sendUserMail']);
    // Route::get('/queueEmailDetails', [TempController::class, 'queueEmailDetails']);

    Route::get('/admin/project-request-details', [AdminAuthController::class, 'projectRequestDetails'])->name('admin.project-request.details');
    Route::get('/admin/project-request-attended', [AdminAuthController::class, 'attendedProjectRequestDetails'])->name('admin.project-request.attended');
    Route::get('getProjectReqDetails', [AdminAuthController::class, 'getProjectReqDetails'])->name('getProjectReqDetails');
    Route::get('getAttendedProjectReqDetails', [AdminAuthController::class, 'getAttendedProjectReqDetails'])->name('getAttendedProjectReqDetails');
    Route::post('/admin/project-request/{id}/update-status', [AdminAuthController::class, 'updateProjectRequestStatus'])->name('admin.project-request.update-status');
    Route::get('/admin/blog', [BlogController::class, 'index'])->name('admin.blog.index');
    Route::get('/admin/settings', [AdminController::class, 'setting'])->name('admin.settings');
    Route::post('/admin/blog/store', [BlogController::class, 'store'])->name('admin.blog.store');
    Route::get('/admin/blog/details', [BlogController::class, 'details'])->name('admin.blog.details');
    Route::put('/admin/blog/{blog}', [BlogController::class, 'update'])->name('admin.blog.update');
    Route::delete('/admin/blog/{blog}', [BlogController::class, 'destroy'])->name('admin.blog.destroy');
});

// Standalone Hidden Demo Studio (outside /admin, protected by DemoStudioAuth passkey session)
Route::get('/demo-studio', [AdminProjectDemoController::class, 'index'])->name('demo-studio.index');
Route::post('/demo-studio/unlock', [AdminProjectDemoController::class, 'unlock'])
    ->middleware('throttle:10,1')
    ->name('demo-studio.unlock');
Route::post('/demo-studio/lock', [AdminProjectDemoController::class, 'lock'])->name('demo-studio.lock');

Route::middleware([DemoStudioAuth::class])->prefix('demo-studio')->group(function () {
    Route::get('/list', [AdminProjectDemoController::class, 'list'])->name('demo-studio.list');
    Route::post('/projects', [AdminProjectDemoController::class, 'store'])->name('demo-studio.store');
    Route::get('/projects/{project}', [AdminProjectDemoController::class, 'show'])->name('demo-studio.show');
    Route::put('/projects/{project}', [AdminProjectDemoController::class, 'update'])->name('demo-studio.update');
    Route::patch('/projects/{project}/toggle-status', [AdminProjectDemoController::class, 'toggleStatus'])->name('demo-studio.toggle-status');
    Route::patch('/projects/{project}/toggle-featured', [AdminProjectDemoController::class, 'toggleFeatured'])->name('demo-studio.toggle-featured');
    Route::delete('/projects/{project}', [AdminProjectDemoController::class, 'destroy'])->name('demo-studio.destroy');
});

// Dedicated 404 Route
Route::get('/404', [CampaignController::class, 'notFound'])->name('not-found');

// Campaign Lead Submission Route (stores into `lead_details`)
Route::post('/campaign-lead', [CampaignController::class, 'storeLead'])->name('campaign.lead.store');

// Campaign-wise Dynamic Routes (`/<campaign>/{username}`) configured in config/campaigns.php
foreach (array_keys(config('campaigns', [])) as $campaignSlug) {
    Route::get("/{$campaignSlug}/{username}", [CampaignController::class, 'show'])
        ->defaults('campaign', $campaignSlug)
        ->name("campaign.{$campaignSlug}");
}

// Root-level Dynamic Username Route (`/{username}`) — kept last after all static routes
Route::get('/{username}', [CampaignController::class, 'showDirect'])
    ->where('username', '^(?!admin$|services$|about$|platform$|packages$|mobile-app$|contact$|pricing$|quote$|blog$|projects$|demo-studio$|mlm-software-company-meerut$|ai-integration$|forget-password$|404$|api$|uploads$|frontendassets$|favicon).*$')
    ->name('user.public.profile');
