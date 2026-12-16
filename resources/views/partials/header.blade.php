<ui-header title="{{ $title }}" icon="chart-monitoring-indicator">
    <ui-button href="{{ $monitor->url }}" target="_blank" variant="ghost" icon="external-link" text="{{ $monitor->sortUrl }}"></ui-button>
    <ui-button href="{{ $ohDearUrl }}" target="_blank" icon-append="external-link" text="{{ __('oh-dear::lang.open_in_oh_dear') }}"></ui-button>
</ui-header>
