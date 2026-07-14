<?php
/**
 * Fallback template.
 *
 * The landing page lives in front-page.php. This file exists because
 * WordPress requires an index.php in every theme; it simply routes to
 * the front page markup.
 *
 * @package Tovey
 */

get_header();
?>

<main class="container" style="padding:120px 24px;text-align:center">
	<h1 style="font-size:2rem">Tovey Engineering</h1>
	<p class="lead" style="max-width:560px;margin:16px auto 28px">
		Set a static front page under Settings &rarr; Reading to display the landing page.
	</p>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">Back to Home</a>
</main>

<?php
get_footer();
