<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard\Dashboard;
use App\Livewire\Parameter\ParameterCrud;
use App\Livewire\Parameter\BankOperatorCrud;
use App\Livewire\Parameter\WalletTypeCrud;
use App\Livewire\Parameter\WalletTransferCrud;


use App\Livewire\Settings\BusinessCrud;
use App\Livewire\Settings\ProfileCrud;
use App\Livewire\Settings\ChangePasswordCrud;

use App\Livewire\Clients\ClientsCrud;
use App\Livewire\Clients\RankClientHero;



use App\Livewire\Settings\GlobalSettingsCrud;
use App\Livewire\Settings\GenerationCommissionCrud;
use App\Livewire\Settings\DepositeCommissionCrud;
use App\Livewire\Settings\InvestmentChargeCrud;
use App\Livewire\Refund\RefundCrud;

use App\Livewire\P2P\P2PCrud;
use App\Livewire\Transfer\TransferCrud;
use App\Livewire\Investment\InvestmentCrud;
 
 
use App\Livewire\Income\IncomeDailyCrud;
use App\Livewire\Income\IncomeGenerationCrud;
use App\Livewire\Income\IncomeReferenceCrud;
use App\Livewire\Income\IncomeSalaryCrud;
use App\Livewire\Income\IncomeIBCrud;

 
use App\Livewire\Settings\RateCrud;
use App\Livewire\Settings\SalarySlotCrud;

use App\Livewire\Deposit\DepositCrud;
use App\Livewire\Withdraw\WithdrawCrud;
use App\Livewire\Settings\ClientAnnouncementsCrud;
use App\Livewire\Settings\ClientBannersCrud;
use App\Livewire\Website\PhotoGalleryCrud;
use App\Livewire\Chat\ChatInbox;
use App\Http\Controllers\Admin\DownloadDatabaseBackupController;




Route::get('/', function () {

    $galleryPhotos = \App\Models\PhotoGallery::query()
        ->active()
        ->orderBy('sort_order', 'asc')
        ->orderBy('id', 'desc')
        ->get();

    return view('home', [
        'galleryPhotos' => $galleryPhotos,
    ]);

})->name('home');



Route::get('/portal', Login::class)->name('login');

Route::middleware(['auth'])->group(function () {



    Route::middleware(['auth', 'can:manage-client-passwords', 'signed'])
        ->get('/admin/database-backups/download/{filename}', DownloadDatabaseBackupController::class)
        ->name('admin.database-backups.download');
 

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::get('/profile', ProfileCrud::class)->name('profile.index');
    Route::get('/change-password', ChangePasswordCrud::class)->name('change-password.index');



    Route::get('/bussiness', BusinessCrud::class)->name('bussiness.index');

    Route::get('/parameter', ParameterCrud::class)->name('parameter.index');
    Route::get('/bank-operator', BankOperatorCrud::class)->name('bank-operator.index');
    Route::get('/wallet-type', WalletTypeCrud::class)->name('wallet-type.index');
    Route::get('/wallet-transfer', WalletTransferCrud::class)->name('wallet-transfer.index');



    Route::get('/rate', RateCrud::class)->name('rate.index');
    Route::get('/global-settings', GlobalSettingsCrud::class)->name('global-settings.index');

    Route::get('/salary-slot', SalarySlotCrud::class)->name('salary-slot.index');


    Route::get('/generation-commission', GenerationCommissionCrud::class)->name('generation-commission.index');
    Route::get('/investment-commission', DepositeCommissionCrud::class)->name('deposite-commission.index');
    Route::get('/investment-charge', InvestmentChargeCrud::class)->name('investment-charge.index');
    
    Route::get('/clients', ClientsCrud::class)->name('clients.index');
    Route::get('/deposit', DepositCrud::class)->name('deposit.index');
    Route::get('/withdraw', WithdrawCrud::class)->name('withdraw.index');
    Route::get('/refund', RefundCrud::class)->name('refund.index');

    Route::get('/p2p', P2PCrud::class)->name('p2p.index');
    Route::get('/transfer', TransferCrud::class)->name('transfer.index');

    Route::get('/investment', InvestmentCrud::class)->name('investment.index');


    Route::get('/reference', IncomeReferenceCrud::class)->name('reference.index');
    Route::get('/daily', IncomeDailyCrud::class)->name('daily.index');
    Route::get('/generation', IncomeGenerationCrud::class)->name('generation.index');
    Route::get('/salary', IncomeSalaryCrud::class)->name('salary.index');
    Route::get('/ib', IncomeIBCrud::class)->name('ib.index');

    Route::get(
        '/client-announcements',
        ClientAnnouncementsCrud::class
    )
    ->middleware('can:manage-client-passwords')
    ->name('client-announcements.index');


    Route::get(
        '/client-banners',
        ClientBannersCrud::class
    )
    ->middleware('can:manage-client-passwords')
    ->name('client-banners.index');


    Route::get(
        '/admin/website/photo-gallery',
        PhotoGalleryCrud::class
    )
    ->middleware('can:manage-client-passwords')
    ->name('website.photo-gallery.index');
    
   // Route::get('/parameter', ParameterCrud::class)->name('parameter.index');

    Route::get('/rank-client-hero', RankClientHero::class)
        ->name('rank-client-hero.index');

    Route::post('/logout', function () {

        $user = auth()->user();

        // Mark admin offline before logout.
        if ($user && (int) $user->is_admin === 1) {
            $user->forceFill([
                'last_seen_at' => null,
            ])->save();
        }

        auth()->logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');

    })->name('logout');
    

    Route::get('/chat', ChatInbox::class)
    ->name('chat.index');

    // Secure Admin Chat Attachment Download
    Route::get(
        '/chat/attachments/{attachmentId}/download',
        [
            \App\Http\Controllers\Api\ChatAttachmentController::class,
            'adminDownload'
        ]
    )
    ->middleware('auth')
    ->whereNumber('attachmentId')
    ->name('admin.chat.attachments.download');



    // Step 31.6.7.4.2: Secure Admin Chat Attachment Preview
    Route::get(
        '/chat/attachments/{attachmentId}/preview',
        [
            \App\Http\Controllers\Api\ChatAttachmentController::class,
            'adminPreview'
        ]
    )
        ->middleware('auth')
        ->whereNumber('attachmentId')
        ->name('admin.chat.attachments.preview');


    Route::post('/admin/chat/heartbeat', function (
        \Illuminate\Http\Request $request
    ) {
        $user = \Illuminate\Support\Facades\Auth::user();

        abort_unless($user && (int) $user->is_admin === 1, 403);

        $data = [
            'last_seen_at' => now(),
        ];

        // Only update activity when the browser reports actual activity.
        if ($request->boolean('active')) {
            $data['last_activity_at'] = now();
        }

        $user->forceFill($data)->save();

        return response()->json([
            'success' => true,
        ]);
    })->middleware('auth')->name('admin.chat.heartbeat');

}); 
