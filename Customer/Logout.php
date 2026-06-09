<?php
// সেশন যদি অলরেডি স্টার্ট করা না থাকে, তবে স্টার্ট করবে
if (!isset($_SESSION)) {
  session_start();
}

// Dreamweaver-এর ডিফল্ট সেশন ভেরিয়েবলগুলো মুছে ফেলা হচ্ছে
$_SESSION['MM_Username'] = NULL;
$_SESSION['MM_UserGroup'] = NULL;
unset($_SESSION['MM_Username']);
unset($_SESSION['MM_UserGroup']);

// আপনার নিজের তৈরি কাস্টমার সেশন ভেরিয়েবলগুলোও মুছে ফেলা হচ্ছে (নিরাপত্তার জন্য)
$_SESSION['ID'] = NULL;
$_SESSION['Name'] = NULL;
unset($_SESSION['ID']);
unset($_SESSION['Name']);

// সেশনটি পুরোপুরি ধ্বংস (Destroy) করা হচ্ছে
session_destroy();

// লগআউট হওয়ার পর কোন পেজে যাবে
$logoutGoTo = "../index.php";

if ($logoutGoTo != "") {
  header("Location: $logoutGoTo");
  exit;
}
?>