@extends('dashboard.layout.main')
@section('content')
    <section id="manageStudents" class="container py-5">

        <!-- Add New Student Form -->
        {{-- <div class="card shadow-sm p-4 mb-5 mx-auto" style="max-width: 600px;">
            <h2 class="mb-4 text-center">Add New Student</h2>
            <form>
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" placeholder="Enter student name">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" placeholder="Enter student email">
                </div>
                <div class="mb-3">
                    <label class="form-label">Course</label>
                    <input type="text" class="form-control" placeholder="Enter course name">
                </div>
                <button type="submit" class="btn btn-primary w-100">Add Student</button>
            </form>
        </div> --}}

        <!-- Student List Table -->
        <div class="card shadow-sm p-4">
            <h2 class="mb-4">Student List</h2>
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Category</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($allstudent as $student)
                            @if ($student->status == 1)
                                <tr>
                                    <td>{{ $student->name }}</td>
                                    <td>{{ $student->email }}</td>
                                    <td>{{ $student->course }}</td>
                                    <td>
                                        <a href="{{ route('manage.students.edit', $student->id) }}"
                                            class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" onclick="return confirm('Are you sure?')"
                                                class="btn btn-sm btn-danger">
                                                Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endif
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>

    </section>
@endsection
