@extends('student.studen')

@section('content')
    
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
        </tr>
        @foreach($studnet as $stu)
        <tr>
            <td>{{ $stu['name'] }}</td>
            <td>{{ $stu['email'] }}</td>
            <td>{{ $stu['course'] }}</td>
        </tr>
        @endforeach
    </table>
@endsection