<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Paroki Tebet</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Arial', sans-serif;
      /* background-color: #d3d3d3; */
      background-color: #d3d3d3;
      color: black;
      display: flex;
      flex-direction: column;
      height: 100vh; /* Full viewport height */
    }

    header {
      padding: 20px;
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
      margin-top:25px;
    }

    .main {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 50px 0;
      text-align: center;
      flex: 1; /* Make sure content takes remaining space */
    }

    .content h1 {
      font-size: 48px;
      margin-bottom: 20px;
    }

    .content p {
      font-size: 18px;
      margin-bottom: 40px;
    }

    .cta-buttons button {
      background-color: #0061f2;
      color: white;
      border: none;
      padding: 15px 30px;
      margin-right: 20px;
      cursor: pointer;
      font-size: 16px;
    }

    .cta-buttons .learn-btn {
      background-color: transparent;
      border: 1px solid white;
    }

    .stats {
      display: flex;
      justify-content: space-between;
      margin-top: 40px;
      width: 80%;
    }

    .stat-card {
      background-color: #d3d3d3;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
      flex: 1;
      margin-right: 20px;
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

    .stat-card:last-child {
      margin-right: 0;
    }

    .stat-card img {
      max-width: 100px;
      margin-bottom: 20px;
    }


    footer {
      text-align: center;
      padding: 20px;
      background-color: #d3d3d3;
      margin-top: auto; /* This ensures the footer is pushed to the bottom */
    }

    @media (max-width: 768px) {
      .navbar {
        flex-direction: column;
        align-items: center;
      }

      .stats {
        flex-direction: column;
        align-items: center;
      }

      .stat-card {
        margin-bottom: 20px;
        margin-right: 0;
      }

      .cta-buttons {
        flex-direction: column;
      }

      .cta-buttons button {
        margin-bottom: 10px;
      }
      
    }
    .image-container {
        position: relative;
        width: 100%;
        height: 100vh; /* Full screen height */
        overflow: hidden;
    }

    .image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .centered-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        text-align: center;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
    }

    .centered-text h1 {
        font-size: 4rem;
        margin-bottom: 0.5rem;
    }

    .centered-text p {
        font-size: 1.5rem;
    }


  </style>
</head>
<body>
  <header>
    <div class="navbar">
    <a href="{{ route('home') }}">
      <div class="logo-wrapper">
        <img src="{{ asset('images/gembala.png') }}" alt="Logo Gembala" class="img-fluid">
        <img src="{{ asset('images/paroki.png') }}" alt="Logo Paroki" class="img-fluid">
      </div>
    </a>

      <!-- <div class="logo">Paroki Tebet</div> -->
      <nav>
        <ul>
          <li><a href="{{ route('rapat') }}">Ruang Rapat</a></li>
          <li><a href="{{ route('intensi') }}">Intensi Misa</a></li>
          <li><a href="{{ route('prasarana') }}">Sarana Prasarana</a></li>
          <li><a href="{{ route('gema') }}">E - Gema</a></li>
          <li><a href="{{ route('jadwal') }}">Jadwal Pengumuman</a></li>
        </ul>
      </nav>
      <div class="auth-buttons">
        <a href="{{ route('login') }}"><button class="login-btn">Login</button></a>
        <!-- <button class="join-btn">Join Us</button> -->
      </div>
    </div>
  </header>

  <section class="main position-relative text-center">
      <div class="image-container">
          <img src="{{ asset('images/catedral.png') }}" alt="Logo Gembala" class="img-fluid w-100">
          
          <div class="centered-text">
              <h1>Welcome</h1>
              <p>Paroki Tebet</p>
          </div>
      </div>
  </section>



  <!-- <section class="main">
    <div class="content">

      <h1>Welcome</h1>
      <p>Paroki Tebet.</p>
      <img src="{{ asset('images/gembala.png') }}" alt="Logo Gembala" class="img-fluid">

    </div>

    <div class="stats">
      <div class="stat-card">
        <h2><a href="{{ route('rapat') }}">Ruang Rapat</a></h2>
      </div>
      <div class="stat-card">
        <h2><a href="{{ route('intensi') }}">Intensi Misa</a></h2>
      </div>
      <div class="stat-card">
        <h2><a href="{{ route('prasarana') }}">Sarana Prasarana</a></h2>
      </div>
      <div class="stat-card">
        <h2><a href="{{ route('gema') }}">E - Gema</a></h2>
      </div>
    </div>
  </section> -->

  <footer>
    <p>&copy; 2025 Paroki Tebet. All Rights Reserved.
      Desain dilindungi (Design Protection) & paten tertunda (Patent Pending).
      Unauthorized use is strictly prohibited.
    </p>
  </footer>

  <script src="script.js"></script>
  <script>
    document.querySelector('.join-btn').addEventListener('click', function() {
      window.location.href = '/signup';
    });

    document.querySelector('.quote-btn').addEventListener('click', function() {
      window.location.href = '/get-quote';
    });

    document.querySelector('.learn-btn').addEventListener('click', function() {
      window.location.href = '/learn-more';
    });
  </script>
</body>
</html>
