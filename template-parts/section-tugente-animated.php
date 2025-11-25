<?php
$values = ['TERMINOWOŚĆ','UCZCIWOŚĆ','GOSPODARNOŚĆ','EFEKTYWNOŚĆ','NIEZAWODNOŚĆ','TRANSPARENTNOŚĆ','ELASTYCZNOŚĆ'];
?>
<section class="tugente-typing">
  <div class="container typing-wrap typing-center">
    <span class="typing-badge">TUGENTE — wartości</span>

    <div class="typing-line">
      <h2 class="typing-head">
        <span id="typing-target" aria-live="polite"></span>
        <span class="cursor">▋</span>
      </h2>
      <div class="typing-underline" aria-hidden="true"></div>
    </div>

    <p class="typing-sub">Siedem zasad, które prowadzą nasze działania.</p>

    
  </div>
  <script>
  (function(){
    const words = <?php echo json_encode($values, JSON_UNESCAPED_UNICODE); ?>;
    const el = document.getElementById('typing-target');
    const cursor = document.querySelector('.tugente-typing .cursor');
    let wi = 0, li = 0, deleting = false, pause = 900;
    function tick(){
      const word = words[wi];
      if(!deleting){
        el.textContent = word.slice(0, li+1);
        li++;
        if(li === word.length){
          deleting = true; setTimeout(tick, pause); return;
        }
      } else {
        el.textContent = word.slice(0, li-1);
        li--;
        if(li === 0){
          deleting = false; wi = (wi+1) % words.length;
        }
      }
      const speed = deleting ? 26 : 46;
      setTimeout(tick, speed);
    }
    if (el) { tick(); }
    setInterval(()=>{ cursor.classList.toggle('off'); }, 420);
    const list = document.querySelector('[data-reveal-list]');
    if(list){
      const items = list.querySelectorAll('.typing-list-item');
      const obs = new IntersectionObserver((entries)=>{
        entries.forEach(e=>{
          if(e.isIntersecting){
            items.forEach((it,idx)=>{
              const d = parseInt(getComputedStyle(it).getPropertyValue('--delay')) || idx*140;
              setTimeout(()=> it.classList.add('in'), d);
            });
            obs.disconnect();
          }
        });
      }, {threshold:.25});
      obs.observe(list);
    }
  })();
  </script>
</section>

<section class="values-section values-crossword" id="tugente-wartosci">
  <div class="container">
    <div class="values-head">
      <h3>W co wierzymy</h3>
      <p class="values-lead">
        Siedem zasad, które łączą się jak elementy układanki – razem tworzą TUGENTE.
      </p>
    </div>

    <div class="values-crossword-grid" aria-label="Wartości TUGENTE w formie krzyżówki">
      <div class="values-column values-column-vertical">
        <span class="v-cell v-letter v-main">T</span>
        <span class="v-cell v-letter v-main">U</span>
        <span class="v-cell v-letter v-main">G</span>
        <span class="v-cell v-letter v-main">E</span>
        <span class="v-cell v-letter v-main">N</span>
        <span class="v-cell v-letter v-main">T</span>
        <span class="v-cell v-letter v-main">E</span>
      </div>

      <div class="values-rows">
        <div class="values-word word-1">
          <span class="v-cell v-letter v-main ghost">T</span>
          <span class="v-cell v-letter">E</span>
          <span class="v-cell v-letter">R</span>
          <span class="v-cell v-letter">M</span>
          <span class="v-cell v-letter">I</span>
          <span class="v-cell v-letter">N</span>
          <span class="v-cell v-letter">O</span>
          <span class="v-cell v-letter">W</span>
          <span class="v-cell v-letter">O</span>
          <span class="v-cell v-letter">Ś</span>
          <span class="v-cell v-letter">Ć</span>
        </div>

        <div class="values-word word-2">
          <span class="v-cell v-letter v-main ghost">U</span>
          <span class="v-cell v-letter">C</span>
          <span class="v-cell v-letter">Z</span>
          <span class="v-cell v-letter">C</span>
          <span class="v-cell v-letter">I</span>
          <span class="v-cell v-letter">W</span>
          <span class="v-cell v-letter">O</span>
          <span class="v-cell v-letter">Ś</span>
          <span class="v-cell v-letter">Ć</span>
        </div>

        <div class="values-word word-3">
          <span class="v-cell v-letter v-main ghost">G</span>
          <span class="v-cell v-letter">O</span>
          <span class="v-cell v-letter">S</span>
          <span class="v-cell v-letter">P</span>
          <span class="v-cell v-letter">O</span>
          <span class="v-cell v-letter">D</span>
          <span class="v-cell v-letter">A</span>
          <span class="v-cell v-letter">R</span>
          <span class="v-cell v-letter">N</span>
          <span class="v-cell v-letter">O</span>
          <span class="v-cell v-letter">Ś</span>
          <span class="v-cell v-letter">Ć</span>
        </div>

        <div class="values-word word-4">
          <span class="v-cell v-letter v-main ghost">E</span>
          <span class="v-cell v-letter">F</span>
          <span class="v-cell v-letter">E</span>
          <span class="v-cell v-letter">K</span>
          <span class="v-cell v-letter">T</span>
          <span class="v-cell v-letter">Y</span>
          <span class="v-cell v-letter">W</span>
          <span class="v-cell v-letter">N</span>
          <span class="v-cell v-letter">O</span>
          <span class="v-cell v-letter">Ś</span>
          <span class="v-cell v-letter">Ć</span>
        </div>

        <div class="values-word word-5">
          <span class="v-cell v-letter v-main ghost">N</span>
          <span class="v-cell v-letter">I</span>
          <span class="v-cell v-letter">E</span>
          <span class="v-cell v-letter">Z</span>
          <span class="v-cell v-letter">A</span>
          <span class="v-cell v-letter">W</span>
          <span class="v-cell v-letter">O</span>
          <span class="v-cell v-letter">D</span>
          <span class="v-cell v-letter">N</span>
          <span class="v-cell v-letter">O</span>
          <span class="v-cell v-letter">Ś</span>
          <span class="v-cell v-letter">Ć</span>
        </div>

        <div class="values-word word-6">
          <span class="v-cell v-letter v-main ghost">T</span>
          <span class="v-cell v-letter">R</span>
          <span class="v-cell v-letter">A</span>
          <span class="v-cell v-letter">N</span>
          <span class="v-cell v-letter">S</span>
          <span class="v-cell v-letter">P</span>
          <span class="v-cell v-letter">A</span>
          <span class="v-cell v-letter">R</span>
          <span class="v-cell v-letter">E</span>
          <span class="v-cell v-letter">N</span>
          <span class="v-cell v-letter">T</span>
          <span class="v-cell v-letter">N</span>
          <span class="v-cell v-letter">O</span>
          <span class="v-cell v-letter">Ś</span>
          <span class="v-cell v-letter">Ć</span>
        </div>

        <div class="values-word word-7">
          <span class="v-cell v-letter v-main ghost">E</span>
          <span class="v-cell v-letter">L</span>
          <span class="v-cell v-letter">A</span>
          <span class="v-cell v-letter">S</span>
          <span class="v-cell v-letter">T</span>
          <span class="v-cell v-letter">Y</span>
          <span class="v-cell v-letter">C</span>
          <span class="v-cell v-letter">Z</span>
          <span class="v-cell v-letter">N</span>
          <span class="v-cell v-letter">O</span>
          <span class="v-cell v-letter">Ś</span>
          <span class="v-cell v-letter">Ć</span>
        </div>
      </div>
    </div>

    <p class="values-bottom-note">
      Pierwsze litery wartości tworzą słowo <strong>TUGENTE</strong> – tak pracujemy na Twój wynik.
    </p>
  </div>
</section>
