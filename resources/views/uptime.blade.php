@extends('statamic::layout')
@section('title', __('oh-dear::lang.uptime').' ‹ Oh Dear')

@section('content')
    @include('oh-dear::partials.header', [
        'title' => __('oh-dear::lang.uptime'),
        'ohDearUrl' => $reportUrl,
    ])

    @include('oh-dear::partials.status')

    <div class="grid grid-cols-1 items-start gap-x-4 md:grid-cols-2">
        <ui-panel heading="{{ __('oh-dear::lang.past_days', ['days' => 7]) }}">
            @include('oh-dear::partials.uptime-table', ['rows' => $pastDays, 'format' => Statamic\Statamic::dateFormat(), 'column' => __('oh-dear::lang.date')])
        </ui-panel>

        <ui-panel heading="{{ __('oh-dear::lang.past_months', ['months' => 12]) }}">
            @include('oh-dear::partials.uptime-table', ['rows' => $pastMonths, 'format' => 'F Y', 'column' => __('oh-dear::lang.month')])
        </ui-panel>
    </div>

    <ui-panel heading="{{ __('oh-dear::lang.downtime', ['months' => 6]) }}">
        @if ($downtimes->isEmpty())
            <ui-card>
                <ui-description text="{{ __('oh-dear::lang.no_downtime', ['months' => 6]) }}"></ui-description>
            </ui-card>
        @else
            {{-- Statamic pads header cells differently from body cells. The inline padding lines each header up with its column. --}}
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="padding-inline-start: 19px">{{ __('oh-dear::lang.started_at') }}</th>
                        <th style="padding-inline-start: 18px">{{ __('oh-dear::lang.ended_at') }}</th>
                        <th style="padding-inline: 18px 11px"><div class="text-end">{{ __('oh-dear::lang.duration') }}</div></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($downtimes as $downtime)
                        @php
                            $startedAt = Illuminate\Support\Carbon::parse($downtime->startedAt, 'UTC');
                            $endedAt = $downtime->endedAt ? Illuminate\Support\Carbon::parse($downtime->endedAt, 'UTC') : null;
                        @endphp
                        <tr>
                            <td>{{ OhDear\StatamicAddon\Support\Dates::dateTime($downtime->startedAt) }}</td>
                            <td>{{ OhDear\StatamicAddon\Support\Dates::dateTime($downtime->endedAt) ?? __('oh-dear::lang.ongoing') }}</td>
                            <td class="text-end">{{ $startedAt->diffForHumans($endedAt ?? now(), Carbon\CarbonInterface::DIFF_ABSOLUTE, short: true, parts: 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </ui-panel>
@endsection
