@extends('student.studen')

@section('content')

     <h2>Student Home</h2>

     @foreach($home as $home)
        
        <p>{{ $home }} </p>
        <br>
     @endforeach

@endsection