@extends('layouts.admin')
@section('title', 'Data Pengguna')

@section('content')
<div class="flex justify-center mb-6">
    <div class="border border-[#C59B27] rounded-full px-7 py-3 text-center">
        <div class="font-serif-logo text-2xl tracking-widest text-[#C59B27] font-bold">
            D<span class="text-white">I</span>NE
        </div>
        <div class="font-serif-logo text-base text-[#C59B27] -mt-1">Scope</div>
    </div>
</div>

<div class="bg-[#38251B] rounded-2xl p-6 shadow">
    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-5">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari Pengguna"
               class="w-full md:w-64 px-4 py-1.5 rounded-full bg-gray-200 text-gray-900 text-sm focus:outline-none">
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-center border-collapse">
            <thead>
                <tr class="border-b border-[#5A3E2F] text-gray-200">
                    <th class="py-3 px-4 font-semibold">No</th>
                    <th class="py-3 px-4 font-semibold">Nama</th>
                    <th class="py-3 px-4 font-semibold">Email</th>
                    <th class="py-3 px-4 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#5A3E2F]">
                @forelse($users as $index => $user)
                    <tr class="hover:bg-[#2E1D14]/60">
                        <td class="py-3.5 px-4">{{ $index + 1 }}</td>
                        <td class="py-3.5 px-4">{{ $user->name }}</td>
                        <td class="py-3.5 px-4">{{ $user->email }}</td>
                        <td class="py-3.5 px-4">
                            <div class="flex justify-center items-center gap-3">
                                <button onclick="openEditUser({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->email }}')"
                                        title="Edit Pengguna" class="text-white hover:text-[#C59B27]">
                                    ✏️
                                </button>

                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus akun pengguna {{ $user->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus Pengguna" class="text-white hover:text-red-400">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-gray-400">Belum ada pengguna terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="modalEditUser" class="hidden fixed inset-0 bg-black/70 flex items-center justify-center p-4 z-50">
    <div class="bg-[#2E1D14] border border-[#52382A] rounded-2xl w-full max-w-md p-6">
        <h3 class="text-lg font-bold text-[#C59B27] mb-4">Edit Data Pengguna</h3>
        <form id="formEditUser" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs text-gray-300 mb-1">Nama</label>
                <input type="text" id="edit_user_name" name="name" required class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
            </div>
            <div>
                <label class="block text-xs text-gray-300 mb-1">Email</label>
                <input type="email" id="edit_user_email" name="email" required class="w-full px-3 py-2 rounded bg-[#1E120C] border border-[#52382A] text-white text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalEditUser').classList.add('hidden')" class="px-4 py-2 text-xs text-gray-300">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#C59B27] text-white text-xs font-semibold rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditUser(id, name, email) {
        document.getElementById('formEditUser').action = '/admin/pengguna/' + id;
        document.getElementById('edit_user_name').value = name;
        document.getElementById('edit_user_email').value = email;
        document.getElementById('modalEditUser').classList.remove('hidden');
    }
</script>
@endsection