<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateWalksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('walks', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
         

            $table->string('school_year');
            $table->date('date');
			$table->string('time');
			$table->string('location');			
            $table->text('teachers');
			$table->text('notes');
			
			$table->boolean('a1');
			$table->boolean('a2');	
			
			$table->boolean('b1');
			$table->boolean('b2');	
           
			$table->boolean('c1');
			$table->boolean('c2');	
			
			$table->boolean('d1');
			$table->boolean('d2');	
			
			
			$table->boolean('e1');
			$table->boolean('e2');	
			
			$table->boolean('f1');
			$table->boolean('f2');	
			
			$table->boolean('nip');
			$table->boolean('pronip');	
				
		   
		   
		   
		   
            $table->boolean('received')->default(0);
            $table->timestamp('received_at')->nullable();

            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->unique(['user_id','date']);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('walks');
    }
}
