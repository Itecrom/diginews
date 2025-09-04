@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="container mx-auto px-6 py-6">
    <h1 class="text-2xl font-bold mb-6">User Details</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Role:</strong> {{ $user->role }}</p>
        <p><strong>Created At:</strong> {{ $user->created_at->format('M d, Y H:i') }}</p>
        <p><strong>Updated At:</strong> {{ $user->updated_at->format('M d, Y H:i') }}</p>

        <div class="mt-4">
            <a href="{{ route('admin.users.edit', $user->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Edit User
            </a>
            <a href="{{ route('admin.users.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Back to Users
            </a>
        </div>
    </div>
</div>
@endsection
