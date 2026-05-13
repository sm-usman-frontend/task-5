<!DOCTYPE html>
<html>
<head>
    <title>Student Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4">Student Report</h1>
    @if(isset($student))
        <table class="table table-bordered">
            <tr><th>ID</th><td>{{ $student->id ?? $student['id'] }}</td></tr>
            <tr><th>Name</th><td>{{ ucwords(strtolower($student->name ?? $student['name'])) }}</td></tr>
            <tr><th>Course</th><td>{{ $student->course ?? '' }}</td></tr>
            <tr><th>Total Marks</th><td>{{ $student->courses->sum('marks') ?? $student['marks'] }}</td></tr>
            <tr><th>Percentage</th><td>{{ calculatePercentage($student->courses->sum('marks') ?? $student['marks']) }}%</td></tr>
            <tr><th>Grade</th><td>{{ calculateGrade($student->courses->sum('marks') ?? $student['marks']) }}</td></tr>
            <tr><th>Status</th><td>{{ passFail($student->courses->sum('marks') ?? $student['marks']) }}</td></tr>
            <tr><th>Scholarship</th><td>{{ scholarship($student->courses->sum('marks') ?? $student['marks']) }}</td></tr>
            <tr><th>Attendance</th><td>{{ attendanceCheck($student->attendance ?? $student['attendance']) }}</td></tr>
        </table>
        
        @if($student->courses && $student->courses->count() > 0)
            <h5>Subjects & Marks</h5>
            <table class="table table-sm table-bordered">
                <tr><th>Subject</th><th>Marks</th></tr>
                @foreach($student->courses as $course)
                    <tr><td>{{ $course->name }}</td><td>{{ $course->marks }}</td></tr>
                @endforeach
            </table>
        @endif
    @else
        <div class="alert alert-warning">No student data found.</div>
    @endif
    <a href="/" class="btn btn-secondary">Back to Dashboard</a>
</div>
</body>
</html>