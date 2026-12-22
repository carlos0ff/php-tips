<?php


require __DIR__."/vendor/autoload.php";
// require __DIR__ . "/source/Config.php";


use CoffeeCode\Paginator\Paginator;
use Source\Models\Post;



$post = new Post();
$page = filter_input(INPUT_GET, "page", FILTER_SANITIZE_STRIPPED);


// $paginator = new Paginator(URL_ROOT, "Página", ["Primeira Página", "Primeira"],["Última Página", "Última"]);
$paginator = new Paginator(URL_ROOT);
$paginator->pager($post->find()->count(), 35, $page, 1);

$posts = $post->find()->limit(4)->offset(1)->fetch(true);

// $posts = $post->find()->limit($paginator->limit())->offset($paginator->offset())->fetch(true);
echo "<link rel='stylesheet' href='styled.css'/>";
echo "<p>Página {$paginator->page()} de {$paginator->pages()}</p>";


if($posts){
    foreach ($posts as $post) {
        echo "<article class='post'><img src='{$post->cover}'/><div><h1>{$post->title}</h1><div>{$post->description}</div></div></article><br>";
    }
}

echo $paginator->render();

