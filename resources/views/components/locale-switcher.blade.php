<form method="POST" action="{{ route('locale.update') }}" {{ $attributes->class('inline-flex gap-1') }} aria-label="{{ __('Language') }}">
    @csrf
    @method('PUT')

    @foreach (App\Enums\Locale::cases() as $locale)
        <button
            type="submit"
            name="locale"
            value="{{ $locale->value }}"
            lang="{{ $locale->value }}"
            title="{{ $locale->label() }}"
            @class([
                'min-h-9 min-w-11 cursor-pointer rounded border-2 px-2 text-sm font-bold uppercase',
                'border-signal bg-signal text-white' => app()->getLocale() === $locale->value,
                'border-current/30' => app()->getLocale() !== $locale->value,
            ])
            @if (app()->getLocale() === $locale->value) aria-current="true" @endif
        >{{ $locale->value }}</button>
    @endforeach
</form>
