@extends('template.index')

@section('title')
    IndexMonstre
@stop

@section('content')
    
    @include('monsters._recents', [
        'monsters' => \App\Models\Monster::orderBy('created_at', 'desc')->take(9)->get(),
    ])

@stop
