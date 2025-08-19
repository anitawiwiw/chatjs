<?php
use App\Http\Controllers\CovidChartController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/charts/covid', function () {
    // Aquí puedes pasar tus datos a la vista
    $etiquetas = ['2023-01-01', '2023-01-02', '2023-01-03', '2023-01-04', '2023-01-05', '2023-01-06'];
    $valores = [20, 35, 60, 85, 120, 150];
    $diarios = [20, 15, 25, 25, 35, 30];

    return view('charts.covid', compact('etiquetas', 'valores', 'diarios'));
});