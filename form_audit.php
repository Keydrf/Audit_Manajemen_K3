<?php
include 'db.php';

// Jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
        tanggal_audit, nama_auditor, area_audit, elemen_diperiksa, kriteria,
        hasil, keterangan, potensi_bahaya, dampak, likelihood, severity,
        risk_level, tindakan_perbaikan, status_tindak_lanjut
    ) VALUES (
        '$tanggal_audit', '$nama_auditor', '$area_audit', '$elemen_diperiksa', '$kriteria',
        '$hasil', '$keterangan', '$potensi_bahaya', '$dampak', '$likelihood', '$severity',
        '$risk_level', '$tindakan_perbaikan', '$status_tindak_lanjut'
    )";

    if ($conn->query($sql)) {
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                <i class='bi bi-check-circle-fill me-2'></i>Data audit berhasil disimpan!
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
    } else {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                <i class='bi bi-x-circle-fill me-2'></i>Gagal menyimpan data: " . $conn->error . "
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Audit K3</title>
    <link rel="icon" type="image/png" href="https://betracomtraining.com/wp-content/uploads/2022/08/LOGO-K3-TRANSPARANT-2048x1965.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #a8e6cf 0%, #dcedc1 100%);
            --secondary-gradient: linear-gradient(135deg, #dcedc1 0%, #ffd3b6 100%);
            --success-gradient: linear-gradient(135deg, #88c9a1 0%, #a8e6cf 100%);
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

        .btn-view-list {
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

        .btn-view-list:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            color: #43a047;
            background: #f1f8f4;
        }

        .form-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #f0f0f0;
        }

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
        }

        .form-control:focus, .form-select:focus {
            border-color: #a8e6cf;
            box-shadow: 0 0 0 0.2rem rgba(168, 230, 207, 0.15);
        }

        .radio-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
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

        .btn-submit {
            background: var(--primary-gradient);
            border: none;
            padding: 16px 48px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 1.1rem;
            color: #2e7d32;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(168, 230, 207, 0.4);
            border: 2px solid #a8e6cf;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(168, 230, 207, 0.5);
            background: linear-gradient(135deg, #88c9a1 0%, #a8e6cf 100%);
            color: #2e7d32;
        }

        .alert {
            border-radius: 15px;
            border: none;
            padding: 16px 20px;
            font-weight: 500;
            margin-bottom: 25px;
        }

        .alert-success {
            background: linear-gradient(135deg, #a8e6cf 0%, #88c9a1 100%);
            color: #2e7d32;
        }

        .alert-danger {
            background: linear-gradient(135deg, #ffaaa5 0%, #ff8a80 100%);
            color: #c62828;
        }

        .section-title {
            color: #2e7d32;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #a8e6cf;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .header-section {
                padding: 20px;
            }

            .header-section h2 {
                font-size: 1.4rem;
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }

            .btn-view-list {
                width: 100%;
                margin-top: 15px;
            }

            .form-section {
                padding: 20px;
            }

            .btn-submit {
                width: 100%;
            }

            body::before,
            body::after {
                font-size: 10px;
                padding: 5px 10px;
            }

            .radio-group {
                justify-content: center;
            }

            .form-check {
                min-width: 50px;
                padding: 8px 12px;
            }
        }

        /* Custom Radio Button Style */
        .form-check-input[type="radio"] {
            width: 20px;
            height: 20px;
            border-width: 2px;
            border-color: #a8e6cf;
        }

        .form-check-input[type="radio"]:checked {
            background-color: #a8e6cf;
            border-color: #88c9a1;
        }

        /* Risk level colors for radio buttons */
        .risk-1 .form-check-input:checked { background-color: #a8e6cf; border-color: #88c9a1; }
        .risk-2 .form-check-input:checked { background-color: #88c9a1; border-color: #6abf8a; }
        .risk-3 .form-check-input:checked { background-color: #ffd3b6; border-color: #ffb896; }
        .risk-4 .form-check-input:checked { background-color: #ffaaa5; border-color: #ff8a80; }
        .risk-5 .form-check-input:checked { background-color: #ff8a80; border-color: #ff6b6b; }

        /* Form group styling */
        .form-group {
            margin-bottom: 1.5rem;
        }

        /* Required field indicator */
        .required::after {
            content: " *";
            color: #ff8a80;
        }

        /* Custom placeholder color */
        .form-control::placeholder {
            color: #a0aec0;
            font-size: 0.9rem;
        }

        /* Textarea resize restriction */
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        /* Animation for form sections */
        .form-section {
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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
                            <i class="bi bi-clipboard-check"></i>
                            Form Audit Manajemen K3
                        </h2>
                    </div>
                    <div class="col-lg-4 col-md-5 text-md-end">
                        <a href="list_audit.php" class="btn btn-view-list">
                            <i class="bi bi-table me-2"></i>Lihat List Audit
                        </a>
                    </div>
                </div>
            </div>

            <form method="POST" action="">
                <!-- Informasi Dasar -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="bi bi-info-circle"></i>
                        Informasi Dasar
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label required">
                                <i class="bi bi-calendar-event me-2"></i>Tanggal Audit
                            </label>
                            <input type="date" name="tanggal_audit" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label required">
                                <i class="bi bi-person-badge me-2"></i>Nama Auditor
                            </label>
                            <input type="text" name="nama_auditor" class="form-control" placeholder="Masukkan nama auditor" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label required">
                                <i class="bi bi-geo-alt me-2"></i>Area Audit
                            </label>
                            <input type="text" name="area_audit" class="form-control" placeholder="Masukkan area audit" required>
                        </div>
                    </div>
                </div>

                <!-- Detail Audit -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="bi bi-list-check"></i>
                        Detail Audit
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">
                                <i class="bi bi-search me-2"></i>Elemen yang Diperiksa
                            </label>
                            <input type="text" name="elemen_diperiksa" class="form-control" placeholder="Masukkan elemen yang diperiksa" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="bi bi-bookmark me-2"></i>Kriteria
                            </label>
                            <textarea name="kriteria" class="form-control" rows="2" placeholder="Masukkan kriteria audit"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="bi bi-check-circle me-2"></i>Hasil
                            </label>
                            <select name="hasil" class="form-select">
                                <option value="Sesuai">Sesuai</option>
                                <option value="Tidak Sesuai">Tidak Sesuai</option>
                                <option value="Kurang Sesuai">Kurang Sesuai</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="bi bi-card-text me-2"></i>Keterangan
                            </label>
                            <textarea name="keterangan" class="form-control" rows="2" placeholder="Masukkan keterangan"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Analisis Risiko -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="bi bi-exclamation-triangle"></i>
                        Analisis Risiko
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="bi bi-shield-exclamation me-2"></i>Potensi Bahaya
                            </label>
                            <input type="text" name="potensi_bahaya" class="form-control" placeholder="Masukkan potensi bahaya">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="bi bi-lightning me-2"></i>Dampak
                            </label>
                            <input type="text" name="dampak" class="form-control" placeholder="Masukkan dampak">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label required">
                                <i class="bi bi-graph-up me-2"></i>Likelihood (Kemungkinan)
                            </label>
                            <div class="radio-group">
                                <?php for ($i=1; $i<=5; $i++): ?>
                                    <div class="form-check risk-<?= $i ?>">
                                        <input class="form-check-input" type="radio" name="likelihood" id="likelihood<?= $i ?>" value="<?= $i ?>" required>
                                        <label class="form-check-label" for="likelihood<?= $i ?>"><?= $i ?></label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label required">
                                <i class="bi bi-speedometer2 me-2"></i>Severity (Keparahan)
                            </label>
                            <div class="radio-group">
                                <?php for ($i=1; $i<=5; $i++): ?>
                                    <div class="form-check risk-<?= $i ?>">
                                        <input class="form-check-input" type="radio" name="severity" id="severity<?= $i ?>" value="<?= $i ?>" required>
                                        <label class="form-check-label" for="severity<?= $i ?>"><?= $i ?></label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label required">
                                <i class="bi bi-bar-chart me-2"></i>Risk Level
                            </label>
                            <div class="radio-group">
                                <?php for ($i=1; $i<=5; $i++): ?>
                                    <div class="form-check risk-<?= $i ?>">
                                        <input class="form-check-input" type="radio" name="risk_level" id="risk_level<?= $i ?>" value="<?= $i ?>" required>
                                        <label class="form-check-label" for="risk_level<?= $i ?>"><?= $i ?></label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tindak Lanjut -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="bi bi-tools"></i>
                        Tindak Lanjut
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">
                                <i class="bi bi-wrench me-2"></i>Tindakan Perbaikan
                            </label>
                            <textarea name="tindakan_perbaikan" class="form-control" rows="3" placeholder="Masukkan tindakan perbaikan yang diperlukan"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="bi bi-hourglass-split me-2"></i>Status Tindak Lanjut
                            </label>
                            <select name="status_tindak_lanjut" class="form-select">
                                <option value="Belum Selesai">Belum Selesai</option>
                                <option value="Dalam Proses">Dalam Proses</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-submit">
                        <i class="bi bi-save me-2"></i>Simpan Data Audit
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>