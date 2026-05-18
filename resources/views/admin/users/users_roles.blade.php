@extends('layouts.app')


@section('title')
   users roles
@endsection


@section('content')

<form class="form-horizontal" action="{{action('UserController@usersrolesattach')}}" method="POST">

	{{csrf_field()}}

<div class="form-group">							
		<label for="users[]" class="col-md-2 control-label">Χρήστες:<br>(επιλέξτε τους ώστε να εμφανιστούν δεξιά):</label>
		
 		<div class="col-md-10">
		    <select multiple="multiple" size="10" name="users[]" required>
		     	@foreach ($users as $user)  
			      <option value="{{$user->id}}">
			           {{$user->name}}                            
			      </option>
			    @endforeach
		    </select>    
   		</div>
	</div>


<hr>


<div class="form-group">							
		<label for="roles[]" class="col-md-2 control-label">Ρόλοι:<br>(επιλέξτε τους ώστε να εμφανιστούν δεξιά):</label>
		
 		<div class="col-md-10">
		    <select multiple="multiple" size="10" name="roles[]" required>
		     	@foreach ($roles as $role)  
			      <option value="{{$role->id}}">
			           {{$role->name}}                            
			      </option>
			    @endforeach
		    </select>    
   		</div>
	</div>	
	
	
	
	<div class="form-group pull-right" >	
		 <div class="col-md-12 col-md-offset-0"><hr>		 	
		 	
			<button type="submit" class="btn btn-primary ">Προσθήκη ρόλων</button>
			<button type="submit" class="btn btn-primary" formaction="{{action('UserController@usersrolesdetach')}}">Αφαίρεση ρόλων</button>
		 	<a href ="{{action('UserController@index')}}"  class="btn btn-danger ">Άκυρο</a>
		</div>
	</div>
	
	
</form>
	
<script>
  	 $('select[name="users[]"]').bootstrapDualListbox({
  	 	 
  	 	   moveOnSelect: false,
  	 });
	 
	 	 
	 $('select[name="roles[]"]').bootstrapDualListbox({
  	 	 
  	 	   moveOnSelect: false,
  	 });

  </script>
	



	
@endsection
