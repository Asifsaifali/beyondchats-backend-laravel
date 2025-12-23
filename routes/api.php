<?php

use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\Route;
use App\Models\Article;
use App\Http\Controllers\ArticleController;

Route::get('/blog-posts', function () {

    $response = Http::get("https://beyondchats.com/blogs/");
    $html = $response->body();

    $crawler = new Crawler($html);
    $blogs = [];

    $crawler->filter("a")->each(function ($node) use (&$blogs) {

        $title = trim($node->text());
        $link  = $node->attr("href");

        if (
            !$link ||
            str_starts_with($link, '#') ||
            !str_contains($link, '/blogs/') ||
            strlen($title) < 10
        ) {
            return;
        }

        if (str_starts_with($link, '/')) {
            $link = 'https://beyondchats.com' . $link;
        }

        $blogs[] = [
            "title" => $title,
            "link"  => $link
        ];
    });

    return response()->json($blogs);
});


Route::post('/admin/articles/scrape', function(){

    $response = Http::get("https://beyondchats.com/blogs/");
    $html = $response->body();

    $articleCrawler = new Crawler($html);
    $blogLinks =[];

    $articleCrawler->filter("a")->each(function ($node) use (&$blogLinks){
        $title = trim($node->text());
        $link = $node->attr('href');

        if(!$link || str_starts_with($link, '#') || !str_contains($link, '/blogs/') || str_contains($link, '/tag/') || strlen($title)<10){
            return;
        }
        if(str_starts_with($link, '/')){
            $link = 'https://beyondchats.com' . $link;
        }
        $blogLinks[] = $link;
    });

    $blogLinks = array_values(array_unique($blogLinks));
    $blogLinks = array_slice($blogLinks, -5);

    foreach($blogLinks as $blogUrl){
        if(Article::where('source_url',$blogUrl)->exists()){
            continue;
        }

        $articleHtml = Http::get($blogUrl)->body();
        $articleCrawler = new Crawler($articleHtml);
        $title = $articleCrawler->filter('h1')->first()->text();

        $content = '';
        $articleCrawler->filter('p')->each(function($node) use (&$content){
            $text = trim($node->text());
            if(strlen($text)>50){
                $content .= $text . "\n\n";
            }
        });

        Article::create([
            'title'=>$title,
            'content'=>$content,
            'source_url'=>$blogUrl,
            'is_ai_generated'=>false,
        ]);
    }
    return response()->json([
        'message'=> 'BeyondChats article scraped and stored Successfully'
    ]);

});

Route::get('articles',[ArticleController::class,'index']);
Route::get('articles/latest',[ArticleController::class, 'latest']);
Route::get('articles/{id}',[ArticleController::class,'show']);

Route::post('articles',[ArticleController::class,'store']);
Route::put('articles/{id}',[ArticleController::class,'update']);
Route::delete('articles/{id}',[ArticleController::class,'destroy']);