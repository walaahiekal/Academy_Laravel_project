@extends('layouts.commen')

@section('title', 'Edit Course')

@section('content')

<main class="col-md-10 p-4">

    <div class="d-flex justify-content-between mb-4">
        <h2 class="fw-bold">Edit Course</h2>

        <a href="{{ route('courses.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('courses.update', $course->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Course Title</label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title', $course->title) }}">

                    @error('title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea name="description"
                              class="form-control"
                              rows="4">{{ old('description', $course->description) }}</textarea>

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
                           value="{{ old('price', $course->price) }}">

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
                           value="{{ old('duration', $course->duration) }}">

                    @error('duration')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Course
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
