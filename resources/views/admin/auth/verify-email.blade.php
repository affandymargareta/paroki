<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Email Verification</title>

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" />

    <style>
        .background-radial-gradient {
            background-color: hsl(218, 41%, 15%);
            background-image: radial-gradient(650px circle at 0% 0%,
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
    <!-- Section: Design Block -->
    <section class="background-radial-gradient overflow-hidden">
        <div class="container px-4 py-5 px-md-5 text-center text-lg-start my-5">
            <div class="row gx-lg-5 align-items-center mb-5">
                <div class="col-lg-6 mb-5 mb-lg-0" style="z-index: 10">
                    <h4 class="my-5 display-5 fw-bold ls-tight" style="color: hsl(218, 81%, 95%)">
                        Thank You For Using Paroki Tebet For Your Business <br />
                        <span style="color: hsl(218, 81%, 75%)">Have A Pleasant Journey</span>
                    </h4>
                    <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Temporibus, expedita iusto veniam
                        atque, magni tempora mollitia dolorum consequatur nulla, neque debitis eos reprehenderit.
                    </p>
                </div>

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

                            @if (session('status') == 'verification-link-sent')
                                <div class="alert alert-success">
                                    A new verification link has been sent to the email address you provided during registration.
                                </div>
                            @endif

                            <h5 class="text-center mb-4">
                                Thanks for signing up! Before getting started, could you verify your email address
                                by clicking on the link we just emailed to you?
                                If you didn’t receive the email, we will gladly send you another.
                            </h5>

                            <!-- Resend verification form -->
                            <form method="POST" action="{{ route('admin.verification.send') }}">
                                @csrf
                                <div class="d-grid gap-2 mb-3">
                                    <button type="submit" class="btn" style="background-color: #6747c7; color: #fff;">
                                        Resend Verification Email
                                    </button>
                                </div>
                            </form>

                            <!-- Logout form -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn" style="background-color: #6747c7; color: #fff;">
                                        Log Out
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div> <!-- /col-lg-6 -->
            </div> <!-- /row -->
        </div> <!-- /container -->
    </section>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>
