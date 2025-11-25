<?php
$tiles = [
  ['Oferta dla Klienta', '/oferta-dla-klientow', 'K'],
  ['Oferta dla Pracownika', '/oferta-dla-kandydatow', 'P'],
  ['O TUGENTE', '/o-tugente', 'T'],
  ['Kontakt', '/kontakt', 'C'],
];
?>
<section class="offer-tiles">
  <div class="container">
    <div class="tiles-grid">
      <?php foreach($tiles as $t): ?>
        <a class="tile" href="<?php echo esc_url( site_url($t[1]) ); ?>">
          <div class="tile-icon"><?php echo esc_html($t[2]); ?></div>
          <h3 class="tile-title"><?php echo esc_html($t[0]); ?></h3>
          <span class="tile-arrow">→</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
