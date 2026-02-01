<?php
echo "<pre>";
print_r($_POST);
echo "</pre>";

include_once("db.php");
	$fullname=$_GET['fullname'];
	$address=$_GET['address'];
	$amount=$_GET['amount'];
	$phone=$_GET['phone'];

	$code=$_POST['code'];
	$transactionid=$_POST['providerReferenceId'];

	if($transactionid!=""){
	/*$finddatetime=$con->query("SELECT current_timestamp as a;");
	$res1=mysqli_fetch_assoc($finddatetime);
	$datetime=$res1['a'];*/
	date_default_timezone_set("Asia/Calcutta");
$datetime = date('Y-m-d H:i:s ', time());
//echo $datetime;

	$insert= $con->query( "INSERT INTO phonepe(fullname,phone,address,amount,payment_date,transaction_id) values('$fullname','$phone','$address','$amount','$datetime','$transactionid') ");
	
	//echo $insert;
	
	if($insert)
		{
			echo '<script>alert("PAYEMENT DONE SUCCESSFULLY !");</script>';
			//echo '<script>window.location.href = "order-confirmation.php";</script>';
			

		//	echo '<script>alert("Thank you, we have recieved your order. Our managers will contact you soon. !");window.location.href = "index.php";</script>';

		}
		else
		{
			echo '<script>alert("SOME ERROR OCCURED !\nFAILED TO PLACE ORDER");</script>';
		}

	}


?>