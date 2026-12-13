<?php
// controllers/delivery_controller.php
// Delivery areas, fees and details.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as controllers/category_controller.php (controllers)
// Independently developed: same as controllers/category_controller.php (controllers)

require_once __DIR__ . '/../settings/delivery.php';

function is_delivery_area($key)
{
    return is_string($key) && isset(DELIVERY_AREAS[$key]);
}

function delivery_area_name($key)
{
    return is_delivery_area($key) ? DELIVERY_AREAS[$key][0] : '';
}

// Areas for the drop-down
function delivery_area_options()
{
    $options = [];
    foreach (DELIVERY_AREAS as $key => $area) {
        $options[$key] = $area[0];
    }
    asort($options);
    return $options;
}

// Distance in km between two points
function distance_km($lat1, $lng1, $lat2, $lng2)
{
    $earth_radius = 6371;
    $dlat = deg2rad($lat2 - $lat1);
    $dlng = deg2rad($lng2 - $lng1);
    $a = sin($dlat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dlng / 2) ** 2;
    return $earth_radius * 2 * atan2(sqrt($a), sqrt(1 - $a));
}

// Delivery fee for an area
function delivery_fee($key)
{
    if (!is_delivery_area($key)) {
        return null;
    }
    $area = DELIVERY_AREAS[$key];
    if (isset($area[3])) {
        return (float) $area[3]; // fixed price
    }
    $road_km = distance_km(DELIVERY_ORIGIN['lat'], DELIVERY_ORIGIN['lng'], $area[1], $area[2]) * DELIVERY_ROAD_FACTOR;
    $fee = DELIVERY_BASE_FEE + DELIVERY_PER_KM * $road_km;
    $fee = ceil($fee / DELIVERY_ROUND_TO) * DELIVERY_ROUND_TO;
    return (float) max(DELIVERY_MIN_FEE, $fee);
}

// Check the delivery form
function validate_delivery($area, $address, $phone)
{
    $area    = is_string($area) ? $area : '';
    $address = is_string($address) ? trim(preg_replace('/\s+/', ' ', $address)) : '';
    $phone   = is_string($phone) ? trim($phone) : '';

    $errors = [];
    if (!is_delivery_area($area)) {
        $errors[] = 'Please choose your area. We only deliver within Accra for now.';
    }
    if (strlen($address) < 5 || strlen($address) > 200) {
        $errors[] = 'Please enter your street address or a landmark the rider can find (5 to 200 characters).';
    }
    if (!preg_match('/^\+?[0-9\s\-]{7,15}$/', $phone)) {
        $errors[] = 'Please enter a phone number the rider can call (7 to 15 digits).';
    }

    return [$errors, ['area' => $area, 'address' => $address, 'phone' => $phone]];
}

// Saved delivery details
function current_delivery()
{
    $saved = $_SESSION['delivery'] ?? null;
    if (!is_array($saved)) {
        return null;
    }
    [$errors, $details] = validate_delivery($saved['area'] ?? '', $saved['address'] ?? '', $saved['phone'] ?? '');
    if ($errors) {
        return null;
    }
    $details['area_name'] = delivery_area_name($details['area']);
    $details['fee'] = delivery_fee($details['area']);
    return $details;
}

function save_delivery($details)
{
    $_SESSION['delivery'] = [
        'area'    => $details['area'],
        'address' => $details['address'],
        'phone'   => $details['phone'],
    ];
}
