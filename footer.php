<?php
    use Boilerplate\Services\Menus;
?>

            <footer class="footer">
                <?php Menus::render('footer', ['container_class' => 'bg-indigo-400']); ?>

                <div>
                    <p>Copyright &copy; <?= get_bloginfo('title') ?></p>
                </div>
			</footer>
		<?php wp_footer(); ?>
	</body>
</html>
