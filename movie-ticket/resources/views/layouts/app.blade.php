<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Movie Manager')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg  mb-4"style='background-color:pink'>
        <div class="container">
            <a href="{{route('admin.movies.index')}}" class="navbar-brand">Movie</a>
            <a href="{{route('admin.cinemas.index')}}" class="navbar-brand">Cinemas</a>
            <a href="{{route('admin.showtimes.index')}}" class="navbar-brand">Showtime</a>
            <a href="{{route('admin.seats.index')}}" class="navbar-brand">Seat</a>
            <a href="{{route('admin.users.index')}}" class="navbar-brand">User</a>
            <a href="{{route('admin.bookings.index')}}" class="navbar-brand">Booking</a>
            <a href="{{route('admin.payments.index')}}" class="navbar-brand">Payment</a>
            <a href="{{route('admin.promotions.index')}}" class="navbar-brand">Promotion</a>
            <a href="{{route('admin.newsList.index')}}" class="navbar-brand">News</a>
            <a href="{{route('admin.upcomingMovies.index')}}" class="navbar-brand">upcomingMovie</a>
            
        </div>
    </nav>
    <div class="container">
        @yield('content')
    </div>
    <footer class="text-center mt-4 mb-2">
        <small>© 2025 Movie Manager App</small>
    </footer>
</body>
</html>