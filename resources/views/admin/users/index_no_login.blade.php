@extends('layouts.app')


@section('title')
    Χρήστες της εφαρμογής
@endsection


@section('content')

     <ul class="nav nav-tabs">
      <li><a href="{{action('UserController@index')}}">Όλοι</a></li>
      <li><a href="{{action('UserController@indexWorkers')}}">Εργαζόμενοι</a></li>
      <li><a href="{{action('UserController@indexSchools')}}">Σχολικές Μονάδες</a></li> 
	  <li><a href="{{action('UserController@login')}}">Συνδέθηκαν</a></li>
	  <li class="active"><a href="{{action('UserController@noLogin')}}">Δεν συνδέθηκαν</a></li> 
    </ul>

    <br>
    
    
    <button type="button" class="btn btn-danger" disabled>Users - Δεν συνδέθηκαν <span class="badge">{{$users->count()}}</span></button><hr>

    <table class="table table-bordered table-responsive" id="usersTable">
        <thead>
          <tr>
            <th  class="text-center">A/A</th>
			<th  class="text-center">id</th>
            <th  class="text-center">Επωνυμία</th>           
            <th  class="text-center">e-mail</th>
            <th  class="text-center">Τηλέφωνο</th>
           <!--     <th>Ρόλοι Χρήστη</th>           -->
			<th  class="text-center">Τελευταία σύνδεση</th>
                               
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
               
                <td align ="center">{{$user->email}}</td>
                <td align ="center">{{$user->telephone}}</td>
                    
         <!--            <td>
                    @foreach ($user->roles as $role)
                        {{$role->name}} <br>
                    @endforeach
                    <hr>Σύνολο: {{$user->roles->count()}}
                </td> -->
               
				<td align ="center">{{date('d-m-Y  H:i:s', strtotime($user->last_login))}}</td>   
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
        targets: [0,2,3,4],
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
