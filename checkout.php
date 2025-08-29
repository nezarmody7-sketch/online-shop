<?php
	if (session_status() == PHP_SESSION_NONE) {
		session_start();  // بدء الجلسة فقط إذا لم تكن قد بدأت بعد
	}

	include_once "includes/header.php"
?>

<?php 
// تفعيل عرض الأخطاء للتصحيح
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// تضمين الملفات المطلوبة
include_once "admin/functions/connect.php"; 


// التحقق من تسجيل دخول المستخدم
if (!isset($_SESSION['login_id'])) {
    header('location: admin/login.php');
    exit();
}

$userId = $_SESSION['login_id'];

// جلب بيانات سلة التسوق
$query = "SELECT ac.*, p.price, p.img, p.name FROM addcart ac JOIN products p ON ac.productId = p.id WHERE ac.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();

// التحقق إذا كانت السلة فارغة
if ($result->num_rows === 0) {
    echo "<h3 class='text-center'>Your cart is empty!</h3>";
    exit();
}

// جلب قيمة الخصم للمستخدم
$discountQuery = "SELECT discount_value FROM user_discounts WHERE user_id = ?";
$discountStmt = $conn->prepare($discountQuery);
$discountStmt->bind_param('i', $userId);
$discountStmt->execute();
$discountResult = $discountStmt->get_result();
$discountValue = $discountResult->num_rows > 0 ? $discountResult->fetch_assoc()['discount_value'] : 0;

// حساب الإجمالي
$total = 0;
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <!-- تضمين ملفات Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <style>
        .bg-title-page {
            background-image: url('images/heading-pages-06.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 200px;
            color: #fff;
        }
        .custom-table img {
            max-width: 100px;
            height: auto;
        }
    </style>
</head>
<body>

<!-- عنوان الصفحة -->
<section class="bg-title-page d-flex align-items-center justify-content-center">
    <h2 class="text-center">Checkout</h2>
</section>

<!-- محتوى الصفحة -->
<section class="bg-light py-5">
    <div class="container">
        <h3 class="mb-4">Shopping Cart</h3>
        <div class="table-responsive">
            <table class="table table-bordered custom-table">
                <thead>
                    <tr class="text-center">
                        <th>Image</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Discount</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $result->data_seek(0); 
                    while ($row = $result->fetch_assoc()): 
                        $itemPrice = $row['price'];
                        $itemQuantity = $row['quantity'];
                        $itemTotalBeforeDiscount = $itemPrice * $itemQuantity;
                        $itemDiscount = ($itemPrice * $discountValue / 100) * $itemQuantity;
                        $itemPriceAfterDiscount = $itemTotalBeforeDiscount - $itemDiscount;
                        $total += $itemPriceAfterDiscount;
                    ?>
                    <tr class="text-center">
                        <td><img src="admin/images/<?= htmlspecialchars($row['img']) ?>" alt="<?= htmlspecialchars($row['name']) ?>"></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['quantity']) ?></td>
                        <td>$<?= number_format($itemPrice, 2) ?></td>
                        <td>-$<?= number_format($itemDiscount, 2) ?></td>
                        <td>$<?= number_format($itemPriceAfterDiscount, 2) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="text-right">
            <h4><strong>Subtotal After Discount:</strong> $<?= number_format($total, 2) ?></h4>
        </div>

        <!-- زر إتمام الطلب -->
        <form method="POST" action="process_payment.php">
            <button type="submit" class="btn btn-success btn-block mt-4">Proceed to Payment</button>
        </form>
    </div>
</section>

<!-- تضمين Footer -->
<footer class="bg-dark text-white text-center py-3">
    <p>© <?= date('Y') ?> Your Store. All rights reserved.</p>
</footer>

	<!-- Footer -->
    <?php
	 include_once "includes/footer.php";
	 ?>
	


	<!-- Back to top -->
	<div class="btn-back-to-top bg0-hov" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="fa fa-angle-double-up" aria-hidden="true"></i>
		</span>
	</div>

	<!-- Container Selection -->
	<div id="dropDownSelect1"></div>
	<div id="dropDownSelect2"></div>

	
	<script>
    </script>




<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/bootstrap/js/popper.js"></script>
	<script type="text/javascript" src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/select2/select2.min.js"></script>
	<script type="text/javascript">
		$(".selection-1").select2({
			minimumResultsForSearch: 20,
			dropdownParent: $('#dropDownSelect1')
		});

		$(".selection-2").select2({
			minimumResultsForSearch: 20,
			dropdownParent: $('#dropDownSelect2')
		});
	</script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>



</body>
</html>
