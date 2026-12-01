<?php
/**
 * Product (Product Grid)
 * Felder: heading, products (repeater: image, title, description, link)
 */

$heading = get_sub_field('heading');
$products = get_sub_field('products') ?: [];
?>

<?php if (!empty($products)): ?>
  <?php if ($heading): ?>
    <h2 class="product-section__heading"><?php echo esc_html($heading); ?></h2>
  <?php endif; ?>

<div class="product-grid">
  <?php foreach ($products as $product): ?>
    <?php
    $image       = $product['image'] ?? 0;
    $title       = $product['title'] ?? '';
    $description = $product['description'] ?? '';
    $link        = $product['link'] ?? [];
    $url         = is_array($link) ? ($link['url'] ?? '') : '';
    $label       = is_array($link) ? ($link['title'] ?? '') : '';
    $target      = is_array($link) ? ($link['target'] ?? '_self') : '_self';
    $rel         = $target === '_blank' ? 'noopener noreferrer' : '';
    ?>
    <article class="product-card">
      <?php if ($image): ?>
        <div class="product-card__image">
          <?php echo wp_get_attachment_image($image, 'large', false, [
            'loading'  => 'lazy',
            'decoding' => 'async',
          ]); ?>
        </div>
      <?php endif; ?>

      <div class="product-card__content">
        <?php if ($title): ?>
          <h3 class="product-card__title"><?php echo esc_html($title); ?></h3>
        <?php endif; ?>

        <?php if ($description): ?>
          <p class="product-card__description"><?php echo esc_html($description); ?></p>
        <?php endif; ?>

        <?php if ($url): ?>
          <a class="product-card__link"
             href="<?php echo esc_url($url); ?>"
             target="<?php echo esc_attr($target); ?>"
             rel="<?php echo esc_attr($rel); ?>">
            <?php echo esc_html($label ?: __('Mehr Erfahren', 'projecttheme')); ?>
          </a>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
</div>
<?php endif; ?>
