<?php
use Boilerplate\Services\Menus;
?>

<!DOCTYPE html>
<html <?php language_attributes() ?>>
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0"/>
		<link rel="profile" href="https://gmpg.org/xfn/11">

		<?php wp_head(); ?>
	</head>

	<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

		<header class="header">
		    <?php Menus::render('main', ['container_class' => 'bg-blue-300']); ?>
		</header>
