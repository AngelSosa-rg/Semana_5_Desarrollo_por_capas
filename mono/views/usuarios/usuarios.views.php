<?php require_once('../html/head2.php');
require_once('../../config/sesiones.php');  ?>
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">RegAsis /</span> Usuarios</h4>

<div class="card">
    <button type="button" class="btn btn-outline-secondary" onclick="roles()" 
    data-bs-toggle="modal" data-bs-target="#ModalUsuarios">Nuevo Usuario</button>
    <h5 class="card-header">Lista de Usuarios</h5>
    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre de Usuario</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0" id="ListaUsuarios">

            </tbody>
        </table>
    </div>
</div>

<div class="modal" tabindex="-1" id="ModalUsuarios">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloModal"> Nuevo Usuario </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="form_usuarios" method="post">
                <input type="hidden" name="idUsuarios" id="idUsuarios">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="Nombres">Nombres</label>
                        <input type="text" name="NombreUsuario" id="NombreUsuario" class="form-control" placeholder="Ingrese sus nombres" required>
                    </div>
                    <div class="form-group">
                        <label for="RolId">Rol</label>
                        <select id="id_rol" name="id_rol" class="form-control">
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="contrasenia">Contraseña</label>
                        <input type="password" name="contrasenia" id="contrasenia" class="form-control" placeholder="**********" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once('../html/scripts2.php') ?>
<script src="./usuarios.js"></script>
