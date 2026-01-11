<?php 
require_once 'db_connect.php';
include 'header.php'; 

$id_pasien = isset($_GET['id']) ? $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM pasien WHERE id_pasien = ?");
$stmt->execute([$id_pasien]);
$pasien = $stmt->fetch();

if (!$pasien) {
    echo "<div class='p-8 text-center text-red-500 font-bold'>Data Pasien Tidak Ditemukan!</div>";
    include 'footer.php';
    exit;
}


$stmtKontak = $pdo->prepare("SELECT * FROM kontak_darurat WHERE id_pasien_fk = ?");
$stmtKontak->execute([$id_pasien]);
$kontaks = $stmtKontak->fetchAll();
?>


<?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
<div class="mb-6 bg-green-100 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2 animate-pulse">
    <i class="ph-fill ph-check-circle text-xl"></i>
    <span><strong>Berhasil!</strong> Data pasien dan kontak darurat telah disimpan dengan aman.</span>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden text-center p-8 sticky top-6">
            <div class="w-24 h-24 bg-slate-200 rounded-full mx-auto mb-4 flex items-center justify-center text-slate-400 text-4xl border-4 border-slate-50">
                <i class="ph-fill ph-user"></i>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 mb-1"><?php echo htmlspecialchars($pasien['nama_pasien']); ?></h2>
            <span class="bg-teal-100 text-teal-700 text-xs px-3 py-1 rounded-full font-bold uppercase tracking-wide">Pasien Umum</span>
            
            <div class="mt-8 text-left space-y-4 border-t border-slate-100 pt-6">
                <div>
                    <label class="text-xs text-slate-400 font-bold uppercase block">ID Rekam Medis</label>
                    <p class="font-mono text-slate-700">
                </div>
                <div>
                    <label class="text-xs text-slate-400 font-bold uppercase block">Tanggal Daftar</label>
                    <p class="text-slate-700"><?php echo date('d F Y, H:i', strtotime($pasien['created_at'])); ?></p>
                </div>
                <div>
                    <label class="text-xs text-slate-400 font-bold uppercase block">Alamat</label>
                    <p class="text-slate-700 leading-relaxed"><?php echo htmlspecialchars($pasien['alamat']); ?></p>
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t border-slate-100">
                <a href="index.php" class="block w-full py-2 border border-slate-300 rounded-lg text-slate-600 hover:bg-slate-50 transition text-sm font-medium">
                    <i class="ph-bold ph-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    
    <div class="lg:col-span-2 space-y-6">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <i class="ph-fill ph-address-book text-teal-600"></i> Kontak Darurat
            </h3>
            <span class="text-sm bg-slate-200 text-slate-600 px-2 py-1 rounded-md font-bold"><?php echo count($kontaks); ?> Kontak</span>
        </div>

        <?php if(count($kontaks) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach($kontaks as $k): ?>
                <div class="bg-white p-6 rounded-xl border-l-4 border-teal-500 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-xs font-bold text-teal-600 uppercase tracking-wide mb-1"><?php echo htmlspecialchars($k['hubungan']); ?></p>
                            <h4 class="text-lg font-bold text-slate-800"><?php echo htmlspecialchars($k['nama_kontak']); ?></h4>
                        </div>
                        <div class="bg-teal-50 p-2 rounded-full text-teal-600">
                            <i class="ph-fill ph-phone"></i>
                        </div>
                    </div>
                    
                    <div class="bg-slate-50 px-4 py-3 rounded-lg flex items-center justify-between">
                        <span class="font-mono text-slate-700 font-medium text-lg"><?php echo htmlspecialchars($k['telepon']); ?></span>
                        <button class="text-xs bg-white border border-slate-200 px-2 py-1 rounded hover:bg-slate-100">Copy</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-yellow-50 border border-yellow-200 p-6 rounded-xl text-yellow-800 text-center">
                Belum ada kontak darurat yang terdaftar.
            </div>
        <?php endif; ?>

        
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-6 text-white mt-8 shadow-xl">
            <div class="flex items-start gap-4">
                <i class="ph-duotone ph-info text-3xl text-teal-400"></i>
                <div>
                    <h4 class="font-bold text-lg mb-1">Catatan Sistem</h4>
                    <p class="text-slate-300 text-sm leading-relaxed">
                        Data kontak darurat di atas diambil menggunakan kueri basis data relasional berdasarkan Foreign Key 
                        <code>id_pasien_fk</code>. Pastikan menghubungi kontak prioritas (hubungan keluarga dekat) terlebih dahulu dalam keadaan darurat.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>