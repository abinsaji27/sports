<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/Cart.php';
// include Order class only if it exists to avoid fatal errors
if (file_exists(__DIR__ . '/classes/Order.php')) {
    require_once __DIR__ . '/classes/Order.php';
}

require_once __DIR__ . '/vendor/autoload.php';

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$success = false;
$error_message = '';
// ensure a default payment id variable for the template
$payment_id = isset($_SESSION['payment_id']) ? $_SESSION['payment_id'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $razorpay_key_id = 'rzp_test_3ujiEJJapHR3Se';
    $razorpay_secret = '1UYpACs9eM464jhdGzlCTQ06';
    
    // safely fetch POST values
    $razorpay_payment_id = isset($_POST['razorpay_payment_id']) ? $_POST['razorpay_payment_id'] : null;
    $razorpay_order_id = isset($_POST['razorpay_order_id']) ? $_POST['razorpay_order_id'] : null;
    $razorpay_signature = isset($_POST['razorpay_signature']) ? $_POST['razorpay_signature'] : null;
    
    if (!$razorpay_payment_id || !$razorpay_order_id || !$razorpay_signature) {
        $error_message = 'Missing payment data.';
    } else {
        try {
            $api = new Api($razorpay_key_id, $razorpay_secret);
            
            // Verify signature
            $attributes = array(
                'razorpay_order_id' => $razorpay_order_id,
                'razorpay_payment_id' => $razorpay_payment_id,
                'razorpay_signature' => $razorpay_signature
            );
            
            $api->utility->verifyPaymentSignature($attributes);
            
            // Payment successful
            $success = true;
            
            // Clear the cart
            $cart = new Cart();
            $cart->clearCart($_SESSION['user_id']);
            
            // Store payment details in session and local variable for the template
            $_SESSION['payment_id'] = $razorpay_payment_id;
            $_SESSION['order_id'] = $razorpay_order_id;
            $payment_id = $razorpay_payment_id;
            
        } catch(SignatureVerificationError $e) {
            $success = false;
            $error_message = 'Payment verification failed: ' . $e->getMessage();
        } catch(Exception $e) {
            $success = false;
            $error_message = 'Error processing payment: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success - Sports Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #ff6b35;
            --secondary-color: #004e89;
            --success-color: #28a745;
        }

        body {
            background-color: #f8f9fa;
        }

        .success-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .success-icon {
            font-size: 5rem;
            color: var(--success-color);
        }

        .btn-continue {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-continue:hover {
            background: #e85a2c;
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card success-card text-center p-5">
                    <div class="card-body">
                        <i class="fas fa-check-circle success-icon mb-4"></i>
                        <h2 class="mb-4">Payment Successful!</h2>
                        <p class="lead mb-4">Your order has been placed successfully.</p>
                        <p class="mb-4">Payment ID: <?php echo htmlspecialchars($payment_id); ?></p>
                        <div class="d-grid gap-2">
                            <a href="explore.php" class="btn btn-continue">
                                <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                            </a>
                            <a href="orders.php" class="btn btn-outline-secondary">
                                <i class="fas fa-list me-2"></i>View Orders
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>