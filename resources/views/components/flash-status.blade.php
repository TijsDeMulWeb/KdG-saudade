@if(session('status'))
    <flux:callout icon="check-circle" class="mb-4" role="status">
        <flux:callout.text>{{ session('status') }}</flux:callout.text>
    </flux:callout>
@endif
