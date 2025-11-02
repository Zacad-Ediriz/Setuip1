<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('district_id')->index(); // Foreign key
            $table->string('name');
            $table->string('school_type')->nullable();
            $table->year('year_established')->nullable();
            $table->string('medium_of_instruction')->nullable();
            $table->string('address')->nullable();
    
            // Geo fields
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->integer('altitude')->nullable();
    
            // Facilities
            $table->boolean('has_electricity')->default(false);
            $table->boolean('has_water')->default(false);
            $table->boolean('has_toilets')->default(false);
    
            // Tracking users
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
    
            $table->timestamps();
    
            // Optional: add foreign keys
            
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
