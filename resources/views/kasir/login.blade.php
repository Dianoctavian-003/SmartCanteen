@include('partials.auth-login', [
    'brandSub'      => 'Panel Kasir & Keuangan',
    'title'         => 'Masuk Kasir',
    'subtitle'      => 'Pantau pemasukan seluruh tenant kantin',
    'action'        => route('kasir.login.submit'),
    'idLabel'       => 'ID Kasir',
    'idPlaceholder' => 'user@gmail.com',
    'footer'        => 'Butuh bantuan akses? <a href="https://wa.me/6282389522932" target="_blank" rel="noopener" class="font-bold text-brand">Hubungi admin kantin</a>',
    'demo'          => 'Demo: kasir.pusat@kantin.id / 12345',
])
