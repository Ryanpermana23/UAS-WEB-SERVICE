<?php
include "../config/database.php";
header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

if ($method == "GET") {
    $q = mysqli_query($conn, "SELECT id,nama_kategori FROM categories");
    $data = [];

    while ($row = mysqli_fetch_assoc($q)) {
        $data[] = $row;
    }

    echo json_encode($data);
}

if ($method == "POST") {
    $input = json_decode(file_get_contents("php://input"), true);

    $id = $input['id'];
    $nama_kategori = $input['nama_kategori'];

    mysqli_query($conn,
      "INSERT INTO categories VALUES (NULL,'$id','$nama_kategori')"
    );

    echo json_encode([
        "message" => "loans berhasil ditambahkan"
    ]);
}
