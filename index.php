<?php 
require_once 'db_connect.php';
include 'header.php'; 


$cari = isset($_GET['cari']) ? $_GET['cari'] : '';

if ($cari) {
    
    $sql = "SELECT * FROM pasien WHERE nama_pasien LIKE :keyword OR id_pasien LIKE :keyword ORDER BY id_pasien ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['keyword' => "%$cari%"]);
} else {
    
    $stmt = $pdo->query("SELECT * FROM pasien ORDER BY id_pasien ASC");
}

$pasiens = $stmt->fetchAll();
?>

<div class="space-y-6">
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4">
            <div class="bg-teal-100 p-3 rounded-xl text-teal-600"><i class="ph-fill ph-users text-2xl"></i></div>
            <div>
                <h4 class="text-slate-500 text-sm font-medium">Total Pasien</h4>
                <p class="text-2xl font-bold text-slate-800"><?php echo count($pasiens); ?></p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4">
            <div class="bg-blue-100 p-3 rounded-xl text-blue-600"><i class="ph-fill ph-clock-counter-clockwise text-2xl"></i></div>
            <div>
                <h4 class="text-slate-500 text-sm font-medium">Data Baru (Hari Ini)</h4>
                <p class="text-2xl font-bold text-slate-800">5</p> 
            </div>
        </div>
        <div class="bg-gradient-to-r from-slate-800 to-slate-900 p-6 rounded-2xl shadow-lg text-white flex justify-between items-center">
            <div>
                <h4 class="text-slate-300 text-sm">Aksi Cepat</h4>
                <p class="text-lg font-bold mt-1">Input Pasien</p>
            </div>
            <a href="form_pasien.php" class="bg-white text-slate-900 p-3 rounded-full hover:bg-teal-400 transition shadow-lg">
                <i class="ph-bold ph-plus"></i>
            </a>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-bold text-lg text-slate-800">
                <?php echo $cari ? "Hasil Pencarian: '$cari'" : "Database Pasien Terdaftar"; ?>
            </h3>
            
            
            <form action="" method="GET" class="relative w-72">
                <input type="text" name="cari" 
                       value="<?php echo htmlspecialchars($cari); ?>" 
                       placeholder="Cari nama atau ID..." 
                       class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-teal-500 transition-colors shadow-sm">
                <i class="ph ph-magnifying-glass absolute left-3 top-2.5 text-slate-400"></i>
                
                <?php if($cari): ?>
                    
                    <a href="index.php" class="absolute right-3 top-2.5 text-slate-400 hover:text-red-500">
                        <i class="ph-bold ph-x"></i>
                    </a>
                <?php endif; ?>
            </form>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
                        <th class="p-4 font-semibold border-b border-slate-100">ID</th>
                        <th class="p-4 font-semibold border-b border-slate-100">Nama Pasien</th>
                        <th class="p-4 font-semibold border-b border-slate-100">Alamat</th>
                        <th class="p-4 font-semibold border-b border-slate-100">Terdaftar</th>
                        <th class="p-4 font-semibold border-b border-slate-100 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                    <?php if(count($pasiens) > 0): ?>
                        <?php foreach($pasiens as $p): ?>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4 font-mono text-slate-400">
                            <td class="p-4 font-medium text-slate-900">
                                
                                <?php 
                                    if($cari) {
                                        echo preg_replace('/(' . preg_quote($cari, '/') . ')/i', '<span class="bg-yellow-200">$1</span>', htmlspecialchars($p['nama_pasien']));
                                    } else {
                                        echo htmlspecialchars($p['nama_pasien']); 
                                    }
                                ?>
                            </td>
                            <td class="p-4 text-slate-500 truncate max-w-xs"><?php echo htmlspecialchars($p['alamat']); ?></td>
                            <td class="p-4 text-slate-500"><?php echo date('d M Y', strtotime($p['created_at'])); ?></td>
                            <td class="p-4 text-center">
                                <a href="detail_pasien.php?id=<?php echo $p['id_pasien']; ?>" 
                                   class="inline-flex items-center gap-1 bg-teal-50 text-teal-700 px-3 py-1.5 rounded-md hover:bg-teal-100 transition font-medium text-xs border border-teal-200">
                                    <i class="ph-bold ph-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="p-12 text-center">
                                <div class="flex flex-col items-center justify-center text-slate-400">
                                    <i class="ph ph-magnifying-glass text-4xl mb-2 opacity-50"></i>
                                    <p>Tidak ditemukan data pasien dengan kata kunci "<strong><?php echo htmlspecialchars($cari); ?></strong>".</p>
                                    <a href="index.php" class="mt-4 text-teal-600 font-bold hover:underline">Reset Pencarian</a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>