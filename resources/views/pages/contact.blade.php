@extends('layouts.app')

@section('title', 'اتصل بنا')
@section('description', 'تواصل معنا')

@section('content')
    <x-page-banner title="اتصل بنا" />
    <x-contact.contact-us :settings="$contactSettings" />

@endsection