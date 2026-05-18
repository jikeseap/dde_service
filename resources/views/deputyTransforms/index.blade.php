@extends('layouts.app')


@section('title')
   Οδοιπορικά Αναπληρωτών Τακτικού Προϋπολογισμού 
@endsection


@section('content')

        <div class ="well text-center">			
			Σχολικό έτος: {{config('settings.current_school_year')}}<br>
            Οδοιπορικά Αναπληρωτών Τακτικού Προϋπολογισμού
		</div>
			

        @if($deputyTransforms->count() == 0)

            <div class = "allert alert-danger text-center">
        
                <h4> Δεν έχουν υποβληθεί οδοιπορικά Αναπληρωτών Τακτικού για το σχολικό έτος: {{config('settings.current_school_year')}} </h4>

            </div>

        @else
             <div class = "allert alert-success text-center">
        
                <h4>Έχουν υποβληθεί τα παρακάτω οδοιπορικά Αναπληρωτών Τακτικού για το σχολικό έτος: {{config('settings.current_school_year')}}</h4>

            </div>

        @endif          

   @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_DEPUTY']))
    
          
          <hr>
          <form class="form-horizontal" action="{{action('DeputyTransformController@noSubmit')}}" >  
           



           <hr>
          <form class="form-horizontal" action="{{action('DeputyTransformController@noSubmit')}}" >  
            {{csrf_field()}}

            <div class="form-group">                            
               <label for="school_year" class="col-md-2 control-label">Σχολικό Έτος:</label>
               <div class="col-md-4">
                 <input id="school_year" type="text" name="school_year" value = "{{config('settings.current_school_year')}}" class="form-control" readonly>
                </div>
            </div>     

        
            <div class="form-group">                          
                <label for="month" class="col-md-2 control-label">Μήνας:</label>
                <div class="col-md-4">
                   <select name="month" class="form-control">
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


      
            <div class="form-group" >    
                       
                <label class="col-md-2 control-label"></label>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-success">Δεν έχουν υποβάλει</button>
                </div>

            </div>
        </form> 
        <hr>

        @endif
         
        

        @if(Auth::user()->hasRole('ROLE_SCHOOL_DEPUTY'))



        @can('create-deputyTranform')

                <div class = "allert alert-danger text-center">
                     <h4>Εκρεμμεί η υποβολή για το μήνα: {{$setting->current_deputyTransform_month}}  {{config('settings.current_school_year')}} </h4>
                 </div><br>
                 
                 <a href = "{{action('DeputyTransformController@create')}}" class ="btn btn-success">Yποβολή </a> 
                 <button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal">Οδηγίες</button>
                 <hr>
            @else                            

                <a href = "" class ="btn btn-success" disabled>Yποβολή</a>    

                <button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal">Οδηγίες</button>
               <font color="red"> Έχετε υποβάλει οδοιπορικά Αναπληρωτών Τακτικού για τον μήνα: {{$setting->current_deputyTransform_month}} - Δεν μπορείτε να υποβάλετε άλλα οδοιπορικά Αναπληρωτών Τακτικού για αυτό το μήνα.</font>
            @endcan
        @endif
  

    <table class="table table-bordered table-responsive" id="deputyTransformsTable">
        <thead>
          <tr>
            <th>A/A</th>          
            <th>Σχολική μονάδα</th>  
            <th>Μήνας</th>                  
            <th>Δημιουργήθηκε</th>
            <th>Τροποποιήθηκε</th> 
            <th>Έλεγχος</th>
            <th>Παρατηρήσεις</th>
            <th>Αρχείο/download</th>
            <th>Προβολή/Λεπτομέρειες</th> 
            <th>Επεξεργασία</th>
            <th>Διαγραφή</th>    
          </tr>
        </thead>
    
        <tbody>
        @php($counter = 0)
        @foreach ($deputyTransforms as $deputyTransform)                  
            <tr>
                @php($counter = $counter + 1)
                <td align ="center">{{$counter}}</td>               
                <td align ="center">{{$deputyTransform->user->name}}</td>      
                 <td align ="center">{{$deputyTransform->month}}</td>           
                    
                <td align ="center">{{date('d-m-Y  H:i:s', strtotime($deputyTransform->created_at))}}</td>
                <td align ="center">{{date('d-m-Y  H:i:s', strtotime($deputyTransform->updated_at))}}</td> 

                
               @if($deputyTransform->isReceived())

                    <td align ="center">Ελέγχθηκε από Δ.Δ.Ε Καστοριάς<br>

                         @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_DEPUTY']))
                              <input checked id="cb" type="checkbox" onchange="window.location.href='{{action('DeputyTransformController@receive_change', $deputyTransform)}}'">
                        @endif      
                    </td>
                
                @else
                    <td align ="center"> 
                        <font color="#FF0000">ΔΕΝ ελέγχθηκε από Δ.Δ.Ε Καστοριάς<br></font>                    
                        @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_DEPUTY']))
                          <input id="cb" type="checkbox" onchange="window.location.href='{{action('DeputyTransformController@receive_change', $deputyTransform)}}'">
                        @endif    
                    </td>

                @endif


                <td align ="center">{{$deputyTransform->notes}}</td>
                

                <td alighn ="center">
                    <a href ="{{action('DeputyTransformController@download', $deputyTransform)}}">{{$deputyTransform->deputyTransform_form_file_name}}</a>
                </td>
                
          
                <td align ="center"><a href="{{action('DeputyTransformController@show', $deputyTransform)}}" class="btn btn-success"><i class="fa fa-eye"></i></a></td>  
                               
                @can('edit-delete-deputyTransform',$deputyTransform)

                <td align ="center"><a href="{{action('DeputyTransformController@edit', $deputyTransform)}}" class="btn btn-primary"><i class="fa fa-pencil"></i></a></td>  
            
                
            
                <!-- Delete Button -->
                <td align ="center">
                    <form action="{{ action('DeputyTransformController@destroy', $deputyTransform) }}" method="POST" 
                          onclick = "return confirm('Προσοχή... Θέλετε σίγουρα να διαγράψετε την εγγραφή ?')")>
                        
                        {{ csrf_field() }}
                        {{ method_field('DELETE') }}

                        <button type="submit" class="btn btn-danger">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>
                </td> <!-- Delete Button --> 


                @else

                     <td align ="center"><a href="" class="btn btn-primary disabled"><i class="fa fa-pencil"></i></a></td>  
                     <td align ="center"><a href="" class="btn btn-danger disabled"><i class="fa fa-trash"></i></a></td>
                @endcan
               
                
            </tr>   
        @endforeach                                 
        </tbody>
        
    </table>      

 <!-- Modal -->
      <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog modal-lg">
        
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
             <div class="modal-title"><h4>Οδηγίες</h4></div>
            </div>
            <div class="modal-body">
             
                <ul>         
					<li>Υποβάλετε οδοιπορικά Αναπληρωτών Τακτικού για κάθε μήνα.</li>
					<li>Μπορείτε να υποβάλετε μόνο ένα συμπιεσμένο αρχείο με τα οδοιπορικά Αναπληρωτών Τακτικού για κάθε μήνα.</li>				
				</ul>
            <div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" data-dismiss="modal">Κλείσιμο</button>
            </div>
          </div>
          
        </div>
      </div>

<script>
   $(document).ready(function() {
    var t = $('#deputyTransformsTable').DataTable( {
        dom: 'TopBfrtip',
        responsive: true,
        paging:   true,
        pageLength: 30, 
        buttons: [
            'excelHtml5','print'
        ],
        columnDefs: [ {
        targets: [0,6,7,8,9,10],
        orderable: false
        } ]
    } );
    
    
    t.on( 'order.dt search.dt', function () {
        t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
            cell.innerHTML = i+1;
        } );
        
    } ).draw();
    
} );
</script>

	
@endsection
