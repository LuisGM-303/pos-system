<?php

session_start();

require 'database.php';

function validate($input_data)
{
    global $connection;

    //$input_data=(string)$input_data;

    $validated_data = mysqli_real_escape_string($connection, $input_data);
    return trim($validated_data);
}

function redirect($url, $status)
{
    $_SESSION['status'] = $status;
    header("Location: {$url}");
    exit(0);
}

function alert_message()
{
    if (isset($_SESSION['status'])) {

        echo "
        <div class='alert alert-warning alert-dismissible fade show' role='alert'>
            <h6>{$_SESSION['status']}</h6>
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";

        unset($_SESSION['status']);
    }
}

function insert($table_name, $data)
{
    global $connection;

    $table = validate($table_name);

    $columns = array_keys($data);
    $values = array_values($data);

    $final_column = implode(", ", $columns);
    $final_values = "'" . implode("', '", $values) . "'";

    $query = "INSERT INTO $table ($final_column) VALUES ($final_values)";
    $result = mysqli_query($connection, $query);
    return $result;
}

function update($table_name, $id, $data)
{
    global $connection;

    $table = validate($table_name);
    $id = validate($id);

    $update_data_string = "";
    foreach ($data as $column => $value) {
        $update_data_string .= $column . '=' . "'$value',";
    }

    $final_update_data = substr(trim($update_data_string), 0, -1);

    $query = "UPDATE $table SET $final_update_data WHERE id='$id'";
    $result = mysqli_query($connection, $query);
    return $result;
}

function get_all($table_name, $status = null)
{
    global $connection;

    $table = validate($table_name);
    $status = $status !== null ? validate($status) : null;

    if ($status == 'status') {
        $query = "SELECT * FROM $table WHERE status='0'";
    } else {
        $query = "SELECT * FROM $table";
    }
    return mysqli_query($connection, $query);
}

function get_by_id($table_name, $id)
{
    global $connection;

    $table = validate($table_name);
    $id = validate($id);

    $query = "SELECT * FROM $table WHERE id=$id LIMIT 1";
    $result = mysqli_query($connection, $query);

    if ($result) {
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $response = [
                'status' => 200,
                'data' => $row,
                'message' => 'Registro encontrado'
            ];
        } else {
            $response = [
                'status' => 404,
                'message' => 'Registro no encontrado'
            ];
            return $response;
        }
    }
}
