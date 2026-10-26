<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>{{ $title ?? 'Bugkos Portal' }}</title>

    <!-- Fonts: Outfit (Headings) & Plus Jakarta Sans (Body) -->
    @vite(['resources/css/app.css'])
    <!-- Optional: Add this configuration script to enable custom colors if needed -->
        <script>
          tailwind.config = {
            theme: {
              extend: {
                colors: {
                  bugkosOrange: '#F89622',
                  bugkosTeal: '#28C4B5',
                }
              }
            }
          }
        </script>
</head>
<body class="font-sans antialiased bg-slate-100 text-slate-900 selection:bg-[#28C4B5] selection:text-white">

    <div class="relative min-h-screen overflow-hidden">
        <!-- Global Fluid Mesh Background for Guest Pages -->
        <div class="absolute inset-0 z-0 pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-[#28C4B5]/20 rounded-full mix-blend-multiply filter blur-[100px] animate-blob"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-[#F89622]/15 rounded-full mix-blend-multiply filter blur-[120px] animate-blob" style="animation-delay: 2s;"></div>

            <svg class="absolute inset-0 w-full h-full text-slate-900/[0.02]" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="grid-bg" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M0 40 L40 40 L40 0" stroke="currentColor" stroke-width="0.5" fill="none"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid-bg)" />
            </svg>
        </div>

        <!-- Livewire Component Injected Here -->
        <main class="relative z-10">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
