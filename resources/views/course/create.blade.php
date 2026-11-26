
@extends('layouts.commen')

@section('title', 'Add Course')

@section('content')

<main class="col-md-10 p-4">

    <div class="d-flex justify-content-between mb-4">
        <h2 class="fw-bold">Add Course</h2>

        <a href="{{ route('courses.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('courses.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Course Title</label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title') }}">

                    @error('title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea name="description"
                              class="form-control"
                              rows="4">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>

                    <input type="number"
                           name="price"
                           class="form-control"
                           step="0.01"
                           min="0"
                           value="{{ old('price', 0) }}">

                    @error('price')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Duration (Hours)</label>

                    <input type="number"
                           name="duration"
                           class="form-control"
                           min="1"
                           step="1"
                           value="{{ old('duration') }}">

                    @error('duration')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Course
                </button>

                <a href="{{ route('courses.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</main>

@endsection
