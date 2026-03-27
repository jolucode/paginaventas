<?php
require_once 'config.php';
$conn = getDBConnection();

// Obtener productos activos
$productos = $conn->query("
    SELECT p.*, c.nombre as categoria_nombre 
    FROM productos p 
    LEFT JOIN categorias c ON p.categoria_id = c.id 
    WHERE p.activo = 1 
    ORDER BY p.created_at DESC
");

// Obtener configuración de la tienda
$configQuery = $conn->query("SELECT * FROM configuracion");
$config = [];
while ($row = $configQuery->fetch_assoc()) {
    $config[$row['clave']] = $row['valor'];
}

$nombreTienda = $config['nombre_tienda'] ?? 'Pijamas Comfort';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($nombreTienda); ?> - Tienda Online</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <div class="container">
                <div class="nav-wrapper">
                    <a href="#" class="logo">
                        <i class="fas fa-moon"></i>
                        <span><?php echo htmlspecialchars($nombreTienda); ?></span>
                    </a>
                    
                    <ul class="nav-menu" id="navMenu">
                        <li><a href="#inicio"><i class="fas fa-home"></i> Inicio</a></li>
                        <li><a href="#productos"><i class="fas fa-tshirt"></i> Productos</a></li>
                        <li><a href="#nosotros"><i class="fas fa-info-circle"></i> Nosotros</a></li>
                        <li><a href="#contacto"><i class="fas fa-envelope"></i> Contacto</a></li>
                    </ul>
                    
                    <div class="nav-icons">
                        <a href="admin/login.php" class="admin-link" title="Admin" style="color: inherit; font-size: 1.2rem; margin-right: 10px;">
                            <i class="fas fa-user-shield"></i>
                        </a>
                        <button class="cart-btn" id="cartBtn">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count" id="cartCount">0</span>
                        </button>
                        <button class="menu-toggle" id="menuToggle">
                            <i class="fas fa-bars"></i>
                        </button>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Menú móvil mejorado -->
        <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>
    </header>
    
    <!-- Botón volver arriba -->
    <button class="scroll-to-top" id="scrollToTop" onclick="scrollToTop()">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Hero Section con Carrusel -->
    <section class="hero" id="inicio">
        <div class="hero-carousel">
            <?php
            // Obtener imágenes para el carrusel
            $fotosDir = __DIR__ . '/fotos/';
            $imagenesHero = glob($fotosDir . '*.{jpg,jpeg,png,gif,webp,JPG,JPEG,PNG,GIF,WEBP}', GLOB_BRACE);
            $imagenesHero = array_slice($imagenesHero, 0, 6); // Usar máximo 6 imágenes
            
            foreach ($imagenesHero as $index => $imagen):
                $nombreArchivo = basename($imagen);
                $clase = $index === 0 ? 'hero-slide active' : 'hero-slide';
            ?>
                <div class="<?php echo $clase; ?>" style="background-image: url('<?php echo SITE_URL . '/fotos/' . $nombreArchivo; ?>');"></div>
            <?php endforeach; ?>
            
            <!-- Overlay gradiente -->
            <div class="hero-overlay"></div>
        </div>
        
        <div class="hero-content">
            <h1>Descubre la Comodidad Perfecta</h1>
            <p>Pijamas diseñadas para tus noches más relajantes</p>
            <a href="#productos" class="btn-primary">Ver Colección</a>
        </div>
        
        <!-- Controles del carrusel -->
        <button class="hero-prev" onclick="moveSlide(-1)">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="hero-next" onclick="moveSlide(1)">
            <i class="fas fa-chevron-right"></i>
        </button>
        
        <!-- Indicadores -->
        <div class="hero-indicators">
            <?php for ($i = 0; $i < count($imagenesHero); $i++): ?>
                <span class="indicator <?php echo $i === 0 ? 'active' : ''; ?>" onclick="currentSlide(<?php echo $i; ?>)"></span>
            <?php endfor; ?>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <i class="fas fa-truck"></i>
                    <h3>Envío Gratis</h3>
                    <p>En pedidos mayores a $50</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-undo"></i>
                    <h3>Devolución Fácil</h3>
                    <p>30 días de garantía</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Pago Seguro</h3>
                    <p>100% protegido</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-headset"></i>
                    <h3>Soporte 24/7</h3>
                    <p>Atención personalizada</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products" id="productos">
        <div class="container">
            <div class="section-title">
                <h2>Nuestra Colección</h2>
                <p>Encuentra tu pijama ideal</p>
            </div>
            
            <div class="products-grid" id="productsGrid">
                <?php if ($productos->num_rows > 0): ?>
                    <?php while ($producto = $productos->fetch_assoc()): ?>
                        <div class="product-card" data-id="<?php echo $producto['id']; ?>">
                            <div class="product-image">
                                <?php if ($producto['imagen']): ?>
                                    <img src="<?php echo UPLOAD_URL . $producto['imagen']; ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <i class="fas fa-tshirt"></i>
                                <?php endif; ?>
                                <?php if ($producto['badge']): ?>
                                    <span class="product-badge"><?php echo htmlspecialchars($producto['badge']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <span class="product-category"><?php echo htmlspecialchars($producto['categoria_nombre'] ?? 'General'); ?></span>
                                <h3 class="product-title"><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                                <div class="product-price">
                                    $<?php echo number_format($producto['precio'], 2); ?>
                                    <?php if ($producto['precio_anterior']): ?>
                                        <span class="product-old-price">$<?php echo number_format($producto['precio_anterior'], 2); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-actions">
                                    <button class="btn-add-cart" onclick="addToCart(<?php echo $producto['id']; ?>, '<?php echo htmlspecialchars($producto['nombre'], ENT_QUOTES); ?>', <?php echo $producto['precio']; ?>)">
                                        <i class="fas fa-shopping-cart"></i>
                                        Agregar
                                    </button>
                                    <button class="btn-wishlist" onclick="toggleWishlist(this)">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="text-align: center; color: #636e72; grid-column: 1/-1;">No hay productos disponibles en este momento.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="nosotros">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Sobre Zeda Sleepwear</h2>
                    <p>Hay tardes que se sienten más suaves… 🌸✨ como tu pijama favorita, una copa de vino y tu momento contigo misma 🍷</p>
                    <p>Nuestras colecciones Aura y Aurora están hechas para esos momentos especiales. No es solo una pijama… es cómo quieres sentirte cuando nadie te está mirando ✨</p>
                    <p>Textura suave que abraza tu piel y eleva tu energía. Porque estar en casa también es una ocasión especial 🤍</p>
                    <p style="margin-top: 20px;"><strong>¿Team plan en casa?</strong></p>
                </div>
                <div class="about-image">
                    <i class="fas fa-bed"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contacto">
        <div class="container">
            <div class="section-title">
                <h2>Contáctanos</h2>
                <p>Estamos aquí para ayudarte</p>
            </div>
            
            <div class="contact-content">
                <form class="contact-form" id="contactForm">
                    <div class="form-group">
                        <input type="text" placeholder="Tu nombre" required>
                    </div>
                    <div class="form-group">
                        <input type="email" placeholder="Tu email" required>
                    </div>
                    <div class="form-group">
                        <textarea placeholder="Tu mensaje" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn-primary">Enviar Mensaje</button>
                </form>
                
                <div class="contact-info">
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo htmlspecialchars($config['direccion'] ?? 'Lima, Perú'); ?></span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <span>+51 918 542 342</span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <span><?php echo htmlspecialchars($config['email_contacto'] ?? 'zeda.pe@gmail.com'); ?></span>
                    </div>
                    <div class="social-links">
                        <a href="https://www.tiktok.com/@zeda_sleepwear" target="_blank" title="TikTok"><i class="fab fa-tiktok"></i></a>
                        <a href="https://www.instagram.com/zeda.pe/" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($nombreTienda); ?>. Todos los derechos reservados.</p>
                <p style="margin-top: 10px; font-size: 0.85rem; opacity: 0.7;">
                    <i class="fab fa-tiktok"></i> @zeda_sleepwear &nbsp;|&nbsp; 
                    <i class="fab fa-instagram"></i> @zeda.pe
                </p>
            </div>
        </div>
    </footer>

    <!-- Shopping Cart Modal -->
    <div class="cart-overlay" id="cartOverlay"></div>
    <div class="cart-modal" id="cartModal">
        <div class="cart-header">
            <h3>Tu Carrito</h3>
            <button class="close-cart" id="closeCart">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="cart-body" id="cartBody">
            <p class="empty-cart">Tu carrito está vacío</p>
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span id="cartTotal">$0.00</span>
            </div>
            <button class="btn-checkout" id="checkoutBtn">
                <i class="fab fa-whatsapp"></i> Enviar Pedido por WhatsApp
            </button>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <i class="fas fa-check-circle"></i>
        <span>Producto agregado al carrito</span>
    </div>

    <script>
        // Products data from PHP
        const products = <?php 
        $productos->data_seek(0);
        $productsArray = [];
        while ($p = $productos->fetch_assoc()) {
            $productsArray[] = [
                'id' => $p['id'],
                'name' => $p['nombre'],
                'category' => $p['categoria_nombre'] ?? 'General',
                'price' => floatval($p['precio']),
                'image' => $p['imagen']
            ];
        }
        echo json_encode($productsArray); 
        ?>;
        
        // ===== Cart State =====
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        // ===== DOM Elements =====
        const cartBtn = document.getElementById('cartBtn');
        const cartModal = document.getElementById('cartModal');
        const cartOverlay = document.getElementById('cartOverlay');
        const closeCart = document.getElementById('closeCart');
        const cartBody = document.getElementById('cartBody');
        const cartCount = document.getElementById('cartCount');
        const cartTotal = document.getElementById('cartTotal');
        const checkoutBtn = document.getElementById('checkoutBtn');
        const toast = document.getElementById('toast');
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');
        const contactForm = document.getElementById('contactForm');
        
        // ===== Initialize =====
        document.addEventListener('DOMContentLoaded', () => {
            updateCart();
            setupEventListeners();
        });
        
        // ===== Cart Functions =====
        function addToCart(productId, productName, productPrice) {
            const existingItem = cart.find(item => item.id === productId);

            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({
                    id: productId,
                    name: productName,
                    price: productPrice,
                    quantity: 1
                });
            }

            saveCart();
            updateCart();
            showToast();
        }
        
        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            saveCart();
            updateCart();
        }
        
        function updateQuantity(productId, change) {
            const item = cart.find(item => item.id === productId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromCart(productId);
                    return;
                }
            }
            saveCart();
            updateCart();
        }
        
        function saveCart() {
            localStorage.setItem('cart', JSON.stringify(cart));
        }
        
        function updateCart() {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            cartCount.textContent = totalItems;
            
            if (cart.length === 0) {
                cartBody.innerHTML = '<p class="empty-cart">Tu carrito está vacío</p>';
            } else {
                cartBody.innerHTML = cart.map(item => `
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <i class="fas fa-tshirt"></i>
                        </div>
                        <div class="cart-item-info">
                            <h4 class="cart-item-title">${item.name}</h4>
                            <p class="cart-item-price">$${item.price.toFixed(2)}</p>
                            <div class="cart-item-actions">
                                <div class="cart-item-quantity">
                                    <button class="qty-btn" onclick="updateQuantity(${item.id}, -1)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <span class="qty-value">${item.quantity}</span>
                                    <button class="qty-btn" onclick="updateQuantity(${item.id}, 1)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <button class="remove-item" onclick="removeFromCart(${item.id})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `).join('');
            }
            
            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            cartTotal.textContent = `$${total.toFixed(2)}`;
        }
        
        // ===== Toggle Wishlist =====
        function toggleWishlist(btn) {
            const icon = btn.querySelector('i');
            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                btn.style.color = '#fd79a8';
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                btn.style.color = '';
            }
        }
        
        // ===== Show Toast =====
        function showToast() {
            toast.classList.add('active');
            setTimeout(() => {
                toast.classList.remove('active');
            }, 3000);
        }
        
        // ===== Open/Close Cart =====
        function openCart() {
            cartModal.classList.add('active');
            cartOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeCartModal() {
            cartModal.classList.remove('active');
            cartOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }
        
        // ===== Toggle Mobile Menu =====
        function toggleMenu() {
            navMenu.classList.toggle('active');
        }
        
        // ===== Checkout =====
        function checkout() {
            if (cart.length === 0) {
                alert('Tu carrito está vacío. Agrega productos antes de continuar.');
                return;
            }

            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const telefonoWhatsApp = '51918542342';
            
            // Crear resumen del pedido
            let resumen = '*🛍️ NUEVO PEDIDO - ZEDA SLEEPWEAR* 🌸\n\n';
            resumen += '*Detalle del Pedido:*\n';
            resumen += '━━━━━━━━━━━━━━━━━━━━\n';
            
            cart.forEach((item, index) => {
                const subtotal = item.price * item.quantity;
                resumen += `${index + 1}. *${item.name}*\n`;
                resumen += `   Cantidad: ${item.quantity}\n`;
                resumen += `   Precio: $${item.price.toFixed(2)}\n`;
                resumen += `   Subtotal: *$${subtotal.toFixed(2)}*\n\n`;
            });
            
            resumen += '━━━━━━━━━━━━━━━━━━━━\n';
            resumen += `*TOTAL A PAGAR: $${total.toFixed(2)}* 💜\n\n`;
            resumen += '_Gracias por tu compra ✨_';
            
            // Codificar mensaje para URL
            const mensajeCodificado = encodeURIComponent(resumen);
            const whatsappUrl = `https://wa.me/${telefonoWhatsApp}?text=${mensajeCodificado}`;
            
            // Abrir WhatsApp en nueva pestaña
            window.open(whatsappUrl, '_blank');
        }

        // ===== Hero Carousel =====
        let currentSlideIndex = 0;
        let slideInterval;
        const slides = document.querySelectorAll('.hero-slide');
        const indicators = document.querySelectorAll('.indicator');

        function showSlide(index) {
            if (index >= slides.length) currentSlideIndex = 0;
            else if (index < 0) currentSlideIndex = slides.length - 1;
            else currentSlideIndex = index;

            slides.forEach((slide, i) => {
                slide.classList.remove('active');
                if (indicators[i]) indicators[i].classList.remove('active');
            });

            if (slides[currentSlideIndex]) {
                slides[currentSlideIndex].classList.add('active');
            }
            if (indicators[currentSlideIndex]) {
                indicators[currentSlideIndex].classList.add('active');
            }
        }

        function moveSlide(direction) {
            showSlide(currentSlideIndex + direction);
            resetInterval();
        }

        function currentSlide(index) {
            showSlide(index);
            resetInterval();
        }

        function startInterval() {
            slideInterval = setInterval(() => {
                showSlide(currentSlideIndex + 1);
            }, 5000); // Cambiar cada 5 segundos
        }

        function resetInterval() {
            clearInterval(slideInterval);
            startInterval();
        }

        // Iniciar carrusel
        if (slides.length > 0) {
            startInterval();
        }

        // ===== Setup Event Listeners =====
        function setupEventListeners() {
            cartBtn.addEventListener('click', openCart);
            closeCart.addEventListener('click', closeCartModal);
            cartOverlay.addEventListener('click', closeCartModal);
            checkoutBtn.addEventListener('click', checkout);
            menuToggle.addEventListener('click', toggleMobileMenu);
            
            contactForm.addEventListener('submit', (e) => {
                e.preventDefault();
                alert('¡Gracias por tu mensaje! Nos pondremos en contacto contigo pronto.');
                contactForm.reset();
            });
            
            document.querySelectorAll('.nav-menu a').forEach(link => {
                link.addEventListener('click', () => {
                    navMenu.classList.remove('active');
                    document.getElementById('mobileMenuOverlay').classList.remove('active');
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeCartModal();
                    closeMobileMenu();
                }
            });
            
            // Scroll to top visibility
            window.addEventListener('scroll', () => {
                const scrollBtn = document.getElementById('scrollToTop');
                if (window.scrollY > 300) {
                    scrollBtn.classList.add('visible');
                } else {
                    scrollBtn.classList.remove('visible');
                }
            });
        }

        // ===== Mobile Menu Functions =====
        function toggleMobileMenu() {
            navMenu.classList.toggle('active');
            document.getElementById('mobileMenuOverlay').classList.toggle('active');
            document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
        }

        function closeMobileMenu() {
            navMenu.classList.remove('active');
            document.getElementById('mobileMenuOverlay').classList.remove('active');
            document.body.style.overflow = '';
        }

        // ===== Scroll to Top =====
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // ===== Smooth Scroll =====
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>
