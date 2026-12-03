<?php

use App\Calendar\HostResolver;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->travelTo(Carbon::parse('2026-12-03 07:00'));

    $this->user = User::factory()->create();

    $this->mock(HostResolver::class)->shouldReceive('resolve')->andReturnUsing(fn (string $host) => match ($host) {
        'calendar.example.com' => ['93.184.216.34'],
        'internal.example.com' => ['10.0.0.5'],
        default => [$host],
    });

    Http::preventStrayRequests();
});

function calendar(string ...$events): string
{
    $body = collect($events)
        ->map(fn (string $event, int $index) => "BEGIN:VEVENT\r\nUID:{$index}@test\r\nDTSTAMP:20261201T000000Z\r\n".str_replace("\n", "\r\n", $event)."\r\nEND:VEVENT")
        ->implode("\r\n");

    return "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//test//EN\r\n{$body}\r\nEND:VCALENDAR\r\n";
}

it('links a calendar and stores busy periods in local time', function () {
    Http::fake(['calendar.example.com/*' => Http::response(calendar(
        "DTSTART:20261204T090000Z\nDTEND:20261204T100000Z",
        "DTSTART:20261205T090000Z\nDTEND:20261205T100000Z\nTRANSP:TRANSPARENT",
        "DTSTART:20261206T090000Z\nDTEND:20261206T100000Z\nSTATUS:CANCELLED",
    ))]);

    $this->actingAs($this->user)
        ->put(route('calendarFeeds.update'), ['ics_url' => 'webcal://calendar.example.com/me.ics'])
        ->assertRedirect(route('availability.index'));

    $period = $this->user->busyPeriods()->sole();

    expect($period->starts_at->toDateTimeString())->toBe('2026-12-04 10:00:00')
        ->and($this->user->refresh()->ics_synced_at)->not->toBeNull()
        ->and($this->user->ics_error)->toBeNull()
        ->and($this->user->getRawOriginal('ics_url'))->not->toContain('calendar.example.com');
});

it('expands recurring and all day events within the window', function () {
    Http::fake(['*' => Http::response(calendar(
        "DTSTART;TZID=Europe/Brussels:20261101T180000\nDTEND;TZID=Europe/Brussels:20261101T200000\nRRULE:FREQ=WEEKLY",
        'DTSTART;VALUE=DATE:20261208',
    ))]);

    $this->actingAs($this->user)->put(route('calendarFeeds.update'), ['ics_url' => 'https://calendar.example.com/me.ics']);

    expect($this->user->busyPeriods()->orderBy('starts_at')->get()->map(fn ($period) => $period->starts_at->toDateTimeString())->all())
        ->toBe(['2026-12-06 18:00:00', '2026-12-08 00:00:00', '2026-12-13 18:00:00']);
});

it('rejects links that are not public https', function (string $url) {
    $this->actingAs($this->user)
        ->put(route('calendarFeeds.update'), ['ics_url' => $url])
        ->assertSessionHasErrors('ics_url');

    expect($this->user->refresh()->ics_url)->toBeNull();
})->with([
    'http://calendar.example.com/me.ics',
    'file:///etc/passwd',
    'https://user:secret@calendar.example.com/me.ics',
    'https://calendar.example.com:8080/me.ics',
]);

it('never requests private addresses', function (string $url) {
    Http::fake();

    $this->actingAs($this->user)->put(route('calendarFeeds.update'), ['ics_url' => $url]);

    Http::assertNothingSent();
    expect($this->user->refresh()->ics_error)->not->toBeNull();
})->with([
    'https://127.0.0.1/me.ics',
    'https://[::1]/me.ics',
    'https://169.254.169.254/latest',
    'https://100.64.0.1/me.ics',
    'https://internal.example.com/me.ics',
]);

it('checks redirect targets too', function () {
    Http::fake(['calendar.example.com/*' => Http::response('', 302, ['Location' => 'https://internal.example.com/secret'])]);

    $this->actingAs($this->user)->put(route('calendarFeeds.update'), ['ics_url' => 'https://calendar.example.com/me.ics']);

    Http::assertSentCount(1);
    expect($this->user->refresh()->ics_error)->not->toBeNull();
});

it('keeps earlier busy periods when a refresh fails', function () {
    Http::fake(['*' => Http::response('<html>nope</html>')]);

    $this->user->forceFill(['ics_url' => 'https://calendar.example.com/me.ics'])->save();
    $this->user->busyPeriods()->create(['starts_at' => '2026-12-04 08:00', 'ends_at' => '2026-12-04 12:00']);

    $this->actingAs($this->user)->post(route('calendarFeeds.refresh'));

    expect($this->user->busyPeriods()->count())->toBe(1)
        ->and($this->user->refresh()->ics_error)->not->toBeNull();
});

it('removes the link and its busy periods', function () {
    $this->user->forceFill(['ics_url' => 'https://calendar.example.com/me.ics'])->save();
    $this->user->busyPeriods()->create(['starts_at' => '2026-12-04 08:00', 'ends_at' => '2026-12-04 12:00']);

    $this->actingAs($this->user)->delete(route('calendarFeeds.destroy'));

    expect($this->user->refresh()->ics_url)->toBeNull()
        ->and($this->user->busyPeriods()->count())->toBe(0);
});

it('syncs every linked calendar from the command', function () {
    Http::fake(['*' => Http::response(calendar("DTSTART:20261204T090000Z\nDTEND:20261204T100000Z"))]);

    $this->user->forceFill(['ics_url' => 'https://calendar.example.com/me.ics'])->save();
    $withoutFeed = User::factory()->create();

    $this->artisan('sync-calendar-feeds')->assertSuccessful();

    expect($this->user->busyPeriods()->count())->toBe(1)
        ->and($withoutFeed->busyPeriods()->count())->toBe(0);
});
