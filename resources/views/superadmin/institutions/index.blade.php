@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">

    <h1 class="text-3xl font-bold mb-6">Institutions</h1>

    <a href="{{ route('superadmin.institutions.create') }}" 
       class="px-4 py-2 bg-blue-600 text-white rounded">
       Add Institution
    </a>

    <div class="mt-6">
        <table class="w-full bg-white shadow rounded">
            <thead>
                <tr class="border-b">
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Subdomain</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($institutions as $inst)
                <tr class="border-b">
                    <td class="p-3">{{ $inst->id }}</td>
                    <td class="p-3">{{ $inst->name }}</td>
                    <td class="p-3">{{ $inst->subdomain }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('superadmin.institutions.edit', $inst->id) }}" class="text-blue-600">Edit</a>
                        <form method="POST" action="{{ route('superadmin.institutions.destroy', $inst->id) }}">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete institution?')" class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>
@endsection
