@extends('layouts.admin')

@section('content')

    <h1>All Notes</h1>

    @forelse($note as $note)

        <div class="note">

            <h2>{{ $note['title'] }}</h2>

            <p>{{ $note['description'] }}</p>

            <small>Created by: {{ $note['author'] }}</small>

        </div>

    @empty

        <p>No notes available.</p>

    @endforelse

@endsection