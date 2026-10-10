import { startStimulusApp } from '@symfony/stimulus-bundle';

const app = startStimulusApp();
// Browser tests wait until a lazy controller has connected.
window.Stimulus = app;
// register any custom, 3rd party controllers here
// app.register('some_controller_name', SomeImportedController);
