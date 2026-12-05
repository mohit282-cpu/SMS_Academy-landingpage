@extends('admin.layout')

@php
$title = 'Add Testimonial';
$testimonial = null;
$action = route('admin.content.testimonials.store');
$method = 'POST';
$button = 'Create Testimonial';
@endphp

@include('admin.content.testimonials._form')