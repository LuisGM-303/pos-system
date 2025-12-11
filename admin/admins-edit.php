<?php include 'includes/header.php'; ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div class="card-header">
            <h4 class="mb-4">Editar Administrador
                <a href="admins.php" class="btn btn-primary float-end">Regresar</a>
            </h4>
        </div>

        <div class="card-body">
            <?php alert_message() ?>
            <form action="code.php" method="post">
                <?php
                if (isset($_GET['id'])) {
                    if ($_GET['id'] != "") {
                        $admin_id = $_GET['id'];
                    } else {
                        echo "<h5>Registro no encontrado</h5>";
                        return false;
                    }
                } else {
                    echo "<h5>No se ha proporcionado ningún identificador en los parámetros.</h5>";
                    return false;
                }
                $admin_data = get_by_id('admins', $admin_id);
                var_dump($admin_id);
                var_dump($admin_data);
                exit;
                if ($admin_data) {
                    if ($admin_data['status'] == 200) {
                ?>
                <input type="text" name="admin_id" value="<?= $admin_data['data']['id'] ?>">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="name">Nombre</label>
                                <input type="text" name="name" id="name" value="<?= $admin_data['data']['name'] ?>" required class="form-control">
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
                <?php
                    } else {
                        echo "<h5>{$admin_data['message']}</h5>";
                    }
                }
                ?>

            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>