<div class="mb-8">
    @if (! $check->enabled)
        <ui-alert variant="default" heading="{{ $check->label() }}" text="{{ __('oh-dear::lang.check_not_enabled') }}" :live="false"></ui-alert>
    @elseif (! $check->hasRun())
        <ui-alert variant="default" heading="{{ $check->label() }}" text="{{ __('oh-dear::lang.check_not_run') }}" :live="false"></ui-alert>
    @else
        <ui-alert variant="{{ $check->alertVariant() }}" heading="{{ $check->label() }}" text="{{ $check->lastChecked() }}" :live="false"></ui-alert>
    @endif
</div>
