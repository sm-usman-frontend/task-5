<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;

class StudentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'attendance' => 'required|integer|min:0|max:100',
            'subjects' => 'required|array',
            'subjects.*.name' => 'required|string',
            'subjects.*.marks' => 'required|integer|min:0|max:100',
        ]);

        $student = Student::create([
            'name' => $request->name,
            'course' => $request->course,
            'attendance' => $request->attendance,
            'marks' => 0,
        ]);

        foreach ($request->subjects as $subject) {
            Course::create([
                'name' => $subject['name'],
                'marks' => $subject['marks'],
                'student_id' => $student->id,
            ]);
        }

        return redirect('/')->with('success', 'Student added with subjects!');
    }

    public function addCourse($studentId)
    {
        $student = Student::with('courses')->findOrFail($studentId);
        return view('add-course', compact('student'));
    }

    public function storeCourse(Request $request, $studentId)
    {
        $request->validate([
            'name' => 'required|string',
            'marks' => 'required|integer|min:0|max:100',
        ]);

        $student = Student::findOrFail($studentId);
        Course::create([
            'name' => $request->name,
            'marks' => $request->marks,
            'student_id' => $student->id,
        ]);

        return redirect('/')->with('success', 'Course added!');
    }

    public function index()
    {
        $search = request('search');

        $studentsArray = [
            ['id' => 1, 'name' => 'Usman Abbas', 'marks' => 92, 'attendance' => 90, 'course' => 'Laravel'],
            ['id' => 2, 'name' => 'Ali Khan', 'marks' => 75, 'attendance' => 80, 'course' => 'PHP'],
            ['id' => 3, 'name' => 'Ahmed Raza', 'marks' => 45, 'attendance' => 60, 'course' => 'JavaScript'],
            ['id' => 4, 'name' => 'Hamza', 'marks' => 66, 'attendance' => 70, 'course' => 'React'],
        ];

        $multiplicationTable = [];
        for ($i = 1; $i <= 10; $i++) {
            $multiplicationTable[] = $i;
        }

        $countdown = [];
        $count = count($studentsArray);
        while ($count > 0) {
            $countdown[] = $count;
            $count--;
        }

        $filteredArray = $studentsArray;
        if ($search) {
            $filteredArray = array_filter($studentsArray, function($student) use ($search) {
                return stripos($student['name'], $search) !== false;
            });
        }

        $topperArray = collect($filteredArray)->sortByDesc('marks')->first();
        $totalMarksArray = array_sum(array_column($filteredArray, 'marks'));
        $uniqueNames = array_unique(array_map(function($s){ return $s['name']; }, $filteredArray));
        $sortedArray = $filteredArray;
        usort($sortedArray, function($a, $b) { return $b['marks'] <=> $a['marks']; });
        $totalStudentsArray = count($filteredArray);

        $students = Student::with('courses')->when($search, function($query) use ($search){
            $query->where('name', 'LIKE', "%{$search}%");
        })->get();

        $studentsWithTotalMarks = $students->map(function($student) {
            $student->totalMarks = $student->courses->sum('marks');
            return $student;
        });

        return view('dashboard', compact('students'));
    }
    /**
     * Show individual student report (array and Eloquent support)
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function report($id)
    {
        $student = Student::with('courses')->find($id);
        if ($student) {
            return view('student-report', ['student' => $student]);
        }
        $studentsArray = [
            ['id' => 1, 'name' => 'Usman Abbas', 'marks' => 92, 'attendance' => 90, 'course' => 'Laravel'],
            ['id' => 2, 'name' => 'Ali Khan', 'marks' => 75, 'attendance' => 80, 'course' => 'PHP'],
            ['id' => 3, 'name' => 'Ahmed Raza', 'marks' => 45, 'attendance' => 60, 'course' => 'JavaScript'],
            ['id' => 4, 'name' => 'Hamza', 'marks' => 66, 'attendance' => 70, 'course' => 'React'],
        ];
        $student = collect($studentsArray)->firstWhere('id', (int)$id);
        return view('student-report', ['student' => $student]);
    }

    public function edit($id)
    {
        $student = Student::with('courses')->findOrFail($id);
        return view('edit-student', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'attendance' => 'required|integer|min:0|max:100',
            'subjects' => 'required|array',
            'subjects.*.name' => 'required|string',
            'subjects.*.marks' => 'required|integer|min:0|max:100',
        ]);

        $student->update([
            'name' => $request->name,
            'course' => $request->course,
            'attendance' => $request->attendance,
        ]);

        $student->courses()->delete();
        
        foreach ($request->subjects as $subject) {
            Course::create([
                'name' => $subject['name'],
                'marks' => $subject['marks'],
                'student_id' => $student->id,
            ]);
        }

        return redirect('/')->with('success', 'Student updated!');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->courses()->delete();
        $student->delete();
        
        return redirect('/')->with('success', 'Student deleted!');
    }
}