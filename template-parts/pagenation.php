<?php
if (! defined('ABSPATH')) exit;
?>
<div class="archive__pagenation">
    <?php
    if (function_exists('pagination')) :
        $techno_pagination_add_args = array();
        if (function_exists('techno_jobs_post_type') && is_post_type_archive(techno_jobs_post_type()) && function_exists('techno_recruit_archived_search_pagination_args')) {
            $techno_pagination_add_args = techno_recruit_archived_search_pagination_args();
        } elseif (is_post_type_archive('column') && function_exists('techno_column_archived_search_pagination_args')) {
            $techno_pagination_add_args = techno_column_archived_search_pagination_args();
        }
        pagination($wp_query->max_num_pages, get_query_var('paged'), 1, false, $techno_pagination_add_args);
    endif;
    ?>
</div>