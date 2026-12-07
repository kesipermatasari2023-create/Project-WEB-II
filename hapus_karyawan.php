<?php

require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_var(
    $_POST["id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id) {
    exit("ID karyawan tidak valid.");
}

$stmt = $conn->prepare(
    "DELETE FROM karyawan WHERE id = ?"
);

$stmt->bind_param("i", $id);

try {

    $stmt->execute();

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() == 1451) {
        exit(
            "Karyawan memiliki riwayat penggajian "
            . "dan tidak dapat dihapus."
        );
    }

    throw $e;

}

header("Location: index.php");
exit;

?>