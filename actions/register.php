<?php
require_once "../classes/User.php";

// Create an object
$user = new User;

#フォームから送られてきたデータの中身を確認するためのデバッグ用コード
// print_r($_POST);

# Call the method
#フォームで入力されたユーザー情報をデータベースに“新規登録するため”の処理
// ** $_POST **は、フォームから送信されたデータをまとめて受け取る配列
$user->store($_POST); //$_POST holds all the data from the form in views/register.php
?>