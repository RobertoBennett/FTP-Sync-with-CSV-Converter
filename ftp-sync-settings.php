<?php
// Расширенные настройки для плагина
class FTP_Sync_Settings {
    // Добавление настроек конвертера
    public static function add_converter_settings() {
        add_settings_field(
            'convert_enabled',
            __('Enable CSV Conversion'),
            [__CLASS__, 'convert_enabled_render'],
            'ftp_sync',
            'ftp_sync_section'
        );
        
        add_settings_field(
            'convert_format',
            __('Conversion Format'),
            [__CLASS__, 'convert_format_render'],
            'ftp_sync',
            'ftp_sync_section'
        );
        
        add_settings_field(
            'convert_currency',
            __('Currency for Conversion'),
            [__CLASS__, 'convert_currency_render'],
            'ftp_sync',
            'ftp_sync_section'
        );
    }

    public static function convert_enabled_render() {
        $options = get_option('ftp_sync_options');
        echo '<input type="checkbox" name="ftp_sync_options[convert_enabled]" value="1" ' . 
             checked(1, $options['convert_enabled'] ?? 0, false) . ' />';
    }

    public static function convert_format_render() {
        $options = get_option('ftp_sync_options');
        $format = $options['convert_format'] ?? 'yml';
        ?>
        <select name="ftp_sync_options[convert_format]">
            <option value="yml" <?php selected($format, 'yml'); ?>>YML (Yandex Market)</option>
            <option value="xml" <?php selected($format, 'xml'); ?>>XML (Standard)</option>
            <option value="none" <?php selected($format, 'none'); ?>>No Conversion</option>
        </select>
        <?php
    }

    public static function convert_currency_render() {
        $options = get_option('ftp_sync_options');
        $currency = $options['convert_currency'] ?? 'EUR';
        ?>
        <select name="ftp_sync_options[convert_currency]">
            <option value="EUR" <?php selected($currency, 'EUR'); ?>>EUR</option>
            <option value="RUB" <?php selected($currency, 'RUB'); ?>>RUB</option>
            <option value="USD" <?php selected($currency, 'USD'); ?>>USD</option>
        </select>
        <?php
    }
}