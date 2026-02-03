<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CinemaController;
use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\SeatController;
use App\Http\Controllers\Admin\ShowtimeController;
use App\Http\Controllers\Admin\UpcomingMovieController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MovieController::class, 'index'])->name('admin.movies.index');
Route::prefix('admin')->group(function () {
  Route::get('/movies/create', [MovieController::class, 'create'])->name('admin.movies.create');
  Route::post('/movies', [MovieController::class, 'store'])->name('admin.movies.store');
  Route::get('/movies/{id}/edit', [MovieController::class, 'edit'])->name('admin.movies.edit');
  Route::put('/movies/{id}', [MovieController::class, 'update'])->name('admin.movies.update');
  Route::delete('/movies/{id}', [MovieController::class, 'destroy'])->name('admin.movies.destroy');
  //promotion
  Route::get('/promotions', [PromotionController::class, 'index'])->name('admin.promotions.index');
  Route::get('/promotions/create', [PromotionController::class, 'create'])->name('admin.promotions.create');
  Route::post('/promotions', [PromotionController::class, 'store'])->name('admin.promotions.store');
  Route::get('/promotions/{id}/edit', [PromotionController::class, 'edit'])->name('admin.promotions.edit');
  Route::put('/promotions/{id}', [PromotionController::class, 'update'])->name('admin.promotions.update');
  Route::delete('/promotions/{id}', [PromotionController::class, 'destroy'])->name('admin.promotions.destroy');
  //upcomingMovie
  Route::get('/upcomingMovies', [UpcomingMovieController::class, 'index'])->name('admin.upcomingMovies.index');
  Route::get('/upcomingMovies/create', [UpcomingMovieController::class, 'create'])->name('admin.upcomingMovies.create');
  Route::post('/upcomingMovies', [UpcomingMovieController::class, 'store'])->name('admin.upcomingMovies.store');
  Route::get('/upcomingMovies/{id}/edit', [UpcomingMovieController::class, 'edit'])->name('admin.upcomingMovies.edit');
  Route::put('/upcomingMovies/{id}', [UpcomingMovieController::class, 'update'])->name('admin.upcomingMovies.update');
  Route::delete('/upcomingMovies/{id}', [UpcomingMovieController::class, 'destroy'])->name('admin.upcomingMovies.destroy');
  //news
  Route::get('/newsList', [NewsController::class, 'index'])->name('admin.newsList.index');
  Route::get('/newsList/create', [NewsController::class, 'create'])->name('admin.newsList.create');
  Route::post('/newsList', [NewsController::class, 'store'])->name('admin.newsList.store');
  Route::get('/newsList/{id}/edit', [NewsController::class, 'edit'])->name('admin.newsList.edit');
  Route::put('/newsList/{id}', [NewsController::class, 'update'])->name('admin.newsList.update');
  Route::delete('/newsList/{id}', [NewsController::class, 'destroy'])->name('admin.newsList.destroy');
  //cimema

  Route::get('/cinemas', [CinemaController::class, 'index'])->name('admin.cinemas.index');
  Route::get('/cinemas/create', [CinemaController::class, 'create'])->name('admin.cinemas.create');
  Route::post('/cinemas', [CinemaController::class, 'store'])->name('admin.cinemas.store');
  Route::get('/cinemas/{id}/edit', [CinemaController::class, 'edit'])->name('admin.cinemas.edit');
  Route::put('/cinemas/{id}', [CinemaController::class, 'update'])->name('admin.cinemas.update');
  Route::delete('/cinemas/{id}', [CinemaController::class, 'destroy'])->name('admin.cinemas.destroy');
  //showtime
  Route::get('/showtime', [ShowtimeController::class, 'index'])->name('admin.showtimes.index');
  Route::get('/showtime/create', [ShowtimeController::class, 'create'])->name('admin.showtimes.create');
  Route::post('/showtime', [ShowtimeController::class, 'store'])->name('admin.showtimes.store');
  Route::get('/showtime/{showtime}/edit', [ShowtimeController::class, 'edit'])->name('admin.showtimes.edit');
  Route::put('/showtime/{showtime}', [ShowtimeController::class, 'update'])->name('admin.showtimes.update');
  Route::delete('/showtime/{showtime}', [ShowtimeController::class, 'destroy'])->name('admin.showtimes.destroy');
  //seat
  Route::get('/seat', [SeatController::class, 'index'])->name('admin.seats.index');
  Route::get('/seat/create', [SeatController::class, 'create'])->name('admin.seats.create');
  Route::post('/seat', [SeatController::class, 'store'])->name('admin.seats.store');
  Route::get('/seat/{seat}/edit', [SeatController::class, 'edit'])->name('admin.seats.edit');
  Route::put('/seat/{seat}', [SeatController::class, 'update'])->name('admin.seats.update');
  Route::delete('/seat/{seat}', [SeatController::class, 'destroy'])->name('admin.seats.destroy');
  //user 
  Route::get('/user', [UserController::class, 'index'])->name('admin.users.index');
  Route::get('/user/create', [UserController::class, 'create'])->name('admin.users.create');
  Route::post('/user', [UserController::class, 'store'])->name('admin.users.store');
  Route::get('/user/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
  Route::put('/user/{user}', [UserController::class, 'update'])->name('admin.users.update');
  Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
  //booking
  Route::get('/booking', [BookingController::class, 'index'])->name('admin.bookings.index');
  Route::get('/booking/create', [BookingController::class, 'create'])->name('admin.bookings.create');
  Route::post('/booking/store', [BookingController::class, 'store'])->name('admin.bookings.store');
  Route::get('/booking/{id}/edit', [BookingController::class, 'edit'])->name('admin.bookings.edit');
  Route::get('/booking/{id}', [BookingController::class, 'show'])->name('admin.bookings.show');
  Route::put('/booking/{id}', [BookingController::class, 'update'])->name('admin.bookings.update');
  Route::delete('/booking/{id}', [BookingController::class, 'destroy'])->name('admin.bookings.destroy');
  //payment
  Route::get('/payment', [PaymentController::class, 'index'])->name('admin.payments.index');
  Route::get('/payment/create/{booking?}', [PaymentController::class, 'create'])->name('admin.payments.create');
  Route::post('/payment/store', [PaymentController::class, 'store'])->name('admin.payments.store');
  //  Route::get('/payment/{id}', [PaymentController::class, 'show'])->name('admin.payments.show');
  Route::delete('/payment/{id}', [PaymentController::class, 'destroy'])->name('admin.payments.destroy');
});
