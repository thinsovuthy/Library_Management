<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('books', function (Blueprint $t) {
            $t->id();
            $t->string('isbn')->unique();
            $t->string('title');
            $t->string('author');
            $t->string('category');
            $t->unsignedSmallInteger('year');
            $t->unsignedInteger('copies')->default(0);
            $t->string('shelf')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('books'); }
};