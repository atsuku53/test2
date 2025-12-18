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

// $_animal = searchAnimal($animal_name);

// header('Location: ./index.php');


// echo('<pre>');
// var_dump(searchAnimal($animal_name));
// echo('</pre>');
