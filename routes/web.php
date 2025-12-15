<?php

use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\FinalReportController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\InvestigationController;
use App\Models\Incident;

Route::get('/', function () {
    return view('index');
});

// AUTH
Route::get('/register', function () {
    return view('auth.register');
})->name('register.view');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// HALAMAN DASHBOARD MAHASISWA
Route::get('/mahasiswa', function () {
    return view('mahasiswa.mahasiswadashboard');
})->name('mahasiswa.dashboard');

// HALAMAN DASHBOARD IRT
Route::get('/irt', function () {
    return view('irt.dashboard');
})->name('irt.dashboard');

Route::prefix('irt')->group(function () {
    Route::get('/manajemen-insiden', fn() => view('irt.manajemenInsiden'))->name('irt.manajemenInsiden');
    Route::get('/incoming', fn() => view('irt.incoming'))->name('irt.incoming');
    Route::get('/investigasi', fn() => view('irt.investigasi'))->name('irt.investigasi');
    Route::get('/final-report', fn() => view('irt.finalReport'))->name('irt.finalReport');
    Route::get('/log-aktivitas', fn() => view('irt.logAktivitas'))->name('irt.logAktivitas');
    Route::get('/setting', fn() => view('irt.setting'))->name('irt.setting');
});

// ROUTE YANG BUTUH LOGIN
Route::middleware('auth:sanctum')->group(function () {

    // info user & logout
    Route::get('/me',     [AuthController::class, 'me']);
    Route::post('/logout',[AuthController::class, 'logout']);

    // UPDATE PROFIL USER
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // === Mahasiswa: kirim laporan insiden ===
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/incidents', [IncidentController::class, 'index'])->name('incidents.index');
        Route::post('/incidents', [IncidentController::class, 'store']);
    });

    Route::middleware('role:irt')->prefix('irt')->group(function () {

        // ==== INCIDENT API UNTUK IRT ====
        Route::get('/incidents', [IncidentController::class, 'irtIndex']);
        Route::get('/incidents/stats', [IncidentController::class, 'statsForIrt']);
        Route::post('/incidents', [IncidentController::class, 'irtStore']);
        Route::get('/incidents/{incident}', [IncidentController::class, 'irtShow']);
        Route::put('/incidents/{incident}', [IncidentController::class, 'irtUpdate']);
        Route::patch('/incidents/{incident}/status', [IncidentController::class, 'irtUpdateStatus']);
        Route::delete('/incidents/{incident}', [IncidentController::class, 'irtDestroy']);

        // ==== INVESTIGATION API UNTUK IRT ====
        Route::get('/investigations', [InvestigationController::class, 'index']);
        Route::post('/investigations', [InvestigationController::class, 'store']);
        Route::patch('/investigations/{investigation}', [InvestigationController::class, 'update']);

        // === FINAL REPORT API UNTUK IRT ===
        Route::get('/final-reports',  [FinalReportController::class, 'index']);
        Route::post('/final-reports', [FinalReportController::class, 'store']);

        Route::get('/activity-logs', [ActivityLogController::class, 'index']);
        Route::get('/activity-logs/stats', [ActivityLogController::class, 'stats']);
        Route::get('/activity-logs/export', [ActivityLogController::class, 'exportCsv']);
        Route::delete('/activity-logs/purge', [ActivityLogController::class, 'purgeOld']);
        Route::get('/activity-logs/{activityLog}', [ActivityLogController::class, 'show']);

        Route::get('/workspace/{incident}', function (Incident $incident) {
            return view('irt.workspace', [
                'incidentId' => $incident->id
            ]);
        })->name('irt.workspace');

        Route::post('/incidents/{incident}/evidences', [EvidenceController::class, 'store'])
            ->name('irt.incidents.evidences.store');
    });


});
