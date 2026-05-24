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
        Schema::table('applications', function (Blueprint $table) {
            $table->string('applicant_name')->after('startup_profile_id')->nullable();
            $table->string('github_link')->after('proposal')->nullable();
            $table->string('attachment_path')->after('github_link')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['applicant_name', 'github_link', 'attachment_path']);
        });
    }
};
