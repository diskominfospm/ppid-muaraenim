@extends('layouts.public')
@section('title', 'Survei Kepuasan Masyarakat (SKM) — PPID Muara Enim')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16">
    {{-- Header Banner --}}
    <div class="rounded-3xl bg-gradient-to-r from-[#003d8f] via-[#005baa] to-[#008fd3] p-8 md:p-10 text-white shadow-xl mb-10">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h1 class="text-2xl md:text-4xl font-black tracking-tight">Evaluasi Pelayanan PPID</h1>
                <p class="mt-2 text-blue-100 text-sm md:text-base max-w-xl leading-relaxed">
                    Masukan dan penilaian Anda sangat berharga untuk meningkatkan kualitas keterbukaan informasi dan pelayanan publik Kabupaten Muara Enim.
                </p>
            </div>
        </div>
    </div>

    {{-- Form Container --}}
    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6 md:p-10" 
         x-data="{ 
            rating: '{{ old('rating', '') }}', 
            hoverRating: 0,
            message: '{{ old('message', '') }}',
            submitting: false,
            getRatingLabel(val) {
                switch(parseInt(val)) {
                    case 1: return 'Sangat Buruk 😞';
                    case 2: return 'Buruk 🙁';
                    case 3: return 'Cukup 😐';
                    case 4: return 'Baik 🙂';
                    case 5: return 'Sangat Baik 😄';
                    default: return 'Pilih tingkat kepuasan Anda';
                }
            }
         }">
        
        <form action="{{ route('skm.store') }}" method="POST" @submit="submitting = true" class="space-y-8">
            @csrf

            {{-- Rating Input Section --}}
            <div class="space-y-3">
                <label class="block text-base font-bold text-slate-800">
                    Berapa tingkat kepuasan Anda terhadap pelayanan kami? <span class="text-red-500">*</span>
                </label>
                <p class="text-xs text-slate-500">Pilih dari skala 1 (Sangat Buruk) hingga 5 (Sangat Baik)</p>

                <div class="flex flex-col items-center sm:items-start gap-4 pt-2">
                    <div class="flex items-center gap-2 sm:gap-3">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="cursor-pointer group relative p-1 focus:outline-none"
                               @mouseenter="hoverRating = {{ $i }}"
                               @mouseleave="hoverRating = 0">
                            <input type="radio" name="rating" value="{{ $i }}" 
                                   x-model="rating" class="sr-only" required>
                            
                            <svg class="w-10 h-10 sm:w-12 sm:h-12 transition-all duration-200 transform group-hover:scale-110"
                                 :class="(hoverRating >= {{ $i }} || (!hoverRating && rating >= {{ $i }})) ? 'text-amber-400 fill-amber-400 drop-shadow-md' : 'text-slate-300 fill-slate-200'"
                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                <path stroke-linecap="round" stroke-linejoin="round" 
                                      d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                        </label>
                        @endfor
                    </div>

                    {{-- Rating Label Display --}}
                    <div class="h-6 flex items-center">
                        <span class="text-sm font-semibold transition-all duration-200" 
                              :class="rating || hoverRating ? 'text-blue-700 bg-blue-50 px-3 py-1 rounded-full' : 'text-slate-400 italic'"
                              x-text="getRatingLabel(hoverRating || rating)">
                        </span>
                    </div>
                </div>

                @error('rating')
                <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Message Input Section --}}
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <label for="message" class="block text-sm font-bold text-slate-800">
                        Kesan & Pesan <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                    </label>
                    <span class="text-xs text-slate-400" :class="message.length > 500 ? 'text-red-500 font-semibold' : ''">
                        <span x-text="message.length"></span>/500 karakter
                    </span>
                </div>
                
                <textarea id="message" name="message" rows="4" x-model="message" maxlength="500"
                          placeholder="Tuliskan masukan, kesan, pesan, atau saran perbaikan untuk pelayanan PPID Muara Enim..."
                          class="w-full rounded-2xl border-slate-200 bg-slate-50/50 p-4 text-sm text-slate-800 placeholder-slate-400 shadow-inner focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition"></textarea>
                
                @error('message')
                <p class="text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit Button --}}
            <div class="pt-2 flex flex-col sm:flex-row items-center justify-end gap-3">
                <a href="{{ route('home') }}" 
                   class="w-full sm:w-auto text-center px-6 py-3 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold text-sm transition">
                    Batal
                </a>
                
                <button type="submit" 
                        :disabled="submitting || !rating"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full bg-gradient-to-r from-[#003d8f] to-[#005baa] text-white font-bold text-sm shadow-lg shadow-blue-900/20 hover:from-[#002d6b] hover:to-[#004b8c] focus:ring-4 focus:ring-blue-300 disabled:opacity-50 disabled:cursor-not-allowed transition transform active:scale-95">
                    <template x-if="!submitting">
                        <span class="flex items-center gap-2">
                            Kirim
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </span>
                    </template>
                    <template x-if="submitting">
                        <span class="flex items-center gap-2">
                            <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Mengirim Data...
                        </span>
                    </template>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
