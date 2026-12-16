@if ($rows->isEmpty())
    <ui-card>
        <ui-description text="{{ __('oh-dear::lang.no_data_yet') }}"></ui-description>
    </ui-card>
@else
    <table class="data-table">
        <thead>
            <tr>
                <th>{{ $column }}</th>
                <th class="text-end">{{ __('oh-dear::lang.uptime') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td class="tabular-nums">{{ Illuminate\Support\Carbon::parse($row->datetime)->translatedFormat($format) }}</td>
                    <td class="text-end tabular-nums">{{ Illuminate\Support\Number::percentage($row->uptimePercentage, maxPrecision: 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
