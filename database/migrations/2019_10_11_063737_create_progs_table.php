<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProgsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('progs', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();         

            $table->string('school_year');         
           
            $table->boolean('received')->default(0);
            $table->timestamp('received_at')->nullable();

            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');           


            $table->string('Deftera_1')->nullable();     
            $table->string('Deftera_2')->nullable();   
            $table->string('Deftera_3')->nullable();   
            $table->string('Deftera_4')->nullable();   
            $table->string('Deftera_5')->nullable();   
            $table->string('Deftera_6')->nullable();   



            $table->string('Triti_1')->nullable();     
            $table->string('Triti_2')->nullable();   
            $table->string('Triti_3')->nullable();   
            $table->string('Triti_4')->nullable();   
            $table->string('Triti_5')->nullable();   
            $table->string('Triti_6')->nullable();  


            $table->string('Tetarti_1')->nullable();     
            $table->string('Tetarti_2')->nullable();   
            $table->string('Tetarti_3')->nullable();   
            $table->string('Tetarti_4')->nullable();   
            $table->string('Tetarti_5')->nullable();   
            $table->string('Tetarti_6')->nullable();  


            $table->string('Pempti_1')->nullable();     
            $table->string('Pempti_2')->nullable();   
            $table->string('Pempti_3')->nullable();   
            $table->string('Pempti_4')->nullable();   
            $table->string('Pempti_5')->nullable();   
            $table->string('Pempti_6')->nullable();  


            $table->string('Paraskevi_1')->nullable();     
            $table->string('Paraskevi_2')->nullable();   
            $table->string('Paraskevi_3')->nullable();   
            $table->string('Paraskevi_4')->nullable();   
            $table->string('Paraskevi_5')->nullable();   
            $table->string('Paraskevi_6')->nullable();          


           
            $table->string('department');         
            $table->unique(['department','user_id']);
           

            $table->text('notes')->nullable();  


            ////////////////////////////////////////////////////////////////




        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('progs');
    }
}
