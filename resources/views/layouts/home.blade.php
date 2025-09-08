<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Paroki Tebet</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  @yield('css')
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #d3d3d3;
      color: black;
    }


    header {
      padding: 10px;
      background-color: #fafafa;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      width: 100%;
    }

    .logo {
      font-size: 24px;
      font-weight: bold;
    }

    nav ul {
      display: flex;
      list-style: none;
    }

    nav ul li {
      margin-right: 20px;
      margin-top:25px;
    }

    nav ul li a {
      color: black;
      text-decoration: none;
      font-size: 16px;
    }

    .auth-buttons button {
      background-color: #0061f2;
      color: white;
      border: none;
      padding: 10px 20px;
      margin-right: 60px;
      cursor: pointer;
    }

    .main {
      padding: 50px 20px;
      width: 90%;
      margin: 0 auto;
      color: black;
    }
    .logo-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        /* margin-bottom: 20px; */
        margin-left: 60px;
        gap: 10px; /* jarak antar gambar */
      }

    .logo-wrapper img {
        max-width: 75px; /* ukuran lebih kecil */
        height: auto;
    }

    .cta-buttons button {
      background-color: #0061f2;
      color: white;
      border: none;
      padding: 15px 30px;
      margin-right: 20px;
      margin-top:25px;
      cursor: pointer;
      font-size: 16px;
    }

    .cta-buttons .learn-btn {
      background-color: transparent;
      border: 1px solid white;
    }

    footer {
      text-align: center;
      padding: 20px;
      background-color: #d3d3d3;
      margin-top: auto; /* This ensures the footer is pushed to the bottom */
    }

    .stat-card {
      /* background-color: #33354e; */
      padding: 20px;
      border-radius: 8px;
      text-align: center;
    }
    
    /* Custom Style for Form */
    .form-group label {
      font-size: 16px;
      color: black;
    }

    .form-control {
      background-color: #33354e;
      border: 1px solid #555;
      color: white;
    }

    .submit-btn {
      background-color: #0061f2;
      color: white;
      border: none;
      padding: 10px 20px;
      cursor: pointer;
    }

  </style>
</head>

<body>
  @include('partials.header1')
  @yield('content')
  @include('partials.footer1')
  @yield('js')
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

