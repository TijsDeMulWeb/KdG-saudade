# Saudade prototype design

## Intent

Saudade turns "we should meet up sometime" into an actual plan. It checks friends' availability, learns what they like and suggests a time, a place and a group that is free.

This version is a fully working prototype for the KdG Plug & Play lab jury. Nothing in the demo path is faked. The jury must see two things:

1. Why users open the app: a group of friends gets a concrete plan in a few taps.
2. Why businesses pay: venues and organisers on a paid plan get their events into those plans and see the results in a dashboard.

Users: students and young adults up to about 40. Paying side: cafés, venues, independent artists, event organisers and student associations.

## Goals

- Every feature below works end to end with real data stored in the database.
- The user side is mobile-first (installable as a PWA), the venue dashboard is desktop-first.
- The app is in English and Dutch. A visitor gets their browser language and can switch; messages are written in the language of whoever receives them. Content typed by venues and people stays as written, and the Filament admin stays English.
- Realistic seed data (Antwerp venues, users, groups, events) so a fresh install is demo-ready.

## Non-goals

- Real payments. Plans are chosen and activated without a checkout.
- Google/Outlook OAuth calendar sync. ICS links cover it.
- Machine learning. Suggestions use transparent rule-based scoring.
- Native mobile apps.
- Languages beyond English and Dutch.
- A social feed, follower or following counts, likes, comments and free posts. Saudade is about less screen time.

## Anti-goals

- Half-working screens or hardcoded demo data in views.
- Suggestions the jury can't understand. Every suggestion shows why it was picked.

## Decisions

| Topic | Decision |
|---|---|
| Stack | Laravel 13, Livewire starter kit (Livewire 4, Fortify, Flux), Tailwind 4, Pest, Herd |
| Approach | Hybrid (C): starter kit for auth and settings. Own pages via CRUD controllers, Form Requests, policies and Blade views. Livewire for interactive parts: swiping, availability grid, map filters, RSVP, dashboard charts |
| Roles | `spatie/laravel-permission`: `user`, `venue`, `admin`. Feature access via permissions checked in policies |
| Platform admin | Filament |
| Availability | ICS link plus manual edits. Shown as green, yellow or red per slot |
| Venue plans | Standard (free), Simple (€44.95), Plus (€89.95). Activated without payment |
| User plans | Standard (free), Premium (€4.95): no promoted suggestions. Activated without payment |
| Suggestions | Rule-based scoring with a "why this suggestion" explanation |
| Map | MapLibre with our own light and dark style, OpenFreeMap tiles (no key) |
| Extras | Discovery map, badges and shared albums are all in scope |

## Approaches considered

- **A. Livewire full-page components everywhere.** Fastest, but bypasses CRUD controllers and Form Requests. Rejected.
- **B. Blank Laravel, controllers only, Livewire for widgets.** Fits the conventions, but rebuilds auth for no demo value. Rejected.
- **C. Hybrid.** Picked: starter kit for what the jury doesn't see, our conventions for everything we write.

## Features

### Accounts and roles

Registration asks whether you're a person or a venue/organiser. Persons get the `user` role, venues get `venue` and fill in a venue profile. Admins are seeded. A user has a unique username used to find people. Accounts are private by default and can be made public.

### Following

- People follow each other, as on Instagram. Following a private account needs approval, a public account is followed immediately. Switching to public approves waiting requests.
- Two people who follow each other are **friends**. Availability, groups and invites only work between friends, so a stranger following a public account never sees when that person is free.
- The personal invite link is the profile URL (`/{username}`, with reserved words that can't be a username) with a follow button. Nobody is connected automatically.
- You can unfollow, cancel a request, decline one and remove a follower.

### Profiles and search

- Every person has a profile page with photo, bio, badges and photos. No follower or following counts. Non-followers of a private account see only name, photo and bio.
- Your own followers and following lists are visible only to you.
- A search tab shows results while typing, on name and username, plus suggested people based on who you follow.

### Groups

- Groups ("Kot Antwerpen") contain 2 to 12 people. The creator adds friends and manages members.

### Availability

- Time is split into slots: morning (08–12), afternoon (12–18), evening (18–24), for the next 14 days.
- A user can paste an ICS URL. An Artisan command, scheduled every 15 minutes, fetches each feed and stores busy periods. Users can also trigger a refresh.
- Per slot: **red** when a busy period covers more than half of it, **yellow** when partly busy, **green** when free. Manual overrides (free, maybe, busy) win over the feed.
- A group view shows the slot grid with per-slot counts of free members.

### Interests and swiping

- Categories (quiz, live music, theatre, brunch, sports, climbing, cinema, exhibitions, ...) are a lookup table.
- Idea cards belong to a category. Swiping right or left stores a swipe and updates the user's score per category.
- New users swipe a short deck during onboarding.

### Venues and events

- A venue profile has a name, description, address, location (picked on a map, no external geocoding), categories and photos.
- Venues create events: title, category, start and end, price, capacity, optional group offer ("4+ people: free bitterballen", Plus only).

### Plans

| Plan | For | Gives |
|---|---|---|
| Standard | venues | Profile, events, appears in suggestions on merit only |
| Simple | venues | Boost in suggestions with a "Promoted" label, basic stats (shown, invited, accepted) |
| Plus | venues | Stronger boost, featured on the discovery map, group offers, extended stats (per day, per age group, conversion) |
| Standard | users | Everything, including promoted suggestions |
| Premium | users | No promoted suggestions or featured map pins |

Plans are a lookup table. Switching plans takes effect immediately.

### Suggestions

For a group, the engine:

1. Finds slots where at least 2 members (the requester included) are green, preferring more members.
2. Collects candidate events in those slots, plus open venues for the categories the group likes.
3. Scores each candidate: group preference for the category × share of free members × distance factor (from members' home area) + plan boost (Simple, Plus). For Premium users the boost is ignored and nothing is labelled promoted: paying venues compete on merit only.
4. Shows the top 3 with an explanation ("4 of 5 are free, the group likes quizzes, 1.2 km away, promoted").

Every shown suggestion logs an impression for venue stats.

### Invites

- One tap on a suggestion creates an invite: time, place, event, group members who are free.
- Members accept or decline (Livewire). The invite shows who is coming.
- Notifications via database (in-app bell) and mail.

### Discovery map

A map with venues and upcoming events nearby, filtered by category. Plus venues get a highlighted pin and are listed first, unless the viewer is Premium.

### Check-in and badges

- During an accepted meetup, members check in (only within the event's time window).
- Badges are a lookup table with rules, for example "First plan", "Planner (5 meetups organised)", "Always there (5 check-ins)", "Explorer (5 categories)". Awarded by listeners on invite, accept and check-in events.

### Shared albums

After a meetup starts, attendees can upload photos to its album. Every attendee sees it. Stored on the public disk.

### Venue dashboard

Desktop-first Livewire dashboard: events, plan, impressions, invites and accepts per event, conversion, and for Plus the per-day and per-age-group charts.

### Platform admin

Filament panel for admins: users, venues, categories, idea cards, plans and badges.

## Visual design

A Belgian beer coaster: a plan is written down, so it is on. Pressed pulp board, two printed inks (teal from the logo, signal red for actions) and ballpoint blue for who is coming. Alfa Slab One for headings, Source Sans 3 for text, handwriting only on the coaster. The coaster itself is reserved for a plan that is on, so the app does not turn into a café theme. The venue dashboard shares the colours but stays calm.

## Data rules

No `enum` or `json` columns. Lookup tables for categories, plans, badges, availability statuses and invite statuses. Pivot tables for group members, venue categories and badge awards.

## Calls left to the builder

- Chart library for the dashboard.
- Distance factor formula and boost weights, as long as they are documented next to the scoring code.
- Seed data content.
