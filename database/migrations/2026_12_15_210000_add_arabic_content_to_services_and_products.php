<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('title_ar')->nullable()->after('title');
            $table->text('summary_ar')->nullable()->after('summary');
            $table->longText('content_ar')->nullable()->after('content');
            $table->string('seo_title_ar')->nullable()->after('seo_title');
            $table->text('seo_description_ar')->nullable()->after('seo_description');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('name_ar')->nullable()->after('name');
            $table->string('eyebrow_ar')->nullable()->after('eyebrow');
            $table->text('summary_ar')->nullable()->after('summary');
            $table->longText('description_ar')->nullable()->after('description');
            $table->json('features_ar')->nullable()->after('features');
            $table->string('seo_title_ar')->nullable()->after('seo_title');
            $table->text('seo_description_ar')->nullable()->after('seo_description');
        });
    }

    public function down(): void
    {
        Schema::table('services', fn (Blueprint $table) => $table->dropColumn([
            'title_ar', 'summary_ar', 'content_ar', 'seo_title_ar', 'seo_description_ar',
        ]));

        Schema::table('products', fn (Blueprint $table) => $table->dropColumn([
            'name_ar', 'eyebrow_ar', 'summary_ar', 'description_ar', 'features_ar',
            'seo_title_ar', 'seo_description_ar',
        ]));
    }
};
