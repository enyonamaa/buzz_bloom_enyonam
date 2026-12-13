<?php
// settings/delivery.php
// Delivery settings for Accra.
// The pickup point is only used to work out distances.
// AI Contribution: 100%
// Independent Contribution: 0%
// AI-assisted sections: same as settings/db_cred.php (settings)
// Independently developed: same as settings/db_cred.php (settings)

// Pickup point (approximate)
const DELIVERY_ORIGIN = ['lat' => 5.6045, 'lng' => -0.1775];

// Fee = base fee + price per km, rounded up
const DELIVERY_BASE_FEE    = 10.00;  // GHS
const DELIVERY_PER_KM      = 2.50;   // GHS per km of road
const DELIVERY_ROAD_FACTOR = 1.3;
const DELIVERY_MIN_FEE     = 15.00;  // GHS
const DELIVERY_ROUND_TO    = 5;      // GHS

// Delivery areas: key => [name, latitude, longitude]
// Add a fourth value to set a fixed price
const DELIVERY_AREAS = [
    'abeka'            => ['Abeka', 5.5900, -0.2370],
    'abelemkpe'        => ['Abelemkpe', 5.6100, -0.2080],
    'accra_central'    => ['Accra Central / Makola', 5.5480, -0.2100],
    'achimota'         => ['Achimota', 5.6200, -0.2300],
    'adabraka'         => ['Adabraka', 5.5620, -0.2080],
    'adenta'           => ['Adenta', 5.7070, -0.1660],
    'agbogba'          => ['Agbogba', 5.6950, -0.1900],
    'airport_city'     => ['Airport City', 5.6050, -0.1720],
    'airport_res'      => ['Airport Residential Area', 5.6037, -0.1782],
    'ashaley_botwe'    => ['Ashaley Botwe', 5.6650, -0.1400],
    'asylum_down'      => ['Asylum Down', 5.5700, -0.2050],
    'cantonments'      => ['Cantonments', 5.5800, -0.1700],
    'dansoman'         => ['Dansoman', 5.5480, -0.2650],
    'dome'             => ['Dome', 5.6500, -0.2350],
    'dzorwulu'         => ['Dzorwulu', 5.6100, -0.2000],
    'east_legon'       => ['East Legon', 5.6370, -0.1600],
    'haatso'           => ['Haatso', 5.6750, -0.2050],
    'jamestown'        => ['Jamestown', 5.5340, -0.2130],
    'kanda'            => ['Kanda', 5.5800, -0.2000],
    'kaneshie'         => ['Kaneshie', 5.5640, -0.2350],
    'korle_bu'         => ['Korle Bu', 5.5370, -0.2290],
    'kwabenya'         => ['Kwabenya', 5.6850, -0.2250],
    'la'               => ['La / Labadi', 5.5600, -0.1500],
    'labone'           => ['Labone', 5.5650, -0.1750],
    'lapaz'            => ['Lapaz', 5.6060, -0.2500],
    'legon'            => ['Legon (University of Ghana)', 5.6510, -0.1870],
    'madina'           => ['Madina', 5.6700, -0.1650],
    'nima'             => ['Nima', 5.5830, -0.1990],
    'nungua'           => ['Nungua', 5.6000, -0.0800],
    'osu'              => ['Osu', 5.5560, -0.1820],
    'ridge'            => ['Ridge', 5.5630, -0.2000],
    'roman_ridge'      => ['Roman Ridge', 5.5980, -0.1950],
    'spintex'          => ['Spintex', 5.6300, -0.1200],
    'teshie'           => ['Teshie', 5.5850, -0.1050],
    'tesano'           => ['Tesano', 5.6020, -0.2280],
];
