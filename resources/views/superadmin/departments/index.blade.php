@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Departments</h1>
        <a href="{{ route('superadmin.departments.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Add Department</a>
    </div>

    @if(session('success'))
        <div class="mt-4 text-green-600">{{ session('success') }}</div>
    @endif

    <div class="mt-6 bg-white shadow rounded">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Institution</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($departments as $d)
                <tr class="border-b">
                    <td class="p-3">{{ $d->id }}</td>
                    <td class="p-3">{{ $d->name }}</td>
                    <td class="p-3">{{ $d->institution->name ?? '-' }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('superadmin.departments.edit', $d->id) }}" class="text-blue-600">Edit</a>
                        <form method="POST" action="{{ route('superadmin.departments.destroy', $d->id) }}">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete?')" class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="p-4">
            {{ $departments->links() }}
        </div>
    </div>
</div>
@endsection
