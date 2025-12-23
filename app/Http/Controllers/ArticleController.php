<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index(){
        return Article::orderBy('created_at', 'desc')->get();
    }

    public function show($id){
        return Article::findOrFail($id);
    }

    public function latest(){
        return Article::where('is_ai_generated', false)
            ->orderBy('created_at', 'desc')
            ->firstOrFail();
    }

    public function store(Request $request){
        $article = Article::create($request->all());
        return response()->json($article, 201);
    }

    public function update(Request $request, $id){
        $article = Article::findOrFail($id);
        $article->update($request->all());
        return response()->json($article);
    }

    public function destroy($id){
        Article::findOrFail($id)->delete();
        return response()->json(['message' => 'Article deleted successfully']);
}
}