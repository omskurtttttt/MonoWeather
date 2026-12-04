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
 * Get current year/month/day/hour parts in a target timezone (or UTC offset fallback).
 */
function getNowParts(timezone = null, utcOffsetSeconds = null) {
    const now = new Date();

    if (timezone && timezone !== 'auto') {
        try {
            const parts = new Intl.DateTimeFormat('en-US', {
                timeZone: timezone,
                year: 'numeric',
                month: 'numeric',
                day: 'numeric',
                hour: 'numeric',
                hourCycle: 'h23',
            }).formatToParts(now);

            const byType = Object.fromEntries(parts.map((p) => [p.type, Number(p.value)]));
            return {
                year: byType.year,
                month: byType.month,
                day: byType.day,
                hour: byType.hour % 24,
            };
        } catch {
            // Fall through to utcOffsetSeconds or local browser time
        }
    }

    if (typeof utcOffsetSeconds === 'number' && Number.isFinite(utcOffsetSeconds)) {
        const shifted = new Date(now.getTime() + utcOffsetSeconds * 1000);
        return {
            year: shifted.getUTCFullYear(),
            month: shifted.getUTCMonth() + 1,
            day: shifted.getUTCDate(),
            hour: shifted.getUTCHours(),
        };
    }

    return {
        year: now.getFullYear(),
        month: now.getMonth() + 1,
        day: now.getDate(),
        hour: now.getHours(),
    };
}

/**
 * Check if a given ISO timestamp represents the current hour in the target city's timezone.
 *
 * @param {string} isoString - ISO 8601 timestamp (city wall-clock time from Open-Meteo).
 * @param {string|null} timezone - IANA timezone string.
 * @param {number|null} utcOffsetSeconds - Fallback UTC offset in seconds.
 * @returns {boolean}
 */
export function isCurrentHour(isoString, timezone = null, utcOffsetSeconds = null) {
    if (!isoString) return false;

    const current = getNowParts(timezone, utcOffsetSeconds);
    const match = /^(\d{4})-(\d{2})-(\d{2})T(\d{2})/.exec(isoString);

    if (match) {
        return (
            Number(match[1]) === current.year &&
            Number(match[2]) === current.month &&
            Number(match[3]) === current.day &&
            Number(match[4]) === current.hour
        );
    }

    const date = new Date(isoString);
    if (Number.isNaN(date.getTime())) return false;

    return (
        date.getFullYear() === current.year &&
        date.getMonth() + 1 === current.month &&
        date.getDate() === current.day &&
        date.getHours() === current.hour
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
