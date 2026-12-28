@extends('layouts.app')

@section('content')
<main id="top">
@include('partials.sections.hero')
@include('partials.sections.about')
@include('partials.sections.services')
@include('partials.sections.projects')
@include('partials.sections.voices')
@include('partials.sections.magazine')
@include('partials.sections.faq')
</main>
@endsection
