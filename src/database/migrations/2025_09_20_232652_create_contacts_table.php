<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('first_name');
            $table->string('last_name');
            $table->tinyInteger('gender'); // 1=男性, 2=女性, 3=その他
            $table->string('email')->unique();
            // $table->string('tel')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('building')->nullable();
            // $table->text('detail');
            $table->text('inquiry_content');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
