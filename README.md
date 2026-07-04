# Osilion

**A browser strategy MMO I built solo in 2012. Released as-is, for the players who asked.**

Osilion was a real-time, multiplayer strategy game that ran in 2012-2013, both standalone (on
osilion.com) and embedded as a Facebook app.
You grew a village, managed an economy, trained troops, joined alliances, scouted and fought
other players across persistent worlds. I wrote all of the code; [Oscar Celestini](https://linktr.ee/oscarcelestini) did the art and
Francesco Cutugno worked on game balancing.

Some of the old players asked me, years later, if I would share the source. So here it is,
archived exactly as it was. This is 2012 PHP: procedural, pre-modern, written by a younger me in
the evenings. I am not pretending it is how I write today. I am keeping it because of what it was,
not how it reads.

Original site: `osilion.com` (offline). The Facebook page is still up:
https://www.facebook.com/Osilion

## Screenshots

| | |
|---|---|
| ![Landing](docs/screenshots/01-landing.jpg) | ![Village](docs/screenshots/02-village.jpg) |
| The landing page (pre-registration, scheduled world launches) | A village: isometric, resource bars, build queues |
| ![Developed village](docs/screenshots/03-village-developed.jpg) | ![World map](docs/screenshots/07-world-map.jpg) |
| A mature village (buildings at level 25-42) | The world map: terrain, oases, neighbours |
| ![Troop training](docs/screenshots/04-troop-training.jpg) | ![Battle report](docs/screenshots/05-battle-report.jpg) |
| Troop training with research queues | A battle report: per-unit losses, traps, wall damage |
| ![Alliances](docs/screenshots/06-alliances.jpg) | ![World launch](docs/screenshots/08-world-launch.jpg) |
| Alliance rankings (a live, social world) | A world launch banner (configurable speed) |

## Why I built it

Part of it was a challenge to myself. Travian looked like one of those giant projects that needs a
large team to exist at all: an economy, real-time simulation, combat, alliances, payments, the
lot. I wanted to know how close one person could get on his own. Looking back at what shipped, a
live world with real players and a paying community, I think I went well past "close", and I am
happy with that.

The other part was design. I did not want to clone Travian. I liked the genre but disliked two things about it: it rewarded
**paying** and it rewarded **being online 24/7** more than it rewarded playing well. Osilion was my
answer to that.

- **Long build queues by design.** Paying bought you a few more hours of queued autonomy, so you
  did not have to wake up at 3am to start the next building. It bought you *time and convenience*,
  not power. It did not let you win by spending.
- **A less punishing online curve**, so the person who logged in twice a day could still compete
  with the person glued to the screen.
- **A population curve that refuses a dominant strategy.** I could have made the math simple, but
  production scaling linearly with population gives a degenerate optimum: max your population and you
  win without playing. Since population is what you convert into army, keeping it maxed for resources
  means no army, and dumping it into army starves production. The non-linear curve creates two sweet
  spots, one for military output and one for resource output, with a middle where you are decent at
  both. That is a real decision with a cost, not a "press X to win". The simple formula was the wrong
  game disguised as the obvious one. I paid for it in complexity (that logistic integral above is part
  of the bill); the player got an actual choice.
- **A realistic battle resolution** (traps, wall damage by level, losses per unit type), instead of
  a trivial "bigger number wins" calculation.

That instinct, asking what the player actually wants and building against the genre's lazy default,
is the same thing I do today when a client hands me a requirement that is really a solution in
disguise. I just did not have a name for it in 2012.

## What I built (it is a full game, solo)

The economy is small. The *system* is not. Built and run by one developer:

- **Lazy, closed-form resource engine.** The naive way to run a city builder is to tick every
  village every second to add resources. That does not scale. Instead I treated resources as a
  function of time: store the state at an instant, then compute the real value on demand by
  integrating production over the elapsed time, clamped at warehouse capacity. A village is only
  "brought up to par" when an event actually needs it (a building starts, an attack lands, a page
  loads), and only the part that is needed gets computed, never the whole world every second.

  The non-trivial part is *what* you integrate. Production scales with population, and population is
  not linear: it follows a logistic curve that speeds up and then slows as it approaches the village
  cap. So the resources you have at time X, given a snapshot at time Y, are not `production * seconds`.
  They are the integral of that logistic over the interval, which luckily has a closed form (a
  logarithmic expression), plus a linear regime below the inflection and a sign term that switches
  between the two. I derived the formulas by hand; the comments in
  [`game-server/include/resources.php`](game-server/include/resources.php) are that derivation. The
  whole point: knowing a village's resources at any instant is a single closed-form evaluation, not a
  replayed simulation.
- **Event-driven game loop.** A long-running daemon (`cron.php`, run/pause/stop states coordinated
  through Memcache) handles scheduled events (attacks landing, queue completions, troop movements),
  not per-second recomputation. Real-time concurrent state solved with math instead of brute force.
- **Persistent multi-world architecture.** Several independent worlds (a1, a2, it1, ...), each with
  its own economy and configurable speed (1x, 3x), sharing a global account/billing database.
- **A real economy.** Five resources, building and research trees that ran to level 40+, markets,
  warehouses, production scaling.
- **Combat.** Scouting and espionage, a battle simulator, and detailed battle resolution: traps,
  catapults damaging walls level by level, casualties computed per unit type.
- **A social layer.** Alliances with roles, diplomacy, invitations, internal forums and chat.
- **Monetization.** Gold packages bought through PayPal (IPN), with an in-game gold ledger.
- **Two entry points.** The same game ran both standalone (osilion.com, with its own accounts)
  and embedded as a Facebook app with Facebook login.
- **Everything around it.** Admin/backoffice, an avatar editor, quests, a tutorial, newsletters, a
  ticket system, and a marketing landing page with a pre-registration funnel.

## Scale, honestly

Numbers from a December 2014 database snapshot. I would rather state them plainly than inflate them.

- **~1.3k to 1.6k registered accounts** across the worlds.
- **A live, social player base**: alliances of 12 to 23 members competing on the rankings.
- **Real but small revenue**: about **535 EUR** from **28 paying users**, in 5/10/15/20 EUR gold
  packages, via PayPal, between September 2012 and August 2013.

So: not a business. A real, finished, played product that a small team shipped on the side, and that
some people still remember fondly enough to ask for the code.

## Tech stack

PHP, Smarty (templating), MySQL, jQuery / jqPlot, Memcache, Facebook App + Login, PayPal IPN, a
cron/daemon game loop. The database schema is in [`db/schema.sql`](db/schema.sql) (structure only).

## Repository layout

```
game-server/   one game world (the last server, a2), as-is: engine, economy, combat, admin
frontend/      the shared front: landing, registration, auth, PayPal, newsletters
db/schema.sql  database schema, structure only (game world + global accounts)
docs/          screenshots
```

This is one world's code, not all of them. The worlds were near-identical copies of the same
codebase, so a single one is the whole thing: enough to actually run a world, not just to read it
(point the config at a database built from `db/schema.sql` and you have a working server).

## Privacy and secrets

This is a clean archive. All real user data, emails and payment records have been **excluded** (the
SQL here is schema only, no rows). Database passwords and the cookie crypt key have been replaced
with `CHANGE_ME_*` placeholders in the config files (`*/server/detail.php`, `*/include/constants.php`,
`frontend/include/mconst.php`). It is published to be read, not to be redeployed verbatim.

## What I would do differently today

Everything you would expect from thirteen years of distance: a typed, modular codebase instead of
procedural PHP; the game loop as a proper worker with backpressure and observability instead of one
daemon plus Memcache flags; the per-world duplication replaced by one tenant-aware service; the data
model and the combat resolution behind tested, explicit contracts. The interesting part is that the
*shape* of the system, a real-time simulation with concurrent state, an economy, and a payment loop,
is one I have rebuilt many times since in very different domains. This is where the instinct started.

## Credits

- **Code:** me (Marco Sporchia).
- **Art:** Oscar Celestini.
- **Game balancing:** Francesco Cutugno.

## License

My own code is released as-is for the community that asked for it, for reading and learning. Bundled
third-party libraries (SwiftMailer, Smarty, jqPlot and others under `*/mailer`, `*/smarty`,
`*/chart`) keep their original licenses.
