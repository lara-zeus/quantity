<p align="center">
  <a href="https://larazeus.com/quantity">
    <img src="https://larazeus.com/images/lara-zeus-quantity.webp?v=2" alt="Lara Zeus Quantity" />
  </a>
</p>

<h3 align="center">A FilamentPHP input number component with user-friendly increment and decrement controls.</h3>

<p align="center">
  <a href="https://demo.larazeus.com">Live Demo</a>
  ·
  <a href="https://larazeus.com/docs/quantity">Documentation</a>
  ·
  <a href="https://github.com/lara-zeus/quantity/issues">Report Issue</a>
</p>

<p align="center">

[![Latest Version on Packagist](https://img.shields.io/packagist/v/lara-zeus/quantity.svg?style=flat-square)](https://packagist.org/packages/lara-zeus/quantity)
[![Code Style](https://img.shields.io/github/actions/workflow/status/lara-zeus/quantity/fix-php-code-style-issues.yml?label=code-style&style=flat-square&branch=3.x)](https://github.com/lara-zeus/quantity/actions?query=workflow%3Afix-php-code-style-issues+branch%3A3.x)
[![Total Downloads](https://img.shields.io/packagist/dt/lara-zeus/quantity.svg?style=flat-square)](https://packagist.org/packages/lara-zeus/quantity)
[![Total Stars](https://img.shields.io/github/stars/lara-zeus/quantity?style=flat-square)](https://github.com/lara-zeus/quantity)
[![Plumb score](https://plumbphp.dev/badges/lara-zeus/quantity/composite.svg)](https://plumbphp.dev/lara-zeus/quantity)

</p>

<p align="center">
  <em>If you find Quantity useful, please consider giving it a star ⭐</em>
</p>

---

## Table of Contents

- [Overview](#overview)
- [Support Filament](#support-filament)
- [Features](#features)
- [Screenshots](#screenshots)
- [Compatibility & Requirements](#compatibility--requirements)
- [Quick Start](#quick-start)
- [Testing & Quality Checks](#testing--quality-checks)
- [Support & Community](#support--community)
- [Contributing & Security](#contributing--security)
- [Credits & License](#credits--license)

---

## Overview

**Lara Zeus Quantity** is built on the [TALL stack](https://tallstack.dev/) and [Filament](https://filamentphp.com). It provides a clean, customizable number input form component with intuitive increment and decrement buttons for Filament forms.

---

## Support Filament

<a href="https://github.com/sponsors/danharrin">
  <img alt="Sponsor Filament" src="https://larazeus.com/images/filament-sponsor-banner.webp" />
</a>

---

## Features

- **Min & Max Constraints** — Easily set `minValue()` and `maxValue()` bounds on the quantity input.
- **Custom Step Intervals** — Control increment and decrement step sizes with `steps()`.
- **Inline Heading** — Add an inline heading directly inside the component via `heading()`.
- **Stacked Controls** — Switch to stacked increment/decrement icons with `stacked()`.
- **Full Filament Field Support** — Works seamlessly with standard Filament field options like `default()`, `label()`, `inlineLabel()`, `helperText()`, `required()`, and `disabled()`.

---

## Screenshots

![](https://larazeus.com/images/screenshots/quantity/quantity-1.webp)
![](https://larazeus.com/images/screenshots/quantity/quantity-2.webp)
![](https://larazeus.com/images/screenshots/quantity/quantity-3.webp)
![](https://larazeus.com/images/screenshots/quantity/quantity-4.webp)

---

## Compatibility & Requirements

| Quantity Version | Filament Version |
| :--- | :--- |
| `v3.x` | `v5.x` |
| `v2.x` | `v3.x` |
| `v1.x` | `v2.x` |

- **PHP**: `^8.2`

---

## Quick Start

> [!TIP]
> Want a pre-configured starter project? Check out the [Zeus Starter Kit](https://github.com/lara-zeus/zeus).

### 1. Install via Composer

```bash
composer require lara-zeus/quantity
```

### 2. Use the Component in Your Form

Add `Quantity::make()` to any Filament form schema:

```php
use LaraZeus\Quantity\Components\Quantity;

Quantity::make('amount_number')
    ->heading('Select quantity')
    ->default(3)
    ->minValue(2)
    ->maxValue(10)
    ->steps(2)
    ->stacked(),
```

For full configuration and customization options, see the **[Full Documentation](https://larazeus.com/docs/quantity)**.

---

## Testing & Quality Checks

To run static analysis and code-style checks locally:

```bash
# Run PHPStan / Larastan static analysis
composer analyse

# Check & format code style with Laravel Pint
composer format
```

---

## Support & Community

- **Documentation**: [larazeus.com/docs/quantity](https://larazeus.com/docs/quantity)
- **Live Demo**: [demo.larazeus.com](https://demo.larazeus.com)
- **GitHub Issues**: [Open an issue](https://github.com/lara-zeus/quantity/issues)
- **Contact**: [larazeus.com/contact-us](https://larazeus.com/contact-us)

---

## Contributing & Security

- **Changelog**: See [CHANGELOG.md](CHANGELOG.md) for recent releases and changes.
- **Contributing**: See [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines on submitting pull requests.
- **Security**: If you discover a security vulnerability, please email `info@larazeus.com` instead of using the public issue tracker.

---

## Credits & License

- [Lara Zeus](https://github.com/atmonshi)
- [All Contributors](../../contributors)

Licensed under the **MIT License**. See [LICENSE.md](LICENSE.md) for details.
