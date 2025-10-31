<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit User</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
  <style>
    body{background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 50%,#3b82f6 100%);min-height:100vh}
    .card-dark{background:rgba(15,23,42,.85);backdrop-filter:blur(10px);border:1px solid rgba(59,130,246,.25)}
    .btn-primary{background:linear-gradient(45deg,#1e40af,#3b82f6);border:none}
    .btn-primary:hover{background:linear-gradient(45deg,#1d4ed8,#2563eb)}
  </style>
</head>
<body>
  <div class="max-w-xl mx-auto p-6">
    <div class=" card-dark rounded-xl shadow p-6">
      <h1 class="text-xl font-semibold mb-4 text-white">Edit User</h1>
      <form method="POST" action="{{ route('superadmin.users.update', $user) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
          <label class="block text-sm font-medium text-white/80 mb-1">Nama</label>
          <input name="name" value="{{ old('name', $user->name) }}" class="w-full border border-blue-900/40 bg-white/90 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" required>
          @error('name')<p class="text-red-300 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-sm font-medium text-white/80 mb-1">Email</label>
          <input name="email" type="email" value="{{ old('email', $user->email) }}" class="w-full border border-blue-900/40 bg-white/90 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" required>
          @error('email')<p class="text-red-300 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-sm font-medium text-white/80 mb-1">Role</label>
          <select name="role" class="w-full border border-blue-900/40 bg-white/90 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" required>
            <option value="user" @selected($user->role==='user')>user</option>
            <option value="admin" @selected($user->role==='admin')>admin</option>
            <option value="superadmin" @selected($user->role==='superadmin')>superadmin</option>
          </select>
          @error('role')<p class="text-red-300 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-sm font-medium text-white/80 mb-1">Password baru (opsional)</label>
          <input name="password" type="text" placeholder="biarkan kosong jika tidak diubah" class="w-full border border-blue-900/40 bg-white/90 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
          @error('password')<p class="text-red-300 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex gap-2">
          <a href="{{ route('superadmin.users.index') }}" class="px-4 py-2 bg-white/20 text-white rounded hover:bg-white/30">Batal</a>
          <button class="px-4 py-2 text-white rounded btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
