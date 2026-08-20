{{-- Accessibility floating widget --}}
<div x-data="accessibilityWidget" class="fixed bottom-4 right-4 z-50">
    <button @click="open = !open"
        class="bg-blue-700 text-white p-3 rounded-full shadow-lg hover:bg-blue-600 transition focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
        :aria-expanded="open" aria-label="Pengaturan aksesibilitas">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
        </svg>
    </button>

    <div x-show="open" x-cloak @click.outside="open = false"
        class="absolute bottom-14 right-0 bg-white rounded-lg shadow-xl p-4 w-56 border border-gray-200" role="dialog"
        aria-label="Panel aksesibilitas">
        <h3 class="font-semibold text-gray-800 text-sm mb-3">Aksesibilitas</h3>

        {{-- Font size --}}
        <div class="mb-3">
            <label class="text-xs text-gray-600 block mb-1">Ukuran Huruf</label>
            <div class="flex items-center gap-2">
                <button @click="decreaseFontSize"
                    class="px-2 py-1 bg-gray-200 rounded text-sm hover:bg-gray-300 transition"
                    aria-label="Perkecil huruf">A-</button>
                <span class="text-sm font-mono" x-text="(fontSize * 100).toFixed(0) + '%'"></span>
                <button @click="increaseFontSize"
                    class="px-2 py-1 bg-gray-200 rounded text-sm hover:bg-gray-300 transition"
                    aria-label="Perbesar huruf">A+</button>
            </div>
        </div>

        {{-- High contrast --}}
        <div class="mb-3">
            <button @click="toggleHighContrast" class="w-full text-left px-3 py-2 text-sm rounded transition"
                :class="highContrast ? 'bg-yellow-400 text-black' : 'bg-gray-200 hover:bg-gray-300'">
                <span x-text="highContrast ? '✓ Kontras Tinggi Aktif' : 'Kontras Tinggi'"></span>
            </button>
        </div>

        {{-- Reset --}}
        <button @click="resetDefaults"
            class="w-full px-3 py-2 text-sm bg-red-100 text-red-700 rounded hover:bg-red-200 transition">
            Reset Default
        </button>
    </div>
</div>