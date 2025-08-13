    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Project</title>
        @vite(['resources/css/app.css','resources/js/app.js'])
        <link rel="stylesheet" href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" />
        {{-- <style>
            * {
                border: 1px solid red !important
            }
        </style> --}}
    </head>
        <body>
            @yield('content')
            <script src="./node_modules/preline/dist/preline.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>
            <script type="module" src="https://unpkg.com/@material-tailwind/html@latest/scripts/popover.js"></script>
        </body>
    </html>