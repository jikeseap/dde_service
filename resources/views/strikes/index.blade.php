@extends('layouts.app')


@section('title')
   Απεργίες
@endsection


@section('content')

        
		<div class ="well text-center">			
			Σχολικό έτος: {{config('settings.current_school_year')}}<br>
			Απεργίες
		</div>
		
		@if($strikes->count() == 0)

            <div class = "allert alert-danger text-center">
        
                <h4>Δεν έχουν υποβληθεί απεργίες για το σχολικό έτος: {{config('settings.current_school_year')}} </h4>

            </div>

        @else
             <div class = "allert alert-success text-center">
        
                <h4>Έχουν υποβληθεί οι παρακάτω απεργίες για το σχολικό έτος: {{config('settings.current_school_year')}}</h4>
            </div>

        @endif          


        @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_STRIKE']))
          
          <hr>
          <form class="form-horizontal" action="{{action('StrikeController@noSubmit')}}" >  
            {{csrf_field()}}
            


           <div class="form-group">                            
             <label for="date" class="col-md-2 control-label">Ημερομηνία:</label>
             <div class="col-md-4">
                <input id="date" type="date" name="date"  value="{{date("Y-m-d")}}" class="form-control">
            </div>
        </div>  

      
         <div class="form-group" >    
                       
                <label class="col-md-2 control-label"></label>
                <div class="col-md-10">
                                    

                      <button type="submit" class="btn btn-success" formaction="{{action('StrikeController@submit')}}">Υπέβαλαν</button>
                      <button type="submit" class="btn btn-success">Δεν υπέβαλαν</button>

                      <button type="submit" class="btn btn-success" formaction="{{action('StrikeController@pososta')}}">Ποσοστά απεργίας</button>

                </div>

         </div>


        </form> 
        <hr>


        @endif

         
        @can('create-strike')
            <a href = "{{action('StrikeController@create')}}" class ="btn btn-success" >Yποβολή </a> 
       	    <button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal">Οδηγίες</button>
			<br><br><strong>Αν έχετε πολλές υπεύθυνες δηλώσεις για απεργίες θα πρέπει να τις βάλετε σε ένα αρχείο zip και να αναρτήσετε μόνο το αρχείο αυτό.</strong>
            <hr>
        @endcan
  

    <table class="table table-bordered table-responsive" id="strikesTable">
        <thead>
          <tr>
            <th class="text-center">A/A</th>
            <th class="text-center">Σχολική μονάδα</th>      
            <th class="text-center">Ημερομηνία απεργίας</th>                                 
            <th class="text-center">Δύναμη</th>
            <th class="text-center">Σε άδεια</th>
            <th class="text-center">Εργάζονται (Δύναμη - Αδειούχοι)</th>
            <th class="text-center">Απεργούν</th>
            <th class="text-center">Ποσοστό απεργών %</th>
            <th class="text-center">Ονοματεπώνυμα απεργούντων</th>
		    <th class="text-center">Έλεγχος</th>  
			<th class="text-center">Αρχείο/download</th>			
            <th class="text-center">Προβολή/Λεπτομέρειες</th> 
            <th class="text-center">Επεξεργασία</th>
            <th class="text-center">Διαγραφή</th>    
          
          </tr>
        </thead>
    
        <tbody>
        @php($counter = 0)
        @foreach ($strikes as $strike)                  
            <tr>
                @php($counter = $counter + 1)
                <td align ="center">{{$counter}}</td>
                <td align ="center">{{$strike->user->name}}</td>        
                <td align ="center">{{date('d-m-Y', strtotime($strike->date))}}</td>

                <td align ="center">{{$strike->workers}}</td>
                <td align ="center">{{$strike->offworkers}}</td>  
                <td align ="center">{{$strike->workers-$strike->offworkers}}</td>  
                <td align ="center">{{$strike->strikers}}</td>
                <td align ="center">{{$strike->percentage}}</td>
                <td align ="center">{{$strike->names}}</td>
                
               @if($strike->isReceived())

                    <td align ="center">Ελέγχθηκε από Δ.Δ.Ε. Καστοριάς<br>

                         @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_STRIKE']))
                              <input checked id="cb" type="checkbox" onchange="window.location.href='{{action('StrikeController@receive_change', $strike)}}'">
                        @endif      
                    </td>
                
                @else
                    <td align ="center"> 
                        <font color="#FF0000">ΔΕΝ ελέγχθηκε από Δ.Δ.Ε. Καστοριάς<br></font>                    
                        @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_STRIKE']))
                          <input id="cb" type="checkbox" onchange="window.location.href='{{action('StrikeController@receive_change', $strike)}}'">
                        @endif    
                    </td>

                @endif
                        
				 
             
				<td alighn ="center"> <a href ="{{action('StrikeController@download', $strike)}}">{{$strike->strike_form_file_name}}</a> </td>
				
				
                <td align ="center"><a href="{{action('StrikeController@show', $strike)}}" class="btn btn-success"><i class="fa fa-eye"></i></a></td>  
				
				
                               
                @can('edit-delete-strike',$strike)

                    <td align ="center"><a href="{{action('StrikeController@edit', $strike)}}" class="btn btn-primary"><i class="fa fa-pencil"></i></a></td>  
                
                    
                
                    <!-- Delete Button -->
                    <td align ="center">
                        <form action="{{ action('StrikeController@destroy', $strike) }}" method="POST" 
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
					<li>Υποβάλετε στοιχεία για κάθε ημέρα απεργίας.</li>				
					<li>Αν έχετε απεργούς συμπληρώσετε τα ονοματεπώνυμα τους.</li>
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
    var t = $('#strikesTable').DataTable( {
        dom: 'TopBfrtip',
        responsive: true,
        paging:   true,
        pageLength: 30, 
        buttons: [
            'excelHtml5','print'
        ],
        columnDefs: [ {
        targets: [0,8,10,11,12,13],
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
