@extends('dashboard.layout.main')
@section('content')

<section id="myProfile" class="py-5" style="background-color: #f0f8ff1a;">
  <div class="container">
    <div class="card shadow-sm p-4 mx-auto" style="max-width: 900px;">
      <h2 class="mb-4 text-center">My Profile</h2>

        @if (Session::has('success'))
                    <div class="alert alert-success" role="alert">
                        {{ Session::get('success') }}
                    </div>
                @endif
      <form action="{{route('admin.update')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <!-- Profile Picture -->
        <div class="mb-3 text-center">
          <label class="form-label d-block">Profile Picture</label>
          <input type="file" name="profile" value="{{ Auth::user()->profile }}" class="form-control-file">
        </div>

        <div class="row g-3">
          <!-- First Name -->
          <div class="col-md-12">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" value="{{ Auth::user()->name }}" class="form-control" placeholder="Enter first name">
          </div>

        </div>

        <!-- Email -->
        <div class="mb-3 mt-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" placeholder="Enter email">
        </div>

        <!-- Mobile Number -->
        <div class="mb-3">
          <label class="form-label">Mobile Number</label>
          <input type="text" name="phone" value="{{ Auth::user()->phone }}" class="form-control" placeholder="Enter mobile number">
        </div>



        <!-- Address -->
        <div class="mb-3">
          <label class="form-label">Address</label>
          <textarea name="address" class="form-control"   rows="4" placeholder="Enter address"></textarea>
        </div>




        <button type="submit" class="btn btn-primary w-100 mt-3">Update Profile</button>
      </form>
    </div>
  </div>
</section>


@endsection
