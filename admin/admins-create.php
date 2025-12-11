<?php include 'includes/header.php'; ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div class="card-header">
            <h4 class="mb-4">Agregar Administrador
                <a href="admins.php" class="btn btn-primary float-end">Regresar</a>
            </h4>
        </div>

        <div class="card-body">
            <?php alert_message() ?>
            <form action="code.php" method="post">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="name">Nombre</label>
                        <input type="text" name="name" id="name" required class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email">Correo electronico</label>
                        <input type="email" name="email" id="email" required class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="password">Contraseña</label>
                        <input type="password" name="password" id="password" required class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone">Telefono</label>
                        <input type="text" name="phone" id="phone" required class="form-control">
                    </div>
                    <div class="col-md-3 mb-3 form-check">
                        <input type="checkbox" name="active" id="active" class="form-check-input">
                        <label class="form-check-label" for="active">Activo</label>
                    </div>
                    <div class="col-md-12 mb-3 text-end">
                        <button type="submit" name="saveAdmin" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>