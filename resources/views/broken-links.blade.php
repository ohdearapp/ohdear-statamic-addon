@extends('statamic::layout')
@section('title', __('oh-dear::lang.broken_links').' ‹ Oh Dear')

@section('content')
    @include('oh-dear::partials.header', [
        'title' => __('oh-dear::lang.broken_links'),
        'ohDearUrl' => $reportUrl,
    ])

    <div class="space-y-6">
        @include('oh-dear::partials.status')

        @if ($brokenLinks->isNotEmpty())
            <ui-panel heading="{{ trans_choice('oh-dear::lang.broken_links_count', $brokenLinks->count()) }}">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>{{ __('oh-dear::lang.status_code') }}</th>
                            <th>{{ __('oh-dear::lang.broken_link') }}</th>
                            <th>{{ __('oh-dear::lang.found_on') }}</th>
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
    </div>
@endsection
