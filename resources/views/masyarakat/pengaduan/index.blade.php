<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 leading-tight">
                    {{ __('Pengaduan Masyarakat') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">Sampaikan aspirasi Anda untuk lingkungan yang lebih baik.</p>
            </div>
            <div class="flex items-center gap-2 text-sm font-semibold bg-indigo-50 text-indigo-700 px-4 py-2 rounded-2xl">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                </span>
                Sistem Aktif
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <div class="lg:col-span-4">
                    <div class="bg-white overflow-hidden shadow-sm rounded-[2rem] border border-slate-200 p-8 sticky top-24">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 bg-indigo-600 rounded-xl text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900">Buat Laporan</h3>
                        </div>
                        
                        <form action="{{ route('masyarakat.pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                            @csrf
                            
                            <div>
                                <label for="isi_laporan" class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Detail Kejadian</label>
                                <textarea id="isi_laporan" name="isi_laporan" 
                                    class="w-full border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-2xl text-sm p-4 placeholder:text-slate-300" 
                                    rows="6" placeholder="Ceritakan detail pengaduan Anda di sini..." required>{{ old('isi_laporan') }}</textarea>
                                <x-input-error :messages="$errors->get('isi_laporan')" class="mt-2" />
                            </div>

                            <div>
                                <label for="foto" class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Lampiran Foto</label>
                                <div class="relative group">
                                    <input type="file" id="foto" name="foto" 
                                        class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer border border-dashed border-slate-300 p-2 rounded-2xl" />
                                </div>
                                <p class="text-[10px] text-slate-400 mt-2">* Format: JPG, PNG (Max 2MB)</p>
                                <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                            </div>

                            <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100 flex justify-center items-center gap-2">
                                Kirim Pengaduan
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-8">
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-50 border border-green-100 text-green-700 rounded-2xl flex items-center gap-3 animate-fade-in-down">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span class="font-bold text-sm">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="bg-white overflow-hidden shadow-sm rounded-[2rem] border border-slate-200">
                        <div class="p-8 border-b border-slate-100 flex justify-between items-center">
                            <h3 class="text-xl font-bold text-slate-900">Riwayat Laporan</h3>
                            <span class="bg-slate-100 text-slate-600 text-[10px] font-black px-3 py-1 rounded-full uppercase">{{ $pengaduans->count() }} Total</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50/50">
                                        <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Waktu Lapor</th>
                                        <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Deskripsi</th>
                                        <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">Status</th>
                                        <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 text-right">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($pengaduans as $p)
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-8 py-6">
                                            <div class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($p->tg_pengaduan)->translatedFormat('d M Y') }}</div>
                                            <div class="text-[10px] text-slate-400 font-medium italic">Pukul {{ \Carbon\Carbon::parse($p->created_at)->format('H:i') }}</div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <p class="text-sm text-slate-600 leading-relaxed line-clamp-2 italic">"{{ $p->isi_laporan }}"</p>
                                        </td>
                                        <td class="px-8 py-6 text-center">
                                            @if($p->status == 'dikirim')
                                                <span class="inline-flex items-center px-3 py-1 bg-slate-100 text-slate-500 rounded-full text-[10px] font-black uppercase tracking-wider border border-slate-200">Menunggu</span>
                                            @elseif($p->status == 'proses')
                                                <span class="inline-flex items-center px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-[10px] font-black uppercase tracking-wider border border-amber-100">Diproses</span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 bg-green-50 text-green-600 rounded-full text-[10px] font-black uppercase tracking-wider border border-green-100">Selesai</span>
                                            @endif
                                        </td>
                                        <td class="px-8 py-6 text-right">
                                            <a href="{{ route('masyarakat.laporan.show', $p->id) }}" 
                                                class="inline-flex items-center gap-2 bg-white border border-slate-200 text-slate-600 px-4 py-2 rounded-xl text-xs font-bold hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition shadow-sm">
                                                Detail
                                                <svg class="w-3 h-3 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="px-8 py-20 text-center">
                                            <div class="flex flex-col items-center">
                                                <div class="p-4 bg-slate-50 rounded-full mb-4">
                                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                                </div>
                                                <p class="text-slate-400 font-medium italic">Anda belum memiliki riwayat pengaduan.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>