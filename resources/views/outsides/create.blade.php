@extends('layouts.app')


@section('title')
   Μεταφορά μαθητών εκτός χωροταξικής  για το σχολικό έτος: {{config('settings.current_school_year')}}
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
							 	
   

	<form class="form-horizontal" action="{{action('OutsideController@store')}}" method="POST" enctype="multipart/form-data">

	{{csrf_field()}}


	<div class="form-group">							
		 <label for="school_year" class="col-md-2 control-label">Τρέχον Σχολικό Έτος:</label>
		 <div class="col-md-10">
			<input id="school_year" type="text" name="school_year" value="{{config('settings.current_school_year')}}" class="form-control" readonly>
		</div>
	</div>	


 	<hr>
 	<div class="form-group text-center">
		<h4><strong> Επιλογή αρχείου με την μεταφορά εκτός χωροταξικής</strong></h4>
		Επιλέξτε το αρχείο.
	</div>

    <div class="form-group">
                              
         <label for="'outside_form_file_name" class="col-md-2 control-label">Αρχείο με την  μεταφορά:</label>  

          <div class="col-md-10">
           	<input type="file" name="outside_form_file_name" class="form-control" required> <br>                           
          </div>
    </div>

	<div class="form-group">							
		<label for="notes" class="col-md-2 control-label">Παρατηρήσεις:</label>
		
 		<div class="col-md-10">
            <textarea id = "notes" name ="notes" rows = "4" class="form-control"></textarea>            
        </div>

	</div>

	
	<div class="form-group pull-right" >	
		 <div class="col-md-12 col-md-offset-0"><hr>
		 	
		 	<button type="submit" class="btn btn-primary">Αποθήκευση</button>
		 	<a href ="{{action('OutsideController@index')}}"  class="btn btn-danger ">Άκυρο</a>
		</div>
	</div>
	
</form>
	
	
@endsection
