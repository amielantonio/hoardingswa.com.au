import '@/styles/app.css';
import '@/styles/blocks.scss';
import { mountIslands } from '@/shared/islands';

mountIslands(import.meta.glob('./components/**/*.vue'));
