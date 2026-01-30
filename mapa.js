// Variables globales
let mapa = null;
let marcador = null;

document.addEventListener('DOMContentLoaded', () => {
    const boton = document.querySelector('.boton');
    const modal = document.getElementById('locationModal');
    const closeModal = document.getElementById('closeModal');
    const closeModalBtn = document.getElementById('closeModalBtn');

    // Event listeners para cerrar el modal
    closeModal.addEventListener('click', () => {
        modal.classList.remove('show');
    });

    closeModalBtn.addEventListener('click', () => {
        modal.classList.remove('show');
    });

    // Cerrar modal al hacer clic fuera de él
    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.classList.remove('show');
        }
    });

    // Event listener para el botón "Comenzar Aprendizaje"
    boton.addEventListener('click', () => {
        detectarUbicacion();
    });
});

function detectarUbicacion() {
    const boton = document.querySelector('.boton');
    const modal = document.getElementById('locationModal');

    // Verificar soporte de geolocalización
    if (!navigator.geolocation) {
        alert('❌ Lo siento, tu navegador no soporta geolocalización.');
        return;
    }

    // Cambiar texto del botón
    const textoOriginal = boton.innerText;
    boton.innerText = '🛰️ Buscando tu ubicación...';
    boton.disabled = true;

    // Obtener ubicación
    navigator.geolocation.getCurrentPosition(
        (posicion) => {
            const latitud = posicion.coords.latitude;
            const longitud = posicion.coords.longitude;
            const precision = posicion.coords.accuracy;
            const altitud = posicion.coords.altitude;

            // Actualizar elementos del modal
            document.getElementById('modalLat').innerText = latitud.toFixed(6);
            document.getElementById('modalLon').innerText = longitud.toFixed(6);
            document.getElementById('modalAccuracy').innerText = Math.round(precision);
            document.getElementById('modalAltitude').innerText = altitud ? Math.round(altitud) : 'No disponible';

            // Mostrar modal
            modal.classList.add('show');

            // Inicializar o actualizar mapa
            inicializarMapa(latitud, longitud);

            // Restaurar botón
            boton.innerText = '✅ ¡Ubicación Detectada!';
            setTimeout(() => {
                boton.innerText = textoOriginal;
                boton.disabled = false;
            }, 2000);

            console.log(`✓ Ubicación detectada: ${latitud}, ${longitud}`);
        },
        (error) => {
            boton.innerText = textoOriginal;
            boton.disabled = false;

            switch (error.code) {
                case error.PERMISSION_DENIED:
                    alert('❌ Debes permitir el acceso a tu ubicación para continuar.');
                    break;
                case error.POSITION_UNAVAILABLE:
                    alert('❌ La información de ubicación no está disponible.');
                    break;
                case error.TIMEOUT:
                    alert('❌ Se agotó el tiempo esperando la ubicación.');
                    break;
                default:
                    alert('❌ Ocurrió un error desconocido.');
            }
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        }
    );
}

function inicializarMapa(latitud, longitud) {
    const mapElement = document.getElementById('mapElement');

    // Si el mapa ya existe, destruirlo
    if (mapa) {
        mapa.remove();
        mapa = null;
        marcador = null;
    }

    // Crear nuevo mapa con Leaflet
    mapa = L.map(mapElement).setView([latitud, longitud], 15);

    // Agregar capa de OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(mapa);

    // Agregar marcador personalizado con animación
    marcador = L.circleMarker([latitud, longitud], {
        radius: 12,
        fillColor: '#1a73e8',
        color: '#1a73e8',
        weight: 3,
        opacity: 1,
        fillOpacity: 0.8
    }).addTo(mapa);

    // Agregar pulso animado alrededor del marcador
    L.circleMarker([latitud, longitud], {
        radius: 20,
        fillColor: 'transparent',
        color: '#1a73e8',
        weight: 2,
        opacity: 0.6,
        fillOpacity: 0
    }).addTo(mapa);

    // Popup con información
    marcador.bindPopup(`
        <div style="text-align: center; font-family: 'Poppins', sans-serif;">
            <strong style="color: #1a73e8; font-size: 1.1rem;">📍 Tu Ubicación</strong><br>
            <span style="color: #6b7280; font-size: 0.9rem;">
                ${latitud.toFixed(6)}° N<br>
                ${longitud.toFixed(6)}° W
            </span>
        </div>
    `).openPopup();
}

