<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{url('assets/style.css')}}" rel="stylesheet">


  </head>
<body>
    <!-- top-Header with Menu -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
       <a href="student-dashboard.php" class="navbar-brand mb-0 h1">Student Panel</a>
        <button class="btn btn-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu">
            Menu ☰
        </button>
    </div>
</nav>

<!-- Offcanvas Menu -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasMenu">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <ul class="list-unstyled">
            <li><a href="{{url('student-dashboard')}}" class="text-decoration-none">Dashboard</a></li>
            <li><a href="{{url('student-internship')}}" class="text-decoration-none">Browse Internships</a></li>
            <li><a href="{{url('student-profile')}}" class="text-decoration-none">My Profile</a></li>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                @method('DELETE')
            <li>
                  <button class="btn btn-danger" type="submit">Logout</button>
            </li>
            </form>
        </ul>
    </div>
</div>


<!-- Student Dashboard Header -->
<div id="dashboardHeader">
    <h1>Student Dashboard</h1>

    <ul class="nav justify-content-center align-items-center" id="dashboardMenu">

        <li class="nav-item">
            <a href="{{url('student-dashboard')}}" class="nav-link">Dashboard</a>
        </li>

        <li class="nav-item">
            <a href="{{url('student-internship')}}" class="nav-link">Browse Internships</a>
        </li>

        <li class="nav-item">
            <a href="{{url('student-profile')}}" class="nav-link">My Profile</a>
        </li>

                <form action="{{ route('logout') }}" method="POST">
                @csrf
                @method('DELETE')
            <li>
                  <button class="btn btn-danger" type="submit">Logout</button>
            </li>
            </form>
    </ul>
</div>


