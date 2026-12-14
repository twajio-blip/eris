@extends('layouts.app')

@section('title', 'ERIS — Be Skilled, Get Hired')

@section('content')
    @include('components.home.hero')
    @include('components.home.hiring-companies')
    @include('components.home.stats')
    @include('components.home.company-section')
    @include('components.home.latest-jobs')
    @include('components.home.categories')
    @include('components.home.cta')
@endsection
