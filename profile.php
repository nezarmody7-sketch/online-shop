<?php  


	include_once "includes/header.php";





?>
<?php
	if (session_status() == PHP_SESSION_NONE) {
		session_start();
	}
	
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
		} else {
			echo "لم يتم العثور على بيانات المستخدم.";
			exit();
		}

?>




<!DOCTYPE html>
<html lang="en">
<head>
<title>Profile Form</title>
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
	<link rel="stylesheet" type="text/css" href="vendor/slick/slick.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
<!--===============================================================================================-->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

</head>
<body>
<div class="container mt-5">
        <h2 class="text-center">Profile Information</h2>
        <form action="functions/upload_image.php" method="POST" enctype="multipart/form-data">
            <div class="form-row">
                <!-- Profile Picture -->
                <div style="margin-left: 40%;" class="form-group col-md-10 d-flex align-items-center">
                    <div class="upload-btn-wrapper d-flex align-items-center">
                        <!-- The button will contain the image icon -->
                        <?php
                            //$image_number = $user['image_number'];  // رقم الصورة من قاعدة البيانات
                            $image_path = $user['images']; // احصل على مسار الصورة من عمود images
                            // التحقق من وجود الصورة باستخدام file_exists
                            if (!empty($image_path) && file_exists($image_path)) {
                                echo '<img src="' . $image_path . '"  class="header-icon1 js-show-header-dropdown" alt="ICON" style="width: 250px; height: 250px; object-fit: cover; border-radius: 40%; box-shadow:none; cursor: pointer;" onclick="document.getElementById(\'profilePicture\').click();">';
                            } else { 
                                echo '<img src="images/icons/icon-header-01.png" alt="ICON" style="width: 200px; height: 200px; object-fit: cover; border-radius: 50%; box-shadow:none; cursor: pointer;" onclick="document.getElementById(\'profilePicture\').click();">';
                            }
                        ?>
                        <!-- Input to upload image (hidden by default) -->
                        <input type="file" class="form-control-file" id="profilePicture"  name="user_image" accept="image/*" style="display:none;" onchange="displayImage(this)" required>
                            <input type="hidden" name="upload_image" >
                    </div>
                    <div class="form-group col-md-2 ml-3">
                        <button type="submit" class="flex-c-m size5 bg1 bo-rad-20 hov1 s-text1 trans-0-4" style="font-size: 10px; padding: 5px 10px;">Save Image</button>
                    </div>
                </div>
            </div>
        </form>    
        <form action="admin/functions/updet_user.php" method="POST" >
        <input type="hidden" name="id" value="<?=$user['id'] ?>">
            <!-- First Name -->
            <div class="form-group col-md-7">
                <label for="firstName">Name</label>
                <input type="text" class="form-control" id="firstName" name="username" value="<?= $user['username'] ?>"  required>
            </div>

            <!-- Email -->
            <div class="form-group col-md-7">
                <label for="email">Email </label>
                <input type="email" class="form-control" id="firstName" name="Email" value="<?= $user['Email'] ?>" required>
            </div>

            <!-- Phone Number -->
            <div class="form-group col-md-7">
                <label for=" address"> Address</label>
                <input type=" address" class="form-control" id=" firstName" name="address" value="<?= $user['address'] ?>" required>
            </div>

            <div style="margin-top: 20px;margin-bottom:50px" class="form-group col-md-7">
                <button type="submit" class="flex-c-m size1 bg1 bo-rad-20 hov1 s-text1 trans-0-4">Save Profile</button>
            </div>
        </form>
    </div>

<?php
	include_once "includes/footer.php";
	?>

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
    <script>
        // Function to show the image after it is selected
        function displayImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        
        reader.onload = function (e) {
            // تحديث الصورة التي تظهر في الأيقونة
            var imgElement = document.querySelector('.header-icon1 img');
            if (imgElement) {
                imgElement.src = e.target.result; // تعيين المصدر الجديد للصورة
            }
        }
        
        reader.readAsDataURL(input.files[0]); // قراءة الصورة واستخدامها مباشرة
    }
}

    </script>

<!--===============================================================================================-->
	<script src="js/main.js"></script>

</body>
</html>
