
@extends('layouts.commen')

@section('title', 'Course Details')

@section('content')

    <main class="col-md-10 p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">Enrolled Students</h2>
                <p class="text-secondary">
                    Course: {{ $course->title }}
                    | Total Students: {{ $course->students->count() }}
                </p>
            </div>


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

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>All Enrolled Students</h5>

                    <input type="search" id="searchStudent"
                        class="form-control w-25"
                        placeholder="Search students...">
                </div>

                <div class="table-responsive">

                    <table class="table table-hover align-middle" id="studentsTable">

                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($course->students as $student)

                                <tr>
                                    <td>{{ $student->id }}</td>

                                    <td>
                                        <strong>{{ $student->name }}</strong>
                                    </td>

                                    <td>{{ $student->email }}</td>

                                    <td>{{ $student->phone ?? 'N/A' }}</td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        No students enrolled in this course.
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
        document.getElementById('searchStudent')?.addEventListener('input', function() {

            let search = this.value.toLowerCase();

            document.querySelectorAll('#studentsTable tbody tr').forEach(row => {

                row.style.display = row.textContent.toLowerCase().includes(search)
                    ? ''
                    : 'none';

            });

        });
    </script>

@endsection
