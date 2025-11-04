<?php
include "db.php";

$tanggal_audit = $_POST['tanggal_audit'];
$nama_auditor = $_POST['nama_auditor'];
$area_audit = $_POST['area_audit'];
$elemen_diperiksa = $_POST['elemen_diperiksa'];
$kriteria = $_POST['kriteria'];
$hasil = $_POST['hasil'];
$keterangan = $_POST['keterangan'];
$potensi_bahaya = $_POST['potensi_bahaya'];
$dampak = $_POST['dampak'];
$likelihood = $_POST['likelihood'];
$severity = $_POST['severity'];
$risk_level = $_POST['risk_level'];
$tindakan_perbaikan = $_POST['tindakan_perbaikan'];
$status_tindak_lanjut = $_POST['status_tindak_lanjut'];

$sql = "INSERT INTO audit_k3 (
            tanggal_audit, nama_auditor, area_audit, elemen_diperiksa, kriteria, hasil, keterangan, 
            potensi_bahaya, dampak, likelihood, severity, risk_level, tindakan_perbaikan, status_tindak_lanjut
        ) VALUES (
            '$tanggal_audit', '$nama_auditor', '$area_audit', '$elemen_diperiksa', '$kriteria', '$hasil', '$keterangan',
            '$potensi_bahaya', '$dampak', '$likelihood', '$severity', '$risk_level', '$tindakan_perbaikan', '$status_tindak_lanjut'
        )";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Data audit berhasil disimpan!');window.location='list_audit.php';</script>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>
