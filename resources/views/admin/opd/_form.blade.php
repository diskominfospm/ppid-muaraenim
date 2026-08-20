<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Nama *</label><input type="text" name="nama"
            value="{{ old('nama', $opd->nama ?? '') }}" required
            class="w-full rounded-lg border-gray-300 text-sm">@error('nama') <p class="text-sm text-red-600">
            {{ $message }}</p> @enderror</div>
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Kode *</label><input type="text" name="kode"
            value="{{ old('kode', $opd->kode ?? '') }}" required
            class="w-full rounded-lg border-gray-300 text-sm">@error('kode') <p class="text-sm text-red-600">
            {{ $message }}</p> @enderror</div>
    <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label><textarea
            name="alamat" rows="2"
            class="w-full rounded-lg border-gray-300 text-sm">{{ old('alamat', $opd->alamat ?? '') }}</textarea></div>
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email"
            value="{{ old('email', $opd->email ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label><input type="text" name="telepon"
            value="{{ old('telepon', $opd->telepon ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1"
            {{ old('is_active', $opd->is_active ?? true) ? 'checked' : '' }}
            class="rounded border-gray-300 text-blue-600"> Aktif</label>
</div>