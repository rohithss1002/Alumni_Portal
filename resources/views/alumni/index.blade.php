@extends('layouts.app')
@section('content')
<div class="container">
  <h1>Alumni</h1>
  <a href="{{ route('department_admin.alumni.create') }}" class="btn btn-primary">Create</a>
  <table class="table">
    <thead><tr><th>Name</th><th>Email</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach($alumni as $al)
      <tr>
        <td>{{ $al->name }}</td>
        <td>{{ $al->email }}</td>
        <td>{{ $al->status }}</td>
        <td>
          <a href="{{ route('department_admin.alumni.edit', $al->id) }}">Edit</a>
          <form method="POST" action="{{ route('department_admin.alumni.destroy', $al->id) }}" style="display:inline">
            @csrf @method('DELETE')
            <button type="submit">Delete</button>
          </form>
          @if($al->status !== 'approved')
            <form method="POST" action="{{ route('department_admin.alumni.approve', $al->id) }}" style="display:inline">
              @csrf
              <button type="submit">Approve</button>
            </form>
            <form method="POST" action="{{ route('department_admin.alumni.reject', $al->id) }}" style="display:inline">
              @csrf
              <button type="submit">Reject</button>
            </form>
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

  {{ $alumni->links() }}
</div>
@endsection
