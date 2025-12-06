@extends('layouts.app')

@section('title', 'الرئيسية - منصور للأثاث الرسمي')

@section('content')
    <x-home.hero-section :settings="$homeSettings" />
    <x-home.categories :categories="$categories" />
    <x-home.our-products :products="$products" />
    <x-home.features :features="$features" />
    <x-home.testimonials :testimonials="$testimonials" />
@endsection