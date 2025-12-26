<?php
include "../config/database.php";
header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

if ($method == "GET") {
    $q = mysqli_query($conn, "SELECT id,loan_id,book_id,jumlah FROM loan_details");
    $data = [];

    while ($row = mysqli_fetch_assoc($q)) {
        $data[] = $row;
    }

    echo json_encode($data);
}

if ($method == "POST") {
    $input = json_decode(file_get_contents("php://input"), true);

    $id = $input['id'];
    $loan_id = $input['loan_id'];
    $book_id = $input['book_id'];
    $jumlah = $input['jumlah'];

    mysqli_query($conn,
      "INSERT INTO loan_details VALUES (NULL,'$id','$loan_id','$book_id','$jumlah')"
    );

    echo json_encode([
        "message" => "loans berhasil ditambahkan"
    ]);
}
