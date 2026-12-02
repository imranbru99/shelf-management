<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0026_party', function (Blueprint $table) {
            $table->id();
            $table->string('shopper_name');
            $table->string('loyalty_code');
            $table->unsignedInteger('visit_count')->default(0);
            $table->string('preferred_aisle');
            $table->text('shopper_note')->nullable();
            $table->string('contact_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0026_party');
    }
};
