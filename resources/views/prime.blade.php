<?php

function isPrime($number){

if($number <= 1)
return false;

for($i=$number-1;$i>1;$i--){

if($number % $i == 0)
return false;

}

return true;

}

?>

@extends('layouts.master')

@section('title','Prime Numbers')

@section('content')

<div class="card m-4">

<div class="card-header">
Prime Numbers
</div>

<div class="card-body">

@foreach(range(1,100) as $i)

@if(isPrime($i))

<span class="badge bg-primary">{{$i}}</span>

@else

<span class="badge bg-secondary">{{$i}}</span>

@endif

@endforeach

</div>

</div>

@endsection