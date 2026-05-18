@extends('layouts.app')

@section('title')
	Δ.Δ.Ε Καστοριάς - Υποβολή στοιχείων
@endsection


@section('content')
                  
	
	<div class="alert alert-info text-center">
	    <h3>Διεύθυνση Δευτεροβάθμιας Εκπαίδευσης Καστοριάς</h3> 
	   

	    <hr><h4>Ηλεκτρονική υποβολή στοιχείων</h4> 

	    Σχολικό έτος: {{config('settings.current_school_year')}}<br>
	   
	    
	</div>  

	<br>
	
	συνδεθείτε για να υποβάλλεται τα απαιτούμενα στοιχεία.<br><br><a href ="{{ route('login') }}" class = "btn btn-danger"> Σύνδεση </a>
	<hr>      


@endsection


