<?php
$slide = [
  'bg'    => 'background: radial-gradient(circle at 10% 10%, #ffcc00 0%, #bf8c00 60%);',
  'title' => 'Tugente – Twój partner HR',
  'text'  => 'Marka osobista, która buduje zaufanie.',
  'image' => 'http://serwer381768.lh.pl/autoinstalator/serwer381768.lh.pl/wordpress136094/wp-content/uploads/2025/11/IMG_0228-Edytuj-scaled.jpg',
];
?>
<div class="hero-slider hero-slider--premium" data-tugente-slider>
  <canvas class="hero-canvas" aria-hidden="true"></canvas>
  <div class="hero-slide active" style="<?php echo esc_attr($slide['bg']); ?>">
    <div class="container hero-grid">
      <div class="hero-content">
        <span class="hero-badge">HR / REKRUTACJE / OUTSOURCING</span>
        <h1><?php echo esc_html($slide['title']); ?></h1>
        <p><?php echo esc_html($slide['text']); ?></p>
        <div class="hero-cta">
          <a class="btn btn-rounded" href="<?php echo esc_url( site_url('/oferta-dla-klientow') ); ?>">Dla firm</a>
          <a class="hero-link" href="<?php echo esc_url( site_url('/oferta-dla-kandydatow') ); ?>">Dla kandydatów →</a>
        </div>
        <span class="hero-photo-tag">Tugente HR</span>
      </div>

      <div class="hero-photo">
        <div class="hero-photo-frame hero-photo-frame--padded">
          <div class="hero-photo-mask">
            <img src="<?php echo esc_url($slide['image']); ?>" alt="Tugente">
          </div>
          <!-- Animated border OUTSIDE the masked photo -->
          <svg class="hero-photo-border" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
            <rect x="0" y="0" width="100" height="100" rx="12" ry="12" fill="none" class="stroke-line"/>
          </svg>
        </div>
      </div>

    </div>
  </div>
</div>
