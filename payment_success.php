<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/Cart.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Order.php';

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
    header('Content-Type: application/json');
    $response = ['status' => 'error', 'message' => ''];

    $razorpay_key_id = 'rzp_test_3ujiEJJapHR3Se';
    $razorpay_secret = '1UYpACs9eM464jhdGzlCTQ06';
    
    // safely fetch POST values
    $razorpay_payment_id = isset($_POST['razorpay_payment_id']) ? $_POST['razorpay_payment_id'] : null;
    $razorpay_order_id = isset($_POST['razorpay_order_id']) ? $_POST['razorpay_order_id'] : null;
    $razorpay_signature = isset($_POST['razorpay_signature']) ? $_POST['razorpay_signature'] : null;
    
    if (!$razorpay_payment_id || !$razorpay_order_id || !$razorpay_signature) {
        $response['message'] = 'Missing payment data.';
        echo json_encode($response);
        exit;
    }

    try {
        $api = new Api($razorpay_key_id, $razorpay_secret);
        
        // Verify signature
        $attributes = array(
            'razorpay_order_id' => $razorpay_order_id,
            'razorpay_payment_id' => $razorpay_payment_id,
            'razorpay_signature' => $razorpay_signature
        );
        
        $api->utility->verifyPaymentSignature($attributes);
        
        // Get cart items and total
        $cart = new Cart();
        $cart_items = $cart->getCartItems($_SESSION['user_id']);
        $cart_total = 0;
        foreach ($cart_items as $item) {
            $cart_total += $item['price'] * $item['quantity'];
        }

        // Get user data for shipping address
        $user = new User();
        $user_data = $user->getUserById($_SESSION['user_id']);
        $shipping_address = $user_data['address'] ?? '';

        // Create new order
        $order = new Order();
        $order->user_id = $_SESSION['user_id'];
        $order->total_amount = $cart_total;
        $order->status = 'processing';
        $order->shipping_address = $shipping_address;

        if ($order->create()) {
            // Add order items
            $items = array();
            foreach ($cart_items as $item) {
                $items[] = array(
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                );
            }
            $order->addOrderItems($order->id, $items);

            // Clear the cart
            $cart->clearCart($_SESSION['user_id']);
            
            // Store details in session
            $_SESSION['payment_id'] = $razorpay_payment_id;
            $_SESSION['order_id'] = $order->id;
            $payment_id = $razorpay_payment_id;

            // Send success response
            $response = [
                'status' => 'success',
                'message' => 'Payment successful',
                'order_id' => $order->id,
                'payment_id' => $razorpay_payment_id,
                'amount' => $cart_total
            ];
            echo json_encode($response);
            exit;
        } else {
            throw new Exception('Failed to create order');
        }
            
    } catch(SignatureVerificationError $e) {
        $response['message'] = 'Payment verification failed: ' . $e->getMessage();
        echo json_encode($response);
        exit;
    } catch(Exception $e) {
        $response['message'] = 'Error processing payment: ' . $e->getMessage();
        echo json_encode($response);
        exit;
    }
}

// Get order details for display
$order_details = null;
if (isset($_SESSION['order_id'])) {
    $order = new Order();
    $order_details = $order->getOrderById($_SESSION['order_id']);
    $user = new User();
    $user_data = $user->getUserById($_SESSION['user_id']);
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

        .invoice {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-top: 2rem;
        }

        .invoice-header {
            border-bottom: 2px solid #eee;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }

        .invoice-items {
            margin: 2rem 0;
        }

        .invoice-item {
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }

        .invoice-total {
            border-top: 2px solid #eee;
            padding-top: 1rem;
            margin-top: 1rem;
        }

        @media print {
            .no-print {
                display: none;
            }
            body {
                background: white;
            }
            .invoice {
                box-shadow: none;
            }
            .success-card {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Success Message -->
                <div class="card success-card text-center p-5 mb-4">
                    <div class="card-body">
                        <i class="fas fa-check-circle success-icon mb-4"></i>
                        <h2 class="mb-4">Payment Successful!</h2>
                        <p class="lead mb-4">Your order has been placed successfully.</p>
                        <p class="mb-4">Payment ID: <?php echo htmlspecialchars($payment_id); ?></p>
                        <div class="d-grid gap-2 no-print">
                            <button onclick="window.print()" class="btn btn-success">
                                <i class="fas fa-print me-2"></i>Print Invoice
                            </button>
                            <a href="explore.php" class="btn btn-continue">
                                <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                            </a>
                            <a href="orders.php" class="btn btn-outline-secondary">
                                <i class="fas fa-list me-2"></i>View Orders
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Invoice -->
                <?php if ($order_details): ?>
                <div class="invoice">
                    <div class="invoice-header">
                        <div class="row">
                            <div class="col-6">
                                <h4>INVOICE</h4>
                                <p class="mb-1">Order #<?php echo $order_details['id']; ?></p>
                                <p class="mb-1">Date: <?php echo date('F j, Y', strtotime($order_details['created_at'])); ?></p>
                            </div>
                            <div class="col-6 text-end">
                                <h4>Sports Store</h4>
                                <p class="mb-1">123 Sports Street</p>
                                <p class="mb-1">New York, NY 10001</p>
                                <p class="mb-1">support@sportsstore.com</p>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <h5>Bill To:</h5>
                            <?php if ($user_data): ?>
                            <p class="mb-1"><?php echo htmlspecialchars($user_data['first_name'] . ' ' . $user_data['last_name']); ?></p>
                            <p class="mb-1"><?php echo htmlspecialchars($user_data['email']); ?></p>
                            <p class="mb-1"><?php echo nl2br(htmlspecialchars($order_details['shipping_address'])); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-6 text-end">
                            <h5>Payment Details:</h5>
                            <p class="mb-1">Payment ID: <?php echo htmlspecialchars($payment_id); ?></p>
                            <p class="mb-1">Status: <?php echo ucfirst($order_details['status']); ?></p>
                        </div>
                    </div>

                    <div class="invoice-items">
                        <div class="row fw-bold border-bottom pb-2">
                            <div class="col-6">Item</div>
                            <div class="col-2 text-center">Quantity</div>
                            <div class="col-2 text-end">Price</div>
                            <div class="col-2 text-end">Total</div>
                        </div>
                        <?php foreach ($order_details['items'] as $item): ?>
                        <div class="row invoice-item">
                            <div class="col-6"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="col-2 text-center"><?php echo $item['quantity']; ?></div>
                            <div class="col-2 text-end">₹<?php echo number_format($item['price'], 2); ?></div>
                            <div class="col-2 text-end">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="invoice-total">
                        <div class="row">
                            <div class="col-8 text-end fw-bold">Total Amount:</div>
                            <div class="col-4 text-end fw-bold">₹<?php echo number_format($order_details['total_amount'], 2); ?></div>
                        </div>
                    </div>

                    <div class="text-center mt-4 text-muted">
                        <p class="mb-1">Thank you for shopping with us!</p>
                        <p class="small">For any questions or concerns, please contact our support team.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>