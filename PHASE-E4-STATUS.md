# Phase E.4 status

Updated: 2026-11-05. This file tracks implementation and validation so an interrupted session can resume without repeating the reference review.

## Starting point

- Windows and WSL HEAD: `f0b3d10af542a44a046e2938315d7d26e3856bad`.
- Five Windows-only Phase E.3 follow-on edits were preserved in `references/phase-e4/e3-follow-on-checkpoint.patch` outside Git, then copied to the initially clean WSL checkout. A sixth edit updates the typed panel route union for the two new cross-links.
- The supplied E.4 docs and contact sheets were reviewed. The reference package is at `references/phase-e4` outside the panel repository.
- The existing startup script reported the panel ready; the Windows-side HTTP probe is restricted by local socket permissions. No game server was started or stopped.

## Work in progress

- Preserved E.3 follow-on edits validated and committed as `99791d560863eb2536c25c337e101908b4f5125e`; Windows and WSL were synchronized to the exact commit object.
- Stage 1: grouped capability-aware sidebar, compact server header, four real stat tiles, larger console, and responsive chart column implemented. The existing route metadata, power view, terminal transport, and Wings stats store remain in use.
- Stage 1 checks: TypeScript and focused lint passed; 36 navigation/console/layout tests passed; Vite build and extension runtime check passed. Authenticated Paper console screenshots captured at 1440 expanded/collapsed, 1024, and 390 px under `references/phase-e4/visual/` (outside Git). The screenshot showed genuine Paper logs and Wings resource figures. The mobile terminal clipping found on first capture was corrected and recaptured.
- Stage 2: correct the existing network graph's per-sample values to bytes/second, make no-data states explicit, and finish responsive/header polish.
- Stage 3: Admin Appearance and upload control polish, then original workload banners through the existing banner system.

## Guardrails

- Keep server power and console transport, backend permissions, four appearance modes, settings, languages, and game server data unchanged.
- Only real Wings telemetry may appear in operational charts. Reference screenshots and videos remain outside Git.
- No push, deployment, queue processing, EULA change, or work in other repositories.
