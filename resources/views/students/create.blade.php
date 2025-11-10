@extends('layouts.app')
@section('content')
<h4>Add Student</h4>
<form action="{{ route('students.store') }}" method="POST">
  @csrf
  <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Roll</label><input type="text" name="roll" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Department</label><input type="text" name="department" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
  <button class="btn btn-success">Save</button>
  <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
