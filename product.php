<?php  

	include_once "includes/header.php";





?>

<script>

</script>

	<!-- Title Page -->
	<section class="bg-title-page p-t-50 p-b-40 flex-col-c-m" style="background-image: url(images/heading-pages-02.jpg);">
		<h2 class="l-text2 t-center">
			Women
		</h2>
		<p class="m-text13 t-center">
			New Arrivals Women Collection 2025
		</p>
	</section>


	<!-- Content page -->
	<section class="bgwhite p-t-55 p-b-65">
		<div class="container">
			<div class="row">
				<div class="col-sm-6 col-md-4 col-lg-3 p-b-50">
					<div class="leftbar p-r-20 p-r-0-sm">
						<!--  -->
						<h4 class="m-text14 p-b-7">
							Categories
						</h4>

						<ul class="p-b-54">
							<li class="p-t-4">
								<a href="product.php" class="s-text13 active1">
									All
								</a>
							</li>
							<?php 
								include_once "admin/functions/connect.php";
								$selectCat = " SELECT * FROM categories";
								$queryCat = $conn -> query($selectCat);
								foreach($queryCat as $cat){
							?>
							<li class="p-t-4">
								<a href="?cat_id=<?= $cat['id'] ?>" class="s-text13">
									<?= $cat['name'] ?>
								</a>
							</li>
							<?php } ?>			
						</ul>
						
					</div>
				</div>
				<div class="col-sm-6 col-md-8 col-lg-9 p-b-50">
					<!--  -->
					<form method="GET" action="">
						<div class="flex-sb-m flex-w p-b-35">
							<div style="width: 100%;" class="flex-w">
								<div style="width: 45%;" class="rs2-select2 bo4 of-hidden w-size12 m-t-5 m-b-5 m-r-10">
									<select class="selection-2" name="sorting" onchange="this.form.submit()">
										<option>Price</option>
										<option value="0-50" <?= isset($_GET['sorting']) && $_GET['sorting'] == '0-50' ? 'selected' : '' ?>>$0.00 - $50.00</option>
										<option value="50-100" <?= isset($_GET['sorting']) && $_GET['sorting'] == '50-100' ? 'selected' : '' ?>>$50.00 - $100.00</option>
										<option value="100-150" <?= isset($_GET['sorting']) && $_GET['sorting'] == '100-150' ? 'selected' : '' ?>>$100.00 - $150.00</option>
										<option value="150-200" <?= isset($_GET['sorting']) && $_GET['sorting'] == '150-200' ? 'selected' : '' ?>>$150.00 - $200.00</option>
										<option value="200+" <?= isset($_GET['sorting']) && $_GET['sorting'] == '200+' ? 'selected' : '' ?>>$200.00+</option>
									</select>
								</div>
							</div>
						</div>
					</form>				
					<!-- Product -->
					 
					<div class="row">
						<?php

							include_once "admin/functions/connect.php";
								// تحديد استعلام المنتجات مع فلتر السعر
								$select = "SELECT * FROM products WHERE 1=1"; // استخدام 1=1 لتجنب أخطاء عند إضافة الشروط

								// شرط الفئة
								if (isset($_GET['cat_id'])) {
									$cat_id = $_GET['cat_id'];
									$select .= " AND cat_id = $cat_id";
								}
		
								// شرط السعر
								if (isset($_GET['sorting'])) {
									$sorting = $_GET['sorting'];
									switch ($sorting) {
										case '0-50':
											$select .= " AND price BETWEEN 0 AND 50";
											break;
										case '50-100':
											$select .= " AND price BETWEEN 50 AND 100";
											break;
										case '100-150':
											$select .= " AND price BETWEEN 100 AND 150";
											break;
										case '150-200':
											$select .= " AND price BETWEEN 150 AND 200";
											break;
										case '200+':
											$select .= " AND price > 200";
											break;
									}
								}
		
							$query = $conn -> query($select);
							foreach($query as $product){
						?>
						<div class="col-sm-12 col-md-6 col-lg-4 p-b-50">
							<!-- Block2 -->
							<div class="block2">
								<div class="block2-img wrap-pic-w of-hidden pos-relative block2-labelnew">
									<img src="admin/images/<?= $product['img'] ?>" alt="IMG-PRODUCT">

									<div class="block2-overlay trans-0-4">
										<a href="#" class="block2-btn-addwishlist hov-pointer trans-0-4">
											<i class="icon-wishlist icon_heart_alt" aria-hidden="true"></i>
											<i class="icon-wishlist icon_heart dis-none" aria-hidden="true"></i>
										</a>

										<div class="block2-btn-addcart w-size1 trans-0-4">
											<!-- Button -->
											<a href="functions/insrt_cat.php?id=<?=$product['id']?>" class="flex-c-m size1 bg4 bo-rad-23 hov1 s-text1 trans-0-4">
												Add to Cart
											</a>
										</div>
									</div>
								</div>

								<div class="block2-txt p-t-20">
									<a href="product-detail.php?id=<?= $product['id'] ?>" class="block2-name dis-block l-text4 p-b-5">
									<?= $product['name'] ?>
									</a>

									<span class="block2-price m-text6 p-r-5">
										$ <?= $product['price'] ?>
									</span>
									<span style="margin-left: 80px;" class="block2-price l-text6 p-r-5">
										Stock : <?= $product['stock'] ?>
									</span>

								</div>
							</div>
						</div>
						<?php } ?>			
					</div>

					<!-- Pagination -->
					<div class="pagination flex-m flex-w p-t-26">
						<a href="#" class="item-pagination flex-c-m trans-0-4 active-pagination">1</a>
						<a href="#" class="item-pagination flex-c-m trans-0-4">2</a>
					</div>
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
	<script type="text/javascript" src="vendor/daterangepicker/moment.min.js"></script>
	<script type="text/javascript" src="vendor/daterangepicker/daterangepicker.js"></script>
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
	</script>

<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/noui/nouislider.min.js"></script>
	<script type="text/javascript">
		/*[ No ui ]
	    ===========================================================*/
		var filterBar = document.getElementById('filter-bar');

		noUiSlider.create(filterBar, {
			start: [ 50, 200 ],
			connect: true,
			range: {
				'min': 50,
				'max': 200
			}
		});

		var skipValues = [
		document.getElementById('value-lower'),
		document.getElementById('value-upper')
		];

		filterBar.noUiSlider.on('update', function( values, handle ) {
			skipValues[handle].innerHTML = Math.round(values[handle]) ;
		});

	</script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>

</body>
</html>
