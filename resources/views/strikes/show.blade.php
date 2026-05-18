@extends('layouts.app')


@section('title')
    Αναφορά - Προβολή/Λεπτομέριες
@endsection


@section('content')


	<form class="form-horizontal">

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
			<input id="workers" type="number" name="workers" value= "{{$strike->workers}}" min = '1' class="form-control" readonly="">
		</div>
	</div>	



	<div class="form-group">							
		 <label for="offworkers" class="col-md-2 control-label">Σε άδεια:</label>
		 <div class="col-md-10">
			<input id="offworkers" type="number" name="offworkers" value= "{{$strike->offworkers}}" min = '1' class="form-control" readonly>
		</div>
	</div>	



	<div class="form-group">							
		 <label for="strikers" class="col-md-2 control-label">Απεργούν:</label>
		 <div class="col-md-10">
			<input id="strikers" type="number" name="strikers" value= "{{$strike->strikers}}" min = '0' class="form-control" readonly>
		</div>
	</div>	



	<div class="form-group">							
		<label for="names" class="col-md-2 control-label">Ονοματεπώνυμα - Απεργούντες:</label>
		
 		<div class="col-md-10">
            <textarea id = "names" name ="names" rows = "10" class="form-control" readonly>{{$strike->names}}</textarea>            
        </div>

	</div>


	
	<div class="form-group">							
		 <label for="created_at" class="col-md-2 control-label">Δημιουργήθηκε:</label>
		 <div class="col-md-10">
		<input id="created_at" type="text" name="created_at" value="{{date('d-m-Y  H:i:s', strtotime($strike->created_at))
}}" class="form-control" readonly>
		</div>
	</div>	


	<div class="form-group">							
		 <label for="updated_at" class="col-md-2 control-label">Τροποποιήθηκε:</label>
		 <div class="col-md-10">
			<input id="updated_at" type="text" name="updated_at" value="{{date('d-m-Y  H:i:s', strtotime($strike->updated_at))}}" class="form-control" readonly>
		</div>
	</div>	



	<div class="form-group">							
		 <label for="received" class="col-md-2 control-label">Έλεγχος:</label>
		 <div class="col-md-10">
			
		 	@if($strike->isNotReceived())
		 		<input id="received" type="text" name="received" style="color: #FF0000" value="ΔΕΝ ελέγχθηκε από Δ.Δ.Ε. Καστοριάς" class="form-control" readonly>
		 	
		 	@else
		 		<input id="received" type="text" name="received" value="Ελέγχθηκε από Δ.Δ.Ε. Καστοριάς" class="form-control" readonly>
		 	@endif
			
		</div>
	</div>	


	<div class="form-group">							
		 <label for="received" class="col-md-2 control-label">Ημέρα/Ωρα Ελέγχου:</label>
		 <div class="col-md-10">
			
		 	@if($strike->isNotReceived())
		 		<input id="received" type="text" name="received" style="color: #FF0000" value="ΔΕΝ ελέγχθηκε από Δ.Δ.Ε. Καστοριάς" class="form-control" readonly>
		 	
		 	@else
		 		<input id="received" type="text" name="received" value="{{date('d-m-Y H:i:s', strtotime($strike->received_at))}}" class="form-control" readonly>
		 	@endif
			
		</div>
	</div>	


	<div class="form-group">							
		 <label for="strike_form_file_name" class="col-md-2 control-label">Αρχείο που υποβλήθηκε:</label>
		 <div class="col-md-10">
			<input id="strike_form_file_name" type="text" name="strike_form_file_name" value="{{$strike->strike_form_file_name}}" class="form-control" readonly>
		</div>
	</div>	


 	<hr>
 	
	
	<div class="form-group pull-right" >	
		 <div class="col-md-12 col-md-offset-0"><hr>
		 	
		 	
		 	<a href ="{{action('StrikeController@index')}}"  class="btn btn-primary ">Επιστροφή</a>
	

		</div>
	</div>
	

</form>
	
	
@endsection
