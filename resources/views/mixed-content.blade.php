@extends('statamic::layout')
@section('title', __('oh-dear::lang.mixed_content').' ‹ Oh Dear')

@section('content')
    @include('oh-dear::partials.header', [
        'title' => __('oh-dear::lang.mixed_content'),
        'ohDearUrl' => $reportUrl,
    ])

    @include('oh-dear::partials.status')

    @if ($mixedContent->isNotEmpty())
        <ui-panel heading="{{ trans_choice('oh-dear::lang.mixed_content_count', $mixedContent->count()) }}">
            {{-- Statamic pads header cells differently from body cells. The inline padding lines each header up with its column. --}}
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="padding-inline-start: 19px">{{ __('oh-dear::lang.element') }}</th>
                        <th style="padding-inline-start: 18px">{{ __('oh-dear::lang.insecure_url') }}</th>
                        <th style="padding-inline-start: 18px">{{ __('oh-dear::lang.found_on') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mixedContent as $item)
                        <tr>
                            <td v-pre>
                                <code>&lt;{{ $item->elementName }}&gt;</code>
                            </td>
                            <td class="break-all" v-pre>
                                <a href="{{ $item->mixedContentUrl }}" target="_blank" rel="noopener" class="hover:underline">{{ $item->mixedContentUrl }}</a>
                            </td>
                            <td class="break-all" v-pre>
                                <a href="{{ $item->foundOnUrl }}" target="_blank" rel="noopener" class="hover:underline">{{ $item->foundOnUrl }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </ui-panel>
    @endif
@endsection
