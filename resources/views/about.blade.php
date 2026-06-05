<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    
    <div class="max-w-4xl mx-auto mt-6 p-6 bg-gray-800 rounded-xl shadow-lg border border-white/10">
        <h1 class="text-3xl font-bold text-white mb-6 border-b border-white/10 pb-3">Tentang Saya</h1>
        
        <div class="flex flex-col md:flex-row gap-8 items-center md:items-start">
            <!-- Foto Profil -->
            <div class="shrink-0">
                <img src="https://master-web-mtd-1-trpl-c.vercel.app/assets/images/anggota_kelas/riduan.png" 
                     alt="Foto Profil Riduan" 
                     class="w-48 h-48 rounded-2xl object-cover shadow-md border-2 border-indigo-500">
            </div>
            
            <!-- Informasi Profil -->
            <div class="flex-1 text-gray-300">
                <h2 class="text-2xl font-semibold text-white mb-2">Riduan</h2>
                <p class="text-indigo-400 font-medium mb-4">
                    <strong>Status:</strong> Mahasiswa IT di Politeknik Manufaktur Negeri Bangka Belitung (Polman Babel)
                </p>
                
                <hr class="border-white/10 my-4">
                
                <!-- Keahlian -->
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-white mb-2 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-indigo-500"></span> Keahlian:
                    </h3>
                    <ul class="list-disc list-inside space-y-1 pl-2 text-sm text-gray-400">
                        <li>Web Development (<span class="text-gray-300">Laravel, PHP, HTML/CSS</span>)</li>
                        <li>Mobile Development (<span class="text-gray-300">Flutter</span>)</li>
                        <li>CTF Cryptography & Blockchain Player</li>
                    </ul>
                </div>
                
                <!-- Hobi -->
                <div>
                    <h3 class="text-lg font-semibold text-white mb-2 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Hobi & Ketertarikan:
                    </h3>
                    <ul class="list-disc list-inside space-y-1 pl-2 text-sm text-gray-400">
                        <li>Belajar Cryptography dan Blockchain</li>
                        <li>Mempelajari algoritma dan metode numerik tingkat lanjut</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-layout>