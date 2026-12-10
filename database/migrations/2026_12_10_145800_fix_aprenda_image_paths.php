<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('aprenda_sobres')
            ->where('titulo', 'De Onde Vem e Para Onde Vai o Dinheiro da Sua Cidade?')
            ->where('imagem', 'capa.png')
            ->update(['imagem' => 'photo-1554224155-8d04cb21cd6c.avif']);

        DB::table('aprenda_sobres')
            ->where('titulo', 'Mulheres e Representatividade na Política Local: Por Que Isso Importa?')
            ->where('imagem', 'capa.png')
            ->update(['imagem' => 'photo-1573496359142-b8d87734a5a2.avif']);
    }

    public function down(): void
    {
        DB::table('aprenda_sobres')
            ->where('titulo', 'De Onde Vem e Para Onde Vai o Dinheiro da Sua Cidade?')
            ->where('imagem', 'photo-1554224155-8d04cb21cd6c.avif')
            ->update(['imagem' => 'capa.png']);

        DB::table('aprenda_sobres')
            ->where('titulo', 'Mulheres e Representatividade na Política Local: Por Que Isso Importa?')
            ->where('imagem', 'photo-1573496359142-b8d87734a5a2.avif')
            ->update(['imagem' => 'capa.png']);
    }
};
