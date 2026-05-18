<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKidsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kids', function (Blueprint $table) {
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
        Schema::dropIfExists('kids');
    }
}
