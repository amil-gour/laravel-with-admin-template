<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/home',[HomeController::class,'index'])->name('home');
Route::get('/job-Details/{id}',[HomeController::class,'jobDetail'])->name('jobDetail');

Route::group(['middleware' => 'guest'], function(){
        Route::get('/register',[AccountController::class,'registration'])->name(' registration');
        Route::post('/process-register',[AccountController::class,'processRegistration'])->name('processRegistration');
        Route::get('/login',[AccountController::class,'login'])->name('login');
        Route::post('/authenticate',[AccountController::class,'authenticate'])->name('authenticate');
        
        });



 Route::group(['middleware' => 'auth'], function(){       
   Route::get('/logout',[AccountController::class,'logout'])->name('logout');
   Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard'); 
   Route::get('/profile',[ProfileController::class,'index'])->name('profile'); 
   Route::post('/update-profile',[ProfileController::class,'updateProfile'])->name('updateProfile');
   Route::post('/update-profile-pic',[ProfileController::class,'profilePicUpdate'])->name('profilePicUpdate');
   Route::get('/create-job',[JobController::class,'index'])->name('cteateJob');
   Route::post('/save-job',[JobController::class,'saveJob'])->name('saveJob');
   Route::get('/my-job',[JobController::class,'myJob'])->name('myJob');
   Route::get('/my-jobs/edit/{jobId}',[JobController::class,'editJob'])->name('editJob');  
   Route::post('/update-job/{jobId}',[JobController::class,'updateJob'])->name('updateJob');   
   Route::post('/delete-job',[JobController::class,'deleteJob'])->name('deleteJob');
   });