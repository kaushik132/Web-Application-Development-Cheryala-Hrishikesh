@extends('dashboard.layout.main')
@section('content')
    <section id="edit-application" class="py-4">
        <div class="container">
            <div class="edit-card shadow-sm p-4">

                <h2 class="mb-3">Edit Application</h2>

                @if (Session::has('success'))
                    <div class="alert alert-success" role="alert">
                        {{ Session::get('success') }}
                    </div>
                @endif
                <form action="{{ route('application.update', $app->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $app->name }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role (Internship)</label>
                        <input type="text" class="form-control" value="{{ $app->internship->position_title }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Company Name (Internship)</label>
                        <input type="text" class="form-control" value="{{ $app->internship->company_name }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $app->email }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">

                            <option value="0" {{ $app->status == 0 ? 'selected' : '' }}>Pending</option>
                            <option value="1" {{ $app->status == 1 ? 'selected' : '' }}>Under Review</option>
                            <option value="2" {{ $app->status == 2 ? 'selected' : '' }}>Shortlisted</option>
                            <option value="3" {{ $app->status == 3 ? 'selected' : '' }}>Interview Scheduled</option>
                            <option value="4" {{ $app->status == 4 ? 'selected' : '' }}>Selected</option>
                            <option value="5" {{ $app->status == 5 ? 'selected' : '' }}>Rejected</option>

                        </select>
                    </div>

                    <button class="btn btn-primary w-100 mt-2">Save Changes</button>

                </form>

            </div>
        </div>
    </section>
@endsection
