<!DOCTYPE html>
<!-- Lab Program 5: Merging and Sorting Arrays in PHP -->
<html>
<head>
    <title>Merge and sort two arrays in PHP</title>
</head>
<body>
<?php
    // Creating arrays
    $f_array = array(6, 9, 0, 8, 1, 2);
    $s_array = array(4, 7, 5, 3);

    // Display array elements
    echo "Elements of First Array are : <br> ";
    for ($i = 0; $i < count($f_array); $i++) {
        echo $f_array[$i] . " ";
    }

    echo "<br>Elements ofSecond Array are : <br>";
    for ($i = 0; $i < count($s_array); $i++) {
        echo $s_array[$i] . " ";
    }

    // Merge two array elements
    $merge_array = array_merge($f_array, $s_array);

    echo "<br>Elements of merged array before sorting are :<br>";
    for ($i = 0; $i < count($merge_array); $i++) {
        echo $merge_array[$i] . " ";
    }

    // Sort the elements of the array in descending order
    rsort($merge_array);

    echo "<br>Elements of merged array after sorting are :<br>";
    for ($i = 0; $i < count($merge_array); $i++) {
        echo $merge_array[$i] . " ";
    }
?>
</body>
</html>

