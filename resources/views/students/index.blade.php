@extends('layouts.app')
@section('content')
<a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Add Student</a>
<table class="table table-bordered">
  <thead>
    <tr><th>Name</th><th>Roll</th><th>Department</th><th>Email</th><th>Actions</th></tr>
  </thead>
  <tbody>
  @foreach ($students as $s)
    <tr>
      <td>{{ $s->name }}</td>
      <td>{{ $s->roll }}</td>
      <td>{{ $s->department }}</td>
      <td>{{ $s->email }}</td>
      <td>
        <a href="{{ route('students.edit',$s) }}" class="btn btn-sm btn-secondary">Edit</a>
        <form action="{{ route('students.destroy',$s) }}" method="POST" style="display:inline">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
{{ $students->links() }}
@endsection
