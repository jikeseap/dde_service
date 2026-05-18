<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNepsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('neps', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();         

            $table->string('school_year');    
        
            $table->unsignedInteger('code'); 
            $table->unsignedInteger('organicity'); 
            $table->unsignedInteger('students');
            $table->unsignedInteger('full_day_students');  
            $table->unsignedInteger('full_day_departments'); 
      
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
        Schema::dropIfExists('neps');
    }
}
