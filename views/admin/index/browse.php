<?php
queue_css_file('simple-pages');
$head = array('bodyclass' => 'simple-pages browse',
              'title' => html_escape(__('Simple Pages | Browse')),
              'content_class' => 'horizontal-nav');
$hierarchy = false;
if (isset($_GET['view'])) {
	$hierarchy = $_GET['view'] == 'hierarchy';
}
echo head($head);
?>
<nav id="section-nav" class="navigation" role="navigation" aria-label="<?php echo __('Simple Pages'); ?>">
    <ul class="navigation">
        <li class="<?php if (!$hierarchy) {echo 'active';} ?>">
            <a href="<?php echo html_escape(url('simple-pages/index/browse?view=list')); ?>" <?php if (!$hierarchy) {echo 'aria-current="page"';} ?>><?php echo __('List View'); ?></a>
        </li>
        <li class="<?php if ($hierarchy) {echo 'active';} ?>">
            <a href="<?php echo html_escape(url('simple-pages/index/browse?view=hierarchy')); ?>" <?php if ($hierarchy) {echo 'aria-current="page"';} ?>><?php echo __('Hierarchy View'); ?></a>
        </li>
    </ul>
</nav>
<?php echo flash(); ?>

<a class="add-page button green" href="<?php echo html_escape(url('simple-pages/index/add')); ?>"><?php echo __('Add a Page'); ?></a>
<?php if (!has_loop_records('simple_pages_page')): ?>
    <p><?php echo __('There are no pages.'); ?> <a href="<?php echo html_escape(url('simple-pages/index/add')); ?>"><?php echo __('Add a page.'); ?></a></p>
<?php else: ?>
    <?php if ($hierarchy): ?>
        <?php echo $this->partial('index/browse-hierarchy.php', array('simplePages' => $simple_pages_pages)); ?>
    <?php else: ?>
        <?php echo $this->partial('index/browse-list.php', array('simplePages' => $simple_pages_pages)); ?>
    <?php endif; ?>    
<?php endif; ?>
<?php echo foot(); ?>
