@extends('layouts.admin')

@section('title', 'Edit Event - Admin')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-black mb-2">Edit Event</h1>
        <p class="text-slate-500 font-medium">Perbarui data event di bawah ini.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8 max-w-3xl">
        <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-6">
                <div class="col-span-2 md:col-span-1">
                    <label for="category_id" class="block text-sm font-bold text-slate-700 mb-2">
                        Kategori <span class="text-red-600">*</span>
                    </label>
                    <select id="category_id" name="category_id"
                        class="w-full px-4 py-3 rounded-xl border {{ $errors->has('category_id') ? 'border-red-500' : 'border-slate-200' }} focus:ring-2 focus:ring-indigo-500 outline-none transition">
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-span-2 md:col-span-1">
                    <label for="title" class="block text-sm font-bold text-slate-700 mb-2">
                        Judul Event <span class="text-red-600">*</span>
                    </label>
                    <input type="text" id="title" name="title"
                        class="w-full px-4 py-3 rounded-xl border {{ $errors->has('title') ? 'border-red-500' : 'border-slate-200' }} focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        placeholder="Masukkan judul event" value="{{ old('title', $event->title) }}">
                    @error('title')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-bold text-slate-700 mb-2">
                    Deskripsi <span class="text-red-600">*</span>
                </label>
                <textarea id="description" name="description" rows="4"
                    class="w-full px-4 py-3 rounded-xl border {{ $errors->has('description') ? 'border-red-500' : 'border-slate-200' }} focus:ring-2 focus:ring-indigo-500 outline-none transition"
                    placeholder="Masukkan deskripsi event">{{ old('description', $event->description) }}</textarea>
                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label for="date" class="block text-sm font-bold text-slate-700 mb-2">
                        Tanggal & Waktu <span class="text-red-600">*</span>
                    </label>
                    <input type="datetime-local" id="date" name="date"
                        class="w-full px-4 py-3 rounded-xl border {{ $errors->has('date') ? 'border-red-500' : 'border-slate-200' }} focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        value="{{ old('date', $event->date->format('Y-m-d\TH:i')) }}">
                    @error('date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="location" class="block text-sm font-bold text-slate-700 mb-2">
                        Lokasi <span class="text-red-600">*</span>
                    </label>
                    <input type="text" id="location" name="location"
                        class="w-full px-4 py-3 rounded-xl border {{ $errors->has('location') ? 'border-red-500' : 'border-slate-200' }} focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        placeholder="Masukkan lokasi event" value="{{ old('location', $event->location) }}">
                    @error('location')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label for="price" class="block text-sm font-bold text-slate-700 mb-2">
                        Harga (Rp) <span class="text-red-600">*</span>
                    </label>
                    <input type="number" id="price" name="price" min="0"
                        class="w-full px-4 py-3 rounded-xl border {{ $errors->has('price') ? 'border-red-500' : 'border-slate-200' }} focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        placeholder="0" value="{{ old('price', $event->price) }}">
                    @error('price')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="block text-sm font-bold text-slate-700 mb-2">
                        Stok Tiket <span class="text-red-600">*</span>
                    </label>
                    <input type="number" id="stock" name="stock" min="0"
                        class="w-full px-4 py-3 rounded-xl border {{ $errors->has('stock') ? 'border-red-500' : 'border-slate-200' }} focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        placeholder="0" value="{{ old('stock', $event->stock) }}">
                    @error('stock')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="border-t pt-6">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Poster Event (Opsional)</h3>
                
                @if($event->poster_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($event->poster_path))
                <div class="mb-6">
                    <p class="text-sm font-medium text-slate-600 mb-3">Gambar Saat Ini:</p>
                    <img src="{{ asset('storage/' . $event->poster_path) }}" alt="{{ $event->title }}" class="w-40 h-52 rounded-2xl object-cover shadow-md">
                </div>
                @endif

                <label class="block mb-2 font-medium text-slate-700">Upload Gambar Baru</label>
                <input type="file" name="poster" accept="image/*" 
                    class="w-full border-2 {{ $errors->has('poster') ? 'border-red-500' : 'border-slate-200' }} p-3 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition">
                @error('poster')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-slate-400 mt-2">Format: JPG, PNG, GIF | Maksimal: 10MB</p>
            </div>

            <div class="pt-6 flex gap-4">
                <a href="{{ route('admin.events.index') }}"
                    class="px-6 py-3 border-2 border-slate-200 rounded-xl font-bold text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold shadow-lg hover:bg-indigo-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection