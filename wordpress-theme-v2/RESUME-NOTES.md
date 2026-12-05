# v2 build: paused, work in progress

**Status:** paused at the client's request. Not reviewed, not ready to upload.

## Done
- `website-v2/inputs/`: the brief (requirements.md), content from the client team's homepage, references (old logo files, captures of todayistheday.studio and studio.uiwiki.co).
- `website-v2/spec/DESIGN.md` and `CONTENT.md`: the approved design system (light yellow, #FFD800, Archivo + Instrument Serif italic, JetBrains Mono) and the copy for every page, with a claims register (§12).
- `wordpress-theme-v2/galacticbuzz/`: v2.0.0 theme, all templates written: front-page, services, who-we-serve, about (Team), join (Work with us, new), contact (Get started), find-a-partner, page, index, 404; `inc/components.php`, `inc/visuals.php`, updated customizer, setup, leads; the logo in `assets/img/`. All PHP files pass `php -l`. Setup was confirmed working on a fresh local WordPress.
- v1.0.1 hotfix (separate, in `wordpress-theme/`): form emails go to several recipients. Sent to the client to upload.

## Still to do when resumed
1. Browser tests at 1440, 820 and 390px: every page 200, 404, no horizontal scroll, no JS errors.
2. Forms: book a call (Calendly iframe and time picker), message, join, partner brief, each saved as a Lead and emailed.
3. Team card hover and pop-up; reduced-motion and keyboard checks (DESIGN.md §9).
4. Upgrade test: v1 site with saved settings, upload the v2 zip with "Replace active with uploaded", confirm the new pages are created and the settings kept.
5. Visual review against DESIGN.md and the reference screenshots; fix-up passes.
6. Package `wordpress-theme-v2/galacticbuzz.zip`, write `wordpress-theme-v2/EDITING-GUIDE.md`, save screenshots to `website-v2/preview/`.
7. Publish a preview for the client, then hand over the upload steps.

## Waiting on the client (see CONTENT.md §12)
Stats (3×, 48h, 17, 60+, 5,000–10,000 a month); permission for the Randeep, Ishan and Colin testimonials; the cold email process details (SPF/DKIM/DMARC, daily caps, daily checks, who keeps the domains); how LinkedIn access is given; whether to mention retainer plus commission; which roles are open.
