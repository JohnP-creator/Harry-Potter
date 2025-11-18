@extends('layouts.app')

@section('title', 'Casas de Hogwarts')

@section('styles')
<style>
  /* Grid para mostrar las 4 casas */
  .houses-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-top: 50px;
  }

  /* Tarjeta de cada casa */
  .house-card {
    background: rgba(20, 20, 40, 0.9);
    border-radius: 15px;
    padding: 30px;
    text-align: center;
    transition: all 0.4s;
    border: 3px solid;
    cursor: pointer;
    animation: float 3s ease-in-out infinite;
  }

  /* Colores específicos de cada casa */
  .house-card.gryffindor {
    border-color: #740001;
  }

  .house-card.slytherin {
    border-color: #1a472a;
  }

  .house-card.hufflepuff {
    border-color: #ecb939;
  }

  .house-card.ravenclaw {
    border-color: #0e1a40;
  }

  /* Efecto hover */
  .house-card:hover {
    transform: scale(1.05) translateY(-10px);
    box-shadow: 0 10px 40px rgba(212, 175, 55, 0.6);
  }

  .house-card h2 {
    font-size: 2.5em;
    margin: 20px 0;
    color: #d4af37;
  }

  .house-card .icon {
    font-size: 5em;
    margin-bottom: 20px;
  }

  .house-card p {
    color: #ccc;
    font-size: 1.1em;
  }

  .house-card .btn {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 30px;
    background: #d4af37;
    color: #000;
    text-decoration: none;
    border-radius: 25px;
    font-weight: bold;
    transition: all 0.3s;
  }

  .house-card .btn:hover {
    background: #ffd700;
    transform: scale(1.1);
  }

  .house-card .icon img {
    width: 200px;
    /* Ajusta el tamaño aquí */
    height: 200px;
    /* Mantén proporción */
    object-fit: contain;
    margin: 0 auto;
    display: block;
    filter: drop-shadow(0 0 8px rgba(255, 255, 255, 0.5));
    transition: transform 0.3s ease, filter 0.3s ease;
  }

  .house-card:hover .icon img {
    transform: scale(1.1);
    filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.9));
  }

  @keyframes float {

    0%,
    100% {
      transform: translateY(0);
    }

    50% {
      transform: translateY(-8px);
    }
  }
</style>
@endsection

@section('content')
<div style="text-align: center; margin-bottom: 40px;">
  <h2 style="font-size: 2.5em; color: #d4af37;">Selecciona tu Casa de Hogwarts</h2>
  <p style="font-size: 1.2em; color: #ccc; margin-top: 10px;">"El Sombrero Seleccionador te aguarda..."</p>
</div>

<!-- GRID DE CASAS -->
<div class="houses-grid">
  @foreach($houses as $index => $house)
  @php
  $icons = [
  'Gryffindor' => asset('images/houses/gryffindor.png'),
  'Slytherin' => asset('images/houses/slytherin.png'),
  'Hufflepuff' => asset('images/houses/hufflepuff.png'),
  'Ravenclaw' => asset('images/houses/ravenclaw.png'),
  ];
  $img = $icons[$house['name']] ?? $icons['Gryffindor'];
  $slug = strtolower($house['name']);
  @endphp

  <div class="house-card {{ $slug }}" style="animation-delay: {{ $index * 0.2 }}s">
    <!-- Icono de la casa (escudo) -->
    <div class="icon">
      <img src="{{ $img }}" alt="{{ $house['name'] }} logo" class="w-20 h-20 object-contain mx-auto">
    </div>

    <!-- Nombre de la casa -->
    <h2>{{ $house['name'] }}</h2>

    <!-- Fundador -->
    <p><strong>Fundador:</strong> {{ $house['founder'] }}</p>

    <!-- Botón ver miembros: ruta 'house' con el slug de la casa -->
    <a href="{{ route('house', $slug) }}" class="btn">Ver Miembros</a>
  </div>
  @endforeach
</div>
@endsection