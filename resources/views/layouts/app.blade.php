
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body>

<div class="container-fluid">

    <div class="row">

        @include('components.sidebar')

        <main class="col-md-10 ms-sm-auto px-4">

            @include('components.navbar')

            <div class="mt-4">

                @yield('content')

            </div>

            @include('components.footer')

        </main>

    </div>

</div>

</body>

</html>

