<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * OBJETIVO: Remover os campos 'about_profile_image' e 'about_gallery' 
     * da tabela 'settings' porque vamos criar uma tabela separada 'abouts'
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['about_profile_image', 'about_gallery']);
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Se precisar reverter, adiciona os campos de volta
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('about_profile_image')->nullable()->after('logo');
            $table->json('about_gallery')->nullable()->after('about_profile_image');
        });
    }
};

