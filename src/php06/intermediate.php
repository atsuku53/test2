<?php

function searchAnimal($animal_name)
{
    require('./animal_lists.php');

    foreach ($animal_lists as $animal) {
    if ($animal['name'] === $animal_name) {
        return $animal;
        }
    }
}

$entered_animal_name = isset($_POST['keyword']) ? htmlspecialchars($_POST['keyword'], ENT_QUOTES) : null;

// if (!$entered_animal_name) {
//   header('Location: ./index.php');
//     exit;
// }

$_animal = searchAnimal($entered_animal_name);

header('Location: ./index.php');

// $_animal = searchAnimal($animal_name);

// header('Location: ./index.php');


// echo('<pre>');
// var_dump(searchAnimal($animal_name));
// echo('</pre>');

?>