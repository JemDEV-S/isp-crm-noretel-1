@extends('networkinfrastructure::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>
        This view is loaded from module: {!! config('networkinfrastructure.name') !!}
    </p>
@endsection
