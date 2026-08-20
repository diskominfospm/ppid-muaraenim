<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Judul *</label>
        <input type="text" name="judul" value="{{ old('judul', $dip->judul ?? '') }}" required
            class="w-full rounded-lg border-gray-300 text-sm">
        @error('judul') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Ringkasan *</label>
        <textarea name="ringkasan" rows="3" required
            class="w-full rounded-lg border-gray-300 text-sm">{{ old('ringkasan', $dip->ringkasan ?? '') }}</textarea>
        @error('ringkasan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
        <select name="kategori" required class="w-full rounded-lg border-gray-300 text-sm">
            @foreach(['berkala','serta_merta','setiap_saat','dikecualikan'] as $k)
            <option value="{{ $k }}" {{ old('kategori', $dip->kategori ?? '') == $k ? 'selected' : '' }}>
                {{ ucfirst(str_replace('_',' ',$k)) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">OPD *</label>
        <select name="opd_id" required class="w-full rounded-lg border-gray-300 text-sm">
            @foreach($opds as $opd)
            <option value="{{ $opd->id }}" {{ old('opd_id', $dip->opd_id ?? '') == $opd->id ? 'selected' : '' }}>
                {{ $opd->nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun *</label>
        <input type="number" name="tahun" value="{{ old('tahun', $dip->tahun ?? now()->year) }}" min="2020" max="2030"
            required class="w-full rounded-lg border-gray-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">URL Eksternal</label>
        <input type="url" name="url_eksternal" value="{{ old('url_eksternal', $dip->url_eksternal ?? '') }}"
            class="w-full rounded-lg border-gray-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">File (PDF/DOCX/XLSX, max 20MB)</label>
        <input type="file" name="file_dip" accept=".pdf,.docx,.xlsx"
            class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
        @if(isset($dip) && $dip->file_nama_asli)<p class="text-xs text-gray-500 mt-1">File saat ini:
            {{ $dip->file_nama_asli }}</p>@endif
    </div>
    <div class="flex items-center">
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_published" value="1"
                {{ old('is_published', $dip->is_published ?? false) ? 'checked' : '' }}
                class="rounded border-gray-300 text-blue-600">
            Published
        </label>
    </div>
</div>