<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aprenda_sobre;
use Illuminate\Http\Request;

class AprendaApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $aprendaPost = Aprenda_sobre::all();
    return response()->json($aprendaPost);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort_unless(
            $request->user()?->perfil === 'admin',
            403,
            'Apenas administradores podem criar conteúdos.',
        );

        $dados = $request->validate([
            'autor' => 'required|string|max:100',
            'titulo' => 'required|string|min:10|max:255',
            'resumo' => 'required|string',
            'conteudo' => 'required|string',
            'tipo' => 'required|string|max:45',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:2048',
            'videos' => $request->hasFile('videos')
                ? 'nullable|file|mimes:mp4,mov,avi,wmv,mkv|max:20480'
                : 'nullable|url',
        ]);

        $aprendaPost = new Aprenda_sobre();
        $aprendaPost->autor = $dados['autor'];
        $aprendaPost->titulo = $dados['titulo'];
        $aprendaPost->resumo = $dados['resumo'];
        $aprendaPost->conteudo = $dados['conteudo'];
        $aprendaPost->tipo = $dados['tipo'];
        $aprendaPost->usuario_id = $request->user()->id;
        $aprendaPost->imagem = $request->hasFile('imagem')
            ? $request->file('imagem')->store('aprendaPost', 'public')
            : null;
        $aprendaPost->videos = $request->hasFile('videos')
            ? $request->file('videos')->store('aprendaPost', 'public')
            : ($dados['videos'] ?? null);
        $aprendaPost->save();

        return response()->json($aprendaPost, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        abort_unless(
            $request->user()?->perfil === 'admin',
            403,
            'Apenas administradores podem editar conteúdos.',
        );

        $dados = $request->validate([
            'autor' => 'required|string|max:100',
            'titulo' => 'required|string|min:10|max:255',
            'resumo' => 'required|string',
            'conteudo' => 'required|string',
            'tipo' => 'required|string|max:45',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:2048',
            'videos' => $request->hasFile('videos')
                ? 'nullable|file|mimes:mp4,mov,avi,wmv,mkv|max:20480'
                : 'nullable|url',
        ]);

        $aprendaPost = Aprenda_sobre::findOrFail($id);
        $aprendaPost->autor = $dados['autor'];
        $aprendaPost->titulo = $dados['titulo'];
        $aprendaPost->resumo = $dados['resumo'];
        $aprendaPost->conteudo = $dados['conteudo'];
        $aprendaPost->tipo = $dados['tipo'];
        if ($request->hasFile('imagem')) {
            $aprendaPost->imagem = $request->file('imagem')->store(
                'aprendaPost',
                'public',
            );
        }
        $aprendaPost->videos = $request->hasFile('videos')
            ? $request->file('videos')->store('aprendaPost', 'public')
            : ($dados['videos'] ?? null);
        $aprendaPost->save();

        return response()->json($aprendaPost);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
