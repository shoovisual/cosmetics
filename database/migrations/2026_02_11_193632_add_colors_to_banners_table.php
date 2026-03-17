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
        Schema::table('banners', function (Blueprint $table) {
            $table->string('title_color')->default('#1F2937')->after('title');
            $table->string('subtitle_color')->default('#4B5563')->after('subtitle');
            $table->string('button_bg_color')->default('#9333EA')->after('button_text');
            $table->string('button_text_color')->default('#FFFFFF')->after('button_bg_color');
            $table->string('bg_type')->default('gradient')->after('image_path'); // gradient, solid, image
            $table->string('bg_color_solid')->nullable()->after('bg_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn(['title_color', 'subtitle_color', 'button_bg_color', 'button_text_color', 'bg_type', 'bg_color_solid']);
        });
    }
};
