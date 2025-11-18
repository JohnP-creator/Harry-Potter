<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HarryPotterController extends Controller
{
  // URL base de la API
  private $apiUrl = 'https://hp-api.onrender.com/api';

  /**
   * NIVEL 1: Vista principal con las 4 casas de Hogwarts
   * Esta función muestra la página de inicio
   */
  public function index()
  {
    // Las 4 casas principales de Hogwarts
    $houses = [
      ['name' => 'Gryffindor', 'color' => 'red', 'founder' => 'Godric Gryffindor'],
      ['name' => 'Slytherin', 'color' => 'green', 'founder' => 'Salazar Slytherin'],
      ['name' => 'Hufflepuff', 'color' => 'yellow', 'founder' => 'Helga Hufflepuff'],
      ['name' => 'Ravenclaw', 'color' => 'blue', 'founder' => 'Rowena Ravenclaw'],
    ];

    // Retorna la vista 'index' con las casas
    return view('index', compact('houses'));
  }

  /**
   * NIVEL 2: Vista de una casa específica con sus personajes
   * @param string $house - Nombre de la casa (gryffindor, slytherin, etc.)
   */
  public function house($house)
  {
    // Consumimos la API para obtener personajes de esta casa
    // Endpoint: /api/characters/house/{house}
    $response = Http::get("{$this->apiUrl}/characters/house/{$house}");

    // Convertimos la respuesta JSON a array de PHP
    $characters = $response->json();

    // Filtramos solo personajes con imagen
    $characters = collect($characters)->filter(function ($character) {
      return !empty($character['image']);
    });

    // Retorna la vista 'house' con los personajes y el nombre de la casa
    return view('house', [
      'characters' => $characters,
      'houseName' => ucfirst($house)
    ]);
  }

  /**
   * NIVEL 3: Vista detallada de un personaje específico
   * @param string $id - ID único del personaje
   */
  public function character($id)
  {
    // Primero obtenemos TODOS los personajes de la API
    $response = Http::get("{$this->apiUrl}/characters");
    $allCharacters = $response->json();

    // Buscamos el personaje específico por su ID
    $character = collect($allCharacters)->firstWhere('id', $id);

    // Si no encontramos el personaje, redirigimos al inicio
    if (!$character) {
      return redirect()->route('home')->with('error', 'Personaje no encontrado');
    }

    // Retorna la vista 'character' con todos los datos del personaje
    return view('character', compact('character'));
  }
}
