<?php

// use Illuminate\Database\Migrations\Migration;
// use Illuminate\Database\Schema\Blueprint;
// use Illuminate\Support\Facades\Schema;

// class AddCategoryIdToContactsTable extends Migration
// {
//     public function up()
// {
//     Schema::table('contacts', function (Blueprint $table) {
//         $table->unsignedBigInteger('category_id')->nullable()->after('building');
//     });
// }

// public function down()
// {
//     Schema::table('contacts', function (Blueprint $table) {
//         $table->dropColumn('category_id');
//     });
// }

// }

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('last_name');
            $table->string('first_name');
            $table->tinyInteger('gender'); // 1:男性, 2:女性, 3:その他
            $table->string('email');
            $table->string('phone');
            $table->string('address');
            $table->string('building')->nullable();
            $table->unsignedBigInteger('category_id'); // お問い合わせ種類
            $table->text('inquiry_content'); // お問い合わせ内容
            $table->timestamps();

            // 外部キー設定（categories テーブルがある場合）
            $table->foreign('category_id')->references('id')->on('categories');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};

