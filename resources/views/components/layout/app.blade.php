<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width" />
    <link rel="icon" type="image/jpg" href="{{Vite::asset('resources/images/logoBN.png')}}" />
    <title>{{ $title ?? 'Page en cours' }} - Marathon Web</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.typekit.net/rbg7xzz.css">
</head>
<body class="h-full flex flex-col bg-gray-100 text-gray-900">
<x-header />
@if(session('success'))
    <div>
        {{session('success')}}
    </div>
@endif
@if (session('errors') && session('errors')->any())
    <div class="alert alert-danger font-bold mt-4 w-2/3 mx-auto form-control rounded-lg p-6 shadow-lg bg-white border border-black text-[#b40b0c]">
        <ul>
            @foreach (session('errors')->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
{{ $slot }}
<x-footer />
</body>
</html>
