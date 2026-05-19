<div class="main-content">
    <div class="page-header">
        <h4>
            <i class="material-icons-round">menu_book</i>
            Manual de Usuario - Gestor de Logística
        </h4>
        <p class="grey-text text-darken-1">Gestiona, optimiza y coordina las recolecciones de empaque.</p>
    </div>

    <div class="row">
        <!-- Sidebar Navigation for Manual -->
        <div class="col s12 m3">
            <div class="card z-depth-0" style="border: 1px solid #eee; position: sticky; top: 100px;">
                <div class="card-content" style="padding: 16px;">
                    <span class="card-title" style="font-size: 1.1rem; font-weight: 700; margin-bottom: 16px;">Contenido</span>
                    <ul class="collection" style="border: none;">
                        <li class="collection-item" style="border: none; padding: 8px 0;">
                            <a href="#inicio" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">home</i>
                                Inicio y Acceso
                            </a>
                        </li>
                        <li class="collection-item" style="border: none; padding: 8px 0;">
                            <a href="#bandeja" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">inbox</i>
                                Bandeja de Solicitudes
                            </a>
                        </li>
                        <li class="collection-item" style="border: none; padding: 8px 0;">
                            <a href="#mapa" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">map</i>
                                Mapa Geográfico
                            </a>
                        </li>
                        <li class="collection-item" style="border: none; padding: 8px 0;">
                            <a href="#optimizador" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">auto_fix_high</i>
                                Optimizador de Rutas
                            </a>
                        </li>
                        <li class="collection-item" style="border: none; padding: 8px 0;">
                            <a href="#reportes" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">bar_chart</i>
                                Reportes
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Manual Content -->
        <div class="col s12 m9">
            
            <!-- Sección: Inicio -->
            <div id="inicio" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        1. INICIO Y ACCESO
                    </span>
                    <p>Bienvenido al módulo operativo central de **GAIA**. Como Gestor de Logística, tu rol es fundamental para coordinar eficientemente los transportes y cumplir con las solicitudes de nuestros clientes en todo el país.</p>
                    
                    <div style="margin-top: 20px;">
                        <h6><b>Acceso al Sistema:</b></h6>
                        <ol>
                            <li>Ingresa con tu correo corporativo y contraseña. Si requieres cambiarla, puedes ir a la opción "Mi Perfil" arriba a la derecha.</li>
                            <li>La pantalla principal que verás será la Bandeja, donde el flujo de trabajo inicia.</li>
                        </ol>
                    </div>

                    <div class="flash-message flash-info" style="margin-top: 20px;">
                        <i class="material-icons-round">info</i>
                        Toda nueva solicitud ingresa con el estado PENDIENTE. Es tu deber auditarlas visualmente (fotos y volúmenes) y procesarlas progresivamente hacia los estados PROGRAMADA, RECOLECTADA o CANCELADA.
                    </div>
                </div>
            </div>

            <!-- Sección: Bandeja -->
            <div id="bandeja" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        2. BANDEJA DE SOLICITUDES
                    </span>
                    <p>Es la lista principal con todas las peticiones del sistema. Aquí puedes:</p>
                    
                    <ul class="collection" style="border: none;">
                        <li class="collection-item avatar">
                            <i class="material-icons-round circle red">visibility</i>
                            <span class="title"><b>Ver Detalle</b></span>
                            <p>En la columna <i>Acciones</i> toca el ícono del ojo para abrir todos los detalles de la solicitud (fotos subidas por el cliente, cantidad de sacos, peso). Desde ahí mismo puedes asignarle internamente un Vehículo, Fecha de Programación y cambiarle su estadio.</p>
                        </li>
                        <li class="collection-item avatar">
                            <i class="material-icons-round circle red">check_circle</i>
                            <span class="title"><b>Cambiar Estados Rápidamente</b></span>
                            <p>O usar los botones directos de acción rápida en la bandeja para marcar el trabajo como Recolectado o Cancelado, dependiendo del flujo real del transportista.</p>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Sección: Mapa -->
            <div id="mapa" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        3. MAPA GEOGRÁFICO
                    </span>
                    <p>Esta es una vista interactiva de los puntos geolocalizados:</p>
                    <ul>
                        <li><i class="material-icons-round left tiny">place</i> Observar de color amarillo/rojo los puntos que requieren atención urgente por congestión de solicitudes en una misma área.</li>
                        <li><i class="material-icons-round left tiny">touch_app</i> Tocar cualquier marcador en el mapa te revelará la información respectiva de la obra involucrada.</li>
                    </ul>
                </div>
            </div>

            <!-- Sección: Optimizador -->
            <div id="optimizador" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        4. OPTIMIZADOR DE RUTAS
                    </span>
                    <p>El sistema cuenta con un poderoso motor heurístico que te genera la ruta más eficiente posible agrupando múltiples Obras pendientes basándose en su ubicación exacta.</p>
                    
                    <div style="margin-top: 20px;">
                        <ol>
                            <li>Selecciona el <b>Vehículo</b> al que deseas armarle el viaje (El sistema tendrá en cuenta su capacidad en kilogramos y no agendará más del peso permitido).</li>
                            <li>Selecciona el <b>Destino Base (Unidad Operativa)</b> hacia donde se dirigirá el vehículo después de terminar de recoger.</li>
                            <li>Dale a Optimizar: El sistema te generará el itinerario, los kilómetros a recorrer, el ahorro en distancia, y un botón mágico que dice <strong style="color:var(--primary-color)">Agendar todo de una vez</strong>.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Sección: Reportes -->
            <div id="reportes" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        5. REPORTES Y ESTADÍSTICAS
                    </span>
                    <p>Puedes filtrar por fecha, cliente o estados finales para producir gráficos que te permitan tomar decisiones o exportarlos a Excel (CSV).</p>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var elems = document.querySelectorAll('.scrollspy');
    var instances = M.ScrollSpy.init(elems, {
        scrollOffset: 120
    });
});
</script>
