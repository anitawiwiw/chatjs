<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class CovidChartController extends Controller
{
    /**
     * Muestra el resumen global de datos de COVID-19.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            // Consumimos la API para obtener el resumen global
            $response = Http::get('https://covid-api.com/api/reports/total');

            if ($response->failed()) {
                throw new \Exception('Error al acceder a la API');
            }

            $data = $response->json();

            // Pasamos solo los datos relevantes a la vista
            $confirmed = $data['data']['confirmed'];
            $deaths = $data['data']['deaths'];
            $recovered = $data['data']['recovered'];

            // Devolvemos la vista con los datos
            return view('charts.covid', compact('confirmed', 'deaths', 'recovered'));
        } catch (\Exception $e) {
            // Fallback con datos ficticios en caso de error
            return view('charts.covid', [
                'confirmed' => 0,
                'deaths' => 0,
                'recovered' => 0,
            ]);
        }
    }
}
