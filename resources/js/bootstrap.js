import Masonry from 'masonry-layout';
import Popper from 'popper.js';
import jQuery from 'jquery';
import 'bootstrap';
import fslightbox from 'fslightbox';

window.Masonry = Masonry;
window.Popper = Popper.default || Popper;
window.$ = window.jQuery = jQuery;
window.fslightbox = fslightbox;
