<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank & Rekening Donasi | DonasiPeduli</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <style>
        .alert{padding:12px 15px;border-radius:8px;margin-bottom:18px;background:#DCFCE7;color:#15803D;border:1px solid #BBF7D0}
        .errors{padding:12px 15px;border-radius:8px;margin-bottom:18px;background:#FEF2F2;color:#B91C1C;border:1px solid #FECACA}
        .btn-edit{border:1px solid #BFDBFE;background:#DBEAFE;color:#1D4ED8;border-radius:8px;padding:8px 10px;cursor:pointer;font-size:13px;font-weight:600;text-decoration:none;margin-right:5px}
        .btn-delete-form{display:inline}
        .empty{text-align:center;padding:28px;color:#64748B}
        .form-hint{font-size:11px;color:#64748B;margin-top:6px}
        .cancel-edit{font-size:12px;color:#64748B;margin-left:8px}
    </style>
</head>
<body>
<header class="navbar">
  <div class="brand"><div class="brand-icon">♡</div><div><h2>DonasiPeduli</h2><p>Platform Donasi Sosial</p></div></div>
  <nav><a href="#">Dashboard</a><a href="#">Campaign</a><a href="<?php echo e(route('rekening.index')); ?>" class="active">Bank & Rekening</a></nav>
</header>
<main class="container">
  <section class="page-heading"><div><p class="breadcrumb">Dashboard / Master Data</p><h1>Bank & Rekening Donasi</h1><p class="description">Kelola informasi rekening bank dan e-wallet untuk menerima donasi secara transparan.</p></div><div class="heading-icon">🏦</div></section>

  <?php if(session('success')): ?><div class="alert"><?php echo e(session('success')); ?></div><?php endif; ?>
  <?php if($errors->any()): ?><div class="errors"><strong>Periksa kembali data:</strong><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>

  <section class="summary">
    <div class="summary-card"><div class="summary-icon blue">🏦</div><div><p>Total Rekening</p><h2><?php echo e($totalRekening); ?></h2></div></div>
    <div class="summary-card"><div class="summary-icon green">✓</div><div><p>Rekening Aktif</p><h2><?php echo e($rekeningAktif); ?></h2></div></div>
    <div class="summary-card"><div class="summary-icon purple">💳</div><div><p>Jenis Pembayaran</p><h2><?php echo e($totalJenis); ?></h2></div></div>
  </section>

  <section class="content-grid">
    <div class="panel">
      <div class="panel-heading"><div><h2><?php echo e($editing ? 'Edit Rekening' : 'Tambah Rekening'); ?></h2><p><?php echo e($editing ? 'Perbarui informasi rekening tujuan donasi.' : 'Masukkan informasi rekening tujuan donasi.'); ?></p></div><span class="heading-number">01</span></div>
      <form method="POST" action="<?php echo e($editing ? route('rekening.update', $editing) : route('rekening.store')); ?>">
        <?php echo csrf_field(); ?> <?php if($editing): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
        <label for="nama_bank">Nama Bank / E-Wallet</label>
        <select id="nama_bank" name="nama_bank" required>
            <option value="">Pilih bank atau e-wallet</option>
            <?php $__currentLoopData = ['BCA','BRI','BNI','Mandiri','DANA','OVO','GoPay','ShopeePay']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($bank); ?>" <?php if(old('nama_bank', $editing->nama_bank ?? '') === $bank): echo 'selected'; endif; ?>><?php echo e($bank); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <label for="jenis_pembayaran">Jenis Pembayaran</label>
        <select id="jenis_pembayaran" name="jenis_pembayaran" required>
            <option value="Bank" <?php if(old('jenis_pembayaran', $editing->jenis_pembayaran ?? 'Bank') === 'Bank'): echo 'selected'; endif; ?>>Transfer Bank</option>
            <option value="E-Wallet" <?php if(old('jenis_pembayaran', $editing->jenis_pembayaran ?? '') === 'E-Wallet'): echo 'selected'; endif; ?>>E-Wallet</option>
        </select>
        <label for="nomor_rekening">Nomor Rekening / Akun</label><input id="nomor_rekening" name="nomor_rekening" value="<?php echo e(old('nomor_rekening', $editing->nomor_rekening ?? '')); ?>" required maxlength="30" placeholder="Masukkan nomor rekening">
        <label for="pemilik">Nama Pemilik Rekening</label><input id="pemilik" name="pemilik" value="<?php echo e(old('pemilik', $editing->pemilik ?? '')); ?>" required maxlength="120" placeholder="Contoh: Yayasan Donasi Peduli">
        <label for="logo">Logo / Inisial</label><input id="logo" name="logo" value="<?php echo e(old('logo', $editing->logo ?? '')); ?>" required maxlength="10" placeholder="Contoh: BCA">
        <label for="status">Status Rekening</label>
        <select id="status" name="status"><option value="Aktif" <?php if(old('status', $editing->status ?? 'Aktif') === 'Aktif'): echo 'selected'; endif; ?>>Aktif</option><option value="Nonaktif" <?php if(old('status', $editing->status ?? '') === 'Nonaktif'): echo 'selected'; endif; ?>>Nonaktif</option></select>
        <div class="form-actions"><a href="<?php echo e(route('rekening.index')); ?>" class="btn-reset" style="text-align:center;text-decoration:none;padding:12px;border-radius:8px"><?php echo e($editing ? 'Batal' : 'Reset'); ?></a><button type="submit" class="btn-primary"><?php echo e($editing ? 'Simpan Perubahan' : '+ Simpan Rekening'); ?></button></div>
      </form>
    </div>

    <div class="panel">
      <div class="panel-heading"><div><h2>Daftar Rekening</h2><p>Daftar rekening penerima donasi.</p></div></div>
      <form class="search-box" method="GET" action="<?php echo e(route('rekening.index')); ?>"><input type="search" name="search" value="<?php echo e($search); ?>" placeholder="Cari bank atau pemilik rekening..."></form>
      <div class="table-wrapper"><table><thead><tr><th>Bank</th><th>Nomor Rekening</th><th>Pemilik</th><th>Jenis</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $rekenings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rekening): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><div class="bank-info"><span class="bank-logo"><?php echo e($rekening->logo); ?></span><span><?php echo e($rekening->nama_bank); ?></span></div></td>
          <td><?php echo e($rekening->nomor_rekening); ?></td><td><?php echo e($rekening->pemilik); ?></td><td><?php echo e($rekening->jenis_pembayaran); ?></td>
          <td><span class="badge <?php echo e($rekening->status === 'Aktif' ? 'active' : 'inactive'); ?>"><?php echo e($rekening->status); ?></span></td>
          <td style="white-space:nowrap"><a class="btn-edit" href="<?php echo e(route('rekening.index', ['edit' => $rekening->id])); ?>">Edit</a><form class="btn-delete-form" method="POST" action="<?php echo e(route('rekening.destroy', $rekening)); ?>" onsubmit="return confirm('Yakin ingin menghapus rekening ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-delete" type="submit">Hapus</button></form></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="empty">Belum ada data rekening. Silakan tambahkan rekening baru.</td></tr>
        <?php endif; ?>
      </tbody></table></div>
      <p class="table-note">* Data awal merupakan data contoh untuk keperluan tugas. Data baru tersimpan ke database MySQL.</p>
    </div>
  </section>
  <footer>© 2026 DonasiPeduli · Modul Bank & Rekening · Individu C</footer>
</main>
</body></html>
<?php /**PATH C:\Users\Tesyha\Downloads\crowdfunding donasi sosial\donasipeduli-laravel\resources\views/rekening/index.blade.php ENDPATH**/ ?>