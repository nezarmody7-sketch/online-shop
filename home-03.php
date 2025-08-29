<?php
	session_start();
	
		if(!$_SESSION['login_id']){
			header('location: admin/login.php');
			exit();
		}
		include_once "admin/functions/connect.php"; // تأكد من صحة المسار

		// استعلام لاسترجاع بيانات المستخدم
		$user_id = $_SESSION['login_id']; // معرف المستخدم من الجلسة
		$query = "SELECT * FROM users WHERE id = ?";
		$stmt = $conn->prepare($query);
		$stmt->bind_param("i", $user_id); // ربط المعامل
		$stmt->execute();
		$result = $stmt->get_result();
		
		// التحقق من وجود بيانات المستخدم
		if ($result->num_rows > 0) {
			$user = $result->fetch_assoc(); // استرجاع بيانات المستخدم
			$is_admin = $user['priv'];

		} else {
			echo "لم يتم العثور على بيانات المستخدم.";
			exit();
		}

?>





<!DOCTYPE html>
<html lang="en">
<head>
	<title>Home 03</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->
	<link rel="icon" type="image/png" href="images/icons/favicon.png"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/themify/themify-icons.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/elegant-font/html-css/style.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/slick/slick.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/lightbox2/css/lightbox.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
<!--===============================================================================================-->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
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

	</script>
		<style>
		.sp{
			cursor: pointer;
			width: 20px;
			font-size: x-large;
			
		}
		.sp:hover{
			color: blue;
			
			
		}

	</style>




</head>
<body class="animsition">

	<!-- Header -->
	<header class="header3">
		<!-- Header desktop -->
		<div class="container-menu-header-v3">
			<div class="wrap_header3 p-t-74">
				<!-- Logo -->
				<a href="index.php" class="logo3">
					<img src="images/icons/logo.png" alt="IMG-LOGO">
				</a>

				<!-- Header Icon -->
			<div class="header-icons3 p-t-38 p-b-60 p-l-8">
				<div class="header-wrapicon2">
					<?php 
						$image_path = $user['images']; // احصل على مسار الصورة من عمود images
						// التحقق من وجود الصورة باستخدام file_exists
						if (!empty($image_path) && file_exists($image_path)) {
							echo '<img src="' . $image_path . '"  class="header-icon1 js-show-header-dropdown" alt="ICON" style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%; box-shadow:none">';
						} else { 
							echo '<img src="images/icons/icon-header-01.png" class="header-icon1 js-show-header-dropdown" alt="ICON">';
						}
					?>
					<!-- Header cart noti -->
					<div class="header-cart header-dropdown">
						<ul class="header-cart-wrapitem">
							<li class="header-cart-item">
									<!-- حقل رفع الصورة مع قبول الصور فقط -->
									<div class="header-cart-item">
										<?php
											//$image_number = $user['image_number'];  // رقم الصورة من قاعدة البيانات
											$image_path = $user['images']; // احصل على مسار الصورة من عمود images
											// التحقق من وجود الصورة باستخدام file_exists
											if (!empty($image_path) && file_exists($image_path)) {
												echo '<img src="' . $image_path . '"  class="header-icon1 js-show-header-dropdown" alt="ICON" style="width: 155px; height: 155px; object-fit: cover; border-radius: 50%; box-shadow:none;margin-left:80px">';
											} else { 
												echo '<img src="images/icons/icon-header-01.png" class="header-icon1 js-show-header-dropdown" alt="ICON">';
											}
										?>
									</div>
								<div class="header-cart-item-txt">
									<span  class="header-cart-item-name">
										<?php echo htmlspecialchars($user['username']); ?>
									</span>

									<span class="header-cart-item-name">
										<?php echo htmlspecialchars($user['Email']); ?>
									</span>

									<span class="header-cart-item-name">
										<?php echo htmlspecialchars($user['address']); ?>
									</span>
								</div>
							</li>
						</ul>
						<div class="header-cart-buttons">
							<div class="header-cart-wrapbtn">
								<!-- Button -->
								<a href="admin/functions/logout.php" class="flex-c-m size1 bg1 bo-rad-20 hov1 s-text1 trans-0-4">
									log out
								</a>
							</div>
							<div class="header-cart-wrapbtn">
									<?php if ($is_admin == 1): ?>
										<a href="admin/index.php"  class="flex-c-m size1 bg1 bo-rad-20 hov1 s-text1 trans-0-4">Dashboard</a>
									<?php elseif ($is_admin == 0): ?>
										<a href="profile.php"  class="flex-c-m size1 bg1 bo-rad-20 hov1 s-text1 trans-0-4">Profile</a>
									<?php endif; ?>	
								</div>

						</div>
					</div>
				</div>


					<span class="linedivide1"></span>

					<div class="header-wrapicon2">
							<?php 
								// إذا كان المستخدم قد قام بتسجيل الدخول
								$user_id = $_SESSION['login_id'] ?? null; // الحصول على user_id من الجلسة
								if ($user_id) {
									$cart_query = "SELECT ac.*, p.name, p.img, p.price FROM addcart ac JOIN products p ON ac.productId = p.id WHERE ac.user_id = ?";
									$stmt_cart = $conn->prepare($cart_query);
									$stmt_cart->bind_param("i", $user_id);
									$stmt_cart->execute();
									$cart_result = $stmt_cart->get_result();	
									
									// جلب قيمة الخصم المطبقة للمستخدم
									$discountQuery = "SELECT discount_value FROM user_discounts WHERE user_id = ?";
									$stmt_discount = $conn->prepare($discountQuery);
									$stmt_discount->bind_param("i", $user_id);
									$stmt_discount->execute();
									$discountResult = $stmt_discount->get_result();
									$discountValue = 0;

									if ($discountResult && $discountResult->num_rows > 0) {
										$discountRow = $discountResult->fetch_assoc();
										$discountValue = $discountRow['discount_value'];
									}
									
						
									$total_items = 0;
									$total_price = 0;
						
									// حساب عدد العناصر في السلة
									if ($cart_result->num_rows > 0) {
										while ($cart_item = $cart_result->fetch_assoc()) {
											$total_items += $cart_item['quantity'];
											$total_price += $cart_item['quantity'] * $cart_item['price']; // حساب السعر الإجمالي
										}
									}
								} else {
									$total_items = 0; // إذا لم يكن المستخدم قد سجل الدخول، نعرض السلة فارغة
									$total_price = 0;
								}
							?>
						<img src="images/icons/icon-header-02.png" class="header-icon1 js-show-header-dropdown" alt="ICON">
						<span class="header-icons-noti"><?= $total_items ?></span>

						<!-- Header cart noti -->
						<div class="header-cart header-dropdown">
							<ul class="header-cart-wrapitem">
								<?php
									if ($total_items > 0) {
										$cart_result->data_seek(0); // إعادة تعيين المؤشر لعرض العناصر
										while ($cart_item = $cart_result->fetch_assoc()) {
								?>	
								<li class="header-cart-item">
									<div class="header-cart-item-img">
										<img src="admin/images/<?= htmlspecialchars($cart_item['img']) ?>" alt="IMG">
									</div>

									<div class="header-cart-item-txt">
										<a href="#" class="header-cart-item-name">
											<?= htmlspecialchars($cart_item['name']) ?>
										</a>

										<span class="header-cart-item-info">
											<?= $cart_item['quantity'] ?> x $<?= number_format($cart_item['price']) ?>
										</span>

										<span  class="header-cart-item-info">
											$ <?= htmlspecialchars($cart_item['price']) ?>
										</span>

									</div>

									<div style="margin-left: 70%;margin-top:-50px;display:flex;align-items:center" class="header-cart-item-txt">
										<button class="header-cart-item-name glyphicon glyphicon-trash sp" onclick="deleteItem(<?= $cart_item['productId'] ?>)"></button>
									</div>

								</li>
								<?php 
									 }
									} else {
										// في حال كانت السلة فارغة
										echo "<li class='header-cart-item'>No items in your cart.</li>";
									}
								?>
							</ul>

							<div class="header-cart-total">
							Total: $<?= number_format(max(0, $total_price - $discountValue)) ?>
							</div>

							<div class="header-cart-buttons">
								<div class="header-cart-wrapbtn">
									<!-- Button -->
									<a href="cart.php" class="flex-c-m size1 bg1 bo-rad-20 hov1 s-text1 trans-0-4">
										View Cart
									</a>
								</div>

								<div class="header-cart-wrapbtn">
									<!-- Button -->
									<a href="#" class="flex-c-m size1 bg1 bo-rad-20 hov1 s-text1 trans-0-4">
										Check Out
									</a>
								</div>
							</div>
						</div>
					</div>
			</div>

				<!-- Menu -->
				<div class="wrap_menu">
					<nav class="menu">
						<ul class="main_menu">
							<li>
								<a href="index.php">Home</a>
								<ul class="sub_menu">
									<li><a href="index.php">Homepage V1</a></li>
									<li><a href="home-02.php">Homepage V2</a></li>
									<li><a href="home-03.php">Homepage V3</a></li>
								</ul>
							</li>

							<li>
								<a href="product.php">Shop</a>
							</li>

							<li class="sale-noti">
								<a href="product.php">Sale</a>
							</li>

							<li>
								<a href="cart.php">Features</a>
							</li>

							<li>
								<a href="blog.php">Blog</a>
							</li>

							<li>
								<a href="about.php">About</a>
							</li>

							<li>
								<a href="contact.php">Contact</a>
							</li>
						</ul>
					</nav>
				</div>
			</div>

			<div class="bottombar flex-col-c p-b-65">
				<div class="bottombar-social t-center p-b-8">
					<a href="#" class="topbar-social-item fa fa-facebook"></a>
					<a href="#" class="topbar-social-item fa fa-instagram"></a>
					<a href="#" class="topbar-social-item fa fa-pinterest-p"></a>
					<a href="#" class="topbar-social-item fa fa-snapchat-ghost"></a>
					<a href="#" class="topbar-social-item fa fa-youtube-play"></a>
				</div>
			</div>
		</div>

		<!-- Header Mobile -->
	<div class="wrap_header_mobile">
			<!-- Logo moblie -->
			<a href="index.php" class="logo-mobile">
				<img src="images/icons/logo.png" alt="IMG-LOGO">
			</a>

			<!-- Button show menu -->
		<div class="btn-show-menu">
				<!-- Header Icon mobile -->
			<div class="header-icons-mobile">
				<div class="header-wrapicon2">
					<?php 
						$image_path = $user['images']; // احصل على مسار الصورة من عمود images
						// التحقق من وجود الصورة باستخدام file_exists
						if (!empty($image_path) && file_exists($image_path)) {
							echo '<img src="' . $image_path . '"  class="header-icon1 js-show-header-dropdown" alt="ICON" style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%; box-shadow:none">';
						} else { 
							echo '<img src="images/icons/icon-header-01.png" class="header-icon1 js-show-header-dropdown" alt="ICON">';
						}
					?>
					<!-- Header cart noti -->
					<div class="header-cart header-dropdown">
						<ul class="header-cart-wrapitem">
							<li class="header-cart-item">
								<form action="functions/upload_image.php" method="POST" enctype="multipart/form-data">
									<!-- حقل رفع الصورة مع قبول الصور فقط -->
									<div class="header-cart-item">
										<?php
											//$image_number = $user['image_number'];  // رقم الصورة من قاعدة البيانات
											$image_path = $user['images']; // احصل على مسار الصورة من عمود images
											// التحقق من وجود الصورة باستخدام file_exists
											if (!empty($image_path) && file_exists($image_path)) {
												echo '<img src="' . $image_path . '"  class="header-icon1 js-show-header-dropdown" alt="ICON" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; box-shadow:none">';
											} else { 
												echo '<img src="images/icons/icon-header-01.png" class="header-icon1 js-show-header-dropdown" alt="ICON">';
											}
										?>
											<input style="margin-left: 10px;" class="header-cart-item-img file-upload-input" type="file" name="user_image" accept="image/jpeg, image/png, image/gif" value="Chang" required>
									</div>
									<!-- زر رفع الصورة مع نص أكثر وضوحًا -->
									<button style=" width:25%;margin-left:180px;" class="flex-c-m size2 bg1 bo-rad-20 hov1 s-text1 trans-0-4 w-50" type="submit" name="upload_image">SAVE </button>
								</form>
								<div class="header-cart-item-txt">
									<span  class="header-cart-item-name">
										<?php echo htmlspecialchars($user['username']); ?>
									</span>

									<span class="header-cart-item-name">
										<?php echo htmlspecialchars($user['Email']); ?>
									</span>

									<span class="header-cart-item-name">
										<?php echo htmlspecialchars($user['address']); ?>
									</span>
								</div>
							</li>
						</ul>
						<div class="header-cart-buttons">
							<div class="header-cart-wrapbtn">
								<!-- Button -->
								<a href="admin/functions/logout.php" class="flex-c-m size1 bg1 bo-rad-20 hov1 s-text1 trans-0-4">
									log out
								</a>
							</div>
							<div class="header-cart-wrapbtn">
								<?php if ($is_admin == 1): ?>
									<a href="admin/index.php"  class="flex-c-m size1 bg1 bo-rad-20 hov1 s-text1 trans-0-4">Dashboard</a>
								<?php endif; ?>
							</div>

						</div>
					</div>
				</div>


					<span class="linedivide1"></span>

					<div class="header-wrapicon2">
							<?php 
								// إذا كان المستخدم قد قام بتسجيل الدخول
								$user_id = $_SESSION['login_id'] ?? null; // الحصول على user_id من الجلسة
								if ($user_id) {
									$cart_query = "SELECT ac.*, p.name, p.img, p.price FROM addcart ac JOIN products p ON ac.productId = p.id WHERE ac.user_id = ?";
									$stmt_cart = $conn->prepare($cart_query);
									$stmt_cart->bind_param("i", $user_id);
									$stmt_cart->execute();
									$cart_result = $stmt_cart->get_result();
									
									// جلب قيمة الخصم المطبقة للمستخدم
									$discountQuery = "SELECT discount_value FROM user_discounts WHERE user_id = ?";
									$stmt_discount = $conn->prepare($discountQuery);
									$stmt_discount->bind_param("i", $user_id);
									$stmt_discount->execute();
									$discountResult = $stmt_discount->get_result();
									$discountValue = 0;

									if ($discountResult && $discountResult->num_rows > 0) {
										$discountRow = $discountResult->fetch_assoc();
										$discountValue = $discountRow['discount_value'];
									}
									
						
									$total_items = 0;
									$total_price = 0;
						
									// حساب عدد العناصر في السلة
									if ($cart_result->num_rows > 0) {
										while ($cart_item = $cart_result->fetch_assoc()) {
											$total_items += $cart_item['quantity'];
											$total_price += $cart_item['quantity'] * $cart_item['price']; // حساب السعر الإجمالي
										}
									}
								} else {
									$total_items = 0; // إذا لم يكن المستخدم قد سجل الدخول، نعرض السلة فارغة
									$total_price = 0;
								}
							?>
						<img src="images/icons/icon-header-02.png" class="header-icon1 js-show-header-dropdown" alt="ICON">
						<span class="header-icons-noti"><?= $total_items ?></span>

						<!-- Header cart noti -->
						<div class="header-cart header-dropdown">
							<ul class="header-cart-wrapitem">
								<?php
									if ($total_items > 0) {
										$cart_result->data_seek(0); // إعادة تعيين المؤشر لعرض العناصر
										while ($cart_item = $cart_result->fetch_assoc()) {
											?>	
								<li class="header-cart-item">
									<div class="header-cart-item-img">
										<img src="admin/images/<?= htmlspecialchars($cart_item['img']) ?>" alt="IMG">
									</div>

									<div class="header-cart-item-txt">
										<a href="#" class="header-cart-item-name">
											<?= htmlspecialchars($cart_item['name']) ?>
										</a>

										<span class="header-cart-item-info">
											<?= $cart_item['quantity'] ?> x $<?= number_format($cart_item['price']) ?>
										</span>

										<span  class="header-cart-item-info">
											$ <?= htmlspecialchars($cart_item['price']) ?>
										</span>
										
									</div>

									<div style="margin-left: 70%;margin-top:-50px;display:flex;align-items:center" class="header-cart-item-txt">
										<button class="header-cart-item-name glyphicon glyphicon-trash sp" onclick="deleteItem(<?= $cart_item['productId'] ?>)"></button>
									</div>
								</li>
								<?php 
									 }
									} else {
										// في حال كانت السلة فارغة
										echo "<li class='header-cart-item'>No items in your cart.</li>";
									}
								?>
							</ul>

							<div class="header-cart-total">
							Total: $<?= number_format(max(0, $total_price - $discountValue)) ?>
							</div>

							<div class="header-cart-buttons">
								<div class="header-cart-wrapbtn">
									<!-- Button -->
									<a href="cart.php" class="flex-c-m size1 bg1 bo-rad-20 hov1 s-text1 trans-0-4">
										View Cart
									</a>
								</div>

								<div class="header-cart-wrapbtn">
									<!-- Button -->
									<a href="#" class="flex-c-m size1 bg1 bo-rad-20 hov1 s-text1 trans-0-4">
										Check Out
									</a>
								</div>
							</div>
						</div>
					</div>
			</div>

				<div class="btn-show-menu-mobile hamburger hamburger--squeeze">
					<span class="hamburger-box">
						<span class="hamburger-inner"></span>
					</span>
				</div>
		</div>
	</div>

		<!-- Menu Mobile -->
		<div class="wrap-side-menu" >
			<nav class="side-menu">
				<ul class="main-menu">
					<li class="item-topbar-mobile p-l-20 p-t-8 p-b-8">
						<span class="topbar-child1">
							Free shipping for standard order over $100
						</span>
					</li>

					<li class="item-topbar-mobile p-l-20 p-t-8 p-b-8">
						<div class="topbar-child2-mobile">
							<span class="topbar-email">
								<?php echo htmlspecialchars($user['Email']); ?>	
							</span>

						</div>
					</li>

					<li class="item-topbar-mobile p-l-10">
						<div class="topbar-social-mobile">
							<a href="#" class="topbar-social-item fa fa-facebook"></a>
							<a href="#" class="topbar-social-item fa fa-instagram"></a>
							<a href="#" class="topbar-social-item fa fa-pinterest-p"></a>
							<a href="#" class="topbar-social-item fa fa-snapchat-ghost"></a>
							<a href="#" class="topbar-social-item fa fa-youtube-play"></a>
						</div>
					</li>

					<li class="item-menu-mobile">
						<a href="index.php">Home</a>
						<ul class="sub-menu">
							<li><a href="index.php">Homepage V1</a></li>
							<li><a href="home-02.php">Homepage V2</a></li>
							<li><a href="home-03.php">Homepage V3</a></li>
						</ul>
						<i class="arrow-main-menu fa fa-angle-right" aria-hidden="true"></i>
					</li>

					<li class="item-menu-mobile">
						<a href="product.php">Shop</a>
					</li>

					<li class="item-menu-mobile">
						<a href="product.php">Sale</a>
					</li>

					<li class="item-menu-mobile">
						<a href="cart.php">Features</a>
					</li>

					<li class="item-menu-mobile">
						<a href="blog.php">Blog</a>
					</li>

					<li class="item-menu-mobile">
						<a href="about.php">About</a>
					</li>

					<li class="item-menu-mobile">
						<a href="contact.php">Contact</a>
					</li>
				</ul>
			</nav>
		</div>
	</header>

<div class="container1-page">
	<!-- Slide1 -->
	<section class="slide1 rs1-slick1">
		<div class="wrap-slick1">
			<div class="slick1">
				<div class="item-slick1 item1-slick1" style="background-image: url(images/master-slide-08.jpg);">
					<div class="wrap-content-slide1 size24 flex-col-c-m p-l-15 p-r-15 p-t-120 p-b-170">
						<h2 class="caption1-slide1 xl-text3 t-center bo15 p-b-3 animated visible-false m-b-25" data-appear="fadeInUp">
							Flash Sale
						</h2>

						<span class="caption2-slide1 m-text27 t-center animated visible-false m-b-30" data-appear="fadeInDown">
							Woman Collection 2025
						</span>

						<div class="wrap-btn-slide1 w-size1 animated visible-false" data-appear="zoomIn">
							<!-- Button -->
							<a href="product.php" class="flex-c-m size2 bo-rad-23 s-text2 bgwhite hov1 trans-0-4">
								Shop Now
							</a>
						</div>
					</div>
				</div>

				<div class="item-slick1 item1-slick1" style="background-image: url(images/master-slide-08.jpg);">
					<div class="wrap-content-slide1 size24 flex-col-c-m p-l-15 p-r-15 p-t-120 p-b-170">
						<h2 class="caption1-slide1 xl-text3 t-center bo15 p-b-3 animated visible-false m-b-25" data-appear="rotateInDownLeft">
							Flash Sale
						</h2>

						<span class="caption2-slide1 m-text27 t-center animated visible-false m-b-30" data-appear="rotateInUpRight">
							Woman Collection 2025
						</span>

						<div class="wrap-btn-slide1 w-size1 animated visible-false" data-appear="rotateIn">
							<!-- Button -->
							<a href="product.php" class="flex-c-m size2 bo-rad-23 s-text2 bgwhite hov1 trans-0-4">
								Shop Now
							</a>
						</div>
					</div>
				</div>

				<div class="item-slick1 item1-slick1" style="background-image: url(images/master-slide-08.jpg);">
					<div class="wrap-content-slide1 size24 flex-col-c-m p-l-15 p-r-15 p-t-120 p-b-170">
						<h2 class="caption1-slide1 xl-text3 t-center bo15 p-b-3 animated visible-false m-b-25" data-appear="rollIn">
							Flash Sale
						</h2>

						<span class="caption2-slide1 m-text27 t-center animated visible-false m-b-30" data-appear="lightSpeedIn">
							Woman Collection 2025
						</span>

						<div class="wrap-btn-slide1 w-size1 animated visible-false" data-appear="slideInUp">
							<!-- Button -->
							<a href="product.php" class="flex-c-m size2 bo-rad-23 s-text2 bgwhite hov1 trans-0-4">
								Shop Now
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Top noti -->
	<div class="pos-relative">
		<div class="flex-c-m size22 bg0 s-text21 ab-b-l op-0-9">
			20% off everything!
			<a href="product.php" class="s-text22 hov6 p-l-5">
				Shop Now
			</a>

			<button class="flex-c-m pos2 size23 colorwhite eff3 trans-0-4 btn-romove-top-noti">
				<i class="fa fa-remove fs-13" aria-hidden="true"></i>
			</button>
		</div>
	</div>

	<!-- Banner -->
	<section class="banner bgwhite p-t-40 p-b-40">
		<div class="container">
			<?php
				// الاستعلام لجلب جميع المنتجات
				$select_related = "SELECT * FROM categories";
				$query_related = $conn->query($select_related);

				$images = ["images/banner-02.jpg", "images/banner-05.jpg", "images/banner-07.jpg", "images/banner-03.jpg", "images/banner-04.jpg"];
				$image_count = count($images);
				$i = 0; // عداد للصور

			?>

			<div class="row">
				<?php 

					while ($categorie_related = $query_related->fetch_assoc()) {

				?>
				<div class="col-sm-10 col-md-8 col-lg-4 m-l-r-auto">
					<!-- block1 -->
					<div class="block1 hov-img-zoom pos-relative m-b-30">
						<img src="<?= $images[$i % $image_count] ?>" alt="IMG-BENNER">

						<div class="block1-wrapbtn w-size2">
							<!-- Button -->
							<a href="product.php?cat_id=<?=$categorie_related['id']?>" class="flex-c-m size2 m-text2 bg3 hov1 trans-0-4">
								<?= $categorie_related['name'] ?>
							</a>
						</div>
					</div>
				</div>

				<?php
				$i++;	
				}
				?>	

				<div class="col-sm-10 col-md-8 col-lg-4 m-l-r-auto">
					<div class="block2 wrap-pic-w pos-relative m-b-30">
						<img src="images/icons/bg-01.jpg" alt="IMG">
						<div class="block2-content sizefull ab-t-l flex-col-c-m">
							<h4 class="m-text4 t-center w-size3 p-b-8">
								Sign up & get 20% off
							</h4>

							<p class="t-center w-size4">
								Be the frist to know about the latest fashion news and get exclu-sive offers
							</p>

							<div class="w-size2 p-t-25">
								<!-- Button -->
								<a href="#" class="flex-c-m size2 bg4 bo-rad-23 hov1 m-text3 trans-0-4">
									Sign Up
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- New Product -->
	<section class="newproduct bgwhite p-t-45 p-b-105">
		<div class="container">
			<div class="sec-title p-b-60">
				<h3 class="m-text5 t-center">
					Our Products
				</h3>
			</div>

			<!-- Slide2 -->
			<div class="wrap-slick2 rs1-slick2">
				<div class="slick2">
					<?php
						// الاستعلام لجلب جميع المنتجات
						$selects_related = "SELECT * FROM products";
						$querysx_related = $conn->query($selects_related);

						// عرض كل المنتجات
						while ($productx_related = $querysx_related->fetch_assoc()) {
					?>
					<div class="item-slick2 p-l-15 p-r-15">
						<!-- Block2 -->
						<div class="block2">
							<div class="block2-img wrap-pic-w of-hidden pos-relative block2-labelnew">
								<img src="admin/images/<?= $productx_related['img'] ?>" alt="IMG-PRODUCT">

								<div class="block2-overlay trans-0-4">
									<a href="#" class="block2-btn-addwishlist hov-pointer trans-0-4">
										<i class="icon-wishlist icon_heart_alt" aria-hidden="true"></i>
										<i class="icon-wishlist icon_heart dis-none" aria-hidden="true"></i>
									</a>

									<div class="block2-btn-addcart w-size1 trans-0-4">
										<!-- Button -->
										<a href="functions/insrt_cat.php?id=<?=$productx_related['id']?>" class="flex-c-m size1 bg4 bo-rad-23 hov1 s-text1 trans-0-4">
											Add to Cart
										</a>
									</div>
								</div>
							</div>

							<div class="block2-txt p-t-20">
								<a href="product-detail.php?id=<?=$productx_related['id']?>" class="block2-name dis-block s-text3 p-b-5">
									<?= $productx_related['name'] ?>
								</a>

								<span class="block2-price m-text6 p-r-5">
									$<?= $productx_related['price'] ?>
								</span>

								<span style="margin-left: 80px;" class="block2-price m-text6 p-r-5">
								 Stock : <?= $productx_related['stock'] ?>
								</span>

							</div>
						</div>
					</div>
					<?php
					}
					?>		
				</div>
			</div>

		</div>
	</section>

	<!-- Banner2 -->
	<div class="banner2 bg5 p-t-55 p-b-55 bg-img1" style="background-image: url(images/bg-banner-02.jpg);">
		<div class="container">
			<div class="flex-w flex-r-m flex-c-xl">
				<div class="p-t-15 p-b-15 w-size28">
					<div class="bgwhite hov-img-zoom pos-relative p-b-20per-ssm">
						<img src="images/shop-item-09.jpg" alt="IMG-BANNER">

						<div class="ab-t-l sizefull flex-col-c-b p-l-15 p-r-15 p-b-20">
							<div class="t-center">
								<a href="blog-detail.php?id=4" class="dis-block s-text3 p-b-5">
									Gafas sol Hawkers one
								</a>

								<span class="block2-oldprice m-text7 p-r-5">
									$29.50
								</span>

								<span class="block2-newprice m-text8">
									$15.90
								</span>
							</div>

							<div class="flex-c-m p-t-44 p-t-30-xl">
								<div class="flex-col-c-m size3 bo1 m-l-5 m-r-5">
									<span class="m-text10 p-b-1 days">
										69
									</span>

									<span class="s-text5">
										days
									</span>
								</div>

								<div class="flex-col-c-m size3 bo1 m-l-5 m-r-5">
									<span class="m-text10 p-b-1 hours">
										04
									</span>

									<span class="s-text5">
										hrs
									</span>
								</div>

								<div class="flex-col-c-m size3 bo1 m-l-5 m-r-5">
									<span class="m-text10 p-b-1 minutes">
										32
									</span>

									<span class="s-text5">
										mins
									</span>
								</div>

								<div class="flex-col-c-m size3 bo1 m-l-5 m-r-5">
									<span class="m-text10 p-b-1 seconds">
										05
									</span>

									<span class="s-text5">
										secs
									</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>


	<!-- Our product -->
	<section class="bgwhite p-t-115 p-b-58">
		<div class="container">
			<div class="sec-title p-b-22">
				<h3 class="m-text5 t-center">
					Our Products
				</h3>
			</div>

			<!-- Tab01 -->
			<div class="tab01">
				<!-- Nav tabs -->

				<!-- Tab panes -->
				<div class="tab-content p-t-35">
					<!-- - -->
					<div class="tab-pane fade show active" id="best-seller" role="tabpanel">
						<div class="row">
						<?php
							// الاستعلام لجلب جميع المنتجات
							$selectsx_relatedx = "SELECT * FROM products";
							$querysx_relatedx = $conn->query($selectsx_relatedx);

							// عرض كل المنتجات
							while ($productx_relatedx = $querysx_relatedx->fetch_assoc()) {
						?>
							<div class="col-sm-6 col-md-4 col-lg-3 p-b-50">
								<!-- Block2 -->
								<div class="block2">
									<div class="block2-img wrap-pic-w of-hidden pos-relative block2-labelnew">
										<img src="admin/images/<?= $productx_relatedx['img'] ?>" alt="IMG-PRODUCT">

										<div class="block2-overlay trans-0-4">
											<a href="#" class="block2-btn-addwishlist hov-pointer trans-0-4">
												<i class="icon-wishlist icon_heart_alt" aria-hidden="true"></i>
												<i class="icon-wishlist icon_heart dis-none" aria-hidden="true"></i>
											</a>

											<div class="block2-btn-addcart w-size1 trans-0-4">
												<!-- Button -->
												<a href="functions/insrt_cat.php?id=<?=$productx_relatedx['id']?>" class="flex-c-m size1 bg4 bo-rad-23 hov1 s-text1 trans-0-4">
													Add to Cart
												</a>
											</div>
										</div>
									</div>

									<div class="block2-txt p-t-20">
										<a href="product-detail.php?id=<?=$productx_relatedx['id']?>" class="block2-name dis-block s-text3 p-b-5">
											<?= $productx_relatedx['name'] ?>
										</a>

										<span class="block2-price m-text6 p-r-5">
											$<?= $productx_relatedx['price'] ?>
										</span>

										<span style="margin-left: 80px;" class="block2-price m-text6 p-r-5">
											Stock : <?= $productx_relatedx['stock'] ?>
										</span>

									</div>
								</div>
							</div>
							<?php
							}
							?>		
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Blog -->
	<section class="blog bgwhite p-b-65">
		<div class="container">
			<div class="sec-title p-b-52">
				<h3 class="m-text5 t-center">
					Our Blog
				</h3>
			</div>

			<div class="row">
				<div class="col-sm-10 col-md-4 p-b-30 m-l-r-auto">
					<!-- Block3 -->
					<div class="block3">
						<a href="blog-detail.php?id=1" class="block3-img dis-block hov-img-zoom">
							<img src="images/blog-01.jpg" alt="IMG-BLOG">
						</a>

						<div class="block3-txt p-t-14">
							<h4 class="p-b-7">
								<a href="blog-detail.php?id=1" class="m-text11">
									Black Friday Guide: Best Sales & Discount Codes
								</a>
							</h4>

							<span class="s-text6">By</span> <span class="s-text7">Nancy Ward</span>
							<span class="s-text6">on</span> <span class="s-text7">July 22, 2017</span>

							<p class="s-text8 p-t-16">
								Duis ut velit gravida nibh bibendum commodo. Sus-pendisse pellentesque mattis augue id euismod. Inter-dum et malesuada fames
							</p>
						</div>
					</div>
				</div>

				<div class="col-sm-10 col-md-4 p-b-30 m-l-r-auto">
					<!-- Block3 -->
					<div class="block3">
						<a href="blog-detail.php?id=2" class="block3-img dis-block hov-img-zoom">
							<img src="images/blog-02.jpg" alt="IMG-BLOG">
						</a>

						<div class="block3-txt p-t-14">
							<h4 class="p-b-7">
								<a href="blog-detail.php?id=2" class="m-text11">
									The White Sneakers Nearly Every Fashion Girls Own
								</a>
							</h4>

							<span class="s-text6">By</span> <span class="s-text7">Nancy Ward</span>
							<span class="s-text6">on</span> <span class="s-text7">July 18, 2017</span>

							<p class="s-text8 p-t-16">
								Nullam scelerisque, lacus sed consequat laoreet, dui enim iaculis leo, eu viverra ex nulla in tellus. Nullam nec ornare tellus, ac fringilla lacus. Ut sit ame
							</p>
						</div>
					</div>
				</div>

				<div class="col-sm-10 col-md-4 p-b-30 m-l-r-auto">
					<!-- Block3 -->
					<div class="block3">
						<a href="blog-detail.php?id=3" class="block3-img dis-block hov-img-zoom">
							<img src="images/blog-03.jpg" alt="IMG-BLOG">
						</a>

						<div class="block3-txt p-t-14">
							<h4 class="p-b-7">
								<a href="blog-detail.php?id=3" class="m-text11">
									New York SS 2025 Street Style: Annina Mislin
								</a>
							</h4>

							<span class="s-text6">By</span> <span class="s-text7">Nancy Ward</span>
							<span class="s-text6">on</span> <span class="s-text7">July 2, 2017</span>

							<p class="s-text8 p-t-16">
								Proin nec vehicula lorem, a efficitur ex. Nam vehicula nulla vel erat tincidunt, sed hendrerit ligula porttitor. Fusce sit amet maximus nunc
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Instagram -->
	<section class="instagram p-t-20">
		<div class="sec-title p-b-52 p-l-15 p-r-15">
			<h3 class="m-text5 t-center">
				@ follow us on Instagram
			</h3>
		</div>

		<div class="flex-w rs1-block4">
			<!-- Block4 -->
			<div class="block4 wrap-pic-w">
				<img src="images/gallery-03.jpg" alt="IMG-INSTAGRAM">

				<a href="#" class="block4-overlay sizefull ab-t-l trans-0-4">
					<span class="block4-overlay-heart s-text9 flex-m trans-0-4 p-l-40 p-t-25">
						<i class="icon_heart_alt fs-20 p-r-12" aria-hidden="true"></i>
						<span class="p-t-2">39</span>
					</span>

					<div class="block4-overlay-txt trans-0-4 p-l-40 p-r-25 p-b-30">
						<p class="s-text10 m-b-15 h-size1 of-hidden">
							Nullam scelerisque, lacus sed consequat laoreet, dui enim iaculis leo, eu viverra ex nulla in tellus. Nullam nec ornare tellus, ac fringilla lacus. Ut sit amet enim orci. Nam eget metus elit.
						</p>

						<span class="s-text9">
							Photo by @nancyward
						</span>
					</div>
				</a>
			</div>

			<!-- Block4 -->
			<div class="block4 wrap-pic-w">
				<img src="images/gallery-07.jpg" alt="IMG-INSTAGRAM">

				<a href="#" class="block4-overlay sizefull ab-t-l trans-0-4">
					<span class="block4-overlay-heart s-text9 flex-m trans-0-4 p-l-40 p-t-25">
						<i class="icon_heart_alt fs-20 p-r-12" aria-hidden="true"></i>
						<span class="p-t-2">39</span>
					</span>

					<div class="block4-overlay-txt trans-0-4 p-l-40 p-r-25 p-b-30">
						<p class="s-text10 m-b-15 h-size1 of-hidden">
							Nullam scelerisque, lacus sed consequat laoreet, dui enim iaculis leo, eu viverra ex nulla in tellus. Nullam nec ornare tellus, ac fringilla lacus. Ut sit amet enim orci. Nam eget metus elit.
						</p>

						<span class="s-text9">
							Photo by @nancyward
						</span>
					</div>
				</a>
			</div>

			<!-- Block4 -->
			<div class="block4 wrap-pic-w">
				<img src="images/gallery-09.jpg" alt="IMG-INSTAGRAM">

				<a href="#" class="block4-overlay sizefull ab-t-l trans-0-4">
					<span class="block4-overlay-heart s-text9 flex-m trans-0-4 p-l-40 p-t-25">
						<i class="icon_heart_alt fs-20 p-r-12" aria-hidden="true"></i>
						<span class="p-t-2">39</span>
					</span>

					<div class="block4-overlay-txt trans-0-4 p-l-40 p-r-25 p-b-30">
						<p class="s-text10 m-b-15 h-size1 of-hidden">
							Nullam scelerisque, lacus sed consequat laoreet, dui enim iaculis leo, eu viverra ex nulla in tellus. Nullam nec ornare tellus, ac fringilla lacus. Ut sit amet enim orci. Nam eget metus elit.
						</p>

						<span class="s-text9">
							Photo by @nancyward
						</span>
					</div>
				</a>
			</div>

			<!-- Block4 -->
			<div class="block4 wrap-pic-w">
				<img src="images/gallery-13.jpg" alt="IMG-INSTAGRAM">

				<a href="#" class="block4-overlay sizefull ab-t-l trans-0-4">
					<span class="block4-overlay-heart s-text9 flex-m trans-0-4 p-l-40 p-t-25">
						<i class="icon_heart_alt fs-20 p-r-12" aria-hidden="true"></i>
						<span class="p-t-2">39</span>
					</span>

					<div class="block4-overlay-txt trans-0-4 p-l-40 p-r-25 p-b-30">
						<p class="s-text10 m-b-15 h-size1 of-hidden">
							Nullam scelerisque, lacus sed consequat laoreet, dui enim iaculis leo, eu viverra ex nulla in tellus. Nullam nec ornare tellus, ac fringilla lacus. Ut sit amet enim orci. Nam eget metus elit.
						</p>

						<span class="s-text9">
							Photo by @nancyward
						</span>
					</div>
				</a>
			</div>

			<!-- Block4 -->
			<div class="block4 wrap-pic-w">
				<img src="images/gallery-15.jpg" alt="IMG-INSTAGRAM">

				<a href="#" class="block4-overlay sizefull ab-t-l trans-0-4">
					<span class="block4-overlay-heart s-text9 flex-m trans-0-4 p-l-40 p-t-25">
						<i class="icon_heart_alt fs-20 p-r-12" aria-hidden="true"></i>
						<span class="p-t-2">39</span>
					</span>

					<div class="block4-overlay-txt trans-0-4 p-l-40 p-r-25 p-b-30">
						<p class="s-text10 m-b-15 h-size1 of-hidden">
							Nullam scelerisque, lacus sed consequat laoreet, dui enim iaculis leo, eu viverra ex nulla in tellus. Nullam nec ornare tellus, ac fringilla lacus. Ut sit amet enim orci. Nam eget metus elit.
						</p>

						<span class="s-text9">
							Photo by @nancyward
						</span>
					</div>
				</a>
			</div>
		</div>
	</section>

	<!-- Shipping -->
	<section class="shipping bgwhite p-t-62 p-b-46">
		<div class="flex-w p-l-15 p-r-15">
			<div class="flex-col-c w-size5 p-l-15 p-r-15 p-t-16 p-b-15 respon1">
				<h4 class="m-text12 t-center">
					Free Delivery Worldwide
				</h4>

				<a href="#" class="s-text11 t-center">
					Click here for more info
				</a>
			</div>

			<div class="flex-col-c w-size5 p-l-15 p-r-15 p-t-16 p-b-15 bo2 respon2">
				<h4 class="m-text12 t-center">
					30 Days Return
				</h4>

				<span class="s-text11 t-center">
					Simply return it within 30 days for an exchange.
				</span>
			</div>

			<div class="flex-col-c w-size5 p-l-15 p-r-15 p-t-16 p-b-15 respon1">
				<h4 class="m-text12 t-center">
					Store Opening
				</h4>

				<span class="s-text11 t-center">
					Shop open from Monday to Sunday
				</span>
			</div>
		</div>
	</section>


	<!-- Footer -->
	<?php
	include_once "includes/footer.php";
	?>
	
</div>


	<!-- Back to top -->
	<div class="btn-back-to-top bg0-hov" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="fa fa-angle-double-up" aria-hidden="true"></i>
		</span>
	</div>

	<!-- Container Selection1 -->
	<div id="dropDownSelect1"></div>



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
	</script>
<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/slick/slick.min.js"></script>
	<script type="text/javascript" src="js/slick-custom.js"></script>
<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/countdowntime/countdowntime.js"></script>
<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/lightbox2/js/lightbox.min.js"></script>
<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/sweetalert/sweetalert.min.js"></script>
	<script type="text/javascript">
		$('.block2-btn-addcart').each(function(){
			var nameProduct = $(this).parent().parent().parent().find('.block2-name').html();
			$(this).on('click', function(){
				swal(nameProduct, "is added to cart !", "success");
			});
		});

		$('.block2-btn-addwishlist').each(function(){
			var nameProduct = $(this).parent().parent().parent().find('.block2-name').html();
			$(this).on('click', function(){
				swal(nameProduct, "is added to wishlist !", "success");
			});
		});
	</script>

<!--===============================================================================================-->
	<script src="js/main.js"></script>

</body>
</html>
