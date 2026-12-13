<?php

$ornaments = [
  [4, 8, "gold"],
  [13, 13, "red"],
  [23, 4, "pearl"],
  [34, 11, "gold"],
  [45, 15, "red"],
  [55, 6, "pearl"],
  [66, 12, "gold"],
  [77, 4, "red"],
  [87, 14, "pearl"],
  [97, 8, "gold"],
];
$snowflakes = [
  [4, 14, 11, -7],
  [10, 11, 15, -2],
  [16, 17, 13, -9],
  [23, 13, 12, -3],
  [30, 18, 16, -11],
  [37, 12, 13, -5],
  [43, 16, 14, -9],
  [49, 12, 11, -4],
  [55, 17, 13, -10],
  [61, 11, 15, -6],
  [68, 15, 12, -1],
  [73, 12, 13, -8],
  [80, 17, 16, -12],
  [86, 12, 11, -4],
  [92, 16, 13, -7],
  [97, 11, 15, -11],
];
?>

<div class="holiday-trim">
  <div class="holiday-trim__ornaments" aria-hidden="true">
    <?php foreach ($ornaments as [$position, $drop, $color]): ?>
      <span
        class="holiday-trim__ornament holiday-trim__ornament--<?php echo esc_attr($color); ?>"
        style="<?php echo esc_attr(sprintf("--position: %d%%; --drop: %dpx", $position, $drop)); ?>"></span>
    <?php endforeach; ?>
  </div>
  <button
    type="button"
    class="holiday-trim__snow-toggle"
    data-snow-toggle
    aria-controls="holiday-snow"
    aria-pressed="false"
    aria-label="<?php esc_attr_e("Snowfall", "test-theme"); ?>"
    title="<?php esc_attr_e("Snowfall", "test-theme"); ?>"
    hidden>
    <span aria-hidden="true">&#10052;&#65038;</span>
  </button>
</div>

<div id="holiday-snow" class="holiday-snow" aria-hidden="true" hidden>
  <?php foreach ($snowflakes as [$position, $size, $duration, $delay]): ?>
    <span class="holiday-snow__flake" style="<?php echo esc_attr(sprintf("--position: %d%%; --size: %dpx; --duration: %ds; --delay: %ds", $position, $size, $duration, $delay)); ?>">&#10052;&#65038;</span>
  <?php endforeach; ?>
</div>
