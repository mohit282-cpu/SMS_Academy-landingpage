@extends('admin.layout')

@php
$title = 'Edit Feature Module';
$action = route('admin.content.features.update', $feature);
$method = 'PUT';
$button = 'Update Module';
@endphp

@include('admin.content.features._form')