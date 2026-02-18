<?php
/**
 * Template Name: Custom Homepage
 */

get_header();
?>

<style>
  .homepage-wrapper {
    display: flex;
    gap: 20px;
    padding: 20px;
  }

  .homepage-left {
    width: 20%;
    border: 1px solid #ddd;
    padding: 15px;
    background: #f9f9f9;
  }

  .homepage-left ul {
    list-style: none;
    padding-left: 0;
  }

  .homepage-left li {
    position: relative;
    padding: 8px 8px 8px 10px;
    border-bottom: 1px solid #ddd;
    cursor: pointer;
  }

  .homepage-left li > a {
    text-decoration: none;
    color: #333;
    display: inline-block;
    width: calc(100% - 20px);
  }

  .homepage-left li .arrow {
    position: absolute;
    right: 10px;
    top: 8px;
    font-size: 14px;
    color: #666;
    transition: transform 0.2s;
  }

  .homepage-left li.open > .arrow {
    transform: rotate(90deg);
  }

  .homepage-left li > ul {
    display: none;
    margin-left: 10px;
    padding-left: 10px;
    border-left: 1px dashed #ccc;
    margin-top: 5px;
  }

  .homepage-left li.open > ul {
    display: block;
  }

  .homepage-right {
    width: 80%;
  }

  .homepage-right p {
    background: #f1f1f1;
    padding: 20px;
    border-radius: 6px;
  }
</style>

<div class="homepage-wrapper">
  <div class="homepage-left">
    <?php
    function render_custom_product_categories($parent_id = 0)
    {
      $terms = get_terms([
        'taxonomy' => 'product_cat',
        'hide_empty' => false,
        'parent' => $parent_id,
      ]);

      if (!empty($terms) && !is_wp_error($terms)) {
        echo '<ul>';
        foreach ($terms as $term) {
          // Check if this term has children
          $child_terms = get_terms([
            'taxonomy' => 'product_cat',
            'hide_empty' => false,
            'parent' => $term->term_id,
          ]);

          $has_children = !empty($child_terms);
          echo '<li class="' . ($has_children ? 'has-children' : '') . '">';
          echo '<a href="' . get_term_link($term) . '">' . esc_html($term->name) . '</a>';
          if ($has_children) {
            echo '<span class="arrow">▶</span>';
            render_custom_product_categories($term->term_id); // Recursion
          }
          echo '</li>';
        }
        echo '</ul>';
      }
    }

    render_custom_product_categories();
    ?>
  </div>

  <div class="homepage-right">
    <p>This is the main content area. We will add featured products, sliders, etc. here later.</p>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const arrows = document.querySelectorAll('.homepage-left .arrow');

    arrows.forEach(function (arrow) {
      arrow.addEventListener('click', function (e) {
        e.stopPropagation(); // prevent triggering parent
        const li = this.closest('li');
        li.classList.toggle('open');
      });
    });
  });
</script>

<?php get_footer(); ?>