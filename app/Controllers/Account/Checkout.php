<?php

namespace App\Controllers\Account;

use App\Controllers\BaseController;

class Checkout extends BaseController
{
    public function index()
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('login')->with('error', 'Please login to proceed to checkout.');
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($userId);

        // Fetch Cart Items
        $cartModel = new \App\Models\CartItemModel();
        $cartItems = $cartModel->select('cart_items.*, products.name, products.price, products.sale_price, products.slug')
                               ->join('products', 'products.id = cart_items.product_id')
                               ->where('cart_items.user_id', $userId)
                               ->orderBy('cart_items.added_at', 'DESC')
                               ->findAll();
        
        if (empty($cartItems)) {
            return redirect()->to('cart')->with('error', 'Your cart is empty.');
        }

        // Get images
        $imageModel = new \App\Models\ProductImageModel();
        foreach ($cartItems as &$item) {
            $image = $imageModel->where('product_id', $item['product_id'])->first();
            $item['image'] = $image ? $image['image_path'] : 'https://via.placeholder.com/50';
        }
        unset($item);

        // Fetch Saved Addresses
        $addressModel = new \App\Models\AddressModel();
        $addresses = $addressModel->where('user_id', $userId)->findAll();
        $defaultAddress = $addressModel->where('user_id', $userId)->where('is_default', 1)->first();

        // Fetch Wallet
        $walletModel = new \App\Models\WalletModel();
        $wallet = $walletModel->where('user_id', $userId)->first();
        if (!$wallet) {
            $walletModel->insert(['user_id' => $userId, 'balance' => 0]);
            $wallet = $walletModel->where('user_id', $userId)->first();
        }

        // Calculate Totals
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $price = $item['sale_price'] > 0 ? $item['sale_price'] : $item['price'];
            $subtotal += $price * $item['qty'];
        }

        $shipping = $subtotal > 999 ? 0 : 99; // Free shipping over 999
        $tax = $subtotal * 0.18; // 18% GST
        $total = $subtotal + $shipping + $tax;

        $data = [
            'user'           => $user,
            'addresses'      => $addresses,
            'defaultAddress' => $defaultAddress,
            'wallet'         => $wallet,
            'cartItems'      => $cartItems,
            'subtotal'       => $subtotal,
            'shipping'       => $shipping,
            'tax'            => $tax,
            'total'          => $total
        ];

        return view('checkout', $data);
    }

    public function process()
    {
        try {
            $userId = session()->get('user_id');
            if (!$userId) return redirect()->to('login');

            $cartModel = new \App\Models\CartItemModel();
            $cartItems = $cartModel->select('cart_items.*, products.name, products.price, products.sale_price')
                                   ->join('products', 'products.id = cart_items.product_id')
                                   ->where('cart_items.user_id', $userId)
                                   ->findAll();

            if (empty($cartItems)) {
                return redirect()->to('cart')->with('error', 'Your cart is empty.');
            }

            // Calculate Totals
            $subtotal = 0;
            foreach ($cartItems as $item) {
                $price = $item['sale_price'] > 0 ? $item['sale_price'] : $item['price'];
                $subtotal += ($price * $item['qty']);
            }

            $shipping = $subtotal > 999 ? 0 : 99;
            $tax = $subtotal * 0.18;
            $total = $subtotal + $shipping + $tax;

            // 3. Create Order
            $orderModel = new \App\Models\OrderModel();
            $orderNumber = 'ORD-' . strtoupper(substr(uniqid(), -8));
            
            $paymentMethod = $this->request->getPost('payment_method');
            $addressId = $this->request->getPost('address_id');

            // If no address selected, save the one from the form
            if (empty($addressId)) {
                $addressModel = new \App\Models\AddressModel();
                $addressId = $addressModel->insert([
                    'user_id'      => $userId,
                    'name'         => $this->request->getPost('full_name'),
                    'phone'        => $this->request->getPost('phone'),
                    'line1'        => $this->request->getPost('address'),
                    'city'         => $this->request->getPost('city'),
                    'state'        => 'Delhi', // Default for now
                    'postal_code'  => $this->request->getPost('zip'),
                    'is_default'   => 0
                ]);
            } else {
                $addressId = (int)$addressId;
            }

            // Check Wallet Balance if selected
            if ($paymentMethod === 'wallet') {
                $walletModel = new \App\Models\WalletModel();
                $wallet = $walletModel->where('user_id', $userId)->first();
                if (!$wallet || $wallet['balance'] < $total) {
                    return redirect()->back()->with('error', 'Insufficient wallet balance. Please add money or choose another method.');
                }
            }

            // Handle Credit/Debit Card Validation (Mock)
            if ($paymentMethod === 'card') {
                $cardNumber = str_replace(' ', '', $this->request->getPost('card_number'));
                $cardExpiry = $this->request->getPost('card_expiry');
                $cardCvc    = $this->request->getPost('card_cvc');

                if (strlen($cardNumber) < 16) {
                    return redirect()->back()->withInput()->with('error', 'Invalid Card Number. Please enter 16 digits.');
                }
                if (empty($cardExpiry) || !strpos($cardExpiry, '/')) {
                    return redirect()->back()->withInput()->with('error', 'Invalid Expiry Date. Use MM/YY format.');
                }
                if (strlen($cardCvc) < 3) {
                    return redirect()->back()->withInput()->with('error', 'Invalid CVC.');
                }
                // In a real app, you'd call a payment gateway API (Stripe/Razorpay) here.
            }

            $orderData = [
                'user_id'      => $userId,
                'address_id'   => $addressId,
                'order_number' => $orderNumber,
                'subtotal'     => $subtotal,
                'shipping'     => $shipping,
                'tax'          => $tax,
                'total'        => $total,
                'status'       => $paymentMethod === 'wallet' ? 'paid' : 'pending',
                'notes'        => 'Payment Method: ' . ucfirst($paymentMethod)
            ];

            $db = \Config\Database::connect();
            $db->transStart();

            $orderId = $orderModel->insert($orderData);
            if (!$orderId) {
                throw new \Exception("Failed to create order record.");
            }

            // Deduct from Wallet if applicable
            if ($paymentMethod === 'wallet') {
                $walletModel = new \App\Models\WalletModel();
                $wallet = $walletModel->where('user_id', $userId)->first();
                $newBalance = $wallet['balance'] - $total;
                $walletModel->update($wallet['id'], ['balance' => $newBalance]);

                $txModel = new \App\Models\WalletTransactionModel();
                $txModel->insert([
                    'wallet_id'   => $wallet['id'],
                    'amount'      => $total,
                    'type'        => 'debit',
                    'description' => 'Payment for Order #' . $orderNumber
                ]);
            }

            // 4. Create Order Items & Deduct Stock
            $orderItemModel = new \App\Models\OrderItemModel();
            $productModel   = new \App\Models\ProductModel();

            foreach ($cartItems as $item) {
                $price = $item['sale_price'] > 0 ? $item['sale_price'] : $item['price'];
                
                // Create Item
                $orderItemModel->insert([
                    'order_id'     => $orderId,
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['name'],
                    'qty'          => $item['qty'],
                    'unit_price'   => $price,
                    'total_price'  => $price * $item['qty']
                ]);

                // Deduct Stock
                $product = $productModel->find($item['product_id']);
                if ($product) {
                    $newStock = max(0, $product['stock'] - $item['qty']);
                    $productModel->update($product['id'], ['stock' => $newStock]);
                }
            }

            // 5. Clear Cart
            $cartModel->where('user_id', $userId)->delete();

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->to('cart')->with('error', 'Transaction failed. Please try again.');
            }

            return redirect()->to('checkout/success/' . $orderNumber)->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            $errorMsg = $e->getMessage();
            if (isset($orderModel)) {
                $modelErrors = $orderModel->errors();
                if (!empty($modelErrors)) {
                    $errorMsg .= " | Validation Errors: " . implode(', ', $modelErrors);
                }
            }
            log_message('error', $errorMsg);
            return redirect()->back()->with('error', 'Something went wrong: ' . $errorMsg);
        }
    }

    public function success($orderNumber)
    {
        $orderModel = new \App\Models\OrderModel();
        $order = $orderModel->where('order_number', $orderNumber)->first();

        if (!$order) return redirect()->to('/');

        return view('checkout_success', ['order' => $order]);
    }
}
