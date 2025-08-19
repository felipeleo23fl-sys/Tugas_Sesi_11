{{--<!DOCTYPE html>
<html>
    <head>
        <title>Halaman utama</title>
    </head>
    <body>
        <h1>{{$title}}</h1>
        <ol>
            @foreach($products as $value)
            <li>{{$value}}</li>
            @endforeach
        </ol>
    </body>
</html>--}}

@extends('contoh_layout')
@section ('title','contoh halaman blade')
@section ('header'){{$title}}
@section ('content')
    <ol>
        @foreach ($products as $value)
        <li>
            {{$value}}
        </li>
        @endforeach
    </ol>
@endsection