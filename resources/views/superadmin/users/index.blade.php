<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola User - Security Reporting</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
  <style>
    body{background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 50%,#3b82f6 100%);min-height:100vh}
    .hero-wrap{background:linear-gradient(135deg,rgba(30,58,138,.8),rgba(59,130,246,.6));backdrop-filter:blur(10px);border:1px solid rgba(59,130,246,.3)}
    .card-dark{background:rgba(15,23,42,.85);backdrop-filter:blur(10px);border:1px solid rgba(59,130,246,.25)}
    .btn-primary{background:linear-gradient(45deg,#1e40af,#3b82f6);border:none}
    .btn-primary:hover{background:linear-gradient(45deg,#1d4ed8,#2563eb)}
    .btn-danger{background:linear-gradient(45deg,#dc2626,#ef4444);border:none}
    .btn-danger:hover{background:linear-gradient(45deg,#b91c1c,#dc2626)}
    .btn-indigo{background:linear-gradient(45deg,#4f46e5,#6366f1);border:none}
    .btn-indigo:hover{background:linear-gradient(45deg,#4338ca,#4f46e5)}
  </style>
</head>
<body>
  <div class="max-w-7xl mx-auto p-6">
    <div class="hero-wrap rounded-xl text-white p-8 shadow mb-8">
      <h1 class="text-3xl md:text-4xl font-extrabold">Kelola User</h1>
      <p class="text-blue-100 mt-2">Tambah, ubah peran, reset password, dan hapus akun pengguna.</p>
    </div>

    @if(session('success'))
      <div class="mb-4 p-3 bg-green-100/90 text-green-800 rounded border border-green-200">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="mb-4 p-3 bg-red-100/90 text-red-800 rounded border border-red-200">{{ session('error') }}</div>
    @endif

    <div class="card-dark rounded-xl shadow overflow-hidden">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 px-5 py-4 border-b border-blue-900/30">
        <h2 class="font-semibold text-white/90">Daftar User</h2>
        <div class="flex items-center gap-2">
          <a href="{{ route('superadmin.dashboard') }}" class="hidden md:inline px-4 py-2 rounded bg-white/10 text-white hover:bg-white/20">Dashboard</a>
          <a href="{{ route('superadmin.users.create') }}" class="inline-flex items-center px-4 py-2 text-white rounded btn-primary">Tambah User</a>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-white/5 text-white/80">
            <tr class="text-left">
              <th class="px-5 py-3">Nama</th>
              <th class="px-5 py-3">Email</th>
              <th class="px-5 py-3">Role</th>
              <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-white/10">
            @forelse($users as $u)
              <tr class="hover:bg-white/5">
                <td class="px-5 py-3 text-white">{{ $u->name }}</td>
                <td class="px-5 py-3 text-white/80">{{ $u->email }}</td>
                <td class="px-5 py-3">
                  <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-medium
                    {{ $u->role==='superadmin' ? 'bg-purple-500/15 text-purple-200 border border-purple-400/30' : ($u->role==='admin' ? 'bg-blue-500/15 text-blue-200 border border-blue-400/30' : 'bg-gray-500/15 text-gray-200 border border-gray-400/30') }}">
                    {{ $u->role }}
                  </span>
                </td>
                <td class="px-5 py-3 text-right space-x-2">
                  <a href="{{ route('superadmin.users.edit', $u) }}" class="px-3 py-1.5 rounded bg-yellow-500 text-white hover:bg-yellow-600">Edit</a>
                  <form action="{{ route('superadmin.users.reset', $u) }}" method="POST" class="inline">
                    @csrf
                    <button class="px-3 py-1.5 rounded text-white btn-indigo" onclick="return confirm('Reset password ke password123?')">Reset</button>
                  </form>
                  <form action="{{ route('superadmin.users.destroy', $u) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="px-3 py-1.5 rounded text-white btn-danger" onclick="return confirm('Hapus user ini?')">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-5 py-8 text-center text-white/70">Belum ada user</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="px-5 py-4 border-t border-white/10 text-white">{{ $users->links() }}</div>
    </div>
  </div>
</body>
</html>
