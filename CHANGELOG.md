# Changelog

All notable changes to `digitonic/drawhouse-sdk`. Versions follow [semver](https://semver.org).

## 1.8.0 — 2026-12-15

No cases are removed. A `match` over these enums without a `default` needs arms for the new cases.

- **Prize types and categories the live API sends**: `PrizeType` gains `INSTANT_PHYSICAL_NO_VAT`, `INSTANT_VOUCHER` and `INSTANT_VOUCHER_VAT`; `PrizeCategory` gains `PHYSICAL_NO_VAT` and `VOUCHER_VAT`; `InstantWinPrizeType` gains `INSTANT_PHYSICAL_NO_VAT` and `INSTANT_VOUCHER_VAT`. They parsed as null before, so instant-win cars, holidays, gold bars and vouchers had no type. DrawHouse confirmed the full lists in December 2026; the VAT variants differ only in tax treatment at settlement.
- **`INSTANT_*` types are no longer deprecated**: they are what DrawHouse send. `PrizeType::isLegacy()` is deprecated instead; use `isInstant()`.

## 1.7.0 — 2026-12-04

No breaking changes: the new constructor parameters are optional and come before `$raw`.

- **Edition SEO and content on the live feed**: `LiveEdition` now reads `seoTitle` and `seoDescription` (the prize-draw page's `<title>` and meta description, null until DrawHouse write them; blank counts as not written), `revealMechanic` (kept as a string: `SCAN`, `SCRATCH`, `SPIN`, …), `state`, `isDefault`, the edition's own `images` (as `ImageSet`s, keyed by surface, such as `promo`), `createdAt` and `updatedAt`. New `LiveEdition::hasSeo()`. `description` was already read; it is the page's product description, in Markdown.
- **Catalogue editions**: `Edition` reads `description`, `seoTitle` and `seoDescription` when the games catalogue sends them. It does not at present, so they are null there until DrawHouse add them; read them from the live feed meanwhile.

## 1.6.1 — 2026-11-18

Fixes the cash-alternative rule from 1.6.0 to match DrawHouse's own prize-draw pages (`resolveDrawCashAlternative` in their front end), so a partner shows the same figure as the brand's site.

- **Main draw prize only:** `Prize::cashAlternative()` and `LivePrize::cashAlternative()` now return null for an instant prize. 1.6.0 gave instant-win cars a cash alternative that DrawHouse never shows.
- **Vouchers count:** the categories are `PHYSICAL`, `PHYSICAL_NO_VAT`, `VOUCHER` and `VOUCHER_VAT` (`CashAlternative::CATEGORIES`). 1.6.0 left vouchers out, though DrawHouse shows them (a £100 voucher at 80% shows "£80 cash alternative").
- **Any percentage above 0** counts. 1.6.0 also refused anything over 100, which DrawHouse does not.
- **Rounding:** to the penny first, then down to whole pounds, as DrawHouse does.
- **New `LiveDraw::cashAlternative($percentage)` and `CashAlternative::forDraw($prizes, $percentage)`:** the first `DRAW` prize's figure, as DrawHouse picks it. Prefer the live feed's prizes: they carry the brand edition's category, which can differ from the base game's (a prize the base game lists as `CASH` that an edition overrides as `PHYSICAL`).

## 1.6.0 — 2026-11-18

No breaking changes.

- **Cash alternatives**: `Prize::cashAlternative()` and `LivePrize::cashAlternative()` take the game's `physicalToCashPercentage`, and `Game::cashAlternative($prize)` applies the game's own. The rule lives in `Support\CashAlternative::for()`: the percentage of the prize's value, rounded down to whole pounds, for categories starting with `PHYSICAL` (including `PHYSICAL_NO_VAT`, read from the raw category); null for vouchers, cash, site credit, a missing value or a percentage outside 0–100. DrawHouse states no per-prize figure.

## 1.5.0 — 2026-11-03

No breaking changes: the new `PlayerData` parameter is optional and comes before `$raw`.

- **`checkout.initiated` webhook event**: sent when a player opens checkout. `WebhookEventType::CHECKOUT_INITIATED` can be subscribed to, and `WebhookEvent::checkoutInitiated()` returns `CheckoutInitiatedData` (`playerId`, `intentId`, `gameId`, `gameName`, `roundId`, `editionId`, `quantity`, `amount`, `currency`, `payStepShown`). DrawHouse send no abandonment event, and `intentId` does not appear on `ticket.purchased`.
- **Exclusion on player events**: `PlayerData::$exclusion` reads the new `exclusion` block on `player.registered` and `player.updated` as `PlayerExclusion` (`active`, `kind`, `until`, `forever`), with `isInForceAt()`, `isSelfExclusion()` and `isTimeout()`. New enum `ExclusionKind` (`SELF_EXCLUSION`, `TIMEOUT`). On a payload without the block every field is null.

## 1.4.0 — 2026-11-03

- **Consent write-back** (`PATCH /v2/partners/players/{id}/consents`): `setPlayerConsents()` sets any of `email`, `sms` and `partnerOffers` on one player, sending only the flags passed, and returns the updated `PlayerDetail`. Throws `InvalidArgumentException` when no flag is passed and `NotFoundException` for a player that is not yours. Like the other writes it is never retried automatically.

## 1.3.0 — 2026-10-21

Targets version **1.4** of the DrawHouse Partner API (published 21 October 2026). No breaking changes: new constructor parameters on existing DTOs are optional and come before `$raw`.

- **Activity webhook events**: `ticket.purchased`, `instant_win.revealed`, `wallet.credited`, `wallet.debited` and `draw.won` on `WebhookEventType`. They can be subscribed to, and `WebhookEvent` types their payloads as `TicketPurchasedData`, `InstantWinData`, `WalletMovementData` (with `WalletMovementReference`) and `DrawWonData`. Accessors: `ticketPurchased()`, `instantWin()`, `walletMovement()` with `isWalletCredit()`, and `drawWon()`. New enums: `InstantWinPrizeType`, `WalletMovementKind` and `PrizeFulfilment`.
- **Tickets feed** (`GET /v2/partners/tickets`): `ticketsPage()` and `allTickets()`, with the `TicketsQuery` filter builder. Returns `PartnerTicket` with `TicketAttribution` and `RaffleOutcome`, and the `TicketStatus`, `TicketPaymentStatus`, `TicketType` and `TicketPaymentType` enums.
- **Per-draw tickets are paged**: `GET /v2/games/tickets` is offset-paged since v1.4. **`tickets()` now follows the pages and returns every ticket; before, it silently returned only the first 1,000.** New `gameTicketsPage()` returns one page (`GameTicketsPage`, with `total`). `tickets()` is deprecated in favour of the feed.
- **Money feed** (`GET /v2/partners/transactions`, `/v2/partners/players/{id}/transactions`): `transactionsPage()`, `allTransactions()`, `playerTransactionsPage()` and `allPlayerTransactions()`, with the `TransactionsQuery` builder. Returns `MoneyEvent`, with `isSettled()` applying DrawHouse's settled-row rules, and the `MoneyKind` enum.
- **Daily metrics** (`GET /v2/partners/metrics/daily`): `dailyMetrics()` returns per-day `DailyMetricsRow`s, optionally grouped by source or edition (`MetricsGroupBy`, `MetricsTimezone`).
- **Players feed**: `Activity::$firstDepositValue`, `Lifetime::$netRevenue` and `PlayerDetail::$balances` (`WalletBalances`: `cash`, `siteCredit`).
- **Docs**:
  - `/login` is enveloped since v1.4; `login()` already accepted both shapes.
  - The webhook retry schedule is documented.
  - Winners arrive as `draw.won` rather than being pulled.
- **Fixtures command**: `drawhouse:fixtures` also records the tickets feed, the money feed and daily metrics.

## 1.2.0 — 2026-10-20

- **Laravel 13 apps on Saloon's Laravel plugin v5**: `saloonphp/laravel-plugin` now accepts `^4.0|^5.0`. Nothing in `src/` uses the plugin; it is only needed by the test suite, and by apps that fake requests with `Saloon::fake()`.
- **`TokenStore::accessTokenExpiry()`**: when the cached access token lapses (the API's expiry less the buffer), or null when none is cached. For health checks and dashboards; it is cleared with the other token keys by `forgetTokens()`.

## 1.1.0 — 2026-10-19

Adds DrawHouse partner webhooks.

- **Endpoint management** (`/v2/partners/webhooks`): `webhooks()`, `webhook()`, `createWebhook()`, `updateWebhook()` (sends only the changed fields), `deleteWebhook()`, `testWebhook()`, `rotateWebhookSecret()`, `webhookDeliveriesPage()` and `allWebhookDeliveries()` (a `LazyCollection` that follows `nextCursor`). DTOs: `WebhookEndpoint`, `WebhookEndpointWithSecret` (the secret is kept out of debug output), `WebhookDelivery`, `WebhookDeliveriesPage`.
- **Events**: `WebhookEvent` with typed `data`: `RoundStateChangedData` (with `WebhookEdition`), `PlayerData` (reusing the players-feed `Suppression`, `Consents` and `AccountStatus`, plus `changes`) and `PingData`. Enums `WebhookEventType`, `WebhookDeliveryStatus` and `PlayerChange`.
- **Signature verification**: `WebhookVerifier` checks `X-DrawHouse-Signature` (`HMAC-SHA256(secret, t + "." + body)`, compared with `hash_equals`), accepts several secrets for rotations, enforces a configurable timestamp tolerance (default 5 minutes) and throws `WebhookVerificationException` with a `reason`. `event()` verifies and parses in one call. It can be resolved from the container using the new `drawhouse.webhooks` config.
- **Errors**: HTTP 503 is now a retryable `ServerException`, for the webhook routes' "secret storage unavailable". The games and live-draw reads, which already retry a 500 once, now retry a 503 once too; webhook writes are never retried automatically.
- **Ops command**: `drawhouse:webhooks` lists, registers, pings and rotates endpoints and shows the delivery log.
- `Parse::enum()` now matches an exact value before the upper-snake form, so lowercase wire values parse.

## 1.0.0 — 2026-10-13

Initial release. Targets version **1.2** of the DrawHouse Partner API. Released under the MIT licence.

- **Auth**: `login()`, `refreshAccessToken()`, `forgetTokens()`. Tokens are cached; `401 → refresh → retry`, and a failed refresh (including `422`) falls back to a fresh login. Login 400 / 401 / 403 and refresh 400 / 422 are distinguished, with `AuthenticationException::isAccountBlocked()` / `isRefreshTokenExpired()`.
- **Partner profile**: `me()` → `Partner` (with `isLive()`), and `affiliateId()`, cached after the first call or read from config.
- **Players feed** (`GET /v2/partners/players`, `/{id}`): `playersPage()`, `allPlayers()` (a `LazyCollection` that follows `nextCursor`), `player()`, the `PlayersQuery` filter builder, and `PlayerDetail` with typed `Attribution`, `Activity`, `Suppression`, `Consents` and `Lifetime`. `isTimedOutAt()`, `effectiveStatusAt()` and `isContactableAt()` evaluate `TIMED_OUT`, which DrawHouse compute at read time.
- **Daily reports**: `dailyReports()` (cumulative snapshots, days or weeks), `dailyReportDeltas()` / `DailyReport::deltaFrom()` for per-day activity, and `utms()` for the UTM breakdown.
- **Games**: `games()` and `allGames()` (paginates until an empty page).
- **Live draws**: `liveDraws()` and `liveDraw()` → `LiveDraw`, with `countdownTarget()` / `secondsUntilDraw()`.
- **Tickets and balances**: `tickets()` and `balances()`.
- **Errors**: every failure is a `DrawHouseException`: `InvalidRequestException` (400 / 7), `PartnerNotLiveException` (403 `partner_not_live`), `NotFoundException` (404), `ServerException` (500 / 3, retried once) or `AuthenticationException`.
- **Opt-in commands**: `drawhouse:smoke` for a live check, and `drawhouse:fixtures --record` / `--check` to record redacted response shapes or compare the live API against them. Neither is run by tests or schedulers.

### Deprecated

- `players()` (`GET /v2/partners/reports/players`): still works, but has no paging, status, attribution or consent data. Use the players feed.
- `PrizeType::INSTANT_CASH`, `INSTANT_SITE_CREDIT`, `INSTANT_PHYSICAL`: v1.2 documents only `DRAW` and `INSTANT`, with the kind in `Prize::$category`. The cases remain so these values still parse.
