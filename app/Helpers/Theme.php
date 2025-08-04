<?php

namespace App\Helpers;

class Theme
{
    // Available themes
    const THEME_DEFAULT = 'default';
    const THEME_DARK = 'dark';
    const THEME_BLUE = 'blue';
    const THEME_GREEN = 'green';
    const THEME_RED = 'red';

    // Theme colors
    private static $themes = [
        self::THEME_DEFAULT => [
            'primary_color' => '#212529',
            'secondary_color' => '#495057',
            'text_color' => '#FFFFFF',
            'name' => 'Default (Dark Gray)'
        ],
        self::THEME_DARK => [
            'primary_color' => '#1e293b',
            'secondary_color' => '#334155',
            'text_color' => '#FFFFFF',
            'name' => 'Dark'
        ],
        self::THEME_BLUE => [
            'primary_color' => '#0D6EFD',
            'secondary_color' => '#6C757D',
            'text_color' => '#FFFFFF',
            'name' => 'Blue'
        ],
        self::THEME_GREEN => [
            'primary_color' => '#198754',
            'secondary_color' => '#6C757D',
            'text_color' => '#FFFFFF',
            'name' => 'Green'
        ],
        self::THEME_RED => [
            'primary_color' => '#DC3545',
            'secondary_color' => '#6C757D',
            'text_color' => '#FFFFFF',
            'name' => 'Red'
        ]
    ];

    /**
     * Get current theme
     * 
     * @return string
     */
    public static function getCurrentTheme()
    {
        return session('theme', self::THEME_DEFAULT);
    }

    /**
     * Set current theme
     * 
     * @param string $theme
     * @return void
     */
    public static function setTheme($theme)
    {
        if (isset(self::$themes[$theme])) {
            session(['theme' => $theme]);
        }
    }

    /**
     * Get theme color
     * 
     * @param string $colorName
     * @return string
     */
    public static function getColor($colorName)
    {
        $currentTheme = self::getCurrentTheme();
        return self::$themes[$currentTheme][$colorName] ?? self::$themes[self::THEME_DEFAULT][$colorName];
    }

    /**
     * Get primary color
     * 
     * @return string
     */
    public static function getPrimaryColor()
    {
        return self::getColor('primary_color');
    }

    /**
     * Get secondary color
     * 
     * @return string
     */
    public static function getSecondaryColor()
    {
        return self::getColor('secondary_color');
    }

    /**
     * Get text color
     * 
     * @return string
     */
    public static function getTextColor()
    {
        return self::getColor('text_color');
    }

    /**
     * Get all available themes
     * 
     * @return array
     */
    public static function getAvailableThemes()
    {
        $themes = [];
        foreach (self::$themes as $key => $theme) {
            $themes[$key] = $theme['name'];
        }
        return $themes;
    }
}
