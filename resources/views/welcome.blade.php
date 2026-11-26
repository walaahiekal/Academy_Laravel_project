@extends('layouts.commen')

@section('title', 'Courses')

@section('content')

    <!-- Main Content -->
    <main class="col-md-10 p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">Dashboard</h2>
                @if (session()->has('user_id'))
                    <p class="text-secondary">Welcome ,{{ session('user_name') }}</p>
                @endif
            </div>
            <div>
                <span class="badge bg-primary p-3">Administrator</span>
                <span class="badge bg-primary p-3 -ml-1"><a href="{{ route('login') }}"
                        class=" text-white text-decoration-none">Login</a></span>
            </div>

        </div>

        <!-- Statistics -->
        <div class="row g-4 mb-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-secondary">Total Students</p>
                        <h2 id="totalStudents" class="fw-bold text-primary">{{$countStd  }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-secondary">Total Courses</p>
                        <h2 id="totalCourses" class="fw-bold text-success">{{ $countCrs }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-secondary">System Status</p>
                        <h2 class="fw-bold text-success">Active</h2>
                    </div>
                </div>
            </div>

        </div>

        <!-- Recent Students -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5>All Students</h5>

                <input type="search"
                       id="searchStudent"
                       class="form-control w-25"
                       placeholder="Search...">
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Course</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($students as $student)

                            <tr>
                                <td>{{ $student->id }}</td>

                                <td>{{ $student->name }}</td>

                                <td>{{ $student->email }}</td>

                                <td>{{ $student->phone ?? 'N/A' }}</td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $student->course->title }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('students.edit', $student->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('students.destroy', $student->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">
                                            Delete
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">
                                    No students found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
        {{ $students->links() }}

    </div>

    </main>
@endsection
