@extends('layouts.app')


@section('title')
    Άδειες στελεχών - Προβολή/Λεπτομέριες
@endsection


@section('content')


	<form class="form-horizontal">

	{{csrf_field()}}


	<div class="form-group">							
		 <label for="school_year" class="col-md-2 control-label">Σχολικό Έτος:</label>
		 <div class="col-md-10">
			<input id="school_year" type="text" name="school_year" value="{{$manager->school_year}}" class="form-control" readonly>
		</div>
	</div>	


	<div class="form-group">							
		 <label for="first_name" class="col-md-2 control-label">Όνομα:</label>
		 <div class="col-md-10">
			<input id="first_name" type="text" name="first_name" value="{{$manager->first_name}}" class="form-control" readonly>
		</div>
	</div>	

	<div class="form-group">							
		 <label for="first_name" class="col-md-2 control-label">Επώνυμο:</label>
		 <div class="col-md-10">
			<input id="last_name" type="text" name="last_name" value="{{$manager->last_name}}" class="form-control" readonly>
		</div>
	</div>	



	<div class="form-group">							
		<label for="notes" class="col-md-2 control-label">Παρατηρήσεις:</label>
		
 		<div class="col-md-10">
            <textarea id = "notes" name ="notes" rows = "4" class="form-control" readonly>{{$manager->notes}}</textarea>            
        </div>

	</div>



	
	<div class="form-group">							
		 <label for="created_at" class="col-md-2 control-label">Δημιουργήθηκε:</label>
		 <div class="col-md-10">
		<input id="created_at" type="text" name="created_at" value="{{date('d-m-Y  H:i:s', strtotime($manager->created_at))
}}" class="form-control" readonly>
		</div>
	</div>	


	<div class="form-group">							
		 <label for="updated_at" class="col-md-2 control-label">Τροποποιήθηκε:</label>
		 <div class="col-md-10">
			<input id="updated_at" type="text" name="updated_at" value="{{date('d-m-Y  H:i:s', strtotime($manager->updated_at))}}" class="form-control" readonly>
		</div>
	</div>	



	<div class="form-group">							
		 <label for="received" class="col-md-2 control-label">Έλεγχος:</label>
		 <div class="col-md-10">
			
		 	@if($manager->isNotReceived())
		 		<input id="received" type="text" name="received" style="color: #FF0000" value="ΔΕΝ ελέγχθηκε από Δ.Δ.Ε Καστοριάς" class="form-control" readonly>
		 	
		 	@else
		 		<input id="received" type="text" name="received" value="Ελέγχθηκε από Δ.Δ.Ε Καστοριάς" class="form-control" readonly>
		 	@endif
			
		</div>
	</div>	


	<div class="form-group">							
		 <label for="received" class="col-md-2 control-label">Ημέρα/Ωρα Ελέγχου:</label>
		 <div class="col-md-10">
			
		 	@if($manager->isNotReceived())
		 		<input id="received" type="text" name="received" style="color: #FF0000" value="ΔΕΝ ελέγχθηκε από Δ.Δ.Ε Καστοριάς" class="form-control" readonly>
		 	
		 	@else
		 		<input id="received" type="text" name="received" value="{{date('d-m-Y H:i:s', strtotime($manager->received_at))}}" class="form-control" readonly>
		 	@endif
			
		</div>
	</div>	


	<div class="form-group">							
		 <label for="manager_form_file_name" class="col-md-2 control-label">Αρχείο που υποβλήθηκε:</label>
		 <div class="col-md-10">
			<input id="manager_form_file_name" type="text" name="manager_form_file_name" value="{{$manager->manager_form_file_name}}" class="form-control" readonly>
		</div>
	</div

 	<hr>
 	
	
	<div class="form-group pull-right" >	
		 <div class="col-md-12 col-md-offset-0"><hr>
		 	
		 	
		 	<a href ="{{action('ManagerController@index')}}"  class="btn btn-primary ">Επιστροφή</a>
	

		</div>
	</div>
	

</form>
	
	
@endsection
