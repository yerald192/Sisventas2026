<?php require __DIR__ . '/../../layouts/header.php'; ?>
<div class="card p-2">
    <h3>Lista de usuarios</h3>
    <br>
    <a href="<?= BASE_URL ?>/admin/usuarios/nuevo" class="btn btn-success col-2"> Nuevo </a>
    <table class="table-bordered m-3">
        <thead>
            <tr style="text-align: center;">
                <th>Nro</th>
                <th>Rol</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $contador = 0;
            foreach ($usuarios as $usuario) {
                $contador += 1; ?>
                <tr>                     
                    <td><?php echo $contador; ?></td>
                    <td><?php echo $usuario['rol_nombre']; ?></td>
                    <td><?php echo $usuario['nombre']; ?></td>
                    <td><?php echo $usuario['apellidos']; ?></td>
                    <td><?php echo $usuario['email']; ?></td>
                    <td><?php echo $usuario['telefono'] ?? '-'; ?></td>
                    <td style="text-align: center;">
                        <?= $usuario['activo'] == 1 ? 'Activo ✅' : 'Inactivo 🚫'; ?>
                    </td>
                    <td class="p-2" style="text-align: center;">
                        <a class="btn btn-outline-primary" title="Editar" href="<?= BASE_URL ?>/admin/usuarios/editar/<?= $usuario['id']; ?>"><i class="fa fa-edit"></i></a>
                        <a class="btn btn-outline-danger" title="Eliminar" href="<?= BASE_URL ?>/admin/usuarios/eliminar/<?= $usuario['id']; ?>" onclick="return confirm('¿Estás seguro de eliminar el usuario?')" data-sigi-confirm><i class="fa fa-trash"></i></a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>