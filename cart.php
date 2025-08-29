    <!-- محتوى الصفحة -->
<?php
	if (session_status() == PHP_SESSION_NONE) {
		session_start();  // بدء الجلسة فقط إذا لم تكن قد بدأت بعد
	}

	include_once "includes/header.php"
?>

<?php
if (!isset($_SESSION['login_id'])) {
    // توجيه المستخدم إلى صفحة تسجيل الدخول إذا لم يكن مسجلاً
    header("Location: admin/login.php");
    exit();
}

$userId = $_SESSION['login_id'];  // الحصول على معرف المستخدم من الجلس
// الاتصال بقاعدة البيانات
include_once "admin/functions/connect.php";
// جلب المنتجات من جدول السلة والانضمام مع جدول المنتجات
$query = "SELECT ac.*, p.stock, p.name, p.price, p.img FROM addcart ac JOIN products p ON ac.productId = p.id WHERE ac.user_Id = '$userId'";
$result = mysqli_query($conn, $query);
$total = 0;

// جلب قيمة الخصم المطبقة للمستخدم
$discountQuery = "SELECT discount_value FROM user_discounts WHERE user_id = '$userId'";
$discountResult = mysqli_query($conn, $discountQuery);
$discountValue = 0;
   
if ($discountResult && mysqli_num_rows($discountResult) > 0) {
    $discountRow = mysqli_fetch_assoc($discountResult);
    $discountValue = $discountRow['discount_value'];
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // تحديث الكمية
    if (isset($_POST['update_quantity'])) {
        $productId = $_POST['product_id'];
        $quantity = $_POST['quantity'];

        // تحديث الكمية في السلة
        if ($quantity > 0) {
            $updateQuery = "UPDATE addcart SET quantity = '$quantity' WHERE productId = '$productId' AND user_id = '$userId'";
            mysqli_query($conn, $updateQuery);
        }

        // إعادة التوجيه لتحديث السلة
        header("Location: cart.php");
        exit();
    }

    // حذف المنتج
    if (isset($_POST['delete_item'])) {
        $productId = $_POST['product_id'];

        // حذف المنتج من السلة
        $deleteQuery = "DELETE FROM addcart WHERE productId = '$productId' AND user_id = '$userId'";
        mysqli_query($conn, $deleteQuery);

        // إعادة التوجيه لتحديث السلة
        header("Location: cart.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart </title>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<script defer src="functions/updatecart.js"></script>
	<script defer src="discount.js"></script>


	<script>
		
	function deleteItem(productId) {
		$.ajax({
			url: 'functions/delete_cart.php',  // تحديد المسار لملف الحذف
			method: 'POST',
			dataType: 'json',
			data: { productId: productId },
			success: function(response) {
				if (response.success) {
					alert('تم حذف المنتج بنجاح');
					
					// إزالة الصف من جدول السلة مباشرة باستخدام jQuery
					$('button[onclick="deleteItem(' + productId + ')"]').closest('tr').remove();
					
					// تحديث المجموع الكلي إذا كنت بحاجة لذلك
					updateTotal(); // استدعاء دالة لتحديث المجموع الكلي إذا لزم الأمر
				} else {
					alert('فشل في حذف المنتج: ' + response.message);
				}
			},
			error: function(xhr, status, error) {
				location.reload();
				//alert('حدث خطأ أثناء محاولة حذف المنتج');
				console.log(xhr.responseText);  // طباعة الخطأ في وحدة التحكم
			}
		});
	}

	// دالة لتحديث المجموع الكلي
	function updateTotal() {
		let total = 0;
		// جمع المجموع الكلي من جميع الصفوف
		$(".item-total").each(function() {
			total += parseFloat($(this).text().replace('$', '').trim());
		});
		
		// تحديث المجموع الكلي في الصفحة
		$('#total').text('$' + total.toFixed(2));
		location.reload();
	}






    </script>


	<style>
		.sp{
			cursor: pointer;
			width: 20px;
			font-size: xx-large;
			
		}
		.sp:hover{
			color: blue;
			
			
		}

	</style>
</head>
<body>
<section class="cart bgwhite p-t-70 p-b-100">
		<div class="container">
			<!-- Cart item -->
			<div class="container-table-cart pos-relative">
				<div class="table-responsive">
					<table class="table table-bordered custom-table">
						<tr class="text-center">
							<th class="column-1">Images</th>
							<th class="column-2">Product</th>
							<th class="column-3">Description</th>
							<th class="column-4">Delete</th>
							<th class="column-5">Quantity</th>
							<th class="column-6 ">price</th>
							<th class="column-7">Total</th>
						</tr>
						<?php if ($result && mysqli_num_rows($result) > 0): ?>
						<?php while ($row = mysqli_fetch_assoc($result)): ?>
							<?php
							$itemTotal = $row['price'] * $row['quantity'];
							$total += $itemTotal;
							?>
							<tr class="text-center">
							<div class="cart-img-product b-rad-4 o-f-hidden">
								<td><img src="admin/images/<?= htmlspecialchars($row['img']) ?>" width="100px"></td>
							</div>
								<div style="width:20px;">	
								<td><?= htmlspecialchars($row['name']) ?></td>
								</div>
								<td>
									<div style="margin-right: 70px;">
										<div style="white-space: normal; word-break: break-all; margin-right: 90px; display: inline-block; width: 100%;">
										<?= htmlspecialchars($row['description']) ?>
										</div>
									</div>	
								</td>
								<td>
								<button class="glyphicon glyphicon-trash sp" onclick="deleteItem(<?= $row['productId'] ?>)">
									
								</button>
										<!--<button onclick="deleteItem($productId)" class="glyphicon glyphicon-trash sp">	-->
								</td>
								<div style="display: block;">
									<div class="item-quantity">
										<td class="item-quantity">
											<button  class="btn-num-product-down" onclick="updateQuantity(<?= $row['productId'] ?>, -1, <?= $row['stock'] ?>)">
												<i class="fs-12 fa fa-minus"></i>
											</button>
											<input class="size8 m-text18 t-center num-product" type="number" name="quantity" 
												data-product-id="<?= $row['productId'] ?>" 
												value="<?= $row['quantity'] ?>" 
												max="<?= $row['stock'] ?>" readonly>
											<button class="btn-num-product-up" onclick="updateQuantity(<?= $row['productId'] ?>, 1, <?= $row['stock'] ?>)">
												<i class="fs-12 fa fa-plus"></i>
											</button>
										</td>
									</div>
								</div>
								<div>
									<td class="item-price">
										<div>
											$<?= number_format($row['price']) ?>
										</div>
									</td>
								</div>
								<td class="item-total">$<?= number_format($itemTotal) ?></td>
							</tr>
						<?php endwhile; ?>
						<tr>
							<td colspan="4" class="text-center" style="font-size: xx-large;">   TOTAL :</td>
							<td id="total" colspan="3" class="text-center" style="font-size: x-large;">$<?= number_format(max(0, $total - $discountValue)) ?></td>
						</tr>
						<?php if ($discountValue > 0): ?>
						<tr>
							<td colspan="4" class="text-center" style="font-size: xx-large;"> Discount Applied :</td>
							<td colspan="3" class="text-center">-$<?= number_format($discountValue) ?></td>
						</tr>
						<?php endif; ?>
						<?php else: ?>
							<div  style="justify-content:center; display:flex;">
								<tr><td colspan="7" class="text-center" style="font-size: xx-large"> Your cart is empty .</td></tr>
							</div>
						<?php endif; ?>
					</table>
				</div>
			</div>	
			<div class="flex-w flex-sb-m p-t-25 p-b-25 bo8 p-l-35 p-r-60 p-lr-15-sm">
				<div  style="margin-left: 70px;" class="flex-w flex-m w-full-sm">
					<div class="size11 bo4 m-r-10">
						<input class="sizefull s-text7 p-l-22 p-r-22" type="text" id="discount-code" name="discount_code" placeholder="Coupon Code">
					</div>

					<div style="margin-left: 40px;" class="size12 trans-0-4 m-t-10 m-b-10 m-r-10">
						<!-- Button -->
						<button id="apply-discount" class="flex-c-m sizefull bg1 bo-rad-23 hov1 s-text1 trans-0-4">
							Apply Coupon
						</button>
					</div>

					<div style="margin-left: 40px;" class="size12 trans-0-4 m-t-10 m-b-10 m-r-10">
						<!-- Button -->
						<a href="checkout.php" id="apply-discount" class="flex-c-m sizefull bg1 bo-rad-23 hov1 s-text1 trans-0-4">
						 Check Out
						</a>
					</div>

				</div>
			</div>

			<!-- Total -->
			<div class="bo9 w-size18 p-l-40 p-r-40 p-t-30 p-b-38 m-t-30 m-r-0 m-l-auto p-lr-15-sm">
			<h5 class="m-text20 p-b-24">
				Cart Totals
			</h5>

			<!-- Subtotal -->
			<div class="flex-w flex-sb-m p-b-12">
				<span class="s-text18 w-size19 w-full-sm">
					Subtotal:
				</span>
				<span class="m-text21 w-size20 w-full-sm">
					$<?php echo number_format(max(0, $total - $discountValue)); ?> <!-- عرض الإجمالي المحسوب -->
				</span>
			</div>
				<!--  -->
				<div class="flex-w flex-sb bo10 p-t-15 p-b-20">
					<span class="s-text18 w-size19 w-full-sm">
						Shipping:
					</span>

					<div class="w-size20 w-full-sm">
						<p class="s-text8 p-b-23">
							There are no shipping methods available. Please double check your address, or contact us if you need any help.
						</p>

						<span class="s-text19">
							Calculate Shipping
						</span>

						<div class="rs2-select2 rs3-select2 rs4-select2 bo4 of-hidden w-size21 m-t-8 m-b-12">
							<select class="selection-2" name="country">
								<option>Select a country...</option>
								<option>US</option>
								<option>UK</option>
								<option>Japan</option>
							</select>
						</div>

						<div class="size13 bo4 m-b-12">
						<input class="sizefull s-text7 p-l-15 p-r-15" type="text" name="state" placeholder="State /  country">
						</div>

						<div class="size13 bo4 m-b-22">
							<input class="sizefull s-text7 p-l-15 p-r-15" type="text" name="postcode" placeholder="Postcode / Zip">
						</div>

						<div class="size14 trans-0-4 m-b-10">
							<!-- Button -->
							<button class="flex-c-m sizefull bg1 bo-rad-23 hov1 s-text1 trans-0-4">
								Update Totals
							</button>
						</div>
					</div>
				</div>

				<!--  -->
				<div class="flex-w flex-sb-m p-t-26 p-b-30">
					<span class="m-text22 w-size19 w-full-sm">
						Total:
					</span>

					<span class="m-text21 w-size20 w-full-sm">
					$<?php echo number_format(max(0, $total - $discountValue)); ?> <!-- عرض الإجمالي الكلي -->
					</span>
				</div>

				<div class="size15 trans-0-4">
					<!-- Button -->
					<button class="flex-c-m sizefull bg1 bo-rad-23 hov1 s-text1 trans-0-4">
						Proceed to Checkout
					</button>
				</div>
			</div>
		</div>
	</section>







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
