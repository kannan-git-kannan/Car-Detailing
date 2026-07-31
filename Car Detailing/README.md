# 🚗 ShineX Car Care

A responsive landing page for a premium car detailing shop — built with
plain HTML, CSS and JavaScript (plus a small PHP form handler). No build
tools, no dependencies, no broken local image paths — everything renders
straight from a browser or GitHub Pages.

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat&logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)

## ✨ Features

- **Dark, automotive-inspired design** — graphite panels, chrome-blue and
  headlight-amber accents, condensed display type, and a spec-sheet mono
  face for prices and service codes.
- **"Shine sweep" signature animation** — a diagonal light pass that
  sweeps across dark panels on load and hover, echoing a detailer's
  polish pass.
- **Fully responsive** — collapses to a mobile nav menu, stacked grids,
  and single-column form below 680px.
- **Scroll-reveal animations** via `IntersectionObserver`, with
  `prefers-reduced-motion` respected.
- **Working appointment form** — client-side validation, a `fetch()`
  submit, and a PHP handler that validates input and logs bookings to
  `appointments.csv`.
- **Dependency-free visuals** — hero and section art are inline SVG, so
  nothing breaks when the repo is cloned (no more `C:\Users\...` image
  paths).

## 📁 Project structure

```
shinex/
├── index.html        # Page markup
├── style.css          # Design tokens + all styling
├── script.js           # Nav, scroll reveal, form handling
├── appointment.php      # Server-side form handler (PHP 7.4+)
└── appointments.csv      # Created automatically on first booking
```

## 🚀 Running locally

Static preview (no form submissions):

```bash
# just open it
open index.html
```

Full preview with a working booking form (requires PHP):

```bash
php -S localhost:8000
# then visit http://localhost:8000
```

## 🎨 Design tokens

| Token | Value | Use |
|---|---|---|
| `--bg` | `#0b0b0d` | Page background |
| `--panel` | `#17181c` | Card / section panels |
| `--blue` | `#4fd1ff` | Chrome / shine accent |
| `--gold` | `#f2a93b` | CTAs, headlight accent |
| `--display` | Oswald | Headings |
| `--body` | Manrope | Body copy |
| `--mono` | JetBrains Mono | Prices, labels, codes |

## 🛠️ Customizing

- Update service cards and pricing directly in `index.html` under
  `#service`.
- Swap the shop's phone, email and address in the `#contact` footer.
- Adjust the palette by editing the CSS custom properties at the top of
  `style.css`.

## 📄 License

Free to use and adapt for learning or portfolio purposes.
