@extends('statamic::layout')
@section('title', __('oh-dear::lang.broken_links').' ‹ Oh Dear')

@section('content')
    @include('oh-dear::partials.header', [
        'title' => __('oh-dear::lang.broken_links'),
        'ohDearUrl' => $reportUrl,
    ])

    @include('oh-dear::partials.status')

    @if ($brokenLinks->isNotEmpty())
        <ui-panel heading="{{ trans_choice('oh-dear::lang.broken_links_count', $brokenLinks->count()) }}">
            {{-- Statamic pads header cells differently from body cells. The inline padding lines each header up with its column. --}}
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="padding-inline-start: 19px">{{ __('oh-dear::lang.status_code') }}</th>
                        <th style="padding-inline-start: 18px">{{ __('oh-dear::lang.broken_link') }}</th>
                        <th style="padding-inline-start: 18px">{{ __('oh-dear::lang.found_on') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($brokenLinks as $link)
                        <tr>
                            <td>
                                <ui-badge color="red" text="{{ $link->statusCode ?? '?' }}"></ui-badge>
                            </td>
                            <td class="break-all" v-pre>
                                <a href="{{ $link->crawledUrl }}" target="_blank" rel="noopener" class="hover:underline">{{ $link->crawledUrl }}</a>
                            </td>
                            <td class="break-all" v-pre>
                                <a href="{{ $link->foundOnUrl }}" target="_blank" rel="noopener" class="hover:underline">{{ $link->foundOnUrl }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </ui-panel>
    @endif
@endsection
