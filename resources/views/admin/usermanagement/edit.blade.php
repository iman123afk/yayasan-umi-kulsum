@extends('admin.layout.app')
@section('content')
<div class="max-w-lg mx-auto mt-10 bg-white rounded-xl shadow p-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit User</h2>
    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif
    <form action="{{ route('admin.usermanagement.update', $user->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label class="block font-semibold mb-1">Nama</label>
            <input type="text" name="name" class="w-full border border-gray-300 rounded px-3 py-2" value="{{ old('name', $user->name) }}" required>
        </div>
        <div>
            <label class="block font-semibold mb-1">Email</label>
            <input type="email" name="email" class="w-full border border-gray-300 rounded px-3 py-2" value="{{ old('email', $user->email) }}" required>
        </div>
        <div>
            <label class="block font-semibold mb-1">Password (Opsional)</label>
            <input type="password" name="password" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Biarkan kosong jika tidak ingin mengubah password">
        </div>
        <div>
            <label class="block font-semibold mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="w-full border border-gray-300 rounded px-3 py-2">
        </div>
        <div>
            <label class="block font-semibold mb-1">Role</label>
            <select name="role" class="w-full border border-gray-300 rounded px-3 py-2" required>
                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="super_admin" {{ old('role', $user->role) == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
            </select>
        </div>
        <div class="flex gap-3 mt-6">
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">Update</button>
            <a href="{{ route('admin.usermanagement.index') }}" class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Batal</a>
        </div>
    </form>
</div>
@endsection 