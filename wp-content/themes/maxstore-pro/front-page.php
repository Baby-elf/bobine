<?php
// Always use the page’s own template for the front page.
// This bypasses the theme’s demo front page (and its header/footer bar).

// If Settings → Reading is already “A static page”, 

include( get_page_template() );
