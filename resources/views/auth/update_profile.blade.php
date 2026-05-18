@extends('layouts.app')

@section('title')

Ενημέρωση - Αλλαγή στοιχείων λογαριασμού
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


	<form class="form-horizontal" method="POST" action ="{{action('ProfileController@update')}}">
	 	
	 	{{csrf_field()}}
			
	
	 	<div class="form-group">							
			 <label for="name" class="col-md-4 control-label">Ρόλοι:</label>
    		 <div class="col-md-6">
    			<select class="user-roles form-control" name="roles[]" multiple disabled>
	  					   				
	   				@foreach ($user->roles as $role)      
	   					<option value="{{$role->id}}" 
	   						@if($user->hasRole($role->name)) selected @endif>
	   						{{$role->name}}
	   					</option>
	   				@endforeach

				</select>
    		</div>
		</div>



		<div class="form-group">							
			 <label for="name" class="col-md-4 control-label">Όνομα:</label>
    		 <div class="col-md-6">
    			<input id="name" type="text" name="name" value="{{ $user->name }}" class="form-control"  readonly>
    		</div>
		</div>


		<div class="form-group">							
			<label for="email" class="col-md-4 control-label">e-mail:</label>
    		<div class="col-md-6">
    			<input id="email" type="email" name="email" value="{{ $user->email }}" class="form-control"  readonly>
    		</div>
		</div>

		<hr><div class="form-group text-center">
			<h4><strong>Αλλαγή password</strong></h4>
			Πληκτρολογήσετε νέο password αν θέλετε να το αλλάξετε <br> ή <br> αφήστε το κενό
				για να διατηρήσετε το παλιό που ήδη έχετε.					
				<br> Το password πρέπει να έχει τουλάχιστο έξι (6) χαρακτήρες.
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

		<div class="form-group pull-right" >	
			 <div class="col-md-12 col-md-offset-0"><hr>
			 	
			 	<button type="submit" class="btn btn-primary pull">Αποθήκευση</button>
			 	<a href="{{action('FirstPageController@index')}}" class="btn btn-danger">Άκυρο</a>

			</div>
		</div>


	</form>


<script>

	$(document).ready(function() {
    $('.user-roles').select2();
});

</script>

               
@endsection




