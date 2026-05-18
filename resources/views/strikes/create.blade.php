@extends('layouts.app')


@section('title')
   Απεργίες - Υποβολή στοιχείων για το σχολικό έτος: {{config('settings.current_school_year')}}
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
							 	
   
	<form class="form-horizontal" action="{{action('StrikeController@store')}}" method="POST" enctype="multipart/form-data">

	{{csrf_field()}}


	<div class="form-group">							
		 <label for="school_year" class="col-md-2 control-label">Σχολικό Έτος:</label>
		 <div class="col-md-10">
			<input id="school_year" type="text" name="school_year" value="{{config('settings.current_school_year')}}" class="form-control" readonly>
		</div>
	</div>	


	<div class="form-group">							
		 <label for="date" class="col-md-2 control-label">Ημερομηνία:</label>
		 <div class="col-md-10">
			<input id="date" type="date" name="date" value="{{date("Y-m-d")}}" class="form-control" required readonly>
		</div>
	</div>	


 	<div class="form-group">							
		 <label for="workers" class="col-md-2 control-label">Δύναμη:</label>
		 <div class="col-md-10">
			<input id="workers" type="number" name="workers" value="1" min = '1' class="form-control" required>
		</div>
	</div>	


	<div class="form-group">							
		 <label for="offworkers" class="col-md-2 control-label">Σε άδεια:</label>
		 <div class="col-md-10">
			<input id="offworkers" type="number" name="offworkers" value= "0" min = '0' class="form-control" required>
		</div>
	</div>	


	<div class="form-group">							
		 <label for="strikers" class="col-md-2 control-label">Απεργούν:</label>
		 <div class="col-md-10">
			<input id="strikers" type="number" name="strikers" value="0" min = '0' class="form-control" required>
		</div>
	</div>	

	<div class="form-group">							
		<label for="names" class="col-md-2 control-label">Ονοματεπώνυμα απεργών:</label>
		
 		<div class="col-md-10">
            <textarea id = "names" name ="names" rows = "4" class="form-control"></textarea>            
        </div>

	</div>
	
	
	<hr>
 	<div class="form-group text-center">
		<h4><strong> Επιλογή αρχείου</strong></h4>
		Επιλέξτε το αρχείο με τα στοιχεία των εκπαιδευτικών που απεργούν
	</div>

    <div class="form-group">
                              
         <label for="strike_form_file_name" class="col-md-2 control-label">Αρχείο:</label>  

          <div class="col-md-10">
           	<input type="file" name="strike_form_file_name" class="form-control"> <br>                           
          </div>
    </div>
	
	
		
	<div class="form-group pull-right" >	
		 <div class="col-md-12 col-md-offset-0"><hr>
		 	
		 	<button type="submit" class="btn btn-primary">Αποθήκευση</button>
		 	<a href ="{{action('StrikeController@index')}}"  class="btn btn-danger ">Άκυρο</a>
		</div>
	</div>
	
</form>
	
	
@endsection
