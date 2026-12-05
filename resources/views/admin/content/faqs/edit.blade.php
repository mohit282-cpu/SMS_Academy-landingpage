@extends('admin.layout')

@php
$title = 'Edit FAQ';
$action = route('admin.content.faqs.update', $faq);
$method = 'PUT';
$button = 'Update FAQ';
@endphp

@include('admin.content.faqs._form')