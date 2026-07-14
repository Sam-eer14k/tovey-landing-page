<?php
/**
 * Header: opens the document, runs wp_head().
 *
 * @package Tovey
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> dir="ltr">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Tovey Engineering manufactures force transducers, load cells, and force and torque calibration systems with measurement uncertainty as low as 0.025% of reading.">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
