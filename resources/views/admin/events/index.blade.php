@extends('layouts.admin')

@section('title', 'Kelola Event - Admin')
@section('page_title', 'Kelola Event')
@section('page_subtitle', 'Kelola daftar event di platform AmikomEventHub.')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <form action="{{ route('admin.events.index') }}" method="GET" class="flex w-full md:w-auto gap-2">
        <input type="text" name="search" value="{{ request('search') }}" 
            class="w-full md:w-72 px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition" 
            placeholder="Cari nama event...">
        <button type="submit" class="px-6 py-3 bg-slate-800 text-white rounded-2xl font-bold hover:bg-slate-900 transition">
            Cari
        </button>
    </form>

    <a href="{{ route('admin.events.create') }}"
       class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 active:scale-95 transition">
        + Tambah Event Baru
    </a>
</div>

<div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                <tr>
                    <th class="px-8 py-4 w-16">ID</th>
                    <th class="px-8 py-4">Judul Event</th>
                    <th class="px-8 py-4">Kategori</th>
                    <th class="px-8 py-4">Tanggal</th>
                    <th class="px-8 py-4">Harga</th>
                    <th class="px-8 py-4">Stok</th>
                    <th class="px-8 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y border-t">
                @forelse($events as $index => $event)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-8 py-6 font-bold text-slate-400">{{ $index + 1 }}</td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <img src="{{ ($event->poster_path && Storage::disk('public')->exists($event->poster_path))
                                 ? asset('storage/' . $event->poster_path)
                                 : 'https://placehold.co/16x20' }}" class="w-16 h-20 rounded-xl object-cover shadow-sm">
                            <p class="font-black text-slate-800">{{ $event->title }}</p>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-medium">{{ $event->category->name }}</span>
                    </td>
                    <td class="px-8 py-6 text-sm text-slate-500">{{ $event->date->format('d M Y H:i') }}</td>
                    <td class="px-8 py-6 text-sm font-bold text-slate-800">Rp {{ number_format($event->price, 0, ',', '.') }}</td>
                    <td class="px-8 py-6 text-sm">
                        <span class="px-3 py-1 {{ $event->stock > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} rounded-full text-xs font-bold">{{ $event->stock }}</span>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex gap-2 justify-center">
                            <a href="{{ route('admin.events.edit', $event->id) }}"
                               class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 00-2 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </a>
                            <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus event ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2.5 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-8 py-10 text-center text-slate-500">Belum ada event ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($events instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="px-8 py-6 bg-slate-50/50 border-t">
        {{ $events->links() }}
    </div>
    @endif
</div>
@endsection