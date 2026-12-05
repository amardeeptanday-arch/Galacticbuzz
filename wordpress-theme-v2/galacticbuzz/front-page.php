<?php
/**
 * Home (/). Layout: DESIGN.md §8.1. Copy: CONTENT.md §1.
 * phpcs:disable WordPress.Security.EscapeOutput -- helpers return escaped HTML.
 */
get_header();

/**
 * Comparison mark: yes, part or no, always with its text label.
 */
function gb_mark( $text ) {
	$t = trim( $text );
	if ( preg_match( '/^Yes/', $t ) ) {
		$k = 'yes';
	} elseif ( preg_match( '/^No\b/', $t ) ) {
		$k = 'no';
	} else {
		$k = 'part';
	}
	$ic = 'yes' === $k ? '<span class="mk mk--yes">' . gb_icon( 'check', 14 ) . '</span>' : ( 'part' === $k ? '<span class="mk mk--part"></span>' : '<span class="mk mk--no"></span>' );
	return '<span class="mark mark--' . $k . '">' . $ic . '<span>' . esc_html( $t ) . '</span></span>';
}

$gb_launch = gb_mod( 'launch_time' );
$gb_rows   = array(
	array( 'Sends from your accounts', 'Yes', 'No · usually their own', 'Yes · your profile, your brand' ),
	array( 'Relationships stay with you', 'Partly · they sit on the rep’s own profile and leave with them', 'No', 'Yes · on your profile and in your CRM' ),
	array( 'LinkedIn, email, calling and content in one team', 'Rarely · one person, one channel', 'Partly · often one channel', 'Yes' ),
	array( 'Live in days, not months', 'No · hiring and ramp-up take months', 'Yes', 'Yes · first sequences within ' . $gb_launch . ' of kickoff' ),
	array( 'Nothing sends without your approval', 'Depends', 'Rarely', 'Yes' ),
	array( 'A weekly view of real conversations', 'Depends on the rep', 'Activity metrics', 'Yes' ),
	array( 'No hiring, managing or replacing', 'No', 'Yes', 'Yes' ),
);
?>

<section class="hero hero--home dotted" id="top" aria-labelledby="hero-h">
	<div class="wrap hero__grid">
		<div class="hero__copy">
			<?php echo gb_eyebrow( 'Virtual BD for B2B service firms' ); ?>
			<h1 id="hero-h"><?php echo gb_h( 'Your embedded GTM team. *Not an agency.*' ); ?></h1>
			<p class="lead">We run LinkedIn, cold email, calling and content in your name, from your own profile and your brand. You take the warm conversations. The relationships stay yours.</p>
			<div class="btn-row">
				<?php echo gb_btn( 'Book a call', gb_url( 'contact', 'book' ), 'primary', 'lg' ); ?>
				<?php echo gb_btn( 'See how it works', '#system', 'secondary', 'lg', '' ); ?>
			</div>
			<p class="hero__note">For B2B service firms selling into the US, UK, UAE and Australia.</p>
		</div>
		<div class="hero__visual">
			<span class="glow" aria-hidden="true"></span>
			<?php echo gb_hero_quotes(); ?>
			<?php echo gb_v1_mosaic(); ?>
		</div>
	</div>
</section>

<section class="marquee" aria-label="Industries we work with">
	<div class="marquee__track">
		<?php
		$gb_items = '';
		foreach ( gb_verticals() as $gb_v ) {
			$gb_items .= '<li>' . gb_icon( $gb_v['ic'], 20 ) . esc_html( $gb_v['short'] ) . '</li>';
		}
		echo '<ul class="marquee__list">' . $gb_items . '</ul><ul class="marquee__list marquee__dup" aria-hidden="true">' . $gb_items . '</ul>';
		?>
	</div>
</section>

<section class="sec" id="problem" aria-labelledby="problem-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'The problem', 'Most agencies hand you a CSV *and walk away.*', 'You know outbound works. What you lack is the time, the team and the consistency to run it every week.', array( 'id' => 'problem-h' ) ); ?>
		<div class="points">
			<div class="point"><p class="mono-label">No time</p><h3 class="h4">You sell when you can.</h3><p>Outbound needs someone on it every single day, not between client deadlines.</p></div>
			<div class="point"><p class="mono-label">Slow hires</p><h3 class="h4">An in-house team takes months.</h3><p>Hiring, training and managing BD people is expensive and slow, and it starts from zero when someone leaves.</p></div>
			<div class="point"><p class="mono-label">Rented relationships</p><h3 class="h4">Agencies send from their own accounts.</h3><p>When the contract ends, the conversations leave with them.</p></div>
		</div>
		<?php echo gb_v2_problem(); ?>
		<p class="caption-c">A list is where the work starts. A conversation on your calendar is where it ends.</p>
	</div>
</section>

<section class="sec sec--wash" id="embedded" aria-labelledby="embedded-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'How we work with you', 'The GTM team inside your company, *under your name.*', 'We plug into your growth function like an in-house team. LinkedIn outreach runs from your profile. Email goes out from domains set up in your brand. Every connection, thread and contact stays with you.', array( 'id' => 'embedded-h' ) ); ?>
		<?php echo gb_v3_who(); ?>
		<div class="duo">
			<div class="card duo__we">
				<h3>What we do</h3>
				<?php echo gb_checks( array( 'Build your ideal customer profile from your existing wins, not assumptions.', 'Research every prospect before we write a word.', 'Write and send across LinkedIn, email and phone.', 'Manage the inbox and every follow-up.', 'Hand over warm conversations with notes and a booked time.', 'Report every week on real conversations.' ) ); ?>
			</div>
			<div class="card card--ink duo__you">
				<h3>What you do</h3>
				<?php echo gb_checks( array( 'Join a kickoff call and share your best clients and your story.', 'Approve the messaging before anything sends.', 'Take the meetings.' ) ); ?>
				<p class="duo__note"><?php echo gb_icon( 'clock', 18 ); ?>That’s it. We handle the rest.</p>
			</div>
		</div>

		<div class="compare-block">
			<h3 class="compare-h"><?php echo gb_h( 'Better than a hire. *Built differently from an agency.*' ); ?></h3>
			<table class="compare">
				<caption class="sr-only">How an in-house BD hire, a typical agency and Galactic Buzz compare</caption>
				<thead>
					<tr>
						<td class="compare__blank"></td>
						<th scope="col">In-house BD hire</th>
						<th scope="col">Typical agency</th>
						<th scope="col" class="gbcol"><span class="gbcol__head"><img src="<?php echo esc_url( gb_logo_url( 64 ) ); ?>" width="20" height="20" alt="">Galactic Buzz</span></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $gb_rows as $gb_r ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $gb_r[0] ); ?></th>
						<td data-l="In-house hire"><?php echo gb_mark( $gb_r[1] ); ?></td>
						<td data-l="Agency"><?php echo gb_mark( $gb_r[2] ); ?></td>
						<td class="gbcol" data-l="Galactic Buzz"><?php echo gb_mark( $gb_r[3] ); ?></td>
					</tr>
					<?php endforeach; ?>
					<tr class="compare__pay">
						<th scope="row">How you pay</th>
						<td data-l="In-house hire">Salary, benefits, tools</td>
						<td data-l="Agency">Retainer</td>
						<td class="gbcol" data-l="Galactic Buzz">Monthly retainer plus commission</td>
					</tr>
				</tbody>
			</table>
			<p class="footnote">Comparison based on typical set-ups, not on any named firm.</p>
		</div>
	</div>
</section>

<section class="sec" id="system" aria-labelledby="system-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'The system', 'One prospect. Every channel. *One story.*', 'Channels work best together. The connection request makes the email familiar. The email makes the call expected. The call makes the meeting an easy yes.', array( 'id' => 'system-h' ) ); ?>
		<?php echo gb_v4_orchestration(); ?>

		<div class="channels">
			<?php
			$gb_ch = array(
				array( 'linkedin', 'LinkedIn outreach', 'Manual, human outreach from your own profile. No bots.', 'linkedin', '<div class="mini mini--li"><p class="bub bub--out">Mark, enjoyed your post on staffing before tax season.</p><p class="bub bub--in">Thanks for connecting.</p></div>' ),
				array( 'mail', 'Cold email', 'Dedicated domains, verified lists, deliverability watched daily.', 'cold-email', '<div class="mini mini--dom"><span class="mono">tryyourfirm.com</span>' . gb_pass_chips( '' ) . gb_chip( 'Ready', 'ok', 'check' ) . '</div>' ),
				array( 'phone', 'Cold calling', 'Researched, human calls that continue the conversation.', 'cold-calling', '<div class="mini mini--call"><span class="brief-card__label">Call brief</span><p><span>Why now</span>Hiring two staff accountants</p><p><span>Open with</span>Their hiring post</p></div>' ),
				array( 'pen', 'Branding & content', 'A profile and a story that turn a click into a reply.', 'branding', '<div class="mini mini--ba"><p class="mini__b">' . gb_chip( 'Before', 'sent' ) . '<span>Director at Your Firm</span></p><p class="mini__a">' . gb_chip( 'After', 'warm' ) . '<span>Month-end close for US CPA firms</span></p></div>' ),
				array( 'flow', 'BD automation', 'CRM and pipeline plumbing. Never automated messages.', 'automation', '<div class="mini mini--rule"><span class="rule">Replied ' . gb_icon( 'arrow', 14 ) . ' task for the writer</span><span class="rule">Meeting booked ' . gb_icon( 'arrow', 14 ) . ' brief to you</span></div>' ),
			);
			foreach ( $gb_ch as $gb_c ) :
				?>
			<article class="card chcard">
				<span class="ichip ichip--y"><?php echo gb_icon( $gb_c[0], 22 ); ?></span>
				<h3><?php echo esc_html( $gb_c[1] ); ?></h3>
				<p><?php echo esc_html( $gb_c[2] ); ?></p>
				<div class="chcard__vis" aria-hidden="true"><?php echo $gb_c[4]; ?></div>
				<a class="tlink" href="<?php echo gb_url( 'services', $gb_c[3] ); ?>">How it works <span class="sr-only">: <?php echo esc_html( $gb_c[1] ); ?></span><?php echo gb_icon( 'arrow', 16 ); ?></a>
			</article>
			<?php endforeach; ?>
		</div>
		<p class="center-link"><?php echo gb_text_link( 'See how each channel is set up', gb_url( 'services' ) ); ?></p>
	</div>
</section>

<section class="sec sec--wash" id="craft" aria-labelledby="craft-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'The craft', 'No bots. *No black box.*', 'Outbound fails in the details. These are the details we own.', array( 'id' => 'craft-h', 'aside' => gb_pill() ) ); ?>
		<div class="craft">
			<?php
			$gb_craft = array(
				array( 'Domains set up and warmed', 'Cold email goes out from separate domains in your brand, authenticated and warmed before they send at volume. Your main domain never sends cold email.', '<div class="frag frag--dom"><span class="mono">tryyourfirm.com</span>' . gb_pass_chips() . '</div>' ),
				array( 'Lists checked before use', 'Every address is verified first. Invalid and risky ones come off, and so do your existing clients.', '<div class="frag">' . gb_quality_bar() . '</div>' ),
				array( 'Research on every prospect', 'We read their profile, their firm and their recent news before we write. The first line proves it.', '<div class="frag frag--note"><p>' . gb_icon( 'check', 14 ) . 'Posted about staffing</p><p>' . gb_icon( 'check', 14 ) . 'Hiring 2 roles</p><p>' . gb_icon( 'check', 14 ) . 'Opened Denver office</p></div>' ),
				array( 'Your approval first', 'You approve the messaging for every channel before launch. New angles come back to you first.', '<div class="frag">' . gb_v13_approvals( 1 ) . '</div>' ),
				array( 'Warm handovers', 'When someone wants to talk, you get who they are, why now and what they said. Then it’s on your calendar.', '<div class="frag frag--hand">' . gb_chip( 'Warm', 'warm' ) . '<b>Mark H.</b><span class="mono">Thu 11:00 MT</span><small>' . gb_icon( 'note', 14 ) . 'notes attached</small></div>' ),
				array( 'Weekly visibility', 'Every week you see the conversations, not just the sends. Who replied, what they said, what happens next.', '<div class="frag"><div class="kpis kpis--mini"><div><small>Conversations</small><b>31</b></div><div><small>Warm leads</small><b>6</b></div><div><small>Meetings</small><b>4</b></div></div></div>' ),
			);
			foreach ( $gb_craft as $gb_i => $gb_t ) :
				?>
			<article class="card craft__tile">
				<span class="craft__n"><?php echo esc_html( sprintf( '%02d', $gb_i + 1 ) ); ?></span>
				<h3><?php echo esc_html( $gb_t[0] ); ?></h3>
				<p><?php echo esc_html( $gb_t[1] ); ?></p>
				<div class="craft__frag" aria-hidden="true"><?php echo $gb_t[2]; ?></div>
			</article>
			<?php endforeach; ?>
		</div>

		<div class="split split--5-7 report-block">
			<div>
				<h3 class="h2-sm"><?php echo gb_h( 'Activity metrics are easy. *Conversations are the work.*' ); ?></h3>
				<p class="lead">Your weekly report reads like a sales meeting, not a spreadsheet.</p>
				<?php echo gb_checks( array( 'Every conversation started, by channel.', 'Warm leads handed over, with notes.', 'Meetings booked on your calendar.', 'What we’re changing next, and why.' ) ); ?>
			</div>
			<div><?php echo gb_v11_report( true ); ?></div>
		</div>
	</div>
</section>

<section class="sec" id="compounding" aria-labelledby="comp-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'Why it compounds', 'It’s not a campaign. *It’s infrastructure.*', 'Connections, threads and warmed domains don’t reset each month. Every month starts from everything the last one built.', array( 'id' => 'comp-h' ) ); ?>
		<div class="phases" data-chart="chart">
			<?php
			echo gb_timeline( array(
				array( 'phase' => 'Month 1', 't' => 'Warm-up', 'b' => 'First sequences go live within ' . $gb_launch . ' of kickoff. We sharpen your profile, verify lists and warm your domains, starting with small batches while we learn what lands.' ),
				array( 'phase' => 'Month 2', 't' => 'First meetings', 'b' => 'Conversations turn warm. You step in to take the meetings.' ),
				array( 'phase' => 'Month 3+', 't' => 'Compounding', 'b' => 'A bigger network that already knows your name. Every follow-up lands on someone who has seen you before.', 'hl' => true ),
			), array( 'class' => 'timeline--phases' ) );
			?>
		</div>
		<?php echo gb_v12_chart(); ?>
		<p class="note"><?php echo gb_icon( 'users', 18 ); ?>We recommend running two or three LinkedIn profiles from your team. More profiles, more momentum.</p>
	</div>
</section>

<?php
$gb_stats = gb_stats_row( array( 1, 2, 3, 4 ) );
$gb_ts    = gb_testimonial_list();
$gb_feat  = null;
foreach ( $gb_ts as $gb_k => $gb_t ) {
	if ( $gb_t['featured'] ) {
		$gb_feat = $gb_t;
		unset( $gb_ts[ $gb_k ] );
		break;
	}
}
if ( $gb_stats || $gb_feat || $gb_ts ) :
	?>
<section class="sec sec--ruled" id="proof" aria-labelledby="proof-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'Proof', 'Conversations, *not clicks.*', '', array( 'id' => 'proof-h', 'center' => true ) ); ?>
		<?php echo $gb_stats; ?>
		<?php
		if ( $gb_feat ) :
			$gb_words = preg_split( '/\s+/', $gb_feat['quote'] );
			if ( count( $gb_words ) > 8 ) {
				$gb_q = esc_html( implode( ' ', array_slice( $gb_words, 0, -3 ) ) ) . ' <em class="acc">' . esc_html( implode( ' ', array_slice( $gb_words, -3 ) ) ) . '</em>';
			} else {
				$gb_q = esc_html( $gb_feat['quote'] );
			}
			?>
		<figure class="card card--wash fquote">
			<blockquote><p>“<?php echo $gb_q; ?>”</p></blockquote>
			<figcaption>
				<?php echo gb_avatar( gb_initials( $gb_feat['name'] ), 'y', 44 ); ?>
				<span><b><?php echo esc_html( $gb_feat['name'] ); ?></b><small><?php echo esc_html( $gb_feat['role'] ); ?></small></span>
				<?php if ( $gb_feat['mval'] || $gb_feat['mlabel'] ) : ?><span class="fquote__m"><b><?php echo esc_html( $gb_feat['mval'] ); ?></b> <?php echo esc_html( $gb_feat['mlabel'] ); ?></span><?php endif; ?>
			</figcaption>
		</figure>
		<?php endif; ?>
		<?php if ( $gb_ts ) : ?>
		<div class="quotes quotes--<?php echo (int) count( $gb_ts ); ?>">
			<?php foreach ( $gb_ts as $gb_t ) : ?>
			<figure class="card quote">
				<?php if ( $gb_t['mval'] || $gb_t['mlabel'] ) : ?><p class="quote__m"><b><?php echo esc_html( $gb_t['mval'] ); ?></b><?php echo $gb_t['mval'] && $gb_t['mlabel'] ? ' · ' : ''; ?><span><?php echo esc_html( $gb_t['mlabel'] ); ?></span></p><?php endif; ?>
				<blockquote><p>“<?php echo esc_html( $gb_t['quote'] ); ?>”</p></blockquote>
				<figcaption><?php echo gb_avatar( gb_initials( $gb_t['name'] ), 'y', 40 ); ?><span><b><?php echo esc_html( $gb_t['name'] ); ?></b><small><?php echo esc_html( $gb_t['role'] ); ?></small></span></figcaption>
			</figure>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<section class="sec sec--wash" id="who" aria-labelledby="who-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'Who we work with', 'Built for firms that *sell expertise.*', 'B2B service businesses that sell to decision-makers. Accounting and finance is where we started.', array( 'id' => 'who-h', 'link' => array( 'See every industry', gb_url( 'who-we-serve' ) ) ) ); ?>
		<ul class="wall">
			<?php foreach ( gb_verticals() as $gb_v ) : ?>
			<li><a href="<?php echo gb_url( 'who-we-serve', $gb_v['slug'] ); ?>"><?php echo gb_icon( $gb_v['ic'], 20 ); ?><span><?php echo esc_html( $gb_v['short'] ); ?></span></a></li>
			<?php endforeach; ?>
		</ul>
		<ul class="markets" aria-label="Markets">
			<li>United States</li><li>United Kingdom</li><li>UAE</li><li>Australia</li>
		</ul>
	</div>
</section>

<section class="sec" id="faq" aria-labelledby="faq-h">
	<div class="wrap split split--5-7 faq-split">
		<div class="faq-split__head">
			<?php echo gb_sec_head( 'FAQ', 'Questions founders *ask us.*', '', array( 'id' => 'faq-h' ) ); ?>
			<?php echo gb_text_link( 'Ask us something else', gb_url( 'contact', 'message' ) ); ?>
		</div>
		<?php echo gb_faq( gb_home_faq() ); ?>
	</div>
</section>

<?php
echo gb_cta_band(
	'Ready to stop waiting *for inbound?*',
	'Book a 30-minute call. We’ll map your buyers, pick the channels and show you what month one looks like. No sales deck.',
	array( 'Book a call', gb_url( 'contact', 'book' ) ),
	array( 'Send a message', gb_url( 'contact', 'message' ) )
);
get_footer();
