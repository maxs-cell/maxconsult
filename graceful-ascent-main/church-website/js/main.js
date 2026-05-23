/* ============================================================
   Grace Community Church — Main JavaScript
   Lightweight vanilla JS. Easy to edit.
   Sections:
     1) Sticky header
     2) Mobile nav toggle
     3) Scroll reveal animations
     4) 3D tilt on cards (.tilt)
     5) Parallax on hero elements
     6) FAQ accordion
     7) Giving amount buttons
     8) Form validation enhancement
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

  // ---- 1) Sticky header on scroll
  const header = document.getElementById('siteHeader');
  const onScroll = () => {
    if (!header) return;
    header.classList.toggle('scrolled', window.scrollY > 30);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // ---- 2) Mobile nav toggle
  const burger = document.getElementById('hamburger');
  const nav = document.getElementById('siteNav');
  if (burger && nav) {
    burger.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      burger.classList.toggle('open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
      nav.classList.remove('open'); burger.classList.remove('open');
    }));
  }

  // ---- 3) Scroll reveal animations (IntersectionObserver)
  const revealEls = document.querySelectorAll('.reveal');
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  revealEls.forEach(el => io.observe(el));

  // ---- 4) 3D tilt effect on .tilt cards
  const tiltEls = document.querySelectorAll('.tilt');
  tiltEls.forEach(el => {
    el.addEventListener('mousemove', (e) => {
      const r = el.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5;
      const y = (e.clientY - r.top) / r.height - 0.5;
      el.style.transform = `perspective(900px) rotateX(${(-y*8).toFixed(2)}deg) rotateY(${(x*8).toFixed(2)}deg) translateY(-4px)`;
    });
    el.addEventListener('mouseleave', () => { el.style.transform = ''; });
  });

  // ---- 5) Parallax on hero elements with [data-parallax]
  const parallaxEls = document.querySelectorAll('[data-parallax]');
  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    parallaxEls.forEach(el => {
      const s = parseFloat(el.dataset.parallax) || 0.1;
      el.style.transform = `translateY(${y * s}px)`;
    });
  }, { passive: true });

  // ---- 6) FAQ accordion
  document.querySelectorAll('.faq-item').forEach(item => {
    item.addEventListener('click', () => item.classList.toggle('open'));
  });

  // ---- 7) Giving amount buttons
  const amountBtns = document.querySelectorAll('.amount-btn');
  amountBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      amountBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const input = document.getElementById('customAmount');
      if (input) input.value = btn.dataset.amount || '';
    });
  });

  // ---- 8) Basic form validation enhancement
  document.querySelectorAll('form[data-validate]').forEach(form => {
    form.addEventListener('submit', (e) => {
      let valid = true;
      form.querySelectorAll('[required]').forEach(field => {
        if (!field.value.trim()) {
          valid = false;
          field.style.borderColor = '#ef5350';
        } else {
          field.style.borderColor = '';
        }
      });
      if (!valid) { e.preventDefault(); alert('Please fill in all required fields.'); }
    });
  });

});
