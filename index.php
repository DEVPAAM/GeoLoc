<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <title>GeoLoc - Fundamentos de Geolocalización</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav class="navbar">
        <div class="container nav-content">
            <div class="logo">
                <strong>GeoLoc</strong> UTC
            </div>
        </div>
    </nav>

    <main class="container">

        <!-- SECCIÓN HERO CON MAPA -->
        <header class="hero-section">
            <div class="hero-text">
                <span class="badge">
                    INTRODUCCIÓN UNIDAD 2
                </span>

                <h1>
                    Fundamentos de <span>Geolocalización</span>
                </h1>

                <p>
                    La geolocalización funciona mediante la combinación de tecnologías como GPS, redes Wi-Fi, direcciones IP y antenas celulares, 
                    las cuales permiten calcular coordenadas de latitud y longitud. 
                    Estos datos pueden ser procesados por sistemas y APIs para mostrar la ubicación en mapas digitales, optimizar servicios y ofrecer información basada en la posición del usuario.
                </p>

                <div class="hero-btns">
                    <button class="boton">
                        <svg class="boton-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <span>Probar mi ubicación</span>
                    </button>
                </div>
            </div>

            <div class="hero-map-card">
                <div class="map-placeholder">
                    <!-- Aquí pones tu iframe de Google Maps de Ramos Arizpe -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3599.3987533156396!2d-100.93944218963873!3d25.558397177386375!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x868814c0002295ff%3A0x5c622cc711957b03!2sUniversidad%20Tecnologica%20de%20Coahuila!5e0!3m2!1ses!2smx!4v1769803106597!5m2!1ses!2smx" 
                    width="600" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                </div>

                <div class="map-info">
                    <span class="live-indicator">LIVE</span>

                    <p class="coords">
                        COORDENADAS UNIVERSIDAD
                    </p>

                    <p class="lat-lon">
                        25.5584° N, 100.9394° W
                    </p>
                </div>
            </div>
        </header>

        <!-- CONTENIDO TEMÁTICO (TARJETAS) -->
        <section class="content-header">
            <h2>Contenido Temático</h2>
            <p>Módulos de aprendizaje estructurado</p>
        </section>

        <div class="cards-grid">

            <div class="info-card">
                <div class="card-icon blue">📍</div>
                <h3>¿Qué es geolocalización?</h3>
                <p>
                    La geolocalización es una tecnología que permite saber dónde se encuentra algo o alguien en el mundo, usando datos como:
                    satélites, internet o redes móviles.
                    Gracias a la geolocalización, aplicaciones y páginas web pueden mostrar:
                    mapas, rutas, lugares cercanos o la ubicación de un dispositivo en tiempo real.
                </p>
                <a href="#" class="card-link">
                    Ver conceptos →
                </a>
            </div>

            <div class="info-card">
                <div class="card-icon blue">🛰️</div>
                <h3>Tipos más utilizados</h3>
                <p>
                    Desde el GPS basado en satélites hasta la triangulación
                    Wi-Fi y posicionamiento IP.
                    GPS: Utiliza satélites para obtener una ubicación exacta en tiempo real.
                    Dirección IP: Identifica la ubicación aproximada del usuario mediante su conexión a internet.
                    Redes Wi-Fi: Determina la ubicación usando puntos de acceso cercanos.
                    Redes celulares: Calcula la posición mediante antenas de telefonía móvil.
                    Ubicación manual: El usuario ingresa su ubicación de forma directa.
                </p>
                <a href="#" class="card-link">
                </a>
            </div>

            <div class="info-card">
                <div class="card-icon blue">📱</div>
                <h3>5 Aplicaciones</h3>
                <p>
                    Google Maps: Muestra rutas, ubicaciones y navegación en tiempo real.
                    Uber: Localiza al usuario y al conductor para ofrecer transporte cercano.
                    Instagram: Permite agregar la ubicación a fotos y publicaciones.
                    WhatsApp: Comparte la ubicación en tiempo real con otros usuarios.
                    PedidosYa: Usa la ubicación para mostrar restaurantes cercanos y entregar pedidos.
                </p>
            </div>

            <div class="info-card">
                <div class="card-icon blue">🔗</div>
                <h3>¿Qué es una API?</h3>
                <p>
                    La interfaz que permite a los desarrolladores acceder
                    a los datos de ubicación fácilmente.
                </p>
            </div>

            <div class="info-card">
                <div class="card-icon blue"></div>
                <h3>¿Cómo se genera una API?</h3>
                <p>
                    Para usar Google Maps en una página web es necesario generar una API Key.
                    Esta clave se obtiene en Google Cloud Console, creando un proyecto y activando la API de Google Maps.
                    La API Key se coloca en el código del sitio y permite que el mapa se muestre correctamente y de forma segura.
                    Primero te registras o inicias sesión, luego creas un proyecto, activas la API que necesitas y finalmente el sistema te da una clave única.
                    Esa clave se coloca en tu código para que el servicio sepa quién eres y qué permisos tienes.
                </p>
            </div>
        </div>

        <!-- SECCIÓN DE EJEMPLOS: TIPOS DE UBICACIÓN -->
        <section class="ejemplos-section">
            <div class="ejemplos-header">
                <h2>Ejemplos Prácticos: Tipos de Ubicación</h2>
                <p>Conoce las 3 tecnologías más utilizadas para detectar tu ubicación</p>
            </div>

            <div class="ejemplos-grid">

                <!-- recursos de iconos SVG diseñados con html
                    Ejemplo 1: GPS -->
                <div class="ejemplo-card">
                    <div class="ejemplo-icon-container gps-color">
                        <svg class="ejemplo-icon" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="50" cy="50" r="40"/>
                            <circle cx="50" cy="50" r="25"/>
                            <circle cx="50" cy="50" r="10" fill="currentColor"/>
                            <line x1="50" y1="10" x2="50" y2="5"/>
                            <line x1="90" y1="50" x2="95" y2="50"/>
                            <line x1="50" y1="90" x2="50" y2="95"/>
                            <line x1="10" y1="50" x2="5" y2="50"/>
                        </svg>
                    </div>
                    <h3>🛰️ GPS</h3>
                    <p class="ejemplo-subtitle">Sistema de Posicionamiento Global</p>
                    <p class="ejemplo-desc">
                        Utiliza satélites que orbitan la Tierra para calcular la posición exacta de un dispositivo mediante coordenadas de latitud y longitud. Es muy preciso y se usa en navegación, mapas y aplicaciones de transporte.
                    </p>
                    <div class="ejemplo-features">
                        <span class="feature-badge">Precisión: &lt; 5m</span>
                        <span class="feature-badge">Exterior</span>
                        <span class="feature-badge">Satélites</span>
                    </div>
                </div>

                <!-- Ejemplo 2: Dirección IP -->
                <div class="ejemplo-card">
                    <div class="ejemplo-icon-container ip-color">
                        <svg class="ejemplo-icon" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="15" y="20" width="70" height="60" rx="5"/>
                            <circle cx="30" cy="40" r="3" fill="currentColor"/>
                            <circle cx="50" cy="40" r="3" fill="currentColor"/>
                            <circle cx="70" cy="40" r="3" fill="currentColor"/>
                            <line x1="20" y1="60" x2="80" y2="60"/>
                            <circle cx="30" cy="75" r="3" fill="currentColor"/>
                            <circle cx="50" cy="75" r="3" fill="currentColor"/>
                            <circle cx="70" cy="75" r="3" fill="currentColor"/>
                        </svg>
                    </div>
                    <h3>🌐 Dirección IP</h3>
                    <p class="ejemplo-subtitle">Internet Protocol Address</p>
                    <p class="ejemplo-desc">
                        Determina la ubicación aproximada de un usuario a partir de su conexión a internet. No ofrece precisión exacta, pero es útil para identificar el país o ciudad y personalizar contenido.
                    </p>
                    <div class="ejemplo-features">
                        <span class="feature-badge">Precisión: ±50km</span>
                        <span class="feature-badge">Global</span>
                        <span class="feature-badge">Servidor ISP</span>
                    </div>
                </div>

                <!-- Ejemplo 3: Redes Wi-Fi -->
                <div class="ejemplo-card">
                    <div class="ejemplo-icon-container wifi-color">
                        <svg class="ejemplo-icon" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M50 50 Q35 35 20 20"/>
                            <path d="M50 50 Q65 35 80 20"/>
                            <path d="M50 50 Q30 30 10 10"/>
                            <path d="M50 50 Q70 30 90 10"/>
                            <circle cx="50" cy="65" r="5" fill="currentColor"/>
                        </svg>
                    </div>
                    <h3>📡 Redes Wi-Fi</h3>
                    <p class="ejemplo-subtitle">Triangulación de puntos de acceso</p>
                    <p class="ejemplo-desc">
                        Calcula la ubicación detectando redes inalámbricas cercanas y comparándolas con bases de datos conocidas. Es especialmente efectiva en interiores donde el GPS puede fallar.
                    </p>
                    <div class="ejemplo-features">
                        <span class="feature-badge">Precisión: ±10m</span>
                        <span class="feature-badge">Interior/Exterior</span>
                        <span class="feature-badge">Puntos de acceso</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- STATS BAR -->
        <footer class="stats-bar">

            <div class="stat-item">
                <p>PRECISIÓN GPS</p>
                <strong>&lt; 5m</strong>
            </div>

            <div class="stat-item">
                <p>PROTOCOLO</p>
                <strong>WGS84</strong>
            </div>

            <div class="stat-item">
                <p>SEGURIDAD</p>
                <strong>SSL/TLS</strong>
            </div>

            <div class="stat-item">
                <p>UPTIME API</p>
                <strong>99.9%</strong>
            </div>

        </footer>

    </main>

    <!-- MODAL DE LOCALIZACIÓN -->
    <div id="locationModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📍 Tu Ubicación en Vivo</h2>
                <button class="close-btn" id="closeModal">&times;</button>
            </div>

            <div class="modal-body">
                <div class="map-container-modal">
                    <div id="mapElement" style="width: 100%; height: 400px; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);"></div>
                </div>

                <div class="coords-info">
                    <div class="coord-box">
                        <span class="coord-label">📐 Latitud</span>
                        <p class="coord-value" id="modalLat">--</p>
                    </div>
                    <div class="coord-box">
                        <span class="coord-label">📍 Longitud</span>
                        <p class="coord-value" id="modalLon">--</p>
                    </div>
                </div>

                <div class="location-details">
                    <p><strong>Precisión:</strong> <span id="modalAccuracy">--</span> metros</p>
                    <p><strong>Altitud:</strong> <span id="modalAltitude">--</span> metros</p>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn-close-modal" id="closeModalBtn">Cerrar</button>
            </div>
        </div>
    </div>

    <!-- LEAFLET LIBRARY PARA MAPAS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

    <script src="mapa.js"></script>

</body>
</html>
