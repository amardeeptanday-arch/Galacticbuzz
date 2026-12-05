<?php
/**
 * Team (/about/, page title "Team"). Layout: DESIGN.md §8.4. Copy: CONTENT.md §4.
 * Team members are edited under "Team" in the dashboard.
 * phpcs:disable WordPress.Security.EscapeOutput -- helpers return escaped HTML.
 */
get_header();
$gb_launch = gb_mod( 'launch_time' );
$gb_s3     = gb_stat( 3 );
$gb_s4     = gb_stat( 4 );
?>

<section class="hero dotted" aria-labelledby="hero-h">
	<div class="wrap hero__grid hero__grid--7-5">
		<div class="hero__copy">
			<?php echo gb_eyebrow( 'Team' ); ?>
			<h1 id="hero-h"><?php echo gb_h( 'The BD team you *didn’t have to hire.*' ); ?></h1>
			<p class="lead">Galactic Buzz is a virtual BD partner for B2B service firms. We embed in your growth function and run outbound under your name. You get pipeline. The relationships stay yours.</p>
		</div>
		<?php if ( $gb_s3 || $gb_s4 ) : ?>
		<div class="hero__visual stat-stack">
			<?php foreach ( array( $gb_s3, $gb_s4 ) as $gb_s ) : if ( ! $gb_s ) { continue; } ?>
			<div class="card stat-card"><dl class="stats stats--single"><div class="stat"><dt class="stat__v"><?php echo esc_html( $gb_s['v'] ); ?></dt><dd class="stat__l"><?php echo esc_html( $gb_s['l'] ); ?></dd></div></dl></div>
			<?php endforeach; ?>
			<?php $gb_note = gb_mod( 'stats_note' ); if ( $gb_note ) : ?><p class="stats-note"><?php echo esc_html( $gb_note ); ?></p><?php endif; ?>
		</div>
		<?php endif; ?>
	</div>
</section>

<section class="sec" id="story" aria-labelledby="story-h">
	<div class="wrap split split--5-7">
		<div><?php echo gb_sec_head( 'Our story', 'We started with accounting firms. *We stayed for the craft.*', '', array( 'id' => 'story-h' ) ); ?></div>
		<div class="prose-lg">
			<p>Galactic Buzz began as a growth partner for CPA, CFO and fintech firms. The pattern was the same everywhere: firms that were excellent at the work and short on time to win more of it.</p>
			<p>Agencies sent from their own accounts and left with the relationships. In-house hires took months and walked out with their own networks. So we built the opposite: a team that works inside your firm, under your name, and leaves everything it builds with you.</p>
		</div>
	</div>
</section>

<section class="sec sec--wash" id="principles" aria-labelledby="pr-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'How we work', 'Six things *we don’t compromise on.*', '', array( 'id' => 'pr-h' ) ); ?>
		<div class="grid3">
			<?php
			$gb_pr = array(
				array( 'Your name, your relationships', 'We work from your profile and your brand. Nothing we build disappears when a contract ends.' ),
				array( 'Humans, not bots', 'Every request, email and reply is written by a person who has read the prospect’s profile.' ),
				array( 'Consistency beats bursts', 'Outbound pays off when it never stops. We keep it running while you’re busy with clients.' ),
				array( 'Say no early', 'If a prospect isn’t a fit, we don’t message them, however tempting the volume.' ),
				array( 'Show the work', 'Weekly numbers, real conversations and what we’re changing next.' ),
				array( 'Your reputation first', 'It’s your name on every message. We write like it.' ),
			);
			foreach ( $gb_pr as $gb_i => $gb_p ) :
				?>
			<article class="card princ"><span class="craft__n"><?php echo esc_html( sprintf( '%02d', $gb_i + 1 ) ); ?></span><h3><?php echo esc_html( $gb_p[0] ); ?></h3><p><?php echo esc_html( $gb_p[1] ); ?></p></article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sec" id="team" aria-labelledby="team-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'The team', 'The people behind *your pipeline.*', 'Researchers, writers, callers and client leads, across time zones.', array( 'id' => 'team-h' ) ); ?>
		<?php $gb_cards = gb_team_cards(); if ( $gb_cards ) : ?>
		<div class="team-grid" id="teamGrid"><?php echo $gb_cards; ?></div>
		<?php else : ?>
		<div class="card card--wash team-empty"><p>Team profiles are on their way. In the meantime, <a href="<?php echo gb_url( 'contact', 'message' ); ?>">say hello</a>.</p></div>
		<?php endif; ?>
	</div>
</section>

<section class="sec sec--wash" id="rhythm" aria-labelledby="rh-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'Working together', 'A rhythm you can *set your week by.*', '', array( 'id' => 'rh-h' ) ); ?>
		<?php
		echo gb_timeline( array(
			array( 'phase' => 'Week 1', 't' => 'Kickoff', 'b' => 'Your service, your best clients, your voice. One call is all we need to start.' ),
			array( 'phase' => 'Week 1', 't' => 'Approvals', 'b' => 'You review the messaging for each channel. Nothing sends before you say yes.', 'you' => true ),
			array( 'phase' => 'From ' . $gb_launch, 't' => 'Launch', 'b' => 'First sequences go live, in small batches while we learn.' ),
			array( 'phase' => 'Every week', 't' => 'Report and check-in', 'b' => 'Conversations, warm leads, meetings and what we change next.', 'hl' => true ),
			array( 'phase' => 'Every month', 't' => 'Review', 'b' => 'A look at what’s compounding and where to push next.' ),
		) );
		?>
		<div class="report-narrow"><?php echo gb_v11_report( false ); ?></div>
	</div>
</section>

<section class="sec" aria-labelledby="doors-h">
	<div class="wrap">
		<h2 class="sr-only" id="doors-h">Next steps</h2>
		<div class="doors">
			<div class="card door">
				<h3>Want this team on your pipeline?</h3>
				<p>Book a 30-minute call. We’ll show you what month one looks like.</p>
				<?php echo gb_btn( 'Book a call', gb_url( 'contact', 'book' ), 'primary', 'md' ); ?>
			</div>
			<div class="card card--ink door">
				<h3>Want to do this work?</h3>
				<p>We hire researchers, writers, callers and client leads who care about the details.</p>
				<?php echo gb_btn( 'See open roles', gb_url( 'join', 'roles' ), 'yellow', 'md' ); ?>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
