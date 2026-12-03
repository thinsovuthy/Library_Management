<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('borrowings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('book_id')->constrained()->cascadeOnDelete();
            $t->foreignId('member_id')->constrained()->cascadeOnDelete();
            $t->date('borrowed_at');
            $t->date('due_at');
            $t->date('returned_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('borrowings'); }
};