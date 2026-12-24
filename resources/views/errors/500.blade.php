{{-- Bilingual 500 page; copy and styling live in errors/minimal.blade.php (standalone, no database or Vite). --}}
@extends('errors::minimal')

@section('code', '500')
@section('title', 'Server Error')
@section('message', 'Something went wrong')
