<?php get_header(); ?>
<?php get_template_part('template-parts/hero-slider'); ?>



<section class="manifest">
  <div class="container">
    <header class="manifest-head">
      <span class="badge">TUGENTE — TWÓJ HR</span>
      <h2>Dlaczego właśnie my</h2>
    </header>
    <div class="manifest-grid">
      <div class="manifest-copy">
        <p>W świecie, w którym sukces osiągają ci, którzy potrafią działać szybko, mądrze i z pełną kontrolą oraz gdzie każda decyzja liczy się w czasie i pieniądzu, potrzebujesz partnera, który rozumie nie tylko biznes, ale także ludzi, którzy ten biznes tworzą. Tym partnerem może stać się dla Ciebie <strong>TUGENTE – TWÓJ HR</strong>.</p>
        <p>W TUGENTE tworzymy rozwiązania HR, które będą wspierać i napędzać Twój rozwój. Wdrażamy systemy i procedury HR, które eliminują chaos i zwiększają rentowność. Optymalizujemy koszty, projektujemy polityki wynagrodzeń i systemy motywacyjne, które naprawdę działają. Rekrutujemy talenty, które zbudują realną wartość w wynikach Twojego biznesu.</p>
        <p>Działamy w oparciu o siedem wartości, które stanowią nasz fundament: <strong>transparentność, uczciwość, gospodarność, efektywność, niezawodność, terminowość i elastyczność</strong>.</p>
        <p>W TUGENTE nie dostajesz pełnoetatowej, kosztownej i statycznej obsługi HR. Dostajesz uszytą na miarę strategię, która działa. System, który skaluje. Partnera, który rozumie. I dokładnie tyle HR, ile naprawdę potrzebujesz — bez etatów, bez nadmiaru, bez marnowania zasobów.</p>
        <p><em>Bo Twój sukces to nie przypadek — to precyzyjnie zaprojektowany proces, który zaczyna się od ludzi.</em></p>
      </div>
      <aside class="manifest-side">
        <div class="manifest-stats">
          <article class="manifest-stat">
            <div class="manifest-stat__number">9</div>
            <div class="manifest-stat__label">lat doświadczenia</div>
          </article>
          <article class="manifest-stat">
            <div class="manifest-stat__number">700+</div>
            <div class="manifest-stat__label">zatrudnionych pracowników</div>
          </article>
          <article class="manifest-stat">
            <div class="manifest-stat__number">20+</div>
            <div class="manifest-stat__label">skutecznie wdrożonych procesów HR</div>
          </article>
        </div>

        <div class="manifest-card">
          <h3>Co zyskasz</h3>
          <ul>
            <li>System HR, który porządkuje i skaluje.</li>
            <li>Polityki wynagrodzeń i motywacji, które działają.</li>
            <li>Rekrutacje, które dowożą wartość w liczbach.</li>
            <li>Partnera, który mówi językiem biznesu.</li>
          </ul>
        </div>
      </aside>
    </div>
  </div>
</section>








<?php get_template_part('template-parts/section-offer-tiles'); ?>

<?php get_template_part('template-parts/section-testimonials'); ?>

<section class="contact-band" id="kontakt-dol">
  <div class="container contact-grid">
    <div>
      <h2>Skontaktuj się</h2>
      <p>Masz rekrutację do zrobienia albo chcesz oddać HR na zewnątrz? Napisz kilka zdań – odezwę się.</p>
      <a class="btn btn-rounded" href="tel:+48123456789">Zadzwoń teraz</a>
    </div>
    <div>
      <form class="contact-form">
        <p><label>Imię i nazwisko*</label><input type="text" required></p>
        <p><label>E-mail*</label><input type="email" required></p>
        <p><label>Wiadomość</label><textarea rows="5"></textarea></p>
        <button class="btn" type="submit">Wyślij wiadomość</button>
      </form>
    </div>
  </div>
  <div class="contact-footer-inner">© <?php echo date('Y'); ?> TUGENTE – HR &amp; Rekrutacje.</div>
</section>



<?php get_footer(); ?>
