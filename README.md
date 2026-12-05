# MonoWeather

MonoWeather is a high-performance weather dashboard built with **Laravel 13**, **Inertia.js v3**, and **Vue 3**, styled with a striking monochromatic **brutalist aesthetic**. 

It provides real-time weather forecasts, interactive precipitation radar maps, customizable units, and secure account bookmarks—all under a clean, flat, high-contrast user interface with zero rounded corners or dropshadows.

---

## Key Features

- **Brutalist Monochromatic Aesthetic**: Zero border-radius (`0rem`), visible grid lines, custom monospace typography (`Geist Mono`), and custom high-contrast styling with native system theme synchronization.
- **Interactive Rain Radar Map**: A live global precipitation map powered by Leaflet, styled in grayscale with custom-saturated RainViewer radar overlays and playback animations.
- **Geocoding & Global Search**: Autocomplete city search powered by the Open-Meteo Geocoding API.
- **Developer-Grade Caching**: Reduces API rate-limit concerns by caching weather data queries for 15 minutes, and geocoding city search results for 24 hours.
- **Saved Bookmarks**: Registered users can save up to 10 favorite locations, automatically synchronizing their dashboards across multiple devices.
- **Preference Configurations**: Customizable measurement preferences:
  - **Temperature**: Celsius (°C) or Fahrenheit (°F)
  - **Wind Speed**: km/h, mph, or knots
  - **Precipitation**: Millimeters (mm) or Inches (in)
  - **Time Format**: 12-hour or 24-hour clock

---

## Tech Stack

- **Backend**: PHP 8.3+, Laravel 13, SQLite
- **Frontend**: Vue 3 (Composition API), Inertia.js, Tailwind CSS 4, Vite
- **Integrations**: Open-Meteo API, RainViewer API, Leaflet Maps, Lucide Icons

---

## Installation & Setup

MonoWeather includes automated scripts in `composer.json` to make setup and development quick and easy.

### Prerequisites

Make sure you have the following installed on your machine:
- PHP 8.3 or higher
- Composer
- Node.js & NPM
- SQLite (built-in support)

### 1. Project Setup

Clone the repository and run the automated setup command. This script will install PHP and JS packages, copy your environment settings, generate an application key, run database migrations, and bundle client assets.

```bash
# Clone the repository
git clone https://github.com/omskurtttttt/MonoWeather.git
cd MonoWeather

# Run the automated setup script
composer setup
```

### 2. Start the Development Environment

MonoWeather uses a concurrent development server script to spin up the PHP web server, queue listener (for background tasks), log viewer, and Vite development server in a single terminal.

```bash
composer dev
```

Your app will be available at `http://localhost:8000`.

---

## Project Structure

- `app/Services/`: Contains the integration logic for OpenMeteo geocoding and caching controllers.
- `app/Http/Controllers/`: Handles route endpoints, search APIs, and profile preference serialization.
- `resources/js/Pages/`: Vue components for application routes (`Welcome`, `Dashboard`, `Map`, `Settings`, `SavedLocations`).
- `resources/js/Components/`: Modular UI widgets (Forecast Cards, Search Autocomplete, Radar Controls).
- `resources/js/Composables/`: State management utilities (`usePreferences` for theme, unit, and clock reactivity).
- `resources/js/Utils/`: Weather WMO code mapping tables and unit conversion helper classes.
- `resources/css/app.css`: Core brutalist layout declarations and dark-mode root variable values.

---

## License

This project is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT).
