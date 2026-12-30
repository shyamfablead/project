@extends('student.studen')

@section('content')

    <table>
        <tr>
            <th>Subject</th>
            <th>Subject No.</th>
            <th>Teacher Name</th>
        </tr>
        @foreach($subject as $sub)
        <tr>
            <td>{{ $sub['name'] }}</td>
            <td>{{ $sub['code'] }}</td>
            <td>{{ $sub['teacher'] }}</td>
        </tr>
        @endforeach
    </table>
@endsection