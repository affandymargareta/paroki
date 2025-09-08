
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