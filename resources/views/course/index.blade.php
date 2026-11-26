@extends('layouts.commen')

@section('title', 'Courses')

@section('content')

    <main class="col-md-10 p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">Courses</h2>
                <p class="text-secondary">Manage all available courses</p>
            </div>

            <a href="{{ route('courses.create') }}" class="btn btn-primary">
                + Add Course
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between mb-3">
                    <h5>All Courses</h5>

                    <input type="search" id="searchCourse" class="form-control w-25" placeholder="Search...">
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Price</th>
                                <th>Duration (Hours)</th>
                                <th>Students</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($courses as $course)
                                <tr>
                                    <td>{{ $course->id }}</td>

                                    <td>
                                        <strong>{{ $course->title }}</strong>
                                        <div class="small text-secondary">
                                            {{ $course->description }}
                                        </div>
                                    </td>

                                    <td>{{ number_format($course->price, 2) }}</td>

                                    <td>{{ $course->duration }} Hours</td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $course->students_count }}
                                        </span>
                                    </td>

                                    <td>

                                        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-info btn-sm">
                                            View Details
                                        </a>
                                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Are you sure?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Delete
                                            </button>

                                        </form>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">
                                        No courses found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </main>

@endsection

@section('scripts')
    <script>
        document.getElementById('searchCourse')?.addEventListener('input', function() {
            let search = this.value.toLowerCase();

            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(search) ?
                    '' :
                    'none';
            });
        });
    </script>
@endsection
