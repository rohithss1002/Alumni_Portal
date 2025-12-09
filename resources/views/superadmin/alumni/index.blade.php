@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">

    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Alumni</h1>
        <a href="{{ route('superadmin.alumni.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">
            Add Alumni
        </a>
    </div>

    @if(session('success'))
        <div class="mt-4 text-green-600">{{ session('success') }}</div>
    @endif

    <div class="mt-6 bg-white shadow rounded">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Institution</th>
                    <th class="p-3 text-left">Department</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($alumni as $a)
                <tr class="border-b">
                    <td class="p-3">{{ $a->name }}</td>
                    <td class="p-3">{{ $a->email }}</td>
                    <td class="p-3">{{ $a->institution->name ?? '-' }}</td>
                    <td class="p-3">{{ $a->department->name ?? '-' }}</td>
                    
                    <td class="p-3 flex gap-4">
                        @if($a->status === 'pending')
                            <form action="{{ route('superadmin.alumni.approve', $a->id) }}" method="POST">
                                @csrf
                                <button class="text-green-600">Approve</button>
                            </form>

                            <form action="{{ route('superadmin.alumni.reject', $a->id) }}" method="POST">
                                @csrf
                                <button class="text-yellow-600">Reject</button>
                            </form>
                        @endif

                        <a href="{{ route('superadmin.alumni.edit', $a->id) }}" class="text-blue-600">Edit</a>

                        <form action="{{ route('superadmin.alumni.destroy', $a->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete alumni?')" class="text-red-600">Delete</button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>

        <div class="p-4">
            {{ $alumni->links() }}
        </div>
    </div>

</div>
@endsection
