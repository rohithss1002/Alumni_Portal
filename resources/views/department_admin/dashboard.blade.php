@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold">Department Dashboard</h1>
  <div class="mt-4 grid grid-cols-3 gap-4">
    <div class="p-4 bg-white shadow">Alumni: {{ $counts['alumni'] }}</div>
    <div class="p-4 bg-white shadow">Events: {{ $counts['events'] }}</div>
    <div class="p-4 bg-white shadow">Stories: {{ $counts['stories'] }}</div>
  </div>

  <div class="mt-6">
    <h2 class="text-xl">Recent alumni</h2>
    <ul>
      @foreach($recentAlumni as $a)
        <li>{{ $a->name }} — {{ $a->email }} ({{ $a->status }})</li>
      @endforeach
    </ul>
  </div>
</div>
@endsection
