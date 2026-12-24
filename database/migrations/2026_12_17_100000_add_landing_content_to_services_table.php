<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->text('problem')->nullable()->after('summary');
            $table->text('problem_ar')->nullable()->after('problem');
            $table->text('solution')->nullable()->after('problem_ar');
            $table->text('solution_ar')->nullable()->after('solution');
            $table->text('example')->nullable()->after('solution_ar');
            $table->text('example_ar')->nullable()->after('example');
            $table->string('audience')->nullable()->after('example_ar');
            $table->string('audience_ar')->nullable()->after('audience');
        });
    }

    public function down(): void
    {
        Schema::table('services', fn (Blueprint $table) => $table->dropColumn([
            'problem', 'problem_ar', 'solution', 'solution_ar',
            'example', 'example_ar', 'audience', 'audience_ar',
        ]));
    }
};
