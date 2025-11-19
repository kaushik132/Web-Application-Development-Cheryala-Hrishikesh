<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Registration</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>

<section id="studentRegister" class="py-5" style="background-color: #f0f8ff1a;">
  <div class="container">
    <div class="card shadow-sm p-4 mx-auto" style="max-width : 400px;">
      <h2 class="mb-4 text-center">Student Registration</h2>

      @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>

      @endif

      <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" placeholder="Enter your full name" >
          <span>
            @error('name')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </span>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="Enter your email" >
            <span>
                @error('email')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </span>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Enter password" >
            <span>
                @error('password')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </span>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-3">Register</button>
      </form>

      <div class="text-center mt-3">
        <small>Already have an account? <a href="{{url('student-login')}}">Login</a></small>
      </div>
    </div>
  </div>
</section>


</body>
</html>
