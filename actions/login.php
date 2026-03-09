<?php
include "../classes/User.php";

$user = new User;

// ここで正しく $_POST を渡しているか確認してください
$user->login($_POST); 
?>