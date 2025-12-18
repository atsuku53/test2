<?php
function formula1($top, $bottom, $height)
{
  $Area1 = ($top + $bottom) * $height / 2;
  return $Area1;
}

$result = formula1(10, 20, 5);
echo $result;