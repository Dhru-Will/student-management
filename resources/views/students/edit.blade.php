@extends('layouts.app')
@section('content')
<h4>Edit Student</h4>
<form action="{{ route('students.update', $student) }}" method="POST">
  @csrf @method('PUT')
  <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" value="{{ $student->name }}" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Roll</label><input type="text" name="roll" value="{{ $student->roll }}" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Department</label><input type="text" name="department" value="{{ $student->department }}" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ $student->email }}" class="form-control"></div>
  <button class="btn btn-success">Update</button>
  <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
