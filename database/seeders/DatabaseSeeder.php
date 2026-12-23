<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->seedTenantsAndMenus();
            $this->seedUsers();
            $this->seedOrders();
        });
    }

    private function seedTenantsAndMenus(): void
    {
        $kopi = 'images/menu/cat-kopi.svg';
        $minuman = 'images/menu/cat-minuman.svg';
        $makanan = 'images/menu/cat-makanan.svg';

        $data = [
            [
                'name' => 'Kantin Asri 2', 'slug' => 'kantin-asri-2', 'tags' => 'Kopi • Teh • Jus',
                'logo' => 'images/tenants/kantin-asri-2.jpg', 'banner' => 'images/banner/tenant-minuman.svg',
                'rating' => 4.8, 'prep_time' => '5-10 mnt',
                'menus' => [
                    ['Cappucino', 'Minuman', 4000, 'Cappucino panas creamy', $kopi],
                    ['Milo', 'Minuman', 4000, 'Cokelat malt hangat', $minuman],
                    ['Vanila Latte', 'Minuman', 4000, 'Latte aroma vanila', $kopi],
                    ['STMJ', 'Minuman', 5000, 'Susu telur madu jahe', $minuman],
                    ['Lemon Tea', 'Minuman', 4000, 'Teh lemon hangat', $minuman],
                    ['Green Tea', 'Minuman', 4000, 'Teh hijau hangat', $minuman],
                    ['Tea', 'Minuman', 3000, 'Teh manis hangat', $minuman],
                    ['Hot Orange', 'Minuman', 4000, 'Jeruk hangat segar', $minuman],
                    ['Tarikh Tea', 'Minuman', 4000, 'Teh tarik khas', $minuman],
                    ['Black Coffe', 'Minuman', 4000, 'Kopi hitam panas', $kopi],
                    ['Wedang Jahe', 'Minuman', 4000, 'Wedang jahe hangat', $minuman],
                    ['Ice Cappucino', 'Minuman', 5000, 'Cappucino dingin', $kopi],
                    ['Ice Milo', 'Minuman', 5000, 'Milo dingin segar', $minuman],
                    ['Ice Vanila Latte', 'Minuman', 5000, 'Vanila latte dingin', $kopi],
                    ['Ice Choco/Mocca', 'Minuman', 5000, 'Cokelat mocca dingin', $kopi],
                    ['Ice Lemon Tea', 'Minuman', 5000, 'Lemon tea dingin', $minuman],
                    ['Ice Green Tea', 'Minuman', 5000, 'Green tea dingin', $minuman],
                    ['Ice Orange', 'Minuman', 5000, 'Jeruk dingin segar', $minuman],
                    ['Ice Tarikh Tea', 'Minuman', 5000, 'Teh tarik dingin', $minuman],
                    ['Ice Tea', 'Minuman', 5000, 'Es teh manis segar', $minuman],
                    ['Josua', 'Minuman', 4000, 'Jeruk susu segar', $minuman],
                    ['Juice Apel', 'Minuman', 9000, 'Jus apel segar', $minuman],
                    ['Juice Alpukat', 'Minuman', 10000, 'Jus alpukat kental', $minuman],
                    ['Juice Melon', 'Minuman', 9000, 'Jus melon segar', $minuman],
                    ['Juice Jambu', 'Minuman', 9000, 'Jus jambu merah', $minuman],
                    ['Juice Tomat', 'Minuman', 9000, 'Jus tomat segar', $minuman],
                    ['Juice Mangga', 'Minuman', 10000, 'Jus mangga manis', $minuman],
                    ['Juice Strawberry', 'Minuman', 10000, 'Jus strawberry segar', $minuman],
                    ['Juice Buah Naga', 'Minuman', 10000, 'Jus buah naga merah', $minuman],
                    ['Juice Sirsak', 'Minuman', 9000, 'Jus sirsak segar', $minuman],
                ],
            ],
            [
                'name' => 'Tahu Telor', 'slug' => 'tahu-telor', 'tags' => 'Tahu • Telor • Lontong',
                'logo' => 'images/tenants/tahu-telor.jpg', 'banner' => 'images/banner/tenant-makanan.svg',
                'rating' => 4.7, 'prep_time' => '10-15 mnt',
                'menus' => [
                    ['Tahu Telor Nasi', 'Makanan', 14000, 'Tahu telor dengan nasi', $makanan],
                    ['Tahu Telor Lontong', 'Makanan', 14000, 'Tahu telor dengan lontong', $makanan],
                    ['Tahu Bumbu Nasi', 'Makanan', 12000, 'Tahu bumbu dengan nasi', $makanan],
                    ['Tahu Bumbu Lontong', 'Makanan', 12000, 'Tahu bumbu dengan lontong', $makanan],
                    ['Tahu Telor', 'Makanan', 12000, 'Tahu telor saus kacang', $makanan],
                ],
            ],
            [
                'name' => 'Warung Banjar Bu AJI', 'slug' => 'warung-banjar-bu-aji', 'tags' => 'Nasi Kuning • Soto • Banjar',
                'logo' => 'images/tenants/warung-banjar-bu-aji.jpg', 'banner' => 'images/banner/tenant-makanan.svg',
                'rating' => 4.8, 'prep_time' => '10-15 mnt',
                'menus' => [
                    ['Nasi Kuning Telur', 'Makanan', 12000, 'Nasi kuning lauk telur', $makanan],
                    ['Nasi Kuning Dadar', 'Makanan', 12000, 'Nasi kuning telur dadar', $makanan],
                    ['Nasi Kuning Hati', 'Makanan', 12000, 'Nasi kuning lauk hati', $makanan],
                    ['Nasi Kuning Ayam', 'Makanan', 13000, 'Nasi kuning lauk ayam', $makanan],
                    ['Nasi Kuning Daging', 'Makanan', 17000, 'Nasi kuning lauk daging', $makanan],
                    ['Tongseng Daging + Telur', 'Makanan', 15000, 'Tongseng daging plus telur', $makanan],
                    ['Soto Banjar Biasa', 'Makanan', 12000, 'Soto banjar khas', $makanan],
                    ['Soto Banjar Spesial', 'Makanan', 13000, 'Soto banjar isi lengkap', $makanan],
                    ['Soto Banjar Istimewa', 'Makanan', 15000, 'Soto banjar porsi istimewa', $makanan],
                ],
            ],
            [
                'name' => 'Kedai Bu Mumun', 'slug' => 'kedai-bu-mumun', 'tags' => 'Ayam • Gepuk • Bakar',
                'logo' => 'images/tenants/kedai-bu-mumun.jpg', 'banner' => 'images/banner/tenant-makanan.svg',
                'rating' => 4.6, 'prep_time' => '12-18 mnt',
                'menus' => [
                    ['Ayam Gepuk Bakar', 'Makanan', 15000, 'Ayam gepuk bakar sambal', $makanan],
                ],
            ],
            [
                'name' => 'Tabuah Rendang', 'slug' => 'tabuah-rendang', 'tags' => 'Rendang • Balado • Padang',
                'logo' => 'images/tenants/tabuah-rendang.jpg', 'banner' => 'images/banner/tenant-makanan.svg',
                'rating' => 4.9, 'prep_time' => '10-15 mnt',
                'menus' => [
                    ['Rendang Daging', 'Makanan', 15000, 'Rendang daging sapi empuk', $makanan],
                    ['Rendang Ayam', 'Makanan', 13000, 'Rendang ayam bumbu kaya', $makanan],
                    ['Ayam Balado', 'Makanan', 13000, 'Ayam sambal balado merah', $makanan],
                    ['Tuna Balado', 'Makanan', 15000, 'Tuna sambal balado', $makanan],
                    ['Rendang Suwir', 'Makanan', 13000, 'Rendang daging suwir', $makanan],
                    ['Telor Balado', 'Makanan', 10000, 'Telur sambal balado', $makanan],
                    ['Perkedel', 'Makanan', 3000, 'Perkedel kentang gurih', $makanan],
                ],
            ],
        ];

        foreach ($data as $t) {
            $tenant = Tenant::create([
                'name' => $t['name'], 'slug' => $t['slug'], 'tags' => $t['tags'],
                'logo' => $t['logo'], 'banner' => $t['banner'],
                'rating' => $t['rating'], 'prep_time' => $t['prep_time'], 'is_open' => true,
            ]);
            foreach ($t['menus'] as $m) {
                $base = 'images/menu/' . Str::slug($m[0]);
                $photo = $m[4];
                foreach (['.jpg', '.png'] as $ext) {
                    if (file_exists(public_path($base . $ext))) {
                        $photo = $base . $ext;
                        break;
                    }
                }
                Menu::create([
                    'tenant_id' => $tenant->id, 'name' => $m[0], 'category' => $m[1],
                    'price' => $m[2], 'description' => $m[3], 'photo' => $photo, 'is_available' => true,
                ]);
            }
        }
    }

    private function seedUsers(): void
    {
        $emails = [
            'kantin-asri-2'        => 'asri@kantin.id',
            'tahu-telor'           => 'tahu@kantin.id',
            'warung-banjar-bu-aji' => 'banjar@kantin.id',
            'kedai-bu-mumun'       => 'mumun@kantin.id',
            'tabuah-rendang'       => 'rendang@kantin.id',
        ];

        User::create([
            'name' => 'Kasir Pusat', 'email' => 'kasir.pusat@kantin.id',
            'password' => Hash::make('12345'), 'role' => 'kasir',
        ]);

        foreach (Tenant::all() as $tenant) {
            User::create([
                'name'      => $tenant->name,
                'email'     => $emails[$tenant->slug] ?? $tenant->slug . '@kantin.id',
                'password'  => Hash::make('12345'),
                'role'      => 'tenant',
                'tenant_id' => $tenant->id,
            ]);
        }
    }

    private function seedOrders(): void
    {
        $tenants = Tenant::with('menus')->get();
        $today = Carbon::today();

        for ($offset = -6; $offset <= 3; $offset++) {
            $day = $today->copy()->addDays($offset);
            foreach ($tenants as $tenant) {
                if ($tenant->menus->isEmpty()) {
                    continue;
                }
                $count = rand(6, 16);
                for ($i = 1; $i <= $count; $i++) {
                    $this->makeOrder($tenant, $day, $i);
                }
            }
        }
    }

    private function makeOrder(Tenant $tenant, Carbon $day, int $index): void
    {
        $picked = $tenant->menus->shuffle()->take(rand(1, min(3, $tenant->menus->count())));

        $subtotal = 0;
        $rows = [];
        foreach ($picked as $menu) {
            $qty = rand(1, 2);
            $subtotal += $menu->price * $qty;
            $rows[] = [$menu->name, $qty, null];
        }
        $fee = $subtotal > 12000 ? 2000 : 0;

        $status = 'done';
        if ($day->isToday()) {
            $status = match (true) {
                $index <= 2  => 'new',
                $index === 3 => 'preparing',
                $index === 4 => 'ready',
                default      => 'done',
            };
        }

        $code = strtoupper(substr($this->initials($tenant->name), 0, 2))
            . '-' . $day->format('md') . str_pad((string) $index, 2, '0', STR_PAD_LEFT);

        $order = Order::create([
            'code' => $code,
            'tenant_id' => $tenant->id,
            'table_number' => (string) rand(1, 20),
            'status' => $status,
            'payment_method' => rand(1, 4) === 1 ? 'Tunai' : 'QRIS',
            'is_paid' => true,
            'subtotal' => $subtotal,
            'service_fee' => $fee,
            'total' => $subtotal + $fee,
            'created_at' => $day->copy()->setTime(rand(8, 20), rand(0, 59)),
            'updated_at' => $day->copy()->setTime(rand(8, 20), rand(0, 59)),
        ]);

        $this->addItems($tenant, $order, $rows);
    }

    private function addItems(Tenant $tenant, Order $order, array $rows): void
    {
        foreach ($rows as [$name, $qty, $note]) {
            $menu = $tenant->menus->firstWhere('name', $name);
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id'  => $menu?->id,
                'name'     => $name,
                'price'    => $menu?->price ?? 0,
                'qty'      => $qty,
                'note'     => $note,
            ]);
        }
    }

    private function initials(string $name): string
    {
        return collect(explode(' ', $name))->map(fn ($w) => strtoupper($w[0] ?? ''))->take(2)->implode('');
    }
}
