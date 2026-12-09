<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('teaching_interests', 'status')) {
            Schema::table('teaching_interests', function (Blueprint $table) {
                $table->string('status')->default('pending')->index();
            });
        }

        if (! Schema::hasColumn('teaching_interests', 'type')) {
            Schema::table('teaching_interests', function (Blueprint $table) {
                $table->string('type')->nullable();
            });
        }

        if (! Schema::hasColumn('teaching_interests', 'review_notes')) {
            Schema::table('teaching_interests', function (Blueprint $table) {
                $table->text('review_notes')->nullable();
            });
        }

    }

    public function down(): void
    {
        Schema::table('teaching_interests', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'type', 'review_notes']);
        });
    }
};
