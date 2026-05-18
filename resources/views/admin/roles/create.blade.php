@extends('layouts.app')


@section('title')
    Νέος ρόλοσ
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
		 	

	<form class="form-horizontal" action="{{action('RoleController@store')}}" method="POST">

	{{csrf_field()}}

	<div class="form-group">							
		 <label for="name" class="col-md-1 control-label">Όνομα:</label>
		 <div class="col-md-8">
			<input id="name" type="text" name="name" value="" class="form-control"  required>
		</div>
	</div>
	
	<div class="form-group pull-right" >	
		 <div class="col-md-12 col-md-offset-0"><hr>
		 	
		 	<button type="submit" class="btn btn-primary ">Αποθήκευση</button>
		 	<a href ="{{action('RoleController@index')}}"  class="btn btn-danger ">Άκυρο</a> 	

		</div>
	</div>
	

</form>
	
@endsection
