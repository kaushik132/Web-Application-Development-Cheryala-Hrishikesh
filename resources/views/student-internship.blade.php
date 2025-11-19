@extends('dashboard.layout.student-main')
@section('student_content')

<section id="internshipListings" class="py-5">
  <div class="container">
    <h2 class="mb-4 text-center">Internship Listings</h2>
    <div class="row g-4 justify-content-center">

      <!-- Internship Card 1 -->
      @foreach ($allinternships as $item)
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm p-3 h-100">

            <h5 class="card-title">{{ $item->position_title }}</h5>

            <p class="mb-1">
                <strong>Category:</strong> {{ $item->category }}
            </p>

            <p class="mb-1">
                {{ $item->description }}
            </p>

            <p class="mb-1">
                <strong>Requirements:</strong> {{ $item->requirements }}
            </p>

            <p class="mb-1">
                <strong>Apply by:</strong> {{ $item->apply_by }}
            </p>

            <a href="{{ route('studentApply', $item->id) }}">
                <button class="btn btn-primary w-100 mt-2">Apply Now</button>
            </a>

        </div>
    </div>
@endforeach



    </div>
  </div>
</section>




@endsection
