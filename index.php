<?php
 
require_once 'consts.php'; //es para llamar a otro archivo y traer su contenido
require_once 'functions.php'; 
require_once 'classes/NextMovie.php';
//tambien esta include e include_once, usar el require recomendacion

$next_movie = NextMovie::fetch_and_create_movie(API_URL);
$next_movie_data = $next_movie->get_data();
?>

<?php render_template('head', ["title" => $next_movie_data["title"]]); ?>
<?php render_template('main', array_merge(
    $next_movie_data,
    ["until_message" => $next_movie->get_until_message()]
)) ?>
<?php render_template('styles') ; ?>