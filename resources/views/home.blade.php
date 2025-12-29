<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>AURA - IA Todo en Uno</title>
</head>
<body>
    <h1>Bienvenido a AURA</h1>

    <!-- Formulario para enviar texto -->
    <form method="POST" action="/analyze">
        @csrf
        <label for="text">Introduce el texto:</label><br>
        <textarea name="text" rows="4" cols="50" required></textarea><br><br>
        <button type="submit">Analizar</button>
    </form>

    @isset($result)
        <h2>Resultado del Análisis:</h2>
        <pre>{{ json_encode($result, JSON_PRETTY_PRINT) }}</pre>
    @endisset
</body>
</html>