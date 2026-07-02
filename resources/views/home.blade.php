@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="text-center">
        <h1>Welcome To Royal Savage Academy</h1>
        <p>Use the navigation to manage Students, Courses, and Enrollments.</p>
        <a href="{{ route('students.index') }}" class="btn btn-primary">Go to Students</a>
        <a href="{{ route('courses.index') }}" class="btn btn-success">Go to Courses</a>
        <a href="{{ route('enrollments.index') }}" class="btn btn-info">Go to Enrollments</a>
    </div>
</div>
@endsection
