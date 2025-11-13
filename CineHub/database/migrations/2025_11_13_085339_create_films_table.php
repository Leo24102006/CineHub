<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id()->unique();
            $table->string('titre');
            $table->date('date_sortie');
            $table->string('synopsis');
            $table->integer('duree');
            $table->float('note');
            $table->timestamps();

        });
    }
    // Dans un FormRequest
    public function rules()
    {
        return [
            'note' => 'required|numeric|min:0|max:5',
        ];
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
