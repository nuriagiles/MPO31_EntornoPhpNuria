<?php
    require_once 'config.php'; 
    
    if (!isset($_SESSION['user_id'])) {
        header('Location: auth.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Footmarts - Tienda</title>
        <style>
            :root {
            --bg-main: #121212;
            --bg-card: #241914;
            --bg-card-hover: #2e201a;
            --bg-nav: #24262b;
            --accent-orange: #ff6600;
            --text-white: #ffffff;
            --text-muted: #9e9e9e;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            }

            body {
                background-color: var(--bg-main);
                color: var(--text-white);
                min-height: 100vh;
            }

            .app-wrapper {
                width: 100%;
                padding-bottom: 85px;
            }

            /* ================= HEADER Y BUSCADOR (MÓVIL FIRST) ================= */
            .header {
                padding: 20px 20px 0 20px;
                width: 100%;
            }

            .header-inner {
                max-width: 1200px;
                margin: 0 auto;
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                align-items: center;
                gap: 16px;
            }

            .logo {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-decoration: none;
                order: 1;
                flex-shrink: 0;
            }

            .logo-icon {
                width: 36px;
                height: 24px;
            }

            .logo-text {
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 1px;
                color: #d1d1d1;
            }

            .cart-btn {
                background: none;
                border: none;
                color: var(--text-white);
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 36px;
                height: 36px;
                order: 2;
                flex-shrink: 0;
                transition: color 0.2s;
            }

            .cart-btn svg {
                width: 24px;
                height: 24px;
            }

            .cart-btn:hover {
                color: var(--accent-orange);
            }

            .search-box {
                background-color: #ffffff;
                border-radius: 10px;
                display: flex;
                align-items: center;
                padding: 12px 15px;
                gap: 10px;
                width: 100%;
                order: 3;
            }

            .search-icon {
                width: 18px;
                height: 18px;
                color: #9e9e9e;
                flex-shrink: 0;
            }

            .search-box input {
                border: none;
                outline: none;
                width: 100%;
                font-size: 14px;
                color: #333;
                background: transparent;
            }

            .search-box input::placeholder {
                color: #a8a8a8;
            }

            .desktop-nav {
                display: none;
            }

            /* ================= CONTENIDO PRINCIPAL ================= */
            .main-content {
                max-width: 1200px;
                margin: 0 auto;
                padding: 24px 20px 0 20px;
            }

            .section-title {
                color: var(--accent-orange);
                font-size: 22px;
                font-weight: 700;
                margin-bottom: 4px;
            }

            .section-subtitle {
                color: #cccccc;
                font-size: 13px;
                margin-bottom: 18px;
            }

            .banner-card {
                background: linear-gradient(135deg, #3a3431 0%, #262220 100%);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 22px;
                padding: 25px 22px;
                min-height: 180px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 28px;
            }

            .banner-info h2 {
                font-size: 18px;
                font-weight: 700;
                margin-bottom: 6px;
            }

            .banner-info p {
                font-size: 12px;
                color: var(--text-muted);
                margin-bottom: 22px;
            }

            .banner-price {
                font-size: 22px;
                font-weight: 700;
                color: var(--text-white);
            }

            .banner-image {
                width: 50%;
                display: flex;
                justify-content: center;
            }

            .banner-image img {
                max-width: 100%;
                max-height: 220px;
                object-fit: contain;
                transform: rotate(-15deg);
            }

            /* ================= CATEGORÍAS ================= */
            .categories-nav {
                display: flex;
                gap: 28px;
                margin-bottom: 22px;
                overflow-x: auto;
            }

            .category-tab {
                display: flex;
                flex-direction: column;
                cursor: pointer;
                flex-shrink: 0;
            }

            .cat-name {
                font-size: 20px;
                font-weight: 700;
                color: var(--text-muted);
                margin-bottom: 4px;
                transition: color 0.2s;
            }

            .cat-count {
                font-size: 11px;
                color: var(--text-muted);
            }

            .category-tab.active .cat-name,
            .category-tab:hover .cat-name {
                color: var(--accent-orange);
            }

            .category-tab.active .cat-count {
                color: #cccccc;
            }

            /* ================= CUADRÍCULA CATÁLOGO ================= */
            .catalog-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }

            .product-card {
                background-color: var(--bg-card);
                border-radius: 20px;
                padding: 16px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                min-height: 205px;
                transition: transform 0.2s ease, background-color 0.2s ease;
            }

            .product-card:hover {
                background-color: var(--bg-card-hover);
                transform: translateY(-4px);
            }

            .card-top {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .rating {
                display: flex;
                align-items: center;
                gap: 4px;
                font-size: 12px;
                color: #e0e0e0;
            }

            .rating svg {
                width: 14px;
                height: 14px;
                color: #ffffff;
            }

            .bookmark-btn {
                background: none;
                border: none;
                color: var(--accent-orange);
                cursor: pointer;
                width: 16px;
                height: 16px;
            }

            .product-image {
                height: 100px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 12px 0;
            }

            .product-image img {
                max-width: 90%;
                max-height: 100%;
                object-fit: contain;
            }

            .product-title {
                font-size: 13px;
                font-weight: 600;
                color: var(--text-white);
                margin-bottom: 6px;
            }

            .product-price {
                font-size: 16px;
                font-weight: 700;
                color: var(--accent-orange);
            }

            /* ================= NAVEGACIÓN INFERIOR (MÓVIL) ================= */
            .bottom-nav {
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                background-color: var(--bg-nav);
                display: flex;
                justify-content: space-around;
                align-items: center;
                padding: 16px 0;
                border-top-left-radius: 14px;
                border-top-right-radius: 14px;
                z-index: 100;
            }

            .nav-item {
                color: #8c919e;
                width: 22px;
                height: 22px;
                transition: color 0.2s;
            }

            .nav-item.active,
            .nav-item:hover {
                color: var(--accent-orange);
            }

            /* ================= ADAPTACIÓN PC (768px en adelante) ================= */
            @media (min-width: 768px) {
                .app-wrapper {
                    padding-bottom: 40px;
                }

                .header {
                    padding: 18px 32px;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                }

                .header-inner {
                    flex-wrap: nowrap;
                    justify-content: space-between;
                    gap: 32px;
                }

                .search-box {
                    order: 2;
                    flex: 1;
                    max-width: 550px;
                    padding: 10px 16px;
                }

                .header-actions {
                    display: flex;
                    align-items: center;
                    gap: 28px;
                    order: 3;
                }

                .desktop-nav {
                    display: flex;
                    align-items: center;
                    gap: 28px;
                    order: 3;
                }

                .desktop-nav a {
                    color: var(--text-muted);
                    text-decoration: none;
                    font-size: 15px;
                    font-weight: 500;
                    transition: color 0.2s;
                }

                .desktop-nav a.active,
                .desktop-nav a:hover {
                    color: var(--accent-orange);
                }

                .cart-btn {
                    order: 4;
                }

                .bottom-nav {
                    display: none;
                }

                .main-content {
                    padding: 36px 32px;
                }

                .section-title {
                    font-size: 30px;
                }

                .section-subtitle {
                    font-size: 15px;
                }

                .banner-card {
                padding: 40px 48px;
                min-height: 250px;
                }
                .banner-info h2 {
                font-size: 28px;
                }
                .banner-info p {
                font-size: 15px;
                }
                .banner-price {
                font-size: 30px;
                }
                .catalog-grid {
                grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
                gap: 24px;
                }
                .product-card {
                padding: 20px;
                min-height: 250px;
                }
                .product-image {
                height: 135px;
                }
                .product-title {
                font-size: 15px;
                }
                .product-price {
                font-size: 18px;
                }
            }
        </style>

    </head>
    <body>
        <div class="app-wrapper">
            <!-- Encabezado (En PC integra logo, buscador, menú y carrito) -->
            <header class="header">
                <div class="header-inner">
                    <a href="#" class="logo">
                        <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="#ff6600" stroke-width="2">
                            <path d="M3 16h18v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2zM4 16l3-7 4 3 5-5 5 9"></path>
                        </svg>
                        <span class="logo-text">FOOTMARTS</span>
                    </a>

                    <!-- Buscador -->
                    <div class="search-box">
                        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input type="text" placeholder="Search for a brand">
                    </div>

                    <!-- Enlaces visibles solo en PC -->
                    <nav class="desktop-nav">
                        <a href="#" class="active">Inicio</a>
                        <a href="#">Favoritos</a>
                        <a href="#">Perfil</a>
                    </nav>

                    <button class="cart-btn" aria-label="Carrito">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                    </button>
                </div>
            </header>

            <!-- Contenido Principal -->
            <main class="main-content">
                <!-- Sección Banner Destacado -->
                <section class="featured-section">
                    <h1 class="section-title">New Collection</h1>
                    <p class="section-subtitle">Explore the new collection of sneakers</p>

                    <div class="banner-card">
                        <div class="banner-info">
                            <h2><!-- Título destacado PHP --></h2>
                            <p><!-- Subtítulo PHP --></p>
                            <span class="banner-price"><!-- Precio PHP --></span>
                        </div>
                        <div class="banner-image">
                            <!-- <img src="ruta-imagen.png" alt=""> -->
                        </div>
                    </div>
                </section>

                <!-- Pestañas de Categorías -->
                <nav class="categories-nav">
                    <div class="category-tab active">
                        <span class="cat-name">Shoes</span>
                        <span class="cat-count"><!-- Ej: 305 item --></span>
                    </div>
                    <div class="category-tab">
                        <span class="cat-name">Tops</span>
                        <span class="cat-count"><!-- Ej: 241 item --></span>
                    </div>
                    <div class="category-tab">
                        <span class="cat-name">Pants</span>
                        <span class="cat-count"><!-- Ej: 130 item --></span>
                    </div>
                </nav>

                <!-- Cuadrícula del Catálogo (Lista para bucle PHP) -->
                <section class="catalog-grid">
                    
                    <!-- PLANTILLA DE TARJETA VACÍA PARA REPLICAR CON PHP -->
                    <!--
                    <article class="product-card">
                        <div class="card-top">
                            <div class="rating">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                </svg>
                                <span></span>
                            </div>
                            <button class="bookmark-btn" aria-label="Guardar">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="product-image">
                            <img src="" alt="">
                        </div>
                        <div class="product-details">
                            <h3 class="product-title"></h3>
                            <p class="product-price"></p>
                        </div>
                    </article>
                    -->

                </section>
            </main>

            <!-- Barra de Navegación Inferior (Solo visible en Móvil/Tablet) -->
            <nav class="bottom-nav">
                <a href="#" class="nav-item active" aria-label="Inicio">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    </svg>
                </a>
                <a href="#" class="nav-item" aria-label="Buscar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </a>
                <a href="#" class="nav-item" aria-label="Favoritos">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                </a>
                <a href="#" class="nav-item" aria-label="Perfil">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </a>
            </nav>
        </div>

    </body>
</html>
