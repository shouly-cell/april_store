<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->text('ingredients')->nullable();
            $t->decimal('price', 8, 2);
            $t->unsignedInteger('stock')->default(0);
            $t->string('image')->nullable();
            $t->string('skin_type')->default('all'); // all, oily, dry, combination, sensitive
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('products'); }
};
