<?php


use App\Http\Controllers\Api\CinemaController;
use App\Http\Controllers\Api\SeatController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MovieController;
use App\Http\Controllers\Api\ShowtimeController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PromotionController;
use App\Http\Controllers\Api\UpcomingMovieController;
use App\Http\Controllers\ForgotPasswordController;
use App\Models\Booking;

//dang ki / dang nhap
Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/upload-avatar',[AuthController::class,'uploadAvatar']);
Route::post('/update',[AuthController::class,'update']);
//danh sach phim
Route::get('/movies',[MovieController::class,'index']);
Route::get('/movies/{id}',[MovieController::class,'show']);
//danh sach tin tuc
 Route::get('/newsList',[NewsController::class,'index']);
 Route::get('/newsList/{id}',[NewsController::class,'show']);
// danh sach khuyen mai
Route::get('/promotions',[PromotionController::class,'index']);
Route::get('/promotion/{id}',[PromotionController::class,'show']);
//danh phim sap ra mat
Route::get('/upcomingMovies',[UpcomingMovieController::class,'index']);
Route::get('/upcomingMovies/{id}',[UpcomingMovieController::class,'show']);


Route::get('/cinemas',[CinemaController::class,'index']);
Route::get('/showtimes',[ShowtimeController::class,'index']);
Route::get('/showtimes/{id}',[ShowtimeController::class,'show']);
Route::get('/showtimes/{id}/seats',[SeatController::class,'getByShowtime']);
Route::get('/showtimes/seats/{id}',[SeatController::class,'getByShowtime']);

Route::post('/bookings',[BookingController::class,'store']);
Route::get('/booking/{userId}',[BookingController::class,'index']);

Route::post('/payments',[PaymentController::class,'store']);
Route::get('/bookings/all/{id}',[BookingController::class,'getAllBookings']);
// ====
Route::get('/showtimeByCinemas/{cinema_id}',[ShowtimeController::class,'showtimeByCinema']);
Route::get('/user/{id}',[AuthController::class,'getUserById']);
Route::post('/user/changePass',[AuthController::class,'changePassword']);
// quen mat khau 
Route::post('forgot-password/send-otp',[ForgotPasswordController::class,'sendOTP']);
Route::post('forgot-password/reset',[ForgotPasswordController::class,'resetPassword']);