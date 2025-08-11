<?php

use Winter\Storm\Database\Schema\Blueprint;
use Winter\Storm\Database\Updates\Migration;
use Winter\Storm\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('alpesone_campanhas_campaigns', function (Blueprint $table) {
            $table->increments('id');

            // Campos principais
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('meta_description')->nullable();

            // Ativação da campanha
            $table->boolean('is_active')->default(true);

            // Estrutura das seções
            $table->json('section_1')->nullable(); // banner, título, subtítulo
            $table->json('section_2')->nullable(); // título, subtítulo, galeria
            $table->json('section_3')->nullable(); // destaques
            $table->json('footer')->nullable();    // rodapé

            // Datas
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('alpesone_campanhas_campaigns');
    }
};
