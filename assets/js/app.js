import '../css/style.css';
import '../css/layout.css';
import '../css/typography.css';
import '../css/block-settings.css';
import initLightSwitch from './light-switch';
import initAccent from './accent';
import Alpine from 'alpinejs'

window.Alpine = Alpine
Alpine.start()
initAccent();
initLightSwitch();
