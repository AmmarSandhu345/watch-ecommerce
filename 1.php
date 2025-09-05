<?php
$answer= '0';
$firstvalue = 1;
$secondvalue= 2;
$operation='*';

switch ($operation){
    case '+':
   $answer= $firstvalue + $secondvalue;
   
    break;

    case '-':
    $answer= $firstvalue - $secondvalue;
   
    break;

    case '/':
    $answer= $firstvalue / $secondvalue;
   
    break;

    case '*':
    $answer= $firstvalue * $secondvalue;
   
    break;
}

echo $answer;

?>