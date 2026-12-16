@extends('statamic::layout')
@section('title', __('oh-dear::lang.certificate_health').' ‹ Oh Dear')

@section('content')
    @include('oh-dear::partials.header', [
        'title' => __('oh-dear::lang.certificate_health'),
        'ohDearUrl' => $reportUrl,
    ])

    <div class="space-y-6">
        @include('oh-dear::partials.status')

        @if ($certificate)
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <ui-panel heading="{{ __('oh-dear::lang.certificate_details') }}">
                    <table class="data-table">
                        <tbody>
                            <tr>
                                <th>{{ __('oh-dear::lang.issuer') }}</th>
                                <td v-pre>{{ $certificate->getIssuer() }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('oh-dear::lang.valid_from') }}</th>
                                <td class="tabular-nums" v-pre>{{ $certificate->getValidFrom() }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('oh-dear::lang.valid_until') }}</th>
                                <td class="tabular-nums" v-pre>{{ $certificate->getValidUntil() }}</td>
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
    </div>
@endsection
