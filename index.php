<?php
// Konfigurasi Database
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'cash_time_db';

// Koneksi ke Database
try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// Proses form submit
if ($_POST) {
    // Proses hapus semua data
    if (isset($_POST['delete_all']) && $_POST['delete_all'] === 'confirm_delete') {
        try {
            $stmt = $pdo->prepare("DELETE FROM transactions");
            $stmt->execute();
            
            // Reset auto increment
            $stmt = $pdo->prepare("ALTER TABLE transactions AUTO_INCREMENT = 1");
            $stmt->execute();
            
            $success_message = "🗑️ Semua data transaksi berhasil dihapus!";
        } catch(PDOException $e) {
            $error_message = "Error menghapus data: " . $e->getMessage();
        }
    }
    // Proses input data normal
    else {
        $waktu = $_POST['waktu'] ?? '';
        $cash = $_POST['cash'] ?? 0;
        
        if (!empty($waktu) && is_numeric($cash)) {
            try {
                // Query insert data ke database
                $stmt = $pdo->prepare("INSERT INTO transactions (waktu, cash, created_at) VALUES (?, ?, NOW())");
                $stmt->execute([$waktu, $cash]);
                
                $success_message = "✨ Data berhasil disimpan!";
            } catch(PDOException $e) {
                $error_message = "Error: " . $e->getMessage();
            }
        } else {
            $error_message = "Mohon isi semua field dengan benar!";
        }
    }
}

// Mengambil data dari database
try {
    $stmt = $pdo->query("SELECT * FROM transactions ORDER BY created_at DESC");
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $transactions = [];
    $error_message = "Error mengambil data: " . $e->getMessage();
}

// Menghitung total cash
$total_cash = array_sum(array_column($transactions, 'cash'));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>💰 Cash Flow Manager</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --dark-gradient: linear-gradient(135deg, #0c0c0c 0%, #1a1a1a 100%);
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-lg: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            background-attachment: fixed;
            min-height: 100vh;
            padding: 20px;
            overflow-x: hidden;
        }

        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .shape {
            position: absolute;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }

        .shape:nth-child(1) {
            top: 10%;
            left: 10%;
            width: 100px;
            height: 100px;
            background: var(--success-gradient);
            border-radius: 50%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            top: 60%;
            right: 10%;
            width: 150px;
            height: 150px;
            background: var(--danger-gradient);
            border-radius: 30px;
            animation-delay: 5s;
        }

        .shape:nth-child(3) {
            bottom: 20%;
            left: 20%;
            width: 80px;
            height: 80px;
            background: var(--secondary-gradient);
            border-radius: 50%;
            animation-delay: 10s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(90deg); }
            50% { transform: translateY(0px) rotate(180deg); }
            75% { transform: translateY(-10px) rotate(270deg); }
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(400px, 1fr) minmax(600px, 2fr);
            gap: 30px;
            align-items: start;
            position: relative;
            z-index: 1;
        }
        
        .form-container, .data-container {
            backdrop-filter: blur(20px);
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 32px;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
            animation: slideInUp 0.6s ease-out;
        }

        .form-container::before, .data-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--primary-gradient);
            border-radius: 24px 24px 0 0;
        }

        .form-container {
            animation-delay: 0.1s;
        }

        .data-container {
            animation-delay: 0.2s;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        h1, h2 {
            color: white;
            font-weight: 700;
            text-align: center;
            margin-bottom: 32px;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        h1 {
            font-size: 2rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        h2 {
            font-size: 1.75rem;
        }
        
        .form-group {
            margin-bottom: 24px;
            position: relative;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .input-wrapper {
            position: relative;
        }

        input[type="datetime-local"], 
        input[type="number"],
        input[type="text"] {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            backdrop-filter: blur(10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
        }
        
        input[type="datetime-local"]:focus, 
        input[type="number"]:focus,
        input[type="text"]:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.6);
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }
        
        .btn {
            width: 100%;
            padding: 16px 24px;
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 16px;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }

        .btn:active {
            transform: translateY(-1px);
        }
        
        .btn-danger {
            background: var(--danger-gradient);
            font-size: 14px;
        }
        
        .btn-danger:hover {
            transform: translateY(-3px) scale(1.02);
        }
        
        .btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
            transform: none;
        }

        .btn:disabled:hover {
            transform: none;
            box-shadow: none;
        }
        
        .alert {
            padding: 16px 20px;
            border-radius: 16px;
            margin-bottom: 24px;
            text-align: center;
            font-weight: 600;
            animation: slideInDown 0.5s ease-out;
            backdrop-filter: blur(10px);
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background: rgba(76, 175, 80, 0.2);
            color: #a5d6a7;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }
        
        .alert-error {
            background: rgba(244, 67, 54, 0.2);
            color: #ef9a9a;
            border: 1px solid rgba(244, 67, 54, 0.3);
        }
        
        .stats {
            background: var(--success-gradient);
            color: white;
            padding: 32px;
            border-radius: 20px;
            margin-bottom: 24px;
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: pulse 2s infinite ease-in-out;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        .stats::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(transparent, rgba(255,255,255,0.1), transparent, rgba(255,255,255,0.1));
            animation: rotate 4s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .stats-content {
            position: relative;
            z-index: 2;
        }
        
        .stats h3 {
            margin-bottom: 16px;
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .total-amount {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 8px;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            animation: countUp 1s ease-out;
        }

        @keyframes countUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .table-container {
            max-height: 600px;
            overflow-y: auto;
            border-radius: 16px;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .table-container::-webkit-scrollbar {
            width: 8px;
        }

        .table-container::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        .table-container::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: 4px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 16px 20px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.9);
        }
        
        th {
            background: rgba(255, 255, 255, 0.1);
            font-weight: 700;
            position: sticky;
            top: 0;
            z-index: 10;
            backdrop-filter: blur(10px);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
        }
        
        tr {
            transition: all 0.3s ease;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: scale(1.01);
        }
        
        .cash-amount {
            background: var(--success-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            font-size: 1.1rem;
        }
        
        .no-data {
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
            padding: 60px 40px;
            font-style: italic;
            font-size: 1.1rem;
        }
        
        .delete-section {
            background: linear-gradient(135deg, rgba(255, 107, 107, 0.2), rgba(238, 90, 82, 0.2));
            border: 2px solid rgba(244, 67, 54, 0.3);
            border-radius: 20px;
            padding: 28px;
            margin-top: 32px;
            text-align: center;
            backdrop-filter: blur(10px);
            position: relative;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .delete-section::before {
            content: '⚠️';
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 2rem;
            background: var(--danger-gradient);
            padding: 10px;
            border-radius: 50%;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
            40% { transform: translateX(-50%) translateY(-10px); }
            60% { transform: translateX(-50%) translateY(-5px); }
        }
        
        .delete-section h3 {
            color: #ff6b6b;
            margin-bottom: 16px;
            font-size: 1.4rem;
            font-weight: 800;
            margin-top: 10px;
        }
        
        .delete-section p {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 20px;
            font-size: 0.9rem;
            line-height: 1.6;
        }
        
        .confirmation-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid rgba(244, 67, 54, 0.5);
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        
        .confirmation-input:focus {
            outline: none;
            border-color: #ff4444;
            background: rgba(255, 255, 255, 0.15);
            transform: scale(1.02);
        }
        
        .confirmation-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
            font-weight: normal;
        }

        @media (max-width: 1024px) {
            .container {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .form-container, .data-container {
                padding: 24px;
            }

            h1 {
                font-size: 1.75rem;
            }

            h2 {
                font-size: 1.5rem;
            }

            .total-amount {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .container {
                gap: 15px;
            }
            
            .form-container, .data-container {
                padding: 20px;
                border-radius: 20px;
            }

            h1, h2 {
                font-size: 1.5rem;
                margin-bottom: 24px;
            }

            .total-amount {
                font-size: 1.8rem;
            }

            th, td {
                padding: 12px 16px;
                font-size: 0.9rem;
            }
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .slide-up {
            animation: slideUp 0.3s ease-out;
        }

        @keyframes slideUp {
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
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="container">
        <!-- Form Input -->
        <div class="form-container">
            <h1>💰 Cash Flow Manager</h1>
            
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success fade-in"><?= $success_message ?></div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="alert alert-error fade-in"><?= $error_message ?></div>
            <?php endif; ?>
            
            <!-- Form Input Transaksi -->
            <form method="POST" id="mainForm">
                <div class="form-group">
                    <label for="waktu">⏰ Waktu Transaksi</label>
                    <div class="input-wrapper">
                        <input type="datetime-local" id="waktu" name="waktu" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="cash">💵 Jumlah Cash (Rupiah)</label>
                    <div class="input-wrapper">
                        <input type="number" id="cash" name="cash" min="0" step="0.01" placeholder="Masukkan jumlah..." required>
                    </div>
                </div>
                
                <button type="submit" class="btn" id="submitBtn">
                    ✨ Simpan Transaksi
                </button>
            </form>
            
            <!-- SECTION HAPUS SEMUA DATA -->
            <div class="delete-section">
                <h3>🚨 DANGER ZONE</h3>
                <p>
                    <strong>PERINGATAN!</strong><br>
                    Fitur ini akan menghapus <strong>SELURUH</strong> data transaksi secara permanen.<br>
                    <em>Tindakan ini tidak dapat dikembalikan!</em>
                </p>
                
                <form method="POST" id="deleteForm">
                    <div class="form-group">
                        <label for="confirmInput">Ketik "HAPUS SEMUA" untuk aktivasi:</label>
                        <input type="text" 
                               class="confirmation-input" 
                               id="confirmInput" 
                               placeholder="Ketik: HAPUS SEMUA"
                               autocomplete="off">
                    </div>
                    
                    <input type="hidden" name="delete_all" value="confirm_delete">
                    
                    <button type="submit" 
                            class="btn btn-danger" 
                            id="deleteAllBtn" 
                            disabled>
                        🗑️ HAPUS SEMUA DATA
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Display Data -->
        <div class="data-container">
            <h2>📈 Dashboard Transaksi</h2>
            
            <!-- Statistics -->
            <div class="stats">
                <div class="stats-content">
                    <h3>💎 Total Cash Flow</h3>
                    <div class="total-amount">Rp <?= number_format($total_cash, 0, ',', '.') ?></div>
                    <small style="opacity: 0.8;"><?= count($transactions) ?> total transaksi</small>
                </div>
            </div>
            
            <!-- Data Table -->
            <div class="table-container">
                <?php if (empty($transactions)): ?>
                    <div class="no-data">
                        🌟 Dashboard siap digunakan!<br>
                        Mulai tambahkan transaksi pertama Anda dengan form di samping.
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>📅 Waktu</th>
                                <th>💰 Jumlah</th>
                                <th>⏱️ Input</th>
                            </tr>
                        </thead>
                        <tbody id="transactionTable">
                            <?php foreach ($transactions as $index => $transaction): ?>
                                <tr class="slide-up" style="animation-delay: <?= $index * 0.1 ?>s">
                                    <td style="font-weight: 700;"><?= $index + 1 ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($transaction['waktu'])) ?></td>
                                    <td class="cash-amount">Rp <?= number_format($transaction['cash'], 0, ',', '.') ?></td>
                                    <td style="opacity: 0.7; font-size: 0.9rem;"><?= date('d/m/Y H:i:s', strtotime($transaction['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Set default datetime to current time dengan animasi
        document.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            const offset = now.getTimezoneOffset() * 60000;
            const localISOTime = (new Date(now.getTime() - offset)).toISOString().slice(0, 16);
            
            setTimeout(() => {
                document.getElementById('waktu').value = localISOTime;
                document.getElementById('waktu').style.transform = 'scale(1.05)';
                setTimeout(() => {
                    document.getElementById('waktu').style.transform = 'scale(1)';
                }, 200);
            }, 500);
        });

        // Enhanced auto-focus dengan animasi
        document.getElementById('waktu').addEventListener('change', function() {
            const cashInput = document.getElementById('cash');
            cashInput.focus();
            cashInput.style.transform = 'scale(1.02)';
            setTimeout(() => {
                cashInput.style.transform = 'scale(1)';
            }, 200);
        });

        // Enhanced currency formatting
        document.getElementById('cash').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9.]/g, '');
            if (value.includes('.')) {
                let parts = value.split('.');
                if (parts[1] && parts[1].length > 2) {
                    value = parts[0] + '.' + parts[1].substring(0, 2);
                }
            }
            e.target.value = value;
        });

        // Enhanced form submission dengan loading state
        document.getElementById('mainForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<span class="loading"></span>Menyimpan...';
            submitBtn.disabled = true;
            
            // Simulate processing time untuk UX yang lebih baik
            setTimeout(() => {
                // Form akan submit secara normal
            }, 100);
        });

        // Enhanced delete confirmation dengan animasi
        const confirmInput = document.getElementById('confirmInput');
        const deleteBtn = document.getElementById('deleteAllBtn');
        const deleteForm = document.getElementById('deleteForm');
        const deleteSection = document.querySelector('.delete-section');

        confirmInput.addEventListener('input', function() {
            const inputValue = this.value.trim().toUpperCase();
            
            if (inputValue === 'HAPUS SEMUA') {
                deleteBtn.disabled = false;
                deleteBtn.innerHTML = '🔥 AKTIF - KLIK UNTUK HAPUS';
                deleteBtn.style.animation = 'pulse 1s infinite';
                deleteSection.style.borderColor = '#ff4444';
                deleteSection.style.background = 'linear-gradient(135deg, rgba(255, 68, 68, 0.3), rgba(238, 90, 82, 0.3))';
            } else {
                deleteBtn.disabled = true;
                deleteBtn.innerHTML = '🗑️ HAPUS SEMUA DATA';
                deleteBtn.style.animation = 'none';
                deleteSection.style.borderColor = 'rgba(244, 67, 54, 0.3)';
                deleteSection.style.background = 'linear-gradient(135deg, rgba(255, 107, 107, 0.2), rgba(238, 90, 82, 0.2))';
            }
        });

        // Enhanced delete form submission
        deleteForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Animasi warning
            deleteSection.style.animation = 'shake 0.5s ease-in-out';
            
            setTimeout(() => {
                // Konfirmasi pertama dengan styling
                const confirm1 = confirm(
                    '🚨 PERINGATAN EKSTREM! 🚨\n\n' +
                    '⚠️ Anda akan menghapus SEMUA data transaksi!\n' +
                    '💥 Tindakan ini TIDAK DAPAT DIBATALKAN!\n' +
                    '🔥 Semua riwayat akan HILANG SELAMANYA!\n\n' +
                    '❓ Apakah Anda BENAR-BENAR yakin?'
                );
                
                if (!confirm1) {
                    deleteSection.style.animation = 'none';
                    return false;
                }
                
                // Konfirmasi kedua yang lebih intens
                const confirm2 = confirm(
                    '🔴 KONFIRMASI FINAL 🔴\n\n' +
                    '💀 INI ADALAH KESEMPATAN TERAKHIR!\n' +
                    '⏰ Tidak ada jalan kembali setelah ini!\n\n' +
                    '🔥 Klik OK = HAPUS SEMUA DATA SELAMANYA\n' +
                    '✅ Klik Cancel = Batalkan & Aman\n\n' +
                    '💭 Pikirkan sekali lagi...'
                );
                
                if (!confirm2) {
                    deleteSection.style.animation = 'none';
                    return false;
                }
                
                // Show dramatic loading state
                deleteBtn.innerHTML = '<span class="loading"></span>🔥 MENGHAPUS SEMUA...';
                deleteBtn.disabled = true;
                confirmInput.disabled = true;
                deleteSection.style.background = 'linear-gradient(135deg, rgba(255, 0, 0, 0.5), rgba(139, 0, 0, 0.5))';
                
                // Dramatic countdown effect
                let countdown = 3;
                const countdownInterval = setInterval(() => {
                    deleteBtn.innerHTML = `<span class="loading"></span>💥 MENGHAPUS DALAM ${countdown}...`;
                    countdown--;
                    
                    if (countdown < 0) {
                        clearInterval(countdownInterval);
                        deleteBtn.innerHTML = '<span class="loading"></span>💀 EXECUTING DELETE...';
                        
                        // Actually submit the form
                        setTimeout(() => {
                            this.submit();
                        }, 500);
                    }
                }, 1000);
                
            }, 300);
        });

        // Enhanced hover effects untuk input
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
                this.parentElement.style.transition = 'all 0.3s ease';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // Smooth scroll untuk mobile
        if (window.innerWidth <= 768) {
            const container = document.querySelector('.container');
            container.style.scrollBehavior = 'smooth';
        }

        // Enhanced table row animations
        const tableRows = document.querySelectorAll('#transactionTable tr');
        tableRows.forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateX(-20px)';
            
            setTimeout(() => {
                row.style.transition = 'all 0.5s ease';
                row.style.opacity = '1';
                row.style.transform = 'translateX(0)';
            }, index * 100 + 200);
        });

        // Dynamic background particles effect
        function createParticle() {
            const particle = document.createElement('div');
            particle.style.position = 'fixed';
            particle.style.width = Math.random() * 4 + 2 + 'px';
            particle.style.height = particle.style.width;
            particle.style.background = 'rgba(255, 255, 255, 0.1)';
            particle.style.borderRadius = '50%';
            particle.style.pointerEvents = 'none';
            particle.style.zIndex = '0';
            particle.style.left = Math.random() * window.innerWidth + 'px';
            particle.style.top = window.innerHeight + 'px';
            
            document.body.appendChild(particle);
            
            const animation = particle.animate([
                { transform: 'translateY(0px)', opacity: 0 },
                { transform: 'translateY(-100px)', opacity: 1 },
                { transform: `translateY(-${window.innerHeight + 100}px)`, opacity: 0 }
            ], {
                duration: Math.random() * 3000 + 2000,
                easing: 'linear'
            });
            
            animation.onfinish = () => {
                particle.remove();
            };
        }

        // Create particles periodically
        setInterval(createParticle, 300);

        // Enhanced responsive handling
        function handleResize() {
            const container = document.querySelector('.container');
            const formContainer = document.querySelector('.form-container');
            const dataContainer = document.querySelector('.data-container');
            
            if (window.innerWidth <= 1024) {
                container.style.gridTemplateColumns = '1fr';
                formContainer.style.marginBottom = '20px';
            } else {
                container.style.gridTemplateColumns = 'minmax(400px, 1fr) minmax(600px, 2fr)';
                formContainer.style.marginBottom = '0';
            }
        }

        window.addEventListener('resize', handleResize);
        handleResize(); // Initial call

        // Add loading overlay untuk form submission
        function showLoadingOverlay() {
            const overlay = document.createElement('div');
            overlay.id = 'loadingOverlay';
            overlay.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.8);
                backdrop-filter: blur(10px);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 9999;
                flex-direction: column;
            `;
            
            overlay.innerHTML = `
                <div class="loading" style="width: 60px; height: 60px; border-width: 6px; margin-bottom: 20px;"></div>
                <h3 style="color: white; margin: 0; font-weight: 600;">Memproses transaksi...</h3>
                <p style="color: rgba(255,255,255,0.7); margin: 10px 0 0 0;">Mohon tunggu sebentar</p>
            `;
            
            document.body.appendChild(overlay);
            
            // Auto remove setelah 3 detik (backup)
            setTimeout(() => {
                if (document.getElementById('loadingOverlay')) {
                    overlay.remove();
                }
            }, 3000);
        }

        // Enhanced form handling
        document.getElementById('mainForm').addEventListener('submit', function(e) {
            showLoadingOverlay();
        });

        // Success animation untuk stats
        const totalAmount = document.querySelector('.total-amount');
        if (totalAmount && totalAmount.textContent !== 'Rp 0') {
            totalAmount.style.animation = 'countUp 2s ease-out';
        }

        // Intersection Observer untuk lazy animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe semua elemen yang butuh animation
        const animatedElements = document.querySelectorAll('.form-container, .data-container, .stats');
        animatedElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s ease';
            observer.observe(el);
        });

        console.log('🚀 Cash Flow Manager loaded successfully!');
        console.log('✨ Modern UI/UX with advanced animations active');
    </script>
</body>
</html>