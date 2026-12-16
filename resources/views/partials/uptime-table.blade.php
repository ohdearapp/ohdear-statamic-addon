@if ($rows->isEmpty())
    <ui-card>
        <ui-description text="{{ __('oh-dear::lang.no_data_yet') }}"></ui-description>
    </ui-card>
@else
    {{-- Statamic pads header cells differently from body cells. The inline padding lines each header up with its column. --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="padding-inline-start: 19px">{{ $column }}</th>
                <th style="padding-inline: 18px 11px"><div class="text-end">{{ __('oh-dear::lang.uptime') }}</div></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ Illuminate\Support\Carbon::parse($row->datetime)->translatedFormat($format) }}</td>
                    <td class="text-end">{{ Illuminate\Support\Number::percentage($row->uptimePercentage, maxPrecision: 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
