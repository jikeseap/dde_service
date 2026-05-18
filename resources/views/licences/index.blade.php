@extends('layouts.app')


@section('title')
   Άδειες μόνιμων εκπαιδευτικών
@endsection


@section('content')

        
		<div class ="well text-center">			
			Σχολικό έτος: {{config('settings.current_school_year')}}<br>
			Άδειες μόνιμων εκπαιδευτικών
		</div>
		
		@if($licences->count() == 0)

            <div class = "allert alert-danger text-center">
        
                <h4>Δεν έχουν υποβληθεί άδειες για το σχολικό έτος: {{config('settings.current_school_year')}} </h4>

            </div>

        @else
             <div class = "allert alert-success text-center">
        
                <h4>Έχουν υποβληθεί οι παρακάτω άδειες για το σχολικό έτος: {{config('settings.current_school_year')}}</h4>

            </div>

        @endif          


        @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_LICENCE']))
          
          <hr>
          <form class="form-horizontal" action="{{action('LicenceController@noSubmit')}}" >  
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

         
        @can('create-licence')
            <a href = "{{action('LicenceController@create')}}" class ="btn btn-success" >Yποβολή </a> 
       	    <button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal">Οδηγίες</button>
            <hr>
        @endcan
  

    <table class="table table-bordered table-responsive" id="licencesTable">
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
        @foreach ($licences as $licence)                  
            <tr>
                @php($counter = $counter + 1)
                <td align ="center">{{$counter}}</td>
             
                <td align ="center">{{$licence->user->name}}</td>               
                    
                <td align ="center">{{date('d-m-Y  H:i:s', strtotime($licence->created_at))}}</td>
                <td align ="center">{{date('d-m-Y  H:i:s', strtotime($licence->updated_at))}}</td> 

                
               @if($licence->isReceived())

                    <td align ="center">Ελέγχθηκε από Δ.Δ.Ε Καστοριάς<br>

                         @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_LICENCE']))
                              <input checked id="cb" type="checkbox" onchange="window.location.href='{{action('LicenceController@receive_change', $licence)}}'">
                        @endif      
                    </td>
                
                @else
                    <td align ="center"> 
                        <font color="#FF0000">ΔΕΝ ελέγχθηκε από Δ.Δ.Ε Καστοριάς<br></font>                    
                        @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_LICENCE']))
                          <input id="cb" type="checkbox" onchange="window.location.href='{{action('LicenceController@receive_change', $licence)}}'">
                        @endif    
                    </td>

                @endif


                <td align ="center">{{$licence->notes}}</td>
                

                <td alighn ="center">
                    <a href ="{{action('LicenceController@download', $licence)}}">{{$licence->licence_form_file_name}}</a>
                </td>
                
          
                <td align ="center"><a href="{{action('LicenceController@show', $licence)}}" class="btn btn-success"><i class="fa fa-eye"></i></a></td>  
                               
                @can('edit-delete-licence',$licence)

                <td align ="center"><a href="{{action('LicenceController@edit', $licence)}}" class="btn btn-primary"><i class="fa fa-pencil"></i></a></td>  
            
                
            
                <!-- Delete Button -->
                <td align ="center">
                    <form action="{{ action('LicenceController@destroy', $licence) }}" method="POST" 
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




@can('create-licence')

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
				<li>Υποβάλετε στοιχεία για όλους τους τύπους αδειών ΜΟΝΟ ΓΙΑ ΜΟΝΙΜΟΥΣ ΕΚΠΑΙΔΕΥΤΙΚΟΥΣ ΕΚΤΟΣ ΤΗΣ ΑΝΑΡΡΩΤΙΚΗΣ όπου απαιτούνται τα πρωτότυπα έγγραφα.</li>
				<li>Μη υποβάλετε άδειες για ΑΝΑΠΛΗΡΩΤΕΣ εκπαιδευτικούς.</li>
				<li>Μπορείτε να υποβάλετε μία άδεια σε ένα αρχείο pdf.</li>
				ή να συγκεντρώστε αποφάσεις για περισσότερες άδειες σε ένα συμπιεσμένο αρχείο (zip ή rar) το οποίο και θα υποβάλετε.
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
    var t = $('#licencesTable').DataTable( {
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
