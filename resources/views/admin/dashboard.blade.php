<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 h-screen overflow-hidden">

<div class="flex h-full">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-indigo-500 text-white flex flex-col shadow-lg">
        <div class="h-16 flex items-center px-6 text-xl font-bold bg-indigo-700 text-white">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/57/Kab_Bandung_Barat.svg/960px-Kab_Bandung_Barat.svg.png" alt="Logo" class="h-10 w-10 mr-3">
            <span class="ml-1 text-[18px] leading-tight">
                Guestbook <br> Command Center
            </span>
        </div>

        <nav class="flex-1 p-4 pl-10 space-y-2">

            <a href="#dashboard"
            class="nav-link flex items-center gap-3 px-4 py-2 rounded-lg transition hover:bg-indigo-600"> 
                <svg xmlns="http://www.w3.org/2000/svg" 
                    class="w-5 h-5" 
                    fill="none" 
                    viewBox="0 0 24 24" 
                    stroke="currentColor" 
                    stroke-width="2" 
                    stroke-linecap="round" 
                    stroke-linejoin="round"> 
                    <path d="M3 9.75L12 3l9 6.75v9.75a1.5 1.5 0 01-1.5 1.5h-3.75a1.5 1.5 0 01-1.5-1.5v-4.5a1.5 1.5 0 00-3 0v4.5a1.5 1.5 0 01-1.5 1.5H4.5A1.5 1.5 0 013 19.5V9.75z"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="#data-tamu"
            class="nav-link flex items-center gap-3 px-4 py-2 rounded-lg transition hover:bg-indigo-600">   
                <svg xmlns="http://www.w3.org/2000/svg" 
                    class="w-5 h-5" 
                    fill="none" 
                    viewBox="0 0 24 24" 
                    stroke="currentColor" 
                    stroke-width="2" 
                    stroke-linecap="round" 
                    stroke-linejoin="round">                   
                    <path d="M3 7h18M3 12h18M3 17h18M3 7v10M9 7v10M15 7v10M21 7v10"/>
                </svg>
                <span>Data Tamu</span>
            </a>

            <a href="#grafik"
            class="nav-link flex items-center gap-3 px-4 py-2 rounded-lg transition hover:bg-indigo-600">
                <svg class="w-5 h-5" 
                    fill="none" stroke="currentColor" 
                    stroke-width="2"
                    viewBox="0 0 24 24" 
                    stroke-linecap="round" 
                    stroke-linejoin="round">
                    <path d="M3 3v18h18M9 17V9m4 8V5m4 12v-4"/>
                </svg>
                <span>Grafik</span>
            </a>

        </nav>    
    </aside>


    <!-- MAIN -->
    <main class="flex-1 overflow-y-auto scroll-smooth">

        <!-- 🔹 TOPBAR -->
        <div class="h-16 flex justify-end items-center bg-white px-6 border-b">

            <div class="relative">
                <!-- PROFILE BUTTON -->
                <button id="profileBtn" class="flex items-center space-x-2 focus:outline-none">
                    <img src="https://i.pravatar.cc/40"
                         class="w-10 h-10 rounded-full border">
                    <span class="text-gray-700 font-medium">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </span>
                </button>

                <!-- DROPDOWN -->
                <div id="dropdownMenu"
                     class="hidden absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg border">

                    <a href="#"
                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                       Profile
                    </a>

                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                            Logout
                        </button>
                    </form>

                </div>
            </div>

        </div>


        <!-- CONTENT -->
        <div class="p-8">

            <!-- DASHBOARD -->
            <section id="dashboard" class="scroll-mt-8 mb-12">

                <header class="mb-8">
                    <h1 class="text-4xl font-bold text-gray-800">
                        Dashboard
                    </h1>
                    <h2 class="text-gray-500 text-sm">
                        Ringkasan data tamu Command Center
                    </h2>
                </header>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                    <div class="bg-indigo-600 text-white rounded-2xl p-6 shadow">
                        <h2 class="text-2xl font-bold">Total</h2>
                        <h2 class="text-3xl font-bold mt-2">{{ $total }}</h2>
                    </div>

                    <div class="bg-indigo-600 text-white rounded-2xl p-6 shadow">
                        <h2 class="text-2xl font-bold">Hari Ini</h2>
                        <h2 class="text-3xl font-bold mt-2">{{ $today }}</h2>
                    </div>

                    <div class="bg-white text-gray-600 rounded-2xl p-6 shadow">
                        <h2 class="text-lg font-medium">Sekretariat</h2>
                        <h2 class="text-3xl font-bold text-green-600 mt-2">{{ $divisiA }}</h2>
                    </div>

                    <div class="bg-white text-gray-600 rounded-2xl p-6 shadow">
                        <h2 class="text-lg font-medium">APTIKA</h2>
                        <h2 class="text-3xl font-bold text-purple-600 mt-2">{{ $divisiB }}</h2>
                    </div>

                    <div class="bg-white text-gray-600 rounded-2xl p-6 shadow">
                        <h2 class="text-lg font-medium">IKP</h2>
                        <h2 class="text-3xl font-bold text-orange-600 mt-2">{{ $divisiC }}</h2>
                    </div>
                </div>

            </section>

            <!-- DATA TAMU -->
            <section id="data-tamu" class="scroll-mt-8">

                <div class="bg-white rounded-2xl shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-700 mb-4">
                        Tabel Data Tamu Terbaru
                    </h2>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 text-gray-600">
                                <tr>
                                    <th class="px-4 py-3 text-left">Nama</th>
                                    <th class="px-4 py-3 text-left">Institusi</th>
                                    <th class="px-4 py-3 text-left">Divisi</th>
                                    <th class="px-4 py-3 text-left">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse ($tamus as $tamu)
                                    <tr>
                                        <td class="px-4 py-3">{{ $tamu->nama }}</td>
                                        <td class="px-4 py-3">{{ $tamu->institusi }}</td>
                                        <td class="px-4 py-3">{{ $tamu->divisi }}</td>
                                        <td class="px-4 py-3">
                                            {{ \Carbon\Carbon::parse($tamu->tanggal)->format('d-m-Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-gray-500">
                                            Belum ada data
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- GRAFIK -->
            <section id="grafik" class="mt-12">

                <div class="bg-white rounded-2xl shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-700 mb-4">
                        Grafik Data Tamu
                    </h2>

                    <canvas id="chartTamu" class="w-full h-64"></canvas>
                </div>
            </section>

        </div>

        <footer class="bg-white border-t mt-10">
            <div class="text-center text-sm text-gray-500 py-4">
                © {{ date('Y') }} Guestbook Command Center Bandung Barat — All rights reserved
            </div>
        </footer>
    </main>

</div>

<!-- CDN Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- JAVASCRIPT -->
<script>
    const links = document.querySelectorAll('.nav-link');

    links.forEach(link => {
        link.addEventListener('click', () => {
            links.forEach(l => {
                l.classList.remove('bg-indigo-600', 'font-semibold');
            });

            link.classList.add('bg-indigo-600', 'font-semibold');
        });
    });

    // 🔹 DROPDOWN PROFILE
    const profileBtn = document.getElementById('profileBtn');
    const dropdownMenu = document.getElementById('dropdownMenu');

    profileBtn.addEventListener('click', () => {
        dropdownMenu.classList.toggle('hidden');
    });

    window.addEventListener('click', function(e) {
        if (!profileBtn.contains(e.target)) {
            dropdownMenu.classList.add('hidden');
        }
    });

    // 🔹 GRAFIK TAMU
    document.addEventListener('DOMContentLoaded', function () {
        const dataGrafik = @json($grafik);

        const mapping = {
            "Divisi A": "SEKRETARIAT",
            "Divisi B": "APTIKA",
            "Divisi C": "IKP"
        };

        const urutan = ["Sekretariat", "APTIKA", "IKP"];

        const labels = urutan;
        const data = urutan.map(d => dataGrafik[d] || 0);

        const ctx = document.getElementById('chartTamu');

        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Tamu per Divisi',
                        data: data,
                        backgroundColor: [
                            'rgba(34, 197, 94, 0.7)', // Sekretariat
                            'rgba(168, 85, 247, 0.7)',  // Aptika
                            'rgba(245, 158, 11, 0.7)'  // IKP
                        ],
                        borderColor: [
                            '#22C55E',
                            '#9333EA',
                            '#F59E0B'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    });
</script>

</body>
</html>