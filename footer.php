<footer>
    <?php get_template_part('inc/footers/footer', 'style-1'); ?>
</footer>

</div><!-- #page -->
<?php
$footer_code = get_field('footer_code', 'option');
if ($footer_code) {
    echo $footer_code;
}
?>
<?php wp_footer(); ?>

</body>

</html>