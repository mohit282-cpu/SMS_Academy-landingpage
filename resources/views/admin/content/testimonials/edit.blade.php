@extends('admin.layout')

@php
$title = 'Edit Testimonial';
$action = route('admin.content.testimonials.update', $testimonial);
$method = 'PUT';
$button = 'Update Testimonial';
@endphp

@include('admin.content.testimonials._form')