/**
 * Date and time formatting utilities for MonoWeather.
 */

/**
 * Get abbreviated day of week from a date string.
 *
 * @param {string} dateString - Date string (e.g., "2026-04-26").
 * @returns {string} Abbreviated day name (e.g., "Mon", "Tue").
 */
export function getDayOfWeek(dateString) {
    if (!dateString) return '--';

    const date = new Date(dateString + 'T00:00:00');
    return date.toLocaleDateString('en-US', { weekday: 'short' });
}

/**
 * Get full day name from a date string.
 *
 * @param {string} dateString
 * @returns {string} Full day name (e.g., "Monday", "Tuesday").
 */
export function getDayOfWeekFull(dateString) {
    if (!dateString) return '--';

    const date = new Date(dateString + 'T00:00:00');
    return date.toLocaleDateString('en-US', { weekday: 'long' });
}

/**
 * Format an ISO timestamp to a display hour.
 *
 * @param {string} isoString - ISO 8601 timestamp (e.g., "2026-04-26T14:00").
 * @param {'12h'|'24h'} format - Time format preference.
 * @returns {string} Formatted hour (e.g., "2 PM" or "14:00").
 */
export function formatHour(isoString, format = '24h') {
    if (!isoString) return '--';

    const date = new Date(isoString);

    if (format === '12h') {
        let hours = date.getHours();
        const ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12 || 12;
        return `${hours} ${ampm}`;
    }

    const hours = date.getHours().toString().padStart(2, '0');
    return `${hours}:00`;
}

/**
 * Format a time string (from sunrise/sunset) to display format.
 *
 * @param {string} isoString - ISO 8601 timestamp.
 * @param {'12h'|'24h'} format - Time format preference.
 * @returns {string} Formatted time (e.g., "6:32 AM" or "06:32").
 */
export function formatTime(isoString, format = '24h') {
    if (!isoString) return '--';

    const date = new Date(isoString);

    if (format === '12h') {
        let hours = date.getHours();
        const minutes = date.getMinutes().toString().padStart(2, '0');
        const ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12 || 12;
        return `${hours}:${minutes} ${ampm}`;
    }

    const hours = date.getHours().toString().padStart(2, '0');
    const minutes = date.getMinutes().toString().padStart(2, '0');
    return `${hours}:${minutes}`;
}

/**
 * Check if a given ISO timestamp represents the current hour.
 *
 * @param {string} isoString - ISO 8601 timestamp.
 * @returns {boolean}
 */
export function isCurrentHour(isoString) {
    if (!isoString) return false;

    const date = new Date(isoString);
    const now = new Date();

    return (
        date.getFullYear() === now.getFullYear() &&
        date.getMonth() === now.getMonth() &&
        date.getDate() === now.getDate() &&
        date.getHours() === now.getHours()
    );
}

/**
 * Check if a given date string is today.
 *
 * @param {string} dateString - Date string (e.g., "2026-04-26").
 * @returns {boolean}
 */
export function isToday(dateString) {
    if (!dateString) return false;

    const date = new Date(dateString + 'T00:00:00');
    const now = new Date();

    return (
        date.getFullYear() === now.getFullYear() &&
        date.getMonth() === now.getMonth() &&
        date.getDate() === now.getDate()
    );
}

/**
 * Get a relative time string from an ISO timestamp.
 *
 * @param {string} isoString - ISO 8601 timestamp.
 * @returns {string} Relative time (e.g., "2 min ago", "1 hr ago", "just now").
 */
export function getRelativeTime(isoString) {
    if (!isoString) return '--';

    const date = new Date(isoString);
    const now = new Date();
    const diffMs = now - date;
    const diffSeconds = Math.floor(diffMs / 1000);
    const diffMinutes = Math.floor(diffSeconds / 60);
    const diffHours = Math.floor(diffMinutes / 60);

    if (diffSeconds < 60) return 'just now';
    if (diffMinutes < 60) return `${diffMinutes} min ago`;
    if (diffHours < 24) return `${diffHours} hr ago`;

    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
}

/**
 * Format a date string to a short display format.
 *
 * @param {string} dateString - Date string (e.g., "2026-04-26").
 * @returns {string} Formatted date (e.g., "Apr 26").
 */
export function formatDateShort(dateString) {
    if (!dateString) return '--';

    const date = new Date(dateString + 'T00:00:00');
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
}
