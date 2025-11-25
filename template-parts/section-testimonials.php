<?php
$items = [
  ['„Współpraca przebiegła modelowo – świetna komunikacja i tempo wdrożeń.”','Anna K., CEO'],
  ['„Rekrutacje TUGENTE dowiozły wynik w 3 tygodnie. Polecam.”','Michał P., Dyrektor Operacyjny'],
  ['„Dzięki audytowi HR ograniczyliśmy rotację o 30%.”','Karolina L., HR BP'],
  ['„Polityka wynagrodzeń w końcu jest zrozumiała i działa.”','Tomasz R., CFO'],
  ['„Pełen profesjonalizm i realne wsparcie dla biznesu.”','Ewa Z., Head of Sales'],
];
?>
<section class="testimonials testimonials--burgundy">
  <div class="container">
    <header class="t-head">
      <span class="t-badge">Rekomendacje</span>
      <h2>Co mówią klienci</h2>
    </header>

    <div class="t-slider" data-tslider>
      <button class="t-nav prev" aria-label="Poprzednia">‹</button>

      <div class="t-viewport">
        <div class="t-stage">
          <?php foreach($items as $k => $i): ?>
            <figure class="t-card<?php echo $k===0 ? ' is-active' : ''; ?>" id="rec-<?php echo $k; ?>" aria-hidden="<?php echo $k===0?'false':'true'; ?>">
              <div class="t-quote">“</div>
              <blockquote><?php echo esc_html($i[0]); ?></blockquote>
              <figcaption>
                <div class="t-avatar" aria-hidden="true"></div>
                <span><?php echo esc_html($i[1]); ?></span>
              </figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>

      <button class="t-nav next" aria-label="Następna">›</button>

      <div class="t-dots" role="tablist" aria-label="Wybierz rekomendację">
        <?php foreach($items as $k=>$i): ?>
          <button class="t-dot<?php echo $k===0?' is-active':''; ?>" data-i="<?php echo $k; ?>" role="tab" aria-selected="<?php echo $k===0?'true':'false'; ?>" aria-controls="rec-<?php echo $k; ?>"></button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
