# Galactic Buzz v2: content

Final copy for every page, in build order. Companion to `DESIGN.md` (layout, components and visuals referenced as V1–V16).

## How to read this file

- `H1`, `H2`, `H3`, `H4` are heading levels. Text in `*asterisks*` inside a heading is the **accent phrase** (Instrument Serif italic, `<em class="acc">`).
- `[Button: Label → /target/]` is a button. `[Link: Label → /target/]` is a text link.
- **[CONFIRM]** marks a claim, number, quote or process detail the client must confirm before launch. Everything marked [CONFIRM] that is a stat or testimonial must come from the Customizer (§11), not be hard-coded.
- **[EDITABLE]** marks content the client will change over time; build it so it is edited in one place (Customizer or a single PHP array).
- Brand in text: "Galactic Buzz". Never "Galacticbuzz", "GB" or "we at Galactic Buzz".
- Mock-up text lives in `DESIGN.md` §5. It is all "Example" data.

## Voice

Short sentences. Plain words. Active voice. Say how the work happens, not how great it is. Second person ("you", "your profile"). No "unlock", "supercharge", "leverage", "seamless", "cutting-edge", "game-changer", "synergy", "10x". No exclamation marks. No emoji.

---

## 0. Navigation

**Desktop nav (left to right):**
1. Logo (icon + "GALACTIC BUZZ") → `/`
2. Services → `/services/`
3. Who we serve → `/who-we-serve/`
4. Team → `/about/`
5. Work with us → `/join/`
6. CTA button: Book a call → `/contact/#book`

**Mobile menu panel (top to bottom):** Home, Services, Who we serve, Team, Work with us, Get started; then full-width button "Book a call" → `/contact/#book`; then the line "hello@galacticbuzz.io" (mailto link).

Skip link: "Skip to content".

---

## 1. Home (`/`)

**SEO title:** Galactic Buzz | Your embedded GTM team for B2B service firms
**Meta description:** LinkedIn outreach, cold email, cold calling and content, run by our team under your name. You get the conversations. The relationships stay yours.

### 1.1 Hero

- Eyebrow: Virtual BD for B2B service firms
- H1: Your embedded GTM team. *Not an agency.*
- Lead: We run LinkedIn, cold email, calling and content in your name, from your own profile and your brand. You take the warm conversations. The relationships stay yours.
- [Button: Book a call → /contact/#book]
- [Button (secondary): See how it works → #system]
- Small line under buttons: For B2B service firms selling into the US, UK, UAE and Australia.
- Visual: V1 hero mosaic. Caption (13px, under the mosaic): Example views from a client workspace.
- Floating quote cards (from Customizer "Short quote" fields; render only when filled) [CONFIRM]:
  - Card A: "They care about conversations, not clicks." · Colin R., Fractional CRO
  - Card B: "The team feels genuinely embedded in our business." · Randeep S., NVS Analytics

### 1.2 Vertical marquee

Items, in order, each with its icon: Offshore accounting · IT services & software · SaaS founders · Fractional CFOs · Design studios · Data engineering · AI / ML startups · PropTech
Screen-reader label for the ribbon: Industries we work with.

### 1.3 Problem (`#problem`)

- Eyebrow: The problem
- H2: Most agencies hand you a CSV *and walk away.*
- Lead: You know outbound works. What you lack is the time, the team and the consistency to run it every week.
- Three points (mono label / H4 / line):
  1. NO TIME / You sell when you can. / Outbound needs someone on it every single day, not between client deadlines.
  2. SLOW HIRES / An in-house team takes months. / Hiring, training and managing BD people is expensive and slow, and it starts from zero when someone leaves.
  3. RENTED RELATIONSHIPS / Agencies send from their own accounts. / When the contract ends, the conversations leave with them.
- Visual: V2. Left tag: What most agencies hand over. Right tag: What we hand over.
- Caption under V2: A list is where the work starts. A conversation on your calendar is where it ends.

### 1.4 Embedded team (`#embedded`)

- Eyebrow: How we work with you
- H2: The GTM team inside your company, *under your name.*
- Lead: We plug into your growth function like an in-house team. LinkedIn outreach runs from your profile. Email goes out from domains set up in your brand. Every connection, thread and contact stays with you.
- Visual: V3.
  - Left card title: Behind the scenes · Our team
  - Chips: Researchers · Writers · Callers · Client lead
  - Connector label: works through
  - Right card title: What prospects see · Your name
  - Rows: Your LinkedIn profile · Email from your brand's domains · Calls on behalf of your firm · Meetings on your calendar

**We do / You do**

- Card 1 H3: What we do
  - Build your ideal customer profile from your existing wins, not assumptions.
  - Research every prospect before we write a word.
  - Write and send across LinkedIn, email and phone.
  - Manage the inbox and every follow-up.
  - Hand over warm conversations with notes and a booked time.
  - Report every week on real conversations.
- Card 2 H3: What you do
  - Join a kickoff call and share your best clients and your story.
  - Approve the messaging before anything sends.
  - Take the meetings.
  - Note at the bottom of card 2: That's it. We handle the rest.

**Comparison**

- H3: Better than a hire. *Built differently from an agency.*
- Column heads: (blank) · In-house BD hire · Typical agency · Galactic Buzz

| Criterion | In-house BD hire | Typical agency | Galactic Buzz |
| --- | --- | --- | --- |
| Sends from your accounts | Yes | No · usually their own | Yes · your profile, your brand |
| Relationships stay with you | Partly · they sit on the rep's own profile and leave with them | No | Yes · on your profile and in your CRM |
| LinkedIn, email, calling and content in one team | Rarely · one person, one channel | Partly · often one channel | Yes |
| Live in days, not months | No · hiring and ramp-up take months | Yes | Yes · first sequences within 48 hours of kickoff [CONFIRM] |
| Nothing sends without your approval | Depends | Rarely | Yes |
| A weekly view of real conversations | Depends on the rep | Activity metrics | Yes |
| No hiring, managing or replacing | No | Yes | Yes |
| How you pay | Salary, benefits, tools | Retainer | Monthly retainer plus commission [CONFIRM] |

- Footnote: Comparison based on typical set-ups, not on any named firm.

### 1.5 The system (`#system`)

- Eyebrow: The system
- H2: One prospect. Every channel. *One story.*
- Lead: Channels work best together. The connection request makes the email familiar. The email makes the call expected. The call makes the meeting an easy yes.
- Visual: V4. Frame title: One prospect, 12 days. Lane labels: LinkedIn · Email · Phone · Your calendar.
- Steps under the diagram (numbered to match the nodes):
  1. Day 1 · LinkedIn: A profile visit and a personal connection request, from your profile.
  2. Day 3 · Email: A short first email from a warmed domain in your brand. One idea, no attachments.
  3. Day 5 · LinkedIn: Request accepted. A note that picks up where the email left off.
  4. Day 8 · Phone: A researched call. The caller knows the firm, the role and the last touch.
  5. Day 10 · Email: A short follow-up with one relevant example.
  6. Day 12 · Your calendar: "Thursday works." The meeting is booked and you get a brief.
- Caption: Example sequence. We set the real cadence per client, per market and per buyer.

**Channel cards** (H3 / line / link):

1. LinkedIn outreach / Manual, human outreach from your own profile. No bots. / [Link: How it works → /services/#linkedin]
2. Cold email / Dedicated domains, verified lists, deliverability watched daily. / [Link: How it works → /services/#cold-email]
3. Cold calling / Researched, human calls that continue the conversation. / [Link: How it works → /services/#cold-calling]
4. Branding & content / A profile and a story that turn a click into a reply. / [Link: How it works → /services/#branding]
5. BD automation / CRM and pipeline plumbing. Never automated messages. / [Link: How it works → /services/#automation]

- [Link: See how each channel is set up → /services/]

### 1.6 The craft (`#craft`)

- Eyebrow: The craft
- H2: No bots. *No black box.*
- Lead: Outbound fails in the details. These are the details we own.
- Six tiles (number / H3 / body), each with its V14 fragment:
  1. 01 / Domains set up and warmed / Cold email goes out from separate domains in your brand, authenticated and warmed before they send at volume. Your main domain never sends cold email.
  2. 02 / Lists checked before use / Every address is verified first. Invalid and risky ones come off, and so do your existing clients.
  3. 03 / Research on every prospect / We read their profile, their firm and their recent news before we write. The first line proves it.
  4. 04 / Your approval first / You approve the messaging for every channel before launch. New angles come back to you first.
  5. 05 / Warm handovers / When someone wants to talk, you get who they are, why now and what they said. Then it's on your calendar.
  6. 06 / Weekly visibility / Every week you see the conversations, not just the sends. Who replied, what they said, what happens next.

**Weekly report block**

- H3: Activity metrics are easy. *Conversations are the work.*
- Line: Your weekly report reads like a sales meeting, not a spreadsheet.
- Check list:
  - Every conversation started, by channel.
  - Warm leads handed over, with notes.
  - Meetings booked on your calendar.
  - What we're changing next, and why.
- Visual: V11.

### 1.7 Compounding (`#compounding`)

- Eyebrow: Why it compounds
- H2: It's not a campaign. *It's infrastructure.*
- Lead: Connections, threads and warmed domains don't reset each month. Every month starts from everything the last one built.
- Phase cards (chip / H4 / body):
  1. MONTH 1 / Warm-up / First sequences go live within 48 hours of kickoff [CONFIRM]. We sharpen your profile, verify lists and warm your domains, starting with small batches while we learn what lands.
  2. MONTH 2 / First meetings / Conversations turn warm. You step in to take the meetings.
  3. MONTH 3+ / Compounding / A bigger network that already knows your name. Every follow-up lands on someone who has seen you before.
- Visual: V12. Legend: Network and conversations · Meetings. Pill: Illustrative.
- Note under chart: We recommend running two or three LinkedIn profiles from your team. More profiles, more momentum. [CONFIRM]

### 1.8 Proof (`#proof`)

- Eyebrow: Proof
- H2: Conversations, *not clicks.*
- Stats (from Customizer §11.2) [CONFIRM all]:
  - 3× · Reply rate vs. industry average
  - 48h · From kickoff to first sequences live
  - 17 · Specialists across channels and industries
  - 60+ · B2B clients across SaaS, services and enterprise
- Stats footnote: Figures provided by Galactic Buzz.
- Featured quote (testimonial 3) [CONFIRM]: "Other agencies give you activity metrics. Galactic Buzz gives you conversations. That's the difference — they care about conversations, not clicks." · Colin R., Fractional CRO · Metric: 62% · email open rate
- Testimonial cards [CONFIRM]:
  - "We went from cold outreach anxiety to 8 qualified calls in our first month. The team feels genuinely embedded in our business." · Randeep S., NVS Analytics · Metric: 8 · meetings, month 1
  - "I stopped worrying about pipeline. Galactic Buzz handles the top of funnel completely — I just show up to the calls they book." · Ishan S., Prime Techno Works · Metric: 3× · pipeline growth

(Quotes are verbatim from the client's team page; do not edit their wording without the client's say-so.)

### 1.9 Who we work with (`#who`)

- Eyebrow: Who we work with
- H2: Built for firms that *sell expertise.*
- Lead: B2B service businesses that sell to decision-makers. Accounting and finance is where we started.
- [Link: See every industry → /who-we-serve/]
- Wall items (each links to `/who-we-serve/#slug`): Offshore accounting · IT services & software · SaaS founders · Fractional CFOs · Design studios · Data engineering · AI / ML startups · PropTech
- Market chips: United States · United Kingdom · UAE · Australia

### 1.10 FAQ (`#faq`)

- Eyebrow: FAQ
- H2: Questions founders *ask us.*
- [Link (under H2): Ask us something else → /contact/#message]

1. **Do you really send from my profile?**
   Yes. LinkedIn outreach runs from your own profile, and cold email from domains we set up in your brand. You approve the messaging first. That's why the relationships stay yours.
2. **Is any of it automated?**
   Not the conversations. People research, write and reply on LinkedIn, with no bots or automation tools on your account. We automate the plumbing around it: CRM updates, enrichment, reminders and lead scoring.
3. **Will cold email hurt my main domain?**
   Your main domain never sends cold email. We send from separate domains that we set up, authenticate and warm, and we watch their health every day.
4. **How much of my time does it take?**
   A kickoff call, one round of approvals, then the meetings. After that, a weekly report and a short regular check-in.
5. **When do meetings start?**
   First sequences go live within 48 hours of kickoff. Month one is warm-up, month two brings the first meetings, and it builds from there. [CONFIRM]
6. **What happens to the conversations if we stop?**
   They stay with you. Connections and threads live on your profile, and every contact and note lives in your CRM. [CONFIRM: who owns the sending domains after the engagement ends; add one sentence once confirmed.]
7. **How do you charge?**
   A monthly retainer plus commission, so we do well when you do. We scope it with you on a call. [CONFIRM, or remove this question if the client prefers not to mention the model.]
8. **Which markets do you cover?**
   The US, UK, UAE and Australia. We time sends and calls to your buyers' business hours.

### 1.11 CTA band (`#cta`)

- H2: Ready to stop waiting *for inbound?*
- Lead: Book a 30-minute call. We'll map your buyers, pick the channels and show you what month one looks like. No sales deck.
- [Button: Book a call → /contact/#book]
- [Button (secondary): Send a message → /contact/#message]

---

## 2. Services (`/services/`)

**SEO title:** Services | LinkedIn, cold email, cold calling and content | Galactic Buzz
**Meta description:** How we set up each channel: manual LinkedIn outreach from your profile, cold email from warmed domains, researched calls, positioning and CRM plumbing.

### 2.1 Hero

- Eyebrow: Services
- H1: Five channels. One team. *Your name.*
- Lead: Here is exactly how we set up each channel, what we do, what you do, and why it works differently from the usual agency playbook.
- Tab rail: LinkedIn → #linkedin · Cold email → #cold-email · Cold calling → #cold-calling · Branding & content → #branding · BD automation → #automation

### 2.2 Foundation (`#foundation`)

- Eyebrow: Where every engagement starts
- H2: Four steps *before the first message.*
- Lead: Every channel runs on the same groundwork. It's why the first batch already feels warm.
- Timeline:
  1. WEEK 1 / Discovery and ICP mapping / We learn your service, your wins and your best clients, then build a target list from them. Your ideal customer profile comes from your existing wins, not assumptions.
  2. WEEK 1 / Messaging architecture · You / We write channel-specific messages, sequences and talk tracks that sound like you. Everything goes through your approval before it sends.
  3. FROM 48 HOURS / Launch and iterate / First sequences go live within 48 hours of kickoff [CONFIRM]. We track replies and adjust fast. Within two weeks there's real data on what to keep and what to cut.
  4. ONGOING / Meetings on your calendar · You / Positive replies come to you as warm introductions. We handle the scheduling, so you don't chase anyone.
- Visual: V13 approval queue. Footer line inside it: Nothing sends until you approve.

### 2.3 LinkedIn outreach (`#linkedin`)

- Eyebrow: 01 · LinkedIn outreach
- H2: Human outreach, *from your own profile.*
- Lead: Every request, message and reply is written by a person who has read the prospect's profile. You step in when a conversation is warm.
- Fact chips: From your own profile · No automation tools · Daily inbox management
- H3: How we set it up
  1. **Profile first.** We tighten your headline, About and Featured section, so the people we reach have a reason to reply. (See Branding & content.)
  2. **A list built from your wins.** We find people like your best clients: role, firm size, market and recent signals.
  3. **Research before every request.** Each connection note refers to something real: a post, a hire, a new office.
  4. **Follow-ups in your voice.** Short, specific and useful. Never a pitch pasted into a chat.
  5. **The inbox, handled daily.** We reply, qualify and keep threads moving within your approved messaging.
  6. **A warm handover.** When someone wants to talk, you get a brief and a booked time.
- Visual: V5.
- What's different:
  - **No bots, ever.** No automation tools touch your LinkedIn account. That protects your profile and your reputation.
  - **The network is yours.** Every connection stays on your profile and keeps growing after each campaign.
  - **More profiles, more momentum.** We recommend two or three profiles from your team, each with its own voice. [CONFIRM]
- We do: Profile tune-up · Prospect research · Connection notes · Follow-ups · Inbox management · Handover briefs
- You do: Approve the messaging · Share your login securely or give us access the way you prefer [CONFIRM: access method] · Take the warm conversations

### 2.4 Cold email (`#cold-email`)

- Eyebrow: 02 · Cold email
- H2: Cold email, *engineered for the inbox.*
- Lead: Most cold email fails before anyone reads it. It lands in spam, bounces, or sounds like everyone else's. We build the sending system first, then write emails worth opening.
- Stat block next to the H2 [CONFIRM]: 5,000–10,000 · verified contacts reached per month
- Fact chips: Your main domain never sends · Verified lists only · Watched daily

**H3: The sending system**
1. **Dedicated sending domains.** We register separate domains that read as your brand, such as a "try" or "team" version of your name. Your main domain never carries cold email risk.
2. **Mailboxes, authenticated.** Each domain gets a small set of mailboxes with SPF, DKIM and DMARC records set up, so inbox providers can confirm the mail really comes from you. [CONFIRM: process detail]
3. **Warm-up before volume.** New mailboxes start slow and build a sending history for a few weeks before campaigns run at full volume.
4. **Safe daily limits.** Sending is spread across mailboxes with a daily cap on each, so no single address looks like a bulk sender. [CONFIRM: process detail]

**H3: The list**
5. **Built from your ideal customer.** Role, company size, market, tools and timing signals, drawn from the clients you already win.
6. **Verified before use.** Every address is checked. Invalid and risky ones come off. Your existing clients and open deals go on a do-not-contact list.
7. **Researched where it counts.** Your best-fit prospects get a first line written from real research, not a merge field pretending to be personal.

**H3: The writing**
8. **Short, plain, one idea.** Written the way one professional writes to another. Every campaign gets your approval before it sends.
9. **Tested in small batches.** We try angles on small groups first and keep what earns replies.

**H3: The watch**
10. **Deliverability, checked daily.** Bounce rates, spam complaints, inbox placement and blacklists. If a mailbox slips, we pause it and fix it before it costs you. [CONFIRM: process detail]
11. **Replies read by people.** Every reply is read and answered by our team. Interested prospects reach you with context and a booked time.

- Visuals: V6 (next to "The sending system" and "The list"); V7 (full width, between "The list" and "The writing"). V7 stage captions:
  - Source: Prospects that match your wins
  - Verify: Bad and risky addresses removed
  - Research: A real reason to write
  - Write: Short, plain, in your voice
  - Approve (You): Nothing sends without your yes
  - Send: Warmed domains, daily caps
  - Monitor: Deliverability checked daily
  - Hand over (You): Warm replies, booked and briefed
- List-quality bar labels: Verified, used · Invalid or risky, removed · Existing clients, suppressed. Pill: Illustrative.
- What's different:
  - **Your main domain stays clean.** It never sends cold email, so your everyday mail keeps landing.
  - **We watch the system, not just the results.** Deliverability is checked every day, not after replies dry up.
  - **Judged by conversations.** We report replies and meetings, not opens and clicks.
- We do: Domains and mailboxes · Authentication and warm-up · List building and verification · Research and writing · Sending and monitoring · Reply handling
- You do: Approve the copy · Tell us who's off-limits · Take the meetings

### 2.5 Cold calling (`#cold-calling`)

- Eyebrow: 03 · Cold calling
- H2: Calls that *continue the conversation.*
- Lead: Our callers ring people who have already seen your name on LinkedIn or in their inbox. Every call is prepared, so it sounds like a follow-up, not an interruption.
- Fact chips: Human callers · No auto-diallers · Every call briefed
- H3: How we set it up
  1. **A call list from active prospects.** We start with people who have engaged: accepted a request, replied "not now", or visited your profile.
  2. **A brief for every dial.** Firm, role, recent news and the last touch, on one card.
  3. **Talk tracks, not scripts.** Built from your approved messaging, with answers to the objections your buyers actually raise.
  4. **Voicemails worth returning.** Short, specific and tied to the email they'll see next. Every voicemail is a small pitch.
  5. **Notes logged, next step set.** Every outcome goes into your CRM with a follow-up date.
  6. **Meetings booked.** Straight onto your calendar, with the call notes attached.
- Visual: V8.
- What's different:
  - **Researched, human calls.** No auto-diallers, no reading from a script.
  - **One story across channels.** The call picks up where the email and the LinkedIn note left off.
  - **Added where it fits.** We use the phone for buyers who pick up, alongside LinkedIn and email, not by default.
- We do: Call lists · Call briefs · Talk tracks · Calls and voicemails · Notes in your CRM · Booking
- You do: Approve the talk track · Take the meetings

### 2.6 Branding & content (`#branding`)

- Eyebrow: 04 · Branding & content
- H2: They'll check your profile. *Make it convert.*
- Lead: Every good message sends people to your profile. If it's vague, the reply never comes. We fix that first, then keep it alive with content in your voice.
- Fact chips: Positioning · Profile rebuild · Posts in your voice
- H3: How we set it up
  1. **Positioning.** Who you help, the problem you solve and why you, in one sentence your buyer understands.
  2. **Profile rebuild.** Headline, About, banner and Featured section, written for buyers, not recruiters.
  3. **Proof up front.** Your real case studies and outcomes, placed where prospects look first.
  4. **Content in your voice.** Regular posts drawn from your calls and ideas. You approve each one before it goes live.
  5. **One messaging kit.** The same story runs through your outreach, calls and content.
- Visual: V9.
- What's different:
  - **Built to support outreach.** Content exists to make your messages land, not to chase likes.
  - **It sounds like you.** Every post starts with your ideas and ends with your approval.
  - **One story everywhere.** Your profile, emails and calls say the same thing.
- We do: Positioning · Profile copy · Banner and Featured · Post writing · Messaging kit
- You do: A short interview to start · Ideas and opinions as they come · Approve before anything goes live

### 2.7 BD automation (`#automation`)

- Eyebrow: 05 · BD automation
- H2: Automation for the plumbing. *People for the conversations.*
- Lead: We automate the work around outreach so nothing falls through the gaps. We never automate the messages themselves on LinkedIn.
- Fact chips: CRM set-up · Enrichment · Lead scoring · Trigger-based follow-ups
- H3: How we set it up
  1. **CRM set-up or clean-up.** Stages, fields and owners that match how you actually sell. We work in your CRM if you have one and help set one up if you don't. [CONFIRM]
  2. **Enrichment.** Contacts and companies filled in with role, size and firm details.
  3. **Lead scoring.** Prospects ranked by fit and engagement, so writers and callers work the best ones first.
  4. **Trigger-based follow-ups.** Tasks and reminders fire when a prospect moves: replied, booked, no-show, gone quiet.
  5. **Handover and reporting.** Warm leads routed to you with notes. Your weekly report comes from the same data.
- Visual: V10. Trigger pills: Replied → task for the writer, same day · Meeting booked → brief sent to you · No-show → follow-up scheduled. Note: LinkedIn messages: always written by a person.
- What's different:
  - **Never automated messaging.** Automation moves data and tasks. People write to people.
  - **Your CRM becomes the record.** Every conversation, note and next step, owned by you.
  - **Nothing slips.** Every reply has an owner and a next step.
- We do: CRM structure · Enrichment · Scoring · Triggers and tasks · Reporting
- You do: Give us access to your CRM, or let us set one up · Keep your meeting outcomes updated

### 2.8 Every engagement includes (`#included`)

- Eyebrow: Every engagement
- H2: What you get, *whatever the mix.*
- Check rows:
  - A kickoff call and your ideal customer profile, built from your wins.
  - Your approval on every message before it sends.
  - A weekly report on conversations, leads and meetings.
  - A regular check-in with your client lead. [CONFIRM: weekly sync]
  - A monthly review of what's working and what changes next.
- Visual: V11 (static).

### 2.9 Compounding reminder

- H3: Each month starts *where the last one ended.*
- Line: Connections, threads and warmed domains carry over. That's why results build from month three.
- Visual: V12 (220px).

### 2.10 CTA band

- H2: Not sure which channels *fit?*
- Lead: Most clients start with LinkedIn and email, then add calls and content. We'll suggest the right mix for your buyers on a 30-minute call.
- [Button: Book a call → /contact/#book]
- [Button (secondary): See who we serve → /who-we-serve/]

---

## 3. Who we serve (`/who-we-serve/`)

**SEO title:** Who we serve | B2B service firms in the US, UK, UAE and Australia | Galactic Buzz
**Meta description:** Outbound for offshore accounting firms, IT services, SaaS founders, fractional CFOs, design studios, data engineering, AI/ML and PropTech, selling into four markets.

### 3.1 Hero

- Eyebrow: Who we serve
- H1: B2B service firms, *selling to decision-makers.*
- Lead: Who our clients sell to, the angle that tends to open doors, and the channel mix we usually start with.
- Right side: vertical wall (jump links to the cards).

### 3.2 Verticals (`#verticals`) [EDITABLE: `gb_verticals()` array]

Intro line: Eight kinds of firm we know well. Selling a different B2B service? [Link: Ask us → /contact/#message]

Card labels: "Sells to" · "Usually starts with" · "AN ANGLE THAT WORKS · EXAMPLE"

1. **Offshore accounting firms** (`#offshore-accounting`, full width)
   - Extra line under the title: We started with CPA, CFO and fintech firms. Accounting and finance is still our deepest vertical.
   - Sells to: US CPA firms and UK accountancy practices
   - Usually starts with: LinkedIn · Email
   - Angle: Tax-season capacity, and month-end close done by day 5.
2. **IT services & software** (`#it-services`)
   - Sells to: CTOs and VPs of Engineering at US and UK mid-market companies
   - Usually starts with: LinkedIn · Email · Calling
   - Angle: Delivery capacity with real time-zone overlap.
3. **SaaS founders** (`#saas`)
   - Sells to: Buyers found by role, company size and the tools they already use
   - Usually starts with: LinkedIn · Branding
   - Angle: Founder-led selling, without the founder spending every evening on it.
4. **Fractional CFOs** (`#fractional-cfo`)
   - Sells to: Founders of seed to Series B startups
   - Usually starts with: LinkedIn · Branding
   - Angle: Board-ready numbers before the next raise.
5. **Design studios** (`#design-studios`)
   - Sells to: Heads of Marketing and founders planning a launch or rebrand
   - Usually starts with: LinkedIn · Branding
   - Angle: Work that speaks for itself, in front of the right people.
6. **Data engineering consultants** (`#data-engineering`)
   - Sells to: Heads of Data and CTOs
   - Usually starts with: LinkedIn · Email
   - Angle: Warehouse migrations and pipelines that stop breaking.
7. **AI / ML startups** (`#ai-ml`)
   - Sells to: Heads of Operations and CTOs with manual workflows
   - Usually starts with: LinkedIn · Email · Calling
   - Angle: A pilot on one painful workflow, live in weeks.
8. **PropTech** (`#proptech`)
   - Sells to: Property managers, brokerages and developers
   - Usually starts with: Email · Calling
   - Angle: Less admin per unit, without adding headcount.

### 3.3 Markets (`#markets`)

- Eyebrow: Markets
- H2: Four markets, *worked on their clock.*
- Lead: Your buyers are in the US, UK, UAE and Australia. We time every send and call to their business hours.
- Clock cards (V15): United States · New York / United Kingdom · London / United Arab Emirates · Dubai / Australia · Sydney. Status chips: Business hours · After hours. Fallback text before JS: Local time.
- Three points (H4 / line):
  - **Local timing.** Emails land and calls ring during your buyer's working day.
  - **Local language.** US or UK spelling and tone, matched to the buyer.
  - **Local proof.** We lead with the clients and examples that matter in that market.

### 3.4 Not listed?

- H3: Selling a different B2B service?
- Line: If you sell expertise to decision-makers, the system works the same way. Tell us who you sell to.
- [Button (secondary): Send a message → /contact/#message]

### 3.5 CTA band

- H2: Bring your three best clients. *We'll find more like them.*
- Lead: A 30-minute call on your buyers, your markets and the channel mix to start with.
- [Button: Book a call → /contact/#book]
- [Button (secondary): See how it works → /services/]

---

## 4. Team (`/about/`, page title "Team")

**SEO title:** Team | The people behind your pipeline | Galactic Buzz
**Meta description:** Galactic Buzz is a virtual BD team for B2B service firms. Meet the researchers, writers, callers and client leads who run outbound under your name.

### 4.1 Hero

- Eyebrow: Team
- H1: The BD team you *didn't have to hire.*
- Lead: Galactic Buzz is a virtual BD partner for B2B service firms. We embed in your growth function and run outbound under your name. You get pipeline. The relationships stay yours.
- Stat cards (Customizer stats 3 and 4) [CONFIRM]: 17 · Specialists across channels and industries / 60+ · B2B clients across SaaS, services and enterprise

### 4.2 Story (`#story`) [CONFIRM: founder to approve the story]

- Eyebrow: Our story
- H2: We started with accounting firms. *We stayed for the craft.*
- Paragraph 1: Galactic Buzz began as a growth partner for CPA, CFO and fintech firms. The pattern was the same everywhere: firms that were excellent at the work and short on time to win more of it.
- Paragraph 2: Agencies sent from their own accounts and left with the relationships. In-house hires took months and walked out with their own networks. So we built the opposite: a team that works inside your firm, under your name, and leaves everything it builds with you.

### 4.3 Principles (`#principles`)

- Eyebrow: How we work
- H2: Six things *we don't compromise on.*
- Cards (number / H3 / line):
  1. 01 / Your name, your relationships / We work from your profile and your brand. Nothing we build disappears when a contract ends.
  2. 02 / Humans, not bots / Every request, email and reply is written by a person who has read the prospect's profile.
  3. 03 / Consistency beats bursts / Outbound pays off when it never stops. We keep it running while you're busy with clients.
  4. 04 / Say no early / If a prospect isn't a fit, we don't message them, however tempting the volume.
  5. 05 / Show the work / Weekly numbers, real conversations and what we're changing next.
  6. 06 / Your reputation first / It's your name on every message. We write like it.

### 4.4 Team grid (`#team`)

- Eyebrow: The team
- H2: The people behind *your pipeline.*
- Lead: Researchers, writers, callers and client leads, across time zones.
- Grid: Team custom post type (photo, name, role, time zone, LinkedIn, "Ask me about", bio). [EDITABLE in Team]
- Card hover hint (screen-reader label pattern): "{Name}, {Role}. View profile"
- Pop-up labels: Time zone · Ask me about · [Button (secondary): LinkedIn profile ↗]
- Empty state (no members published): Team profiles are on their way. In the meantime, [Link: say hello → /contact/#message].

### 4.5 How we work with clients (`#rhythm`)

- Eyebrow: Working together
- H2: A rhythm you can *set your week by.*
- Timeline:
  1. WEEK 1 / Kickoff / Your service, your best clients, your voice. One call is all we need to start.
  2. WEEK 1 / Approvals · You / You review the messaging for each channel. Nothing sends before you say yes.
  3. FROM 48 HOURS / Launch / First sequences go live, in small batches while we learn. [CONFIRM]
  4. EVERY WEEK / Report and check-in / Conversations, warm leads, meetings and what we change next. [CONFIRM: weekly sync]
  5. EVERY MONTH / Review / A look at what's compounding and where to push next.
- Visual: V11 (static, max 860px).

### 4.6 Two doors

- Card 1 (clients): H3 "Want this team on your pipeline?" · Line: "Book a 30-minute call. We'll show you what month one looks like." · [Button: Book a call → /contact/#book]
- Card 2 (candidates, ink): H3 "Want to do this work?" · Line: "We hire researchers, writers, callers and client leads who care about the details." · [Button (yellow): See open roles → /join/#roles]

---

## 5. Work with us (`/join/`)

**SEO title:** Work with us | Careers at Galactic Buzz
**Meta description:** Join the team that runs outbound for B2B firms in the US, UK, UAE and Australia. Research, BD, calling, copywriting and client success roles.

### 5.1 Hero

- Eyebrow: Work with us
- H1: Do the work *behind the pipeline.*
- Lead: We're researchers, writers, callers and client leads who run outbound for B2B service firms in the US, UK, UAE and Australia. We hire people who care about the details.
- [Button: See open roles → #roles]
- [Button (secondary): Apply now → #apply]
- Side mock "Your first week" (Example pill): rows with check icons:
  - Meet your client lead and your first client's story
  - Learn our research and writing standards
  - Shadow live conversations and calls
  - Ship your first approved piece of work

### 5.2 What it's like (`#culture`)

- Eyebrow: What it's like
- H2: Craft over volume. *Every time.*
- Cards (H3 / line):
  1. **Real names on the line.** You work on real firms' profiles and inboxes. Judgement matters more than speed.
  2. **Every channel, one team.** LinkedIn, email, calls and content sit side by side, so you learn how they fit together.
  3. **Clear standards, clear feedback.** You know what good looks like, and you hear how you're doing. [CONFIRM]
  4. **Four markets.** You'll work with buyers in the US, UK, UAE and Australia, on their hours. [CONFIRM: shift expectations]

### 5.3 Roles (`#roles`) [EDITABLE: `gb_roles()` array; client to confirm which roles are open]

- Eyebrow: Roles
- H2: Who we *hire.*
- Lead: We hire for these roles through the year. Don't see yours? Apply anyway and tell us what you'd do.
- Column labels: Role · What you'll do · What we look for

1. **Research analyst** (`data-role="research"`)
   - What you'll do: Build target lists, verify contacts and write the research notes every message starts from.
   - What we look for: Curiosity, accuracy and a feel for what makes a company tick.
2. **BD and outreach specialist** (`data-role="bd"`)
   - What you'll do: Run LinkedIn and email outreach on client profiles, manage inboxes and hand over warm conversations.
   - What we look for: Clear written English, good judgement and calm follow-through.
3. **Cold caller** (`data-role="calling"`)
   - What you'll do: Make researched calls to prospects in the US, UK, UAE and Australia and book meetings.
   - What we look for: Confidence on the phone, good listening and comfort with "not now".
4. **Copywriter** (`data-role="copy"`)
   - What you'll do: Write messages, sequences, profiles and posts in each client's voice.
   - What we look for: Short, plain writing and the ability to sound like someone else.
5. **Client success lead** (`data-role="success"`)
   - What you'll do: Own client relationships, run weekly reports and check-ins, and keep every channel on track.
   - What we look for: Organisation, clear communication and commercial sense.

Link on each row: Apply for this role →

### 5.4 How hiring works (`#hiring`) [EDITABLE]

- Eyebrow: Hiring
- H2: Four steps. *No surprises.*
- Timeline:
  1. Apply / A short form. A link to your LinkedIn profile is enough; a CV is optional.
  2. A short task / A small, real-world exercise for your role, so we see how you think.
  3. Conversations / Meet the people you'd work with. Ask us anything.
  4. Offer / A clear offer and a planned first week.
- Note under timeline: We read every application. [CONFIRM]

### 5.5 Apply (`#apply`) · form `#joinForm`, form key `join`

- H2: Apply to *Galactic Buzz.*
- Lead: About five minutes.
- Fields (label / type / notes):
  1. Full name / text / required, `autocomplete="name"`
  2. Email / email / required, `autocomplete="email"`
  3. Phone or WhatsApp (optional) / tel
  4. Where are you based? / text / required, placeholder "City, country"
  5. Which role? / radio chips / required: Research analyst · BD and outreach · Cold calling · Copywriting · Client success · Something else
  6. LinkedIn profile / url / required, placeholder "https://www.linkedin.com/in/…"
  7. CV or portfolio link (optional) / url / placeholder "Google Drive, Dropbox or your site"
  8. Relevant experience / select / required: Less than 1 year · 1–3 years · 3–5 years · 5+ years
  9. Tell us about a piece of outreach, writing or a call you're proud of / textarea / required, help text "A few lines is fine."
  10. When could you start? / select: Now · Within a month · In 1–3 months · Just exploring
  11. Consent checkbox / required: "I agree that Galactic Buzz can store my application to consider me for roles. See the [privacy policy → /privacy-policy/]."
- Submit button: Send application
- Note next to button: No CV needed to apply.
- Side card (ink) H3: What we look for · bullets: Clear, plain English · Care for the details · Curiosity about how businesses buy · Calm follow-through · Line under: Prefer email? Write to hello@galacticbuzz.io with "Careers" in the subject.
- Success panel `#joinDone`:
  - Chip: Application received
  - H3: Thanks{, Name}. We've got it.
  - Line: We'll be in touch by email. If your role is a fit, the next step is a short task.
  - [Button (secondary): Back to the homepage → /]

---

## 6. Get started (`/contact/`, page title "Get started")

**SEO title:** Get started | Book a call with Galactic Buzz
**Meta description:** Book a 30-minute call about your buyers, channels and first month, or send us a message. You'll talk to a person, not a sales script.

### 6.1 Hero

- Eyebrow: Get started
- H1: Let's talk about *your pipeline.*
- Lead: Book a 30-minute call or send a message. You'll talk to a person, not a sales script.
- Route cards (eyebrow / H3 / line / link):
  1. GROW YOUR PIPELINE / Book a call / 30 minutes on your buyers, your channels and what month one looks like. / Pick a time → #book
  2. ANYTHING ELSE / Send a message / Partnerships, press, careers or a quick question. / Write to us → #message
  3. HIRING A VENDOR? / Find a partner / Looking for an accounting, data, AI or software firm? We can introduce you. / Start a brief → /find-a-partner/

### 6.2 Book (`#book`)

- Eyebrow: Book a call
- H2: Thirty minutes. *A clear plan.*
- Lead: We'll look at who you sell to, which channels fit, and what your first month would look like.
- H4: Bring to the call
  - Your three best clients, and why they bought.
  - The markets you want to grow in.
  - Your LinkedIn profile link.
- **If `booking_url` is set:** Calendly inline embed (frame title "Book a time"). Line under it: Can't find a time that works? [Link: Send a message → #message]
- **If `booking_url` is empty:** form `#callForm` (form key `call`), heading "Request a call", lead "Pick a preferred time and we'll confirm by email."
  1. Your name / text / required
  2. Work email / email / required
  3. Firm name / text / required
  4. Website (optional) / url
  5. Your industry / select / required: Offshore accounting · IT services & software · SaaS · Fractional CFO or finance · Design studio · Data engineering · AI / ML · PropTech · Other B2B service
  6. Where do you want clients? / checkbox chips: US · UK · UAE · Australia · Other
  7. Channels you're interested in / checkbox chips: LinkedIn · Cold email · Cold calling · Branding & content · BD automation · Not sure yet
  8. Preferred day / date / required
  9. Preferred time / radio chips: Morning · Afternoon · Evening
  10. Your time zone / select, prefilled from the browser: ET · CT · MT · PT · UK · UAE · AEST/AEDT · IST · Other
  - Submit: Request a call
  - Success `#callDone`: Chip "Request sent" · H3 "Thanks. We'll confirm a time by email." · Line "Before the call, send us your LinkedIn profile and your three best clients if you can." · What happens next: 1. We confirm a time, usually within one working day. [CONFIRM] 2. We review your profile and market before the call. 3. On the call, we map your first month.

### 6.3 Message (`#message`) · form `#msgForm`, form key `message`

- Eyebrow: Send a message
- H2: How can *we help?*
- Fields:
  1. Topic / radio chips: Outbound for my firm · Partnership · Careers · Press · Something else
  2. Name / text / required
  3. Email / email / required
  4. Company (optional) / text
  5. Message / textarea / required, placeholder "A few lines is plenty."
- Submit: Send message
- Note next to button: We reply within one working day. (Customizer reply-time text)
- Success `#msgDone`: Chip "Message sent" · H3 "Thanks. We've got your message." · Line "We'll reply to the email you gave us." · [Button (secondary): Send another]

**Contact details card**
- H3: Contact details
- EMAIL · hello@galacticbuzz.io · [Copy] → toast "Email copied"
- PHONE / WHATSAPP · +91 94262 47111 · +91 95588 38108
- LINKEDIN · Galactic Buzz ↗ (https://www.linkedin.com/company/galactic-buzz/)
- HOURS · Mon–Fri, covering US, UK, UAE and Australian business hours
- Line: We reply within one working day. [CONFIRM]

### 6.4 Find a partner strip

- H3: Looking to hire a firm, not grow one?
- Line: We introduce businesses to vetted accounting, data, AI and software firms. Free for buyers.
- [Button (secondary): Find a partner → /find-a-partner/]

---

## 7. Find a partner (`/find-a-partner/`)

Linked from the footer and Get started only. Copy tightened from v1. [CONFIRM all business-model statements on this page: free for buyers, firms pay to be listed, the four checks, up to three firms.]

**SEO title:** Find a partner | Vetted accounting, data, AI and software firms | Galactic Buzz
**Meta description:** Tell us the job. We check the firms and introduce up to three that fit: accounting outsourcing, data sourcing, agentic AI and SaaS development. Free for buyers.

### 7.1 Hero

- Eyebrow: For businesses hiring a vendor
- H1: Find a partner *you'd actually hire.*
- Lead: Accounting teams, data providers, AI builders and software developers. Tell us the job. We check the firms and introduce up to three that fit. Free for buyers.
- Sentence form `#heroBrief`: "I need [service select] for my business in [country select]." · Button: Start my brief · Note: About 2 minutes
  - Service options (grouped): Accounting outsourcing: bookkeeping, tax preparation, payroll · Data sourcing: training data, data labelling, B2B data enrichment · Agentic AI: an AI agent for back-office work, workflow automation · SaaS & software: a SaaS product build, QA & testing, cloud & DevOps
  - Country options: the USA, the UK, Canada, Australia, the UAE, another country
- Visual: V16 (Example).

### 7.2 How it works

- Eyebrow: How it works
- H2: From brief to *intro call.*
- Timeline:
  1. Send a short brief / What you need, the tools you use and your budget. No phone number needed.
  2. Get up to three firms / A person on our team picks firms that fit and sends you the shortlist with notes.
  3. Meet the ones you like / We set up the intro calls. You agree terms directly with the firm.

### 7.3 What we cover

- Eyebrow: What we cover
- H2: Four specialties. *Other requests welcome.*
- Lead: These are the areas where we know the firms best. Need something else? Describe it in your brief.
- Cards:
  1. **Accounting outsourcing** · chips: Bookkeeping · Tax preparation · CPA back-office · Payroll · Month-end close · note: QuickBooks · Xero · NetSuite · UltraTax
  2. **Data sourcing** · chips: AI training data · Labelling & annotation · Web data collection · B2B data enrichment · note: Quality sampling · Licensing checked · GDPR
  3. **Agentic AI** · chips: Back-office AI agents · Document processing · Support automation · Workflow integration · note: Human review built in · Runs on your systems
  4. **SaaS & software** · chips: Product builds · Team extension · QA & testing · Cloud & DevOps · note: NDA · IP assignment · SOC 2 on request
- Checks card H3: How we check every firm · line: Before a firm reaches your shortlist, we check four things. You see the results with each introduction.
  - **Company and history.** Registration, years trading, team size.
  - **Client references.** We speak to two of their current clients.
  - **Data security.** NDA, access controls, certificates.
  - **Communication.** A call with the person who would run your work.
- Small card H4: Free for buyers · line: Firms pay to be in our network. You never pay us for an introduction.

### 7.4 Brief (`#brief`) · wizard `#matchWiz`, form key `brief`

- H2: Start *your brief.*
- Lead: About two minutes. A person on our team reads every brief.
- Step labels: 1 · Need · 2 · Details · 3 · Contact
- **Step 1** H3: What do you need help with? · picker cards: Accounting outsourcing · Data sourcing · Agentic AI · SaaS & software · Something else. Service chips per category as in v1. "Something else" shows field "What do you need?" placeholder "e.g. a market research team, a recruitment partner".
- **Step 2** H3: A few details · Tools or tech stack (placeholder "e.g. QuickBooks Online, or React + AWS") · Where is your business? (USA · UK · Canada · Australia · UAE · Other) · Monthly budget in USD (range: Under $1K · $1–2K · $2–4K · $4–10K · $10–20K · $20K+) · When do you want to start? (ASAP · This month · 1–3 months · Just exploring) · Anything else? (optional, placeholder "A few lines about the work")
- **Step 3** H3: Where should we send your shortlist? · Name · Company · Work email · Website (optional) · consent checkbox: "Share my brief with the firms on my shortlist. See the privacy policy."
- Buttons: Back · Continue · (last step) Send brief
- Summary card H4: Your brief · rows: Need · Services · Details · Company · empty value "Not chosen yet" / "—" · promises: Free for buyers · Read by a person · Shared only with your shortlist
- Success `#briefDone`: Chip "Brief received" · H3 "Thanks{, Name}. We're on it." · Line "A copy is on its way to {email}." · Next: 1. We read your brief, and may email one or two questions. 2. You get your shortlist: up to three firms, with our notes. 3. You meet the ones you like. We set up the calls. · [Button (secondary): Send another brief]

(The budget range is the only place on the site where money appears. It is the buyer's budget for a third-party firm, not Galactic Buzz pricing.)

### 7.5 FAQ

- H2: Questions *from buyers.*
1. **Is it really free?** Yes. Firms pay to be in our network. You agree fees directly with the firm you hire.
2. **Who sees my brief?** Only our team, and then only the firms on your shortlist. We don't sell or publish briefs.
3. **What if none of the firms fit?** Tell us why and we'll look again.
4. **Do the firms work on our hours?** You set the overlap you need, and we only suggest firms that can meet it.

---

## 8. 404

**SEO title:** Page not found | Galactic Buzz
**Meta:** `noindex`.

- Eyebrow: 404
- H1: The lights are off *on this page.*
- Lead: The link may be old or mistyped. Here's the way back.
- [Button: Go to the homepage → /]
- [Button (secondary): Get started → /contact/]
- Links row: Services · Who we serve · Team · Work with us

---

## 9. Footer

- Brand block: logo + wordmark · line: "Your embedded GTM team. We run the outreach under your name. You keep the relationships." · [Button: Book a call → /contact/#book]
- Column SERVICES: LinkedIn outreach → /services/#linkedin · Cold email → /services/#cold-email · Cold calling → /services/#cold-calling · Branding & content → /services/#branding · BD automation → /services/#automation
- Column COMPANY: Team → /about/ · Who we serve → /who-we-serve/ · Work with us → /join/ · Get started → /contact/
- Column MORE: Find a partner → /find-a-partner/ · LinkedIn ↗ → Customizer LinkedIn URL · Privacy → /privacy-policy/ · Terms → /terms/
- Bottom line: © {current year} Galactic Buzz LLP · galacticbuzz.io
- Giant wordmark (decorative, `aria-hidden`): GALACTIC BUZZ

---

## 10. Generic pages

Privacy policy and Terms keep their v1 text (from `inc/setup.php`), with "Galacticbuzz" replaced by "Galactic Buzz" and the legal entity "Galactic Buzz LLP" named where the operator is identified. Add to the privacy policy one sentence on job applications: "If you apply for a role, we keep your application to consider you for current and future roles, and delete it on request."

---

## 11. Customizer defaults to seed

Panel: **Galactic Buzz**. Every value below is a default the client can change. Anything marked [CONFIRM] needs the client's sign-off before launch.

### 11.1 Contact & booking

| Setting | Default |
| --- | --- |
| Public email address | hello@galacticbuzz.io |
| Send form submissions to (several allowed, comma-separated) | amardeep@galacticbuzz.io, amit@galacticbuzz.io |
| Phone / WhatsApp 1 | +91 94262 47111 |
| Phone / WhatsApp 2 | +91 95588 38108 |
| Company LinkedIn URL | https://www.linkedin.com/company/galactic-buzz/ |
| Calendly or Cal.com link | https://calendly.com/galacticbuzz/meet |
| Working hours | Mon–Fri, covering US, UK, UAE and Australian business hours |
| Reply-time promise | We reply within one working day. [CONFIRM] |

### 11.2 Stats (new section; each stat hidden when its value is empty) [CONFIRM all, client-provided, unverified]

| # | Value | Label | Used on |
| --- | --- | --- | --- |
| 1 | 3× | Reply rate vs. industry average | Home proof |
| 2 | 48h | From kickoff to first sequences live | Home proof |
| 3 | 17 | Specialists across channels and industries | Home proof, Team hero |
| 4 | 60+ | B2B clients across SaaS, services and enterprise | Home proof, Team hero |
| 5 | 5,000–10,000 | Verified contacts reached per month | Services · Cold email |
| — | Footnote | Figures provided by Galactic Buzz. | Under stat rows |

Note: "48 hours" also appears in running copy (Home comparison, compounding, FAQ; Services foundation; Team rhythm). If the client changes stat 2, update those lines too, or build them to read the stat value.

### 11.3 Testimonials (3 slots; each renders only when its quote is filled) [CONFIRM: permission to publish each name, company, quote and metric]

| Slot | Quote | Short quote (hero card) | Name | Company / role | Metric value | Metric label |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | We went from cold outreach anxiety to 8 qualified calls in our first month. The team feels genuinely embedded in our business. | The team feels genuinely embedded in our business. | Randeep S. | NVS Analytics | 8 | meetings, month 1 |
| 2 | I stopped worrying about pipeline. Galactic Buzz handles the top of funnel completely — I just show up to the calls they book. | (empty) | Ishan S. | Prime Techno Works | 3× | pipeline growth |
| 3 | Other agencies give you activity metrics. Galactic Buzz gives you conversations. That's the difference — they care about conversations, not clicks. | They care about conversations, not clicks. | Colin R. | Fractional CRO | 62% | email open rate |

Add a checkbox per slot: "Feature this quote" (default on for slot 3), which places it as the full-width featured quote in Home proof.

### 11.4 Other editable content (code, one place each)

- Verticals: `gb_verticals()` in `inc/content.php` (§3.2).
- Roles: `gb_roles()` in `inc/content.php` (§5.3).
- Team: the Team custom post type.

---

## 12. Claims register (everything the client must confirm)

| # | Claim | Where | Source |
| --- | --- | --- | --- |
| 1 | 3× reply rate vs. industry average | Home proof | Team page |
| 2 | 48h from kickoff to first sequences live | Home (comparison, compounding, FAQ, proof), Services foundation, Team rhythm | Team page |
| 3 | 17 specialist team members | Home proof, Team hero | Team page |
| 4 | 60+ B2B clients | Home proof, Team hero | Team page |
| 5 | 5,000–10,000 contacts reached per month | Services · Cold email | Client brief |
| 6 | Testimonial: Randeep S., NVS Analytics, "8 meetings in month 1" | Home hero, Home proof | Team page; publishing permission needed |
| 7 | Testimonial: Ishan S., Prime Techno Works, "3× pipeline growth" | Home proof | Team page; publishing permission needed |
| 8 | Testimonial: Colin R., Fractional CRO, "62% email open rate" | Home hero, Home proof | Team page; publishing permission needed |
| 9 | Monthly retainer plus commission | Home comparison, FAQ | Client brief; confirm it may be mentioned |
| 10 | Two or three LinkedIn profiles recommended | Home compounding, Services LinkedIn | Client brief |
| 11 | Email process details: SPF/DKIM/DMARC set-up, mailbox daily caps, daily deliverability checks (bounces, complaints, inbox placement, blacklists), suppression of existing clients | Home craft, Services cold email | Standard practice implied by the brief; ops team to confirm |
| 12 | Who owns the sending domains after an engagement ends | Home FAQ 6 | Not stated anywhere |
| 13 | How LinkedIn access is handled (login sharing vs. delegated access) | Services LinkedIn "You do" | Not stated anywhere |
| 14 | Weekly sync / regular check-in, monthly review | Services included, Team rhythm | Team page ("weekly syncs"), v1 ("monthly review") |
| 15 | Works in the client's CRM or sets one up | Services BD automation | Inferred; confirm |
| 16 | Reply within one working day | Contact, Customizer | v1 Customizer default |
| 17 | Origin story (CPA, CFO and fintech firms first) | Team story, Who we serve | Old site positioning; founder to approve wording |
| 18 | Hiring: roles, "We read every application", short task step, "No CV needed" | Work with us | Generic; client to edit |
| 19 | Find a partner: free for buyers, firms pay to be listed, four checks incl. calling two client references, up to three firms | Find a partner | v1 live copy; confirm still true |
