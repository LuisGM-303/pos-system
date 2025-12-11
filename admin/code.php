<?php

include '../config/function.php';
// var_dump($_POST);
// exit;
// var_dump($connection);
// exit;
if (isset($_POST['saveAdmin'])) {
    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);
    $phone = validate($_POST['phone']);
    $active = isset($_POST['active']) == true ? 1 : 0;

    if (!empty($name) && !empty($email) && !empty($password)) {
        $email_check = mysqli_query($connection, "SELECT * FROM admins WHERE email='$email'");
        if ($email_check) {
            if (mysqli_num_rows($email_check) > 0) {
                redirect('admins-create.php', 'El correo electrónico ya está en uso.');
            }
        }
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $password_hash,
            'phone' => $phone,
            'active' => $active,
        ];

        $result = insert('admins', $data);

        if($result) {
            redirect('admins.php', 'Administrador agregado exitosamente.');
        } else {
            redirect('admins-create.php', 'Error al agregar el administrador.');
        }
    } else {
        redirect('admins-create.php', 'Por favor complete todos los campos requeridos.');
    }
}
