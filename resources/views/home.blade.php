@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card p-5 text-center">
        <h1>Welcome To SpongeBob Academy</h1>
        <p class="fw-bold" style="color: var(--sb-coral-dark);">🔥 Top Tier Academy, No Cap 🔥</p>
        <p class="mb-4">Dive into learning with Students, Courses, and Enrollments!</p>
        <a href="{{ route('students.index') }}" class="btn btn-primary m-2">Go to Students</a>
        <a href="{{ route('courses.index') }}" class="btn btn-success m-2">Go to Courses</a>
        <a href="{{ route('enrollments.index') }}" class="btn btn-info m-2">Go to Enrollments</a>
    </div>
</div>
@endsection