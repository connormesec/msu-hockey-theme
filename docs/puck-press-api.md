# Puck Press REST API & Data Shortcodes

This document covers every public endpoint and data helper in Puck Press. Use it to integrate with the API from external apps, themes, or AI agents.

---

## Base URL

```
https://{site}/wp-json/puck-press/v1
```

All endpoints are **public** (no authentication required). Responses follow this envelope:

```json
{
  "success": true,
  "data": { ... },
  "meta": { "generated_at": "2026-04-07T12:00:00+00:00" }
}
```

Errors return:

```json
{
  "success": false,
  "error": { "code": "not_found", "message": "..." }
}
```

Cache headers: `Cache-Control: max-age=60` on most endpoints, `max-age=3600` on archive/award endpoints.

---

## Endpoints

### Teams

| Method | Route | Description |
|--------|-------|-------------|
| GET | `/teams` | List all teams |
| GET | `/teams/{id}` | Get a single team by ID |

**Response fields:** `id`, `slug`, `name`, `description`, `logo_url`

#### GET `/teams/{id}`

Returns a single team object or a `not_found` error if the ID doesn't exist.

---

### Schedules

| Method | Route | Description |
|--------|-------|-------------|
| GET | `/schedules` | List all schedules |

**Response fields:** `id`, `slug`, `name`, `is_main`

---

### Games

| Method | Route | Description |
|--------|-------|-------------|
| GET | `/schedules/{id}/games` | All games for a schedule |
| GET | `/schedules/{id}/scores/recent` | Recently completed games |
| GET | `/schedules/{id}/games/upcoming` | Upcoming games |
| GET | `/schedules/{id}/games/next` | Single next game (or null) |

#### GET `/schedules/{id}/games`

| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `status` | string | `all` | `all`, `completed`, or `upcoming` |
| `team` | int | — | Filter by team ID |
| `page` | int | 1 | Page number |
| `per_page` | int | 50 | Results per page (max 100) |
| `limit` | int | — | Hard limit, overrides pagination (max 500) |

#### GET `/schedules/{id}/scores/recent`

| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `limit` | int | 5 | Max games to return (max 20) |

#### GET `/schedules/{id}/games/upcoming`

| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `limit` | int | 5 | Max games to return (max 20) |

#### Game object fields

`id`, `schedule_id`, `team_id`, `opponent_team_name`, `target_team_name`, `target_score`, `opponent_score`, `game_status`, `game_timestamp`, `game_date_day`, `game_time`, `home_or_away`, `venue`, `opponent_team_logo`, `target_team_logo`, `promo_ticket_link`, `promo_header`

---

### Record

| Method | Route | Description |
|--------|-------|-------------|
| GET | `/schedules/{id}/record` | Win/loss record for a schedule |

**Response fields:** `wins`, `losses`, `otl`, `ties`, `home_wins`, `home_losses`, `home_otl`, `away_wins`, `away_losses`, `away_otl`, `gf`, `ga`, `diff`

---

### Standings

| Method | Route | Description |
|--------|-------|-------------|
| GET | `/schedules/{id}/standings` | Division standings for a schedule |
| GET | `/teams/{id}/division-standings` | Cached division standings for a team |

#### GET `/schedules/{id}/standings`

| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `mode` | string | `conference` | `conference` or `overall` |

Returns an array of team standing objects sorted by `points` descending (points = wins*2 + OTL + ties).

#### GET `/teams/{id}/division-standings`

**Response fields:** `team_id`, `league_type`, `division_name`, `computed_at`, `standings` (array)

---

### Stats

| Method | Route | Description |
|--------|-------|-------------|
| GET | `/stats/skaters` | Skater statistics |
| GET | `/stats/goalies` | Goalie statistics |
| GET | `/stats/leaders` | Stat leaders (skaters + goalies) |

#### Shared params for `/stats/skaters` and `/stats/goalies`

| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `teams` | string | — | Comma-separated team IDs (e.g. `1,2,3`) |
| `sort` | string | `points` (skaters) / `wins` (goalies) | Field to sort by, descending |
| `page` | int | 1 | Page number |
| `per_page` | int | 50 | Results per page (max 100) |
| `limit` | int | — | Hard limit, overrides pagination (max 500) |

#### GET `/stats/leaders`

| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `teams` | string | — | Comma-separated team IDs |
| `categories` | string | — | Comma-separated stat categories (e.g. `points,assists`) |

**Response:**

```json
{
  "skaters": [ ... ],
  "goalies": [ ... ]
}
```

---

### Roster & Players

| Method | Route | Description |
|--------|-------|-------------|
| GET | `/rosters` | List all roster groups |
| GET | `/rosters/{id}/players` | All players in a roster |
| GET | `/players/{player_id}` | Single player details with stats |

**GET `/rosters` response fields:** `id`, `slug`, `name`, `is_main`

#### GET `/rosters/{id}/players`

| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `pos` | string | — | Filter by position (`G`, `F`, `D`) |

#### GET `/players/{player_id}`

| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `team_id` | int | — | Filter to a specific team |

**Response includes:** all player display fields, `team_name`, and `stats` (skater or goalie stats object, or null).

---

### Awards

| Method | Route | Description |
|--------|-------|-------------|
| GET | `/awards` | List all awards |
| GET | `/awards/{slug}/players` | Players who received an award |

#### GET `/awards`

| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `year` | string | — | Filter by year |
| `parent` | string | — | Filter by parent award name (case-insensitive) |

**Award object:** `id`, `name`, `slug`, `year`, `parent_name`, `icon_type`, `icon_value`, `sort_order`

#### GET `/awards/{slug}/players`

**Response:**

```json
{
  "award": { "id": 1, "name": "MVP", "year": "2025-26", "parent_name": "Season Awards", "icon_type": "emoji", "icon_value": "trophy" },
  "players": [
    {
      "player_name": "John Smith",
      "player_slug": "john-smith",
      "team_name": "Ice Strike",
      "position": "F",
      "headshot_url": "https://...",
      "team_logo_url": "https://...",
      "is_external": 0
    }
  ]
}
```

---

### Archives

| Method | Route | Description |
|--------|-------|-------------|
| GET | `/archives` | List available archived seasons |
| GET | `/archives/{season_key}/stats/skaters` | Archived skater stats |
| GET | `/archives/{season_key}/stats/goalies` | Archived goalie stats |
| GET | `/archives/{season_key}/scores` | Archived game scores |

#### GET `/archives`

| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `teams` | string | — | Comma-separated team IDs |

#### GET `/archives/{season_key}/stats/skaters`

| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `teams` | string | — | Comma-separated team IDs |
| `sort` | string | `points` | Field to sort by |
| `limit` | int | — | Max results |

#### GET `/archives/{season_key}/stats/goalies`

| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `teams` | string | — | Comma-separated team IDs |
| `sort` | string | `wins` | Field to sort by |
| `limit` | int | — | Max results |

#### GET `/archives/{season_key}/scores`

| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `teams` | string | — | Comma-separated team IDs |
| `limit` | int | — | Max results |

---

## Data Shortcodes (PHP Helper Class)

**Class:** `Puck_Press_Data_Shortcodes`
**File:** `includes/shortcodes/class-puck-press-data-shortcodes.php`

This class provides PHP methods for fetching and formatting sports data. All methods cache results per page load. Use it from theme templates, shortcode handlers, or any PHP context.

### Usage

```php
$data = new Puck_Press_Data_Shortcodes();
```

### Game Methods

#### `get_last_game( int $schedule_id ): ?array`

Returns the most recently completed game for a schedule, or null.

```php
$game = $data->get_last_game( 1 );
// Returns: full game row array or null
```

#### `get_next_game( int $schedule_id ): ?array`

Returns the next upcoming game. Games with null timestamps sort last.

```php
$game = $data->get_next_game( 1 );
```

#### `get_completed_games( int $schedule_id ): array`

Returns all completed games ordered by timestamp descending.

```php
$games = $data->get_completed_games( 1 );
```

#### `get_upcoming_games( int $schedule_id ): array`

Returns all upcoming games ordered by timestamp ascending (nulls last).

```php
$games = $data->get_upcoming_games( 1 );
```

### Record Methods

#### `get_record( int $schedule_id ): array`

Returns the full record array: `wins`, `losses`, `otl`, `ties`, `home_wins`, `home_losses`, `home_otl`, `away_wins`, `away_losses`, `away_otl`, `gf`, `ga`.

```php
$record = $data->get_record( 1 );
```

#### `get_streak( int $schedule_id ): string`

Calculates the current streak from most recent games. Returns a string like `W3`, `L1`, `OTL2`, or `T1`. Returns empty string if no completed games.

```php
echo $data->get_streak( 1 ); // "W3"
```

### Stat Leaders

#### `get_top_scorer( array $team_ids = [] ): ?array`

Returns the highest-scoring skater across all teams, or filtered to specific teams.

```php
$scorer = $data->get_top_scorer();           // all teams
$scorer = $data->get_top_scorer( [ 1, 2 ] ); // teams 1 and 2 only
```

#### `get_top_goalie( array $team_ids = [], string $sort = 'wins' ): ?array`

Returns the top goalie. Sort by any goalie stat field. `goals_against_average` sorts ascending (lower is better); all others sort descending.

```php
$goalie = $data->get_top_goalie();                            // best by wins
$goalie = $data->get_top_goalie( [], 'goals_against_average' ); // best by GAA
```

### Player Lookup

#### `get_player_by_lookup( string $lookup, array $team_ids = [] ): ?array`

Find a player by jersey number or partial name match.

```php
$player = $data->get_player_by_lookup( '91' );          // by number
$player = $data->get_player_by_lookup( 'Smith' );       // by name (LIKE match)
$player = $data->get_player_by_lookup( 'Smith', [ 1 ] ); // name + team filter
```

Returns player row with `team_name` included, or null.

### Team Methods

#### `get_team( int $team_id ): ?array`

Returns the full team row from `pp_teams`, or null if not found.

```php
$team = $data->get_team( 1 );
// Returns: { id, slug, name, description, logo_url, created_at }
```

### Field Extraction

These methods format raw data into display-ready strings.

#### `extract_game_field( array $game, string $field, string $date_format = 'M j, Y' ): string`

| Field | Output example | Notes |
|-------|---------------|-------|
| `date` | `Apr 5, 2026` | Custom format via 3rd param |
| `time` | `7:00 PM` | |
| `opponent` | `Canucks` | |
| `opponent_logo` | `https://...` | URL |
| `target_team` | `Bruins` | |
| `target_logo` | `https://...` | URL |
| `status` | `W 5-3` | Raw game_status value |
| `score` | `5 – 3` | Formatted with en-dash, empty if no scores |
| `venue` | `TD Garden` | |
| `location` | `Home` or `Away` | |
| `result` | `W`, `L`, `OTL`, or `T` | Derived from scores + status |
| `ticket_link` | `https://...` | URL |
| `promo_header` | `Fan Appreciation Night` | |

```php
$game = $data->get_last_game( 1 );
echo $data->extract_game_field( $game, 'opponent' );     // "Canucks"
echo $data->extract_game_field( $game, 'date', 'n/j' );  // "4/5"
echo $data->extract_game_field( $game, 'result' );        // "W"
```

#### `extract_record_field( array $record, string $field ): string`

| Field | Output example | Notes |
|-------|---------------|-------|
| `record` | `10-5-2` or `10-5-2-1T` | Ties appended only if > 0 |
| `home_record` | `5-2-1` | |
| `away_record` | `5-3-1` | |
| `diff` | `+5` or `-3` | Goal differential with sign |
| `gp` | `17` | Games played (W+L+OTL+T) |
| `win_pct` | `.667` | Points pct as .XXX |
| `points` | `22` | W*2 + OTL + T |

```php
$record = $data->get_record( 1 );
echo $data->extract_record_field( $record, 'record' );   // "10-5-2"
echo $data->extract_record_field( $record, 'win_pct' );  // ".667"
echo $data->extract_record_field( $record, 'diff' );     // "+12"
```

#### `extract_team_field( array $team, string $field ): string`

| Field | Output example | Notes |
|-------|---------------|-------|
| `name` | `Ice Strike` | |
| `slug` | `ice-strike` | |
| `logo` | `https://...` | Maps to `logo_url` column |
| `description` | `ACHA D2 team` | |

```php
$team = $data->get_team( 1 );
echo $data->extract_team_field( $team, 'name' );  // "Ice Strike"
echo $data->extract_team_field( $team, 'logo' );  // "https://example.com/logo.png"
```

#### `derive_result( array $game ): string`

Determines the result of a completed game:

- `W` — target_score > opponent_score
- `L` — target_score < opponent_score and status does NOT contain OT/SO
- `OTL` — target_score < opponent_score and status contains OT or SO
- `T` — tied score with no OT indicator
- Edge case: tied score but status starts with `W` (e.g. `W/SO`) returns `W`

### Utilities

#### `resolve_schedule_id( string $slug_or_id ): int`

Converts a schedule slug (e.g. `main-schedule`) or numeric string to an integer schedule ID. Useful when accepting shortcode attributes that could be either format.

```php
$id = $data->resolve_schedule_id( 'main-schedule' ); // returns int ID
$id = $data->resolve_schedule_id( '3' );             // returns 3
```

---

## Full Example: Building a Game Day Widget

```php
$data = new Puck_Press_Data_Shortcodes();
$schedule_id = 1;

// Next game info
$next = $data->get_next_game( $schedule_id );
if ( $next ) {
    $opponent = $data->extract_game_field( $next, 'opponent' );
    $date     = $data->extract_game_field( $next, 'date' );
    $time     = $data->extract_game_field( $next, 'time' );
    $venue    = $data->extract_game_field( $next, 'venue' );
    $location = $data->extract_game_field( $next, 'location' );
    echo "Next game: vs {$opponent} on {$date} at {$time} ({$location} - {$venue})";
}

// Current record + streak
$record = $data->get_record( $schedule_id );
echo "Record: " . $data->extract_record_field( $record, 'record' );
echo "Streak: " . $data->get_streak( $schedule_id );

// Team info + logo
$team = $data->get_team( 1 );
if ( $team ) {
    $logo = $data->extract_team_field( $team, 'logo' );
    echo '<img src="' . esc_url( $logo ) . '" alt="' . esc_attr( $team['name'] ) . '">';
}

// Top scorer
$scorer = $data->get_top_scorer();
if ( $scorer ) {
    echo "Points leader: " . $scorer['player_name'] . " (" . $scorer['points'] . " pts)";
}
```

## Full Example: Fetching from the REST API

```bash
# Get all teams
curl https://example.com/wp-json/puck-press/v1/teams

# Get a single team (includes logo_url)
curl https://example.com/wp-json/puck-press/v1/teams/1

# Get upcoming games for schedule 1
curl https://example.com/wp-json/puck-press/v1/schedules/1/games/upcoming?limit=3

# Get the next game only
curl https://example.com/wp-json/puck-press/v1/schedules/1/games/next

# Get team record
curl https://example.com/wp-json/puck-press/v1/schedules/1/record

# Get top 10 skaters sorted by goals
curl "https://example.com/wp-json/puck-press/v1/stats/skaters?sort=goals&limit=10"

# Get goalie stats for teams 1 and 2
curl "https://example.com/wp-json/puck-press/v1/stats/goalies?teams=1,2"

# Get stat leaders
curl https://example.com/wp-json/puck-press/v1/stats/leaders

# Look up a specific player
curl https://example.com/wp-json/puck-press/v1/players/john-smith

# Get division standings
curl "https://example.com/wp-json/puck-press/v1/schedules/1/standings?mode=conference"

# Get awards for a specific year
curl "https://example.com/wp-json/puck-press/v1/awards?year=2025-26"

# Get archived stats from a past season
curl "https://example.com/wp-json/puck-press/v1/archives/2024-25/stats/skaters?sort=points&limit=5"
```

---

## Quick Reference Table

| Method | Route | Key Params |
|--------|-------|------------|
| GET | `/teams` | — |
| GET | `/teams/{id}` | — |
| GET | `/schedules` | — |
| GET | `/schedules/{id}/games` | `status`, `team`, `page`, `per_page`, `limit` |
| GET | `/schedules/{id}/scores/recent` | `limit` |
| GET | `/schedules/{id}/games/upcoming` | `limit` |
| GET | `/schedules/{id}/games/next` | — |
| GET | `/schedules/{id}/record` | — |
| GET | `/schedules/{id}/standings` | `mode` |
| GET | `/teams/{id}/division-standings` | — |
| GET | `/stats/skaters` | `teams`, `sort`, `page`, `per_page`, `limit` |
| GET | `/stats/goalies` | `teams`, `sort`, `page`, `per_page`, `limit` |
| GET | `/stats/leaders` | `teams`, `categories` |
| GET | `/rosters` | — |
| GET | `/rosters/{id}/players` | `pos` |
| GET | `/players/{player_id}` | `team_id` |
| GET | `/awards` | `year`, `parent` |
| GET | `/awards/{slug}/players` | — |
| GET | `/archives` | `teams` |
| GET | `/archives/{key}/stats/skaters` | `teams`, `sort`, `limit` |
| GET | `/archives/{key}/stats/goalies` | `teams`, `sort`, `limit` |
| GET | `/archives/{key}/scores` | `teams`, `limit` |
