<?php
include "../config/database.php";
header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

if ($method == "GET") {
    $result = mysqli_query($conn, "SELECT * FROM books");
    $data = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    echo json_encode([
        "status" => true,
        "data" => $data
    ]);
}

if ($method == "POST") {
    $input = json_decode(file_get_contents("php://input"), true);

    $judul = $input['judul'];
    $penulis = $input['penulis'];
    $kategori = $input['kategori_id'];
    $stok = $input['stok'];

    mysqli_query($conn,
      "INSERT INTO books VALUES (NULL,'$judul','$penulis',$kategori,$stok)"
    );

    echo json_encode([
        "status" => true,
        "message" => "Buku berhasil ditambahkan"
    ]);
}
