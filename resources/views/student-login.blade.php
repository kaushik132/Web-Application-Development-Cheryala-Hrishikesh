<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Internship Portal</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>
<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="login-card shadow-sm p-4">

        <h2 class="mb-4 text-center">Student Internship Portal</h2>

 @if(Session::has('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ Session::get('error') }}
                        </div>
                    @endif

        <!-- Student Login Form -->
        <form action="{{route('loginpost')}}" method="POST"  class="login-form">
            @csrf
          <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" >
            <span>
                @error('email')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </span>
          </div>
          <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" >
            <span>
                @error('password')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </span>
          </div>

        <button type="submit" class="btn btn-primary w-100 mb-2">Login</button>

          <div class="text-center mt-3">
            <small>Don't have an account? <a href="{{url('/register')}}">Register</a></small>
          </div>
        </form>

        <a href="{{url('/')}}" class="btn btn-dark w-100 mt-2">Back</a>

      </div>
    </div>
  </div>
</section>
</body>
</html>
