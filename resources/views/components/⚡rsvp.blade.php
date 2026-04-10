<?php

use Livewire\Component;

new class extends Component {
    public $messages = [
        [
            'name' => 'Saraswati',
            'status' => 'Hadir',
            'comment' => 'Selamat menempuh hidup baru! Semoga cinta kalian terus mekar seperti bunga di musim semi. Bahagia selamanya!',
        ],
        [
            'name' => 'Dimas & Anya',
            'status' => 'Hadir',
            'comment' => 'Barakallah untuk kalian berdua! Maaf belum bisa hadir langsung karena jarak, tapi doa kami menyertai setiap langkah kalian.',
        ],
        [
            'name' => 'Raka Putra',
            'status' => 'Berhalangan',
            'comment' => 'Happy wedding ya! Semoga acaranya lancar sampai akhir. Amin!',
        ],
        [
            'name' => 'Siti Nurhaliza',
            'status' => 'Ragu-ragu',
            'comment' => 'Selamat ya! InsyaAllah diusahakan hadir kalau jadwal kerjanya aman. Langgeng terus!',
        ],
        [
            'name' => 'Siti Nurhaliza',
            'status' => 'Ragu-ragu',
            'comment' => 'Selamat ya! InsyaAllah diusahakan hadir kalau jadwal kerjanya aman. Langgeng terus!',
        ],
        [
            'name' => 'Siti Nurhaliza',
            'status' => 'Ragu-ragu',
            'comment' => 'Selamat ya! InsyaAllah diusahakan hadir kalau jadwal kerjanya aman. Langgeng terus!',
        ],
    ];
};
?>

<div class="py-10 overflow-hidden ">
    <div class="max-w-2xl mx-auto">

        <!-- Header Section (High-End Editorial) -->
        <div x-data="{ show: false }" x-intersect="show = true" class="mb-10">
            <div x-show="show" x-transition:enter="transition ease-out duration-1000" class="relative">
                <div class="flex flex-col px-2">
                    <div class="relative inline-block">
                        <h2 class="font-utama text-black text-5xl  leading-[0.8] z-10 relative lowercase italic">
                            Guest</h2>
                        <h2
                            class="font-utama text-[#8C5A3C] text-5xl  leading-[0.8] tracking-tighter uppercase mt-2 ml-12 opacity-90">
                            Book</h2>
                    </div>
                </div>
                <div class="absolute -left-4 top-10 w-px h-24 bg-gray-100"></div>
                <p
                    class="font-poppins text-[9px] tracking-[0.3em] text-gray-400 uppercase mt-5 ml-2 dark:text-gray-500">
                    A collection of <br> beautiful memories & wishes.
                </p>
            </div>
        </div>

        <div class="space-y-2">

            <!-- RSVP Form Card (Matched to Theme Color) -->
            <div x-data="{ show: false }" x-intersect="show = true"
                class="bg-[#8C5A3C] p-10 rounded-3xl shadow-md transition-all duration-1000 relative overflow-hidden"
                :class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'">

                <!-- Background Accent -->
                <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full -mr-20 -mt-20"></div>

                <form action="#" class="space-y-8 relative z-10">
                    <div class="space-y-3">
                        <label
                            class="font-poppins text-[10px] tracking-[0.2em] text-white/70 uppercase ml-1 font-semibold">Your
                            Name</label>
                        <input type="text" placeholder="Write your name..."
                            class="w-full bg-white/10 border border-white/20 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-white/30 focus:border-transparent outline-none transition-all font-poppins text-sm text-white placeholder:text-white/30">
                    </div>

                    <div class="space-y-3">
                        <label
                            class="font-poppins text-[10px] tracking-[0.2em] text-white/70 uppercase ml-1 font-semibold">Attendance</label>
                        <div class="relative">
                            <select
                                class="w-full bg-white/10 border border-white/20 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-white/30 outline-none transition-all font-poppins text-sm text-white appearance-none cursor-pointer">
                                <option class="text-black">Akan Hadir</option>
                                <option class="text-black">Masih Ragu</option>
                                <option class="text-black">Berhalangan Hadir</option>
                            </select>
                            <div
                                class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-white/40 text-[10px]">
                                ▼</div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label
                            class="font-poppins text-[10px] tracking-[0.2em] text-white/70 uppercase ml-1 font-semibold">Your
                            Message</label>
                        <textarea rows="4" placeholder="May your love last forever..."
                            class="w-full bg-white/10 border border-white/20 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-white/30 outline-none transition-all font-poppins text-sm resize-none text-white placeholder:text-white/30"></textarea>
                    </div>

                    <button
                        class="w-full bg-white text-[#8C5A3C] font-poppins text-[11px] tracking-[0.4em] uppercase py-6 rounded-2xl hover:bg-gray-100 transition-all duration-300 shadow-xl font-bold active:scale-95">
                        Send Wishes
                    </button>
                </form>
            </div>

            <!-- List Wishes Section -->
            <div class="pt-10">
                <div class="flex items-center justify-between mb-12">
                    <h3 class="font-utama text-black text-4xl lowercase italic tracking-tight">Voices of Love</h3>
                    <span class="h-px grow bg-[#8C5A3C]/20 ml-6"></span>
                </div>

                <!-- Container Utama -->
                <div class="relative pb-4 px-2">
                    <!-- Area Scroll -->
                    <div class="space-y-0 max-h-[500px] overflow-y-auto pr-6 custom-scrollbar scroll-smooth">
                        @foreach ($messages as $msg)
                            <div
                                class="group py-5 first:pt-0 border-b border-gray-50/80 last:border-0 transition-all duration-500">
                                <div class="flex flex-col gap-4">
                                    <!-- Header Ucapan: Nama & Status -->
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-baseline gap-3">
                                            <h5
                                                class="font-utama text-black text-base tracking-[0.05em] uppercase transition-colors group-hover:text-[#8C5A3C]">
                                                {{ $msg['name'] }}
                                            </h5>
                                            <span class="w-1 h-1 rounded-full bg-[#8C5A3C]/30"></span>
                                            <span
                                                class="text-[9px] font-poppins text-[#8C5A3C] bg-[#8C5A3C]/10 px-2 py-1 rounded-full uppercase tracking-[0.2em] font-bold">
                                                {{ $msg['status'] }}
                                            </span>
                                        </div>

                                        <!-- Aksen dekoratif tanda kutip pudar -->
                                        <span
                                            class="font-utama text-4xl text-[#8C5A3C]/10 leading-none select-none italic">“</span>
                                    </div>

                                    <!-- Isi Komentar dengan layout yang lebih rapi -->
                                    <div class="relative pl-0">
                                        <p
                                            class="font-poppins text-[10px] text-gray-500 leading-[1.8] italic group-hover:text-gray-700 transition-colors duration-300">
                                            {{ $msg['comment'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <!-- Garis Pembatas Bawah yang Meredup (Konsep Warna #8C5A3C) -->
                    <div
                        class="absolute bottom-0 left-0 right-0 h-[1.5px] w-full bg-linear-to-r from-transparent via-[#8C5A3C]/40 to-transparent">
                    </div>
                </div>
            </div>
        </div>

        <!-- Footnote -->
        <div class="mt-5 text-center border-t border-gray-50 pt-10">
            <p class="font-poppins text-[9px] tracking-[0.6em] text-gray-300 uppercase italic">
                Thank you for being part of us
            </p>
        </div>
    </div>
</div>

<style>
    /* Scrollbar dibuat sedikit lebih 'kelihatan' tapi tetap elegan */
    .custom-scrollbar::-webkit-scrollbar {
        width: 3px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: rgba(140, 90, 60, 0.05);
        border-radius: 10px;
        margin-block: 20px;
        /* Jarak scrollbar dari atas-bawah container */
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #8C5A3C;
        border-radius: 10px;
    }
</style>
