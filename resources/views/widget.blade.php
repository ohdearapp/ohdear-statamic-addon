<ui-widget title="Oh Dear" icon="chart-monitoring-indicator" href="{{ cp_route('oh-dear.index') }}">
    @isset($error)
        <div class="px-4.5 py-4">
            <ui-alert variant="error" heading="{{ __('oh-dear::lang.error_title') }}" text="{{ $error }}" :live="false"></ui-alert>
        </div>
    @else
        <table class="data-table">
            <tbody>
                @foreach ($checks as $type => $check)
                    <tr>
                        <td>
                            <a href="{{ cp_route('oh-dear.'.str_replace('_', '-', $type)) }}" class="hover:underline">{{ __("oh-dear::lang.{$type}") }}</a>
                        </td>
                        <td class="text-end">
                            <ui-badge color="{{ $check->color() }}" text="{{ $check->label() }}" pill></ui-badge>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endisset
</ui-widget>
