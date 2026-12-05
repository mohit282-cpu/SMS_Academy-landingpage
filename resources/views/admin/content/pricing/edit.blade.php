@extends('admin.layout')

@php
$title = 'Edit Pricing Plan';
$action = route('admin.content.pricing.update', $plan);
$method = 'PUT';
$button = 'Update Plan';
@endphp

@include('admin.content.pricing._form')