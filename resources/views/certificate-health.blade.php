@extends('statamic::layout')
@section('title', __('oh-dear::lang.certificate_health').' ‹ Oh Dear')

@section('content')
    @include('oh-dear::partials.header', [
        'title' => __('oh-dear::lang.certificate_health'),
        'ohDearUrl' => $reportUrl,
    ])

    @include('oh-dear::partials.status')

    @if ($certificate)
        <div class="grid grid-cols-1 items-start gap-x-4 md:grid-cols-2">
            <ui-panel heading="{{ __('oh-dear::lang.certificate_details') }}">
                <table class="data-table">
                    <tbody>
                        <tr>
                            <td class="w-1/3">{{ __('oh-dear::lang.issuer') }}</td>
                            <td v-pre>{{ $certificate->getIssuer() }}</td>
                        </tr>
                        <tr>
                            <td class="w-1/3">{{ __('oh-dear::lang.valid_from') }}</td>
                            <td v-pre>{{ OhDear\StatamicAddon\Support\Dates::dateTime($certificate->getValidFrom()) }}</td>
                        </tr>
                        <tr>
                            <td class="w-1/3">{{ __('oh-dear::lang.valid_until') }}</td>
                            <td v-pre>{{ OhDear\StatamicAddon\Support\Dates::dateTime($certificate->getValidUntil()) }}</td>
                        </tr>
                    </tbody>
                </table>
            </ui-panel>

            <ui-panel heading="{{ __('oh-dear::lang.certificate_chain') }}">
                <table class="data-table">
                    <tbody>
                        @foreach ($certificate->certificateChainIssuers as $issuer)
                            <tr>
                                <td v-pre>{{ $issuer }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </ui-panel>
        </div>

        <ui-panel heading="{{ __('oh-dear::lang.certificate_checks') }}">
            <table class="data-table">
                <tbody>
                    @foreach ($certificate->certificateChecks as $certificateCheck)
                        <tr>
                            <td v-pre>{{ $certificateCheck['label'] ?? $certificateCheck['type'] ?? '' }}</td>
                            <td class="text-end">
                                @if ($certificateCheck['passed'] ?? false)
                                    <ui-badge color="green" icon="checkmark" text="{{ __('oh-dear::lang.passed') }}"></ui-badge>
                                @else
                                    <ui-badge color="red" icon="x" text="{{ __('oh-dear::lang.failed') }}"></ui-badge>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </ui-panel>
    @endif
@endsection
