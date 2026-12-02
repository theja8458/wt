<?php
// Lab Program 4: String Functions in PHP

// Input string
$string = "PHP is a popular general-purpose scripting language.";

// a) Find the length of the string
$length = strlen($string);
echo "Length of the string: $length \n";
echo "<br/>";

// b) Count the number of words in the string
$wordCount = str_word_count($string);
echo "Number of words in the string: $wordCount\n";
echo "<br/>";

// c) Reverse the string
$reversedString = strrev($string);
echo "Reversed string: $reversedString \n";
echo "<br/>";

// d) Search for a specific string
$searchString = "popular";
if (strpos($string, $searchString) !== false) {
    echo "The string '$searchString' was found in the input string.\n";
    echo "<br/>";
} else {
    echo "The string '$searchString' was not found in the input string.\n";
    echo "<br/>";
}
?>

