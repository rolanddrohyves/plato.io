<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->json('addresses')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->default('Côte d\'Ivoire');
            $table->string('postal_code')->nullable();
            $table->string('company')->nullable();
            $table->string('tax_id')->nullable();
            $table->enum('client_type', ['individual', 'company', 'reseller', 'vip'])->default('individual');
            $table->decimal('discount_percentage', 5, 2)->default(0);
            $table->decimal('credit_limit', 15, 2)->nullable();
            $table->decimal('current_balance', 15, 2)->default(0);
            $table->integer('loyalty_points')->default(0);
            $table->string('referral_code')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('last_purchase_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('email');
            $table->index('client_type');
            $table->index('loyalty_points');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
