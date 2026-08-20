<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Judul *</label>
        <input type="text" name="judul" value="{{ old('judul', $konten->judul ?? '') }}" required
            class="w-full rounded-lg border-gray-300 text-sm">
        @error('judul') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $konten->slug ?? '') }}"
            placeholder="Auto-generate jika kosong" class="w-full rounded-lg border-gray-300 text-sm">
    </div>
    <div>
        <label for="konten-isi-editor" class="block text-sm font-medium text-gray-700 mb-1">Isi Konten *</label>
        <p class="text-xs text-gray-500 mb-2">Gunakan toolbar untuk memformat teks. Klik tombol
            <strong>Gambar / File</strong> pada toolbar (atau seret &amp; jatuhkan / tempel) untuk menyisipkan gambar dan
            dokumen.</p>
        {{-- Hidden input menampung HTML; Trix membaca & menulis ke sini --}}
        <input id="konten-isi" type="hidden" name="isi" value="{{ old('isi', $konten->isi ?? '') }}">
        <trix-editor id="konten-isi-editor" input="konten-isi"
            class="trix-content w-full min-h-72 rounded-lg border border-gray-300 bg-white text-sm"></trix-editor>
        @error('isi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_published" value="1"
            {{ old('is_published', $konten->is_published ?? false) ? 'checked' : '' }}
            class="rounded border-gray-300 text-blue-600">
        Published
    </label>
</div>