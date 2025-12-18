<?php
$name = htmlspecialchars($_POST['name'], ENT_QUOTES);
$product = htmlspecialchars($_POST['product'], ENT_QUOTES);
$quantity = htmlspecialchars($_POST['quantity'], ENT_QUOTES);
echo "氏名：" . $name . "<br />";
echo "ご希望の商品：" . $product . "<br />";
echo "注文数：" . $quantity . "個<br />";
