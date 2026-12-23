@include('partials.auth-login', [
    'brandSub'      => 'Panel Admin Tenant',
    'title'         => 'Masuk Akun',
    'subtitle'      => 'Kelola menu & pesanan tenant kamu',
    'action'        => route('tenant.login.submit'),
    'idLabel'       => 'Email / ID Tenant',
    'idPlaceholder' => 'user@gmail.com',
    'footer'        => 'Belum punya akun tenant? <a href="https://wa.me/6282389522932" target="_blank" rel="noopener" class="font-bold text-brand">Hubungi admin kantin</a>',
    'demo'          => 'Demo: asri@kantin.id / 12345',
])
