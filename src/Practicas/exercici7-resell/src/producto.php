<?php
$catalogo = [
    1 => [
        'nombre' => 'Adidas Forum low 84',
        'categoria' => 'men shoes',
        'subtitulo' => 'Adidas Forum low 84 - 2024',
        'descripcion' => 'Un clásico del baloncesto de los 80 reinventado para el día a día. Parte superior de piel y ante premium con correa ajustable en el tobillo y suela de goma de alta tracción.',
        'rating' => '4.8',
        'precio' => '666.66',
        'imagenes' => [
            'img/forum-mostaza.png',
            'img/forum-gris.png',
            'img/forum-amarillo.png',
            'img/forum-mostaza-lado.png'
        ],
        'tallas' => ['6', '7', '8', '9', '10', '11'],
        'talla_default' => '8',
        'colores' => ['#7A7A7A', '#E85014', '#F4C462']
    ],
    2 => [
        'nombre' => 'Adidas Forum low 84 Grey',
        'categoria' => 'men shoes',
        'subtitulo' => 'Adidas Forum low 84 - Edition',
        'descripcion' => 'Edición especial en tonos neutros con detalles en contraste. Comodidad acolchada y estilo retro atemporal.',
        'rating' => '4.8',
        'precio' => '290.00',
        'imagenes' => [
            'img/forum-gris.png',
            'img/forum-amarillo.png'
        ],
        'tallas' => ['7', '8', '9', '10'],
        'talla_default' => '8',
        'colores' => ['#7A7A7A', '#E85014']
    ]
];

$id = isset($_GET['id']) && isset($catalogo[$_GET['id']]) ? (int)$_GET['id'] : 1;
$producto = $catalogo[$id];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($producto['nombre']) ?> - FOOTMARTS</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/producto.css">
</head>
<body>
    <div class="app-container">
        <!-- Header Responsivo (Mismo de index.php) -->
        <header class="header">
            <a href="index.php" class="logo" style="text-decoration: none; color: inherit;">
                <i class='bx bx-run logo-icon'></i>
                <span>FOOTMARTS</span>
            </a>

            <nav class="main-nav">
                <a href="index.php" class="nav-link">
                    <i class='bx bx-home-alt'></i>
                    <span class="nav-text">Home</span>
                </a>
                <a href="#" class="nav-link active mobile-only">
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

            <!-- Buscador integrado en header para PC -->
            <div class="search-bar desktop-search">
                <i class='bx bx-search'></i>
                <input type="text" placeholder="Search for a brand">
            </div>

            <button class="cart-btn" aria-label="Carrito">
                <i class='bx bx-shopping-bag'></i>
            </button>
        </header>

        <!-- Ruta / Breadcrumb superior -->
        <div class="breadcrumb-nav">
            <a href="index.php" class="back-link"><i class='bx bx-chevron-left'></i> Back</a>
            <span class="breadcrumb-sep">/</span>
            <span class="breadcrumb-current"><?= htmlspecialchars($producto['nombre']) ?></span>
        </div>

        <!-- Ficha de Producto (1 columna en móvil / 2 columnas en PC) -->
        <main class="product-detail-layout">
            
            <!-- Columna Izquierda: Galería -->
            <section class="product-gallery">
                <!-- Miniaturas verticales (Visibles solo en PC) -->
                <div class="desktop-thumbnails">
                    <?php foreach ($producto['imagenes'] as $index =>$img): ?>
                        <button type="button" 
                                class="thumb-btn <?= $index === 0 ? 'active' : '' ?>" 
                                data-img="<?= htmlspecialchars($img) ?>"
                                data-index="<?= $index ?>">
                            <img src="<?= htmlspecialchars($img) ?>" alt="Vista <?= $index + 1 ?>">
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- Visor principal + puntos móviles -->
                <div class="gallery-stage">
                    <div class="main-image-box">
                        <img id="mainProductImg" src="<?= htmlspecialchars($producto['imagenes'][0]) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">
                    </div>

                    <!-- Indicadores de Carrusel (Visibles en móvil) -->
                    <div class="carousel-dots">
                        <?php foreach ($producto['imagenes'] as $index =>$img): ?>
                            <span class="dot <?= $index === 0 ? 'active' : '' ?>" 
                                  data-img="<?= htmlspecialchars($img) ?>"
                                  data-index="<?= $index ?>"></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <!-- Columna Derecha: Especificaciones y Compra -->
            <section class="product-specs">
                <div class="specs-header">
                    <div>
                        <h1 class="detail-title"><?= htmlspecialchars($producto['nombre']) ?></h1>
                        <span class="detail-category"><?= htmlspecialchars($producto['categoria']) ?></span>
                    </div>
                    <div class="detail-actions">
                        <span class="rating">
                            <i class='bx bx-star'></i> <?= htmlspecialchars($producto['rating']) ?>
                        </span>
                        <button class="icon-action" aria-label="Comentarios">
                            <i class='bx bx-message-rounded-dots'></i>
                        </button>
                        <button class="icon-action orange" aria-label="Guardar">
                            <i class='bx bx-bookmark'></i>
                        </button>
                    </div>
                </div>

                <p class="detail-subtitle"><?= htmlspecialchars($producto['subtitulo']) ?></p>
                
                <!-- Descripción extra visible en PC -->
                <p class="detail-description"><?= htmlspecialchars($producto['descripcion']) ?></p>

                <!-- Selector de Tallas -->
                <div class="option-group">
                    <div class="label-row">
                        <label class="option-label">Size :</label>
                        <span class="size-guide">Size Guide</span>
                    </div>
                    <div class="size-grid">
                        <?php foreach ($producto['tallas'] as$talla): ?>
                            <button type="button" 
                                    class="size-btn <?= $talla ===$producto['talla_default'] ? 'active' : '' ?>">
                                <?= htmlspecialchars($talla) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Selector de Colores -->
                <div class="option-group color-row">
                    <label class="option-label">Colors :</label>
                    <div class="color-options">
                        <?php foreach ($producto['colores'] as $index =>$hex): ?>
                            <button type="button" 
                                    class="color-circle <?= $index === 0 ? 'active' : '' ?>" 
                                    style="background-color: <?= htmlspecialchars($hex) ?>;"
                                    aria-label="Color <?= $index + 1 ?>"></button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <hr class="divider">

                <!-- Barra de Precio y Añadir al Carrito -->
                <div class="purchase-bar">
                    <div class="price-box">
                        <span class="price-label">Price :</span>
                        <p class="detail-price">$<?= htmlspecialchars($producto['precio']) ?></p>
                    </div>
                    <button type="button" class="add-cart-btn">
                        <i class='bx bx-shopping-bag'></i>
                        <span>Add To Cart</span>
                    </button>
                </div>
            </section>

        </main>
    </div>

    <script>
        // Selección de talla
        document.querySelectorAll('.size-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        // Selección de color
        document.querySelectorAll('.color-circle').forEach(circle => {
            circle.addEventListener('click', () => {
                document.querySelectorAll('.color-circle').forEach(c => c.classList.remove('active'));
                circle.classList.add('active');
            });
        });

        // Sincronizar imagen principal entre puntos móviles y miniaturas de PC
        const mainImg = document.getElementById('mainProductImg');
        const dots = document.querySelectorAll('.dot');
        const thumbs = document.querySelectorAll('.thumb-btn');

        function cambiarImagen(index, src) {
            mainImg.src = src;
            dots.forEach(d => d.classList.toggle('active', d.dataset.index === index));
            thumbs.forEach(t => t.classList.toggle('active', t.dataset.index === index));
        }

        dots.forEach(dot => {
            dot.addEventListener('click', () => cambiarImagen(dot.dataset.index, dot.dataset.img));
        });

        thumbs.forEach(thumb => {
            thumb.addEventListener('click', () => cambiarImagen(thumb.dataset.index, thumb.dataset.img));
        });
    </script>
</body>
</html>