<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 leading-tight">
                    {{ __('Manajemen Pengguna') }}
                </h2>
                <p class="text-sm text-slate-500">Otorisasi akses Admin, Petugas, dan Masyarakat.</p>
            </div>
            <button onclick="openModal('modalTambah')"
                class="group bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-2xl text-sm flex items-center shadow-lg shadow-indigo-100 transition-all active:scale-95">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Tambah Pengguna
            </button>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alerts --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-700 rounded-r-xl shadow-sm animate-pulse">
                    <div class="flex items-center mb-2">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        <span class="font-black uppercase text-xs tracking-widest">Terjadi Kesalahan</span>
                    </div>
                    <ul class="list-disc pl-5 text-sm font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-r-xl shadow-sm flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span class="text-sm font-bold uppercase tracking-tight">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-[2.5rem] border border-slate-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="p-5 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] w-12 text-center">No</th>
                                <th class="p-5 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">Profil Pengguna</th>
                                <th class="p-5 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] text-center">Otoritas</th>
                                <th class="p-5 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">Kontak</th>
                                <th class="p-5 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] text-center">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach ($users as $key => $user)
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="p-5 text-sm text-slate-400 font-bold text-center">{{ $key + 1 }}</td>
                                    <td class="p-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-black text-xs uppercase shadow-inner">
                                                {{ substr($user->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <div class="font-black text-slate-900 uppercase text-xs tracking-tight">{{ $user->name }}</div>
                                                <div class="text-[10px] text-slate-400 font-mono mt-0.5 tracking-tighter">{{ $user->nik }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-5 text-center">
                                        <span class="px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest border
                                            {{ $user->role == 'admin' ? 'bg-rose-50 text-rose-700 border-rose-100' : 
                                               ($user->role == 'petugas' ? 'bg-indigo-50 text-indigo-700 border-indigo-100' : 'bg-emerald-50 text-emerald-700 border-emerald-100') }}">
                                            {{ $user->role }}
                                        </span>
                                    </td>
                                    <td class="p-5">
                                        <div class="text-xs font-bold text-slate-600 leading-none">{{ $user->email }}</div>
                                        <div class="text-[10px] text-slate-400 mt-1 font-medium italic">{{ $user->telp }}</div>
                                    </td>
                                    <td class="p-5">
                                        <div class="flex justify-center gap-2">
                                            <button onclick="editUser({{ $user }})"
                                                class="p-2.5 bg-white border border-slate-200 text-amber-500 rounded-xl hover:bg-amber-500 hover:text-white hover:border-amber-500 transition-all shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                                </svg>
                                            </button>

                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                                @csrf @method('DELETE')
                                                <button class="p-2.5 bg-white border border-slate-200 text-rose-500 rounded-xl hover:bg-rose-500 hover:text-white hover:border-rose-500 transition-all shadow-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TEMPLATE (REUSABLE) --}}
    <div id="modalTambah" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm">
        <div class="flex items-center justify-center min-h-screen px-4 py-8">
            <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-300">
                <div class="bg-indigo-600 px-8 py-6 text-white flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-black uppercase tracking-tight">Tambah User</h3>
                        <p class="text-indigo-200 text-[10px] font-bold uppercase tracking-widest">Entry Data Pengguna Baru</p>
                    </div>
                    <button onclick="closeModal('modalTambah')" class="text-white/50 hover:text-white transition text-2xl">&times;</button>
                </div>
                <form action="{{ route('admin.users.store') }}" method="POST" class="p-8 space-y-5">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 md:col-span-1">
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">Nama Lengkap</label>
                            <input type="text" name="name" required class="w-full rounded-2xl border-slate-200 focus:ring-indigo-500 focus:border-indigo-500 mt-1 transition text-sm font-bold uppercase">
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">NIK</label>
                            <input type="number" name="nik" required class="w-full rounded-2xl border-slate-200 focus:ring-indigo-500 mt-1 text-sm font-mono tracking-tighter">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">Email</label>
                            <input type="email" name="email" required class="w-full rounded-2xl border-slate-200 focus:ring-indigo-500 mt-1 text-sm">
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">No. Telp</label>
                            <input type="number" name="telp" required class="w-full rounded-2xl border-slate-200 focus:ring-indigo-500 mt-1 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">Role Akses</label>
                        <select name="role" required class="w-full rounded-2xl border-slate-200 focus:ring-indigo-500 mt-1 text-sm font-bold uppercase tracking-tight">
                            <option value="masyarakat">Masyarakat</option>
                            <option value="petugas">Petugas</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">Kata Sandi</label>
                        <input type="password" name="password" required class="w-full rounded-2xl border-slate-200 focus:ring-indigo-500 mt-1">
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">Daftarkan User</button>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL EDIT --}}
    <div id="modalEdit" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-300">
                <div class="bg-amber-500 px-8 py-6 text-white flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-black uppercase tracking-tight">Edit User</h3>
                        <p class="text-amber-100 text-[10px] font-bold uppercase tracking-widest">Perbarui Informasi Pengguna</p>
                    </div>
                    <button onclick="closeModal('modalEdit')" class="text-white/50 hover:text-white transition text-2xl">&times;</button>
                </div>
                <form id="formEdit" method="POST" class="p-8 space-y-5">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 md:col-span-1">
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">Nama</label>
                            <input type="text" name="name" id="edit_name" required class="w-full rounded-2xl border-slate-200 mt-1 text-sm font-bold uppercase">
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">NIK</label>
                            <input type="number" name="nik" id="edit_nik" required class="w-full rounded-2xl border-slate-200 mt-1 text-sm font-mono">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">Email</label>
                            <input type="email" name="email" id="edit_email" required class="w-full rounded-2xl border-slate-200 mt-1 text-sm">
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">No. Telp</label>
                            <input type="number" name="telp" id="edit_telp" required class="w-full rounded-2xl border-slate-200 mt-1 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">Role</label>
                        <select name="role" id="edit_role" required class="w-full rounded-2xl border-slate-200 mt-1 text-sm font-bold uppercase">
                            <option value="masyarakat">Masyarakat</option>
                            <option value="petugas">Petugas</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="p-4 bg-amber-50 rounded-2xl border border-amber-100 flex items-start gap-3">
                        <svg class="w-4 h-4 text-amber-500 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zm-1 9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        <p class="text-[10px] text-amber-700 font-bold leading-tight uppercase italic">Biarkan kosong jika tidak ingin mengganti kata sandi.</p>
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest ml-1">Ganti Password</label>
                        <input type="password" name="password" class="w-full rounded-2xl border-slate-200 mt-1">
                    </div>
                    <button type="submit" class="w-full bg-amber-500 text-white py-4 rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-amber-600 transition shadow-lg shadow-amber-100">Perbarui User</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        function editUser(user) {
            document.getElementById('formEdit').action = `/admin/users/${user.id}`;
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_nik').value = user.nik;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_telp').value = user.telp;
            document.getElementById('edit_role').value = user.role;
            openModal('modalEdit');
        }

        window.onclick = function(event) {
            if (event.target.id.includes('modal')) {
                closeModal(event.target.id);
            }
        }
    </script>
</x-app-layout>