<?php
$nums = array(44, 2, 58, 7, 22);

sort($nums);
echo "Ascending order: ";
for ($i = 0; $i < count($nums); $i++) {
    echo $nums[$i] . " ";
}

rsort($nums);
echo "<br>Descending order: ";
for ($i = 0; $i < count($nums); $i++) {
    echo $nums[$i] . " ";
}
?>
