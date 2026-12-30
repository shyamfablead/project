@extends('layouts.admin')

@section('content')

    <h1>All Notes</h1>

    @forelse($user as $user)

        <div class="note">

            <h2>{{ $user['title'] }}</h2>

            <p>{{ $user['description'] }}</p>

            <small>Created by: {{ $user['author'] }}</small>

        </div>

    @empty

        <p>No notes available.</p>

    @endforelse

@endsection