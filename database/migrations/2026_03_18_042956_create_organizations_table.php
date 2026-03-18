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
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();

            $table->string('tenant_id')->nullable()->unique();

            $table->string('organization_name');
            $table->string('address')->nullable();

            $table->string('requested_domain')->nullable();
            $table->string('domain')->nullable()->unique();

            $table->string('tenant_admin_name');
            $table->string('tenant_admin_email');

            $table->string('plan')->default('free'); // free, standard, pro

            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();

            $table->string('status')->default('pending'); // pending, approved, rejected, suspended
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();

            $table->json('branding')->nullable(); // theme colors, logo, etc.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
