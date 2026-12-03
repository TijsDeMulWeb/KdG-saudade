<?php

use App\Enums\RsvpStatus;
use App\Models\Invite;
use App\Models\MeetupPhoto;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $this->user = User::factory()->create();
    $this->friend = User::factory()->create();
    $this->invite = Invite::factory()->by($this->user)->inviting($this->friend, RsvpStatus::Accepted)->happeningNow()->create();
});

function uploadTo(Invite $invite, User $user)
{
    return test()->actingAs($user)->post(route('meetupPhotos.store', $invite), ['photo' => UploadedFile::fake()->image('night.jpg', 2400, 1200)]);
}

it('lets attendees share photos once the meetup started', function () {
    uploadTo($this->invite, $this->friend)->assertRedirect();

    $photo = MeetupPhoto::sole();
    Storage::disk('public')->assertExists($photo->path);
    expect(getimagesizefromstring(Storage::disk('public')->get($photo->path))[0])->toBe(1600);

    $this->actingAs($this->user)->get(route('invites.show', $this->invite))->assertSee($photo->url());
});

it('keeps the album shut before the start and for others', function () {
    $later = Invite::factory()->by($this->user)->inviting($this->friend, RsvpStatus::Accepted)->create();
    uploadTo($later, $this->friend)->assertForbidden();

    uploadTo($this->invite, User::factory()->create())->assertForbidden();

    $declined = User::factory()->create();
    $this->invite->invitees()->create(['user_id' => $declined->id, 'invite_status_id' => RsvpStatus::Declined->status()->id]);
    uploadTo($this->invite, $declined)->assertForbidden();
});

it('shows a photo on a profile only when its uploader chooses to', function () {
    uploadTo($this->invite, $this->friend);
    $photo = MeetupPhoto::sole();
    $this->friend->update(['is_private' => false]);

    $this->actingAs($this->user)->get(route('people.show', $this->friend))->assertDontSee($photo->url());
    $this->actingAs($this->user)->patch(route('meetupPhotos.update', $photo), ['on_profile' => 1])->assertForbidden();
    $this->actingAs($this->friend)->patch(route('meetupPhotos.update', $photo), ['on_profile' => 1])->assertRedirect();
    $this->actingAs($this->user)->get(route('people.show', $this->friend))->assertSee($photo->url());
});

it('lets the uploader and organizer delete, removing the file', function () {
    uploadTo($this->invite, $this->friend);
    $photo = MeetupPhoto::sole();
    $other = User::factory()->create();
    $this->invite->invitees()->create(['user_id' => $other->id, 'invite_status_id' => RsvpStatus::Accepted->status()->id]);

    $this->actingAs($other)->delete(route('meetupPhotos.destroy', $photo))->assertForbidden();
    $this->actingAs($this->user)->delete(route('meetupPhotos.destroy', $photo))->assertRedirect();

    Storage::disk('public')->assertMissing($photo->path);
});

it('keeps past meetups when the organizer deletes their account, but not their photos', function () {
    uploadTo($this->invite, $this->user);
    uploadTo($this->invite, $this->friend);
    $upcoming = Invite::factory()->by($this->user)->create();
    [$own, $theirs] = MeetupPhoto::orderBy('id')->get()->all();

    $this->user->delete();

    expect(Invite::find($upcoming->id))->toBeNull()
        ->and($this->invite->fresh()->organizerName())->toBe('Someone who left');
    Storage::disk('public')->assertMissing($own->path);
    Storage::disk('public')->assertExists($theirs->path);

    $this->actingAs($this->friend)->get(route('invites.show', $this->invite))->assertOk()->assertSee('Someone who left');
});
