@extends('statamic::layout')
@section('title', 'Oh Dear')

@section('content')
    <ui-header title="Oh Dear" icon="chart-monitoring-indicator"></ui-header>

    <ui-alert variant="error" heading="{{ __('oh-dear::lang.error_title') }}" text="{{ $message }}" :live="false"></ui-alert>
@endsection
