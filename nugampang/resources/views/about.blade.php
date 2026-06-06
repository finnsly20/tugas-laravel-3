<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengenal Green Space Hidroponik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Kustomisasi warna tema hijau hidroponik agar lebih estetik
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        hydrogreen: {
                            50: '#f2f9f2',
                            100: '#e2f3e2',
                            500: '#4cae4f',
                            600: '#3d9440',
                            700: '#2e7d32',
                            800: '#246427',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-hydrogreen-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col">

    <header class="bg-gradient-to-r from-hydrogreen-700 to-hydrogreen-500 text-white text-center py-12 px-4 shadow-md">
        <div class="max-w-4xl mx-auto">
            <span class="bg-hydrogreen-800 text-hydrogreen-100 text-xs font-semibold px-2.5 py-1 rounded-full uppercase tracking-wider">Urban Farming</span>
            <h1 class="text-3xl md:text-5xl font-extrabold mt-3 tracking-tight">Green Space Hidroponik</h1>
            <p class="text-sm md:text-lg text-hydrogreen-100 mt-2 font-medium max-w-2xl mx-auto">
                Solusi Masa Depan Pertanian Urban yang Estetik, Bersih, dan Ramah Lingkungan
            </p>
        </div>
    </header>

    <main class="flex-grow max-w-4xl w-full mx-auto px-4 py-8">
        
        <div class="space-y-8">
            
            <section class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border-l-8 border-hydrogreen-500 hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="p-2 bg-hydrogreen-100 rounded-lg text-hydrogreen-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h2 class="text-xl md:text-2xl font-bold text-hydrogreen-700">Apa itu Green Space Hidroponik?</h2>
                </div>
                
                <p class="text-gray-600 leading-relaxed text-justify mb-4">
                    <strong class="text-gray-900">Green Space Hidroponik</strong> adalah konsep penciptaan ruang hijau atau area budidaya tanaman di lingkungan terbatas—seperti area perkotaan, rumah, atau perkantoran—dengan menggunakan sistem <strong class="text-gray-900">hidroponik</strong> (metode menanam tanpa tanah yang memanfaatkan air kaya nutrisi).
                </p>
                
                <div class="bg-hydrogreen-50 border-l-4 border-hydrogreen-700 p-4 my-4 rounded-r-xl italic text-hydrogreen-800 font-medium">
                    "Ini adalah gabungan antara estetika tata ruang hijau (green space) dan efisiensi teknologi pertanian modern."
                </div>
                
                <p class="text-gray-600 leading-relaxed text-justify">
                    Konsep ini lahir sebagai solusi atas semakin sempitnya lahan hijau di area perkotaan. Dengan memanfaatkan dinding kosong (<span class="italic font-semibold">vertical garden</span>), atap rumah (<span class="italic font-semibold">rooftop</span>), atau bahkan sudut ruangan, siapa saja bisa menciptakan oase hijau yang produktif dan menyegarkan mata.
                </p>
            </section>

            <section class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border-l-8 border-hydrogreen-600 hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="p-2 bg-hydrogreen-100 rounded-lg text-hydrogreen-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h2 class="text-xl md:text-2xl font-bold text-hydrogreen-700">Mengapa Menggunakan Hidroponik?</h2>
                </div>
                
                <p class="text-gray-600 leading-relaxed text-justify mb-4">
                    Dalam menciptakan ruang hijau buatan, sistem hidroponik dipilih karena memiliki berbagai keunggulan mutlak dibanding media tanah konvensional:
                </p>
                
                <ul class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    <li class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <span class="font-bold text-hydrogreen-700 block mb-1">🌱 Hemat Lahan</span>
                        Tanaman bisa disusun secara vertikal (bertingkat), sehingga tidak membutuhkan halaman atau pekarangan yang luas.
                    </li>
                    <li class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <span class="font-bold text-hydrogreen-700 block mb-1">🧼 Bersih & Steril</span>
                        Tanpa tanah berarti bebas dari lumpur, cacing, serta meminimalisir risiko penularan hama penyakit tanaman.
                    </li>
                    <li class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <span class="font-bold text-hydrogreen-700 block mb-1">💧 Hemat Air</span>
                        Menggunakan sirkulasi air yang efisien, menghemat penggunaan air hingga 90% dibanding pertanian biasa.
                    </li>
                    <li class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <span class="font-bold text-hydrogreen-700 block mb-1">🚀 Tumbuh Lebih Cepat</span>
                        Nutrisi langsung dilarutkan ke air, membuat akar tanaman menyerap makanan dengan jauh lebih efisien.
                    </li>
                </ul>
            </section>

            <section class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border-l-8 border-hydrogreen-700 hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="p-2 bg-hydrogreen-100 rounded-lg text-hydrogreen-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-xl md:text-2xl font-bold text-hydrogreen-700">Manfaat Bagi Lingkungan & Manusia</h2>
                </div>
                
                <p class="text-gray-600 leading-relaxed text-justify mb-4">
                    Membuat Green Space Hidroponik di lingkungan tempat tinggal memberikan dampak positif yang nyata dan berkelanjutan:
                </p>
                
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="bg-hydrogreen-700 text-white rounded-full h-6 w-6 flex items-center justify-center text-sm font-bold flex-shrink-0 mt-1">1</div>
                        <div>
                            <h4 class="font-bold text-gray-900">Memperbaiki Kualitas Udara</h4>
                            <p class="text-gray-600 text-sm">Tanaman memproduksi oksigen (O₂) segar serta efektif menyerap karbon dioksida (CO₂) beserta polutan berbahaya di dalam ruangan.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="bg-hydrogreen-700 text-white rounded-full h-6 w-6 flex items-center justify-center text-sm font-bold flex-shrink-0 mt-1">2</div>
                        <div>
                            <h4 class="font-bold text-gray-900">Ketahanan Pangan Mandiri</h4>
                            <p class="text-gray-600 text-sm">Bisa ditanami sayuran produktif siap panen seperti selada, pakcoy, mint, atau bayam yang sehat dan bebas pestisida kimia.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="bg-hydrogreen-700 text-white rounded-full h-6 w-6 flex items-center justify-center text-sm font-bold flex-shrink-0 mt-1">3</div>
                        <div>
                            <h4 class="font-bold text-gray-900">Efek Relaksasi (Terapi Hijau)</h4>
                            <p class="text-gray-600 text-sm">Melihat rimbunnya tanaman hijau terbukti secara ilmiah dapat menurunkan tingkat stres, memberikan ketenangan, dan meningkatkan fokus kerja.</p>
                        </div>
                    </div>
                </div>
            </section>
            
        </div>
    </main>

    <footer class="bg-hydrogreen-700 text-white text-center py-6 text-sm mt-12 border-t border-hydrogreen-800">
        <p class="opacity-90">&copy; 2026 - Edukasi Green Space Hidroponik Mandiri</p>
        <p class="text-xs text-hydrogreen-100 opacity-75 mt-1">Built with HTML & Tailwind CSS</p>
    </footer>

</body>
</html>