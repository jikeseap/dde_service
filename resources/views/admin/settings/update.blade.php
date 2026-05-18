@extends('layouts.app')

@section('title')
	Ρυθμίσεις εφαρμογής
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
	 	
	<form class="form-horizontal" method="POST" action= "{{action('SettingController@update',$setting)}}">
		

		{{method_field('PATCH')}}
		{{csrf_field()}}					

		<div class="form-group">							
			 <label for="current_school_year" class="col-md-4 control-label">Σχολικό έτος:</label>
			 <div class="col-md-6">
				<input id="current_school_year" type="text" name="current_school_year" value="{{config('settings.current_school_year')}}" class="form-control" readonly>
			</div>
		</div>


		





		<div class="form-group">                          
                <label for="current_motion_month" class="col-md-4 control-label">Ημερολόγια κίνησης - Μήνας:</label>
                <div class="col-md-6">
                   <select id = "current_motion_month" name="current_motion_month" class="form-control">
                        <option value="Ιανουάριος" @if($setting->current_motion_month  == "Ιανουάριος") selected @endif>Ιανουάριος</option>
                        <option value="Φεβρουάριος" @if($setting->current_motion_month == "Φεβρουάριος") selected @endif>Φεβρουάριος</option>
                       

                        <option value="Μάρτιος" @if($setting->current_motion_month  == "Μάρτιος") selected @endif>Μάρτιος</option>
                        <option value="Απρίλιος" @if($setting->current_motion_month == "Απρίλιος") selected @endif>Απρίλιος</option>
                      
                        
                        <option value="Μάιος" @if($setting->current_motion_month== "Μάιος") selected @endif>Μάιος</option>
                        <option value="Ιούνιος" @if($setting->current_motion_month== "Ιούνιος") selected @endif>Ιούνιος</option>
                        <option value="Ιούλιος" @if($setting->current_motion_month=="Ιούλιος") selected @endif>Ιούλιος</option>
                        <option value="Αύγουστος" @if($setting->current_motion_month== "Αύγουστος") selected @endif>Αύγουστος</option>

                        <option value="Σεπτέμβριος" @if($setting->current_motion_month == "Σεπτέμβριος") selected @endif>Σεπτέμβριος</option>
                        <option value="Οκτώβριος" @if($setting->current_motion_month == "Οκτώβριος") selected @endif>Οκτώβριος</option>

                        <option value="Νοέμβριος" @if($setting->current_motion_month == "Νοέμβριος") selected @endif>Νοέμβριος</option>
                        <option value="Δεκέμβριος" @if($setting->current_motion_month == "Δεκέμβριος") selected @endif>Δεκέμβριος</option>
                        
                    </select>
                </div>
             </div>  

			 <div class="form-group">                          
                <label for="current_transform_month" class="col-md-4 control-label">Οδοιπορικά Μονίμων - Μήνας:</label>
                <div class="col-md-6">
                   <select id = "current_transform_month" name="current_transform_month" class="form-control">
                        <option value="Ιανουάριος" @if($setting->current_transform_month  == "Ιανουάριος") selected @endif>Ιανουάριος</option>
                        <option value="Φεβρουάριος" @if($setting->current_transform_month == "Φεβρουάριος") selected @endif>Φεβρουάριος</option>
                       

                        <option value="Μάρτιος" @if($setting->current_transform_month  == "Μάρτιος") selected @endif>Μάρτιος</option>
                        <option value="Απρίλιος" @if($setting->current_transform_month == "Απρίλιος") selected @endif>Απρίλιος</option>
                      
                        
                        <option value="Μάιος" @if($setting->current_transform_month== "Μάιος") selected @endif>Μάιος</option>
                        <option value="Ιούνιος" @if($setting->current_tranform_month== "Ιούνιος") selected @endif>Ιούνιος</option>
                        <option value="Ιούλιος" @if($setting->current_transform_month=="Ιούλιος") selected @endif>Ιούλιος</option>
                        <option value="Αύγουστος" @if($setting->current_transform_month== "Αύγουστος") selected @endif>Αύγουστος</option>

                        <option value="Σεπτέμβριος" @if($setting->current_transform_month == "Σεπτέμβριος") selected @endif>Σεπτέμβριος</option>
                        <option value="Οκτώβριος" @if($setting->current_transform_month == "Οκτώβριος") selected @endif>Οκτώβριος</option>

                        <option value="Νοέμβριος" @if($setting->current_transform_month == "Νοέμβριος") selected @endif>Νοέμβριος</option>
                        <option value="Δεκέμβριος" @if($setting->current_transform_month == "Δεκέμβριος") selected @endif>Δεκέμβριος</option>
                        
                    </select>
                </div>
             </div>  

             <div class="form-group">                          
                <label for="current_deputyTransform_month" class="col-md-4 control-label">Οδοιπορικά Αναπληρωτών Τακτικού - Μήνας:</label>
                <div class="col-md-6">
                   <select id = "current_deputyTransform_month" name="current_deputyTransform_month" class="form-control">
                        <option value="Ιανουάριος" @if($setting->current_deputyTransform_month  == "Ιανουάριος") selected @endif>Ιανουάριος</option>
                        <option value="Φεβρουάριος" @if($setting->current_deputyTransform_month == "Φεβρουάριος") selected @endif>Φεβρουάριος</option>
                       

                        <option value="Μάρτιος" @if($setting->current_deputyTransform_month  == "Μάρτιος") selected @endif>Μάρτιος</option>
                        <option value="Απρίλιος" @if($setting->current_deputyTransform_month == "Απρίλιος") selected @endif>Απρίλιος</option>
                      
                        
                        <option value="Μάιος" @if($setting->current_deputyTransform_month== "Μάιος") selected @endif>Μάιος</option>
                        <option value="Ιούνιος" @if($setting->current_deputyTransform_month== "Ιούνιος") selected @endif>Ιούνιος</option>
                        <option value="Ιούλιος" @if($setting->current_deputyTransform_month=="Ιούλιος") selected @endif>Ιούλιος</option>
                        <option value="Αύγουστος" @if($setting->current_deputyTransform_month== "Αύγουστος") selected @endif>Αύγουστος</option>

                        <option value="Σεπτέμβριος" @if($setting->current_deputyTransform_month == "Σεπτέμβριος") selected @endif>Σεπτέμβριος</option>
                        <option value="Οκτώβριος" @if($setting->current_deputyTransform_month == "Οκτώβριος") selected @endif>Οκτώβριος</option>

                        <option value="Νοέμβριος" @if($setting->current_deputyTransform_month == "Νοέμβριος") selected @endif>Νοέμβριος</option>
                        <option value="Δεκέμβριος" @if($setting->current_deputyTransform_month == "Δεκέμβριος") selected @endif>Δεκέμβριος</option>
                        
                    </select>
                </div>
             </div>  

             <div class="form-group">                          
                <label for="current_overtime_month" class="col-md-4 control-label">Υπερωρίες Εκπαιδευτικών - Μήνας:</label>
                <div class="col-md-6">
                   <select id = "current_overtime_month" name="current_overtime_month" class="form-control">
                        <option value="Ιανουάριος" @if($setting->current_overtime_month  == "Ιανουάριος") selected @endif>Ιανουάριος</option>
                        <option value="Φεβρουάριος" @if($setting->current_overtime_month == "Φεβρουάριος") selected @endif>Φεβρουάριος</option>
                       

                        <option value="Μάρτιος" @if($setting->current_overtime_month  == "Μάρτιος") selected @endif>Μάρτιος</option>
                        <option value="Απρίλιος" @if($setting->current_overtime_month == "Απρίλιος") selected @endif>Απρίλιος</option>
                      
                        
                        <option value="Μάιος" @if($setting->current_overtime_month== "Μάιος") selected @endif>Μάιος</option>
                        <option value="Ιούνιος" @if($setting->current_overtime_month== "Ιούνιος") selected @endif>Ιούνιος</option>
                        <option value="Ιούλιος" @if($setting->current_overtime_month=="Ιούλιος") selected @endif>Ιούλιος</option>
                        <option value="Αύγουστος" @if($setting->current_overtime_month== "Αύγουστος") selected @endif>Αύγουστος</option>

                        <option value="Σεπτέμβριος" @if($setting->current_overtime_month == "Σεπτέμβριος") selected @endif>Σεπτέμβριος</option>
                        <option value="Οκτώβριος" @if($setting->current_overtime_month == "Οκτώβριος") selected @endif>Οκτώβριος</option>

                        <option value="Νοέμβριος" @if($setting->current_overtime_month == "Νοέμβριος") selected @endif>Νοέμβριος</option>
                        <option value="Δεκέμβριος" @if($setting->current_overtime_month == "Δεκέμβριος") selected @endif>Δεκέμβριος</option>
                        
                    </select>
                </div>
             </div>  

             <div class="form-group">                          
                <label for="current_enisxitiki_month" class="col-md-4 control-label">Ενισχυτική Διδασκαλία - Μήνας:</label>
                <div class="col-md-6">
                   <select id = "current_enisxitiki_month" name="current_enisxitiki_month" class="form-control">
                        <option value="Ιανουάριος" @if($setting->current_enisxitiki_month  == "Ιανουάριος") selected @endif>Ιανουάριος</option>
                        <option value="Φεβρουάριος" @if($setting->current_enisxitiki_month == "Φεβρουάριος") selected @endif>Φεβρουάριος</option>
                       

                        <option value="Μάρτιος" @if($setting->current_enisxitiki_month  == "Μάρτιος") selected @endif>Μάρτιος</option>
                        <option value="Απρίλιος" @if($setting->current_enisxitiki_month == "Απρίλιος") selected @endif>Απρίλιος</option>
                      
                        
                        <option value="Μάιος" @if($setting->current_enisxitiki_month== "Μάιος") selected @endif>Μάιος</option>
                        <option value="Ιούνιος" @if($setting->current_enisxitiki_month== "Ιούνιος") selected @endif>Ιούνιος</option>
                        <option value="Ιούλιος" @if($setting->current_enisxitiki_month=="Ιούλιος") selected @endif>Ιούλιος</option>
                        <option value="Αύγουστος" @if($setting->current_enisxitiki_month== "Αύγουστος") selected @endif>Αύγουστος</option>

                        <option value="Σεπτέμβριος" @if($setting->current_enisxitiki_month == "Σεπτέμβριος") selected @endif>Σεπτέμβριος</option>
                        <option value="Οκτώβριος" @if($setting->current_enisxitiki_month == "Οκτώβριος") selected @endif>Οκτώβριος</option>

                        <option value="Νοέμβριος" @if($setting->current_enisxitiki_month == "Νοέμβριος") selected @endif>Νοέμβριος</option>
                        <option value="Δεκέμβριος" @if($setting->current_enisxitiki_month == "Δεκέμβριος") selected @endif>Δεκέμβριος</option>
                        
                    </select>
                </div>
             </div>  


	


		<div class="form-group pull-right" >	
			 <div class="col-md-12 col-md-offset-0"><hr>
			 	<button type="submit" class="btn btn-primary">Αποθήκευση</button>
				<a href ="{{action('FirstPageController@index')}}"  class="btn btn-danger ">Άκυρο</a>			 	

			</div>
		</div>
		

	</form>

<script>

	$(document).ready(function() {
    $('.user-roles').select2();
});

</script>

               
@endsection




