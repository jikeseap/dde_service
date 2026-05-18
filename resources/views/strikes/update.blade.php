@extends('layouts.app')


@section('title')
   Απεργίες - Επεξεργασία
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
   

    	
		 	

	<form class="form-horizontal" action="{{action('StrikeController@update',$strike)}}" method="POST" enctype="multipart/form-data">

	{{method_field('PATCH')}}
	{{csrf_field()}}


	<div class="form-group">							
		 <label for="school_year" class="col-md-2 control-label">Σχολικό Έτος:</label>
		 <div class="col-md-10">
			<input id="school_year" type="text" name="school_year" value="{{config('settings.current_school_year')}}" class="form-control" readonly>
		</div>
	</div>	


	<div class="form-group">							
		 <label for="date" class="col-md-2 control-label">Ημερομηνία απεργίας:</label>
		 <div class="col-md-10">
			<input id="date" type="date" name="date" value="{{$strike->date}}" class="form-control" readonly>
		</div>
	</div>	


 	<div class="form-group">							
		 <label for="workers" class="col-md-2 control-label">Δύναμη:</label>
		 <div class="col-md-10">
			<input id="workers" type="number" name="workers" value= "{{$strike->workers}}" min = '1' class="form-control" required>
		</div>
	</div>	


	<div class="form-group">							
		 <label for="offworkers" class="col-md-2 control-label">Σε άδεια:</label>
		 <div class="col-md-10">
			<input id="offworkers" type="number" name="offworkers" value= "{{$strike->offworkers}}" min = '0' class="form-control" required>
		</div>
	</div>	



	<div class="form-group">							
		 <label for="strikers" class="col-md-2 control-label">Απεργούν:</label>
		 <div class="col-md-10">
			<input id="strikers" type="number" name="strikers" value= "{{$strike->strikers}}" min = '0' class="form-control" required>
		</div>
	</div>	



	<div class="form-group">							
		<label for="names" class="col-md-2 control-label">Ονοματεπώνυμα - Απεργούντες:</label>
		
 		<div class="col-md-10">
            <textarea id = "names" name ="names" rows = "10" class="form-control">{{$strike->names}}</textarea>            
        </div>

	</div>

	<hr>
	 <div class="form-group text-center">
		<h4><strong>Επιλογή νέου αρχείου</strong></h4>
		Επιλέξτε ένα νέο αρχείο αν θέλετε να αντικαταστήσετε το παλιό.
       	Διαφορετικά αφήστε το κενό.
	</div>
      
	<div class="form-group">      

         <label for="strike_form_file_name" class="col-md-2 control-label">Αρχείο:</label>  

          <div class="col-md-10">
           	<input type="file" name="strike_form_file_name" class="form-control"><br>                           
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
