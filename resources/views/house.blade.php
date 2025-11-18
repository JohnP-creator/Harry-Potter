@extends('layouts.app')

@section('title', 'Casa ' . $houseName)

@section('styles')
<style>
  .house-header {
    text-align: center;
    margin-bottom: 50px;
    padding: 30px;
    background: rgba(20, 20, 40, 0.9);
    border-radius: 15px;
    border: 3px solid #d4af37;
  }

  .house-header h2 {
    font-size: 3em;
    color: #d4af37;
    margin-bottom: 10px;
  }

  /* Grid de personajes */
  .characters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 30px;
  }

  /* Tarjeta de personaje */
  .character-card {
    background: rgba(30, 30, 50, 0.95);
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s;
    border: 2px solid #d4af37;
    cursor: pointer;
  }

  .character-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(212, 175, 55, 0.5);
  }

  .character-card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
  }

  .character-info {
    padding: 20px;
    text-align: center;
  }

  .character-info h3 {
    color: #d4af37;
    font-size: 1.3em;
    margin-bottom: 10px;
  }

  .character-info p {
    color: #ccc;
    font-size: 0.9em;
    margin: 5px 0;
  }

  .btn-back {
    display: inline-block;
    margin: 20px 0;
    padding: 12px 30px;
    background: #d4af37;
    color: #000;
    text-decoration: none;
    border-radius: 25px;
    font-weight: bold;
    transition: all 0.3s;
  }

  .btn-back:hover {
    background: #ffd700;
    transform: scale(1.05);
  }
</style>
@endsection

@section('content')
<!-- Botón para regresar -->
<a href="{{ route('home') }}" class="btn-back">⬅ Volver a Casas</a>

<!-- Header de la casa -->
<div class="house-header">
  <h2>🏛️ Casa {{ $houseName }}</h2>
  <p style="color: #ccc; font-size: 1.2em;">
    Conoce a los valientes miembros de esta noble casa
  </p>
</div>

<!-- Grid de personajes -->
@if($characters->count() > 0)
<div class="characters-grid">
  @foreach($characters as $character)
  <a href="{{ route('character', $character['id']) }}" style="text-decoration: none;">
    <div class="character-card">
      <!-- Imagen del personaje -->
      <img src="{{ $character['image'] }}"
        alt="{{ $character['name'] }}"
        onerror="this.src='https://via.placeholder.com/200x250?text=No+Image'">

      <!-- Información del personaje -->
      <div class="character-info">
        <h3>{{ $character['name'] }}</h3>

        @if(!empty($character['actor']))
        <p><strong>Actor:</strong> {{ $character['actor'] }}</p>
        @endif

        @if(!empty($character['species']))
        <p><strong>Especie:</strong> {{ $character['species'] }}</p>
        @endif
      </div>
    </div>
  </a>
  @endforeach
</div>
@else
<div style="text-align: center; padding: 50px;">
  <h3 style="color: #d4af37;">No se encontraron personajes con imagen para esta casa</h3>
</div>
@endif
@endsection