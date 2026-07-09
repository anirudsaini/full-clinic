@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<h3 class="mb-4">

    Dashboard

</h3>

<div class="row">

    <!-- Total Doctors -->

    <div class="col-md-6">

        <div class="card shadow-sm">

            <div class="card-body">

                <h5>Total Doctors</h5>

                <h2>{{ $totalDoctors }}</h2>

            </div>

        </div>

    </div>

    <!-- Total Front Desk -->

    <div class="col-md-6">

        <div class="card shadow-sm">

            <div class="card-body">

                <h5>Total Front Desk</h5>

                <h2>{{ $totalFrontDesk }}</h2>

            </div>

        </div>

    </div>

</div>

@endsection