<?php
// If Else
$age = 20;
if ($age >= 18) {
 echo "Eligible to vote<br>";
} else {
 echo "Not eligible to vote<br>";
}
// For Loop
echo "<br>For Loop:<br>";
for ($i = 1; $i <= 5; $i++) {
 echo $i . "<br>";
}
// While Loop
echo "<br>While Loop:<br>";
$j = 1;
while ($j <= 5) {
 echo $j . "<br>";
 $j++;
}
// Array
echo "<br>Array:<br>";
$fruits = array("Apple", "Mango", "Banana");
foreach ($fruits as $fruit) {
 echo $fruit . "<br>";
}
// Function
echo "<br>Function:<br>";
function add($a, $b) {
 return $a + $b;
}
echo "Sum = " . add(10, 20);
?>
