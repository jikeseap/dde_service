@extends('layouts.app')


@section('title')
    Κενά για αποσπάσεις εκπαιδευτικών - Επεξεργασία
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
			 	Όνομα αρχείου με τα κενά για τις αποσπάσεις των εκπαιδευτικών που έχετε υποβάλλει: <strong>{{$apospasi->apospasi_form_file_name}}</strong>
			 </div>
			 <br>
	 </div>						
		 	

	<form class="form-horizontal" action="{{action('ApospasiController@update',$apospasi)}}" method="POST" enctype="multipart/form-data">

	{{method_field('PATCH')}}
	{{csrf_field()}}


	<div class="form-group">							
		 <label for="school_year" class="col-md-2 control-label">Σχολικό Έτος:</label>
		 <div class="col-md-10">
			<input id="school_year" type="text" name="school_year" value="{{$apospasi->school_year}}" class="form-control" readonly>
		</div>
	</div>	


	 <hr>
	 <div class="form-group text-center">
		<h4><strong>Επιλογή νέου αρχείου</strong></h4>
		Επιλέξτε ένα νέο αρχείο με τα κενά για τις αποσπάσεις των εκπαιδευτικών αν θέλετε να σντικαταστήσετε το παλιό.
       	Διαφορετικά αφήστε το κενό.
	</div>
      

	 <div class="form-group">      

         <label for="'apospasi_form_file_name" class="col-md-2 control-label">Αρχείο με τα κενά για τις αποσπάσεις των εκπαιδευτικών:</label>  

          <div class="col-md-10">
           	<input type="file" name="apospasi_form_file_name" class="form-control"><br>                           
          </div>
    </div>

	<div class="form-group">							
		<label for="notes" class="col-md-2 control-label">Παρατηρήσεις:</label>
		
 		<div class="col-md-10">
            <textarea id = "notes" name ="notes" rows = "4" class="form-control">{{$apospasi->notes}}</textarea>            
        </div>

	</div>

	
	<div class="form-group pull-right" >	
		 <div class="col-md-12 col-md-offset-0"><hr>
		 	
		 	<button type="submit" class="btn btn-primary">Αποθήκευση</button>
		 	<a href ="{{action('ApospasiController@index')}}"  class="btn btn-danger ">Άκυρο</a>

		</div>
	</div>
	
</form>

	
@endsection
