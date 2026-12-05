@extends('admin.layout')

@php
$title = 'Add FAQ';
$faq = null;
$action = route('admin.content.faqs.store');
$method = 'POST';
$button = 'Create FAQ';
@endphp

@include('admin.content.faqs._form')