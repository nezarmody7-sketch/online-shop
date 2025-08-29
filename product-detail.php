<?php

	//include_once "admin/functions/connect.php";
//
	//session_start();
//
	//if(isset($_GET['id'])){
	//	$id = $_GET['id'];
	//	$select = "SELECT * FROM products WHERE id = $id";
	//}else{
	//	$select = "SELECT * FROM products";
	//}		
	//	$query = $conn -> query($select);
	//	$product = $query -> fetch_assoc();
	//include_once "includes/header.php";


	include_once "admin/functions/connect.php";

	// تفعيل عرض الأخطاء
	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);

	// بدء الجلسة
	session_start();

	// التحقق من وجود المتغير id في الرابط
	if (isset($_GET['id']) && is_numeric($_GET['id'])) {
		$id = intval($_GET['id']);
		$select = "SELECT * FROM products WHERE id = ?";
		$stmt = $conn->prepare($select);
		$stmt->bind_param("i", $id);
		$stmt->execute();
		$result = $stmt->get_result();

		if ($result->num_rows > 0) {
			$product = $result->fetch_assoc();
		} else {
			die("Product not found.");
		}
		$stmt->close();
	} else {
		die("Invalid or missing product ID.");
	}

	// تضمين رأس الصفحة
	include_once "includes/header.php";






?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>
	




	<!-- breadcrumb -->
	<div class="bread-crumb bgwhite flex-w p-l-52 p-r-15 p-t-30 p-l-15-sm">
		<a href="index.php" class="s-text16">
			Home
			<i class="fa fa-angle-right m-l-8 m-r-9" aria-hidden="true"></i>
		</a>

		<a href="" class="s-text16">
		<?= $product['name'] ?>
			<i class="fa fa-angle-right m-l-8 m-r-9" aria-hidden="true"></i>
		</a>

		<span class="s-text17">
			Boxy T-Shirt with Roll Sleeve Detail
		</span>
	</div>

	<!-- Product Detail -->
	<div class="container bgwhite p-t-35 p-b-80">
		<div class="flex-w flex-sb">
			<div class="w-size13 p-t-30 respon5">
				<div class="wrap-slick3 flex-sb flex-w">
					<div class="wrap-slick3-dots"></div>

					<div class="slick3">
						<div class="item-slick3" data-thumb="admin/images/<?= $product['img'] ?>">
							<div class="wrap-pic-w">
								<img src="admin/images/<?= $product['img'] ?>" alt="IMG-PRODUCT">
							</div>
						</div>

						<div class="item-slick3" data-thumb="admin/images/<?= $product['img'] ?>">
							<div class="wrap-pic-w">
								<img src="admin/images/<?= $product['img'] ?>" alt="IMG-PRODUCT">
							</div>
						</div>

						<div class="item-slick3" data-thumb="admin/images/<?= $product['img'] ?>">
							<div class="wrap-pic-w">
								<img src="admin/images/<?= $product['img'] ?>" alt="IMG-PRODUCT">
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="w-size14 p-t-30 respon5">
				<h4 class="product-detail-name m-text16 p-b-13">
				<?= $product['name'] ?>
				</h4>

				<span class="m-text17">
					$ <?= $product['price'] ?>
				</span>

				<p class="s-text8 p-t-10">
					Nulla eget sem vitae eros pharetra viverra. Nam vitae luctus ligula. Mauris consequat ornare feugiat.
				</p>

				<!--  -->
			<div class="p-t-33 p-b-60">
					<div class="flex-r-m flex-w p-t-10">
						<div class="w-size16 flex-m flex-w">
							<div style="margin-left: 90px;" class="btn-addcart-product-detail size9 trans-0-4 m-t-10 m-b-10">
								<!-- Button -->
								<a href="functions/insrt_cat.php?id=<?=$product['id']?>" class="flex-c-m sizefull bg1 bo-rad-23 hov1 s-text1 trans-0-4">
									Add to Cart
								</a>
							</div>
						</div>
					</div>
			</div>

				<div class="p-b-45">
					<span class="s-text8 m-r-35">SKU: MUG-01</span>
					<span class="s-text8">Categories: Mug, Design</span>
				</div>

				<!--  -->
				<div class="wrap-dropdown-content bo6 p-t-15 p-b-14 active-dropdown-content">
					<h5 class="js-toggle-dropdown-content flex-sb-m cs-pointer m-text19 color0-hov trans-0-4">
						Description
						<i class="down-mark fs-12 color1 fa fa-minus dis-none" aria-hidden="true"></i>
						<i class="up-mark fs-12 color1 fa fa-plus" aria-hidden="true"></i>
					</h5>

					<div class="dropdown-content dis-none p-t-15 p-b-23">
						<p class="s-text8">
						<?= $product['description'] ?>
						</p>
					</div>
				</div>

				<div class="wrap-dropdown-content bo7 p-t-15 p-b-14">
					<h5 class="js-toggle-dropdown-content flex-sb-m cs-pointer m-text19 color0-hov trans-0-4">
						Additional information
						<i class="down-mark fs-12 color1 fa fa-minus dis-none" aria-hidden="true"></i>
						<i class="up-mark fs-12 color1 fa fa-plus" aria-hidden="true"></i>
					</h5>

					<div class="dropdown-content dis-none p-t-15 p-b-23">
						<p class="s-text8">
							Fusce ornare mi vel risus porttitor dignissim. Nunc eget risus at ipsum blandit ornare vel sed velit. Proin gravida arcu nisl, a dignissim mauris placerat
						</p>
					</div>
				</div>

				<div class="wrap-dropdown-content bo7 p-t-15 p-b-14">
				    <?php
						// استعلام لجلب التعليقات من قاعدة البيانات
						//$select_comments = "SELECT * FROM comments WHERE product_id = ? ORDER BY created_at DESC";
						$select_comments = "SELECT name, comment, user_image, created_at FROM comments WHERE product_id = ? ORDER BY created_at DESC";
						$stmt_comments = $conn->prepare($select_comments);
						$stmt_comments->bind_param("i", $id);
						$stmt_comments->execute();
						$comments_result = $stmt_comments->get_result();

						// حساب عدد التعليقات
						$comments_count = $comments_result->num_rows;

						// عرض عدد التعليقات في العنوان
						echo '<h5 class="js-toggle-dropdown-content flex-sb-m cs-pointer m-text19 color0-hov trans-0-4">';
						echo "Reviews ($comments_count)";  // عرض عدد التعليقات
						echo '<i class="down-mark fs-12 color1 fa fa-minus dis-none" aria-hidden="true"></i>';
						echo '<i class="up-mark fs-12 color1 fa fa-plus" aria-hidden="true"></i>';
						echo '</h5>';

						// عرض التعليقات إذا كانت موجودة
						if ($comments_count > 0) {
							echo '<div class="dropdown-content dis-none p-t-15 p-b-23">';
							while ($comment = $comments_result->fetch_assoc()) {
								$user_image = !empty($comment['user_image']) ? htmlspecialchars($comment['user_image']) : "image/default.png";

								?>
								<div class="comment" style="margin-bottom: 15px;">
									<img src="<?= $user_image ?>" alt="User Image" style="width:50px;height:50px;border-radius:50%;object-fit:cover;">
									<h5 style="margin: 5px 0;"><?= htmlspecialchars($comment['name']) ?></h5>
									<p><?= htmlspecialchars($comment['comment']) ?></p>
									<small style="color: #555;"><?= htmlspecialchars($comment['created_at']) ?></small>
								</div>
								<?php
							}
							echo '</div>';
						} else {
							echo "<p>No comments yet. Be the first to comment!</p>";
						}

						$stmt_comments->close();
                    ?>
				</div>
			</div>
		</div>
	</div>
	<div style="margin-left: 10%;" class="col-md-8 col-lg-9 p-b-80">
		<div class="p-r-50 p-r-0-lg">
			<?php
				// تمكين عرض الأخطاء في الصفحة
				error_reporting(E_ALL); // عرض جميع الأخطاء
				ini_set('display_errors', 1); // تفعيل عرض الأخطاء

				// التحقق من وجود الرسائل عبر الـ Query Parameters
				$message = "";
				if (isset($_GET['success']) && $_GET['success'] == 'true') {
					$message = "تم إرسال التعليق بنجاح!";
				} elseif (isset($_GET['error'])) {
					switch ($_GET['error']) {
						case 'invalid_email':
							$message = "البريد الإلكتروني غير صالح!";
							break;
						case 'email_not_found':
							$message = "البريد الإلكتروني غير موجود في قاعدة البيانات!";
							break;
						case 'empty_fields':
							$message = "الرجاء إدخال الاسم والتعليق!";
							break;
						case 'query_error':
							$message = "حدث خطأ في الاستعلام!";
							break;
						case 'db_error':
							$message = "حدث خطأ في قاعدة البيانات!";
							break;
					}
				}
			?>
			<!-- عرض الرسالة (إذا كانت موجودة) -->
			<?php if (!empty($message)): ?>
				<p><?php echo $message; ?></p>
			<?php endif; ?>
			<form class="leave-comment p-b-40" method="POST" action="functions/insert-comment.php?id=<?php echo $_GET['id']; ?>">
				<h4 class="m-text25 p-b-14">
					Leave a Comment
				</h4>

				<p class="s-text8 p-b-40">
					Your email address will not be published. Required fields are marked *
				</p>
				<input type="hidden" name="product_id" value="<?php echo $_GET['id']; ?>">
				<textarea class="dis-block s-text7 size18 bo12 p-l-18 p-r-18 p-t-13 m-b-20" name="comment" placeholder="Comment..." required></textarea>
				<div style="display: flex; justify-content: space-between; gap: 10px; width: 100%; max-width: 900px;margin-left: 6%;">
					<div class="bo12 of-hidden size19 m-b-20 " style="flex: 1;">
						<input class="sizefull s-text7 p-l-18 p-r-18" type="text" name="name" placeholder="Name *" style="width: 100%; font-size: 18px; padding: 20px;" required>
					</div>

					<div class="bo12 of-hidden size19 m-b-20" style="flex: 1;">
						<input class="sizefull s-text7 p-l-18 p-r-18" type="text" name="email" placeholder="Email *" style="width: 100%; font-size: 18px; padding: 20px;" required>
					</div>

					<div class="bo12 of-hidden size19 m-b-30" style="flex: 1;">
						<input class="sizefull s-text7 p-l-18 p-r-18" type="text" name="website" placeholder="Website" style="width: 100%; font-size: 18px; padding: 20px;" required>
					</div>
				</div>	

				<div style="margin-top: 20px;margin-left: 18%;" class="w-size20">
					<!-- Button -->
					<button type="submit" class="flex-c-m size6 bg1 bo-rad-20 hov1 s-text1 trans-0-4">
						Post Comment
					</button>
				</div>
			</form>
		</div>
	</div>


	<!-- Relate Product -->
	<section class="relateproduct bgwhite p-t-45 p-b-138">
		<div class="container">
			<div class="sec-title p-b-60">
				<h3 class="m-text5 t-center">
					Related Products
				</h3>
			</div>

			<!-- Slide2 -->
			<div class="wrap-slick2">
				<div class="slick2">
					<?php
					// الاستعلام لجلب جميع المنتجات
					$select_related = "SELECT * FROM products";
					$query_related = $conn->query($select_related);

					// عرض كل المنتجات
					while ($product_related = $query_related->fetch_assoc()) {
					?>
					<div class="item-slick2 p-l-15 p-r-15">
						<!-- Block2 -->
						<div class="block2 mp">
							<div class="block2-img wrap-pic-w of-hidden pos-relative block2-labelnew">
								<img src="admin/images/<?= $product_related['img'] ?>" alt="IMG-PRODUCT">

								<div class="block2-overlay trans-0-4">
									<a href="#" class="block2-btn-addwishlist hov-pointer trans-0-4">
										<i class="icon-wishlist icon_heart_alt" aria-hidden="true"></i>
										<i class="icon-wishlist icon_heart dis-none" aria-hidden="true"></i>
									</a>

									<div class="block2-btn-addcart w-size1 trans-0-4">
										<!-- Button -->
										<a href="functions/insrt_cat.php?id=<?=$product_related['id']?>" class="flex-c-m size1 bg4 bo-rad-23 hov1 s-text1 trans-0-4">
											Add to Cart
										</a>
									</div>
								</div>
							</div>

							<div class="block2-txt p-t-20">
								<a href="javascript:void(0);" onclick="redirectToProduct(<?= $product_related['id'] ?>)" class="block2-name dis-block s-text3 p-b-5">
									<?= $product_related['name'] ?>
								</a>

								<span class="block2-price m-text6 p-r-5">
									$<?= $product_related['price'] ?>
								</span>

								<span style="margin-left: 80px;" class="block2-price m-text6 p-r-5">
									Stock : <?= $product_related['stock'] ?>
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
	<script type="text/javascript" src="vendor/slick/slick.min.js"></script>
	<script type="text/javascript" src="js/slick-custom.js"></script>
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

		$('.btn-addcart-product-detail').each(function(){
			var nameProduct = $('.product-detail-name').html();
			$(this).on('click', function(){
				swal(nameProduct, "is added to wishlist !", "success");
			});
		});
	</script>

<!--===============================================================================================-->
	<script src="js/main.js"></script>
	<script type="text/javascript">
	document.addEventListener("DOMContentLoaded", function() {
		// تعريف الدالة redirectToProduct
		window.redirectToProduct = function(id) {
			// إعادة التوجيه إلى صفحة المنتج مع تمرير id
			window.location.href = "product-detail.php?id=" + id;
		};
	});
</script>
</body>
</html>
