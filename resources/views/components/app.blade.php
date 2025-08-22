@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <title>{{ $title ?? 'Page Title' }}</title>
@stop

@section('content')
    @livewire('livewire-ui-modal')
    {{ $slot }}
@stop

@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')

@stop
