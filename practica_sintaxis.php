<?php
$name = "Francisco"; //declarar variables
$is_Dev = true;
$age = 78;

define('LOGO_URL', 'https://cdn.freebiesupply.com/logos/large/2x/php-1-logo-svg-vector.svg');
const NOMBRE = 'Lucho'; //Definir una constante

// Asi puedo ver los tipos de datos
/*is_string($name);
is_bool($is_Dev);
is_int($age);*/

/* Declarar un if mas facil
<?php if ($isOld) : ?>
<h2>Eres viejo, lo siento</h2>
<?php elseif($is_Dev): ?>
<h2>No eres viejo, pero eres dev. Estas mal amigo.</h2>
<?php else : ?>
<h2>Eres joven</h2>
<?php endif; ?>
*/

// esto funciona como un switch basicamente
$output = "Hola $name, tenes $age años";
$outputAge = match(true) {
    $age < 2 => "Eres un bebé $name",
    $age < 10 => "Eres un niño $name",
    $age < 18 => "Eres un adolescente $name",
    $age === 18 => "Eres mayor de edad $name",
    $age < 40 => "Eres un adulto joven $name",
    $age < 60 => "Eres un adulto viejo $name",
    default => "Hueles más a madera que a fruta $name",
};

//arays
$bestLanguages = ["PHP","JavaScript","Python"];
$bestLanguages[] = "Java";
$bestLanguages[] = "TypeScript";
?>

<ul><?php foreach ($bestLanguages as $key => $language) : ?> 
    <li><?=  $key . " " . $language ?> </li>
    <?php endforeach; ?> 
</ul>

<h2><?= $outputAge ?></h2>

<img src="<?= LOGO_URL ?>" alt="PHP Logo" width="200">
<h1>
    <?= $output ?>
</h1>

<style>
    :root {
        color-scheme: light dark;
    }

    body {

        display: grid;
        place-content: center;
    }
</style>