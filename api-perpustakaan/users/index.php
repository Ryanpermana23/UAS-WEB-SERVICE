<?php
include "../config/database.php";
header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

if ($method == "GET") {
    $q = mysqli_query($conn, "SELECT id,nama,email,role FROM users");
    $data = [];

    while ($row = mysqli_fetch_assoc($q)) {
        $data[] = $row;
    }

    echo json_encode($data);
}

if ($method == "POST") {
    $input = json_decode(file_get_contents("php://input"), true);

    $nama = $input['nama'];
    $email = $input['email'];
    $password = md5($input['password']);
    $role = $input['role'];

    mysqli_query($conn,
      "INSERT INTO users VALUES (NULL,'$nama','$email','$password','$role')"
    );

    echo json_encode([
        "message" => "User berhasil ditambahkan"
    ]);
}
