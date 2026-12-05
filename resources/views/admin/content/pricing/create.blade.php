@extends('admin.layout')

@php
$title = 'Add Pricing Plan';
$plan = null;
$action = route('admin.content.pricing.store');
$method = 'POST';
$button = 'Create Plan';
@endphp

@include('admin.content.pricing._form')