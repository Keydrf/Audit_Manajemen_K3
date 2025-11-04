<?php
include 'db.php';

// Ambil semua data dari tabel audit_k3, urut ASC agar data baru tampil di bawah
$sql = "SELECT * FROM audit_k3 ORDER BY id_audit ASC";
$result = $conn->query($sql);

// Handle delete action
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_sql = "DELETE FROM audit_k3 WHERE id_audit = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $delete_id);
    
    if ($stmt->execute()) {
        // Redirect to refresh the page after deletion
        header("Location: list_audit.php");
        exit();
    } else {
        $error_message = "Gagal menghapus data: " . $conn->error;
    }
}

// Handle update action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_audit'])) {
    $id_audit = $_POST['id_audit'];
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

    $update_sql = "UPDATE audit_k3 SET 
        tanggal_audit = ?, 
        nama_auditor = ?, 
        area_audit = ?, 
        elemen_diperiksa = ?, 
        kriteria = ?,
        hasil = ?, 
        keterangan = ?, 
        potensi_bahaya = ?, 
        dampak = ?, 
        likelihood = ?, 
        severity = ?,
        risk_level = ?, 
        tindakan_perbaikan = ?, 
        status_tindak_lanjut = ?
        WHERE id_audit = ?";

    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("sssssssssiiissi", 
        $tanggal_audit, $nama_auditor, $area_audit, $elemen_diperiksa, $kriteria,
        $hasil, $keterangan, $potensi_bahaya, $dampak, $likelihood, $severity,
        $risk_level, $tindakan_perbaikan, $status_tindak_lanjut, $id_audit
    );

    if ($stmt->execute()) {
        $success_message = "Data audit berhasil diperbarui!";
        // Refresh the page
        header("Location: list_audit.php");
        exit();
    } else {
        $error_message = "Gagal memperbarui data: " . $conn->error;
    }
}

// Get data for editing
$edit_data = null;
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $edit_sql = "SELECT * FROM audit_k3 WHERE id_audit = ?";
    $stmt = $conn->prepare($edit_sql);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_result = $stmt->get_result();
    $edit_data = $edit_result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Audit K3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #a8e6cf 0%, #dcedc1 100%);
            --secondary-gradient: linear-gradient(135deg, #dcedc1 0%, #ffd3b6 100%);
            --grey-gradient: linear-gradient(135deg, #b2dfdb 0%, #80cbc4 100%);
            --pastel-green: #a8e6cf;
            --pastel-green-light: #dcedc1;
            --pastel-green-dark: #88c9a1;
            --pastel-orange: #ffd3b6;
            --pastel-yellow: #ffaaa5;
            --pastel-blue: #b2dfdb;
        }

        body {
            background: linear-gradient(135deg, #a8e6cf 0%, #dcedc1 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
            position: relative;
        }

        /* Watermark */
        body::before {
            content: 'Kelompok 4';
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 14px;
            color: rgba(0, 0, 0, 0.4);
            font-weight: 600;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.7);
            padding: 8px 16px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }

        body::after {
            content: 'Putri • Keysha • Haikal • Rama';
            position: fixed;
            bottom: 20px;
            left: 20px;
            font-size: 12px;
            color: rgba(0, 0, 0, 0.4);
            font-weight: 500;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.7);
            padding: 6px 14px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .main-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            border: none;
            backdrop-filter: blur(10px);
        }

        .header-section {
            background: var(--primary-gradient);
            border-radius: 25px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(168, 230, 207, 0.4);
            color: #2e7d32;
        }

        .header-section h2 {
            color: #2e7d32;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1.8rem;
        }

        .header-section h2 i {
            font-size: 2rem;
        }

        .btn-back {
            background: white;
            color: #2e7d32;
            border: 2px solid #a8e6cf;
            padding: 12px 24px;
            border-radius: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            color: #43a047;
            background: #f1f8f4;
        }

        .table-container {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .table {
            margin: 0;
            border-radius: 15px;
            overflow: hidden;
        }

        .table thead {
            background: var(--primary-gradient);
        }

        .table thead th {
            color: #2e7d32;
            font-weight: 600;
            border: none;
            padding: 15px 12px;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 12px;
            vertical-align: middle;
            font-size: 0.9rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: #f1f8f4;
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .badge-modern {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            letter-spacing: 0.3px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-success {
            background: linear-gradient(135deg, #a8e6cf 0%, #88c9a1 100%);
            color: #2e7d32;
        }

        .badge-warning {
            background: linear-gradient(135deg, #ffd3b6 0%, #ffaaa5 100%);
            color: #e65100;
        }

        .badge-danger {
            background: linear-gradient(135deg, #ffaaa5 0%, #ff8a80 100%);
            color: #c62828;
        }

        .badge-secondary {
            background: linear-gradient(135deg, #b2dfdb 0%, #80cbc4 100%);
            color: #00695c;
        }

        .alert-empty {
            background: linear-gradient(135deg, #a8e6cf 0%, #dcedc1 100%);
            color: #2e7d32;
            border: none;
            border-radius: 20px;
            padding: 30px;
            font-size: 1.1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .alert-empty i {
            font-size: 1.5rem;
        }

        .table-responsive {
            border-radius: 15px;
        }

        /* Scrollbar styling */
        .table-responsive::-webkit-scrollbar {
            height: 10px;
        }

        .table-responsive::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: #a8e6cf;
            border-radius: 10px;
        }

        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #88c9a1;
        }

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-radius: 12px;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-content h4 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
        }

        .stat-content p {
            margin: 0;
            font-size: 0.9rem;
            color: #718096;
        }

        @media (max-width: 768px) {
            .header-section {
                padding: 20px;
            }

            .header-section h2 {
                font-size: 1.3rem;
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }

            .btn-back {
                width: 100%;
                justify-content: center;
                margin-top: 15px;
            }

            .table-container {
                padding: 15px;
            }

            .table thead th {
                font-size: 0.8rem;
                padding: 10px 8px;
            }

            .table tbody td {
                font-size: 0.8rem;
                padding: 10px 8px;
            }

            .badge-modern {
                padding: 6px 12px;
                font-size: 0.75rem;
            }

            body::before,
            body::after {
                font-size: 10px;
                padding: 5px 10px;
            }

            .stat-item {
                flex-direction: column;
                text-align: center;
            }
        }

        /* Number badge */
        .num-badge {
            background: var(--primary-gradient);
            color: #2e7d32;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        /* Risk level colors - Pastel theme */
        .risk-1 { color: #a8e6cf; font-weight: 700; }
        .risk-2 { color: #88c9a1; font-weight: 700; }
        .risk-3 { color: #ffd3b6; font-weight: 700; }
        .risk-4 { color: #ffaaa5; font-weight: 700; }
        .risk-5 { color: #ff8a80; font-weight: 700; }

        /* Action buttons styling */
        .btn-action {
            padding: 8px 16px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            border: none;
            text-decoration: none;
        }

        .btn-edit {
            background: linear-gradient(135deg, #b2dfdb 0%, #80cbc4 100%);
            color: #00695c;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(128, 203, 196, 0.4);
            color: #00695c;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ffaaa5 0%, #ff8a80 100%);
            color: #c62828;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 138, 128, 0.4);
            color: #c62828;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        /* Modal styling */
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: var(--primary-gradient);
            border-radius: 20px 20px 0 0;
            color: #2e7d32;
            border-bottom: none;
            padding: 20px 30px;
        }

        .modal-body {
            padding: 30px;
            max-height: 70vh;
            overflow-y: auto;
        }

        .modal-footer {
            border-top: none;
            padding: 20px 30px;
        }

        .btn-confirm-delete {
            background: linear-gradient(135deg, #ffaaa5 0%, #ff8a80 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-cancel {
            background: linear-gradient(135deg, #b2dfdb 0%, #80cbc4 100%);
            color: #00695c;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-update {
            background: var(--primary-gradient);
            color: #2e7d32;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
        }

        /* Form styling in modal */
        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            margin-bottom: 15px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #a8e6cf;
            box-shadow: 0 0 0 0.2rem rgba(168, 230, 207, 0.15);
        }

        .radio-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .form-check {
            background: #f7fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 16px;
            margin: 0;
            transition: all 0.3s ease;
            cursor: pointer;
            flex: 1;
            min-width: 60px;
            text-align: center;
        }

        .form-check:hover {
            border-color: #a8e6cf;
            background: #edf2f7;
        }

        .form-check-input:checked + .form-check-label {
            color: #2e7d32;
            font-weight: 600;
        }

        .form-check-input:checked ~ * {
            border-color: #a8e6cf;
        }

        .section-title {
            color: #2e7d32;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #a8e6cf;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="main-card p-4 p-md-5">
            <div class="header-section">
                <div class="row align-items-center">
                    <div class="col-lg-8 col-md-7 mb-3 mb-md-0">
                        <h2>
                            <i class="bi bi-clipboard-data"></i>
                            List Audit Manajemen K3
                        </h2>
                    </div>
                    <div class="col-lg-4 col-md-5 text-md-end">
                        <a href="form_audit.php" class="btn-back">
                            <i class="bi bi-arrow-left-circle"></i>
                            Kembali ke Form
                        </a>
                    </div>
                </div>
            </div>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= $error_message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= $success_message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($result->num_rows > 0): ?>
                <!-- Statistics Cards -->
                <div class="stats-card mb-4">
                    <div class="row g-3">
                        <div class="col-md-3 col-sm-6">
                            <div class="stat-item">
                                <div class="stat-icon" style="background: linear-gradient(135deg, #a8e6cf 0%, #88c9a1 100%);">
                                    <i class="bi bi-clipboard-check"></i>
                                </div>
                                <div class="stat-content">
                                    <h4><?= $result->num_rows ?></h4>
                                    <p>Total Audit</p>
                                </div>
                            </div>
                        </div>
                        <?php 
                        $result_temp = $conn->query($sql);
                        $sesuai = $tidak_sesuai = $selesai = 0;
                        while ($row_temp = $result_temp->fetch_assoc()) {
                            if ($row_temp['hasil'] == 'Sesuai') $sesuai++;
                            if ($row_temp['hasil'] == 'Tidak Sesuai') $tidak_sesuai++;
                            if ($row_temp['status_tindak_lanjut'] == 'Selesai') $selesai++;
                        }
                        ?>
                        <div class="col-md-3 col-sm-6">
                            <div class="stat-item">
                                <div class="stat-icon" style="background: linear-gradient(135deg, #88c9a1 0%, #a8e6cf 100%);">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                                <div class="stat-content">
                                    <h4><?= $sesuai ?></h4>
                                    <p>Sesuai</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="stat-item">
                                <div class="stat-icon" style="background: linear-gradient(135deg, #ffaaa5 0%, #ff8a80 100%);">
                                    <i class="bi bi-x-circle"></i>
                                </div>
                                <div class="stat-content">
                                    <h4><?= $tidak_sesuai ?></h4>
                                    <p>Tidak Sesuai</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="stat-item">
                                <div class="stat-icon" style="background: linear-gradient(135deg, #b2dfdb 0%, #80cbc4 100%);">
                                    <i class="bi bi-check2-all"></i>
                                </div>
                                <div class="stat-content">
                                    <h4><?= $selesai ?></h4>
                                    <p>Selesai</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>
                                        <i class="bi bi-calendar-event me-2"></i>Tanggal
                                    </th>
                                    <th>
                                        <i class="bi bi-person-badge me-2"></i>Auditor
                                    </th>
                                    <th>
                                        <i class="bi bi-geo-alt me-2"></i>Area
                                    </th>
                                    <th>
                                        <i class="bi bi-search me-2"></i>Elemen Diperiksa
                                    </th>
                                    <th class="text-center">
                                        <i class="bi bi-check-circle me-2"></i>Hasil
                                    </th>
                                    <th>
                                        <i class="bi bi-shield-exclamation me-2"></i>Potensi Bahaya
                                    </th>
                                    <th>
                                        <i class="bi bi-lightning me-2"></i>Dampak
                                    </th>
                                    <th class="text-center">
                                        <i class="bi bi-graph-up me-2"></i>L
                                    </th>
                                    <th class="text-center">
                                        <i class="bi bi-speedometer2 me-2"></i>S
                                    </th>
                                    <th class="text-center">
                                        <i class="bi bi-bar-chart me-2"></i>Risk
                                    </th>
                                    <th class="text-center">
                                        <i class="bi bi-hourglass-split me-2"></i>Status
                                    </th>
                                    <th class="text-center">
                                        <i class="bi bi-gear me-2"></i>Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $result->data_seek(0); // Reset pointer
                                $no = 1; 
                                while ($row = $result->fetch_assoc()): 
                                ?>
                                    <tr>
                                        <td class="text-center">
                                            <span class="num-badge"><?= $no++ ?></span>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($row['tanggal_audit'])) ?></td>
                                        <td><strong><?= htmlspecialchars($row['nama_auditor']) ?></strong></td>
                                        <td><?= htmlspecialchars($row['area_audit']) ?></td>
                                        <td><?= htmlspecialchars($row['elemen_diperiksa']) ?></td>
                                        <td class="text-center">
                                            <?php if ($row['hasil'] == 'Sesuai'): ?>
                                                <span class="badge-modern badge-success">
                                                    <i class="bi bi-check-circle-fill"></i>Sesuai
                                                </span>
                                            <?php elseif ($row['hasil'] == 'Kurang Sesuai'): ?>
                                                <span class="badge-modern badge-warning">
                                                    <i class="bi bi-exclamation-triangle-fill"></i>Kurang Sesuai
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-modern badge-danger">
                                                    <i class="bi bi-x-circle-fill"></i>Tidak Sesuai
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($row['potensi_bahaya']) ?></td>
                                        <td><?= htmlspecialchars($row['dampak']) ?></td>
                                        <td class="text-center">
                                            <strong class="risk-<?= $row['likelihood'] ?>"><?= $row['likelihood'] ?></strong>
                                        </td>
                                        <td class="text-center">
                                            <strong class="risk-<?= $row['severity'] ?>"><?= $row['severity'] ?></strong>
                                        </td>
                                        <td class="text-center">
                                            <strong class="risk-<?= $row['risk_level'] ?>"><?= $row['risk_level'] ?></strong>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($row['status_tindak_lanjut'] == 'Selesai'): ?>
                                                <span class="badge-modern badge-success">
                                                    <i class="bi bi-check-circle-fill"></i>Selesai
                                                </span>
                                            <?php elseif ($row['status_tindak_lanjut'] == 'Dalam Proses'): ?>
                                                <span class="badge-modern badge-warning">
                                                    <i class="bi bi-hourglass-split"></i>Dalam Proses
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-modern badge-secondary">
                                                    <i class="bi bi-clock-fill"></i>Belum Selesai
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="action-buttons">
                                                <button type="button" class="btn-action btn-edit" data-bs-toggle="modal" data-bs-target="#editModal" 
                                                    data-id="<?= $row['id_audit'] ?>"
                                                    data-tanggal="<?= $row['tanggal_audit'] ?>"
                                                    data-auditor="<?= htmlspecialchars($row['nama_auditor']) ?>"
                                                    data-area="<?= htmlspecialchars($row['area_audit']) ?>"
                                                    data-elemen="<?= htmlspecialchars($row['elemen_diperiksa']) ?>"
                                                    data-kriteria="<?= htmlspecialchars($row['kriteria']) ?>"
                                                    data-hasil="<?= $row['hasil'] ?>"
                                                    data-keterangan="<?= htmlspecialchars($row['keterangan']) ?>"
                                                    data-bahaya="<?= htmlspecialchars($row['potensi_bahaya']) ?>"
                                                    data-dampak="<?= htmlspecialchars($row['dampak']) ?>"
                                                    data-likelihood="<?= $row['likelihood'] ?>"
                                                    data-severity="<?= $row['severity'] ?>"
                                                    data-risk="<?= $row['risk_level'] ?>"
                                                    data-tindakan="<?= htmlspecialchars($row['tindakan_perbaikan']) ?>"
                                                    data-status="<?= $row['status_tindak_lanjut'] ?>">
                                                    <i class="bi bi-pencil-fill"></i>Edit
                                                </button>
                                                <button type="button" class="btn-action btn-delete" data-bs-toggle="modal" data-bs-target="#deleteModal" 
                                                    data-id="<?= $row['id_audit'] ?>" 
                                                    data-auditor="<?= htmlspecialchars($row['nama_auditor']) ?>" 
                                                    data-area="<?= htmlspecialchars($row['area_audit']) ?>">
                                                    <i class="bi bi-trash-fill"></i>Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert-empty">
                    <i class="bi bi-inbox"></i>
                    Belum ada data audit yang tersimpan
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Konfirmasi Hapus Data
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data audit ini?</p>
                    <div class="alert alert-warning">
                        <strong>Auditor:</strong> <span id="deleteAuditor"></span><br>
                        <strong>Area:</strong> <span id="deleteArea"></span>
                    </div>
                    <p class="text-danger"><small>Tindakan ini tidak dapat dibatalkan!</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </button>
                    <a href="#" id="confirmDelete" class="btn-confirm-delete">
                        <i class="bi bi-trash-fill me-2"></i>Ya, Hapus
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Data Audit
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="id_audit" id="editId">
                        <input type="hidden" name="update_audit" value="1">

                        <!-- Informasi Dasar -->
                        <div class="section-title">
                            <i class="bi bi-info-circle"></i>
                            Informasi Dasar
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Tanggal Audit</label>
                                <input type="date" name="tanggal_audit" id="editTanggal" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nama Auditor</label>
                                <input type="text" name="nama_auditor" id="editAuditor" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Area Audit</label>
                                <input type="text" name="area_audit" id="editArea" class="form-control" required>
                            </div>
                        </div>

                        <!-- Detail Audit -->
                        <div class="section-title mt-4">
                            <i class="bi bi-list-check"></i>
                            Detail Audit
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Elemen yang Diperiksa</label>
                                <input type="text" name="elemen_diperiksa" id="editElemen" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kriteria</label>
                                <textarea name="kriteria" id="editKriteria" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hasil</label>
                                <select name="hasil" id="editHasil" class="form-select">
                                    <option value="Sesuai">Sesuai</option>
                                    <option value="Tidak Sesuai">Tidak Sesuai</option>
                                    <option value="Kurang Sesuai">Kurang Sesuai</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Keterangan</label>
                                <textarea name="keterangan" id="editKeterangan" class="form-control" rows="2"></textarea>
                            </div>
                        </div>

                        <!-- Analisis Risiko -->
                        <div class="section-title mt-4">
                            <i class="bi bi-exclamation-triangle"></i>
                            Analisis Risiko
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Potensi Bahaya</label>
                                <input type="text" name="potensi_bahaya" id="editBahaya" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Dampak</label>
                                <input type="text" name="dampak" id="editDampak" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Likelihood</label>
                                <div class="radio-group">
                                    <?php for ($i=1; $i<=5; $i++): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="likelihood" id="editLikelihood<?= $i ?>" value="<?= $i ?>">
                                            <label class="form-check-label" for="editLikelihood<?= $i ?>"><?= $i ?></label>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Severity</label>
                                <div class="radio-group">
                                    <?php for ($i=1; $i<=5; $i++): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="severity" id="editSeverity<?= $i ?>" value="<?= $i ?>">
                                            <label class="form-check-label" for="editSeverity<?= $i ?>"><?= $i ?></label>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Risk Level</label>
                                <div class="radio-group">
                                    <?php for ($i=1; $i<=5; $i++): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="risk_level" id="editRisk<?= $i ?>" value="<?= $i ?>">
                                            <label class="form-check-label" for="editRisk<?= $i ?>"><?= $i ?></label>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Tindak Lanjut -->
                        <div class="section-title mt-4">
                            <i class="bi bi-tools"></i>
                            Tindak Lanjut
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label">Tindakan Perbaikan</label>
                                <textarea name="tindakan_perbaikan" id="editTindakan" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status Tindak Lanjut</label>
                                <select name="status_tindak_lanjut" id="editStatus" class="form-select">
                                    <option value="Belum Selesai">Belum Selesai</option>
                                    <option value="Dalam Proses">Dalam Proses</option>
                                    <option value="Selesai">Selesai</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </button>
                        <button type="submit" class="btn-update">
                            <i class="bi bi-check-circle me-2"></i>Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Delete confirmation modal
        document.addEventListener('DOMContentLoaded', function() {
            const deleteModal = document.getElementById('deleteModal');
            const deleteAuditor = document.getElementById('deleteAuditor');
            const deleteArea = document.getElementById('deleteArea');
            const confirmDelete = document.getElementById('confirmDelete');
            
            deleteModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const auditId = button.getAttribute('data-id');
                const auditor = button.getAttribute('data-auditor');
                const area = button.getAttribute('data-area');
                
                deleteAuditor.textContent = auditor;
                deleteArea.textContent = area;
                confirmDelete.href = `?delete_id=${auditId}`;
            });

            // Edit modal
            const editModal = document.getElementById('editModal');
            editModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                
                // Set values from data attributes
                document.getElementById('editId').value = button.getAttribute('data-id');
                document.getElementById('editTanggal').value = button.getAttribute('data-tanggal');
                document.getElementById('editAuditor').value = button.getAttribute('data-auditor');
                document.getElementById('editArea').value = button.getAttribute('data-area');
                document.getElementById('editElemen').value = button.getAttribute('data-elemen');
                document.getElementById('editKriteria').value = button.getAttribute('data-kriteria');
                document.getElementById('editHasil').value = button.getAttribute('data-hasil');
                document.getElementById('editKeterangan').value = button.getAttribute('data-keterangan');
                document.getElementById('editBahaya').value = button.getAttribute('data-bahaya');
                document.getElementById('editDampak').value = button.getAttribute('data-dampak');
                document.getElementById('editTindakan').value = button.getAttribute('data-tindakan');
                document.getElementById('editStatus').value = button.getAttribute('data-status');

                // Set radio buttons
                const likelihood = button.getAttribute('data-likelihood');
                const severity = button.getAttribute('data-severity');
                const risk = button.getAttribute('data-risk');

                if (likelihood) document.getElementById('editLikelihood' + likelihood).checked = true;
                if (severity) document.getElementById('editSeverity' + severity).checked = true;
                if (risk) document.getElementById('editRisk' + risk).checked = true;
            });
        });
    </script>
</body>
</html>