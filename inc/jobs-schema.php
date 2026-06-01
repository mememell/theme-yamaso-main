<?php

/**
 * 求人詳細の JobPosting 構造化データ（JSON-LD）
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 雇用形態ターム slug を schema.org employmentType へ
 */
function techno_jobs_schema_employment_type(string $slug): string
{
    $map = array(
        'fulltime' => 'FULL_TIME',
        'parttime' => 'PART_TIME',
        'contract' => 'CONTRACTOR',
        'temporary' => 'TEMPORARY',
        'intern' => 'INTERN',
        'volunteer' => 'VOLUNTEER',
        'per-diem' => 'PER_DIEM',
        'other' => 'OTHER',
    );

    return $map[$slug] ?? 'OTHER';
}

/**
 * JobPosting 用の JSON-LD 配列を組み立て
 *
 * @return array<string, mixed>|null
 */
function techno_jobs_build_job_posting_schema(int $post_id): ?array
{
    $post = get_post($post_id);
    if (!$post instanceof WP_Post || $post->post_type !== techno_jobs_post_type()) {
        return null;
    }

    $title = get_the_title($post_id);
    if ($title === '') {
        return null;
    }

    $description = '';
    if (function_exists('techno_get_recruit_field')) {
        $description = wp_strip_all_tags((string) techno_get_recruit_field($post_id, 'recruit_description', ''));
    }
    if ($description === '') {
        $description = wp_strip_all_tags(get_the_excerpt($post));
    }
    if ($description === '') {
        $description = $title;
    }

    $date_posted = '';
    if (function_exists('techno_get_recruit_field')) {
        $raw = (string) techno_get_recruit_field($post_id, 'recruit_case_updated', '');
        if ($raw !== '') {
            $ts = strtotime($raw);
            if ($ts !== false) {
                $date_posted = gmdate('c', $ts);
            }
        }
    }
    if ($date_posted === '') {
        $date_posted = get_post_time('c', true, $post_id);
    }

    $organization_name = '';
    if (function_exists('techno_get_recruit_field')) {
        $organization_name = (string) techno_get_recruit_field($post_id, 'recruit_company_display_name', '');
    }
    if ($organization_name === '') {
        $organization_name = get_bloginfo('name');
    }

    $location_label = function_exists('techno_get_recruit_location_display')
        ? techno_get_recruit_location_display($post_id)
        : '';
    if ($location_label === '') {
        return null;
    }

    $schema = array(
        '@context' => 'https://schema.org/',
        '@type' => 'JobPosting',
        'title' => $title,
        'description' => $description,
        'datePosted' => $date_posted,
        'hiringOrganization' => array(
            '@type' => 'Organization',
            'name' => $organization_name,
            'sameAs' => home_url('/'),
        ),
        'jobLocation' => array(
            '@type' => 'Place',
            'address' => array(
                '@type' => 'PostalAddress',
                'addressRegion' => $location_label,
                'addressCountry' => 'JP',
            ),
        ),
    );

    $job_number = function_exists('techno_get_recruit_field')
        ? (string) techno_get_recruit_field($post_id, 'recruit_job_number', '')
        : '';
    if ($job_number !== '') {
        $schema['identifier'] = array(
            '@type' => 'PropertyValue',
            'name' => '仕事NO',
            'value' => $job_number,
        );
    }

    $employment_terms = function_exists('techno_get_recruit_taxonomy_terms')
        ? techno_get_recruit_taxonomy_terms($post_id, 'recruit_employment')
        : array();
    if ($employment_terms !== array()) {
        $first = $employment_terms[0];
        if ($first instanceof WP_Term) {
            $schema['employmentType'] = techno_jobs_schema_employment_type($first->slug);
        }
    }

    $salary_text = function_exists('techno_get_recruit_field')
        ? (string) techno_get_recruit_field($post_id, 'recruit_salary', '')
        : '';
    if ($salary_text === '' && function_exists('techno_get_recruit_field')) {
        $salary_text = (string) techno_get_recruit_field($post_id, 'recruit_salary_example', '');
    }
    if ($salary_text !== '') {
        $schema['baseSalary'] = array(
            '@type' => 'MonetaryAmount',
            'currency' => 'JPY',
            'value' => array(
                '@type' => 'QuantitativeValue',
                'unitText' => 'YEAR',
                'value' => $salary_text,
            ),
        );
    }

    $schema['url'] = get_permalink($post_id);

    return $schema;
}

/**
 * JobPosting JSON-LD を head に出力
 */
function techno_jobs_output_job_posting_schema(): void
{
    if (!is_singular(techno_jobs_post_type())) {
        return;
    }

    $schema = techno_jobs_build_job_posting_schema((int) get_queried_object_id());
    if ($schema === null) {
        return;
    }

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}
add_action('wp_head', 'techno_jobs_output_job_posting_schema', 20);
