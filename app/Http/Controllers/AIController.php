<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIController extends Controller
{
    // Muestra la vista principal con el formulario
    public function index()
    {
        return view('home'); // Carga la vista home.blade.php
    }

    // Procesa el análisis del texto ingresado
    public function analyze(Request $request)
    {
        // Realiza la solicitud a la API de EdenAI con el texto del formulario
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('EDENAI_API_KEY'),
        ])->post('https://api.edenai.run/v2/text/sentiment_analysis', [
            'providers' => 'openai,google',  // Proveedores que quieres utilizar
            'text' => $request->input('text'),
            'language' => 'en',  // Cambia según el idioma que elijas
        ]);

        // Recibe la respuesta en formato JSON
        $result = $response->json();

        // Devuelve la vista con los resultados
        return view('result', ['result' => $result]);
    }
}
