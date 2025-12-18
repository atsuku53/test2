<?php
function text($score1, $score2, $score3)
{
  $value = $score1 + $score2 + $score3;
  $pass = "合計点は" . $value . "点なので合格です。";
  $fail = "合計点は" . $value . "点なので不合格です。";
  if ($value > 210) {
    return $pass;
  } else {
    return $fail;
  }
}

$result = text(10, 200, 0);
echo $result;