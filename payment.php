<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/Cart.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/vendor/autoload.php';

use Razorpay\Api\Api;

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$cart = new Cart();
$user = new User();

// Get cart items and total
$cart_items = $cart->getCartItems($_SESSION['user_id']);
$cart_total = 0;
foreach ($cart_items as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}

// Razorpay Configuration
$razorpay_key_id = 'rzp_test_RVOkSrv2GtJDpl';
$razorpay_secret = '1UYpACs9eM464jhdGzlCTQ06';

// Validate cart total
if ($cart_total <= 0) {
    die('Invalid cart total. Please add items to cart.');
}

// Create Razorpay Order
try {
  // Ensure keys are provided
  if (empty($razorpay_key_id) || empty($razorpay_secret)) {
    throw new Exception('Razorpay API key/secret not configured.');
  }

  $api = new Api($razorpay_key_id, $razorpay_secret);
  
  // Generate receipt ID
  $receipt_id = 'receipt_' . time();
  
  // Convert amount to paise (Razorpay expects amount in smallest currency unit)
  $amount_in_paise = (int)round($cart_total * 100);
  
  $orderData = [
    'receipt'         => $receipt_id,
    'amount'          => $amount_in_paise,
    'currency'        => 'INR',
    'payment_capture' => 1,
    'notes'          => [
      'user_id' => $_SESSION['user_id'],
      'cart_total' => $cart_total
    ]
  ];
  
  // Create order
  $razorpayOrder = $api->order->create($orderData);
  
  if (!$razorpayOrder || !isset($razorpayOrder['id'])) {
    throw new Exception('Failed to create Razorpay order.');
  }
  
  $razorpayOrderId = $razorpayOrder['id'];
  $_SESSION['razorpay_order_id'] = $razorpayOrderId;
  $_SESSION['razorpay_amount'] = $amount_in_paise;

  // Additional checkout config to enable UPI in client-side Razorpay options
  // This string can be echoed inside the JavaScript options object
  $additional_checkout_config = '"method": {"upi": true},';
  
} catch(Exception $e) {
  // Log the real error for debugging (do not expose secrets to users)
  error_log('Razorpay order creation error: ' . $e->getMessage());

  $msg = $e->getMessage();
  if ($e->getCode() === 401 || stripos($msg, 'authentication') !== false || stripos($msg, 'invalid api key') !== false) {
    $userMessage = 'Authentication failed: please verify your Razorpay Key ID and Secret in configuration.';
  } elseif (strpos($msg, 'not configured') !== false) {
    $userMessage = 'Payment configuration is missing. Please contact the site administrator.';
  } else {
    $userMessage = 'Payment initialization failed. Please try again or contact support.';
  }

  echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($userMessage) . '</div>';
  exit();
}?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Sports Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
        :root {
            --primary-color: #ff6b35;
            --secondary-color: #004e89;
            --accent-color: #ffd23f;
            --dark-color: #1a1a1a;
            --light-color: #f8f9fa;
        }

        body {
            background-color: var(--light-color);
        }

        .payment-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn-payment {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-payment:hover {
            background: #e85a2c;
            color: white;
            transform: translateY(-2px);
        }

        .order-summary {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
        }

        .product-list {
            max-height: 300px;
            overflow-y: auto;
        }

        .product-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .product-item:last-child {
            border-bottom: none;
        }

        #payment-status {
            max-width: 400px;
            width: 90%;
            z-index: 1050;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .pre-wrap {
            white-space: pre-wrap;
            word-break: break-word;
            font-family: monospace;
            font-size: 0.85em;
            background: rgba(0, 0, 0, 0.05);
            padding: 0.5rem;
            border-radius: 4px;
            margin: 0.5rem 0;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card payment-card">
                    <div class="card-header bg-white py-3">
                        <h4 class="mb-0">
                            <i class="fas fa-credit-card me-2 text-primary"></i>
                            Complete Your Payment
                        </h4>
                    </div>
                    <div class="card-body">
                        <!-- Order Summary -->
                        <div class="order-summary mb-4">
                            <h5 class="mb-3">Order Summary</h5>
                            <div class="product-list">
                                <?php foreach ($cart_items as $item): ?>
                                <div class="product-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                        <small class="text-muted">
                                            Quantity: <?php echo $item['quantity']; ?>
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <h6 class="mb-0">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></h6>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Total Amount:</h5>
                                <h5 class="mb-0">₹<?php echo number_format($cart_total, 2); ?></h5>
                            </div>
                        </div>

                        <!-- Payment Button -->
                        <div class="text-center">
                            <button class="btn btn-payment" onclick="makePayment()">
                                <i class="fas fa-lock me-2"></i>Pay Now ₹<?php echo number_format($cart_total, 2); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function makePayment() {
            var options = {
                "key": "<?php echo $razorpay_key_id; ?>",
                "amount": "<?php echo $amount_in_paise; ?>",
                "currency": "INR",
                "name": "Sports Store",
                "description": "Order #<?php echo $receipt_id; ?>",
                "order_id": "<?php echo $razorpayOrderId; ?>",
                "handler": function (response) {
                    verifyPayment(response.razorpay_payment_id, response.razorpay_order_id, response.razorpay_signature);
                },
                "prefill": {
                    <?php 
                    $userData = $user->getUserById($_SESSION['user_id']);
                    $userName = $userData['first_name'] . ' ' . $userData['last_name'];
                    ?>
                    "name": "<?php echo htmlspecialchars($userName); ?>",
                    "email": "<?php echo htmlspecialchars($userData['email']); ?>",
                    "contact": "<?php echo htmlspecialchars($userData['phone'] ?? ''); ?>"
                },
                "theme": {
                    "color": "#ff6b35"
                },
                "modal": {
                    "ondismiss": function(){
                        console.log('Payment window closed');
                    },
                    "confirm_close": true,
                    "escape": true
                },
                "prefill": {
                    <?php 
                    $userData = $user->getUserById($_SESSION['user_id']);
                    $userName = $userData['first_name'] . ' ' . $userData['last_name'];
                    ?>
                    "name": "<?php echo htmlspecialchars($userName); ?>",
                    "email": "<?php echo htmlspecialchars($userData['email']); ?>",
                    "contact": "<?php echo htmlspecialchars($userData['phone'] ?? ''); ?>"
                },
                "theme": {
                    "color": "#ff6b35"
                }
            };
            var rzp = new Razorpay(options);
            rzp.open();
        }
    </script>

    <!-- Payment Status Display -->
    <div id="payment-status" class="alert" style="display: none; position: fixed; top: 20px; right: 20px;"></div>

    <script>
        function verifyPayment(paymentId, orderId, signature) {
            // Show loading state
            const statusDiv = document.getElementById('payment-status');
            statusDiv.className = 'alert alert-info';
            statusDiv.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Verifying payment...';
            statusDiv.style.display = 'block';
            
            // Create form data
            const formData = new FormData();
            formData.append('razorpay_payment_id', paymentId);
            formData.append('razorpay_order_id', orderId);
            formData.append('razorpay_signature', signature);

            // Send verification request
            fetch('payment_success.php', {
                method: 'POST',
                body: formData
            })
            .then(async response => {
                // Read response as text first to avoid JSON parse errors when server returns HTML/errors
                const text = await response.text();
                const contentType = response.headers.get('content-type') || '';

                // First check if the response status is OK (2xx)
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${text}`);
                }

                // If response is JSON, parse it; otherwise show the raw response (helps debug PHP warnings)
                let data = null;
                if (contentType.indexOf('application/json') !== -1) {
                    try {
                        data = JSON.parse(text);
                    } catch (e) {
                        console.error('Invalid JSON from server:', e, text);
                        
                        // Try to extract error message if it's a PHP error
                        const errorMatch = text.match(/<b>(?:Fatal error|Parse error|Warning|Notice):<\/b>([^<]+)/i);
                        const errorMessage = errorMatch ? errorMatch[1].trim() : 'Invalid server response';
                        
                        statusDiv.className = 'alert alert-danger';
                        statusDiv.innerHTML = `
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Server Error</strong>
                            </div>
                            <div class="small">${errorMessage}</div>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-danger" onclick="location.reload()">
                                    <i class="fas fa-redo me-1"></i>Try Again
                                </button>
                            </div>
                        `;
                        return;
                    }
                } else {
                    // Server returned HTML or plain text
                    const isError = text.match(/<b>(?:Fatal error|Parse error|Warning|Notice):<\/b>/i);
                    statusDiv.className = 'alert alert-danger';
                    statusDiv.innerHTML = `
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>${isError ? 'Server Error' : 'Unexpected Response'}</strong>
                        </div>
                        <div class="small pre-wrap">${text.substring(0, 500)}</div>
                        <div class="mt-2">
                            <button class="btn btn-sm btn-outline-danger" onclick="location.reload()">
                                <i class="fas fa-redo me-1"></i>Try Again
                            </button>
                        </div>
                    `;
                    return;
                }

                // Process JSON result
                if (data && data.status === 'success') {
                    statusDiv.className = 'alert alert-success';
                    statusDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i>Payment successful! Redirecting...';
                    setTimeout(() => {
                        window.location.href = 'payment_success.php?verify=true';
                    }, 1500);
                } else {
                    statusDiv.className = 'alert alert-danger';
                    statusDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>' + 
                                        (data && data.message ? data.message : 'Payment verification failed');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                statusDiv.className = 'alert alert-danger';
                statusDiv.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>' +
                                    'Error verifying payment. Please contact support.';
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>