<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Admin Register</title>

    <!-- Fonts & Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" />

    <style>
        .background-radial-gradient {
            background-color: hsl(218, 41%, 15%);
            background-image:
                radial-gradient(650px circle at 0% 0%,
                    hsl(218, 41%, 35%) 15%,
                    hsl(218, 41%, 30%) 35%,
                    hsl(218, 41%, 20%) 75%,
                    hsl(218, 41%, 19%) 80%,
                    transparent 100%),
                radial-gradient(1250px circle at 100% 100%,
                    hsl(218, 41%, 45%) 15%,
                    hsl(218, 41%, 30%) 35%,
                    hsl(218, 41%, 20%) 75%,
                    hsl(218, 41%, 19%) 80%,
                    transparent 100%);
        }

        #radius-shape-1 {
            height: 220px;
            width: 220px;
            top: -60px;
            left: -130px;
            background: radial-gradient(#44006b, #ad1fff);
            overflow: hidden;
        }

        #radius-shape-2 {
            border-radius: 38% 62% 63% 37% / 70% 33% 67% 30%;
            bottom: -60px;
            right: -110px;
            width: 300px;
            height: 300px;
            background: radial-gradient(#44006b, #ad1fff);
            overflow: hidden;
        }

        .bg-glass {
            background-color: #fff !important;
            backdrop-filter: saturate(200%) blur(25px);
        }
        .logo-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            /* margin-bottom: 20px; */
            /* margin-left: 60px; */
            gap: 10px; /* jarak antar gambar */
        }

        .logo-wrapper img {
            max-width: 100px; /* ukuran lebih kecil */
            height: auto;
        }
    </style>
</head>

<body>
    <section class="background-radial-gradient overflow-hidden">
        <div class="container px-4 py-5 px-md-5 text-center text-lg-start my-5">
            <div class="row gx-lg-5 align-items-center mb-5">

                <!-- Left content -->
                <div class="col-lg-6 mb-5 mb-lg-0" style="z-index: 10">
                    <h4 class="my-5 display-5 fw-bold ls-tight" style="color: hsl(218, 81%, 95%)">
                        Thank You For Using Paroki Tebet For Your Business <br />
                        <span style="color: hsl(218, 81%, 75%)"> Have A Pleasant Journey</span>
                    </h4>
                    <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">
                        Pain itself, sit amet, is something sought after by those who know true dedication.
                        Great moments of suffering bring nothing—no gain, no relief—only burdens.
                        Almost from within, pain reflects back unless shaped by purpose.
                    </p>
                </div>

                <!-- Register form -->
                <div class="col-lg-6 mb-5 mb-lg-0 position-relative">
                    <div id="radius-shape-1" class="position-absolute rounded-circle shadow-5-strong"></div>
                    <div id="radius-shape-2" class="position-absolute shadow-5-strong"></div>

                    <div class="card bg-glass">
                        <div class="card-body px-4 py-5 px-md-5">
                            <div class="text-center mb-4">
                                 <div class="logo-wrapper">
                                    <img src="{{ asset('images/gembala.png') }}" alt="Logo Gembala" class="img-fluid">
                                    <img src="{{ asset('images/paroki.png') }}" alt="Logo Paroki" class="img-fluid">
                                </div>
                            </div>

                            <form method="POST" action="{{ route('admin.register') }}">
                                @csrf

                                <!-- Name -->
                                <div class="form-outline mb-3">
                                    <label class="form-label text-dark">Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                        style="border: 2px solid #673AB7;" required>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="form-outline mb-3">
                                    <label class="form-label text-dark">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                        style="border: 2px solid #673AB7;" required>
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Phone -->

                                <!-- Password -->
                                <div class="form-outline mb-3">
                                    <label class="form-label text-dark">Password</label>
                                    <input type="password" name="password" class="form-control"
                                        style="border: 2px solid #673AB7;" required autocomplete="new-password">
                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div class="form-outline mb-4">
                                    <label class="form-label text-dark">Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="form-control"
                                        style="border: 2px solid #673AB7;" required autocomplete="new-password">
                                </div>

                                <!-- Remember & Login link -->
                                <div class="row mb-4">
                                    <div class="col d-flex justify-content-start">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="remember" checked>
                                            <label class="form-check-label text-dark" for="remember"> Remember me </label>
                                        </div>
                                    </div>
                                    <div class="col text-end">
                                        <a href="{{ route('admin.login') }}" style="color: #000;">Already registered?</a>
                                    </div>
                                </div>

                                <!-- Submit button -->
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn" style="background-color: #6747c7; color: #fff;">
                                        Register
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div> <!-- End form -->
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
</body>

</html>
