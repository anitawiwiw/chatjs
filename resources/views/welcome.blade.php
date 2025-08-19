<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido | COVID-19 Dashboard</title>
    <!-- Incluye la fuente Inter de Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap">
    <!-- Incluye el CDN de Tailwind CSS para estilos -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4 md:p-8">
    <div class="bg-white rounded-lg shadow-xl p-8 w-full max-w-2xl text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
            Bienvenido a tu Dashboard de COVID-19
        </h1>
        <p class="text-lg text-gray-600 mb-8">
            El COVID-19 es una enfermedad respiratoria infecciosa causada por el virus SARS-CoV-2.

Surgió a finales de 2019 y se propagó rápidamente, convirtiéndose en una pandemia global. Durante los años que cubre la API, la enfermedad afectó gravemente la salud mundial, colapsando sistemas hospitalarios y causando millones de muertes. Social y económicamente, provocó cuarentenas, cierres de negocios y un cambio drástico en la vida diaria, con el auge del teletrabajo y la educación a distancia, marcando un antes y un después en la sociedad.
        </p>
        <p class="text-lg text-gray-600 mb-8">
            A través de un gráfico interactivo, puedes ver la evolución de los casos acumulados y diarios,
            además de generar resúmenes e informes detallados con la ayuda de la inteligencia artificial de Gemini.
        </p>
        <!-- Botón para ir a la gráfica -->
        <a href="/charts/covid" class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-8 rounded-lg shadow-md transition-transform duration-200 active:scale-95 mb-10">
            Ir a la Gráfica ✨
        </a>
        <!-- Sección de créditos -->
        <div class="mt-10 pt-6 border-t border-gray-200">
            <p class="text-sm text-gray-500">
                **Créditos:**
            </p>
            <p class="text-sm text-gray-500">
                Proyecto desarrollado por un usuario talentoso con la ayuda de Gemini.
            </p>
            <p class="text-sm text-gray-500 mt-2">
                Datos obtenidos de la API pública: <a href="https://www.freepublicapis.com/covid-19-data-api" target="_blank" rel="noopener noreferrer" class="text-blue-500 hover:underline">
                    https://covid-api.com
                </a>
            </p>
        </div>

        <!-- Copyright -->
        <div class="mt-6">
            <p class="text-xs text-gray-400">
                © 2024 COVID-19 Dashboard. Todos los derechos reservados.
            </p>
        </div>
    </div>
</body>
</html>
