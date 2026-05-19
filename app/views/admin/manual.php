<div class="main-content">
    <div class="page-header">
        <h4>
            <i class="material-icons-round">menu_book</i>
            Manual de Usuario - Administrador
        </h4>
        <p class="grey-text text-darken-1">Aprende a gestionar todas las entidades clave del sistema GAIA.</p>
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
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">admin_panel_settings</i>
                                Resumen de Rol
                            </a>
                        </li>
                        <li class="collection-item" style="border: none; padding: 8px 0;">
                            <a href="#usuarios" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">manage_accounts</i>
                                Usuarios
                            </a>
                        </li>
                        <li class="collection-item" style="border: none; padding: 8px 0;">
                            <a href="#entidades" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">business</i>
                                Clientes y Obras
                            </a>
                        </li>
                        <li class="collection-item" style="border: none; padding: 8px 0;">
                            <a href="#logistica" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">local_shipping</i>
                                Vehículos y Destinos
                            </a>
                        </li>
                        <li class="collection-item" style="border: none; padding: 8px 0;">
                            <a href="#perfil" style="color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                                <i class="material-icons-round" style="font-size: 1.2rem; color: var(--primary-color);">security</i>
                                Configuración y Seguridad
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
                        1. RESUMEN DEL ROL ADMINISTRADOR
                    </span>
                    <p>Bienvenido al módulo de control maestro de **GAIA**. Como Administrador, posees acceso total a la parametrización estructural del sistema.</p>
                    <p style="margin-top: 10px;">Tu objetivo primario no es la gestión de solicitudes diarias, sino **mantener las bases de datos maestras actualizadas** (vehículos, obras, clientes, personal operativo) para que los comerciales y el equipo de logística trabajen sin interrupciones.</p>
                    
                    <div class="flash-message flash-info" style="margin-top: 20px;">
                        <i class="material-icons-round">info</i>
                        Cualquier registro que elimines puede tener impacto en el historial de reportes. Si un cliente u obra ya no opera, es preferible "Inactivarlo" en lugar de eliminarlo completamente.
                    </div>
                </div>
            </div>

            <!-- Sección: Usuarios -->
            <div id="usuarios" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        2. GESTIÓN DE USUARIOS
                    </span>
                    <p>El módulo de **Usuarios** permite otorgar o revocar el acceso a tus colaboradores.</p>
                    
                    <ul class="collection" style="border: none; margin-top:20px;">
                        <li class="collection-item avatar">
                            <i class="material-icons-round circle red">person_add</i>
                            <span class="title"><b>Crear Nuevos Accesos</b></span>
                            <p>Haz clic en "Nuevo Usuario". Asigna Nombre, Correo y una Contraseña temporal. Recuerda que al seleccionar el rol "Comercial", debes vincular a ese usuario con una Empresa/Cliente específico.</p>
                        </li>
                        <li class="collection-item avatar">
                            <i class="material-icons-round circle red">password</i>
                            <span class="title"><b>Reinicio de Contraseñas</b></span>
                            <p>Si alguien olvida su clave, puedes buscar su nombre en el listado, darle al botón <i class="material-icons-round tiny">edit</i> Editar y colocar una nueva contraseña. (Dejarlo en blanco mantiene la clave actual invisible).</p>
                        </li>
                        <li class="collection-item avatar">
                            <i class="material-icons-round circle red">block</i>
                            <span class="title"><b>Desactivar Personal</b></span>
                            <p>Si un colaborador se retira de la compañía, usa "Editar" y cambia su estado a "Inactivo". Conservará todo su histórico pero no podrá iniciar sesión.</p>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Sección: Clientes y Obras -->
            <div id="entidades" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        3. CLIENTES Y OBRAS
                    </span>
                    <p>El portal cuenta con dependencias: No puedes tener obras sin asignarles un cliente.</p>
                    
                    <div style="margin-top: 20px;">
                        <h6><b>Clientes:</b></h6>
                        <ol>
                            <li>Ve a la pestaña <b>Clientes</b>.</li>
                            <li>Ingresa un nuevo registro con el NIT y la Razón Social de la empresa a la que se le recogerán empaques.</li>
                        </ol>
                        <h6 style="margin-top:16px;"><b>Obras:</b></h6>
                        <ol>
                            <li>Dirígete a <b>Obras</b> y localiza el botón mapa si requieres precisión geográfica.</li>
                            <li>Selecciona a qué "Cliente" le pertenece este punto de recolección.</li>
                            <li>Asigna un "Código" a la obra. Este código es **crucial** porque es el que los ayudantes de obra digitarán en el portal público para reportar el material sin usar contraseñas.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Sección: Logística -->
            <div id="logistica" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        4. VEHÍCULOS Y UNIDADES OPERATIVAS
                    </span>
                    <p>Estos módulos controlan la flota física con la que Cementos Tequendama ejecuta los retornos.</p>
                    
                    <ul class="collection" style="margin-top: 20px;">
                        <li class="collection-item">
                            <b>Vehículos:</b> Registra las placas, define qué tipo y capacidad tienen. Si un camión va a mantenimiento, debes poner su estado en "Inactivo" para que el Optimizador de Logística no lo asigne a rutas nuevas.
                        </li>
                        <li class="collection-item">
                            <b>Unidades Operativas:</b> También conocidos como destinos (Ej: Plantas de Cemento o Plantas de Reciclaje externas). Se usan como punto final de entrega. Ubícalas arrastrando el marcador rojo en el mapa para el cálculo de distancias automáticas.
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Sección: Seguridad -->
            <div id="perfil" class="card scrollspy">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 900; color: var(--primary-color);">
                        5. CONFIGURACIÓN Y SEGURIDAD
                    </span>
                    <p>Desde la esquina superior derecha, tu perfil:</p>
                    <ol>
                        <li><b>Modificar Datos:</b> Mantén actualizado tu propio buzón de correo.</li>
                        <li><b>Auditoría:</b> Todas las configuraciones críticas quedan en la base de datos central bajo el esquema de seguridad actual.</li>
                    </ol>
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
