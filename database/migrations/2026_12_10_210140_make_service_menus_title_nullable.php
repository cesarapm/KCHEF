<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_menus', function (Blueprint $table) {
            $table->string('title')->nullable()->change();
            $table->text('description')->nullable()->change();
            $table->foreignId('master_menu_dish_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('service_menus', function (Blueprint $table) {
            $table->string('title')->nullable(false)->change();
            $table->text('description')->nullable(false)->change();
            $table->foreignId('master_menu_dish_id')->nullable(false)->change();
        });
    }
};
