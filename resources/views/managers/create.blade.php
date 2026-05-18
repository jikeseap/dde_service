@extends('layouts.app')


@section('title')
   Άδειες στελεχών
@endsection


@section('content')


	@if(count($errors))
        <div class="alert alert-danger">
            <strong>Λάθος: </strong> Υπάρχει κάποιο πρόβλημα με τα στοιχεία που θέλετε να καταχωρήσετε.
            <br/>
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif   
							 	
   
	<form class="form-horizontal" action="{{action('ManagerController@store')}}" method="POST" enctype="multipart/form-data">

	{{csrf_field()}}


	<div class="form-group">							
		 <label for="school_year" class="col-md-2 control-label">Σχολικό Έτος:</label>
		 <div class="col-md-10">
			<input id="school_year" type="text" name="school_year" value="{{config('settings.current_school_year')}}" class="form-control" readonly>
		</div>
	</div>	


	<div class="form-group">							
		 <label for="first_name" class="col-md-2 control-label">Όνομα:</label>
		 <div class="col-md-10">
			<input id="first_name" type="text" name="first_name" value="" class="form-control" required>
		</div>
	</div>	


	<div class="form-group">							
		 <label for="last_name" class="col-md-2 control-label">Επώνυμο:</label>
		 <div class="col-md-10">
			<input id="last_name" type="text" name="last_name" value="" class="form-control" required>
		</div>
	</div>	


	<div class="form-group">							
		<label for="notes" class="col-md-2 control-label">Παρατηρήσεις:</label>
		
 		<div class="col-md-10">
            <textarea id = "notes" name ="notes" rows = "4" class="form-control"></textarea>            
        </div>

	</div>


 	<hr>
 	<div class="form-group text-center">
		<h4><strong> Επιλογή αρχείου</strong></h4>
		Επιλέξτε το αρχείο.
	</div>

    <div class="form-group">
                              
         <label for="manager_form_file_name" class="col-md-2 control-label">Αρχείο:</label>  

          <div class="col-md-10">
           	<input type="file" name="manager_form_file_name" class="form-control" required> <br>                           
          </div>
    </div>

	

	
	<div class="form-group pull-right" >	
		 <div class="col-md-12 col-md-offset-0"><hr>
		 	
		 	<button type="submit" class="btn btn-primary">Αποθήκευση</button>
		 	<a href ="{{action('ManagerController@index')}}"  class="btn btn-danger ">Άκυρο</a>
		</div>
	</div>
	
</form>
	
	
@endsection
