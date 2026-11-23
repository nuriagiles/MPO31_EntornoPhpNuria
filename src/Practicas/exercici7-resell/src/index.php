<?php
$productos = [
    [
        'nombre' => 'Adidas Forum low 84',
        'precio' => '290.00',
        'rating' => '4.8',
        'imagen' => 'img/forum-gris.png'
    ],
    [
        'nombre' => 'Adidas Forum low 84',
        'precio' => '290.00',
        'rating' => '4.8',
        'imagen' => 'img/forum-amarillo.png'
    ],
    [
        'nombre' => 'Adidas Forum low 84',
        'precio' => '290.00',
        'rating' => '4.8',
        'imagen' => 'img/forum-gris.png'
    ],
    [
        'nombre' => 'Adidas Forum low 84',
        'precio' => '290.00',
        'rating' => '4.8',
        'imagen' => 'img/forum-amarillo.png'
    ]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOTMARTS - Store</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <div class="app-container">
        <!-- Header Responsivo (Móvil y PC) -->
        <header class="header">
            <div class="logo">
                <i class='bx bx-run logo-icon'></i>
                <span>FOOTMARTS</span>
            </div>

            <!-- Navegación: abajo en móvil, arriba en PC -->
            <nav class="main-nav">
                <a href="#" class="nav-link active">
                    <i class='bx bx-home-alt'></i>
                    <span class="nav-text">Home</span>
                </a>
                <a href="#" class="nav-link mobile-only">
                    <i class='bx bx-search'></i>
                </a>
                <a href="#" class="nav-link">
                    <i class='bx bx-heart'></i>
                    <span class="nav-text">Saved</span>
                </a>
                <a href="#" class="nav-link">
                    <i class='bx bx-user'></i>
                    <span class="nav-text">Profile</span>
                </a>
            </nav>

            <!-- Buscador integrado en header en PC -->
            <div class="search-bar desktop-search">
                <i class='bx bx-search'></i>
                <input type="text" placeholder="Search for a brand">
            </div>

            <button class="cart-btn" aria-label="Carrito">
                <i class='bx bx-shopping-bag'></i>
            </button>
        </header>

        <!-- Buscador exclusivo para móvil -->
        <div class="search-bar mobile-search">
            <i class='bx bx-search'></i>
            <input type="text" placeholder="Search for a brand">
        </div>

        <!-- Sección Hero / Nueva Colección -->
        <section class="hero-section">
            <div class="hero-header">
                <h1 class="hero-title">New Collection</h1>
                <p class="hero-subtitle">Explore the new collection of sneakers</p>
            </div>

            <div class="featured-banner">
                <div class="banner-info">
                    <h2>Adidas Forum low 84</h2>
                    <span class="category-tag">Men's shoes</span>
                    <p class="banner-price">$190.99</p>
                </div>
                <img src="img/forum-mostaza.png" alt="Adidas Forum low 84" class="banner-img">
            </div>
        </section>

        <!-- Pestañas de Categorías -->
        <nav class="categories-nav">
            <div class="cat-item active">
                <h3>Shoes</h3>
                <span>305 item</span>
            </div>
            <div class="cat-item">
                <h3>Tops</h3>
                <span>241 item</span>
            </div>
            <div class="cat-item">
                <h3>Pants</h3>
                <span>130 item</span>
            </div>
        </nav>

        <!-- Cuadrícula Dinámica de Productos (PHP) -->
        <main class="products-grid">
            <?php foreach ($productos as$producto): ?>
                <article class="product-card">
                    <div class="card-top">
                        <span class="rating">
                            <i class='bx bx-star'></i> <?= htmlspecialchars($producto['rating']) ?>
                        </span>
                        <button class="bookmark-btn" aria-label="Guardar">
                            <i class='bx bx-bookmark'></i>
                        </button>
                    </div>
                    
                    <div class="card-img-wrapper">
                        <img src="<?= htmlspecialchars($producto['imagen']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">
                    </div>

                    <div class="card-info">
                        <h4 class="product-title"><?= htmlspecialchars($producto['nombre']) ?></h4>
                        <p class="product-price">$<?= htmlspecialchars($producto['precio']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </main>
    </div>

</body>
</html>