<div class="main-content">
    <div class="page-header">
        <h4>
            <i class="material-icons-round">menu_book</i>
            Manual de Usuario - Ejecutivo Comercial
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
                            <a href="#solicitud" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">add_circle</i>
                                Nueva Solicitud
                            </a>
                        </li>
                        <li class="collection-item" style="border: none; padding: 8px 0;">
                            <a href="#seguimiento" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">history</i>
                                Mis Solicitudes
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
                    <p>Bienvenido al sistema **GAIA**. Como Ejecutivo Comercial, tu función principal es gestionar las solicitudes de retorno de material de empaque de tus clientes asignados.</p>
                    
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
                        El dashboard principal te mostrará un resumen de tus solicitudes recientes y su estado actual.
                    </div>
                </div>
            </div>

            <!-- Sección: Nueva Solicitud -->
            <div id="solicitud" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        2. CREAR NUEVA SOLICITUD
                    </span>
                    <p>Para solicitar una recolección en una obra, sigue estos pasos:</p>
                    
                    <div style="margin-top: 20px;">
                        <ul class="collection" style="border: none;">
                            <li class="collection-item avatar">
                                <i class="material-icons-round circle red">location_on</i>
                                <span class="title"><b>Seleccionar Obra</b></span>
                                <p>Elige la obra desde el buscador. El sistema filtrará automáticamente los clientes y ubicaciones disponibles.</p>
                            </li>
                            <li class="collection-item avatar">
                                <i class="material-icons-round circle red">inventory_2</i>
                                <span class="title"><b>Datos de Recolección</b></span>
                                <p>Ingresa la cantidad aproximada de sacos (Ej: 120), el peso estimado en Kg y el volumen en m³.</p>
                            </li>
                            <li class="collection-item avatar">
                                <i class="material-icons-round circle red">photo_camera</i>
                                <span class="title"><b>Evidencia Fotográfica</b></span>
                                <p>Es obligatorio subir 2 fotos: Una de frente y otra de lado del material apilado para evaluar el volumen y condiciones.</p>
                            </li>
                            <li class="collection-item avatar">
                                <i class="material-icons-round circle red">contact_phone</i>
                                <span class="title"><b>Contacto en Obra</b></span>
                                <p>Proporciona el nombre y teléfono del responsable que entregará el material al transportista.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Sección: Seguimiento -->
            <div id="seguimiento" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        3. SEGUIMIENTO (MIS SOLICITUDES)
                    </span>
                    <p>En el módulo **"Mis Solicitudes"** puedes ver el historial y estado de cada trámite:</p>
                    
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
                                <td>Se ha asignado un vehículo y una fecha estimada de recolección.</td>
                            </tr>
                            <tr>
                                <td><span class="badge-estado badge-RECOLECTADA">RECOLECTADA</span></td>
                                <td>El transportista confirmó el retiro del material.</td>
                            </tr>
                            <tr>
                                <td><span class="badge-estado badge-CANCELADA">CANCELADA</span></td>
                                <td>La solicitud fue anulada por logística o a petición tuya.</td>
                            </tr>
                        </tbody>
                    </table>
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
