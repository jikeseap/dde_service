<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFullsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fulls', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();         

            $table->string('school_year');         
           
            $table->boolean('received')->default(0);
            $table->timestamp('received_at')->nullable();

            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');           


            $table->string('Cource_Deftera_1')->nullable();     
            $table->string('Cource_Deftera_2')->nullable();         
            $table->string('Cource_Triti_1')->nullable();     
            $table->string('Cource_Triti_2')->nullable();             
            $table->string('Cource_Tetarti_1')->nullable();     
            $table->string('Cource_Tetarti_2')->nullable();          
            $table->string('Cource_Pempti_1')->nullable();     
            $table->string('Cource_Pempti_2')->nullable();            
            $table->string('Cource_Paraskevi_1')->nullable();     
            $table->string('Cource_Paraskevi_2')->nullable();   


            $table->string('Teacher_Deftera_1')->nullable();     
            $table->string('Teacher_Deftera_2')->nullable();         
            $table->string('Teacher_Triti_1')->nullable();     
            $table->string('Teacher_Triti_2')->nullable();             
            $table->string('Teacher_Tetarti_1')->nullable();     
            $table->string('Teacher_Tetarti_2')->nullable();          
            $table->string('Teacher_Pempti_1')->nullable();     
            $table->string('Teacher_Pempti_2')->nullable();            
            $table->string('Teacher_Paraskevi_1')->nullable();     
            $table->string('Teacher_Paraskevi_2')->nullable();         

           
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
        Schema::dropIfExists('fulls');
    }
}
