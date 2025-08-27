<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->foreignId('category_id')->constrained('training_categories')->onDelete('cascade');
            $table->string('certificate_type');
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('training_courses');
    }
};