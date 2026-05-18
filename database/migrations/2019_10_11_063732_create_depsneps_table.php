<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDepsnepsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('depsneps', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();         

            $table->string('school_year');            
            
            $table->unsignedInteger('full_day_departments'); 
            $table->unsignedInteger('sum_hours'); 
            $table->unsignedInteger('teacher_hours'); 
            $table->unsignedInteger('speciality_hours'); 
            $table->unsignedInteger('it_hours'); 
            $table->unsignedInteger('english_hours'); 
            $table->unsignedInteger('athletic_hours'); 
            $table->unsignedInteger('visual_hours'); 
            $table->unsignedInteger('theater_hours'); 
            $table->unsignedInteger('music_hours'); 
            $table->unsignedInteger('activity_hours');       
            $table->text('notes')->nullable();
            
            $table->boolean('received')->default(0);
            $table->timestamp('received_at')->nullable();

            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');           

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('depsneps');
    }
}
