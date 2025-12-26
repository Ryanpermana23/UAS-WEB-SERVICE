<?php
include "../config/database.php";
header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

if ($method == "GET") {
    $q = mysqli_query($conn, "SELECT id,user_id,tanggal_pinjam,tanggal_kembali,status FROM loans");
    $data = [];

    while ($row = mysqli_fetch_assoc($q)) {
        $data[] = $row;
    }

    echo json_encode($data);
}

if ($method == "POST") {
    $input = json_decode(file_get_contents("php://input"), true);

    $user_id = $input['user_id'];
    $tanggal_pinjam = $input['tanggal_pinjam'];
    $tanggal_kembali = md5($input['tanggal_kembali']);
    $status = $input['status'];

    mysqli_query($conn,
      "INSERT INTO users VALUES (NULL,'$user_id','$tanggal_pinjam','$tanggal_kembali','$status')"
    );

    echo json_encode([
        "message" => "loans berhasil ditambahkan"
    ]);
}
