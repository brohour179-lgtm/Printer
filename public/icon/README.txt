Local Icons

This folder contains local Font Awesome Free 6.4.0 assets.

Current app usage:
- app/views/layout.php loads /icon/icons.css
- icons.css uses files from /icon/webfonts/
- Existing <i class="fas fa-..."></i> tags continue to work without CDN access.

SVG files:
- /icon/svg/solid/
- /icon/svg/regular/
- /icon/svg/brands/

The SVG folder contains the icon files used by this project.
Some old Font Awesome class aliases are included as matching SVG filenames.
Example:
- fa-cloud-upload-alt -> /icon/svg/solid/cloud-upload-alt.svg
- fa-sign-in-alt -> /icon/svg/solid/sign-in-alt.svg

Manifest:
- /icon/svg/manifest.json lists the generated SVG files and their canonical Font Awesome names.
