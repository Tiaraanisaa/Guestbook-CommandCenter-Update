<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tamu</title>
    @vite('resources/css/app.css')
</head>

<body
    class="relative min-h-screen flex justify-center py-12 bg-cover bg-center"
    style="background-image: url('/images/bg.jpg')"
>

    <!-- overlay -->
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-700/60 to-purple-700/60"></div>

    <!-- container -->
    <div class="relative w-full max-w-lg mx-4">

        <!-- card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
                Form Kehadiran Tamu
            </h2>

        @if (session('success'))
            <div id="alertSuccess" class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow">
                {{ session('success') }}
            </div>
        @endif

            <form action="/tamu" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Nama <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="nama" 
                        required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        placeholder="Nama lengkap"
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Email
                    </label>
                    <input 
                        type="email" 
                        name="email"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        placeholder="alamatemail@gmail.com"
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Nomor HP
                    </label>
                    <input 
                        type="text" 
                        name="no_hp"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        placeholder="08xxxxxxxxxx"
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Asal Institusi <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="institusi" 
                        required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        placeholder="Tulis asal institusi / organisasi"
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Divisi yang Dituju <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="divisi" 
                        required
                        class="w-full px-4 py-2 border rounded-lg bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    >
                        <option value="">-- Pilih Divisi --</option>
                        <option value="Sekretariat">Sekretariat</option>
                        <option value="APTIKA">APTIKA</option>
                        <option value="IKP">IKP</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Pejabat yang Ingin Ditemui <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="pejabat" 
                        required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        placeholder="Nama pejabat"
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Keperluan <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        name="keperluan" 
                        rows="3" 
                        required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        placeholder="Jelaskan keperluan anda"
                    ></textarea>
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 text-white py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
                    Simpan
                </button>

            </form>
        </div><br>

        <!-- footer -->
        <footer>
            <div class="text-center text-sm text-white py-4">
                © {{ date('Y') }} Guestbook Command Center Bandung Barat — All rights reserved
            </div>
        </footer>

    </div>

<script>
    setTimeout(() => {
        const alert = document.getElementById('alertSuccess');
        if(alert) alert.style.display = 'none';
    }, 3000);
</script>

</body>
</html>
