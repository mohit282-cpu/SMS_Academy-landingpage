@extends('admin.layout')

@php
$title = 'Add Feature Module';
$feature = null;
$action = route('admin.content.features.store');
$method = 'POST';
$button = 'Create Module';
@endphp

@include('admin.content.features._form')