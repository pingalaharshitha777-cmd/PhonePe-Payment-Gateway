<?php
session_start();
use Dwivedianuj9118\PhonePePaymentGateway\PhonePe;

require __DIR__ . '/vendor/autoload.php';
echo '<pre>';
print_r($_POST);

if(isset($_POST['submit']))
{
	$fullname=$_POST['name'];
	$total_amt=$_POST['amount'];
	$address=$_POST['address'];
	$phone=$_POST['phone'];

	


function changeit($str) {
$newstr="";
  foreach(str_split($str) as $i){
  	if($i==" ") 
    $newstr.="+";
    else
    $newstr.=$i;
  }
  return $newstr;
}

$fullname=changeit($fullname);
$address=changeit($address);

$config = new PhonePe('PGTESTPAYUAT86','96434309-7796-489d-8924-ab56988a6076',1);//merchantId,SaltKey,SaltIndex after onboarding PhonePe Payment gateway you will got this.
$merchantTransactionId='MUID' . substr(uniqid(), -6);// Uqique Randoe transcation Id
$merchantOrderId='Order'.mt_rand(1000,99999);// orderId
$amount=$total_amt*100;// Amount in Paisa or amount*100
$redirectUrl="https://harshithapingala.in/DETAILS-PHONE%20PAY/phonepe/success.php?fullname=$fullname&address=$address&amount=$total_amt&phone=$phone";// Redirect Url after Payment success or fail
$mode="UAT"; // MODE or PAYMENT UAT(test) or PRODUCTION(production)
$callbackUrl="https://harshithapingala.in/DETAILS-PHONE%20PAY/phonepe/success.php?fullname=$fullname&address=$address&amount=$total_amt&phone=$phone";//Callback Url after Payment success or fail get response
$mobileNumber="9163939427";//Mobile No
$data=$config->PaymentCall("$merchantTransactionId","$merchantOrderId","$amount","$redirectUrl","$callbackUrl","$mobileNumber","$mode");// call function to get response form phonepe like url,msg,status
header('Location:'. $data['url']);//use when you directly want to redirect to phonepe gateway
//echo $data['url']; // here you get url after initiated PhonePe gateway

//print_r($data);

}