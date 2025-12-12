// Global animations & micro-interactions
import AOS from 'aos';
import gsap from 'gsap';
import { createIcons, icons } from 'lucide';

function initAOS() {
  AOS.init({
    duration: 600,
    easing: 'ease-out-cubic',
    offset: 60,
    once: true,
  });
}

function initLucide() {
  try { createIcons({ icons }); } catch (_) {}
}

function animateHero() {
  const title = document.querySelector('.hero-title');
  const subtitle = document.querySelector('.hero-subtitle');
  if (!title) return;
  gsap.from(title, { opacity: 0, y: 24, duration: 0.8, ease: 'power3.out' });
  if (subtitle) gsap.from(subtitle, { opacity: 0, y: 18, duration: 0.8, delay: 0.1, ease: 'power3.out' });
}

function initRipple() {
  document.querySelectorAll('[data-ripple]').forEach((el) => {
    el.classList.add('ripple-container');
    el.addEventListener('click', (e) => {
      const rect = el.getBoundingClientRect();
      const ripple = document.createElement('span');
      const size = Math.max(rect.width, rect.height);
      ripple.className = 'ripple';
      ripple.style.width = ripple.style.height = `${size}px`;
      ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
      ripple.style.top = `${e.clientY - rect.top - size / 2}px`;
      el.appendChild(ripple);
      ripple.addEventListener('animationend', () => ripple.remove());
    });
  });
}

export function initAnimations() {
  initAOS();
  initLucide();
  animateHero();
  initRipple();
}

document.addEventListener('DOMContentLoaded', initAnimations);
