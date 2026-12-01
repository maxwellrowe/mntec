<?php /** Backward-compatible card wrapper for legacy four-column resource loops. */ ?>
<div class="col-sm-12 col-md-3 mb-3">
    <?php if (function_exists('mntec_resource_card')) {
        mntec_resource_card(get_the_ID(), true);
    } else { ?>
        <article class="card rounded-0 border-info resource-card h-100">
            <?php if (has_post_thumbnail()) { the_post_thumbnail('resource_feat', array('class' => 'card-img-top')); } ?>
            <div class="card-body">
                <h2 class="h4"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <span>Updated <?php echo esc_html(get_the_modified_date()); ?></span>
            </div>
        </article>
    <?php } ?>
</div>
