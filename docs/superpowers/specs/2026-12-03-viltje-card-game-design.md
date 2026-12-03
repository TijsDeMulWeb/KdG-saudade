# Viltje: a card game for friends at the same table

## Intent

Friends who are together can play a short card game in the app. It only works when you are physically near each other and in the same group, so it adds something to meeting up instead of replacing it.

## Goals

- An original shedding card game in the genre of Uno, with our own name, cards and look (beer coasters).
- A game is started from a group page. Only members of that group can join.
- Joining requires being within 300 m of the person who started the table, checked with the browser's GPS.
- 2 to 6 players, turn based.

## Non-goals

- Playing against the computer.
- Scores or rankings across games.
- Other games.
- Bluetooth. Browsers can't discover nearby phones, and iOS has no Web Bluetooth.

## Anti-goals

- Strangers nearby seeing or joining a table.
- Storing anyone's location history. Positions live on the table only while it is open.
- A wrong "too far" result because of bad GPS. Low accuracy gives a retry message instead.

## Approaches

- **Polling (picked).** Livewire `wire:poll` every 1.5 s. Turn based play doesn't need more, and it needs no extra server.
- **Reverb websockets.** Instant updates, but an extra process to run for the demo. Not worth it for a turn based game.
- **QR code to join.** Most reliable proof of proximity, but the user picked GPS.

## Rules

- Deck: 4 colours, numbers 0 to 9, plus Skip, Reverse, +2, Pick colour and Pick colour +4. Own card "Round": everyone else draws one.
- Each player gets 7 cards. Play a card that matches the colour or the number or symbol of the top card, or draw one.
- With one card left you tap "Last!". If another player calls you out before your next turn, you draw 2.
- First player without cards wins.

## Proximity

- Starting or joining asks the browser for a position (`navigator.geolocation`, HTTPS through Herd).
- The host's position is stored on the game. A joiner must be within 300 m (haversine, `App\Suggestions\Coordinates`).
- Accuracy worse than 300 m is refused with a "try again, preferably near a window" message.
- Location is checked at start and join only, not during play. Columns are cleared when the game ends.

## Data

No json or enum columns.

- `card_types`: lookup table (colour, value, kind).
- `games`: group, host, host latitude and longitude, status, current player, direction, chosen colour, timestamps.
- `game_players`: game, user, seat, called last.
- `game_cards`: game, card type, location (pile, hand, discard), owning player, position.

## Builder's calls

- Exact visuals of the cards within the beer coaster style.
- Copy in English and Dutch.
- How long an abandoned table stays open.
