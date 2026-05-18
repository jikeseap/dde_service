@extends('layouts.app')


@section('title')
   Άδειες στελεχών
@endsection


@section('content')

         <div class ="well text-center">			
			Σχολικό έτος: {{config('settings.current_school_year')}}<br>
			Άδειες στελεχών
		</div>
		
		@if($managers->count() == 0)

            <div class = "allert alert-danger text-center">        
                <h4> Δεν έχουν υποβληθεί αιτήσεις αδειών στελεχών για το σχολικό έτος: {{config('settings.current_school_year')}} </h4>
            </div>

        @else
             <div class = "allert alert-success text-center">        
                <h4>Έχουν υποβληθεί οι παρακάτω αιτήσεις αδειών στελεχών για το σχολικό έτος: {{config('settings.current_school_year')}}</h4>
            </div>

        @endif          


        @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_MANAGER']))
          
          <hr>
          <form class="form-horizontal" action="{{action('ManagerController@noSubmit')}}" >  
            {{csrf_field()}}
            <div class="form-group">                            
               <label for="school_year" class="col-md-2 control-label">Σχολικό Έτος:</label>
               <div class="col-md-4">
                 <input id="school_year" type="text" name="school_year" value = "{{config('settings.current_school_year')}}" class="form-control" readonly>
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

         
        @can('create-manager')
            <a href = "{{action('ManagerController@create')}}" class ="btn btn-success" >Yποβολή </a> 
       	    <button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal">Οδηγίες</button>
            <hr>
        @endcan
  

    <table class="table table-bordered table-responsive" id="managersTable">
        <thead>
          <tr>
            <th>A/A</th>
            <th>Σχολική μονάδα</th>                                                    
            <th>Επώνυμο</th>
            <th>Όνομα</th>
            <th>Παρατηρήσεις</th>
            <th>Δημιουργήθηκε</th>
            <th>Τροποποιήθηκε</th> 
            <th>Έλεγχος</th>          
            <th>Αρχείο/download</th>
            <th>Προβολή/Λεπτομέρειες</th> 
            <th>Επεξεργασία</th>
            <th>Διαγραφή</th>   
          </tr>
        </thead>
    
        <tbody>
            @php($counter = 0)
            @foreach ($managers as $manager)                  
            <tr>
                @php($counter = $counter + 1)
                <td align ="center">{{$counter}}</td>
                <td align ="center">{{$manager->user->name}}</td>  
                <td align ="center">{{$manager->last_name}}</td>  
                <td align ="center">{{$manager->first_name}}</td>  
                <td align ="center">{{$manager->notes}}</td>  
                    
                <td align ="center">{{date('d-m-Y  H:i:s', strtotime($manager->created_at))}}</td>
                <td align ="center">{{date('d-m-Y  H:i:s', strtotime($manager->updated_at))}}</td> 

                
               @if($manager->isReceived())

                    <td align ="center">Ελέγχθηκε από Δ.Δ.Ε Καστοριάς<br>

                         @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_MANAGER']))
                              <input checked id="cb" type="checkbox" onchange="window.location.href='{{action('ManagerController@receive_change', $manager)}}'">
                        @endif      
                    </td>
                
                @else
                    <td align ="center"> 
                        <font color="#FF0000">ΔΕΝ ελέγχθηκε από Δ.Δ.Ε Καστοριάς<br></font>                    
                        @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_MANAGER']))
                          <input id="cb" type="checkbox" onchange="window.location.href='{{action('ManagerController@receive_change', $manager)}}'">
                        @endif    
                    </td>

                @endif
              
                

                <td alighn ="center">
                    <a href ="{{action('ManagerController@download', $manager)}}">{{$manager->manager_form_file_name}}</a>
                </td>
                
          
                <td align ="center"><a href="{{action('ManagerController@show', $manager)}}" class="btn btn-success"><i class="fa fa-eye"></i></a></td>  
                               
                @can('edit-delete-manager',$manager)

                    <td align ="center"><a href="{{action('ManagerController@edit', $manager)}}" class="btn btn-primary"><i class="fa fa-pencil"></i></a></td>  
                
                    
                
                    <!-- Delete Button -->
                    <td align ="center">
                        <form action="{{ action('ManagerController@destroy', $manager) }}" method="POST" 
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
					<li>Υποβάλετε μια αίτηση σε ένα αρχείο κάθε φορά.</li>
					<li>Μπορείτε να υποβάλετε όσες αιτήσεις θέλετε.</li>				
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
    var t = $('#managersTable').DataTable( {
        dom: 'TopBfrtip',
        responsive: true,
        paging:   true,
        pageLength: 30, 
        buttons: [
            'excelHtml5','print'
        ],
        columnDefs: [ {
        targets: [0,4,8,9,10,11],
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
