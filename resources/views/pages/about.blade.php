@extends('layouts.app')

@section('title', 'About Us — ERIS')

@section('content')
<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-kicker">ABOUT ERIS</div>
                <h1 class="fw-bold mb-3">Connecting Skilled Talent with Hiring Employers</h1>
                <p class="section-copy">
                    ERIS (Employee Recruitment Information System) helps job seekers discover verified openings across industries and apply directly to employers.
                </p>
                <ul class="check-list">
                    <li><i class="fa-solid fa-circle-check"></i> Browse active vacancies by category, company, or job title</li>
                    <li><i class="fa-solid fa-circle-check"></i> Explore employer profiles and open positions</li>
                    <li><i class="fa-solid fa-circle-check"></i> Streamlined application and recruitment workflow</li>
                </ul>
                <a href="{{ route('jobs.index') }}" class="btn btn-primary rounded-pill px-4">Explore Open Jobs</a>
            </div>
        </div>
    </div>
</section>
@endsection
