# Tovey Engineering landing page

Landing page for Tovey Engineering, a Phoenix manufacturer of force transducers, load cells, and force and torque calibration systems.

## Live site

Served from the repository root by GitHub Pages. Open `index.html` locally to preview without a server.

## Structure

```
.
├── index.html            Self-contained landing page (all CSS and JS inline)
├── assets/
│   └── images/           Logo, favicon, and hero background video
├── wordpress-theme/      Optional WordPress theme version (not served by Pages)
├── .nojekyll             Tells GitHub Pages to serve files as-is
└── README.md
```

## Deploying on GitHub Pages

1. Push this folder to a GitHub repository.
2. In the repo, go to **Settings > Pages**.
3. Under **Build and deployment**, set **Source** to *Deploy from a branch*.
4. Choose branch **main** and folder **/ (root)**, then **Save**.
5. Wait about a minute. The URL appears at the top of the Pages settings, in the form `https://<username>.github.io/<repo>/`.

The `.nojekyll` file keeps GitHub Pages from running the content through Jekyll, so every file is served exactly as committed.

## WordPress theme

The `wordpress-theme/` folder holds the same page as an installable theme. To use it, copy that folder into `wp-content/themes/`, activate it, then set a static front page under **Settings > Reading**. It is not part of what GitHub Pages serves.

## Assets

The hero background video (`assets/images/tovey-hero.mp4`) is about 4.7 MB. It is committed directly. If the repository size becomes a concern later, consider Git LFS for that file.
