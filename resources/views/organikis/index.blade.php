@extends('layouts.app')


@section('title')
   Κενά για οργανικές θέσεις εκπαιδευτικών
@endsection


@section('content')

        
		<div class ="well text-center">			
			Σχολικό έτος: {{config('settings.current_school_year')}}<br>
			Κενά για οργανικές θέσεις εκπαιδευτικών
		</div>
		
		@if($organikis->count() == 0)

            <div class = "allert alert-danger text-center">
        
                <h4>Δεν έχουν υποβληθεί κενά για οργανικές για το σχολικό έτος: {{config('settings.current_school_year')}} </h4>

            </div>

        @else
             <div class = "allert alert-success text-center">
        
                <h4>Έχουν υποβληθεί τα παρακάτω κενά για οργανικές για το σχολικό έτος: {{config('settings.current_school_year')}}</h4>

            </div>

        @endif          


        @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_ORGANIKI']))
          
          <hr>
          <form class="form-horizontal" action="{{action('OrganikiController@noSubmit')}}" >  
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

         
        @can('create-organiki')
            <a href = "{{action('OrganikiController@create')}}" class ="btn btn-success" >Yποβολή </a> 
       	    <button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal">Οδηγίες</button>
            <hr>
        @endcan
  

    <table class="table table-bordered table-responsive" id="organikisTable">
        <thead>
          <tr>
            <th class="text-center">A/A</th>
          
            <th class="text-center">Σχολική μονάδα</th>                    
            <th class="text-center">Δημιουργήθηκε</th>
            <th class="text-center">Τροποποιήθηκε</th> 
            <th class="text-center">Έλεγχος</th>
            <th class="text-center">Παρατηρήσεις</th>
            <th class="text-center">Αρχείο/download</th>
            <th class="text-center">Προβολή/Λεπτομέρειες</th> 
            <th class="text-center">Επεξεργασία</th>
            <th class="text-center">Διαγραφή</th>    
          </tr>
        </thead>
    
        <tbody>
        @php($counter = 0)
        @foreach ($organikis as $organiki)                  
            <tr>
                @php($counter = $counter + 1)
                <td align ="center">{{$counter}}</td>
             
                <td align ="center">{{$organiki->user->name}}</td>               
                    
                <td align ="center">{{date('d-m-Y  H:i:s', strtotime($organiki->created_at))}}</td>
                <td align ="center">{{date('d-m-Y  H:i:s', strtotime($organiki->updated_at))}}</td> 

                
               @if($organiki->isReceived())

                    <td align ="center">Ελέγχθηκε από Δ.Δ.Ε Καστοριάς<br>

                         @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_ORGANIKI']))
                              <input checked id="cb" type="checkbox" onchange="window.location.href='{{action('OrganikiController@receive_change', $organiki)}}'">
                        @endif      
                    </td>
                
                @else
                    <td align ="center"> 
                        <font color="#FF0000">ΔΕΝ ελέγχθηκε από Δ.Δ.Ε Καστοριάς<br></font>                    
                        @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_ORGANIKI']))
                          <input id="cb" type="checkbox" onchange="window.location.href='{{action('OrganikiController@receive_change', $organiki)}}'">
                        @endif    
                    </td>

                @endif


                <td align ="center">{{$organiki->notes}}</td>
                

                <td alighn ="center">
                    <a href ="{{action('OrganikiController@download', $organiki)}}">{{$organiki->organiki_form_file_name}}</a>
                </td>
                
          
                <td align ="center"><a href="{{action('OrganikiController@show', $organiki)}}" class="btn btn-success"><i class="fa fa-eye"></i></a></td>  
                               
                @can('edit-delete-organiki',$organiki)

                <td align ="center"><a href="{{action('OrganikiController@edit', $organiki)}}" class="btn btn-primary"><i class="fa fa-pencil"></i></a></td>  
            
                
            
                <!-- Delete Button -->
                <td align ="center">
                    <form action="{{ action('OrganikiController@destroy', $organiki) }}" method="POST" 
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




@can('create-organiki')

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
				<li>Συνοπτική αποτύπωση για το τρέχον σχολικό έτος.</li>
				<li>Πρέπει να υποβάλλετε την αποτύπωση σε αρχείο excel.</li>
				</ul>
            <div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" data-dismiss="modal">Κλείσιμο</button>
            </div>
          </div>
          
        </div>
      </div>




    <script type="text/javascript">
       $(window).on('load',function(){
           $('#myModal').modal('show');
        });
    </script>

@endcan


<script>
   $(document).ready(function() {
    var t = $('#organikisTable').DataTable( {
        dom: 'TopBfrtip',
        responsive: true,
        paging:   true,
        pageLength: 30, 
        buttons: [
            'excelHtml5','print'
        ],
        columnDefs: [ {
        targets: [0,5,6,7,8,9],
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
