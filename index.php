<?php
include 'db.php';

// Hitung total pemasukan & pengeluaran
$total_income = $conn->query("SELECT SUM(amount) AS total FROM incomes")->fetch_assoc()['total'] ?? 0;
$total_expense = $conn->query("SELECT SUM(amount) AS total FROM expenses")->fetch_assoc()['total'] ?? 0;
$balance = $total_income - $total_expense;

// Format numbers
$fmt_income = number_format($total_income, 0, ',', '.');
$fmt_expense = number_format($total_expense, 0, ',', '.');
$fmt_balance = number_format($balance, 0, ',', '.');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tempe Enak - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">
    <!-- Header -->
    <nav class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-chart-line text-indigo-600 text-2xl mr-3"></i>
                    <span class="text-xl font-bold text-slate-800">Tempe Enak</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-slate-500"><?php echo date('d F Y'); ?></span>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-800">Dashboard</h1>
            <p class="text-slate-500 mt-1">Ringkasan keuangan bisnis Anda</p>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Income Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 card-hover">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-emerald-50 rounded-xl">
                        <i class="fas fa-arrow-trend-up text-emerald-600 text-xl"></i>
                    </div>
                    <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">Pemasukan</span>
                </div>
                <h3 class="text-slate-500 text-sm font-medium mb-1">Total Pemasukan</h3>
                <p class="text-2xl font-bold text-slate-800">Rp <?php echo $fmt_income; ?></p>
            </div>

            <!-- Expense Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 card-hover">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-rose-50 rounded-xl">
                        <i class="fas fa-arrow-trend-down text-rose-600 text-xl"></i>
                    </div>
                    <span class="text-xs font-medium text-rose-600 bg-rose-50 px-2 py-1 rounded-full">Pengeluaran</span>
                </div>
                <h3 class="text-slate-500 text-sm font-medium mb-1">Total Pengeluaran</h3>
                <p class="text-2xl font-bold text-slate-800">Rp <?php echo $fmt_expense; ?></p>
            </div>

            <!-- Balance Card -->
            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl p-6 shadow-lg card-hover text-white">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                        <i class="fas fa-wallet text-white text-xl"></i>
                    </div>
                    <span class="text-xs font-medium bg-white/20 px-2 py-1 rounded-full backdrop-blur-sm">Saldo</span>
                </div>
                <h3 class="text-indigo-100 text-sm font-medium mb-1">Saldo Bersih</h3>
                <p class="text-2xl font-bold">Rp <?php echo $fmt_balance; ?></p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="incomes.php" class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 card-hover flex items-center justify-between">
                <div class="flex items-center">
                    <div class="p-4 bg-emerald-50 rounded-xl group-hover:bg-emerald-100 transition-colors">
                        <i class="fas fa-plus-circle text-emerald-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-slate-800">Kelola Pemasukan</h3>
                        <p class="text-slate-500 text-sm">Tambah atau edit data pemasukan</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-slate-300 group-hover:text-emerald-600 transition-colors"></i>
            </a>

            <a href="expenses.php" class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 card-hover flex items-center justify-between">
                <div class="flex items-center">
                    <div class="p-4 bg-rose-50 rounded-xl group-hover:bg-rose-100 transition-colors">
                        <i class="fas fa-minus-circle text-rose-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-slate-800">Kelola Pengeluaran</h3>
                        <p class="text-slate-500 text-sm">Tambah atau edit data pengeluaran</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-slate-300 group-hover:text-rose-600 transition-colors"></i>
            </a>
        </div>
    </div>
</body>
</html>