<!-- Manjot Chamdal WD-201 -->
     
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Built-in Functions</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php
$univ = "HOLY ANGEL UNIVERSITY";
$name = "Manjot Chamdal";
$str  = "  Land Cruiser is my Dream car  ";
?>

<h2 class="title">MDTM Hands-On Mod5 - Built-in Functions</h2>

<!-- table no. 1 -->
<h3>Changing the Case of Characters</h3>
<table>
<tr>
    <td>Lowercase</td>
    <td><?= strtolower($univ); ?></td>
</tr>
<tr>
    <td>Uppercase</td>
    <td><?= strtoupper($univ); ?></td>
</tr>
<tr>
    <td>Capitalize</td>
    <td><?= ucwords(strtolower($univ)); ?></td>
</tr>
</table>

<!-- table no. 2 -->
<h3>Counting Characters and Words</h3>
<table>
<tr>
    <td>Number of Characters</td>
    <td><?= strlen($name); ?></td>
</tr>
<tr>
    <td>Number of Words</td>
    <td><?= str_word_count($name); ?></td>
</tr>
</table>

<!-- table no. 3 -->
<h3>Removing and Replacing Characters</h3>
<table>
<tr>
    <td>Remove whitespaces from left</td>
    <td>"<?= ltrim($str); ?>"</td>
</tr>
<tr>
    <td>Remove whitespaces from right</td>
    <td>"<?= rtrim($str); ?>"</td>
</tr>
<tr>
    <td>Remove whitespace from left and right.</td>
    <td>"<?= trim($str); ?>"</td>
</tr>
<tr>
    <td>String replace</td>
    <td><?= str_replace("Dream", "Luxury", $str); ?></td>
</tr>
<tr>
    <td>String ireplace</td>
    <td><?= str_ireplace("land", "Toyota", $str); ?></td>
</tr>
<tr>
    <td>String Repeat</td>
    <td><?= str_repeat("Land Cruiser ", 2); ?></td>
</tr>
</table>

<!-- table no. 4 -->
<h3>Other Built-in Functions</h3>
<table>
<tr>
    <td>round()</td>
    <td><?= round(1234.5678, 2); ?></td>
</tr>
<tr>
    <td>ceil()</td>
    <td><?= ceil(1234.1); ?></td>
</tr>
<tr>
    <td>floor()</td>
    <td><?= floor(1234.9); ?></td>
</tr>
<tr>
    <td>pow()</td>
    <td><?= pow(2, 2); ?></td>
</tr>
<tr>
    <td>sqrt()</td>
    <td><?= sqrt(61); ?></td>
</tr>
<tr>
    <td>number_format()</td>
    <td><?= number_format(1234567.89, 2); ?></td>
</tr>
<tr>
    <td>rand()</td>
    <td><?= rand(1, 100); ?></td>
</tr>
<tr>
    <td>is_numeric()</td>
    <td><?= is_numeric("524") ? "Yes" : "No"; ?></td>
</tr>
<tr>
    <td>min()</td>
    <td><?= min(2, 5, 7); ?></td>
</tr>
</table>

<div class="footer">
<p>Created by: Manjot Chamdal WD-201</p>
<p>Date: January 16, 2026</p>
</div>

</body>
</html>
