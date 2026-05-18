@extends('layouts.app')


@section('title')
     Δηλώσεις Γονέων για την Ενισχυτική Διδασκαλία - Υποβολή στοιχείων για το σχολικό έτος: {{config('settings.current_school_year')}}
@endsection


@section('content')
	 <div class ="alert alert-danger">
		ΛΑΘΟΣ! - Υπήρξε ένα σφάλμα κατά την αποθήκευση του αρχείου. 
		<br>Το αρχείο δεν αποθηκεύθηκε σωστά. Κάντε κλικ στο κουμπί Επιστροφή και δοκιμάστε ξανά.
		<hr>
		<a  href ="{{action('DilosiController@index')}}" class ="btn btn-primary" >Επιστροφή</a>
	</div>
	
	
@endsection
