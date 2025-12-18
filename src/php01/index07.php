<?php
$list = [
  [
  "name" => "Taro",
  "age" => 25,
  "gender" => "men",
  ],
  [
  "name" => "Hanako",
  "age" => 22,
  "gender" => "women"
  ]
];
foreach ($list as $person) {
  echo $person["name"] . "(" . $person["age"] . "歳" . $person["gender"] . ")";
  echo '<br>';
}