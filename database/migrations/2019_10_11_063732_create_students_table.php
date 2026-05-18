<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();         

            $table->string('school_year');    

            $table->unsignedInteger('mbA_A');     
            $table->unsignedInteger('mbP_A');   
            $table->unsignedInteger('mbE_A');
            $table->unsignedInteger('mbSum_A'); 
            $table->unsignedInteger('mgA_A');     
            $table->unsignedInteger('mgP_A');   
            $table->unsignedInteger('mgE_A');
            $table->unsignedInteger('mgSum_A'); 
            $table->unsignedInteger('mSum_A'); 
            
            $table->unsignedInteger('abA_A');     
            $table->unsignedInteger('abP_A');   
            $table->unsignedInteger('abE_A');
            $table->unsignedInteger('abSum_A'); 
            $table->unsignedInteger('agA_A');     
            $table->unsignedInteger('agP_A');   
            $table->unsignedInteger('agE_A');
            $table->unsignedInteger('agSum_A'); 
            $table->unsignedInteger('aSum_A'); 



            $table->unsignedInteger('mbA_B');     
            $table->unsignedInteger('mbP_B');   
            $table->unsignedInteger('mbE_B');
            $table->unsignedInteger('mbSum_B'); 
            $table->unsignedInteger('mgA_B');     
            $table->unsignedInteger('mgP_B');   
            $table->unsignedInteger('mgE_B');
            $table->unsignedInteger('mgSum_B'); 
            $table->unsignedInteger('mSum_B'); 
            
            $table->unsignedInteger('abA_B');     
            $table->unsignedInteger('abP_B');   
            $table->unsignedInteger('abE_B');
            $table->unsignedInteger('abSum_B'); 
            $table->unsignedInteger('agA_B');     
            $table->unsignedInteger('agP_B');   
            $table->unsignedInteger('agE_B');
            $table->unsignedInteger('agSum_B'); 
            $table->unsignedInteger('aSum_B'); 


            $table->unsignedInteger('mbA_C');     
            $table->unsignedInteger('mbP_C');   
            $table->unsignedInteger('mbE_C');
            $table->unsignedInteger('mbSum_C'); 
            $table->unsignedInteger('mgA_C');     
            $table->unsignedInteger('mgP_C');   
            $table->unsignedInteger('mgE_C');
            $table->unsignedInteger('mgSum_C'); 
            $table->unsignedInteger('mSum_C'); 
            
            $table->unsignedInteger('abA_C');     
            $table->unsignedInteger('abP_C');   
            $table->unsignedInteger('abE_C');
            $table->unsignedInteger('abSum_C'); 
            $table->unsignedInteger('agA_C');     
            $table->unsignedInteger('agP_C');   
            $table->unsignedInteger('agE_C');
            $table->unsignedInteger('agSum_C'); 
            $table->unsignedInteger('aSum_C'); 



            $table->unsignedInteger('mbA_D');     
            $table->unsignedInteger('mbP_D');   
            $table->unsignedInteger('mbE_D');
            $table->unsignedInteger('mbSum_D'); 
            $table->unsignedInteger('mgA_D');     
            $table->unsignedInteger('mgP_D');   
            $table->unsignedInteger('mgE_D');
            $table->unsignedInteger('mgSum_D'); 
            $table->unsignedInteger('mSum_D'); 
            
            $table->unsignedInteger('abA_D');     
            $table->unsignedInteger('abP_D');   
            $table->unsignedInteger('abE_D');
            $table->unsignedInteger('abSum_D'); 
            $table->unsignedInteger('agA_D');     
            $table->unsignedInteger('agP_D');   
            $table->unsignedInteger('agE_D');
            $table->unsignedInteger('agSum_D'); 
            $table->unsignedInteger('aSum_D'); 


            $table->unsignedInteger('mbA_E');     
            $table->unsignedInteger('mbP_E');   
            $table->unsignedInteger('mbE_E');
            $table->unsignedInteger('mbSum_E'); 
            $table->unsignedInteger('mgA_E');     
            $table->unsignedInteger('mgP_E');   
            $table->unsignedInteger('mgE_E');
            $table->unsignedInteger('mgSum_E'); 
            $table->unsignedInteger('mSum_E'); 
            
            $table->unsignedInteger('abA_E');     
            $table->unsignedInteger('abP_E');   
            $table->unsignedInteger('abE_E');
            $table->unsignedInteger('abSum_E'); 
            $table->unsignedInteger('agA_E');     
            $table->unsignedInteger('agP_E');   
            $table->unsignedInteger('agE_E');
            $table->unsignedInteger('agSum_E'); 
            $table->unsignedInteger('aSum_E'); 


            $table->unsignedInteger('mbA_ST');     
            $table->unsignedInteger('mbP_ST');   
            $table->unsignedInteger('mbE_ST');
            $table->unsignedInteger('mbSum_ST'); 
            $table->unsignedInteger('mgA_ST');     
            $table->unsignedInteger('mgP_ST');   
            $table->unsignedInteger('mgE_ST');
            $table->unsignedInteger('mgSum_ST'); 
            $table->unsignedInteger('mSum_ST'); 
            
            $table->unsignedInteger('abA_ST');     
            $table->unsignedInteger('abP_ST');   
            $table->unsignedInteger('abE_ST');
            $table->unsignedInteger('abSum_ST'); 
            $table->unsignedInteger('agA_ST');     
            $table->unsignedInteger('agP_ST');   
            $table->unsignedInteger('agE_ST');
            $table->unsignedInteger('agSum_ST'); 
            $table->unsignedInteger('aSum_ST'); 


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
        Schema::dropIfExists('students');
    }
}
