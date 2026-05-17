<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void { Schema::create('api_gateway_routes', function (Blueprint $table): void { $table->id(); $table->string('name')->nullable(); $table->json('metadata')->nullable(); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('api_gateway_routes'); }
};
