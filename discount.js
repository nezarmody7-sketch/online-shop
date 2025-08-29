
//document.querySelector('#apply-discount').addEventListener('click', function() {
//    var discountCode = document.querySelector('#discount-code').value;
//
//    $.ajax({
//        url: 'functions/apply_discount.php',
//        method: 'POST',
//        data: { discount_code: discountCode },
//        success: function(response) {
//            try {
//                var jsonResponse = JSON.parse(response);
//                if (jsonResponse.success) {
//                    alert('Discount applied: $' + jsonResponse.discount_value);
//
//                    // تحديث السعر الإجمالي
//                    var totalElement = document.querySelector('#total');
//                    var currentTotal = parseFloat(totalElement.textContent.replace('$', '').trim());
//                    var newTotal = currentTotal - jsonResponse.discount_value;
//
//                    // تحديث الإجمالي في الصفحة
//                    totalElement.textContent = '$' + newTotal.toFixed(2);
//                    location.reload();
//                } else {
//                    alert(jsonResponse.message);
//                }
//            } catch (error) {
//                console.error('Error parsing response:', error);
//                alert('An error occurred while applying the discount.');
//            }
//        },
//        error: function() {
//            alert('Error sending request to apply discount.');
//        }
//    });
//});

document.querySelector('#apply-discount').addEventListener('click', function() {
    var discountCode = document.querySelector('#discount-code').value;

    $.ajax({
        url: 'functions/apply_discount.php',
        method: 'POST',
        data: { discount_code: discountCode },
        success: function(response) {
            try {
                var jsonResponse = JSON.parse(response);
                if (jsonResponse.success) {
                    alert('Discount applied: $' + jsonResponse.discount_value);
                    location.reload(); // إعادة تحميل الصفحة لتحديث الإجمالي
                } else {
                    alert(jsonResponse.message);
                }
            } catch (error) {
                console.error('Error parsing response:', error);
                alert('An error occurred while applying the discount.');
            }
        },
        error: function() {
            alert('Error sending request to apply discount.');
        }
    });
});

