<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>We’ll Be Back Soon</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>

<body class="bg-gray-900 text-white">
    @php
        $data = getOptionWithJsonDecode('maintenance_mode');
    @endphp
    <div class="min-h-screen flex flex-col items-center justify-center text-center px-4"
        style="background: url('{{ data_get($data, 'image', '/assets/maintenance.png') }}') no-repeat center center / cover;">
        <h1 class="text-5xl font-bold mb-4">We’ll Be Back Soon!</h1>
        <p class="text-lg mb-6">
            {{ data_get($data, 'description', 'Our site is currently undergoing maintenance. Please check back later!') }}
        </p>
        @if (data_get($data, 'countdown', false))
            <div id="countdown" class="text-2xl font-semibold"></div>
            <script>
                const countDownDate = new Date("{{ data_get($data, 'countdown', now()->addMinutes(30)) }}").getTime();
                const x = setInterval(function() {
                    const now = new Date().getTime();
                    const distance = countDownDate - now;
                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                    document.getElementById("countdown").innerHTML = days + "d " + hours + "h " + minutes + "m " + seconds +
                        "s ";
                    if (distance < 0) {
                        clearInterval(x);
                        document.getElementById("countdown").innerHTML = "We're back!";
                    }
                }, 1000);
            </script>
        @endif
    </div>
</body>

</html>
