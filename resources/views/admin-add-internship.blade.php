@extends('dashboard.layout.main')

@section('content')

<section id="addInternship" class="container py-5">
  <div class="card shadow-sm p-4 mx-auto" style="max-width: 600px;">
    <h2 class="mb-4 text-center">Add New Internship</h2>

         @if (Session::has('success'))
                    <div class="alert alert-success" role="alert">
                        {{ Session::get('success') }}
                    </div>
                @endif

    <form action="{{ route('adminAddInternshipPost') }}" method="POST">
        @csrf

        {{-- Company Name --}}
        <div class="mb-3">
            <label class="form-label">Company Name</label>
            <input
                type="text"
                name="company_name"
                class="form-control"
                value="{{ old('company_name') }}"
                placeholder="Enter company name"
            >
            @error('company_name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Position Title --}}
        <div class="mb-3">
            <label class="form-label">Position Title</label>
            <input
                type="text"
                name="position_title"
                class="form-control"
                value="{{ old('position_title') }}"
                placeholder="Enter position title"
            >
            @error('position_title')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label class="form-label">Category</label>
            <input
                type="text"
                name="category"
                class="form-control"
                value="{{ old('category') }}"
                placeholder="Enter position category"
            >
            @error('category')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Requirements --}}
        <div class="mb-3">
            <label class="form-label">Requirements</label>
            <input
                type="text"
                name="requirements"
                class="form-control"
                value="{{ old('requirements') }}"
                placeholder="Enter internship requirements"
            >
            @error('requirements')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Apply By --}}
        <div class="mb-3">
            <label class="form-label">Apply By</label>
            <input
                type="date"
                name="apply_by"
                class="form-control"
                value="{{ old('apply_by') }}"
            >
            @error('apply_by')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Location --}}
        <div class="mb-3">
            <label class="form-label">Location</label>
            <input
                type="text"
                name="location"
                class="form-control"
                value="{{ old('location') }}"
                placeholder="Enter internship location"
            >
            @error('location')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Duration --}}
        <div class="mb-3">
            <label class="form-label">Duration</label>
            <input
                type="text"
                name="duration"
                class="form-control"
                value="{{ old('duration') }}"
                placeholder="e.g., 3 months"
            >
            @error('duration')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Stipend --}}
        <div class="mb-3">
            <label class="form-label">Stipend</label>
            <input
                type="text"
                name="stipend"
                class="form-control"
                value="{{ old('stipend') }}"
                placeholder="e.g., $500/month"
            >
            @error('stipend')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea
                class="form-control"
                name="description"
                rows="4"
                placeholder="Enter internship details...">{{ old('description') }}</textarea>
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Add Internship</button>

    </form>
  </div>
</section>

@endsection
