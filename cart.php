<?php
require_once 'models/Cart.php';
require_once 'models/Product.php';

$cart = new Cart($pdo);
$product = new Product($pdo);

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    // Include database and user check for AJAX requests
    require_once 'includes/db.php';
    require_once 'models/User.php';

    $user = new User($pdo);
    $currentUser = $user->getCurrentUser();

    if (!$currentUser) {
        echo json_encode(['success' => false, 'message' => 'Please login to manage cart']);
        exit;
    }

    $action = $_POST['action'] ?? '';
    $userId = $currentUser['id'];

    switch ($action) {
        case 'add':
            $productId = intval($_POST['product_id'] ?? 0);
            $quantity = intval($_POST['quantity'] ?? 1);

            if ($productId && $quantity > 0) {
                $result = $cart->addToCart($userId, $productId, $quantity);
                echo json_encode($result);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid product or quantity']);
            }
            break;

        case 'update':
            $cartId = intval($_POST['cart_id'] ?? 0);
            $quantity = intval($_POST['quantity'] ?? 0);

            if ($cartId && $quantity >= 0) {
                $result = $cart->updateQuantity($cartId, $quantity);
                echo json_encode($result);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid cart item or quantity']);
            }
            break;

        case 'remove':
            $cartId = intval($_POST['cart_id'] ?? 0);

            if ($cartId) {
                $result = $cart->removeFromCart($cartId);
                echo json_encode($result);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid cart item']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    exit;
}

// Include header for regular page display
include 'includes/header.php';

// Get cart items for display
$cartItems = [];
$cartTotal = 0;

if ($currentUser) {
    $cartItems = $cart->getCartItems($currentUser['id']);
    $cartTotal = $cart->getCartTotal($currentUser['id']);
}
?>

<!-- Page Header -->
<div class="bg-white shadow">
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900">Shopping Cart</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <?php if (!$currentUser): ?>
        <!-- Not Logged In -->
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Please login to view your cart</h3>
            <p class="mt-1 text-sm text-gray-500">Sign in to manage your shopping cart and checkout.</p>
            <div class="mt-6">
                <button onclick="openModal('loginModal')" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-purple-700">
                    Login
                </button>
            </div>
        </div>
    <?php elseif (empty($cartItems)): ?>
        <!-- Empty Cart -->
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Your cart is empty</h3>
            <p class="mt-1 text-sm text-gray-500">Start shopping to add items to your cart.</p>
            <div class="mt-6">
                <a href="products.php" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-purple-700">
                    Continue Shopping
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Cart Items -->
            <div class="lg:w-2/3">
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Cart Items (<?php echo count($cartItems); ?>)</h2>
                    </div>
                    <div class="divide-y divide-gray-200">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="p-6 flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-lg font-medium text-gray-900"><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <p class="text-gray-500">Price: <?php echo $cart->formatPrice($item['price']); ?></p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button onclick="updateQuantity(<?php echo $item['id']; ?>, -1)"
                                        class="w-8 h-8 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center hover:bg-gray-300">
                                        -
                                    </button>
                                    <span class="w-12 text-center text-gray-900"><?php echo $item['quantity']; ?></span>
                                    <button onclick="updateQuantity(<?php echo $item['id']; ?>, 1)"
                                        class="w-8 h-8 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center hover:bg-gray-300">
                                        +
                                    </button>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-semibold text-gray-900"><?php echo $cart->formatPrice($item['price'] * $item['quantity']); ?></p>
                                    <button onclick="removeItem(<?php echo $item['id']; ?>)"
                                        class="text-red-500 hover:text-red-700 text-sm">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:w-1/3">
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Order Summary</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="text-gray-900"><?php echo $cart->formatPrice($cartTotal); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Shipping</span>
                            <span class="text-gray-900">$5.99</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tax</span>
                            <span class="text-gray-900"><?php echo $cart->formatPrice($cartTotal * 0.08); ?></span>
                        </div>
                        <hr class="border-gray-200">
                        <div class="flex justify-between">
                            <span class="text-lg font-semibold text-gray-900">Total</span>
                            <span class="text-lg font-semibold text-gray-900"><?php echo $cart->formatPrice($cartTotal + 5.99 + ($cartTotal * 0.08)); ?></span>
                        </div>

                        <div class="mt-6">
                            <button onclick="checkout()"
                                class="w-full bg-primary text-white py-3 px-4 rounded-lg hover:bg-purple-700 transition duration-300 font-semibold">
                                Proceed to Checkout
                            </button>
                        </div>

                        <div class="text-center">
                            <a href="products.php" class="text-primary hover:text-purple-500 text-sm">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Shipping Info -->
                <div class="bg-white rounded-lg shadow mt-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Shipping Information</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm text-gray-600">Free shipping on orders over $50</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm text-gray-600">Estimated delivery: 3-5 business days</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm text-gray-600">30-day return policy</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    function updateQuantity(cartId, change) {
        const currentQuantity = parseInt(document.querySelector(`[onclick="updateQuantity(${cartId}, -1)"]`).nextElementSibling.textContent);
        const newQuantity = currentQuantity + change;

        if (newQuantity <= 0) {
            removeItem(cartId);
            return;
        }

        fetch('/textile-haven/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=update&cart_id=${cartId}&quantity=${newQuantity}`
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to update cart: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
    }

    function removeItem(cartId) {
        if (confirm('Are you sure you want to remove this item from your cart?')) {
            fetch('/textile-haven/cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=remove&cart_id=${cartId}`
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Failed to remove item: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                });
        }
    }

    function checkout() {
        alert('Checkout functionality would be implemented here. For now, this is a demo.');
    }
</script>

<?php include 'includes/footer.php'; ?>