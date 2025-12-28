@extends('users.layout')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen flex justify-center items-center">
    <div class="w-full max-w-3xl bg-white shadow-md rounded-xl p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">User Information</h2>
            <a href="{{ route('users.index') }}" class="text-sm text-blue-600 hover:underline">
                ← Back to Users
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
            <div>
                <p class="text-gray-500 font-medium">Name</p>
                <p class="text-lg font-semibold text-gray-800">{{ $user->name }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Email</p>
                <p class="text-lg font-semibold text-gray-800">{{ $user->email }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Role</p>
                <p class="text-lg font-semibold text-gray-800">
                    {{ $user->role === 'U' ? 'User' : ($user->role === 'A' ? 'Admin' : $user->role) }}
                </p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Join Date</p>
                <p class="text-lg font-semibold text-gray-800">{{ $user->created_at ? $user->created_at->format('Y-m-d H:i') : 'N/A' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
