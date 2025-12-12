import './bootstrap';
import { applyTheme, initThemeToggle } from './theme';
import './animations';
import './toast';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Ensure theme is applied early (after Alpine starts)
applyTheme();
initThemeToggle();
