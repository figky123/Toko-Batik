<?php

$provinsi_id = isset($_GET['prov_id']) ? $_GET['prov_id'] : null;

if (!$provinsi_id) {
    echo "<option value=''>Provinsi tidak valid</option>";
    exit;
}

// Dummy data kota per provinsi
$kota_dummy = [
    // 1: DKI Jakarta
    '1' => [
        [
            'city_id'     => '101',
            'province'    => 'DKI Jakarta',
            'city_name'   => 'Jakarta Pusat',
            'type'        => 'Kota',
            'postal_code' => '10110',
        ],
        [
            'city_id'     => '102',
            'province'    => 'DKI Jakarta',
            'city_name'   => 'Jakarta Selatan',
            'type'        => 'Kota',
            'postal_code' => '12110',
        ],
    ],
    // 2: Jawa Barat
    '2' => [
        [
            'city_id'     => '201',
            'province'    => 'Jawa Barat',
            'city_name'   => 'Bandung',
            'type'        => 'Kota',
            'postal_code' => '40111',
        ],
        [
            'city_id'     => '202',
            'province'    => 'Jawa Barat',
            'city_name'   => 'Bekasi',
            'type'        => 'Kota',
            'postal_code' => '17111',
        ],
    ],
    // 3: Jawa Tengah
    '3' => [
        [
            'city_id'     => '301',
            'province'    => 'Jawa Tengah',
            'city_name'   => 'Semarang',
            'type'        => 'Kota',
            'postal_code' => '50111',
        ],
        [
            'city_id'     => '302',
            'province'    => 'Jawa Tengah',
            'city_name'   => 'Surakarta',
            'type'        => 'Kota',
            'postal_code' => '57111',
        ],
    ],
    // 4: Jawa Timur
    '4' => [
        [
            'city_id'     => '401',
            'province'    => 'Jawa Timur',
            'city_name'   => 'Surabaya',
            'type'        => 'Kota',
            'postal_code' => '60111',
        ],
        [
            'city_id'     => '402',
            'province'    => 'Jawa Timur',
            'city_name'   => 'Malang',
            'type'        => 'Kota',
            'postal_code' => '65111',
        ],
    ],
    // 5: Sumatera Barat
    '5' => [
        [
            'city_id'     => '501',
            'province'    => 'Sumatera Barat',
            'city_name'   => 'Padang',
            'type'        => 'Kota',
            'postal_code' => '25112',
        ],
        [
            'city_id'     => '502',
            'province'    => 'Sumatera Barat',
            'city_name'   => 'Bukittinggi',
            'type'        => 'Kota',
            'postal_code' => '26111',
        ],
    ],
];

if (!isset($kota_dummy[$provinsi_id])) {
    echo "<option value=''>Data kota tidak ditemukan</option>";
    exit;
}

echo "<option value=''>Pilih Kabupaten/Kota</option>";

foreach ($kota_dummy[$provinsi_id] as $kota) {
    echo "<option 
        value='".$kota['city_id']."'
        nama_provinsi='".$kota['province']."'
        nama_kota='".$kota['city_name']."'
        tipe_kota='".$kota['type']."'
        kodepos='".$kota['postal_code']."'
    >".$kota['type']." ".$kota['city_name']."</option>";
}
