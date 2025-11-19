@extends('dashboard.layout.student-main')
@section('student_content')
    <section id="studentDashboard" class="py-5" style="background-color: #f0f8ff1a;">
        <div class="container">

            <!-- My Applications -->
            <h2 class="mb-4">My Applications</h2>
            <div class="row g-4">

                @foreach ($applications as $app)
                    <div class="col-md-6 col-lg-4">
                        <div class="card shadow-sm p-3 h-100 application-card">

                            {{-- Internship Title --}}
                            <h5>{{ $app->internship->position_title }}</h5>

                            {{-- Status --}}
                       <p>
    Status:
    <strong>
        @if ($app->status == 0)
            Pending
        @elseif ($app->status == 1)
            Under Review
        @elseif ($app->status == 2)
            Shortlisted
        @elseif ($app->status == 3)
            Interview Scheduled
        @elseif ($app->status == 4)
            Selected
        @elseif ($app->status == 5)
            Rejected
        @endif
    </strong>
</p>


                            {{-- Applied Date --}}
                            <p>
                                Applied on:
                                <strong>{{ $app->created_at->format('Y-m-d') }}</strong>
                            </p>

                        </div>
                    </div>
                @endforeach


            </div>

            <!-- Recommended Internships -->
            <h2 class="mt-5 mb-4">Related Internships</h2>
            <div class="row g-4">

                @foreach ($allinternships as $item)
                    @if ($item->category == Auth::user()->course)
                        <div class="col-md-6 col-lg-4">
                            <div class="card shadow-sm p-3 h-100 recommended-card">

                                <h5>{{ $item->position_title }}</h5>

                                <p><strong>Company:</strong> {{ $item->company_name }}</p>

                                <p><strong>Category:</strong> {{ $item->category }}</p>

                                <p><strong>Location:</strong> {{ $item->location }}</p>

                                <p><strong>Duration:</strong> {{ $item->duration }}</p>

                                <p><strong>Stipend:</strong> {{ $item->stipend }}</p>

                                <p><strong>Description:</strong> {{ $item->description }}</p>

                                <p><strong>Requirements:</strong> {{ $item->requirements }}</p>

                                <p><strong>Deadline:</strong> {{ $item->apply_by }}</p>

                                <a href="{{ url('student-apply/' . $item->id) }}" class="btn btn-primary w-100 mt-2">
                                    Apply Now
                                </a>

                            </div>
                        </div>
                    @endif
                @endforeach


            </div>

        </div>
    </section>
@endsection
