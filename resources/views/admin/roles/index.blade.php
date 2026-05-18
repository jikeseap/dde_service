@extends('layouts.app')


@section('title')
    Ρόλοι
@endsection


@section('content')
    
    
    <a href = "{{action('RoleController@create')}}" class ="btn btn-success"> <i class="fa fa-plus"></i> Νέος ρόλος</a> <hr>

    <table class="table table-bordered table-responsive" id="rolesTable">
        <thead>
          <tr>
            <th>A/A</th>
            <th>Όνομα</th>
            <th>Χρήστες</th>
            <th>created_at</th>
            <th>updated_at</th>
            <th>Επεξεργασία</th>
            <th>Διαγραφή</th>                           
          </tr>
        </thead>
    
        <tbody>
        @php($counter = 0)
        @foreach ($roles as $role)                  
            <tr>
                @php($counter = $counter + 1)
                <td align ="center">{{$counter}}</td>
                <td align ="center">{{$role->name}}</td>                
                    

                 <td>
                    @foreach ($role->users as $user)
                        {{$user->name}} <br>
                    @endforeach
                    <hr>Σύνολο: {{$role->users->count()}}
                </td>





                <td align ="center">{{date('d-m-Y  h:i:s', strtotime($role->created_at))}}</td>
                <td align ="center">{{date('d-m-Y  h:i:s', strtotime($role->updated_at))}}</td>
                
                
                <td align ="center"><a href="{{action('RoleController@edit', $role)}}" class="btn btn-primary"><i class="fa fa-pencil"></i></a></td>  
            
                            
                <!-- Delete Button -->
                <td align ="center">
                    <form action="{{ action('RoleController@destroy', $role)}}" method="POST" 
                          onclick = "return confirm('Προσοχή... Θέλετε σίγουρα να διαγράψετε την εγγραφή ?')")>
                        
                        {{ csrf_field() }}
                        {{ method_field('DELETE') }}

                        <button type="submit" class="btn btn-danger">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>
                </td> <!-- Delete Button -->               
               
                
            </tr>   
        @endforeach                                 
        </tbody>
        
    </table>      



<script>
   $(document).ready(function() {
    var t = $('#rolesTable').DataTable( {
        dom: 'TopBfrtip',
        responsive: true,
        paging:   true,
        pageLength: 30, 
       buttons: [
            'excelHtml5','print','colvis'
        ],

        colReorder: false,
        stateSave:  true,

        language: {
            buttons: {
                colvis: 'Στήλες'
            }
        },
        columnDefs: [ {
        targets: [0,4,5,6],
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
