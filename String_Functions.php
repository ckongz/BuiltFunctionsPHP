<?php include 'includes/header.php'; ?>

<?php
// Changing the Case of Characters
$university = "HOLY ANGEL UNIVERSITY";

// Counting Characters and Words
$fullName = "Sophia Casey M. Ong";

// Removing and Replacing Characters
$path = "  /images/uploads/photos/  ";

// Other Built-in Functions
$email = "sophia.ong@hau.edu.ph";
$sentence = "The quick orange fox jumps over the food";
$code = "PHP123MySQL456";
$greeting = "Hello World";
$url = "https://www.hau.edu.ph/programs/web-dev";
$description = "Holy Angel University offers top education";
?>

<h2>Changing the Case of Characters</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Example</th>
    </tr>
    <tr>
        <td>Original String</td>
        <td><?= $university ?></td>
    </tr>
    <tr>
        <td>strtolower() - to lowercase</td>
        <td>strtolower("<?= $university ?>") = <?= strtolower($university) ?></td>
    </tr>
    <tr>
        <td>strtoupper() - to uppercase</td>
        <td>strtoupper("<?= $university ?>") = <?= strtoupper($university) ?></td>
    </tr>
    <tr>
        <td>ucwords() - capitalize words</td>
        <td>ucwords("<?= strtolower($university) ?>") = <?= ucwords(strtolower($university)) ?></td>
    </tr>
</table>

<h2>Counting Characters and Words</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Example</th>
    </tr>
    <tr>
        <td>Original String</td>
        <td><?= $fullName ?></td>
    </tr>
    <tr>
        <td>strlen() - count characters</td>
        <td>strlen("<?= $fullName ?>") = <?= strlen($fullName) ?></td>
    </tr>
    <tr>
        <td>str_word_count() - count words</td>
        <td>str_word_count("<?= $fullName ?>") = <?= str_word_count($fullName) ?></td>
    </tr>
</table>

<h2>Removing and Replacing Characters</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Example</th>
    </tr>
    <tr>
        <td>Original String</td>
        <td>"<?= $path ?>"</td>
    </tr>
    <tr>
        <td>ltrim() - remove left</td>
        <td>ltrim("<?= $path ?>") = "<?= ltrim($path) ?>"</td>
    </tr>
    <tr>
        <td>rtrim() - remove right</td>
        <td>rtrim("<?= $path ?>") = "<?= rtrim($path) ?>"</td>
    </tr>
    <tr>
        <td>trim() - remove both</td>
        <td>trim("<?= $path ?>") = "<?= trim($path) ?>"</td>
    </tr>
    <tr>
        <td>str_replace() - replace text</td>
        <td>str_replace('images', 'img', "<?= $path ?>") = <?= str_replace('images', 'img', $path) ?></td>
    </tr>
    <tr>
        <td>str_ireplace() - replace (case-insensitive)</td>
        <td>str_ireplace('IMAGES', 'pictures', "<?= $path ?>") = <?= str_ireplace('IMAGES', 'pictures', $path) ?></td>
    </tr>
    <tr>
        <td>str_repeat() - repeat string</td>
        <td>str_repeat('* ', 5) = <?= str_repeat('* ', 5) ?></td>
    </tr>
</table>

<h2>Other Built-in Functions</h2>
<table>
    <tr>
        <th>Functions</th>
        <th>Example</th>
    </tr>
    <tr>
        <td>strpos() - find position</td>
        <td>strpos("<?= $email ?>", "@") = <?= strpos($email, '@') ?></td>
    </tr>
    <tr>
        <td>strrev() - reverse string</td>
        <td>strrev("<?= $greeting ?>") = <?= strrev($greeting) ?></td>
    </tr>
    <tr>
        <td>substr() - extract substring</td>
        <td>substr("<?= $fullName ?>", 0, 6) = <?= substr($fullName, 0, 6) ?></td>
    </tr>
    <tr>
        <td>str_contains() - check contains</td>
        <td>str_contains("<?= $description ?>", "quality") = <?= str_contains($description, 'quality') ? 'true' : 'false' ?></td>
    </tr>
    <tr>
        <td>str_starts_with() - check starts</td>
        <td>str_starts_with("<?= $url ?>", "https") = <?= str_starts_with($url, 'https') ? 'true' : 'false' ?></td>
    </tr>
    <tr>
        <td>str_ends_with() - check ends</td>
        <td>str_ends_with("<?= $email ?>", ".ph") = <?= str_ends_with($email, '.ph') ? 'true' : 'false' ?></td>
    </tr>
    <tr>
        <td>substr_count() - count occurrences</td>
        <td>substr_count("<?= $sentence ?>", "o") = <?= substr_count($sentence, 'o') ?></td>
    </tr>
    <tr>
        <td>str_shuffle() - shuffle characters</td>
        <td>str_shuffle("<?= $greeting ?>") = <?= str_shuffle($greeting) ?></td>
    </tr>
    <tr>
        <td>number_format() - format number</td>
        <td>number_format(1234567.89, 2) = <?= number_format(1234567.89, 2) ?></td>
    </tr>
    <tr>
        <td>explode() - split string</td>
        <td>explode(" ", "<?= $fullName ?>") = <?= implode(', ', explode(' ', $fullName)) ?></td>
    </tr>
    <tr>
        <td>md5() - hash string</td>
        <td>md5("<?= $greeting ?>") = <?= md5($greeting) ?></td>
    </tr>
    <tr>
        <td>base64_encode() - encode base64</td>
        <td>base64_encode("<?= $greeting ?>") = <?= base64_encode($greeting) ?></td>
    </tr>
</table>

<?php include 'includes/footer.php'; ?>