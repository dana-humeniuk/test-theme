<?php

$heading = (string) get_sub_field("heading");
$intro = (string) get_sub_field("intro");
$features = get_sub_field("features") ?: [];
$stats = get_sub_field("stats") ?: [];
$heading_id = wp_unique_id("why-choose-");
$heading_tag = get_row_index() === 1 ? "h1" : "h2";
$feature_heading_tag = $heading_tag === "h1" ? "h2" : "h3";
$icons = [
  "checklist" => ["order-checklist.svg", 83],
  "map" => ["live-order-map.svg", 100],
  "leaf" => ["organic-leaf.svg", 129],
];
?>

<section class="why-choose" aria-labelledby="<?php echo esc_attr($heading_id); ?>">
  <div class="why-choose__inner">
    <<?php echo $heading_tag; ?> id="<?php echo esc_attr($heading_id); ?>" class="why-choose__heading">
      <?php echo esc_html($heading); ?>
    </<?php echo $heading_tag; ?>>
    <?php if ($intro !== ""): ?>
      <p class="why-choose__intro"><?php echo esc_html($intro); ?></p>
    <?php endif; ?>

    <?php if ($features): ?>
      <ul class="why-choose__features" role="list">
        <?php foreach ($features as $feature): ?>
          <li class="why-choose__feature">
            <?php if ($icon = $icons[$feature["icon"] ?? ""] ?? null): ?>
              <div class="why-choose__illustration">
                <img
                  src="<?php echo esc_url(get_theme_file_uri("assets/icons/" . $icon[0])); ?>"
                  alt=""
                  width="<?php echo esc_attr((string) $icon[1]); ?>"
                  height="100">
              </div>
            <?php endif; ?>
            <<?php echo $feature_heading_tag; ?> class="why-choose__feature-heading">
              <?php echo esc_html($feature["title"]); ?>
            </<?php echo $feature_heading_tag; ?>>
            <p class="why-choose__description"><?php echo esc_html($feature["description"]); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <?php if ($stats): ?>
      <dl class="why-choose__stats" data-reveal="fade-up">
        <?php foreach ($stats as $stat): ?>
          <div class="why-choose__stat">
            <dt><?php echo esc_html($stat["label"]); ?></dt>
            <dd>
              <span class="sr-only"><?php echo esc_html($stat["value"]); ?></span>
              <span data-counter aria-hidden="true"><?php echo esc_html($stat["value"]); ?></span>
            </dd>
          </div>
        <?php endforeach; ?>
      </dl>
    <?php endif; ?>
  </div>
</section>
