@extends('layouts.app')


@section('title')
   Απεργίες
@endsection


@section('content')

       
             <div class = "allert alert-success text-center">
        
                <h4> Απεργίες - Έχουν υποβληθεί οι παρακάτω απεργίες για τις {{date('d-m-Y', strtotime($date))}}</h4>
            </div>

     

       

        <hr> <h3>Απεργία στις: {{date('d-m-Y', strtotime($date))}}</h3>

       <a href ="{{action('StrikeController@index')}}"  class="btn btn-success">Επιστροφή</a>  

     
  

    <table class="table table-bordered table-responsive" id="strikesTable">
        <thead>
          <tr>
            <th>A/A</th>
            <th>Σχολική μονάδα</th>      
            <th>Ημερομηνία απεργίας</th>                                 
            <th>Δύναμη</th>
            <th>Σε άδεια</th>
            <th>Εργάζονται(Δύναμη - Αδειούχοι)</th>
            <th>Απεργούν</th>
            <th>Ποσοστό απεργών %</th>
            <th>Ονοματεπώνυμα απεργούντων</th>
            	
			<th>Έλεγχος</th>     
			<th>Αρχείο/download</th>
			<th>Προβολή/Λεπτομέρειες</th> 
            <th>Επεξεργασία</th>
            <th>Διαγραφή</th>    
          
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
              
				 <td alighn ="center">
                    <a href ="{{action('StrikeController@download', $strike)}}">{{$strike->strike_form_file_name}}</a>
                </td>
                        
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
