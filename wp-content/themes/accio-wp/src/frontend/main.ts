import '@/styles/app.css';
import { mountIslands } from '@/shared/islands';

mountIslands(import.meta.glob('./components/**/*.vue'));
