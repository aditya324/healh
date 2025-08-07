<?php
header('Content-Type: application/json');

require 'config.php';
require 'vendor/autoload.php';

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

if (empty($_POST['razorpay_payment_id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'failure', 'message' => 'Payment ID missing']);
    exit;
}

$api = new Api($keyId, $keySecret);
$attributes = [
    'razorpay_order_id' => $_POST['razorpay_order_id'],
    'razorpay_payment_id' => $_POST['razorpay_payment_id'],
    'razorpay_signature' => $_POST['razorpay_signature']
];

try {
    $api->utility->verifyPaymentSignature($attributes);

    $stmt = $pdo->prepare(
        "UPDATE transactions SET status='paid', razorpay_payment_id = :pid, razorpay_signature = :sig 
         WHERE razorpay_order_id = :oid"
    );

    $stmt->execute([
        ':pid' => $_POST['razorpay_payment_id'],
        ':sig' => $_POST['razorpay_signature'],
        ':oid' => $_POST['razorpay_order_id']
    ]);

    echo json_encode(['status' => 'success', 'order_id' => $_POST['razorpay_order_id']]);

} catch (SignatureVerificationError $e) {
    http_response_code(400);
    echo json_encode(['status' => 'failure', 'message' => $e->getMessage()]);
}
