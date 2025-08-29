<?php
// تفعيل عرض الأخطاء للتصحيح
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// تضمين الملفات المطلوبة
include_once "admin/functions/connect.php";

// بدء الجلسة
session_start();

// التحقق من تسجيل دخول المستخدم
if (!isset($_SESSION['login_id'])) {
    header('location: admin/login.php');
    exit();
}

$userId = $_SESSION['login_id'];

// جلب بيانات السلة
$query = "SELECT * FROM addcart WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$cartItems = $stmt->get_result();

// التحقق إذا كانت السلة فارغة
if ($cartItems->num_rows === 0) {
    die("Error: Your cart is empty!");
}

// التحقق من وجود طلب سابق للمستخدم (قيد المعالجة)
$orderCheckQuery = "SELECT * FROM orders WHERE user_id = ? AND status = 'pending'"; 
$orderCheckStmt = $conn->prepare($orderCheckQuery);
$orderCheckStmt->bind_param('i', $userId);
$orderCheckStmt->execute();
$orderCheckResult = $orderCheckStmt->get_result();

if ($orderCheckResult->num_rows > 0) {
    // إذا كان هناك طلب قيد المعالجة، يمكن ببساطة إرسال رسالة أو السماح بإضافة طلب جديد
    // في هذه الحالة، سنقوم بإلغاء الطلب القديم (status = 'canceled')
    $updateOrderQuery = "UPDATE orders SET status = 'canceled', updated_at = NOW() WHERE user_id = ? AND status = 'pending'";
    $updateOrderStmt = $conn->prepare($updateOrderQuery);
    $updateOrderStmt->bind_param('i', $userId);
    $updateOrderStmt->execute();
    
    echo "The previous pending order was canceled and a new order can now be placed.";
} else {
    // إذا لم يكن هناك طلب قيد المعالجة، نتابع إضافة طلب جديد
    // تأكد من أن هناك قيم صالحة لعنوان الشحن وطريقة الدفع والمجموع الكلي
    $address = "Some address";  // تأكد من أن هناك قيمة صالحة لعنوان الشحن
    $paymentMethod = "cod";     // تأكد من أن طريقة الدفع تم تحديدها بشكل صحيح
    $totalPrice = 100.00;       // التأكد من أن المجموع الكلي تم حسابه
    $discount = 10.00;          // التأكد من أن الخصم موجود
    $finalTotal = $totalPrice - $discount;  // حساب المجموع النهائي بعد الخصم

    // بدء معاملة في قاعدة البيانات
    $conn->begin_transaction();

    try {
        // إضافة الطلب إلى جدول orders
        $orderQuery = "INSERT INTO orders (user_id, status, created_at, address, payment_method, total_price, discount, final_total, order_date) 
                       VALUES (?, 'pending', NOW(), ?, ?, ?, ?, ?, NOW())";
        $orderStmt = $conn->prepare($orderQuery);
        
        // التأكد من أن جميع المتغيرات تحتوي على قيم صالحة
        if (empty($address) || empty($paymentMethod) || !is_numeric($totalPrice) || !is_numeric($discount) || !is_numeric($finalTotal)) {
            throw new Exception("Error: One or more required fields are missing or invalid.");
        }

        // ربط المتغيرات
        $orderStmt->bind_param('issddd', $userId, $address, $paymentMethod, $totalPrice, $discount, $finalTotal);
        $orderStmt->execute();
        $orderId = $conn->insert_id; // الحصول على رقم الطلب الجديد

        // إضافة تفاصيل الطلب إلى جدول order_details
        $detailQuery = "INSERT INTO order_details (order_id, product_id, quantity, total) VALUES (?, ?, ?, ?)";
        $detailStmt = $conn->prepare($detailQuery);

        while ($item = $cartItems->fetch_assoc()) {
            $productId = $item['productId']; // استخدم productId من جدول addcart
            $quantity = $item['quantity'];

            // التأكد من أن المنتج موجود في جدول products
            $productCheckQuery = "SELECT id FROM products WHERE id = ?";
            $productCheckStmt = $conn->prepare($productCheckQuery);
            $productCheckStmt->bind_param('i', $productId);
            $productCheckStmt->execute();
            $productCheckResult = $productCheckStmt->get_result();

            if ($productCheckResult->num_rows > 0) {
                // إذا كان المنتج موجودًا في جدول products، نتابع إضافة التفاصيل
                $priceQuery = "SELECT price FROM products WHERE id = ?";
                $priceStmt = $conn->prepare($priceQuery);
                $priceStmt->bind_param('i', $productId);
                $priceStmt->execute();
                $priceResult = $priceStmt->get_result();

                if ($priceResult->num_rows > 0) {
                    $price = $priceResult->fetch_assoc()['price'];
                    $total = $quantity * $price; // حساب المجموع مع السعر من جدول products

                    // إضافة التفاصيل إلى جدول order_details
                    $detailStmt->bind_param('iiid', $orderId, $productId, $quantity, $total);
                    $detailStmt->execute();
                } else {
                    throw new Exception("Product price not found for product ID: " . $productId);
                }
            } else {
                throw new Exception("Product ID " . $productId . " does not exist in products table.");
            }
        }

        // حذف المنتجات من السلة بعد إتمام الطلب
        $deleteCartQuery = "DELETE FROM addcart WHERE user_id = ?";
        $deleteCartStmt = $conn->prepare($deleteCartQuery);
        $deleteCartStmt->bind_param('i', $userId);
        $deleteCartStmt->execute();

        // تأكيد المعاملة
        $conn->commit();
        echo "Order placed successfully!";
    } catch (Exception $e) {
        // إلغاء المعاملة في حالة حدوث خطأ
        $conn->rollback();
        die("Error processing payment: " . $e->getMessage());
    }
}
?>
