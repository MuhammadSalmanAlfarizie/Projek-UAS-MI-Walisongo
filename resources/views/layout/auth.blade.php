<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - MI Walisongo</title>

    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app-dark.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/compiled/css/auth.css') }}">

</head>

<body>

    <script src="{{ asset('assets/static/js/initTheme.js') }}"></script>

    <div id="auth">

        <div class="row h-100">

            <div class="col-lg-5 col-12">

                <div id="auth-left">

                    <div class="auth-logo">

                        <a href="{{ url('/') }}" class="text-decoration-none">

                            <h3>MI Walisongo</h3>

                        </a>

                    </div>

                    @yield('content')

                </div>

            </div>

            <div class="col-lg-7 d-none d-lg-block">

                <div id="auth-right"
                    class="h-100 d-flex align-items-center
                            justify-content-center text-center p-5"
                    style="background: linear-gradient(
                         135deg, #25396f, #435ebe
                     );">

                    <div class="text-white">

                        <i class="bi bi-mortarboard-fill" style="font-size: 100px;"></i>

                        <h1 class="text-white mt-4">
                            MI Walisongo
                        </h1>

                        <h4 class="text-white">
                            Sistem Informasi Akademik
                        </h4>

                        <p class="mt-3">
                            Kemudahan akses informasi akademik
                            dalam satu sistem terintegrasi.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="{{ asset('assets/compiled/js/app.js') }}"></script>

</body>

</html>
