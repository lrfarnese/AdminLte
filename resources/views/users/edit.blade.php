@extends('layouts.master')
@section('pagina-titulo','Editar Usuário')
@section('page-action','')

@section('conteudo')
    @session('status')
    <div class="alert alert-success">
        {{ $value }}
    </div>
    @endsession

    @include('users.parts.basic')
    <br>
    @include('users.parts.profile')
    <br>
    @include('users.parts.interresse')
    <br>
     @include('users.parts.roles')
@endsection