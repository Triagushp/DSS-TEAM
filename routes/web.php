<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DataTestingController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\TestingController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Klasifikasi Sentimen
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);


Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | DATA TRAINING
        |--------------------------------------------------------------------------
        */
        Route::prefix('training')
            ->name('training.')
            ->group(function () {

                // Halaman Data Training
                Route::get('/', [TrainingController::class, 'index'])
                    ->name('index');

                // Retrain Model
                Route::post('/retrain', [TrainingController::class, 'retrain'])
                    ->name('retrain');
            });


        /*
        |--------------------------------------------------------------------------
        | DATA TESTING
        |--------------------------------------------------------------------------
        */
        Route::prefix('testing')
            ->name('testing.')
            ->group(function () {

                // Halaman utama testing
                Route::get('/', [TestingController::class, 'index'])
                    ->name('index');

                // Import Data Testing
                Route::get('/import', [DataTestingController::class, 'importForm'])
                    ->name('import.form');

                Route::post('/import', [DataTestingController::class, 'import'])
                    ->name('import');
                Route::get('/edit/{id}', [DataTestingController::class, 'edit'])
                    ->name('edit');

                Route::put('/update/{id}', [DataTestingController::class, 'update'])
                    ->name('update');

                Route::delete('/delete/{id}', [DataTestingController::class, 'delete'])
                    ->name('delete');

                /*
                |--------------------------------------------------------------------------
                | UJI SVM
                |--------------------------------------------------------------------------
                */
                Route::get('/svm', [TestingController::class, 'svmIndex'])
                    ->name('svm');

                Route::post('/svm/uji', [TestingController::class, 'ujiSVM'])
                    ->name('svm.uji');

                /*
                |--------------------------------------------------------------------------
                | UJI NAIVE BAYES
                |--------------------------------------------------------------------------
                */
                Route::get('/nbc', [TestingController::class, 'nbcIndex'])
                    ->name('nbc');

                Route::post('/nbc/uji', [TestingController::class, 'ujiNBC'])
                    ->name('nbc.uji');

                /*
                |--------------------------------------------------------------------------
                | UJI ULANG (Tambahan Agar Tidak Error)
                |--------------------------------------------------------------------------
                */
                Route::post('/uji-ulang', [TestingController::class, 'ujiUlang'])
                    ->name('ujiUlang');

            
                Route::get('/perbandingan', [TestingController::class, 'perbandingan'])
                    ->name('perbandingan');

                Route::get('/evaluasi-lengkap', [TestingController::class, 'evaluasiLengkap'])
                    ->name('evaluasi');
                Route::post('/bagi-data', [DataTestingController::class, 'bagiData'])
                    ->name('bagi.data');
                });

    });