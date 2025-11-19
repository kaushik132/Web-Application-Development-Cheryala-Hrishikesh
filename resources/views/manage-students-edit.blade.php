@extends('dashboard.layout.main')
@section('content')

   <section id="manageStudents" class="container py-5">

        <!-- Add New Student Form -->
        <div class="card shadow-sm p-4 mb-5 mx-auto" style="max-width: 600px;">
            <h2 class="mb-4 text-center">Update Student</h2>

                @if (Session::has('success'))
                    <div class="alert alert-success" role="alert">
                        {{ Session::get('success') }}
                    </div>
                @endif


            <form action="{{ route('manage.students.update', $student->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Name</label>
                      <input
                type="text"
                name="name"
                class="form-control"
                value="{{ $student->name }}"
                placeholder="Enter student name"
                required
            >
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                   <input
                type="email"
                name="email"
                class="form-control"
                value="{{ $student->email }}"
                placeholder="Enter student email"
                required
            >
                </div>
                <div class="mb-3">
                    <label class="form-label">Course</label>
                   <input
                type="text"
                name="course"
                class="form-control"
                value="{{ $student->course }}"
                placeholder="Enter course name"
            >
                </div>
                <button type="submit" class="btn btn-primary w-100">Add Student</button>
            </form>
        </div>

        <!-- Student List Table -->


    </section>
@endsection
