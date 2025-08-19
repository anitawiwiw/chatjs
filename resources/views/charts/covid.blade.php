<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard COVID-19 (2020)</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.3.0/papaparse.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 p-4 md:p-8">
    <div class="container mx-auto max-w-4xl">

        <div class="bg-white rounded-lg shadow-xl p-6 md:p-8 text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                grafico de Casos de COVID-19 (2020)
            </h1>
            <p class="text-md md:text-lg text-gray-600 leading-relaxed max-w-3xl mx-auto">
                Este grafico visualiza los casos confirmados de COVID-19 en el mundo durante el año 2020, utilizando datos fiables del repositorio oficial de la Universidad Johns Hopkins.
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-xl p-6">
            <h2 id="mainChartTitle" class="text-xl md:text-2xl font-bold text-gray-800 mb-4 text-center">
                Cargando datos globales de COVID-19...
            </h2>
            <div class="relative h-96">
                <canvas id="mainChart"></canvas>
                <div id="mainLoader" class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center rounded-lg">
                    <div class="animate-spin rounded-full h-12 w-12 border-4 border-t-4 border-blue-500"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // URL del archivo CSV en el repositorio de GitHub para el año 2020
        const CSV_URL = 'https://raw.githubusercontent.com/CSSEGISandData/COVID-19/master/csse_covid_19_data/csse_covid_19_time_series/time_series_covid19_confirmed_global.csv';

        // Función para calcular los casos diarios a partir de los datos acumulados
        function calculateDailyCases(data) {
            const dailyCases = [];
            let previous = 0;
            for (const date in data) {
                const total = data[date];
                const daily = total - previous;
                dailyCases.push(daily >= 0 ? daily : 0); // Asegura que no haya valores negativos
                previous = total;
            }
            return dailyCases;
        }

        // Gráfico Principal
        let mainChart;
        async function fetchAndRenderMainChart() {
            const mainLoader = document.getElementById('mainLoader');
            const mainChartTitle = document.getElementById('mainChartTitle');
            mainLoader.classList.remove('hidden');

            try {
                // Descarga y procesa el archivo CSV usando PapaParse
                const response = await new Promise((resolve, reject) => {
                    Papa.parse(CSV_URL, {
                        download: true,
                        header: true,
                        skipEmptyLines: true,
                        complete: resolve,
                        error: reject
                    });
                });

                if (response.errors.length > 0) {
                    console.error("Error al procesar el CSV:", response.errors);
                    mainChartTitle.textContent = "Error al cargar los datos.";
                    return;
                }

                // Agrega los datos de todos los países
                const globalData = {};
                const firstRow = response.data[0];
                const dates = Object.keys(firstRow).filter(key => key.includes('/20'));

                dates.forEach(date => {
                    globalData[date] = 0;
                });

                response.data.forEach(row => {
                    dates.forEach(date => {
                        const cases = parseInt(row[date] || '0', 10);
                        globalData[date] += cases;
                    });
                });
                
                // Filtra los datos para que solo muestren el año 2020
                const filteredData = {};
                for (const date in globalData) {
                    const parts = date.split('/');
                    if (parts.length === 3 && parts[2] === '20') {
                        filteredData[date] = globalData[date];
                    }
                }

                const finalDates = Object.keys(filteredData);
                const casesData = Object.values(filteredData);
                const dailyCasesData = calculateDailyCases(filteredData);

                if (mainChart) {
                    mainChart.destroy();
                }

                const ctx = document.getElementById('mainChart').getContext('2d');
                mainChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: finalDates,
                        datasets: [
                            {
                                label: 'Casos diarios',
                                data: dailyCasesData,
                                type: 'bar',
                                backgroundColor: 'rgba(255, 99, 132, 0.5)',
                                yAxisID: 'y1'
                            },
                            {
                                label: 'Casos acumulados',
                                data: casesData,
                                type: 'line',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                                yAxisID: 'y',
                                tension: 0.4,
                                pointRadius: 0
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, position: 'left' },
                            y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } }
                        },
                        plugins: {
                            tooltip: { mode: 'index', intersect: false }
                        }
                    }
                });

                mainChartTitle.textContent = "Casos de COVID-19 en el mundo (2020)";

            } catch (error) {
                console.error("Error al obtener datos:", error);
                mainChartTitle.textContent = `Error al cargar los datos.`;
            } finally {
                mainLoader.classList.add('hidden');
            }
        }
        
        // Llama a la función al cargar la página
        window.onload = function() {
            fetchAndRenderMainChart();
        };

    </script>
</body>
</html>
