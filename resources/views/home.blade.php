@extends('layouts.app')

@section('content')
    @include('sections.hero')
    @include('sections.services')
    @include('sections.skills')
    @include('sections.projects')
    @include('sections.process')
    @include('sections.experience')
    @if ($testimonials->isNotEmpty())
        @include('sections.testimonials')
    @endif
    @include('sections.faq')
    @include('sections.contact')
@endsection
