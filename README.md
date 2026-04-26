# Cloudsales OÜ — Website

Premium multi-language PHP website for Cloudsales OÜ, an Estonian cloud IT consulting company.

## Stack
- PHP 7.4+ (session-based i18n — no framework)
- Vanilla CSS (CSS variables, light/dark themes)
- Vanilla JS (IntersectionObserver, no libraries)

## File map

```
Cloudsales/
├── index.php               # Blob hero + scroll-snap services + counters + testimonial + CTA
├── services.php            # 6 service cards + 8-question FAQ accordion
├── cloud.php               # 3 client tiers + monthly/annual pricing toggle
├── about.php               # Mission, team, HQ, founding story
├── contact.php             # Cloud assessment form + info sidebar
├── privacy.php             # GDPR privacy policy (EE)
├── terms.php               # Terms of service (Estonian law)
├── lang-switch.php         # Session-based EN/ET switcher
├── .htaccess               # Security headers + clean URLs
├── includes/
│   ├── config.php          # Session init, language loader, helpers
│   ├── header.php          # HTML head, nav, theme toggle
│   └── footer.php          # Footer + script tags
├── lang/
│   ├── en.php              # English strings
│   └── et.php              # Estonian strings
└── assets/
    ├── css/style.css       # Design system, light+dark, animations
    └── js/main.js          # Theme, counters, snap dots, FAQ, toggle
```

## Running locally

```bash
cd Cloudsales
php -S localhost:8000
```

Open http://localhost:8000

## Company
- Cloudsales OÜ
- Reg 17441412  ·  VAT EE102956832
- Asula tn 1-19, Tallinn 11312, Estonia
- Founded 19.02.2026
