<?php
use Boilerplate\Services\Menus;
?>

<div class="sticky top-4 z-50 mb-6">
    <div class="container-content">
        <nav class="inline-flex sticky top-4 z-50 items-baseline gap-8 rounded-lg border-2 border-black bg-white px-5 md:px-6 py-2 shadow-brutal">
            <?php
                Menus::render("main", [
                    'container' => false,
                    'menu_class' => 'flex gap-8',
                    'li_class' => '',
                    'link_class' => 'text-sm font-semibold',
                ]);
            ?>
        </nav>
    </div>
</div>
