<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * OBJETIVO: Criar tabela 'abouts' para armazenar informações sobre a consultoria/Shâmia
     * Separada de 'settings' para melhor organização
     */
    public function up(): void
    {
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();
            
            // Textos
            $table->string('title')->nullable()->comment('Título principal - Ex: Shâmia Mendes Consultoria');
            $table->string('subtitle')->nullable()->comment('Subtítulo - Ex: Consultoria Imobiliária Internacional');
            $table->text('content')->nullable()->comment('Biografia completa / História da empresa');
            
            // Imagens
            $table->string('profile_image')->nullable()->comment('Foto de perfil principal');
            $table->json('gallery')->nullable()->comment('Galeria de fotos (array de caminhos)');
            
            // Estatísticas
            $table->integer('years_experience')->default(0)->comment('Anos de experiência');
            $table->integer('countries_count')->default(0)->comment('Número de países de atuação');
            $table->integer('clients_count')->default(0)->comment('Número de clientes atendidos');
            
            // Status
            $table->boolean('active')->default(true)->comment('Se a seção está ativa no site');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Se precisar reverter, remove a tabela
     */
    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};

