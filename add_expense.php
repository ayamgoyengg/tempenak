<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category'];
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $desc = $_POST['description'];
    $date = $_POST['date'];

    $stmt = $conn->prepare("INSERT INTO expenses (category, type, amount, description, date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $category, $type, $amount, $desc, $date);
    $stmt->execute();
    $stmt->close();

    header("Location: expenses.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengeluaran - Tempe Enak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .form-input:focus {
            box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.1);
        }
    </style>
    <script>
    function updateTypes() {
        const category = document.getElementById('category').value;
        const typeSelect = document.getElementById('type');
        typeSelect.innerHTML = '';
        
        const options = category === 'Produksi' 
            ? ['Bahan Baku', 'Tenaga Kerja', 'Bahan Pendukung']
            : ['Utilitas', 'Transportasi'];
            
        options.forEach(t => {
            let opt = document.createElement('option');
            opt.value = t; 
            opt.text = t;
            opt.className = 'py-2';
            typeSelect.add(opt);
        });
    }
    </script>
</head>
<body class="bg-slate-50 min-h-screen">
    <!-- Header -->
    <nav class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <a href="expenses.php" class="text-slate-400 hover:text-slate-600 mr-4">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <span class="text-xl font-bold text-slate-800">Tambah Pengeluaran</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <!-- Form Header -->
            <div class="bg-gradient-to-r from-rose-500 to-pink-600 px-6 py-4">
                <h2 class="text-lg font-semibold text-white flex items-center">
                    <i class="fas fa-minus-circle mr-2"></i>
                    Form Tambah Pengeluaran
                </h2>
                <p class="text-rose-100 text-sm mt-1">Isi detail pengeluaran bisnis Anda</p>
            </div>

            <!-- Form Content -->
            <form method="POST" class="p-6 space-y-6">
                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-folder text-slate-400 mr-1"></i>
                        Kategori
                    </label>
                    <select name="category" id="category" onchange="updateTypes()" required
                            class="form-input w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:border-rose-500 transition-colors bg-white">
                        <option value="Produksi">Produksi</option>
                        <option value="Operasional">Operasional</option>
                    </select>
                </div>

                <!-- Type -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-tag text-slate-400 mr-1"></i>
                        Jenis Pengeluaran
                    </label>
                    <select name="type" id="type" required
                            class="form-input w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:border-rose-500 transition-colors bg-white">
                    </select>
                </div>

                <!-- Amount -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-money-bill-wave text-slate-400 mr-1"></i>
                        Jumlah (Rp)
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-slate-500 font-medium">Rp</span>
                        <input type="number" name="amount" step="0.01" required 
                               class="form-input w-full pl-12 pr-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:border-rose-500 transition-colors"
                               placeholder="0.00">
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-2">
                        <i class="fas fa-align-left text-slate-400 mr-1"></i>
                        Deskripsi (Opsional)
                    </label>
                    <input type="text" name="description" 
                           class="form-input w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:border-rose-500 transition-colors"
                           placeholder="Tambahkan keterangan...">
                </div>

                <!-- Date -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-calendar-alt text-slate-400 mr-1"></i>
                        Tanggal
                    </label>
                    <input type="date" name="date" required 
                           class="form-input w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:border-rose-500 transition-colors">
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                    <a href="expenses.php" class="px-6 py-2.5 border border-slate-300 text-slate-700 font-medium rounded-xl hover:bg-slate-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-rose-600 text-white font-medium rounded-xl hover:bg-rose-700 transition-colors shadow-sm hover:shadow-md flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script>updateTypes();</script>
</body>
</html>