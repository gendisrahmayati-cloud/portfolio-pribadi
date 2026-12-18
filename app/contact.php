
<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pesan = trim($_POST["pesan"] ?? "");

    if ($nama === "" || $email === "" || $pesan === "") {
        die("Semua kolom harus diisi.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Format email tidak valid.");
    }

    $stmt = $conn->prepare(
        "INSERT INTO pesan (nama, email, pesan)
         VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $nama, $email, $pesan);

    if ($stmt->execute()) {
        echo "<h2>Pesan berhasil dikirim!</h2>";
        echo "<a href='index.php'>Kembali ke Portfolio</a>";
    } else {
        echo "Pesan gagal disimpan.";
    }

    $stmt->close();
    $conn->close();

} else {
    header("Location: index.php");
    exit;
}

?>