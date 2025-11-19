@extends('dashboard.layout.student-main')
@section('student_content')

<section id="student-apply" class="py-5">
  <div class="container">
      <div class="apply-box shadow-sm p-4 mx-auto">

          <h2 class="mb-4 text-center">Internship Application</h2>

                 @if (Session::has('success'))
                    <div class="alert alert-success" role="alert">
                        {{ Session::get('success') }}
                    </div>
                @endif

    <form action="{{ route('student.form') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
    <input type="hidden" name="internship_id" value="{{ $internship->id }}">

    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" class="form-control" name="name" value="{{ Auth::user()->name }}" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" value="{{ Auth::user()->email }}" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Upload Resume (PDF/DOC)</label>
        <input type="file" class="form-control" name="cv" required>
    </div>

    <button class="btn submit-btn w-100">Submit Application</button>
</form>


      </div>
  </div>
</section>

@endsection
