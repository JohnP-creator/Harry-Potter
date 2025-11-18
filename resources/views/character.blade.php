@extends('layouts.app')

@section('title', $character['name'])

@section('styles')
<style>
  .character-detail {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 40px;
    background: rgba(20, 20, 40, 0.95);
    border-radius: 20px;
    padding: 40px;
    border: 3px solid #d4af37;
  }

  .character-image {
    text-align: center;
  }

  .character-image img {
    width: 100%;
    max-width: 400px;
    border-radius: 15px;
    border: 4px solid #d4af37;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
  }

  .character-info-detail h2 {
    color: #d4af37;
    font-size: 3em;
    margin-bottom: 20px;
    border-bottom: 2px solid #d4af37;
    padding-bottom: 10px;
  }

  .info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-top: 30px;
  }

  .info-item {
    background: rgba(50, 50, 70, 0.8);
    padding: 20px;
    border-radius: 10px;
    border-left: 4px solid #d4af37;
  }

  .info-item strong {
    color: #d4af37;
    display: block;
    margin-bottom: 8px;
    font-size: 1.1em;
  }

  .info-item span {
    color: #fff;
    font-size: 1em;
  }

  .wand-info {
    background: linear-gradient(135deg, rgba(139, 69, 19, 0.3), rgba(212, 175, 55, 0.3));
    padding: 25px;
    border-radius: 15px;
    margin-top: 30px;
    border: 2px solid #8B4513;
  }

  .btn-back {
    display: inline-block;
    margin-bottom: 30px;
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

  @media (max-width: 768px) {
    .character-detail {
      grid-template-columns: 1fr;
    }

    .info-grid {
      grid-template-columns: 1fr;
    }
  }
</style>
@endsection

@section('content')
<!-- Botón regresar -->
<a href="{{ route('house', strtolower($character['house'] ?? 'gryffindor')) }}" class="btn-back">
  ⬅ Volver a {{ $character['house'] ?? 'la Casa' }}
</a>

<!-- Detalle del personaje -->
<div class="character-detail">
  <!-- Columna izquierda: Imagen -->
  <div class="character-image">
    @if(!empty($character['image']))
    <img src="{{ $character['image'] }}" alt="{{ $character['name'] }}">
    @else
    <img src="https://via.placeholder.com/400x500?text=Sin+Imagen" alt="Sin imagen">
    @endif
  </div>

  <!-- Columna derecha: Información -->
  <div class="character-info-detail">
    <h2>{{ $character['name'] }}</h2>

    <!-- Grid de información -->
    <div class="info-grid">
      <!-- Casa -->
      <div class="info-item">
        <strong>🏛️ Casa:</strong>
        <span>{{ $character['house'] ?? 'Desconocida' }}</span>
      </div>

      <!-- Fecha de nacimiento -->
      <div class="info-item">
        <strong>📅 Fecha de Nacimiento:</strong>
        <span>{{ $character['dateOfBirth'] ?? 'Desconocida' }}</span>
      </div>

      <!-- Actor -->
      @if(!empty($character['actor']))
      <div class="info-item">
        <strong>🎭 Interpretado por:</strong>
        <span>{{ $character['actor'] }}</span>
      </div>
      @endif

      <!-- Especie -->
      <div class="info-item">
        <strong>🧬 Especie:</strong>
        <span>{{ $character['species'] ?? 'Humano' }}</span>
      </div>

      <!-- Género -->
      <div class="info-item">
        <strong>⚧ Género:</strong>
        <span>{{ $character['gender'] ?? 'No especificado' }}</span>
      </div>

      <!-- Patronus -->
      @if(!empty($character['patronus']))
      <div class="info-item">
        <strong>✨ Patronus:</strong>
        <span>{{ ucfirst($character['patronus']) }}</span>
      </div>
      @endif

      <!-- Ancestro -->
      @if(!empty($character['ancestry']))
      <div class="info-item">
        <strong>🧙 Ancestro:</strong>
        <span>{{ ucfirst($character['ancestry']) }}</span>
      </div>
      @endif

      <!-- Estudiante -->
      <div class="info-item">
        <strong>🎓 Estudiante:</strong>
        <span>{{ $character['hogwartsStudent'] ? 'Sí' : 'No' }}</span>
      </div>

      <!-- Staff -->
      <div class="info-item">
        <strong>👨‍🏫 Personal:</strong>
        <span>{{ $character['hogwartsStaff'] ? 'Sí' : 'No' }}</span>
      </div>

      <!-- Mago -->
      <div class="info-item">
        <strong>🪄 Mago/Bruja:</strong>
        <span>{{ $character['wizard'] ? 'Sí' : 'No' }}</span>
      </div>

      <!-- Vivo -->
      <div class="info-item">
        <strong>💚 Estado:</strong>
        <span>{{ $character['alive'] ? 'Vivo' : 'Fallecido' }}</span>
      </div>
    </div>

    <!-- Información de la varita -->
    @if(!empty($character['wand']) && (!empty($character['wand']['wood']) || !empty($character['wand']['core'])))
    <div class="wand-info">
      <h3 style="color: #d4af37; margin-bottom: 15px;">🪄 Varita Mágica</h3>
      <p style="color: #fff;">
        <strong>Madera:</strong> {{ $character['wand']['wood'] ?? 'Desconocida' }}<br>
        <strong>Núcleo:</strong> {{ $character['wand']['core'] ?? 'Desconocido' }}<br>
        <strong>Longitud:</strong> {{ $character['wand']['length'] ?? 'Desconocida' }} pulgadas
      </p>
    </div>
    @endif

    <!-- Nombres alternativos -->
    @if(!empty($character['alternate_names']) && count($character['alternate_names']) > 0)
    <div class="info-item" style="grid-column: 1 / -1; margin-top: 20px;">
      <strong>📛 Nombres Alternativos:</strong>
      <span>{{ implode(', ', $character['alternate_names']) }}</span>
    </div>
    @endif
  </div>
</div>
@endsection