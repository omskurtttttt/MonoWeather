/**
 * WMO Weather Code Mapping
 *
 * Maps WMO weather interpretation codes (0-99) to:
 *   - description: Human-readable weather condition text
 *   - iconDay: Lucide icon name for daytime
 *   - iconNight: Lucide icon name for nighttime
 *
 * Reference: https://www.nodc.noaa.gov/archive/arc0021/0002199/1.1/data/0-data/HTML/WMO-CODE/WMO4677.HTM
 */

const WMO_CODES = {
    // Clear
    0: { description: 'Clear Sky', iconDay: 'Sun', iconNight: 'Moon' },
    1: { description: 'Mainly Clear', iconDay: 'Sun', iconNight: 'Moon' },
    2: { description: 'Partly Cloudy', iconDay: 'CloudSun', iconNight: 'CloudMoon' },
    3: { description: 'Overcast', iconDay: 'Cloud', iconNight: 'Cloud' },

    // Fog
    45: { description: 'Fog', iconDay: 'CloudFog', iconNight: 'CloudFog' },
    48: { description: 'Rime Fog', iconDay: 'CloudFog', iconNight: 'CloudFog' },

    // Drizzle
    51: { description: 'Light Drizzle', iconDay: 'CloudDrizzle', iconNight: 'CloudDrizzle' },
    53: { description: 'Moderate Drizzle', iconDay: 'CloudDrizzle', iconNight: 'CloudDrizzle' },
    55: { description: 'Dense Drizzle', iconDay: 'CloudDrizzle', iconNight: 'CloudDrizzle' },

    // Freezing Drizzle
    56: { description: 'Light Freezing Drizzle', iconDay: 'CloudDrizzle', iconNight: 'CloudDrizzle' },
    57: { description: 'Dense Freezing Drizzle', iconDay: 'CloudDrizzle', iconNight: 'CloudDrizzle' },

    // Rain
    61: { description: 'Light Rain', iconDay: 'CloudRain', iconNight: 'CloudRain' },
    63: { description: 'Moderate Rain', iconDay: 'CloudRain', iconNight: 'CloudRain' },
    65: { description: 'Heavy Rain', iconDay: 'CloudRain', iconNight: 'CloudRain' },

    // Freezing Rain
    66: { description: 'Light Freezing Rain', iconDay: 'CloudRain', iconNight: 'CloudRain' },
    67: { description: 'Heavy Freezing Rain', iconDay: 'CloudRain', iconNight: 'CloudRain' },

    // Snow
    71: { description: 'Light Snowfall', iconDay: 'Snowflake', iconNight: 'Snowflake' },
    73: { description: 'Moderate Snowfall', iconDay: 'Snowflake', iconNight: 'Snowflake' },
    75: { description: 'Heavy Snowfall', iconDay: 'Snowflake', iconNight: 'Snowflake' },

    // Snow Grains
    77: { description: 'Snow Grains', iconDay: 'Snowflake', iconNight: 'Snowflake' },

    // Rain Showers
    80: { description: 'Light Rain Showers', iconDay: 'CloudRain', iconNight: 'CloudRain' },
    81: { description: 'Moderate Rain Showers', iconDay: 'CloudRain', iconNight: 'CloudRain' },
    82: { description: 'Violent Rain Showers', iconDay: 'CloudRain', iconNight: 'CloudRain' },

    // Snow Showers
    85: { description: 'Light Snow Showers', iconDay: 'CloudSnow', iconNight: 'CloudSnow' },
    86: { description: 'Heavy Snow Showers', iconDay: 'CloudSnow', iconNight: 'CloudSnow' },

    // Thunderstorm
    95: { description: 'Thunderstorm', iconDay: 'CloudLightning', iconNight: 'CloudLightning' },
    96: { description: 'Thunderstorm with Light Hail', iconDay: 'CloudLightning', iconNight: 'CloudLightning' },
    99: { description: 'Thunderstorm with Heavy Hail', iconDay: 'CloudLightning', iconNight: 'CloudLightning' },
};

/**
 * Default fallback for unknown WMO codes.
 */
const UNKNOWN_WEATHER = {
    description: 'Unknown',
    iconDay: 'Cloud',
    iconNight: 'Cloud',
};

/**
 * Get weather info for a given WMO code.
 *
 * @param {number} code - WMO weather interpretation code (0-99).
 * @param {boolean} isDay - Whether it's daytime (true) or nighttime (false).
 * @returns {{ description: string, icon: string }}
 */
export function getWeatherInfo(code, isDay = true) {
    const entry = WMO_CODES[code] || UNKNOWN_WEATHER;
    return {
        description: entry.description,
        icon: isDay ? entry.iconDay : entry.iconNight,
    };
}

/**
 * Get just the description for a WMO code.
 *
 * @param {number} code - WMO weather interpretation code.
 * @returns {string}
 */
export function getWeatherDescription(code) {
    return (WMO_CODES[code] || UNKNOWN_WEATHER).description;
}

/**
 * Get the icon name for a WMO code.
 *
 * @param {number} code - WMO weather interpretation code.
 * @param {boolean} isDay - Whether it's daytime.
 * @returns {string} Lucide icon component name.
 */
export function getWeatherIcon(code, isDay = true) {
    const entry = WMO_CODES[code] || UNKNOWN_WEATHER;
    return isDay ? entry.iconDay : entry.iconNight;
}

/**
 * Get UV Index severity label.
 *
 * @param {number} uvIndex
 * @returns {string}
 */
export function getUvLabel(uvIndex) {
    if (uvIndex == null) return '--';
    if (uvIndex <= 2) return 'Low';
    if (uvIndex <= 5) return 'Moderate';
    if (uvIndex <= 7) return 'High';
    if (uvIndex <= 10) return 'Very High';
    return 'Extreme';
}

/**
 * Get wind direction as a compass label.
 *
 * @param {number} degrees - Wind direction in degrees (0-360).
 * @returns {string} Compass direction (e.g., "N", "NE", "SW").
 */
export function getWindDirection(degrees) {
    if (degrees == null) return '--';
    const directions = ['N', 'NNE', 'NE', 'ENE', 'E', 'ESE', 'SE', 'SSE', 'S', 'SSW', 'SW', 'WSW', 'W', 'WNW', 'NW', 'NNW'];
    const index = Math.round(degrees / 22.5) % 16;
    return directions[index];
}
