<?php
    $username = "";
    $password = "";
    $mataKuliah = "";
    $nilaiInput = "";
    $nilai = 0;
    $hasil = false;
    $errors = [];

    $predikat = "";
    $keterangan = "";
    $status = "";
    $statusClass = "";

    $daftarMataKuliah = [
        "DM"  => "DM (Digital Marketing)",
        "PPL" => "PPL (Pengembangan Perangkat Lunak)"
    ];

    function formatNilai($nilai) {
        $hasil = number_format($nilai, 2, ",", ".");
        $hasil = rtrim($hasil, "0");
        $hasil = rtrim($hasil, ",");
        return $hasil;
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
        $password = isset($_POST["password"]) ? $_POST["password"] : "";
        $mataKuliah = isset($_POST["mata_kuliah"]) ? $_POST["mata_kuliah"] : "";
        $nilaiInput = isset($_POST["nilai"]) ? trim($_POST["nilai"]) : "";
        $nilaiInput = str_replace(",", ".", $nilaiInput);

        if ($username === "") {
            $errors[] = "Username wajib diisi.";
        }

        if ($password === "") {
            $errors[] = "Password wajib diisi.";
        }

        if (!isset($daftarMataKuliah[$mataKuliah])) {
            $errors[] = "Mata kuliah wajib dipilih.";
        }

        if ($nilaiInput === "" || !is_numeric($nilaiInput)) {
            $errors[] = "Nilai wajib diisi dengan angka.";
        } else {
            $nilai = (float) $nilaiInput;

            if ($nilai < 0 || $nilai > 100) {
                $errors[] = "Nilai harus berada di antara 0 sampai 100.";
            }
        }

        if (empty($errors)) {
            $hasil = true;

            if ($nilai >= 85) {
                $predikat = "A";
                $keterangan = "Sangat Baik";
            } elseif ($nilai >= 75) {
                $predikat = "B";
                $keterangan = "Baik";
            } elseif ($nilai >= 65) {
                $predikat = "C";
                $keterangan = "Cukup";
            } elseif ($nilai >= 50) {
                $predikat = "D";
                $keterangan = "Kurang";
            } else {
                $predikat = "E";
                $keterangan = "Sangat Kurang";
            }

            if ($nilai >= 65) {
                $status = "Lulus";
                $statusClass = "lulus";
            } else {
                $status = "Tidak Lulus";
                $statusClass = "tidak-lulus";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <title>Form Penilaian Mahasantri</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Inter, Arial, sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        html {
            -webkit-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            place-items: center;
            padding: clamp(14px, 4vw, 36px);
            position: relative;
            overflow-x: hidden;
            background:
                radial-gradient(circle at top left, rgba(98, 213, 223, 0.35), transparent 35%),
                radial-gradient(circle at bottom right, rgba(23, 150, 151, 0.35), transparent 35%),
                linear-gradient(135deg, #0f172a, #134e4a);
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            border-radius: 50%;
            filter: blur(70px);
            pointer-events: none;
            z-index: 0;
        }

        body::before {
            width: clamp(180px, 35vw, 320px);
            height: clamp(180px, 35vw, 320px);
            top: -90px;
            left: -90px;
            background: rgba(98, 213, 223, 0.45);
        }

        body::after {
            width: clamp(200px, 40vw, 360px);
            height: clamp(200px, 40vw, 360px);
            right: -110px;
            bottom: -110px;
            background: rgba(23, 150, 151, 0.45);
        }

        .card {
            width: min(100%, 560px);
            position: relative;
            z-index: 1;
            padding: clamp(24px, 6vw, 42px);
            border-radius: clamp(20px, 5vw, 30px);
            background: rgba(255, 255, 255, 0.97);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
            animation: fadeUp 0.7s ease both;
        }

        .badge {
            display: inline-block;
            padding: 7px 13px;
            margin-bottom: 18px;
            border-radius: 999px;
            background: #ecfeff;
            color: #0f766e;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        h1 {
            color: #0f172a;
            font-size: clamp(27px, 6.5vw, 37px);
            line-height: 1.18;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            font-size: clamp(14px, 3.5vw, 16px);
            line-height: 1.6;
            margin-bottom: clamp(24px, 5vw, 32px);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            gap: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #1e293b;
            font-size: 14px;
            font-weight: 700;
        }

        input,
        select {
            width: 100%;
            min-height: 54px;
            padding: 15px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            background: #f8fafc;
            color: #0f172a;
            font-size: 16px;
            outline: none;
            transition: border-color 0.25s ease, box-shadow 0.25s ease,
                        background 0.25s ease, transform 0.25s ease;
        }

        input {
            appearance: none;
            -webkit-appearance: none;
        }

        select {
            cursor: pointer;
        }

        select:invalid {
            color: #94a3b8;
        }

        select option {
            color: #0f172a;
        }

        input::placeholder {
            color: #94a3b8;
        }

        input:focus,
        select:focus {
            border-color: #179697;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(23, 150, 151, 0.15);
            transform: translateY(-1px);
        }

        button {
            width: 100%;
            min-height: 56px;
            position: relative;
            overflow: hidden;
            padding: 16px;
            border: none;
            border-radius: 15px;
            background: linear-gradient(135deg, #179697, #06b6d4);
            color: #ffffff;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        button::after {
            content: "";
            position: absolute;
            top: 0;
            left: -80%;
            width: 50%;
            height: 100%;
            background: linear-gradient(
                100deg,
                transparent,
                rgba(255, 255, 255, 0.45),
                transparent
            );
            transform: skewX(-20deg);
            transition: left 0.55s ease;
            pointer-events: none;
        }

        button:active {
            transform: scale(0.98);
        }

        button:focus-visible {
            outline: 3px solid rgba(23, 150, 151, 0.35);
            outline-offset: 3px;
        }

        .error-box,
        .result {
            margin-top: 26px;
            padding: clamp(16px, 4vw, 22px);
            border-radius: 18px;
            animation: slideDown 0.45s ease both;
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            line-height: 1.6;
        }

        .error-box ul {
            padding-left: 20px;
        }

        .result {
            background: #ecfeff;
            border: 1px solid #a5f3fc;
        }

        .result-header {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 8px;
            color: #0f766e;
            font-size: 18px;
            font-weight: 800;
            line-height: 1.4;
        }

        .check {
            width: 29px;
            height: 29px;
            flex: 0 0 29px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #179697;
            color: #ffffff;
            font-size: 16px;
        }

        .data-row {
            display: grid;
            grid-template-columns: minmax(105px, auto) minmax(0, 1fr);
            align-items: center;
            gap: 18px;
            padding: 12px 0;
            border-top: 1px dashed #99f6e4;
        }

        .data-label {
            color: #64748b;
        }

        .data-value {
            min-width: 0;
            color: #0f172a;
            font-weight: 800;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
        }

        .status.lulus {
            background: #dcfce7;
            color: #15803d;
        }

        .status.tidak-lulus {
            background: #fee2e2;
            color: #b91c1c;
        }

        .footer {
            margin-top: 24px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.5;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (hover: hover) and (pointer: fine) {
            input:hover,
            select:hover {
                border-color: #99f6e4;
            }

            button:hover {
                transform: translateY(-2px);
                box-shadow: 0 14px 28px rgba(23, 150, 151, 0.35);
            }

            button:hover::after {
                left: 130%;
            }
        }

        @media (min-width: 640px) {
            .form-grid {
                grid-template-columns: minmax(0, 1fr) 170px;
            }

            .form-grid .form-group {
                margin-bottom: 0;
            }

            button {
                margin-top: 20px;
            }
        }

        @media (max-width: 520px) {
            body {
                padding: 14px;
            }

            .card {
                padding: 28px 22px;
                border-radius: 22px;
                box-shadow: 0 18px 42px rgba(0, 0, 0, 0.32);
            }

            .badge {
                margin-bottom: 15px;
            }

            .data-row {
                grid-template-columns: 1fr;
                gap: 3px;
            }

            .data-value {
                text-align: left;
            }
        }

        @media (max-width: 360px) {
            body {
                padding: 10px;
            }

            .card {
                padding: 24px 18px;
                border-radius: 19px;
            }

            h1 {
                font-size: 25px;
            }

            input,
            select {
                min-height: 52px;
                padding: 14px;
            }

            button {
                min-height: 54px;
            }
        }

        @media (orientation: landscape) and (max-height: 520px) {
            body {
                place-items: start center;
                padding-top: 18px;
                padding-bottom: 18px;
            }

            .card {
                padding-top: 26px;
                padding-bottom: 26px;
            }

            .subtitle {
                margin-bottom: 22px;
            }
        }

        @media (min-width: 1440px) {
            .card {
                width: 590px;
            }

            h1 {
                font-size: 39px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <main class="card">
        <span class="badge">PHP • POST</span>
        <h1>Form Penilaian Mahasantri</h1>
        <p class="subtitle">
            Isi data penilaian di bawah ini, lalu klik Proses untuk melihat hasilnya.
        </p>

        <form method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username"
                    value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="mata_kuliah">Mata Kuliah</label>
                    <select id="mata_kuliah" name="mata_kuliah" required>
                        <option value="" disabled <?= $mataKuliah === "" ? "selected" : "" ?>>
                            Pilih Mata Kuliah
                        </option>
                        <option value="DM" <?= $mataKuliah === "DM" ? "selected" : "" ?>>
                            DM (Digital Marketing)
                        </option>
                        <option value="PPL" <?= $mataKuliah === "PPL" ? "selected" : "" ?>>
                            PPL (Pengembangan Perangkat Lunak)
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nilai">Nilai</label>
                    <input
                        type="number"
                        id="nilai"
                        name="nilai"
                        placeholder="0 - 100"
                        min="0"
                        max="100"
                        step="0.01"
                        inputmode="decimal"
                        value="<?= htmlspecialchars($nilaiInput, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>
            </div>

            <button type="submit">Proses</button>
        </form>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <strong>Data belum dapat diproses:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($hasil): ?>
            <section class="result">
                <div class="result-header">
                    <span class="check">✓</span>
                    <span>Hasil Penilaian</span>
                </div>

                <div class="data-row">
                    <span class="data-label">Username</span>
                    <span class="data-value">
                        <?= htmlspecialchars($username) ?>
                    </span>
                </div>

                <div class="data-row">
                    <span class="data-label">Password</span>
                    <span class="data-value">********</span>
                </div>

                <div class="data-row">
                    <span class="data-label">Mata Kuliah</span>
                    <span class="data-value">
                        <?= htmlspecialchars($daftarMataKuliah[$mataKuliah]) ?>
                    </span>
                </div>

                <div class="data-row">
                    <span class="data-label">Nilai</span>
                    <span class="data-value">
                        <?= formatNilai($nilai) ?> / 100
                    </span>
                </div>

                <div class="data-row">
                    <span class="data-label">Predikat</span>
                    <span class="data-value">
                        <?= $predikat ?> (<?= $keterangan ?>)
                    </span>
                </div>

                <div class="data-row">
                    <span class="data-label">Status</span>
                    <span class="data-value">
                        <span class="status <?= $statusClass ?>">
                            <?= $status ?>
                        </span>
                    </span>
                </div>
            </section>
        <?php endif; ?>

        <p class="footer">Data diproses menggunakan PHP POST</p>
    </main>
</body>
</html>
