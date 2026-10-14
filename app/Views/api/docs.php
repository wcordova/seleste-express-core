<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Seleste Express API v1</title>
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5.17.14/swagger-ui.css">
</head>
<body>
<header>
    <h1 style="font-family: sans-serif; margin: 1rem;">Seleste Express — API móvil v1</h1>
</header>
<main id="swagger-ui"></main>
<script src="https://unpkg.com/swagger-ui-dist@5.17.14/swagger-ui-bundle.js"></script>
<script>
window.addEventListener('load', function () {
    window.ui = SwaggerUIBundle({
        url: <?= json_encode($specUrl, JSON_UNESCAPED_SLASHES) ?>,
        dom_id: '#swagger-ui',
        persistAuthorization: true,
        displayRequestDuration: true
    });
});
</script>
</body>
</html>
