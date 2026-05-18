@extends('layouts.app')


@section('title')
    Δηλώσεις Γονέων Ενισχυτικής Διδασκαλίας - Επεξεργασία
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
   

     <div class ="well">

			 <div class="col-md-10">
			 	Όνομα αρχείου με δηλώσεις γονέων που έχετε υποβάλλει: <strong>{{$dilosi->dilosi_form_file_name}}</strong>
			 </div>
			 <br>
	 </div>						
		 	

	<form class="form-horizontal" action="{{action('DilosiController@update',$dilosi)}}" method="POST" enctype="multipart/form-data">

	{{method_field('PATCH')}}
	{{csrf_field()}}


	<div class="form-group">							
		 <label for="school_year" class="col-md-2 control-label">Σχολικό Έτος:</label>
		 <div class="col-md-10">
			<input id="school_year" type="text" name="school_year" value="{{$dilosi->school_year}}" class="form-control" readonly>
		</div>
	</div>	


	 <hr>
	 <div class="form-group text-center">
		<h4><strong>Επιλογή νέου αρχείου</strong></h4>
		Επιλέξτε ένα νέο αρχείο με τις δηλώσεις των γονέων αν θέλετε να σντικαταστήσετε το παλιό.
       	Διαφορετικά αφήστε το κενό.
	</div>
      

	 <div class="form-group">      

         <label for="'dilosi_form_file_name" class="col-md-2 control-label">Αρχείο με τις δηλώσεις των γονέων:</label>  

          <div class="col-md-10">
           	<input type="file" name="dilosi_form_file_name" class="form-control"><br>                           
          </div>
    </div>

	<div class="form-group">							
		<label for="notes" class="col-md-2 control-label">Παρατηρήσεις:</label>
		
 		<div class="col-md-10">
            <textarea id = "notes" name ="notes" rows = "4" class="form-control">{{$dilosi->notes}}</textarea>            
        </div>

	</div>

	
	<div class="form-group pull-right" >	
		 <div class="col-md-12 col-md-offset-0"><hr>
		 	
		 	<button type="submit" class="btn btn-primary">Αποθήκευση</button>
		 	<a href ="{{action('DilosiController@index')}}"  class="btn btn-danger ">Άκυρο</a>

		</div>
	</div>
	
</form>

	
@endsection
