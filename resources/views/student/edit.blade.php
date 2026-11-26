
@extends('layouts.commen')

@section('title', 'Edit Student')

@section('content')

<main class="col-md-10 p-4">

    <div class="d-flex justify-content-between mb-4">
        <h2 class="fw-bold">Edit Student</h2>

        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('students.update', $student->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Student Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $student->name) }}">

                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $student->email) }}">

                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone (Optional)</label>

                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone', $student->phone) }}">

                    @error('phone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Select Course</label>

                    <select name="course_id" class="form-select">

                        @foreach($courses as $course)

                            <option value="{{ $course->id }}"
                                {{ old('course_id', $student->course_id) == $course->id ? 'selected' : '' }}>

                                {{ $course->title }}

                            </option>

                        @endforeach

                    </select>

                    @error('course_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Student
                </button>

                <a href="{{ route('students.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</main>

@endsection
