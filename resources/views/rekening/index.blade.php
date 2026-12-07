<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank & Rekening Donasi | DonasiPeduli</title>
    <link rel="stylesheet" href="{{ asset('css/rekening.css') }}">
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
  <nav><a href="{{ route('home') }}">Dashboard</a><a href="{{ route('home') }}">Campaign</a><a href="{{ route('rekening.index') }}" class="active">Bank & Rekening</a></nav>
</header>
<main class="container">
  <section class="page-heading"><div><p class="breadcrumb">Dashboard / Master Data</p><h1>Bank & Rekening Donasi</h1><p class="description">Kelola informasi rekening bank dan e-wallet untuk menerima donasi secara transparan.</p></div><div class="heading-icon">🏦</div></section>

  @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="errors"><strong>Periksa kembali data:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

  <section class="summary">
    <div class="summary-card"><div class="summary-icon blue">🏦</div><div><p>Total Rekening</p><h2>{{ $totalRekening }}</h2></div></div>
    <div class="summary-card"><div class="summary-icon green">✓</div><div><p>Rekening Aktif</p><h2>{{ $rekeningAktif }}</h2></div></div>
    <div class="summary-card"><div class="summary-icon purple">💳</div><div><p>Jenis Pembayaran</p><h2>{{ $totalJenis }}</h2></div></div>
  </section>

  <section class="content-grid">
    <div class="panel">
      <div class="panel-heading"><div><h2>{{ $editing ? 'Edit Rekening' : 'Tambah Rekening' }}</h2><p>{{ $editing ? 'Perbarui informasi rekening tujuan donasi.' : 'Masukkan informasi rekening tujuan donasi.' }}</p></div><span class="heading-number">01</span></div>
      <form method="POST" action="{{ $editing ? route('rekening.update', $editing) : route('rekening.store') }}">
        @csrf @if($editing) @method('PUT') @endif
        <label for="nama_bank">Nama Bank / E-Wallet</label>
        <select id="nama_bank" name="nama_bank" required>
            <option value="">Pilih bank atau e-wallet</option>
            @foreach(['BCA','BRI','BNI','Mandiri','DANA','OVO','GoPay','ShopeePay'] as $bank)
                <option value="{{ $bank }}" @selected(old('nama_bank', $editing->nama_bank ?? '') === $bank)>{{ $bank }}</option>
            @endforeach
        </select>
        <label for="jenis_pembayaran">Jenis Pembayaran</label>
        <select id="jenis_pembayaran" name="jenis_pembayaran" required>
            <option value="Bank" @selected(old('jenis_pembayaran', $editing->jenis_pembayaran ?? 'Bank') === 'Bank')>Transfer Bank</option>
            <option value="E-Wallet" @selected(old('jenis_pembayaran', $editing->jenis_pembayaran ?? '') === 'E-Wallet')>E-Wallet</option>
        </select>
        <label for="nomor_rekening">Nomor Rekening / Akun</label>
        <input id="nomor_rekening" name="nomor_rekening" value="{{ old('nomor_rekening', $editing->nomor_rekening ?? '') }}" required maxlength="30" placeholder="Masukkan nomor rekening">
        <label for="pemilik">Nama Pemilik Rekening</label>
        <input id="pemilik" name="pemilik" value="{{ old('pemilik', $editing->pemilik ?? '') }}" required maxlength="120" placeholder="Contoh: Yayasan Donasi Peduli">
        <label for="logo">Logo / Inisial</label>
        <input id="logo" name="logo" value="{{ old('logo', $editing->logo ?? '') }}" required maxlength="10" placeholder="Contoh: BCA">
        <label for="status">Status Rekening</label>
        <select id="status" name="status">
            <option value="Aktif" @selected(old('status', $editing->status ?? 'Aktif') === 'Aktif')>Aktif</option>
            <option value="Nonaktif" @selected(old('status', $editing->status ?? '') === 'Nonaktif')>Nonaktif</option>
        </select>
        <div class="form-actions">
            <a href="{{ route('rekening.index') }}" class="btn-reset" style="text-align:center;text-decoration:none;padding:12px;border-radius:8px">{{ $editing ? 'Batal' : 'Reset' }}</a>
            <button type="submit" class="btn-primary">{{ $editing ? 'Simpan Perubahan' : '+ Simpan Rekening' }}</button>
        </div>
      </form>
    </div>

    <div class="panel">
      <div class="panel-heading"><div><h2>Daftar Rekening</h2><p>Daftar rekening penerima donasi.</p></div></div>
      <form class="search-box" method="GET" action="{{ route('rekening.index') }}">
          <input type="search" name="search" value="{{ $search }}" placeholder="Cari bank atau pemilik rekening...">
      </form>
      <div class="table-wrapper">
        <table>
          <thead><tr><th>Bank</th><th>Nomor Rekening</th><th>Pemilik</th><th>Jenis</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            @forelse($rekenings as $rekening)
            <tr>
              <td><div class="bank-info"><span class="bank-logo">{{ $rekening->logo }}</span><span>{{ $rekening->nama_bank }}</span></div></td>
              <td>{{ $rekening->nomor_rekening }}</td>
              <td>{{ $rekening->pemilik }}</td>
              <td>{{ $rekening->jenis_pembayaran }}</td>
              <td><span class="badge {{ $rekening->status === 'Aktif' ? 'active' : 'inactive' }}">{{ $rekening->status }}</span></td>
              <td style="white-space:nowrap">
                <a class="btn-edit" href="{{ route('rekening.index', ['edit' => $rekening->id]) }}">Edit</a>
                <form class="btn-delete-form" method="POST" action="{{ route('rekening.destroy', $rekening) }}" onsubmit="return confirm('Yakin ingin menghapus rekening ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn-delete" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
            @empty
            <tr><td colspan="6" class="empty">Belum ada data rekening. Silakan tambahkan rekening baru.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <p class="table-note">* Data awal merupakan data contoh untuk keperluan tugas. Data baru tersimpan ke database aplikasi.</p>
    </div>
  </section>
  <footer>© 2026 DonasiPeduli · Modul Bank & Rekening · Individu C</footer>
</main>
</body>
</html>
