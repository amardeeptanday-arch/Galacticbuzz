<?php
/**
 * Services (/services/). Layout: DESIGN.md §8.2. Copy: CONTENT.md §2.
 * phpcs:disable WordPress.Security.EscapeOutput -- helpers return escaped HTML.
 */
get_header();
$gb_launch = gb_mod( 'launch_time' );
?>

<section class="hero hero--center dotted" aria-labelledby="hero-h">
	<div class="wrap wrap-narrow hero__center">
		<?php echo gb_eyebrow( 'Services' ); ?>
		<h1 id="hero-h"><?php echo gb_h( 'Five channels. One team. *Your name.*' ); ?></h1>
		<p class="lead">Here is exactly how we set up each channel, what we do, what you do, and why it works differently from the usual agency playbook.</p>
	</div>
</section>
<nav class="tabrail" id="tabrail" aria-label="Channels">
	<div class="tabrail__in">
		<a href="#linkedin">LinkedIn</a>
		<a href="#cold-email">Cold email</a>
		<a href="#cold-calling">Cold calling</a>
		<a href="#branding">Branding &amp; content</a>
		<a href="#automation">BD automation</a>
	</div>
</nav>

<section class="sec" id="foundation" aria-labelledby="found-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'Where every engagement starts', 'Four steps *before the first message.*', 'Every channel runs on the same groundwork. It’s why the first batch already feels warm.', array( 'id' => 'found-h' ) ); ?>
		<div class="found">
			<?php
			echo gb_timeline( array(
				array( 'phase' => 'Week 1', 't' => 'Discovery and ICP mapping', 'b' => 'We learn your service, your wins and your best clients, then build a target list from them. Your ideal customer profile comes from your existing wins, not assumptions.' ),
				array( 'phase' => 'Week 1', 't' => 'Messaging architecture', 'b' => 'We write channel-specific messages, sequences and talk tracks that sound like you. Everything goes through your approval before it sends.', 'you' => true ),
				array( 'phase' => 'From ' . $gb_launch, 't' => 'Launch and iterate', 'b' => 'First sequences go live within ' . $gb_launch . ' of kickoff. We track replies and adjust fast. Within two weeks there’s real data on what to keep and what to cut.' ),
				array( 'phase' => 'Ongoing', 't' => 'Meetings on your calendar', 'b' => 'Positive replies come to you as warm introductions. We handle the scheduling, so you don’t chase anyone.', 'you' => true, 'hl' => true ),
			) );
			?>
			<div class="found__vis"><?php echo gb_v13_frame(); ?></div>
		</div>
	</div>
</section>

<section class="sec sec--ruled channel" id="linkedin" aria-labelledby="li-h">
	<div class="wrap">
		<div class="channel__head">
			<?php echo gb_sec_head( 'LinkedIn outreach', 'Human outreach, *from your own profile.*', 'Every request, message and reply is written by a person who has read the prospect’s profile. You step in when a conversation is warm.', array( 'id' => 'li-h', 'num' => '01' ) ); ?>
			<?php echo gb_fact_chips( array( 'From your own profile', 'No automation tools', 'Daily inbox management' ) ); ?>
		</div>
		<div class="split split--5-7 channel__body">
			<div class="channel__text">
				<h3>How we set it up</h3>
				<?php
				echo gb_setup_list( array(
					array( 'Profile first.', 'We tighten your headline, About and Featured section, so the people we reach have a reason to reply. (See Branding & content.)' ),
					array( 'A list built from your wins.', 'We find people like your best clients: role, firm size, market and recent signals.' ),
					array( 'Research before every request.', 'Each connection note refers to something real: a post, a hire, a new office.' ),
					array( 'Follow-ups in your voice.', 'Short, specific and useful. Never a pitch pasted into a chat.' ),
					array( 'The inbox, handled daily.', 'We reply, qualify and keep threads moving within your approved messaging.' ),
					array( 'A warm handover.', 'When someone wants to talk, you get a brief and a booked time.' ),
				) );
				?>
			</div>
			<div class="channel__vis"><?php echo gb_v5_linkedin(); ?></div>
		</div>
		<?php
		echo gb_diff_cards( array(
			array( 'No bots, ever.', 'No automation tools touch your LinkedIn account. That protects your profile and your reputation.' ),
			array( 'The network is yours.', 'Every connection stays on your profile and keeps growing after each campaign.' ),
			array( 'More profiles, more momentum.', 'We recommend two or three profiles from your team, each with its own voice.' ),
		) );
		echo gb_wedo(
			array( 'Profile tune-up', 'Prospect research', 'Connection notes', 'Follow-ups', 'Inbox management', 'Handover briefs' ),
			array( 'Approve the messaging', 'Share your login securely or give us access the way you prefer', 'Take the warm conversations' )
		);
		?>
	</div>
</section>

<section class="sec sec--wash channel channel--flip" id="cold-email" aria-labelledby="ce-h">
	<div class="wrap">
		<div class="channel__head channel__head--stat">
			<div>
				<?php echo gb_sec_head( 'Cold email', 'Cold email, *engineered for the inbox.*', 'Most cold email fails before anyone reads it. It lands in spam, bounces, or sounds like everyone else’s. We build the sending system first, then write emails worth opening.', array( 'id' => 'ce-h', 'num' => '02' ) ); ?>
				<?php echo gb_fact_chips( array( 'Your main domain never sends', 'Verified lists only', 'Watched daily' ) ); ?>
			</div>
			<?php $gb_s5 = gb_stat( 5 ); if ( $gb_s5 ) : ?>
			<div class="card stat-card"><dl class="stats stats--single"><div class="stat"><dt class="stat__v"><?php echo esc_html( $gb_s5['v'] ); ?></dt><dd class="stat__l"><?php echo esc_html( $gb_s5['l'] ); ?></dd></div></dl><?php $gb_note = gb_mod( 'stats_note' ); if ( $gb_note ) : ?><p class="stats-note"><?php echo esc_html( $gb_note ); ?></p><?php endif; ?></div>
			<?php endif; ?>
		</div>
		<div class="split split--5-7 channel__body">
			<div class="channel__text">
				<h3>The sending system</h3>
				<?php
				echo gb_setup_list( array(
					array( 'Dedicated sending domains.', 'We register separate domains that read as your brand, such as a “try” or “team” version of your name. Your main domain never carries cold email risk.' ),
					array( 'Mailboxes, authenticated.', 'Each domain gets a small set of mailboxes with SPF, DKIM and DMARC records set up, so inbox providers can confirm the mail really comes from you.' ),
					array( 'Warm-up before volume.', 'New mailboxes start slow and build a sending history for a few weeks before campaigns run at full volume.' ),
					array( 'Safe daily limits.', 'Sending is spread across mailboxes with a daily cap on each, so no single address looks like a bulk sender.' ),
				), 1 );
				?>
				<h3>The list</h3>
				<?php
				echo gb_setup_list( array(
					array( 'Built from your ideal customer.', 'Role, company size, market, tools and timing signals, drawn from the clients you already win.' ),
					array( 'Verified before use.', 'Every address is checked. Invalid and risky ones come off. Your existing clients and open deals go on a do-not-contact list.' ),
					array( 'Researched where it counts.', 'Your best-fit prospects get a first line written from real research, not a merge field pretending to be personal.' ),
				), 5 );
				?>
			</div>
			<div class="channel__vis"><?php echo gb_v6_domains(); ?></div>
		</div>
		<div class="pipe-wrap"><?php echo gb_v7_pipeline(); ?></div>
		<div class="ce-more">
			<div>
				<h3>The writing</h3>
				<?php
				echo gb_setup_list( array(
					array( 'Short, plain, one idea.', 'Written the way one professional writes to another. Every campaign gets your approval before it sends.' ),
					array( 'Tested in small batches.', 'We try angles on small groups first and keep what earns replies.' ),
				), 8 );
				?>
			</div>
			<div>
				<h3>The watch</h3>
				<?php
				echo gb_setup_list( array(
					array( 'Deliverability, checked daily.', 'Bounce rates, spam complaints, inbox placement and blacklists. If a mailbox slips, we pause it and fix it before it costs you.' ),
					array( 'Replies read by people.', 'Every reply is read and answered by our team. Interested prospects reach you with context and a booked time.' ),
				), 10 );
				?>
			</div>
		</div>
		<?php
		echo gb_diff_cards( array(
			array( 'Your main domain stays clean.', 'It never sends cold email, so your everyday mail keeps landing.' ),
			array( 'We watch the system, not just the results.', 'Deliverability is checked every day, not after replies dry up.' ),
			array( 'Judged by conversations.', 'We report replies and meetings, not opens and clicks.' ),
		) );
		echo gb_wedo(
			array( 'Domains and mailboxes', 'Authentication and warm-up', 'List building and verification', 'Research and writing', 'Sending and monitoring', 'Reply handling' ),
			array( 'Approve the copy', 'Tell us who’s off-limits', 'Take the meetings' )
		);
		?>
	</div>
</section>

<section class="sec channel" id="cold-calling" aria-labelledby="cc-h">
	<div class="wrap">
		<div class="channel__head">
			<?php echo gb_sec_head( 'Cold calling', 'Calls that *continue the conversation.*', 'Our callers ring people who have already seen your name on LinkedIn or in their inbox. Every call is prepared, so it sounds like a follow-up, not an interruption.', array( 'id' => 'cc-h', 'num' => '03' ) ); ?>
			<?php echo gb_fact_chips( array( 'Human callers', 'No auto-diallers', 'Every call briefed' ) ); ?>
		</div>
		<div class="split split--5-7 channel__body">
			<div class="channel__text">
				<h3>How we set it up</h3>
				<?php
				echo gb_setup_list( array(
					array( 'A call list from active prospects.', 'We start with people who have engaged: accepted a request, replied “not now”, or visited your profile.' ),
					array( 'A brief for every dial.', 'Firm, role, recent news and the last touch, on one card.' ),
					array( 'Talk tracks, not scripts.', 'Built from your approved messaging, with answers to the objections your buyers actually raise.' ),
					array( 'Voicemails worth returning.', 'Short, specific and tied to the email they’ll see next. Every voicemail is a small pitch.' ),
					array( 'Notes logged, next step set.', 'Every outcome goes into your CRM with a follow-up date.' ),
					array( 'Meetings booked.', 'Straight onto your calendar, with the call notes attached.' ),
				) );
				?>
			</div>
			<div class="channel__vis"><?php echo gb_v8_call(); ?></div>
		</div>
		<?php
		echo gb_diff_cards( array(
			array( 'Researched, human calls.', 'No auto-diallers, no reading from a script.' ),
			array( 'One story across channels.', 'The call picks up where the email and the LinkedIn note left off.' ),
			array( 'Added where it fits.', 'We use the phone for buyers who pick up, alongside LinkedIn and email, not by default.' ),
		) );
		echo gb_wedo(
			array( 'Call lists', 'Call briefs', 'Talk tracks', 'Calls and voicemails', 'Notes in your CRM', 'Booking' ),
			array( 'Approve the talk track', 'Take the meetings' )
		);
		?>
	</div>
</section>

<section class="sec sec--wash channel channel--flip" id="branding" aria-labelledby="br-h">
	<div class="wrap">
		<div class="channel__head">
			<?php echo gb_sec_head( 'Branding & content', 'They’ll check your profile. *Make it convert.*', 'Every good message sends people to your profile. If it’s vague, the reply never comes. We fix that first, then keep it alive with content in your voice.', array( 'id' => 'br-h', 'num' => '04' ) ); ?>
			<?php echo gb_fact_chips( array( 'Positioning', 'Profile rebuild', 'Posts in your voice' ) ); ?>
		</div>
		<div class="split split--5-7 channel__body">
			<div class="channel__text">
				<h3>How we set it up</h3>
				<?php
				echo gb_setup_list( array(
					array( 'Positioning.', 'Who you help, the problem you solve and why you, in one sentence your buyer understands.' ),
					array( 'Profile rebuild.', 'Headline, About, banner and Featured section, written for buyers, not recruiters.' ),
					array( 'Proof up front.', 'Your real case studies and outcomes, placed where prospects look first.' ),
					array( 'Content in your voice.', 'Regular posts drawn from your calls and ideas. You approve each one before it goes live.' ),
					array( 'One messaging kit.', 'The same story runs through your outreach, calls and content.' ),
				) );
				?>
			</div>
			<div class="channel__vis"><?php echo gb_v9_profile(); ?></div>
		</div>
		<?php
		echo gb_diff_cards( array(
			array( 'Built to support outreach.', 'Content exists to make your messages land, not to chase likes.' ),
			array( 'It sounds like you.', 'Every post starts with your ideas and ends with your approval.' ),
			array( 'One story everywhere.', 'Your profile, emails and calls say the same thing.' ),
		) );
		echo gb_wedo(
			array( 'Positioning', 'Profile copy', 'Banner and Featured', 'Post writing', 'Messaging kit' ),
			array( 'A short interview to start', 'Ideas and opinions as they come', 'Approve before anything goes live' )
		);
		?>
	</div>
</section>

<section class="sec channel" id="automation" aria-labelledby="au-h">
	<div class="wrap">
		<div class="channel__head">
			<?php echo gb_sec_head( 'BD automation', 'Automation for the plumbing. *People for the conversations.*', 'We automate the work around outreach so nothing falls through the gaps. We never automate the messages themselves on LinkedIn.', array( 'id' => 'au-h', 'num' => '05' ) ); ?>
			<?php echo gb_fact_chips( array( 'CRM set-up', 'Enrichment', 'Lead scoring', 'Trigger-based follow-ups' ) ); ?>
		</div>
		<div class="split split--5-7 channel__body">
			<div class="channel__text">
				<h3>How we set it up</h3>
				<?php
				echo gb_setup_list( array(
					array( 'CRM set-up or clean-up.', 'Stages, fields and owners that match how you actually sell. We work in your CRM if you have one and help set one up if you don’t.' ),
					array( 'Enrichment.', 'Contacts and companies filled in with role, size and firm details.' ),
					array( 'Lead scoring.', 'Prospects ranked by fit and engagement, so writers and callers work the best ones first.' ),
					array( 'Trigger-based follow-ups.', 'Tasks and reminders fire when a prospect moves: replied, booked, no-show, gone quiet.' ),
					array( 'Handover and reporting.', 'Warm leads routed to you with notes. Your weekly report comes from the same data.' ),
				) );
				?>
			</div>
			<div class="channel__vis"><?php echo gb_v10_crm(); ?></div>
		</div>
		<?php
		echo gb_diff_cards( array(
			array( 'Never automated messaging.', 'Automation moves data and tasks. People write to people.' ),
			array( 'Your CRM becomes the record.', 'Every conversation, note and next step, owned by you.' ),
			array( 'Nothing slips.', 'Every reply has an owner and a next step.' ),
		) );
		echo gb_wedo(
			array( 'CRM structure', 'Enrichment', 'Scoring', 'Triggers and tasks', 'Reporting' ),
			array( 'Give us access to your CRM, or let us set one up', 'Keep your meeting outcomes updated' )
		);
		?>
	</div>
</section>

<section class="sec sec--wash" id="included" aria-labelledby="inc-h">
	<div class="wrap split split--5-7">
		<div>
			<?php echo gb_sec_head( 'Every engagement', 'What you get, *whatever the mix.*', '', array( 'id' => 'inc-h' ) ); ?>
			<?php echo gb_checks( array( 'A kickoff call and your ideal customer profile, built from your wins.', 'Your approval on every message before it sends.', 'A weekly report on conversations, leads and meetings.', 'A regular check-in with your client lead.', 'A monthly review of what’s working and what changes next.' ), 'checks--lg' ); ?>
		</div>
		<div><?php echo gb_v11_report( false ); ?></div>
	</div>
</section>

<section class="sec sec--tight" aria-labelledby="rem-h">
	<div class="wrap">
		<div class="reminder">
			<div>
				<h2 class="h3" id="rem-h"><?php echo gb_h( 'Each month starts *where the last one ended.*' ); ?></h2>
				<p>Connections, threads and warmed domains carry over. That’s why results build from month three.</p>
			</div>
			<?php echo gb_v12_chart( true ); ?>
		</div>
	</div>
</section>

<?php
echo gb_cta_band(
	'Not sure which channels *fit?*',
	'Most clients start with LinkedIn and email, then add calls and content. We’ll suggest the right mix for your buyers on a 30-minute call.',
	array( 'Book a call', gb_url( 'contact', 'book' ) ),
	array( 'See who we serve', gb_url( 'who-we-serve' ) )
);
get_footer();
