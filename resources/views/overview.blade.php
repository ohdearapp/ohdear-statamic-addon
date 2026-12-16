@extends('statamic::layout')
@section('title', 'Oh Dear')

@section('content')
    @include('oh-dear::partials.header', [
        'title' => 'Oh Dear',
        'ohDearUrl' => "https://ohdear.app/monitors/{$monitor->id}",
    ])

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        @foreach ($checks as $type => $check)
            <ui-card class="space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <ui-heading size="lg" text="{{ __("oh-dear::lang.{$type}") }}"></ui-heading>
                    <ui-badge color="{{ $check->color() }}" text="{{ $check->label() }}" pill></ui-badge>
                </div>
                <ui-description>
                    @if (! $check->enabled)
                        {{ __('oh-dear::lang.check_not_enabled') }}
                    @elseif (! $check->hasRun())
                        {{ __('oh-dear::lang.check_not_run') }}
                    @else
                        {{ $check->lastChecked() }}
                    @endif
                </ui-description>
                <ui-button href="{{ cp_route('oh-dear.'.str_replace('_', '-', $type)) }}" size="sm" icon-append="arrow-right" text="{{ __('oh-dear::lang.view_report') }}"></ui-button>
            </ui-card>
        @endforeach
    </div>
@endsection
