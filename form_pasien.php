<?php include 'header.php'; ?>

<div class="max-w-4xl mx-auto">
    
    <div class="bg-gradient-to-r from-teal-500 to-emerald-600 rounded-2xl p-8 mb-8 text-white shadow-xl shadow-teal-200 relative overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-3xl font-bold mb-2">Formulir Pasien Baru</h1>
            <p class="opacity-90">Silakan lengkapi data pasien utama dan kontak darurat di bawah ini.</p>
        </div>
        <i class="ph ph-files text-9xl absolute -right-4 -bottom-8 opacity-20 transform rotate-12"></i>
    </div>

    <form action="proses_pasien.php" method="POST" class="space-y-6">       
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-6 border-b border-slate-100 pb-4">
                <div class="bg-blue-100 p-2 rounded-lg text-blue-600"><i class="ph-fill ph-user text-xl"></i></div>
                <h3 class="text-lg font-bold text-slate-800">Data Utama Pasien</h3>
            </div>
            
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap Pasien</label>
                    <input type="text" name="nama_pasien" required placeholder="Contoh: Budi Santoso"
                        class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Domisili</label>
                    <textarea name="alamat" required rows="3" placeholder="Masukkan alamat lengkap..."
                        class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all outline-none"></textarea>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-6 border-b border-slate-100 pb-4">
                <div class="bg-rose-100 p-2 rounded-lg text-rose-600"><i class="ph-fill ph-phone-plus text-xl"></i></div>
                <h3 class="text-lg font-bold text-slate-800">Kontak Darurat (Wajib Isi 2)</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                
                <div class="bg-slate-50 p-5 rounded-xl border border-slate-200 hover:border-teal-400 transition-colors relative group">
                    <div class="absolute -top-3 -right-3 bg-slate-800 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">Kontak 
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs uppercase font-bold text-slate-500 mb-1">Nama Kontak</label>
                            <input type="text" name="kontak_nama[]" required 
                                class="w-full px-3 py-2 bg-white rounded border border-slate-300 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs uppercase font-bold text-slate-500 mb-1">Nomor Telepon</label>
                            <input type="number" name="kontak_telepon[]" required 
                                class="w-full px-3 py-2 bg-white rounded border border-slate-300 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs uppercase font-bold text-slate-500 mb-1">Hubungan</label>
                            <select name="kontak_hubungan[]" class="w-full px-3 py-2 bg-white rounded border border-slate-300 focus:border-teal-500 outline-none">
                                <option value="Orang Tua">Orang Tua</option>
                                <option value="Suami/Istri">Suami/Istri</option>
                                <option value="Saudara">Saudara Kandung</option>
                                <option value="Kerabat">Kerabat Lain</option>
                            </select>
                        </div>
                    </div>
                </div>

                
                <div class="bg-slate-50 p-5 rounded-xl border border-slate-200 hover:border-teal-400 transition-colors relative group">
                    <div class="absolute -top-3 -right-3 bg-slate-800 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">Kontak 
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs uppercase font-bold text-slate-500 mb-1">Nama Kontak</label>
                            <input type="text" name="kontak_nama[]" required 
                                class="w-full px-3 py-2 bg-white rounded border border-slate-300 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs uppercase font-bold text-slate-500 mb-1">Nomor Telepon</label>
                            <input type="number" name="kontak_telepon[]" required 
                                class="w-full px-3 py-2 bg-white rounded border border-slate-300 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs uppercase font-bold text-slate-500 mb-1">Hubungan</label>
                            <select name="kontak_hubungan[]" class="w-full px-3 py-2 bg-white rounded border border-slate-300 focus:border-teal-500 outline-none">
                                <option value="Orang Tua">Orang Tua</option>
                                <option value="Suami/Istri">Suami/Istri</option>
                                <option value="Saudara">Saudara Kandung</option>
                                <option value="Kerabat">Kerabat Lain</option>
                            </select>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        
        <div class="flex justify-end pt-4">
            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-teal-600/30 transform hover:-translate-y-1 transition-all flex items-center gap-2">
                <i class="ph-bold ph-paper-plane-right"></i>
                Simpan Data Transaksi
            </button>
        </div>

    </form>
</div>

<?php include 'footer.php'; ?>