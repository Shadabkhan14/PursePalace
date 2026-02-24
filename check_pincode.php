<?php
header('Content-Type: application/json');

if (isset($_GET['pincode'])) {
    $pincode = trim($_GET['pincode']);

    // Validation: Must be exactly 6 digits and numeric
    if (!preg_match('/^[0-9]{6}$/', $pincode)) {
        echo json_encode(['available' => false, 'message' => 'Please enter a valid 6-digit pincode.']);
        exit;
    }

    // Hardcoded list of available pincodes (demo purposes)
    $available_pincodes = [
        '400017', // Dharavi/Mumbai
        '400001', // Mumbai Fort
        '110001', // Delhi
        '560001', // Bangalore
        '700001', // Kolkata
        '600001', // Chennai
        '411001', // Pune
        '500001', // Hyderabad
        '380001', // Ahmedabad
        '400050', // Bandra
        '400070', // Andheri
        '400080', // Borivali
        '400090', // Kandivali
        '400091', // Malad
        '400092', // Goregaon
        '400093', // Jogeshwari
        '400094', // Vile Parle
        '400095', // Santacruz
        '400096', // Khar
        '400097', // Juhu
        '400098', // Versova
        '400099', // Lokhandwala
        '400100', // Juhu
    ];

    if (in_array($pincode, $available_pincodes)) {
        echo json_encode(['available' => true, 'message' => 'Available for delivery in this area!']);
    } else {
        echo json_encode(['available' => false, 'message' => 'Not available for delivery in this area.']);
    }
} else {
    echo json_encode(['available' => false, 'message' => 'No pincode provided.']);
}
?>
