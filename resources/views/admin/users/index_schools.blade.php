@extends('layouts.app')


@section('title')
    Χρήστες της εφαρμογής
@endsection


@section('content')


    
    <ul class="nav nav-tabs">
      <li><a href="{{action('UserController@index')}}">Όλοι</a></li>
      <li><a href="{{action('UserController@indexWorkers')}}">Εργαζόμενοι</a></li>
      <li class="active"><a href="{{action('UserController@indexSchools')}}">Σχολικές Μονάδες</a></li> 
	  <li><a href="{{action('UserController@login')}}">Συνδέθηκαν</a></li>
	  <li><a href="{{action('UserController@noLogin')}}">Δεν συνδέθηκαν</a></li> 
    </ul>

    <br>

    
    
    <button type="button" class="btn btn-danger" disabled>Users - Σχολικές Μονάδες <span class="badge">{{$users->count()}}</span></button>

    <a href = "{{action('UserController@create')}}" class ="btn btn-success"> <i class="fa fa-plus"></i> Νέος xρήστης</a> <hr>

    <table class="table table-bordered table-responsive" id="usersTable">
        <thead>
          <tr>
            <th class="text-center">A/A</th>
			<th class="text-center">id</th>
            <th class="text-center">Επωνυμία</th>
            <th class="text-center">nickname</th>
            <th class="text-center">e-mail</th>
            <th class="text-center">Τηλέφωνο</th>
            <th class="text-center">Ρόλοι Χρήστη</th>
            <th class="text-center">created_at</th>
            <th class="text-center">updated_at</th>
			<th class="text-center">Τελευταία σύνδεση</th>
            <th class="text-center">Επεξεργασία</th>
            <th class="text-center">Διαγραφή</th>                           
          </tr>
        </thead>
    
        <tbody>
        @php($counter = 0)
        @foreach ($users as $user)                  
            <tr>
                @php($counter = $counter + 1)
                <td align ="center">{{$counter}}</td>
				<td align ="center">{{$user->id}}</td>
                <td align ="center">{{$user->name}}</td>
                <td align ="center">{{$user->nickname}}</td>
                <td align ="center"><a href = "mailto:{{$user->email}}">{{$user->email}}</a></td>
                <td align ="center">{{$user->telephone}}</td>
                    
                 <td>
                    @foreach ($user->roles as $role)
                        {{$role->name}} <br>
                    @endforeach
                    <hr>Σύνολο: {{$user->roles->count()}}
                </td>


             
                    
                <td align ="center">{{date('d-m-Y  H:i:s', strtotime($user->created_at))}}</td>
                <td align ="center">{{date('d-m-Y  H:i:s', strtotime($user->updated_at))}}</td>
				<td align ="center">{{date('d-m-Y  H:i:s', strtotime($user->last_login))}}</td>
                
                @can('update-users', $user)
                    <td align ="center"><a href="{{action('UserController@edit', $user->id)}}" class="btn btn-primary"><i class="fa fa-pencil"></i></a></td>  
                
                
            
                <!-- Delete Button -->
                <td align ="center">
                    <form action="{{ action('UserController@destroy', $user->id) }}" method="POST" 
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
    var t = $('#usersTable').DataTable( {
        dom: 'iTopBfrtip',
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
        targets: [0,2,3,4,5,6,7,10,11],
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
