<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu</title>
    @vite('resources/css/app.css')
</head>

<body style="background-image:url('/images/bg.jpg')"
      class="relative min-h-screen flex flex-col
             bg-cover bg-center">

    <!-- overlay -->
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/60 to-purple-600/60"></div>

    <!-- MAIN (card di tengah) -->
    <main class="relative flex-1 flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-2xl
                    p-6 sm:p-8 md:p-10
                    text-center max-w-md w-full mx-4">

            <img src="/images/logo.jpg"
                 class="mx-auto mb-5 w-16 sm:w-20 md:w-24 h-auto"
                 alt="logo KBB">

            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                Buku Tamu Command Center
            </h1>

            <p class="text-sm sm:text-base text-gray-600 mb-8">
                Catat kehadiran Anda disini
            </p>

            <a href="/tamu"
               class="block w-full bg-indigo-600 text-white py-3 sm:py-4
                      rounded-xl font-semibold hover:bg-indigo-900 transition">
                Isi Buku Tamu
            </a>
        </div>
    </main>

    <!-- footer -->
    <footer>
        <div class="text-center text-sm text-white py-4">
            © {{ date('Y') }} Guestbook Command Center Bandung Barat — All rights reserved
        </div>
    </footer>

</body>
</html>
