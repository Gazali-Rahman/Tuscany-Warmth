<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div class="flex flex-col py-10 overflow-hidden ">

    <!-- Header Section -->
    <div class="mb-16 relative px-2" x-data="{ show: false }" x-intersect="show = true">
        <div x-show="show" x-transition:enter="transition ease-out duration-1000">
            <h2 class="font-utama text-5xl text-[#8C5A3C] leading-none italic text-left">Our</h2>
            <h2 class="font-utama text-5xl text-black leading-none ml-10 -mt-2 text-left">Love Story</h2>
            <div class="w-10 h-[2px] bg-[#8C5A3C] mt-4 ml-2"></div>
        </div>
    </div>

    <!-- Timeline Container -->
    <div class="relative">
        <!-- Garis Tengah Timeline -->
        <div class="absolute left-6 top-0 h-full w-px bg-[#8C5A3C]/30"></div>

        <div class="space-y-16">

            <!-- Moment 1: Pertemuan Pertama -->
            <div x-data="{ show: false }" x-intersect="show = true" class="relative pl-14">
                <!-- Dot Timeline -->
                <div
                    class="absolute left-[21px] top-2 w-2.5 h-2.5 rounded-full bg-[#8C5A3C] shadow-[0_0_10px_rgba(140,90,60,0.5)]">
                </div>

                <div x-show="show" x-transition:enter="transition ease-out duration-1000"
                    x-transition:enter-start="opacity-0 translate-x-10"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <span class="font-poppins text-[10px] tracking-[0.3em] text-[#8C5A3C] font-bold uppercase">Januari
                        2022</span>
                    <h3 class="font-utama text-2xl text-black mt-2 mb-3">Awal Pertemuan</h3>
                    <p class="font-poppins text-xs text-gray-500 leading-relaxed italic pr-4">
                        "Tidak pernah disangka, pertemuan singkat di sebuah kafe kecil sore itu menjadi awal dari
                        segalanya. Hanya berawal dari sapaan sederhana, namun ada rasa yang berbeda."
                    </p>
                </div>
            </div>

            <!-- Moment 2: Menjalin Hubungan -->
            <div x-data="{ show: false }" x-intersect="show = true" class="relative pl-14">
                <!-- Dot Timeline -->
                <div class="absolute left-[21px] top-2 w-2.5 h-2.5 rounded-full bg-[#8C5A3C]/30"></div>

                <div x-show="show" x-transition:enter="transition ease-out duration-1000 delay-300"
                    x-transition:enter-start="opacity-0 translate-x-10"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <span class="font-poppins text-[10px] tracking-[0.3em] text-[#8C5A3C] font-bold uppercase">Agustus
                        2024</span>
                    <h3 class="font-utama text-2xl text-black mt-2 mb-3">Menjalin Rasa</h3>
                    <p class="font-poppins text-xs text-gray-500 leading-relaxed italic pr-4">
                        "Dua tahun melewati banyak cerita, tawa, dan tantangan. Kami menyadari bahwa kehadiran satu sama
                        lain adalah jawaban dari doa-doa yang kami panjatkan."
                    </p>
                </div>
            </div>

            <!-- Moment 3: Lamaran -->
            <div x-data="{ show: false }" x-intersect="show = true" class="relative pl-14">
                <!-- Dot Timeline -->
                <div class="absolute left-[21px] top-2 w-2.5 h-2.5 rounded-full bg-[#8C5A3C]"></div>

                <div x-show="show" x-transition:enter="transition ease-out duration-1000 delay-500"
                    x-transition:enter-start="opacity-0 translate-x-10"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <span class="font-poppins text-[10px] tracking-[0.3em] text-[#8C5A3C] font-bold uppercase">Desember
                        2025</span>
                    <h3 class="font-utama text-2xl text-black mt-2 mb-3">Satu Langkah Lebih Dekat</h3>
                    <p class="font-poppins text-xs text-gray-500 leading-relaxed italic pr-4">
                        "Di hadapan keluarga besar, kami mengikat janji untuk melangkah ke jenjang yang lebih serius.
                        Sebuah komitmen untuk saling menjaga selamanya."
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- Dekorasi Kutipan Penutup -->
    <div class="mt-20 flex flex-col items-center text-center px-8" x-data="{ show: false }" x-intersect="show = true">
        <div x-show="show" x-transition:enter="transition ease-out duration-1000 delay-700">
            <img src="/assets/png/cincin1.png" class="w-8 h-8 object-contain mb-6 opacity-20 brightness-0">
            <p class="font-poppins text-sm text-black leading-relaxed italic ">
                "And we created you in pairs"
            </p>
            <p class="font-poppins text-[10px] tracking-[0.2em] text-gray-400 mt-2 uppercase">( An-Naba' : 8 )</p>
        </div>
    </div>
</div>
