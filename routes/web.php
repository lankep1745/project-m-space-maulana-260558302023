<?php

use App\Http\Controllers\AcademyController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\AiToolsController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\CashflowController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TargetController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'public.home')->name('public.home');
Route::view('/fitur', 'public.features')->name('public.features');
Route::view('/preview', 'public.preview')->name('public.preview');
Route::view('/tentang', 'public.about')->name('public.about');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/onboarding/complete', [DashboardController::class, 'completeOnboarding'])->name('onboarding.complete');

    // Fitur #24: Omnipresent Smart AI Copilot
    Route::post('/ai/copilot/chat', [AiAssistantController::class, 'copilotChat'])->name('ai.copilot.chat');

    // Modul 1: 6 Smart Financial Calculators
    Route::prefix('calculators')->name('calculators.')->group(function () {
        Route::get('/hpp', [CalculatorController::class, 'hpp'])->name('hpp');
        Route::post('/hpp/save', [CalculatorController::class, 'saveHpp'])->name('hpp.save');
        Route::get('/pricing', [CalculatorController::class, 'pricing'])->name('pricing');
        Route::post('/pricing/apply', [CalculatorController::class, 'applyPricing'])->name('pricing.apply');
        Route::get('/bep', [CalculatorController::class, 'bep'])->name('bep');
        Route::get('/budgeting', [CalculatorController::class, 'budgeting'])->name('budgeting');
        Route::get('/promo', [CalculatorController::class, 'promo'])->name('promo');
        Route::get('/profit-sharing', [CalculatorController::class, 'profitSharing'])->name('profit-sharing');
    });

    // Modul 2: 5 AI Co-Pilot Tools
    Route::prefix('ai')->name('ai.')->group(function () {
        Route::get('/business-idea', [AiToolsController::class, 'businessIdea'])->name('idea');
        Route::post('/business-idea', [AiToolsController::class, 'generateBusinessIdea'])->name('idea.generate');

        Route::get('/copywriting', [AiToolsController::class, 'copywriting'])->name('copywriting');
        Route::post('/copywriting', [AiToolsController::class, 'generateCopywriting'])->name('copywriting.generate');

        Route::get('/financial-roaster', [AiToolsController::class, 'financialRoaster'])->name('roaster');
        Route::post('/financial-roaster', [AiToolsController::class, 'generateFinancialRoaster'])->name('roaster.generate');

        Route::get('/swot-analyzer', [AiToolsController::class, 'swotAnalyzer'])->name('swot');
        Route::post('/swot-analyzer', [AiToolsController::class, 'generateSwotAnalyzer'])->name('swot.generate');

        Route::get('/brand-maker', [AiToolsController::class, 'brandMaker'])->name('brand');
        Route::post('/brand-maker', [AiToolsController::class, 'generateBrandMaker'])->name('brand.generate');
    });

    // Modul 3: 5 Operational Engines (CRUD & PDF/WA)
    Route::prefix('operations')->name('operations.')->group(function () {
        Route::get('/cashflow', [CashflowController::class, 'index'])->name('cashflow.index');
        Route::post('/cashflow', [CashflowController::class, 'store'])->name('cashflow.store');
        Route::put('/cashflow/{transaction}', [CashflowController::class, 'update'])->name('cashflow.update');
        Route::delete('/cashflow/{transaction}', [CashflowController::class, 'destroy'])->name('cashflow.destroy');

        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
        Route::put('/inventory/{product}', [InventoryController::class, 'update'])->name('inventory.update');
        Route::patch('/inventory/{product}/adjust', [InventoryController::class, 'adjust'])->name('inventory.adjust');
        Route::delete('/inventory/{product}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::patch('/invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])->name('invoices.status');
        Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
        Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');

        Route::get('/targets', [TargetController::class, 'index'])->name('targets.index');
        Route::post('/targets', [TargetController::class, 'store'])->name('targets.store');
        Route::put('/targets/{target}', [TargetController::class, 'update'])->name('targets.update');
        Route::delete('/targets/{target}', [TargetController::class, 'destroy'])->name('targets.destroy');

        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    });

    // Modul 4: Export Laporan Keuangan PDF & Excel (#18)
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/export', [ReportController::class, 'index'])->name('index');
        Route::get('/export/pdf', [ReportController::class, 'downloadPdf'])->name('pdf');
        Route::get('/export/excel', [ReportController::class, 'downloadExcel'])->name('excel');
    });

    // Modul 4: Gen-Z Bite-Sized Business Academy (#19)
    Route::get('/academy', [AcademyController::class, 'index'])->name('academy.index');
    Route::get('/academy/{slug}', [AcademyController::class, 'show'])->name('academy.show');

    // Modul 4: Community Forum & Pitching Wall (#20)
    Route::prefix('forum')->name('forum.')->group(function () {
        Route::get('/', [ForumController::class, 'index'])->name('index');
        Route::post('/', [ForumController::class, 'store'])->name('store');
        Route::get('/{post}', [ForumController::class, 'show'])->name('show');
        Route::post('/{post}/upvote', [ForumController::class, 'upvote'])->name('upvote');
        Route::post('/{post}/comments', [ForumController::class, 'storeComment'])->name('comments.store');
    });

    // Admin Command Panel & Academy CRUD (Dilindungi Middleware role:admin)
    Route::middleware('role:admin')->group(function () {
        Route::post('/academy', [AcademyController::class, 'store'])->name('academy.store');
        Route::put('/academy/{module}', [AcademyController::class, 'update'])->name('academy.update');
        Route::delete('/academy/{module}', [AcademyController::class, 'destroy'])->name('academy.destroy');

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/panel', [AdminController::class, 'panel'])->name('panel');
            Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
            Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
            Route::delete('/forum/{post}', [AdminController::class, 'destroyForumPost'])->name('forum.destroy');
        });
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
