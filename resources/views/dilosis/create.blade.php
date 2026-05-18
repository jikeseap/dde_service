@extends('layouts.app')


@section('title')
    Δηλώσεις Γονέων για την Ενισχυτική Διδασκαλία - Υποβολή στοιχείων για το σχολικό έτος: {{config('settings.current_school_year')}}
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
							 	
   

	<form class="form-horizontal" action="{{action('DilosiController@store')}}" method="POST" enctype="multipart/form-data">

	{{csrf_field()}}


	<div class="form-group">							
		 <label for="school_year" class="col-md-2 control-label">Σχολικό Έτος:</label>
		 <div class="col-md-10">
			<input id="school_year" type="text" name="school_year" value="{{config('settings.current_school_year')}}" class="form-control" readonly>
		</div>
	</div>	


 	<hr>
 	<div class="form-group text-center">
		<h4><strong> Επιλογή αρχείου με τις Δηλώσεις των γονέων για την Ενισχυτική Διδασκαλία</strong></h4>
		Επιλέξτε το αρχείο.
	</div>


	 <div class="form-group">
                              
         <label for="'dilosi_form_file_name" class="col-md-2 control-label">Αρχείο δηλώσεων Γονέων:</label>  

          <div class="col-md-10">
           	<input type="file" name="dilosi_form_file_name" class="form-control" required> <br>                           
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
		 	
		 	<button type="submit" class="btn btn-primary ">Αποθήκευση</button>
		 	<a href ="{{action('DilosiController@index')}}"  class="btn btn-danger ">Άκυρο</a>
	

		</div>
	</div>
	

</form>
	
	
@endsection
