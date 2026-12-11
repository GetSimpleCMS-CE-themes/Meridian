# Meridian

A clear, corporate theme for **GetSimple CMS CE**: agency, consulting and product home pages in one folder, light and dark mode, four navigation styles and optional SimplePress settings.

No framework, no CDN, no build step. All styling is hand written CSS. Demo photos come from Pexels and are placeholders.

## Highlights

- **Three home page layouts**: `home-agency.php`, `home-consulting.php`, `home-product.php`, plus `home.php` that renders the default section list.
- **Editable sections**: hero (split, centred, wide image), client logos, services, numbers, case studies, process, pricing, testimonials, FAQ, team and a closing call to action.
- **Four navigation styles**: classic bar, centred stack, split around the logo and a floating pill.
- **Light and dark mode** with the choice remembered in the browser and no flash while loading.
- **Five page templates**: sidebar right, sidebar left, narrow reading column, full width and a contact page with cards and a map.
- **SimplePress ready**: 22 settings in the plugin screen and its live customizer. The theme works the same without the plugin.
- **Accessible**: skip link, visible focus, keyboard navigation, real headings, reduced motion support.

## Installation

1. Unpack the ZIP so the folder sits in `theme/Meridian/`.
2. In the admin go to **Theme** and activate **Meridian**.
3. Edit `config.inc.php`: brand, contact details, colours and the demo sections.
4. Give the `index` page one of the `home-*.php` templates. Other pages pick a template in the page editor.

## Configuration

| Key | What it does |
| --- | --- |
| `theme.mode` | Starting colour mode: `light` or `dark`. |
| `theme.radius` | Corner rounding in pixels. |
| `nav_style` | `classic`, `centered`, `split` or `pill`. |
| `container` | `default`, `wide` or `narrow`. |
| `palette.light`, `palette.dark` | Background, surface, ink, muted, accent and line colours. |
| `brand` | Name, tagline and the letter used in the logo mark. |
| `nav_cta` | Header button label and URL; empty URL means the contact page. |
| `contact` | Email, phone, address, hours and an optional map embed URL. |
| `social` | Footer links: label and URL. |
| `sections` | The default home page: order of sections, `enabled` is not used here, remove a block to drop it. |
| `homes` | Section lists for the three extra home layouts. |
| `strings` | Interface labels, handy when the site is not in English. |

### Section types

`hero`, `logos`, `services`, `stats`, `cases`, `process`, `pricing`, `quotes`, `faq`, `team`, `cta`.

Each one is a PHP part in `parts/`. To change the markup, edit that part; to change the copy, edit `config.inc.php`.

## SimplePress

When SimplePress is active the theme registers its settings under **Appearance → Theme**, with a live customizer on the site.

| Section | Fields |
| --- | --- |
| Appearance | colour mode, navigation style, content width, accent light and dark |
| Brand and navigation | company name, tagline, header button label and URL |
| Home page | hero heading, paragraph and image |
| Sections | hide any of the eleven section types |
| Contact and footer | footer note, email, phone, address, hours |

Saved values override `config.inc.php`. Without SimplePress the theme reads the file only. Images accept a media library file, an absolute URL or a theme path such as `images/hero-office.jpg`.

### Compatibility

| Environment | Result |
| --- | --- |
| GetSimple CMS CE 3.3, PHP 7.4 to 8.5 | tested on PHP 8.5 |
| SimplePress 6.8 | 22 fields and the customizer |
| Older SimplePress without the customizer API | detected and skipped |
| No SimplePress | works from `config.inc.php` |

## Structure

```
Meridian/
├── config.inc.php      settings and demo content
├── functions.php       helpers and SimplePress integration
├── header.inc.php      head, navigation and drawer
├── footer.inc.php      footer
├── home.php            default sections
├── home-agency.php     agency layout
├── home-consulting.php consulting layout
├── home-product.php    product sprint layout
├── template.php        page with a right sidebar
├── page-sidebar-left.php
├── page-centered.php
├── page-fullwidth.php
├── contact.php
├── parts/              one file per section and shared blocks
├── css/style.css
├── js/theme.js
├── images/             Pexels placeholders
└── README.md
```

## Photos

Demo photos are from [Pexels](https://www.pexels.com/) and free to use under the [Pexels license](https://www.pexels.com/license/). Replace the files in `images/` with your own, keeping the names, or point the config at new files.

Company names, people, prices and results in the demo are fictional.

## Preview images

`images/screenshot.png` is a 1280×840 capture of the demo home page.
`images/thumb.png` is the 704×576 catalogue thumbnail (11:9): the whole
screenshot scaled to 704 px wide, with the remaining height filled with the page
background, so nothing is cropped or stretched. It stays sharp on high-density
screens when a theme directory shows it around 350 px wide.

## Changelog

**1.0.0**

- First public release.
- Three home page layouts, eleven section types, four navigation styles, five page templates.
- Light and dark mode, SimplePress integration.

## License

Theme code: MIT. Photos: Pexels license. See `LICENSE`.
