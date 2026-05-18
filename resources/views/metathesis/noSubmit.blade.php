@extends('layouts.app')


@section('title')
   Κενά για μεταθέσεις μονίμων εκπαιδευτικών - Δεν έχουν υποβάλει στοιχεία οι παρακάτω σχολικές μονάδες
@endsection


@section('content')
    
  
    <a href ="{{action('MetathesiController@index')}}"  class="btn btn-success">Επιστροφή</a>  
    <hr><strong><font color="#FF0000">Δεν έχουν υποβάλει στοιχεία οι παρακάτω <span class="badge">{{$users->count()}} </span> σχολικές μονάδες:</font></strong><br><br>

   

    <table class="table table-bordered table-responsive" id="metathesisTable">
        <thead>
          <tr>
            <th>A/A</th>
            <th>Σχολική Μονάδα</th>
            <th>Τηλέφωνο</th>
            <th>e-mail</th>  
          </tr>
        </thead>
    
        <tbody>
        @php($counter = 0)
        @foreach ($users as $user)                  
            <tr>
                @php($counter = $counter + 1)
                <td align ="center">{{$counter}}</td>
                <td align ="center">{{$user->name}}</td>
                 <td align ="center">{{$user->telephone}}</td>
               <td align ="center"><a href = "mailto:{{$user->email}}">{{$user->email}}</a></td>
            </tr>
        @endforeach



<script>
   $(document).ready(function() {
    var t = $('#metathesisTable').DataTable( {
        dom: 'TopBfrtip',
        responsive: true,
        paging:   true,
        pageLength: 30, 
        buttons: [
            'excelHtml5','print'
        ],
        columnDefs: [ {
        targets: [0,2,3],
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
