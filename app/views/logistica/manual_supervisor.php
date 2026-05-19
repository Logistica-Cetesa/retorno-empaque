<div class="main-content">
    <div class="page-header">
        <h4>
            <i class="material-icons-round">menu_book</i>
            Manual de Usuario - Supervisor
        </h4>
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
                            <a href="#seguimiento" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">history</i>
                                Bandeja de Solicitudes
                            </a>
                        </li>
                        <li class="collection-item" style="border: none; padding: 8px 0;">
                            <a href="#reportes" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">bar_chart</i>
                                Reportes
                            </a>
                        </li>
                        <li class="collection-item" style="border: none; padding: 8px 0;">
                            <a href="#perfil" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">account_circle</i>
                                Mi Perfil y Seguridad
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
                    <p>Bienvenido al sistema **GAIA**. Como Supervisor, tu función principal es monitorear el listado de solicitudes y generar reportes históricos.</p>
                    
                    <div style="margin-top: 20px;">
                        <h6><b>Acceso al Sistema:</b></h6>
                        <ol>
                            <li>Ingresa con tu correo corporativo y contraseña.</li>
                            <li>Si es tu primera vez o usas una clave temporal, el sistema te pedirá cambiarla obligatoriamente por seguridad.</li>
                            <li>Si olvidas tu clave, usa el enlace <b>"¿Olvidaste tu contraseña?"</b> en la pantalla de inicio para recibir una nueva por correo.</li>
                        </ol>
                    </div>

                    <div class="flash-message flash-info" style="margin-top: 20px;">
                        <i class="material-icons-round">info</i>
                        El dashboard principal es tu bandeja, donde podrás ver el estado actual de todas las solicitudes sin aplicarles cambios.
                    </div>
                </div>
            </div>

            <!-- Sección: Seguimiento -->
            <div id="seguimiento" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        2. BANDEJA DE SOLICITUDES
                    </span>
                    <p>En el módulo **Bandeja** puedes ver el historial global de operaciones, buscar una obra en específico y aplicar filtros básicos. Aquí verás el ciclo de cada trámite:</p>
                    
                    <table class="highlight" style="margin-top: 20px;">
                        <thead>
                            <tr>
                                <th>Estado</th>
                                <th>Significado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge-estado badge-PENDIENTE">PENDIENTE</span></td>
                                <td>La solicitud ha sido enviada y espera revisión de Logística.</td>
                            </tr>
                            <tr>
                                <td><span class="badge-estado badge-PROGRAMADA">PROGRAMADA</span></td>
                                <td>Logística ha asignado un vehículo y una fecha estimada de recolección.</td>
                            </tr>
                            <tr>
                                <td><span class="badge-estado badge-RECOLECTADA">RECOLECTADA</span></td>
                                <td>El transportista confirmó el retiro del material en obra.</td>
                            </tr>
                            <tr>
                                <td><span class="badge-estado badge-CANCELADA">CANCELADA</span></td>
                                <td>La solicitud fue anulada por logística o el cliente.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Sección: Reportes -->
            <div id="reportes" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        3. REPORTES
                    </span>
                    <p>En esta pestaña tendrás acceso a estadísticas agrupadas:</p>
                    <ul>
                        <li><i class="material-icons-round left tiny">check</i> Acceder al botón de visualizar por Cliente o Fecha.</li>
                        <li><i class="material-icons-round left tiny">check</i> Observar la consolidación de volúmenes de todo el histórico de despachos vs. pendientes.</li>
                    </ul>
                </div>
            </div>

            <!-- Sección: Perfil -->
            <div id="perfil" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        4. MI PERFIL Y SEGURIDAD
                    </span>
                    <p>Haz clic en tu nombre en la barra superior para acceder a tu perfil:</p>
                    <ul>
                        <li><i class="material-icons-round left tiny">check</i> Actualiza tu foto de perfil.</li>
                        <li><i class="material-icons-round left tiny">check</i> Cambia tu contraseña periódicamente para mantener tu cuenta segura.</li>
                        <li><i class="material-icons-round left tiny">check</i> Verifica que tu nombre y correo sean correctos.</li>
                    </ul>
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
