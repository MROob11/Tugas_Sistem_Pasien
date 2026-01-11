<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Klinik Modern</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">
    
    
    <aside class="w-64 bg-slate-900 text-white flex flex-col shadow-2xl transition-all duration-300">
        <div class="p-6 border-b border-slate-700 flex items-center gap-3">
            <i class="ph-fill ph-first-aid text-teal-400 text-3xl"></i>
            <span class="text-xl font-bold tracking-wide">MediCare<span class="text-teal-400">Admin</span></span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-teal-600 hover:text-white transition-colors group <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-teal-600 text-white shadow-lg shadow-teal-900/50' : 'text-slate-400'; ?>">
                <i class="ph ph-squares-four text-xl"></i>
                <span class="font-medium">Dashboard Pasien</span>
            </a>
            
            <a href="form_pasien.php" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-teal-600 hover:text-white transition-colors group <?php echo basename($_SERVER['PHP_SELF']) == 'form_pasien.php' ? 'bg-teal-600 text-white shadow-lg shadow-teal-900/50' : 'text-slate-400'; ?>">
                <i class="ph ph-user-plus text-xl"></i>
                <span class="font-medium">Tambah Pasien</span>
            </a>
        </nav>

        <div class="p-4 border-t border-slate-700">
            <div class="flex items-center gap-3 px-4 py-2 text-slate-400 text-sm">
                <i class="ph ph-user-circle text-2xl"></i>
                <div>
                    <p class="text-white font-medium">Administrator</p>
                    <p class="text-xs">admin@klinik.com</p>
                </div>
            </div>
        </div>
    </aside>

    
    <main class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <header class="bg-white h-16 shadow-sm border-b border-slate-200 flex items-center justify-between px-8 z-10">
            <h2 class="text-xl font-bold text-slate-800">
                <?php 
                    if(basename($_SERVER['PHP_SELF']) == 'index.php') echo 'Overview Pasien';
                    elseif(basename($_SERVER['PHP_SELF']) == 'form_pasien.php') echo 'Registrasi Pasien Baru';
                    elseif(basename($_SERVER['PHP_SELF']) == 'detail_pasien.php') echo 'Detail Rekam Medis';
                ?>
            </h2>
            
            <div class="text-sm text-slate-400 italic">
                <?php echo date('l, d F Y'); ?>
            </div>
        </header>

        
        <div class="flex-1 overflow-y-auto p-8 scroll-smooth">