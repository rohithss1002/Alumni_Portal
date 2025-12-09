@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    <h1 class="text-2xl font-bold mb-4">Alumni Details</h1>

    <div class="bg-white shadow rounded p-4">

        <p><strong>Name:</strong> {{ $alumni->name }}</p>
        <p><strong>Email:</strong> {{ $alumni->email }}</p>
        <p><strong>Phone:</strong> {{ $alumni->phone }}</p>
        <p><strong>Batch:</strong> {{ $alumni->batch }}</p>
        <p><strong>Roll No:</strong> {{ $alumni->roll_no }}</p>
        <p><strong>Status:</strong> 
            <span class="px-2 py-1 rounded bg-gray-200">{{ ucfirst($alumni->status) }}</span>
        </p>

        <p><strong>Department:</strong> 
            {{ $alumni->department?->name ?? 'Not Assigned' }}
        </p>

        <p><strong>Institution:</strong> 
            {{ $alumni->institution?->name ?? 'Not Assigned' }}
        </p>

        <p><strong>Linked User Account ID:</strong> 
            {{ $alumni->user_id ? $alumni->user_id : 'Not Created Yet' }}
        </p>

        <div class="mt-4 flex gap-2">
            <a href="{{ route('superadmin.alumni.edit', $alumni->id) }}" 
               class="px-4 py-2 bg-blue-600 text-white rounded">Edit</a>

            <a href="{{ route('superadmin.alumni.index') }}" 
               class="px-4 py-2 bg-gray-600 text-white rounded">Back</a>
        </div>

    </div>

</div>
@endsection
