<?php
require_once __DIR__ . DIRECTORY_SEPARATOR . 'config.php';

$currentPage = basename($_SERVER['PHP_SELF']);

?>

<footer>
    <nav>
        <ul>
            <?php foreach ($navLinks as $link) : ?>
                <?php if ($link['in_footer']) : ?>
                    <li<?php if ($currentPage === $link['url']) echo ' class="active"'; ?>>
                        <a href="<?php echo $link['url']; ?>"><?php echo $link['label']; ?></a>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </nav>
</footer>