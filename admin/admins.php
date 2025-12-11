<?php include 'includes/header.php'; ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div class="card-header">
            <h4 class="mb-4">Admins/Staff
                <a href="admins-create.php" class="btn btn-primary float-end">Agregar Administrador</a>
            </h4>
        </div>

        <div class="card-body">
            <?php alert_message() ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo electronico</th>
                            <th>Teléfono</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $admins = get_all('admins');
                        if (mysqli_num_rows($admins) > 0) {

                        ?>
                            <?php foreach ($admins as $admin) : ?>
                                <tr>
                                    <td><?= $admin['id'] ?></td>
                                    <td><?= $admin['name'] ?></td>
                                    <td><?= $admin['email'] ?></td>
                                    <td><?= $admin['phone'] ?></td>
                                    <td>
                                        <a href="admins-edit.php?id=<?= $admin['id'] ?>" class="btn btn-success btn-sm">Editar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        <?php
                        } else {
        ?>
            <tr>
                <td colspan="4">Sin registros</td>
            </tr>
        <?php } ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>