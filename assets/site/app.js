import { startStimulusApp } from '@symfony/stimulus-bridge';
import './app.css';

// The Symfony UX packages of controllers.json, and every file in controllers/
startStimulusApp(require.context('@symfony/stimulus-bridge/lazy-controller-loader!./controllers', true, /\.js$/));
