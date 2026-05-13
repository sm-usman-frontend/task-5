<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4">Edit Student</h1>
    <form method="POST" action="{{ route('student.update', $student->id) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
        </div>
        <div class="mb-3">
            <input type="text" name="course" class="form-control" value="{{ $student->course }}" required>
        </div>
        <div class="mb-3">
            <input type="number" name="attendance" class="form-control" value="{{ $student->attendance }}" required>
        </div>
        <hr>
        <h6>Subjects & Marks</h6>
        <div id="subjects-container">
            @foreach($student->courses as $i => $course)
            <div class="row mb-2 subject-row">
                <div class="col-7"><input type="text" name="subjects[{{ $i }}][name]" class="form-control" value="{{ $course->name }}" required></div>
                <div class="col-5"><input type="number" name="subjects[{{ $i }}][marks]" class="form-control" value="{{ $course->marks }}" min="0" max="100" required></div>
            </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-sm btn-secondary" onclick="addSubject()">+ Add Subject</button>
        <button type="submit" class="btn btn-primary">Update Student</button>
    </form>
</div>

<script>
let subjectIndex = {{ $student->courses->count() }};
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