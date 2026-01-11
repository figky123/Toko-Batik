<?php
$kab_id = $_POST['kab_id'] ?? null;
$kurir  = $_POST['kurir']  ?? null;
$asal   = $_POST['asal']   ?? null;
$berat  = isset($_POST['berat']) ? (int)$_POST['berat'] : 0;

if (!$kab_id || !$kurir || $berat <= 0) {
    echo "<option value=''>Data ongkir tidak valid</option>";
    exit;
}

// Berat dibulatkan per kg
$kg = ceil($berat / 1000);

// Dummy tarif per kurir
$tarif = [
    'jne' => [
        [
            'paket' => 'REG',
            'harga_per_kg' => 9000,
            'etd' => '2-3 hari',
        ],
        [
            'paket' => 'YES',
            'harga_per_kg' => 15000,
            'etd' => '1-2 hari',
        ],
        [
            'paket' => 'OKE',
            'harga_per_kg' => 8000,
            'etd' => '3-5 hari',
        ],
    ],
    'tiki' => [
        [
            'paket' => 'REG',
            'harga_per_kg' => 8500,
            'etd' => '2-3 hari',
        ],
        [
            'paket' => 'ONS',
            'harga_per_kg' => 14000,
            'etd' => '1-2 hari',
        ],
    ],
    'pos' => [
        [
            'paket' => 'Kilat',
            'harga_per_kg' => 8000,
            'etd' => '3-4 hari',
        ],
        [
            'paket' => 'Express',
            'harga_per_kg' => 13000,
            'etd' => '2-3 hari',
        ],
    ],
];

if (!isset($tarif[$kurir])) {
    echo "<option value=''>Kurir tidak tersedia</option>";
    exit;
}

echo "<option value=''>Pilih Paket Pengiriman</option>";

foreach ($tarif[$kurir] as $item) {
    $total = $item['harga_per_kg'] * $kg;

    echo "<option 
        value='".$total."'
        paket='".$item['paket']."'
        ongkir='".$total."'
        etd='".$item['etd']."'
    >".strtoupper($kurir)." - ".$item['paket']." (Rp ".number_format($total)." - $kg kg, Est. ".$item['etd'].")</option>";
}
?>
