# Galacticbuzz website v2: requirements

Collected from the client (Amardeep Tanday, founder) across this project. "Galactic Buzz" (two words, legal entity Galactic Buzz LLP) is how the client's own team writes the brand; the domain is galacticbuzz.io.

## What the latest request says

- The client's team built the homepage in `team-homepage-content.txt`. Its content is what they want, but the result is "not good enough".
- They want "the best" website, in a **light yellow colour palette**, that "fulfils all things" below.
- It must feel like a polished **startup / SaaS platform**: premium, smart, specific. Earlier feedback that must still hold:
  - "Don't make it kiddish / childlike" (no stickers, wobbly underlines, emoji icons, rotated cards).
  - "Not text-heavy; use images and visuals; it should convey properly what we do."
  - "Look like other SaaS platforms" (think Linear, Vercel, Attio, Clay, Ramp; light-theme examples: Ramp, Mercury, Attio, Cal.com).
  - "Don't exaggerate; keep it simple but SaaS-type; not big pages that are unnecessary."
- **No pricing section** anywhere.
- It will run on **WordPress on Hostinger** (custom theme, already in production as v1). Everything must be buildable as a WordPress theme with plain CSS and small vanilla JS (no page builders, no heavy libraries).

## Who Galactic Buzz is (the client's own positioning brief)

- A **virtual BD partner for B2B service businesses**. They embed into a client's growth function and run outbound on their behalf, **from the client's own identity**, not as an external agency. The client gets pipeline; the relationships stay theirs.
- **LinkedIn outreach:** manual, human-run outreach from the client's own LinkedIn profile. Prospect research, connection requests, follow-up sequences, inbox management. No automation, no bots. The client steps in only when a conversation is warm.
- **Cold email:** dedicated sending domains to protect the client's main domain. Verified prospect lists, campaign writing, delivery monitoring. 5,000–10,000 contacts reached per month.
- **Cold calling:** outbound calling as part of the mix, for clients who need phone alongside LinkedIn and email.
- **Branding & content:** positioning, profile optimisation, and content that makes the outreach land. When someone checks the profile after getting a message, it has to convert.
- **BD automation** (from the team's page): CRM enrichment, trigger-based follow-ups, lead scoring. NOTE: this must not contradict "no bots on LinkedIn"; automation is the CRM and pipeline plumbing, never automated LinkedIn messaging.
- **Who they serve:** offshore accounting firms, IT services and software companies targeting the US/UK, SaaS founders, fractional CFOs, design studios, data engineering consultants, AI/ML startups, PropTech. Essentially any B2B service business selling to decision-makers in the **US, UK, UAE and Australia**.
- **Positioning:** founders know outbound works but lack the time, team and consistency to run it. Hiring in-house is expensive and slow. Agencies use their own accounts, and the relationships disappear when the contract ends. Galactic Buzz gives the output of an in-house BD team at a fraction of the cost, with every relationship staying on the client's profile. Value proposition: better than hiring an in-house BD; we help with the full GTM process.
- **Compounding story (lean into it hard):** month 1 is warm-up, month 2 brings the first meetings, month 3 onwards it builds on itself because connections and conversations accumulate. "It's not a campaign, it's infrastructure."
- **Commercial model** (no prices shown): monthly retainer plus commission, aligned on outcomes. 2–3 LinkedIn profiles recommended for momentum.

## Content from the team's page to keep (all from `team-homepage-content.txt`)

- Hero idea: "Your embedded GTM team. Not an agency." / "Most agencies hand you a CSV and walk away."
- Pages: Home, Team (about), Services (LinkedIn, Email, Cold Calling, Automation, plus Branding & content from the brief), **Work With Us** (recruiting), Get Started (contact / book a call).
- Process: Discovery & ICP mapping → Messaging architecture (everything goes through client approval before it sends) → Launch & iterate → Meetings on calendar. "We build your ICP from your existing wins, not assumptions."
- Stats: 3× reply rate vs industry average; 48h from kickoff to first sequences live; 17 specialist team members; 60+ B2B clients. **Treat these as client-provided but unverified**: make them editable in the WordPress Customizer, and list them in the final summary for the client to confirm. Reconcile "48h to first sequences" with "month 1 is warm-up" (both can be true: sequences start fast, meetings compound).
- Testimonials (real clients named by the team): Randeep S., NVS Analytics, "8 meetings in month 1"; Ishan S., Prime Techno Works, "3× pipeline growth"; Colin R., Fractional CRO, "62% email open rate" and the "activity metrics vs conversations" quote. Use them, editable, and flag that the client must confirm permission to publish.
- Do NOT reuse the "$400k / 6 months in-house" claim unless softened to something non-numeric, and don't invent any new numbers.

## Still wanted from earlier rounds

- The "from your own profile" angle front and centre, the multi-channel picture (LinkedIn + email + calling + branding together), the compounding story, and **named verticals** (not just "B2B").
- A comparison: in-house BD hire vs typical agency vs Galactic Buzz.
- Team section with real photos and a premium hover effect (the v1 theme already has a Team custom post type with photo, role, bio, time zone, LinkedIn and "ask me about", plus a tilt / colour-reveal hover and a profile pop-up).
- Contact: book a call (Calendly embed when configured, otherwise preferred-time picker), message form, contact details from the Customizer. Every form is saved under **Leads** and emailed.
- An optional secondary page for businesses that want to *hire* a vendor ("Find a partner": accounting, data, AI or SaaS firm), linked only from the footer and Contact.
- Honest visuals: product-style mock-ups are fine, but sample data must be labelled "Example".
- Visitors: B2B founders and revenue leaders in the US, UK, UAE and Australia, plus job candidates for Work With Us.

## Update: shared chat with the client's colleague Vidhi (latest, overrides earlier where they conflict)

**Live state**
- galacticbuzz.io runs the v1 theme (dark design). Customizer values entered: public email hello@galacticbuzz.io; form submissions to **amardeep@galacticbuzz.io AND amit@galacticbuzz.io** (two recipients); phones **+91 94262 47111** and **+91 95588 38108**; Calendly **https://calendly.com/galacticbuzz/meet**; LinkedIn **https://www.linkedin.com/company/galactic-buzz/**.
- galacticbuzz.online (the OLD site) now shows a temporary "we're revamping, moving domains" page. Don't touch it.
- v1 bug: "Send form submissions to" accepted only one email, and WordPress mangles a comma list. **v2 must accept several comma-separated recipients and email each one.**

**Client feedback on the current site and the attempted redesigns**
- "The current one is a bit scattered. A lot of things are not done properly."
- "In the emailing part, you need to make them understand how we set up the whole process and how we are different than everybody. Make it creative, not like 'we give you x number of meetings' and blah blah blah." The same applies to every channel: **explain the system and the craft**, not vanity numbers.
- "This looks very surface-level." They want depth: show how the work actually happens.
- "Change the colour palette to yellow, like the previous one." Also asked for a **light yellow** palette.
- A redesign done in another Claude chat (yellow #F5C518 with Syne and Inter, "extended GTM team", "conversation-first calling", "engineered outreach", "No bots. No black box." trust line, a "What you see every week / Full visibility / No black box" dashboard, a week-by-week timeline, phase cards, 3 anonymised case studies, an 8-question FAQ, a Join the Team section) was judged **"not doing it"**. Some phrases are good ("No bots. No black box.", "conversation-first calling", "engineered outreach", full visibility); its execution was not.

**Brand assets** (in `inputs/references/`)
- Old-site yellow: **#FFD800**, text #242424, a dark brown #2F2207.
- Logo: two teal pendant lamps (#1F5A6B / #2E7A8C) with red cords (#F23B2E) on a yellow circle (#F7C230), with "GALACTIC BUZZ" set in heavy bold caps. Files: `logo-Logo-6.png` (icon + wordmark, 875px), `logo-Logo-10.png` (icon only, 1063px), `logo-cropped-Logo-2.png` (512px). Use the icon in the header and favicon. The light-bulb or lamp metaphor ("we light up your pipeline", "illuminate") is available but optional; don't make it cheesy.
- The old site positioned them as a "Growth Partner for CPA, CFO, and Fintech firms" (LinkedIn lead generation, SEO, email marketing, content and branding). Accounting and finance firms are a core vertical.

**Design references the client chose** (screenshots in `inputs/references/`)
- **todayistheday.studio** ("Content studio for startups and founders"): near-white dotted-grid background, floating dark pill navigation, huge heavy uppercase display headline (Integral CF), small trusted-by line, two buttons (black pill and outline pill), a logo wall, tilted floating quote cards at the hero edges, dark video and work cards.
- **studio.uiwiki.co** ("Design for teams that move fast"): white background, left-aligned big headline with one **italic serif accent phrase** (Newsreader italic) inside a grotesk headline (Hanken Grotesk), a short subline, a black pill "Book a call" button, an avatar stack with "150+ reviews", and a right-hand **masonry grid of rich product and lifestyle images**. Generous whitespace, small uppercase letter-spaced nav.
- Common thread: light, high-contrast black type, confident and premium startup studio feel, visuals doing the talking, very little decoration. Neither looks childish.
