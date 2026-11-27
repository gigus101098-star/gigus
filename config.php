<?php
// Proyek CF - Website PHP Semija Sekisah
$siteName = 'Semija Sekisah';
$projectName = 'CF';
$tagline = 'Kedai kopi untuk cerita yang hangat';
// Menu contoh - silakan ubah nama dan harga sesuai menu asli Semija Sekisah
$menuItems = [
    ['name' => 'Espresso', 'price' => 18000, 'desc' => 'Ekstrak kopi pekat, disajikan panas'],
    ['name' => 'Americano', 'price' => 20000, 'desc' => 'Espresso dengan air panas, ringan dan bersih'],
    ['name' => 'Cafe Latte', 'price' => 25000, 'desc' => 'Espresso, susu steamed, dan foam lembut'],
    ['name' => 'Cappuccino', 'price' => 25000, 'desc' => 'Espresso, susu, dan foam tebal'],
    ['name' => 'Kopi Susu Semija', 'price' => 22000, 'desc' => 'Kopi susu khas Semija Sekisah'],
    ['name' => 'Matcha Latte', 'price' => 26000, 'desc' => 'Matcha dan susu, manis seimbang'],
];
function formatRupiah($n) { return 'Rp' . number_format($n, 0, ',', '.'); }
