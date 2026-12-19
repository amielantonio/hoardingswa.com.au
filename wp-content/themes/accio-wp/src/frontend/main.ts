// Self-hosted Open Sans (variable, 300–800). Family set in theme.json.
import '@fontsource-variable/open-sans';
import '@/styles/app.css';
import '@/styles/blocks.scss';
import { mountIslands } from '@/shared/islands';
import { initDrawers } from './drawers';

mountIslands(import.meta.glob('./components/**/*.vue'));
initDrawers();
