@extends('layouts.app')


@section('title')
  Μεταφορά Μαθητών εκτός Χωροταξικής
@endsection


@section('content')

        
		<div class ="well text-center">			
			Τρέχον Σχολικό έτος: {{config('settings.current_school_year')}}<br>
			<!--Προγραμματισμός μεταφοράς για το επόμενο σχολικό έτος {{config('settings.next_school_year')}}-->
		</div>
			
		
		@if($outsides->count() == 0)

            <div class = "allert alert-danger text-center">
        
                <h4> Δεν έχει υποβληθεί μεταφορά εκτός χωροταξικής για το σχολικό έτος: {{config('settings.current_school_year')}} </h4>

            </div>

        @else
             <div class = "allert alert-success text-center">
        
                <h4>Έχουν υποβληθεί τα παρακάτω έγγραφα για την μεταφορά μαθητών εκτός χωροταξικής για το σχολικό έτος: {{config('settings.current_school_year')}}</h4>
            </div>

        @endif          


        @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_OUTSIDE']))
          
          <hr>
          <form class="form-horizontal" action="{{action('OutsideController@noSubmit')}}" >  
            {{csrf_field()}}
            <div class="form-group">                            
               <label for="school_year" class="col-md-2 control-label">Τρέχον Σχολικό Έτος:</label>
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

         
        @can('create-need')
            <a href = "{{action('OutsideController@create')}}" class ="btn btn-success" >Yποβολή </a> 
       	    <button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal">Οδηγίες</button>
            <hr>
        @endcan
  

    <table class="table table-bordered table-responsive" id="outsidesTable">
        <thead>
          <tr>
            <th>A/A</th>
            <th>Σχολική μονάδα</th>                    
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
        @foreach ($outsides as $outside)                  
            <tr>
                @php($counter = $counter + 1)
                <td align ="center">{{$counter}}</td>
              
                <td align ="center">{{$outside->user->name}}</td>               
                    
                <td align ="center">{{date('d-m-Y  H:i:s', strtotime($outside->created_at))}}</td>
                <td align ="center">{{date('d-m-Y  H:i:s', strtotime($outside->updated_at))}}</td> 

                
               @if($outside->isReceived())

                    <td align ="center">Ελέγχθηκε από Δ.Δ.Ε Καστοριάς<br>

                         @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_OUTSIDE']))
                              <input checked id="cb" type="checkbox" onchange="window.location.href='{{action('OutsideController@receive_change', $outside)}}'">
                        @endif      
                    </td>
                
                @else
                    <td align ="center"> 
                        <font color="#FF0000">ΔΕΝ ελέγχθηκε από Δ.Δ.Ε Καστοριάς<br></font>                    
                        @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_OUTSIDE']))
                          <input id="cb" type="checkbox" onchange="window.location.href='{{action('OutsideController@receive_change', $outside)}}'">
                        @endif    
                    </td>

                @endif


                <td align ="center">{{$outside->notes}}</td>
                

                <td alighn ="center">
                    <a href ="{{action('OutsideController@download', $outside)}}">{{$outside->outside_form_file_name}}</a>
                </td>
                
          
                <td align ="center"><a href="{{action('OutsideController@show', $outside)}}" class="btn btn-success"><i class="fa fa-eye"></i></a></td>  
                               
                @can('edit-delete-outside',$outside)

                    <td align ="center"><a href="{{action('OutsideController@edit', $outside)}}" class="btn btn-primary"><i class="fa fa-pencil"></i></a></td>  
                
                    
                
                    <!-- Delete Button -->
                    <td align ="center">
                        <form action="{{ action('OutsideController@destroy', $outside) }}" method="POST" 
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
				<li>Υποβάλετε μεταφορά μαθητών εκτός χωροταξικής.</li>			
				<li>Μπορείτε να υποβάλετε περισσότερες από μία φορές την μεταφορά</li>
				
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
    var t = $('#outsidesTable').DataTable( {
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
