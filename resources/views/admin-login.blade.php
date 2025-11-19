<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Panel Login</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>



<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="login-card shadow-sm p-4">

        <h2 class="mb-4 text-center">Admin Panel Login</h2>

         @if(Session::has('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ Session::get('error') }}
                        </div>
                    @endif
        <!-- Admin Login Form -->
        <form action="{{route('loginpost')}}" method="POST" class="login-form">
            @csrf
          <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Admin Email" >
          </div>
          <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" >
          </div>

          <button type="submit" class="btn btn-primary w-100">Login</button>


          <!-- No register link for admin -->

        </form>

           <a href="{{url('/')}}" class="btn btn-dark w-100 mt-2">Back</a>




      </div>
    </div>
  </div>
</section>
</body>
</html>
