<?php
/** Product grid wrapper adapted to the FluidPump catalogue layout. @package FluidPump */
defined( 'ABSPATH' ) || exit;

$grid_id = ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() ) ) ? ' id="productGrid"' : '';
echo '<ul class="products row g-4"' . $grid_id . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup.
