import './bootstrap';

import Alpine from 'alpinejs';
import AOS from 'aos';
import 'aos/dist/aos.css';

AOS.init({
  duration: 800, // durée de l'animation
  easing: 'ease-in-out',
  once: true, // animation une seule fois
});

window.Alpine = Alpine;

Alpine.start();


