@extends('dashboard.layout.main')
@section('content')
    <section id="applications" class="py-4">
        <div class="container">
            <h2 class="mb-4">Applications</h2>

            @if (Session::has('success'))
                <div class="alert alert-success" role="alert">
                    {{ Session::get('success') }}
                </div>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered align-middle application-table">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Email</th>
                            <th>Company Name</th>
                            <th>Status</th>


                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($applications as $app)
                            <tr>
                                <td>{{ $app->user->name }}</td>
                                <td>{{ $app->internship->position_title }}</td>
                                <td>{{ $app->email }}</td>
                                <td>{{ $app->internship->company_name }}</td>
                                <td>
                                    @switch($app->status)
                                        @case(0)
                                            <span class="badge bg-secondary">Pending</span>
                                        @break

                                        @case(1)
                                            <span class="badge bg-info">Under Review</span>
                                        @break

                                        @case(2)
                                            <span class="badge bg-primary">Shortlisted</span>
                                        @break

                                        @case(3)
                                            <span class="badge bg-warning text-dark">Interview Scheduled</span>
                                        @break

                                        @case(4)
                                            <span class="badge bg-success">Selected</span>
                                        @break

                                        @case(5)
                                            <span class="badge bg-danger">Rejected</span>
                                        @break

                                        @default
                                            <span class="badge bg-dark">Unknown</span>
                                    @endswitch
                                </td>


                                <td class="text-center">
                                    <a href="{{ route('application.edit', $app->id) }}">
                                        <button class="btn btn-sm btn-warning me-2">Edit</button>
                                    </a>

                                    <form action="{{ route('application.delete', $app->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this application?')">
                                            Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach



                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
