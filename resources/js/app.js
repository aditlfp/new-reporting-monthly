import './bootstrap';

import Alpine from 'alpinejs';
import 'remixicon/fonts/remixicon.css'
window.Alpine = Alpine;

Alpine.start();

if (document.querySelector('[data-page="dashboard"]')) {
  window.ChartReady = import('chart.js/auto').then(({ default: Chart }) => {
    window.Chart = Chart;
    return Chart;
  });
}

function loadScript(src) {
  return new Promise((resolve, reject) => {
    const script = document.createElement('script');
    script.src = src;
    script.onload = resolve;
    script.onerror = reject;
    document.head.appendChild(script);
  });
}

if (document.querySelector('[data-page="send-img-create"], [data-page="finding-index"]')) {
  loadScript('https://cdn.jsdelivr.net/npm/exif-js@2.3.0/exif.js').catch(() => {}).then(() => {
    if (document.querySelector('[data-page="send-img-create"]')) {
      import('./pages/user/send-img/create');
    }

    if (document.querySelector('[data-page="finding-index"]')) {
      import('./pages/user/finding/index');
    }
  });
}
