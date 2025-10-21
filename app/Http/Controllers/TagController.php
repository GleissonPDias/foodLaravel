<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Food;
use App\Models\Tag;

class TagController extends Controller
{
    public function index() {
        return view('tag.index', ['allTag' => Tag::all()]);
    }
    public function create() {
        return view('tag.create');
    }
    public function store(Request $request){
        Tag::create($request->all());  //dd mostra os dados na tela: dump and die; nesse caso exibe tudo que vai vir no request
        return redirect('/tag'); 
    }
    public function edit(Tag $tag){
        return view('tag.edit', ['tag' => $tag]);
    }
    public function update(Tag $tag, Request $request){
        $tag->update($request->all());
        return redirect('/tag');
    }
    public function destroy(Tag $tag){
        $tag->delete();
        return redirect('/tag');
    }
    public function show(Tag $tag){
        return view('tag.show', ['tag' => $tag]);
    }
}
