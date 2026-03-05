// edit_expense.php - Redesign
<?php
include 'db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$expense = $conn->query("SELECT * FROM expenses WHERE id=$id")->fetch_assoc();

if (!$expense) {
    header("Location: expenses.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category'];
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $desc = $_POST['description'];
    $date = $_POST['date'];

    $stmt = $conn->prepare("UPDATE expenses SET category=?, type=?, amount=?, description=?, date=? WHERE id=?");
    $stmt->bind_param("ssdssi", $category, $type, $amount, $desc, $date, $id);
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
    <title>Edit Pengeluaran - Tempe Enak</title>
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
    function updateTypes(selected = ''){
        const category = document.getElementById('category').value;
        const typeSelect = document.getElementById('type');
        typeSelect.innerHTML = '';
        
        let options = category === 'Produksi' 
            ? ['Bahan Baku', 'Tenaga Kerja', 'Bahan Pendukung']
            : ['Utilitas', 'Transportasi'];
            
        options.forEach(t => {
            let opt = document.createElement('option');
            opt.value = t; 
            opt.text = t;
            if(t === selected) opt.selected = true;
            typeSelect.add(opt);
        });
    }
    </script>
</head>
<body class="bg-slate-50 min-h-screen">
    <nav class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <a href="expenses.php" class="text-slate-400 hover:text-slate-600 mr-4">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <span class="text-xl font-bold text-slate-800">Edit Pengeluaran</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4">
                <h2 class="text-lg font-semibold text-white flex items-center">
                    <i class="fas fa-edit mr-2"></i>
                    Form Edit Pengeluaran
                </h2>
                <p class="text-blue-100 text-sm mt-1">Perbarui detail pengeluaran</p>
            </div>

            <form method="POST" class="p-6 space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-folder text-slate-400 mr-1"></i>
                        Kategori
                    </label>
                    <select name="category" id="category" onchange="updateTypes('<?php echo $expense['type']; ?>')" required
                            class="form-input w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 transition-colors bg-white">
                        <option value="Produksi" <?php echo $expense['category'] == 'Produksi' ? 'selected' : ''; ?>>Produksi</option>
                        <option value="Operasional" <?php echo $expense['category'] == 'Operasional' ? 'selected' : ''; ?>>Operasional</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-tag text-slate-400 mr-1"></i>
                        Jenis Pengeluaran
                    </label>
                    <select name="type" id="type" required
                            class="form-input w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 transition-colors bg-white">
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-money-bill-wave text-slate-400 mr-1"></i>
                        Jumlah (Rp)
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-slate-500 font-medium">Rp</span>
                        <input type="number" name="amount" step="0.01" required 
                               value="<?php echo $expense['amount']; ?>"
                               class="form-input w-full pl-12 pr-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 transition-colors">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-align-left text-slate-400 mr-1"></i>
                        Deskripsi
                    </label>
                    <input type="text" name="description" 
                           value="<?php echo htmlspecialchars($expense['description']); ?>"
                           class="form-input w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 transition-colors">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-calendar-alt text-slate-400 mr-1"></i>
                        Tanggal
                    </label>
                    <input type="date" name="date" required 
                           value="<?php echo $expense['date']; ?>"
                           class="form-input w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 transition-colors">
                </div>

                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                    <a href="expenses.php" class="px-6 py-2.5 border border-slate-300 text-slate-700 font-medium rounded-xl hover:bg-slate-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-medium rounded-xl hover:bg-blue-700 transition-colors shadow-sm hover:shadow-md flex items-center">
                        <i class="fas fa-check mr-2"></i>
                        Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script>updateTypes('<?php echo $expense['type']; ?>');</script>
</body>
</html>