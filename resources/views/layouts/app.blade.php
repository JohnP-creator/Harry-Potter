<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Harry Potter World')</title>

  <style>
    /* ==========================
           ESTILOS GENERALES 
           ========================== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      /* Fondo con imagen de Hogwarts */
      background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
        url('https://images.unsplash.com/photo-1551269901-5c5e14c25df7?w=1920') center/cover fixed;
      font-family: 'Cinzel', serif;
      color: #f4f4f4;
      min-height: 100vh;
    }

    /* ==========================
           HEADER - NAVEGACIÓN
           ========================== */
    .header {
      background: rgba(10, 10, 30, 0.95);
      padding: 20px 0;
      box-shadow: 0 4px 20px rgba(139, 69, 19, 0.5);
      border-bottom: 3px solid #8B4513;
    }

    .header h1 {
      text-align: center;
      color: #d4af37;
      font-size: 3em;
      text-shadow: 3px 3px 10px rgba(0, 0, 0, 0.8);
      letter-spacing: 3px;
    }

    .nav {
      text-align: center;
      margin-top: 15px;
    }

    .nav a {
      color: #d4af37;
      text-decoration: none;
      margin: 0 20px;
      font-size: 1.2em;
      transition: all 0.3s;
      border-bottom: 2px solid transparent;
    }

    .nav a:hover {
      color: #ffd700;
      border-bottom: 2px solid #ffd700;
    }

    /* ==========================
           CONTENEDOR PRINCIPAL
           ========================== */
    .container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }

    /* ==========================
           FOOTER
           ========================== */
    footer {
      text-align: center;
      padding: 30px;
      background: rgba(10, 10, 30, 0.95);
      color: #d4af37;
      margin-top: 50px;
      border-top: 3px solid #8B4513;
    }

    /* ==========================
           ANIMACIONES MÁGICAS
           ========================== */
    @keyframes float {

      0%,
      100% {
        transform: translateY(0px);
      }

      50% {
        transform: translateY(-10px);
      }
    }

    /* Importar fuente temática */
    @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&display=swap');
  </style>

  <!-- Estilos adicionales específicos de cada página -->
  @yield('styles')
</head>

<body>
  <!-- HEADER CON NAVEGACIÓN -->
  <div class="header">
    <h1> The Wizarding World </h1>
    <div class="nav">
      <a href="{{ route('home') }}">🏰 Inicio</a>
      <a href="{{ route('home') }}">🏛️ Casas</a>
    </div>
  </div>

  <!-- AUDIO DE FONDO (Solo en página principal) -->
  @if(request()->routeIs('home'))
  <audio id="background-music" autoplay loop>
    <source src="{{ asset('audio/harry-potter-theme.mp3') }}" type="audio/mpeg">
  </audio>
  @endif

  <!-- CONTENIDO DINÁMICO DE CADA VISTA -->
  <div class="container">
    @yield('content')
  </div>

  <!-- FOOTER -->
  <footer>
    <p>🪄 Creado con mágia y hp-api | © 2024 Hogwarts School of Witchcraft and Wizardry</p>
  </footer>

  <!-- SCRIPTS ADICIONALES -->
  @yield('scripts')

  <script>
    // Control del volumen del audio de fondo
    document.addEventListener('DOMContentLoaded', function() {
      const music = document.getElementById('background-music');
      if (music) {
        music.volume = 0.3; // Volumen al 30%
      }
    });

    document.addEventListener("DOMContentLoaded", function() {
      const music = document.getElementById("background-music");

      if (!music) return;

      music.volume = 0.3; // volumen

      // 🔥 Reproducir después del primer click
      const enableAudio = () => {
        music.play().then(() => {
          console.log("Autoplay permitido después de interacción.");
        }).catch(err => console.log("Error:", err));

        document.removeEventListener("click", enableAudio);
      };

      document.addEventListener("click", enableAudio);
    });
  </script>
</body>

</html>