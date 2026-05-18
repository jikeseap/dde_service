@extends('layouts.app')


@section('title')
    Νέος χρήστης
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
								 	

	<form class="form-horizontal" action="{{action('UserController@store')}}" method="POST">

	{{csrf_field()}}


	<div class="form-group">							
		 <label for="name" class="col-md-4 control-label">Ονοματεπώνυμο - Σχολική μονάδα:</label>
		 <div class="col-md-6">
			<input id="name" type="text" name="name" value="" class="form-control"  required="required" >
		</div>
	</div>


	<div class="form-group">							
		 <label for="nickname" class="col-md-4 control-label">nickname:</label>
		 <div class="col-md-6">
			<input id="nickname" type="text" name="nickname" value="" class="form-control"  required="required" >
		</div>
	</div>


	<div class="form-group">							
		 <label for="nickname" class="col-md-4 control-label">Τηλέφωνο:</label>
		 <div class="col-md-6">
			<input id="telephone" type="text" name="telephone" value="" class="form-control"  required="required" >
		</div>
	</div>


	<div class="form-group">							
		<label for="email" class="col-md-4 control-label">e-mail:</label>
		<div class="col-md-6">
			<input id="email" type="email" name="email" value="" class="form-control"  required="required">
		</div>
	</div>

	
	<div class="form-group">							
		<label for="password" class="col-md-4 control-label">password:</label>
		<div class="col-md-6">
			<input id="password" type="password" name="password"  class="form-control" >
		</div>
	</div>

	<div class="form-group">							
		<label for="password-confirmation" class="col-md-4 control-label">Επιβεβαίωση password:</label>
		<div class="col-md-6">
			<input id="password-confirmation" type="password" name="password_confirmation" class="form-control">
		</div>
	</div>


	<div class="form-group">							
		 <label for="roles" class="col-md-4 control-label">Ρόλοι χρήστη:</label>
		 <div class="col-md-6">
			
			<select class="user-roles form-control" name="roles[]" multiple="multiple" required>
  				
   				@foreach ($roles as $role)      
   					<option value="{{$role->id}}">{{$role->name}}</option>
   				@endforeach

			</select>
		</div>
	</div>


	<div class="form-group pull-right" >	
		 <div class="col-md-12 col-md-offset-0"><hr>		 	
		 	<button type="submit" class="btn btn-primary ">Αποθήκευση</button>
		 	<a href ="{{action('UserController@index')}}"  class="btn btn-danger ">Άκυρο</a>
		</div>
	</div>
	

</form>

<script>

	$(document).ready(function() {
    $('.user-roles').select2();
});

</script>



	
@endsection
