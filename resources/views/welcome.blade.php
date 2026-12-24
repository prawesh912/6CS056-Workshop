@extends('layouts.app')

@section('title', 'Training Institute — Workshop 2')

@section('content')
    <h1>Training Institute Management System — Workshop 2 (MVC)</h1>
    <p>Refactored into clean MVC architecture with Controllers, Form Requests, Resource Routes, Route Model Binding, Eloquent Casts/Accessors, and Blade Layouts &amp; Partials.</p>
    <ul>
        <li><a href="{{ route('students.index') }}">Manage Students</a></li>
        <li><a href="{{ route('courses.index') }}">Manage Courses</a></li>
    </ul>
@endsection
