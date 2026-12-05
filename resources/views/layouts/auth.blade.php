<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Login') | Apex Furniture</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="min-vh-100 d-flex align-items-center justify-content-center py-5"
         style="background: linear-gradient(135deg, #123D2A, #276749);">

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">

                    <div class="text-center text-white mb-4">
                        <h2 class="fw-bold">APEX FURNITURE</h2>
                        <p class="mb-0">Custom Furniture & Commercial Interiors</p>
                    </div>

                    <div class="card shadow-lg border-0">
                        <div class="card-body p-4 p-md-5">

                            @yield('content')

                        </div>
                    </div>

                    <p class="text-center text-white-50 mt-4 small">
                        &copy; {{ date('Y') }} Apex Furniture. All rights reserved.
                    </p>

                </div>
            </div>
        </div>
    </div>
</body>
</html>