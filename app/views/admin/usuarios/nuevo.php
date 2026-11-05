<?php require_once __DIR__ . '/../../layouts/header.php'; ?>
<div class="card p-3">
    <h3>REGISTRAR USUARIO</h3>
    <form action="<?= BASE_URL ?>/admin/usuarios/guardar" method="post">
        <div class="row">
            <div class="col-md-4 form-group">
                <label for="rol">ROL :</label>
                <select class="form-control" name="rol" id="rol" required>
                    <option value="">SELECCIONE UN ROL</option>
                    <?php
                    foreach ($roles as $rol) {
                        echo '<option value="' . $rol['id'] . '">' . $rol['nombre'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 form-group">
                <label for="nombre">NOMBRE :</label>
                <input type="text" class="form-control" name="nombre" id="nombre" maxlength="40" required>
            </div>
            <div class="col-md-4 form-group">
                <label for="apellidos">APELLIDOS :</label>
                <input type="text" class="form-control" name="apellidos" id="apellidos" maxlength="80" required>
            </div>
            <div class="col-md-4 form-group">
                <label for="email">CORREO ELECTRÓNICO :</label>
                <input type="email" class="form-control" name="email" id="email" maxlength="150" required>
            </div>
            <div class="col-md-4 form-group">
                <label for="password">CONTRASEÑA :</label>
                <input type="password" class="form-control" name="password" id="password" required>
            </div>
            <div class="col-md-4 form-group">
                <label for="telefono">TELÉFONO :</label>
                <input type="text" class="form-control" name="telefono" id="telefono" maxlength="20">
            </div>
        </div>
        <div class="card-footer" style="text-align:center;">
            <a href="<?= BASE_URL ?>/admin/usuarios" class="btn btn-danger"><i class="fas fa-times"></i> CANCELAR</a>
            <button class="btn btn-primary" type="reset"><i class="fas fa-trash"></i> LIMPIAR</button>
            <button class="btn btn-success" type="submit"><i class="fas fa-save"></i> GUARDAR</button>
        </div>
    </form>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
