# Phase E.7 status

Updated: 2026-11-06. Stages 1 and 2 committed; Stage 3 validated and ready for its checkpoint commit.

## Baseline

- Windows and WSL panel HEAD: `5e3c1a256de75c5d74b9cc7aa0dad421e969aed0`; both clean at start.
- The local panel was already listening at `127.0.0.1:8000`. Existing dependencies and services were retained.
- Scope and order: account identity and sounds; console controls and telemetry cards; workload images; safe development showcase; final visual validation.

## Stage 1 — Account (complete)

- Commit: `33533155a3e23c6aa8468bc13862cf574171b084` (identical Windows/WSL object).
- Users can edit existing first and last name fields and their username. Username changes require the current password; validation and role/ownership invariants have integration coverage.
- Account overview now has a responsive identity/profile card, language and personal sounds beside existing password, email and two-factor cards. Existing UUID avatar is reused.
- Sound preferences are per-user, disabled by default, and use original Web Audio tones on confirmed connected transitions while viewing a server. Restart completion is optional and not implemented.
- Local `ibispanel_dev` applied only the additive `2026_11_05_000002_add_sound_preferences_to_users` migration.
- Validation: 24 PHP integration tests (142 assertions); 13 focused frontend tests; TypeScript, lint, OpenAPI/SDK generation and production build passed. OpenAPI contract suite reported 6 tests and 6147 assertions.
- Authenticated Edge screenshots: `references/phase-e7/account-1440.png` and `references/phase-e7/account-390.png` (outside Git). Real browser showed identity and sounds card, disabled default, a working 35→48 volume slider, no horizontal mobile overflow and zero runtime exceptions. Audible output on the user's hardware has not been verified.

## Stage 2 — Console and resource cards (validated)

- Commit: `8922a5594d7186db240c770842a404ffd5593b81` (identical Windows/WSL object).
- Preserved Ghostty/Wings streaming. The toolbar filters a bounded, viewer-local console buffer by real log level, searches, copies, clears only local output and enters fullscreen. Command input is a separate footer and dispatches only for an authorized, running server with a connected Wings socket.
- The console badge combines process and socket state. An offline server remains Offline even with a connected socket; transitional states are amber, disconnected running is red, and unknown is neutral. Console history remains visible when the socket disconnects.
- CPU, memory, disk and network cards have compact, distinct-color sparklines sourced from the existing bounded Wings telemetry history. No samples are fabricated. Detailed graphs remain available in a collapsed panel.
- Validation: 27 focused frontend tests across six files, TypeScript, zero-warning lint, and production build passed. Tests cover filtering/counts/ANSI, clear/copy/search, command dispatch/permissions, disk history and process/socket status transitions.
- Authenticated Edge screenshots outside Git: `references/phase-e7/fabric-console-{1440,1024,768,390}.png`. The existing Fabric server was verified stopped: badge Offline/neutral, command disabled, four resource cards, no horizontal overflow at all four widths and zero browser exceptions. No server was started. Its offline state has no live telemetry samples, so visual verification of populated sparklines remains pending a naturally running server.

## Stage 3 — Workload icons and banners (validated)

- Commit: the local checkpoint containing this status update; record its SHA before Stage 4.
- Server and Egg icon uploads use the existing appearance storage and administrator image API. Image order is server override, Egg override, category SVG and generic SVG. Banner order is server override, Egg override, category WebP and global/generic fallback. Existing custom images remain intact.
- A single Egg-tag/capability resolver covers Minecraft Java/Bedrock, Discord.js, Node.js, static websites, web applications, FiveM, Hytale, Python and generic servers. Ten small original SVG icons live in `public/brand/workloads`; original supplied WebP banners remain in use. No server names are used for classification.
- The header and dashboard card display the workload icon. Legacy, OLED, Light and System now use mode-appropriate contrast gradients; OLED no longer hides the banner. Images use cover/contain as appropriate, with icon fallback if an uploaded file disappears.
- Validation: 8 focused PHP appearance integration tests (92 assertions), one frontend icon-fallback test, TypeScript, zero-warning lint, OpenAPI/SDK generation, OpenAPI contract (6 tests, 6147 assertions) and production build passed. `GetServerTest` has an independent existing capability assertion expecting `minecraft.plugins` without a content profile; it was rerun alone and still fails. Stage 3 did not modify capability logic.
- Authenticated Edge checked existing Paper and Fabric: both resolve to `/brand/workloads/minecraft.svg` and the shipped Minecraft banner. Paper header screenshots in Legacy, OLED, Light, System dark/light at 1440px plus Legacy at 1024/768/390px; dashboard screenshots in Legacy/OLED/Light at 1440px. Images loaded, banners remained visible, no horizontal overflow, zero browser exceptions. Screenshots are in `references/phase-e7/` outside Git. Administrator's original System preference was restored.
- No server, Egg, EULA, or queued job was modified during this stage.

## Remaining

- Continue Stages 4–5. Preserve existing servers until Stage 4 safety checks; do not start them solely to populate screenshots.
