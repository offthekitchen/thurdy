<?php
error_reporting(E_ALL ^ E_WARNING);
$sPageTitle = "SYNC-ABLE";
$sPageName = "Syncable";
$sPageLogo = "header-logo-sync.gif";
$sDocumentTitle = "Unique Songs for Film, TV, and Sync | Thurdy";
$sPageDescription = "Odd, original songs for film, TV, and online video. Instrumental and vocal versions by Thurdy. Music supervisors and indie filmmakers can license them directly.";
$sCanonicalUrl = "https://www.thurdy.com/Syncable.php";
//This include defines the relative path to the root directory from this sub-directory
include_once("root.inc.php");

//inlcude web site settings
include_once($ROOT . "/includes/WebsiteSettings.php");

//inlcude Thurdy settings
include_once(SETTINGS_DIR . "/ThurdySettings.php");

//Common Functions
include(INCLUDE_DIR . "/commonFunctions.php");

// One entry per song. To add a song later: add the mp3s, add the two keys in
// stream-sync.php, and add one row here. Stream ids are "{slug}-instrumental"
// and "{slug}-full".
$syncCatalog = array(
	array(
		'title' => 'Immortality',
		'blurb' => 'Electronic buzzsaw cutting through the illusion of reality',
		'slug' => 'immortality',
	),
	array(
		'title' => 'Afternoon with Einstein',
		'blurb' => 'If only the orderlies knew just how happy you are...',
		'slug' => 'afternoon-with-einstein',
	),
	array(
		'title' => 'Drive Myself Insane',
		'blurb' => "Bang on your grandma's piano until it halluciantes",
		'slug' => 'drive-myself-insane',
	),
	array(
		'title' => "You Don't Mean a Thing to Me",
		'blurb' => "The love of your life is taking a beautiful sunset drive on a warm summer night.\nYou're sitting at a bar hundreds of miles away.",
		'slug' => 'you-dont-mean-a-thing',
	),
	array(
		'title' => 'The Loop',
		'blurb' => "Life can be trudgery... except when it's a never-ending slog.",
		'slug' => 'the-loop',
	),
	array(
		'title' => "You're So Cute",
		'blurb' => 'What if there was a 1970s game show for serial killers?',
		'slug' => 'youre-so-cute',
	),
	array(
		'title' => 'No Good Man',
		'blurb' => 'Cheap whiskey, snake oil and bad choices',
		'slug' => 'no-good-man',
	),
	array(
		'title' => 'Testing the Waters',
		'blurb' => "I'm predisposed to fabricate",
		'slug' => 'testing-the-waters',
	),
);

$syncTracks = array();
foreach ($syncCatalog as $syncSong) {
	$plainBlurb = trim(preg_replace('/\s+/', ' ', $syncSong['blurb']));
	$syncTracks[] = array(
		'@type' => 'MusicRecording',
		'name' => $syncSong['title'],
		'byArtist' => array('@id' => 'https://www.thurdy.com/#thurdy'),
		'description' => $plainBlurb,
		'offers' => array(
			'@type' => 'Offer',
			'url' => 'mailto:info@thurdy.com',
			'description' => 'Instrumental and full vocal versions. Contact to license or request an edit.',
		),
	);
}

$sStructuredData = json_encode(
	array(
		'@context' => 'https://schema.org',
		'@type' => 'MusicGroup',
		'@id' => 'https://www.thurdy.com/#thurdy',
		'name' => 'Thurdy',
		'url' => 'https://www.thurdy.com/',
		'email' => 'info@thurdy.com',
		'description' => $sPageDescription,
		'track' => $syncTracks,
	),
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);

function renderSyncableSong(array $song, $index)
{
	global $ROOT;

	$title = htmlspecialchars($song['title'], ENT_QUOTES, 'UTF-8');
	$blurb = nl2br(htmlspecialchars($song['blurb'], ENT_QUOTES, 'UTF-8'));
	$instrumental = htmlspecialchars($ROOT . '/stream-sync.php?track=' . $song['slug'] . '-instrumental', ENT_QUOTES, 'UTF-8');
	$full = htmlspecialchars($ROOT . '/stream-sync.php?track=' . $song['slug'] . '-full', ENT_QUOTES, 'UTF-8');

	$columns = ''
		. '<div class="col-xs-12 col-md-4">'
		. '<h2 class="syncable-title">' . $title . '</h2>'
		. '<div class="syncable-text">' . $blurb . '</div>'
		. '</div>'
		. '<div class="col-xs-12 col-md-4">'
		. '<h3 class="syncable-stream">INSTRUMENTAL</h3>'
		. '<div class="syncable-song">'
		. '<audio controls controlsList="nodownload" preload="metadata" data-info-att="Music: Thurdy" data-info-att-link="https://www.thurdy.com">'
		. '<source src="' . $instrumental . '" type="audio/mpeg" />'
		. '</audio>'
		. '</div>'
		. '</div>'
		. '<div class="col-xs-12 col-md-4">'
		. '<h3 class="syncable-stream">FULL</h3>'
		. '<div class="syncable-song">'
		. '<audio controls controlsList="nodownload" preload="metadata" data-info-att="Music: Thurdy" data-info-att-link="https://www.thurdy.com">'
		. '<source src="' . $full . '" type="audio/mpeg" />'
		. '</audio>'
		. '</div>'
		. '</div>';

	if ($index % 2 === 0) {
		$ship = ((int) ($index / 2) % 3) + 1;
		$suffix = ($ship === 1) ? '' : (string) $ship;
		$top = htmlspecialchars(IMG_DIR . '/alt-story-top' . $suffix . '.png', ENT_QUOTES, 'UTF-8');
		$bottom = htmlspecialchars(IMG_DIR . '/alt-story-bottom' . $suffix . '.png', ENT_QUOTES, 'UTF-8');
		$shipSrc = htmlspecialchars(IMG_DIR . '/ship' . $ship . '.png', ENT_QUOTES, 'UTF-8');

		echo '<div class="row alt-story-border">';
		echo '<img src="' . $top . '" class="syncable-border" alt="">';
		echo '</div>';
		echo '<div class="row alt-home-story' . $suffix . ' syncable-band">';
		echo '<img src="' . $shipSrc . '" class="syncable-ship syncable-ship-' . $ship . '" alt="" draggable="false">';
		echo $columns;
		echo '</div>';
		echo '<div class="row alt-story-border">';
		echo '<img src="' . $bottom . '" class="syncable-border" alt="">';
		echo '</div>';
		return;
	}

	echo '<div class="row home-story">';
	echo $columns;
	echo '</div>';
}

?>

<!DOCTYPE html
	PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<?php
include_once(INCLUDE_DIR . "/Head.php");
?>

<body>
	<div id="home-page-container" class="container">
		<div class="row">
			<?php include_once(INCLUDE_DIR . "/Header.php"); ?>
		</div>
		<div class="row home-story">
			<div class="col-xs-12">
				<div class="more-info">
					Well, you've gone and stumbled onto my sync licensing page.<br>
				</div>
				<div class="syncable-text">
					This is a growing collection of slightly off-kilter, fully original songs for film, TV, advertising, trailers, and online video. Music supervisors and independent filmmakers usually get handed the same library tracks. These are the other kind: odd, personal, and written, performed, and recorded by me, with not even a hint of AI.<br>
					Each song is here as an instrumental and with vocals. Licensing is a direct note to me, which keeps the conversation short when the budget or the schedule is tight.<br>
					They are not ordinary. You can find tons of ordinary elsewhere. If you want something completely different so your project doesn't sound like everything else, these might be it.<br>
					Need a different length, format, or edit? <?php renderEmailLink('HIT ME UP'); ?> for licensing enquiries or bespoke edits.
				</div>
			</div>
		</div>
		<?php
		foreach ($syncCatalog as $syncIndex => $syncSong) {
			renderSyncableSong($syncSong, $syncIndex);
		}
		?>
		<div id="footer" class="row">
			<?php
			include_once(INCLUDE_DIR . "/Footer.php");
			?>
		</div>
	</div>
	</div>
	<script src="<?php echo JS_DIR; ?>/syncable-ships.js"></script>
</body>

</html>
