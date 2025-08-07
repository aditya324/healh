<?php


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

// Load dependencies
require 'config.php';

use Razorpay\Api\Api;

// 1. Check for POST data
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Invalid request method.']);
    exit;
}

// 2. Get form data
$customerName = $_POST['fullName'] ?? '';
$customerEmail = $_POST['email'] ?? '';
$customerPhone = $_POST['phone'] ?? '';
$clinicName = $_POST['clinicName'] ?? '';
$clinicAddress = $_POST['address'] ?? '';
$gstNumber = $_POST['gstNumber'] ?? null;

if (!$customerName || !$customerEmail || !$customerPhone || !$clinicName || !$clinicAddress) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields.']);
    exit;
}

// 3. Amount and currency
$amountInPaise = 7788000;
$currency = 'INR';

try {
    // 4. Store initial transaction in DB
    $stmt = $pdo->prepare(
        "INSERT INTO transactions 
         (customer_name, customer_email, customer_phone, clinic_name, clinic_address, gst_number, amount, currency, status) 
         VALUES 
         (:name, :email, :phone, :clinic_name, :address, :gst, :amount, :currency, 'created')"
    );

    $stmt->execute([
        ':name' => $customerName,
        ':email' => $customerEmail,
        ':phone' => $customerPhone,
        ':clinic_name' => $clinicName,
        ':address' => $clinicAddress,
        ':gst' => $gstNumber,
        ':amount' => $amountInPaise,
        ':currency' => $currency
    ]);

    $internalOrderId = $pdo->lastInsertId();

    // 5. Create Razorpay Order
    $api = new Api($keyId, $keySecret);
    $razorpayOrder = $api->order->create([
        'receipt' => (string)$internalOrderId,
        'amount' => $amountInPaise,
        'currency' => $currency,
        'payment_capture' => 1
    ]);

    $razorpayOrderId = $razorpayOrder['id'];

    // 6. Update Razorpay order ID in DB
    $stmt = $pdo->prepare(
        "UPDATE transactions SET razorpay_order_id = :rpay_id WHERE id = :internal_id"
    );
    $stmt->execute([
        ':rpay_id' => $razorpayOrderId,
        ':internal_id' => $internalOrderId
    ]);

    // 7. Return JSON response to frontend
    echo json_encode([
        'order_id' => $razorpayOrderId,
        'razorpay_key' => $keyId,
        'amount' => $amountInPaise,
        'name' => 'HealthIn Pocket',
        'description' => 'Annual Clinic Visibility Package',
        'prefill' => [
            'name' => $customerName,
            'email' => $customerEmail,
            'contact' => $customerPhone
        ]
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}

