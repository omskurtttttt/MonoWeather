/**
 * Unit conversion and formatting utilities for MonoWeather.
 *
 * All raw data from Open-Meteo arrives in metric units:
 *   - Temperature: °C
 *   - Wind Speed: km/h
 *   - Precipitation: mm
 *   - Pressure: hPa
 */

/**
 * Format temperature with unit conversion.
 *
 * @param {number|null} celsius - Temperature in Celsius.
 * @param {'celsius'|'fahrenheit'} unit - Target unit.
 * @param {boolean} showUnit - Whether to append the unit symbol.
 * @returns {string}
 */
export function formatTemperature(celsius, unit = 'celsius', showUnit = true) {
    if (celsius == null) return '--';

    let value;
    let symbol;

    if (unit === 'fahrenheit') {
        value = Math.round((celsius * 9) / 5 + 32);
        symbol = '°F';
    } else {
        value = Math.round(celsius);
        symbol = '°C';
    }

    return showUnit ? `${value}${symbol}` : `${value}°`;
}

/**
 * Format temperature as a plain number (no unit suffix, just the degree symbol).
 *
 * @param {number|null} celsius
 * @param {'celsius'|'fahrenheit'} unit
 * @returns {string}
 */
export function formatTempShort(celsius, unit = 'celsius') {
    if (celsius == null) return '--°';

    let value;
    if (unit === 'fahrenheit') {
        value = Math.round((celsius * 9) / 5 + 32);
    } else {
        value = Math.round(celsius);
    }

    return `${value}°`;
}

/**
 * Format wind speed with unit conversion.
 *
 * @param {number|null} kmh - Wind speed in km/h.
 * @param {'kmh'|'mph'|'knots'} unit - Target unit.
 * @returns {string}
 */
export function formatWindSpeed(kmh, unit = 'kmh') {
    if (kmh == null) return '--';

    let value;
    let label;

    switch (unit) {
        case 'mph':
            value = Math.round(kmh * 0.621371);
            label = 'mph';
            break;
        case 'knots':
            value = Math.round(kmh * 0.539957);
            label = 'kn';
            break;
        default:
            value = Math.round(kmh);
            label = 'km/h';
    }

    return `${value} ${label}`;
}

/**
 * Format precipitation with unit conversion.
 *
 * @param {number|null} mm - Precipitation in millimeters.
 * @param {'mm'|'inch'} unit - Target unit.
 * @returns {string}
 */
export function formatPrecipitation(mm, unit = 'mm') {
    if (mm == null) return '--';

    if (unit === 'inch') {
        const inches = mm * 0.0393701;
        return `${inches.toFixed(2)} in`;
    }

    return `${mm.toFixed(1)} mm`;
}

/**
 * Format atmospheric pressure.
 *
 * @param {number|null} hPa - Pressure in hectopascals.
 * @returns {string}
 */
export function formatPressure(hPa) {
    if (hPa == null) return '--';
    return `${Math.round(hPa)} hPa`;
}

/**
 * Format humidity percentage.
 *
 * @param {number|null} humidity
 * @returns {string}
 */
export function formatHumidity(humidity) {
    if (humidity == null) return '--';
    return `${Math.round(humidity)}%`;
}

/**
 * Format visibility distance.
 *
 * @param {number|null} meters - Visibility in meters.
 * @returns {string}
 */
export function formatVisibility(meters) {
    if (meters == null) return '--';

    if (meters >= 1000) {
        return `${(meters / 1000).toFixed(1)} km`;
    }

    return `${Math.round(meters)} m`;
}
