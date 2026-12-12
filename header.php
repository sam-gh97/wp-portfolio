<!DOCTYPE html>
<html <?php language_attributes() ?> class="scroll-smooth">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0"/>
		<link rel="profile" href="https://gmpg.org/xfn/11">

		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">

		<?php wp_head(); ?>
	</head>

	<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

		<header class="view-transition-name: site-header container-content pt-6">
    		<h1 class="flex items-end gap-1.5 font-display text-5xl font-bold sm:text-7xl mb-4 md:text-8xl">
                <a href="<?= esc_url(home_url('/')) ?>" class="whitespace-nowrap">Sam Mills</a>
                <button type="button" data-accent-toggle aria-label="Change accent colour" class="mb-2 h-3.5 w-3.5 md:h-4 md:w-4 shrink-0 cursor-pointer rounded-sm border-2 bg-accent shadow-brutal md:mb-3"></button>
    		</h1>
		</header>

        <?php partial('site/navigation.php'); ?>
