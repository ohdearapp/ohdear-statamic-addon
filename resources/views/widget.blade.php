<ui-widget title="Oh Dear" icon="chart-monitoring-indicator" href="{{ cp_route('oh-dear.index') }}">
    @isset($error)
        <div class="px-4.5 py-4">
            <ui-alert variant="error" heading="{{ __('oh-dear::lang.error_title') }}" text="{{ $error }}" :live="false"></ui-alert>
        </div>
    @else
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            @foreach ($checks as $type => $check)
                <div class="flex items-center justify-between gap-3 px-4.5 py-2.5 text-sm">
                    <a href="{{ cp_route('oh-dear.'.str_replace('_', '-', $type)) }}" class="hover:underline">{{ __("oh-dear::lang.{$type}") }}</a>
                    <ui-badge color="{{ $check->color() }}" text="{{ $check->label() }}" pill></ui-badge>
                </div>
            @endforeach
        </div>
    @endisset
</ui-widget>
