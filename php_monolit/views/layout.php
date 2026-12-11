<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Administra tu catálogo de productos.">
    <title>Gestión de productos</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/styles/styles.css">
    <script src="/scripts/app.js" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="container header-content">
            <a class="brand" href="/products">Gestión de productos</a>
            <nav aria-label="Navegación principal">
                <a href="/products">Productos</a>
                <a class="button button-small" href="/products/create">Nuevo producto</a>
            </nav>
        </div>
    </header>
    <main class="container">
        <?= $content ?>
    </main>
    <footer class="site-footer">
        <div class="container">
            <p>Catálogo de productos</p>
        </div>
    </footer>
</body>
</html>
