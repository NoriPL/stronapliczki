<?php
$rows = [
  ['T','TRANSPARENTNOŚĆ'],
  ['U','UCZCIWOŚĆ'],
  ['G','GOSPODARNOŚĆ'],
  ['E','EFEKTYWNOŚĆ'],
  ['N','NIEZAWODNOŚĆ'],
  ['T','TERMINOWOŚĆ'],
  ['E','ELASTYCZNOŚĆ'],
];
?>
<section class="tugente-section" id="tugente">
  <div class="container tugente-shell">
    <div class="tugente-card tugente-card--simple">
      <div class="tugente-card__head">TUGENTE</div>
      <div class="tugente-lines">
        <?php foreach($rows as $i=>$r): ?>
          <div class="tugente-line" style="transition-delay: <?php echo $i*80; ?>ms">
            <span class="tugente-line__letter"><?php echo esc_html($r[0]); ?></span>
            <span class="tugente-line__text"><?php echo esc_html($r[1]); ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="tugente-photo">
      <div class="tugente-photo__wrap">
        <img src="http://serwer381768.lh.pl/autoinstalator/serwer381768.lh.pl/wordpress136094/wp-content/uploads/2025/11/IMG_0100-Edytuj-scaled.jpg" alt="Tugente">
        <span class="tugente-tag">Tugente HR</span>
      </div>
    </div>
  </div>
</section>
