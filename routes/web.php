<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\N8n\N8nWorkspaceController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('n8n.dashboard')
    : redirect()->route('login')
)->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── Standalone KIUQ n8n AI Automation Workspace (Digital Media Only) ─────────
Route::middleware('auth')
    ->prefix('n8n')
    ->name('n8n.')
    ->group(function () {
        Route::get('/', [N8nWorkspaceController::class, 'dashboard'])
            ->middleware('ai.permission:digital.stats.view|admin.audit.read|admin.ai.configure')
            ->name('dashboard');

        Route::get('/dashboard/live', [N8nWorkspaceController::class, 'dashboardLive'])
            ->middleware('ai.permission:digital.stats.view|admin.audit.read|admin.ai.configure')
            ->name('dashboard.live');

        Route::post('/autonomous/trigger', [N8nWorkspaceController::class, 'triggerAutonomousShift'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('autonomous.trigger');

        Route::post('/autonomous/resume-limit', [N8nWorkspaceController::class, 'resumeFromAiLimit'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('autonomous.resume-limit');

        Route::post('/autonomous/pause-toggle', [N8nWorkspaceController::class, 'toggleShiftPause'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('autonomous.pause-toggle');

        Route::get('/notifications/live', [N8nWorkspaceController::class, 'notificationsLive'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure|admin.audit.read')
            ->name('notifications.live');

        Route::post('/notifications/read-all', [N8nWorkspaceController::class, 'markNotificationsRead'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure|admin.audit.read')
            ->name('notifications.read-all');

        Route::get('/reviews', [N8nWorkspaceController::class, 'reviews'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|qc.review|admin.ai.configure')
            ->name('reviews');

        Route::post('/reviews/clear', [N8nWorkspaceController::class, 'clearReviews'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|qc.review|admin.ai.configure')
            ->name('reviews.clear');

        Route::get('/digital', [N8nWorkspaceController::class, 'digitalHub'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure')
            ->name('digital');

        // Dedicated SEO Blogs & Google Docs Engine
        Route::get('/blogs', [N8nWorkspaceController::class, 'blogsHub'])
            ->middleware('ai.permission:digital.ai.view|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure')
            ->name('blogs');

        // Dedicated 7-Channel Social Media Hub (19:00 ICT + API / Ready-to-Post Configurator + Connection Guide)
        Route::get('/social', [N8nWorkspaceController::class, 'socialHub'])
            ->middleware('ai.permission:digital.ai.view|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure')
            ->name('social');

        Route::post('/social/channels', [N8nWorkspaceController::class, 'saveSocialChannelSettings'])
            ->middleware('ai.permission:digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('social.channels.save');

        Route::post('/digital/launch', [N8nWorkspaceController::class, 'launchDigitalAutomation'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('digital.launch');

        Route::post('/digital/content-schedule', [N8nWorkspaceController::class, 'saveContentSchedule'])
            ->middleware('ai.permission:digital.stats.view|digital.content.approve|admin.ai.configure')
            ->name('digital.content-schedule');

        // Central File Manager Hub (All Websites / framework / wordpress / web1, web2...) + Full OS FS Operations
        Route::get('/file-manager', [N8nWorkspaceController::class, 'fileManagerHub'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure')
            ->name('file-manager');

        Route::get('/file-manager/fs/tree', [N8nWorkspaceController::class, 'fileManagerTree'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure')
            ->name('file-manager.fs.tree');

        Route::post('/file-manager/fs/mkdir', [N8nWorkspaceController::class, 'fileManagerMkdir'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('file-manager.fs.mkdir');

        Route::post('/file-manager/fs/create-file', [N8nWorkspaceController::class, 'fileManagerCreateFile'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('file-manager.fs.create-file');

        Route::post('/file-manager/fs/rename', [N8nWorkspaceController::class, 'fileManagerRename'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('file-manager.fs.rename');

        Route::post('/file-manager/fs/copy', [N8nWorkspaceController::class, 'fileManagerCopy'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('file-manager.fs.copy');

        Route::post('/file-manager/fs/move', [N8nWorkspaceController::class, 'fileManagerMove'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('file-manager.fs.move');

        Route::post('/file-manager/fs/delete', [N8nWorkspaceController::class, 'fileManagerDelete'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('file-manager.fs.delete');

        Route::post('/file-manager/fs/upload', [N8nWorkspaceController::class, 'fileManagerUpload'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('file-manager.fs.upload');

        Route::get('/file-manager/download/{scope}', [N8nWorkspaceController::class, 'downloadFolderZip'])
            ->whereIn('scope', ['all', 'framework', 'wordpress'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure')
            ->name('file-manager.download-folder');

        Route::get('/websites/{slug}/files-list', [N8nWorkspaceController::class, 'listWebsiteFilesJson'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure')
            ->name('websites.files.list');

        Route::post('/websites/{slug}/file-create', [N8nWorkspaceController::class, 'createWebsiteFile'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('websites.file.create');

        // Interactive Code & Database File Manager + Post-Creation Domain Editor
        Route::get('/websites/{slug}/manager', [N8nWorkspaceController::class, 'websiteFileManager'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure')
            ->name('websites.manager');

        Route::get('/websites/{slug}/file', [N8nWorkspaceController::class, 'readWebsiteFile'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure')
            ->name('websites.file.read');

        Route::post('/websites/{slug}/file', [N8nWorkspaceController::class, 'saveWebsiteFile'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('websites.file.save');

        Route::post('/websites/{slug}/meta', [N8nWorkspaceController::class, 'updateWebsiteMeta'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|admin.ai.configure')
            ->name('websites.meta.update');

        Route::get('/websites/{slug}/download', [N8nWorkspaceController::class, 'downloadWebsiteZip'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure')
            ->name('websites.download');

        Route::get('/digital/monitor-status', [N8nWorkspaceController::class, 'digitalMonitorStatus'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure')
            ->name('digital.monitor-status');

        Route::get('/monitor', [N8nWorkspaceController::class, 'liveMonitor'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|digital.stats.view|qc.review|admin.ai.configure')
            ->name('monitor');

        Route::post('/reviews/{draft}/decide', [N8nWorkspaceController::class, 'decideDraft'])
            ->middleware('ai.permission:digital.listing.approve|digital.content.approve|qc.review|admin.ai.configure')
            ->name('reviews.decide');

        Route::get('/drafts/{draft}/doc', [N8nWorkspaceController::class, 'viewDraftDoc'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|qc.review|admin.ai.configure')
            ->name('drafts.doc');

        Route::get('/drafts/{draft}/docx', [N8nWorkspaceController::class, 'downloadDraftDocx'])
            ->middleware('ai.permission:digital.ai.view|digital.listing.approve|digital.content.approve|qc.review|admin.ai.configure')
            ->name('drafts.docx');

        Route::get('/workflows', [N8nWorkspaceController::class, 'workflows'])
            ->middleware('ai.permission:admin.ai.configure')
            ->name('workflows');

        Route::post('/workflows/test', [N8nWorkspaceController::class, 'triggerTest'])
            ->middleware('ai.permission:admin.ai.configure')
            ->name('workflows.test');

        Route::get('/access', [N8nWorkspaceController::class, 'access'])
            ->middleware('ai.permission:admin.users.manage')
            ->name('access');

        Route::post('/access/users', [N8nWorkspaceController::class, 'createUser'])
            ->middleware('ai.permission:admin.users.manage')
            ->name('access.users.create');

        Route::post('/access/users/{user}/toggle', [N8nWorkspaceController::class, 'toggleUserStatus'])
            ->middleware('ai.permission:admin.users.manage')
            ->name('access.users.toggle');

        Route::post('/access/users/{user}/reset-password', [N8nWorkspaceController::class, 'resetUserPassword'])
            ->middleware('ai.permission:admin.users.manage')
            ->name('access.users.reset-password');

        Route::post('/access/users/{user}/unlock', [N8nWorkspaceController::class, 'unlockUser'])
            ->middleware('ai.permission:admin.users.manage')
            ->name('access.users.unlock');

        Route::post('/access/invalidate-sessions', [N8nWorkspaceController::class, 'invalidateOtherSessions'])
            ->middleware('ai.permission:admin.users.manage')
            ->name('access.invalidate-sessions');

        Route::post('/access/grant', [N8nWorkspaceController::class, 'grantRole'])
            ->middleware('ai.permission:admin.users.manage')
            ->name('access.grant');

        Route::post('/access/revoke', [N8nWorkspaceController::class, 'revokeRole'])
            ->middleware('ai.permission:admin.users.manage')
            ->name('access.revoke');

        Route::post('/access/staff', [N8nWorkspaceController::class, 'updateStaff'])
            ->middleware('ai.permission:admin.users.manage')
            ->name('access.staff');

        Route::get('/settings', [N8nWorkspaceController::class, 'settings'])
            ->middleware('ai.permission:admin.tokens.manage,admin.ai.configure')
            ->name('settings');

        Route::post('/settings', [N8nWorkspaceController::class, 'updateSettings'])
            ->middleware('ai.permission:admin.ai.configure')
            ->name('settings.update');

        Route::post('/settings/tokens', [N8nWorkspaceController::class, 'createToken'])
            ->middleware('ai.permission:admin.tokens.manage')
            ->name('tokens.create');

        Route::post('/settings/tokens/{token}/revoke', [N8nWorkspaceController::class, 'revokeToken'])
            ->middleware('ai.permission:admin.tokens.manage')
            ->name('tokens.revoke');

        Route::get('/audit-log', [N8nWorkspaceController::class, 'auditLog'])
            ->middleware('ai.permission:admin.audit.read')
            ->name('audit-log');
    });
