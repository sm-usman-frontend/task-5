<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f5f7fb;}
        .card-box{border-radius:15px;padding:20px;color:white;}
        .table{background:white;border-radius:10px;overflow:hidden;}
    </style>
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4 text-center">Student Result Dashboard</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card-box bg-primary"><h4>Total Students</h4><h2>{{ $students->count() }}</h2></div>
        </div>
    </div>

    <div class="mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">Add Student</button>
    </div>

    <form method="GET" class="row mb-4">
        <div class="col-md-10"><input type="text" name="search" class="form-control" placeholder="Search Student"></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div>
    </form>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Course</th>
                <th>Total Marks</th>
                <th>Percentage</th>
                <th>Grade</th>
                <th>Status</th>
                <th>Scholarship</th>
                <th>Attendance</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td><a href="{{ route('student.report', $student->id) }}">{{ $student->id }}</a></td>
                <td><a href="{{ route('student.report', $student->id) }}">{{ ucwords(strtolower($student->name)) }}</a></td>
                <td>{{ $student->course }}</td>
                <td>{{ $student->courses->sum('marks') }}</td>
                <td>{{ calculatePercentage($student->courses->sum('marks')) }}%</td>
                <td>{{ calculateGrade($student->courses->sum('marks')) }}</td>
                <td>{{ passFail($student->courses->sum('marks')) }}</td>
                <td>{{ scholarship($student->courses->sum('marks')) }}</td>
                <td>{{ $student->attendance }}</td>
                <td>
                    <a href="{{ route('student.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('student.delete', $student->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this student?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ url('/add-student') }}" id="studentForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Student Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="course" class="form-control" placeholder="Course (e.g. IT)" required>
                    </div>
                    <div class="mb-3">
                        <input type="number" name="attendance" class="form-control" placeholder="Attendance %" required>
                    </div>
                    <hr>
                    <h6>Subjects & Marks</h6>
                    <div id="subjects-container">
                        <div class="row mb-2 subject-row">
                            <div class="col-7"><input type="text" name="subjects[0][name]" class="form-control" placeholder="Subject" required></div>
                            <div class="col-5"><input type="number" name="subjects[0][marks]" class="form-control" placeholder="Marks" min="0" max="100" required></div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="addSubject()">+ Add Subject</button>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save Student</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let subjectIndex = 1;
function addSubject() {
    const container = document.getElementById('subjects-container');
    const div = document.createElement('div');
    div.className = 'row mb-2 subject-row';
    div.innerHTML = `
        <div class="col-7"><input type="text" name="subjects[${subjectIndex}][name]" class="form-control" placeholder="Subject" required></div>
        <div class="col-5"><input type="number" name="subjects[${subjectIndex}][marks]" class="form-control" placeholder="Marks" min="0" max="100" required></div>
    `;
    container.appendChild(div);
    subjectIndex++;
}
</script>
</body>
</html>