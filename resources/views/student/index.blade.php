
@extends('layouts.commen')

@section('title', 'Students')

@section('content')

<main class="col-md-10 p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Students</h2>
            <p class="text-secondary">Manage all registered students</p>
        </div>

        <a href="{{ route('students.create') }}" class="btn btn-primary">
            + Add Student
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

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

@section('scripts')
<script>
document.getElementById('searchStudent')?.addEventListener('input', function () {
    let search = this.value.toLowerCase();

    document.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(search)
            ? ''
            : 'none';
    });
});
</script>
@endsection
