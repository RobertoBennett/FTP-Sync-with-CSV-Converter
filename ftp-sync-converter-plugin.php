<?php
/*
 * Plugin Name: FTP Sync with CSV Converter
 * Description: Автоматизируйте синхронизацию файлов через FTP/FTPS с мгновенной конвертацией CSV в YML/XML. Импортируйте данные в медиатеку WordPress, настраивайте расписания и фильтруйте файлы.
 * Plugin URI: https://github.com/RobertoBennett/FTP-Sync-with-CSV-Converter
 * Version: 3.0 Release
 * Author: Robert Bennett
 * Text Domain: FTP Sync with CSV Converter
*/

if (!defined('ABSPATH')) {
    exit;
}

class FTP_Sync_Converter_Plugin {

    private $log_file;
    private $upload_dir;
    private $fieldMap = [
        // Основные поля
        'название' => 'NAME',
        'наименование' => 'NAME',
        'товар' => 'NAME',
        'name' => 'NAME',
        'product_name' => 'NAME',
        'title' => 'NAME',
        'цена' => 'PRICE',
        'стоимость' => 'PRICE',
        'прайс' => 'PRICE',
        'price' => 'PRICE',
        'cost' => 'PRICE',
        'ид' => 'ID',
        'идентификатор' => 'ID',
        'код' => 'ID',
        'артикул' => 'ID',
        'id' => 'ID',
        'product_id' => 'ID',
        'sku' => 'ID',
        'article' => 'ID',
        'категория' => 'CATEGORY',
        'category' => 'CATEGORY',
        'category_name' => 'CATEGORY',
        'описание' => 'DESCRIPTION',
        'description' => 'DESCRIPTION',
        'desc' => 'DESCRIPTION',
        'бренд' => 'BRAND',
        'марка' => 'BRAND',
        'производитель' => 'BRAND',
        'brand' => 'BRAND',
        'manufacturer' => 'BRAND',
        'vendor' => 'BRAND',
        'штрихкод' => 'EAN13',
        'ean' => 'EAN13',
        'ean13' => 'EAN13',
        'barcode' => 'EAN13',
        'вес' => 'WEIGHT',
        'weight' => 'WEIGHT',
        'ширина' => 'WIDTH',
        'width' => 'WIDTH',
        'высота' => 'HEIGHT',
        'height' => 'HEIGHT',
        'глубина' => 'DEPTH',
        'длина' => 'DEPTH',
        'depth' => 'DEPTH',
        'length' => 'DEPTH',
        'остаток' => 'STOCK',
        'склад' => 'STOCK',
        'количество' => 'STOCK',
        'stock' => 'STOCK',
        'quantity' => 'STOCK',
        'available' => 'STOCK',
        'состояние' => 'CONDITION',
        'condition' => 'CONDITION',
        'видео' => 'VIDEO',
        'video' => 'VIDEO',
        'url' => 'URL',
        'link' => 'URL',
        'ссылка' => 'URL',
        'номер_детали' => 'PART_NUMBER',
        'part_number' => 'PART_NUMBER',
        'partnumber' => 'PART_NUMBER',
        // Греческие поля
        'active' => 'ACTIVE',
        'ενεργό' => 'ACTIVE',
        'parent_category' => 'PARENT_CATEGORY',
        'γονική κατηγορία' => 'PARENT_CATEGORY',
        'root_category' => 'ROOT_CATEGORY',
        'κύρια κατηγορία' => 'ROOT_CATEGORY',
        'description' => 'DESCRIPTION',
        'περιγραφή' => 'DESCRIPTION',
        'meta_title' => 'META_TITLE',
        'meta_keywords' => 'META_KEYWORDS',
        'meta_description' => 'META_DESCRIPTION',
        'url_rewritten' => 'URL_REWRITTEN',
        'image_url' => 'IMAGE_URL',
        'date_add' => 'DATE_ADD',
        'date_upd' => 'DATE_UPD',
        // Изображения
        'изображение' => 'IMAGE1',
        'картинка' => 'IMAGE1',
        'фото' => 'IMAGE1',
        'image' => 'IMAGE1',
        'picture' => 'IMAGE1',
        'photo' => 'IMAGE1',
        'img' => 'IMAGE1',
        'изображение1' => 'IMAGE1',
        'изображение2' => 'IMAGE2',
        'изображение3' => 'IMAGE3',
        'изображение4' => 'IMAGE4',
        'изображение5' => 'IMAGE5',
        'изображение6' => 'IMAGE6',
        'изображение7' => 'IMAGE7',
        'изображение8' => 'IMAGE8',
        'image1' => 'IMAGE1',
        'image2' => 'IMAGE2',
        'image3' => 'IMAGE3',
        'image4' => 'IMAGE4',
        'image5' => 'IMAGE5',
        'image6' => 'IMAGE6',
        'image7' => 'IMAGE7',
        'image8' => 'IMAGE8',
        'картинка1' => 'IMAGE1',
        'картинка2' => 'IMAGE2',
        'картинка3' => 'IMAGE3',
        'картинка4' => 'IMAGE4',
        'картинка5' => 'IMAGE5',
        'картинка6' => 'IMAGE6',
        'картинка7' => 'IMAGE7',
        'картинка8' => 'IMAGE8',
        'фото1' => 'IMAGE1',
        'фото2' => 'IMAGE2',
        'фото3' => 'IMAGE3',
        'фото4' => 'IMAGE4',
        'фото5' => 'IMAGE5',
        'фото6' => 'IMAGE6',
        'фото7' => 'IMAGE7',
        'фото8' => 'IMAGE8',
        // Множественные изображения
        'изображения' => 'IMAGES',
        'картинки' => 'IMAGES',
        'images' => 'IMAGES',
        'pictures' => 'IMAGES',
        'фотографии' => 'IMAGES',
        'валюта' => 'CURRENCY',
        'наличие' => 'AVAILABLE',
        'подкатегория' => 'SUBCATEGORY',
        'раздел' => 'SECTION',
        'краткое описание' => 'SHORT_DESC',
        'размер' => 'SIZE',
        'состав' => 'COMPOSITION',
        'соcтав' => 'COMPOSITION', // вариант с латинской 'c'
        'цвет' => 'COLOR',

        // Новые поля для групповых товаров и регионов
        'group_id' => 'GROUP_ID',
        'идентификатор группы' => 'GROUP_ID',
        'id группы' => 'GROUP_ID',
        'регион' => 'REGION',
        'регионы' => 'REGION',
        'сток' => 'STOCK_REGION',
        'наличие в регионе' => 'STOCK_REGION'
    ];

    public function __construct() {
        $this->upload_dir = WP_CONTENT_DIR . '/uploads/ftp-import/';
        $this->log_file = $this->upload_dir . 'sync.log';
        
        register_activation_hook(__FILE__, [$this, 'activate']);
        register_deactivation_hook(__FILE__, [$this, 'deactivate']);

        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'settings_init']);
        add_action('ftp_sync_event', [$this, 'sync_with_ftp']);
        add_action('wp_ajax_test_ftp_connection', [$this, 'ajax_test_ftp_connection']);
        add_action('wp_ajax_manual_ftp_sync', [$this, 'ajax_manual_sync']);
        add_filter('cron_schedules', [$this, 'add_cron_intervals']);
        
        $this->ensure_directory_exists();
    }

    private function ensure_directory_exists() {
        if (!file_exists($this->upload_dir)) {
            wp_mkdir_p($this->upload_dir);
        }
    }

    public function activate() {
        $default_options = [
            'ftp_host' => '',
            'ftp_user' => '',
            'ftp_pass' => '',
            'ftp_port' => 21,
            'remote_dir' => '/',
            'sync_interval' => 'hourly',
            'allowed_extensions' => 'jpg,jpeg,png,gif,pdf,doc,docx,zip,csv',
            'max_file_size' => 90485760,
            'passive_mode' => 1,
            'recursive_scan' => 1,
            'use_ftps' => 0,
            'timeout' => 30,
            'specific_filename' => '',
            'filename_contains' => '',
            'overwrite_mode' => 'size_time',
            'convert_enabled' => 0,
            'convert_format' => 'yml',
            'convert_currency' => 'EUR',
            'yml_variant' => 'standard',
            'zip_after_conversion' => 0
        ];

        add_option('ftp_sync_options', $default_options);
        $this->schedule_sync();
    }

    public function deactivate() {
        wp_clear_scheduled_hook('ftp_sync_event');
    }

    public function add_cron_intervals($schedules) {
        $schedules['every_15_minutes'] = [
            'interval' => 900,
            'display' => __('Every 15 Minutes')
        ];
        $schedules['every_30_minutes'] = [
            'interval' => 1800,
            'display' => __('Every 30 Minutes')
        ];
        return $schedules;
    }

    private function schedule_sync() {
        $options = get_option('ftp_sync_options');
        $interval = $options['sync_interval'] ?? 'hourly';

        wp_clear_scheduled_hook('ftp_sync_event');
        if (!wp_next_scheduled('ftp_sync_event')) {
            wp_schedule_event(time(), $interval, 'ftp_sync_event');
        }
    }

    public function add_admin_menu() {
        add_options_page(
            'FTP Sync Settings',
            'FTP Sync',
            'manage_options',
            'ftp-sync',
            [$this, 'options_page']
        );
    }

    public function settings_init() {
        register_setting('ftp_sync', 'ftp_sync_options', [$this, 'sanitize_options']);

        add_settings_section(
            'ftp_sync_section',
            __('FTP Connection Settings'),
            null,
            'ftp_sync'
        );

        // FTP Fields
        $this->add_settings_field('ftp_host', 'FTP Host', 'ftp_host_render');
        $this->add_settings_field('ftp_user', 'FTP Username', 'ftp_user_render');
        $this->add_settings_field('ftp_pass', 'FTP Password', 'ftp_pass_render');
        $this->add_settings_field('ftp_port', 'FTP Port', 'ftp_port_render');
        $this->add_settings_field('use_ftps', 'Use FTPS (TLS)', 'use_ftps_render');
        $this->add_settings_field('timeout', 'Connection Timeout (sec)', 'timeout_render');
        $this->add_settings_field('remote_dir', 'Remote Directory', 'remote_dir_render');
        $this->add_settings_field('sync_interval', 'Sync Interval', 'sync_interval_render');
        $this->add_settings_field('allowed_extensions', 'Allowed File Extensions', 'allowed_extensions_render');
        $this->add_settings_field('max_file_size', 'Max File Size (bytes)', 'max_file_size_render');
        $this->add_settings_field('passive_mode', 'Use Passive Mode', 'passive_mode_render');
        $this->add_settings_field('recursive_scan', 'Recursive Directory Scan', 'recursive_scan_render');
        $this->add_settings_field('specific_filename', 'Specific Filename', 'specific_filename_render');
        $this->add_settings_field('filename_contains', 'Filename Contains', 'filename_contains_render');
        $this->add_settings_field('overwrite_mode', 'File Overwrite Mode', 'overwrite_mode_render');
        
        // Converter Fields
        $this->add_settings_field('convert_enabled', 'Enable CSV Conversion', 'convert_enabled_render');
        $this->add_settings_field('convert_format', 'Conversion Format', 'convert_format_render');
        $this->add_settings_field('convert_currency', 'Currency for Conversion', 'convert_currency_render');
        $this->add_settings_field('yml_variant', 'YML Format Variant', 'yml_variant_render');
        $this->add_settings_field('zip_after_conversion', 'Create ZIP Archive', 'zip_after_conversion_render');
    }

    public function zip_after_conversion_render() {
        $options = get_option('ftp_sync_options');
        echo '<input type="checkbox" name="ftp_sync_options[zip_after_conversion]" value="1" ' . checked(1, $options['zip_after_conversion'] ?? 0, false) . ' />';
        echo '<label> Create ZIP archive with converted files</label>';
    }

    private function add_settings_field($name, $title, $callback) {
        add_settings_field(
            $name,
            __($title),
            [$this, $callback],
            'ftp_sync',
            'ftp_sync_section'
        );
    }

    public function sanitize_options($input) {
        $sanitized = [];
        
        // FTP settings
        $sanitized['ftp_host'] = sanitize_text_field($input['ftp_host'] ?? '');
        $sanitized['ftp_user'] = sanitize_text_field($input['ftp_user'] ?? '');
        $sanitized['ftp_pass'] = sanitize_text_field($input['ftp_pass'] ?? '');
        $sanitized['ftp_port'] = max(1, min(65535, intval($input['ftp_port'] ?? 21)));
        $sanitized['remote_dir'] = sanitize_text_field($input['remote_dir'] ?? '/');
        $sanitized['sync_interval'] = sanitize_text_field($input['sync_interval'] ?? 'hourly');
        $sanitized['allowed_extensions'] = sanitize_text_field($input['allowed_extensions'] ?? '');
        $sanitized['max_file_size'] = max(1, intval($input['max_file_size'] ?? 10485760));
        $sanitized['passive_mode'] = !empty($input['passive_mode']) ? 1 : 0;
        $sanitized['recursive_scan'] = !empty($input['recursive_scan']) ? 1 : 0;
        $sanitized['use_ftps'] = !empty($input['use_ftps']) ? 1 : 0;
        $sanitized['timeout'] = max(5, intval($input['timeout'] ?? 30));
        $sanitized['specific_filename'] = sanitize_text_field($input['specific_filename'] ?? '');
        $sanitized['filename_contains'] = sanitize_text_field($input['filename_contains'] ?? '');
        $sanitized['overwrite_mode'] = sanitize_text_field($input['overwrite_mode'] ?? 'size_time');
        $sanitized['zip_after_conversion'] = !empty($input['zip_after_conversion']) ? 1 : 0;
        
        // Converter settings
        $sanitized['convert_enabled'] = !empty($input['convert_enabled']) ? 1 : 0;
        $sanitized['convert_format'] = in_array($input['convert_format'] ?? '', ['yml', 'xml', 'none']) 
            ? $input['convert_format'] 
            : 'yml';
        $sanitized['convert_currency'] = sanitize_text_field($input['convert_currency'] ?? 'EUR');
        $sanitized['yml_variant'] = in_array($input['yml_variant'] ?? '', ['standard', 'clean'])
            ? $input['yml_variant'] 
            : 'standard';
        
        return $sanitized;
    }

    // Render methods for all settings fields
    public function ftp_host_render() {
        $this->render_text_field('ftp_host');
    }

    public function ftp_user_render() {
        $this->render_text_field('ftp_user');
    }

    public function ftp_pass_render() {
        $options = get_option('ftp_sync_options');
        echo '<input type="password" name="ftp_sync_options[ftp_pass]" value="' . esc_attr($options['ftp_pass']) . '" class="regular-text" />';
    }

    public function ftp_port_render() {
        $options = get_option('ftp_sync_options');
        echo '<input type="number" name="ftp_sync_options[ftp_port]" value="' . esc_attr($options['ftp_port'] ?? 21) . '" min="1" max="65535" />';
    }

    public function use_ftps_render() {
        $options = get_option('ftp_sync_options');
        echo '<input type="checkbox" name="ftp_sync_options[use_ftps]" value="1" ' . checked(1, $options['use_ftps'] ?? 0, false) . ' />';
        echo '<label> Use FTPS (TLS). NOT SFTP.</label>';
    }

    public function timeout_render() {
        $options = get_option('ftp_sync_options');
        echo '<input type="number" name="ftp_sync_options[timeout]" value="' . esc_attr($options['timeout'] ?? 30) . '" min="5" max="120" />';
        echo '<p class="description">Connection and command timeout in seconds</p>';
    }

    public function remote_dir_render() {
        $this->render_text_field('remote_dir');
        echo '<p class="description">Remote directory path (example: /public_html/files or files)</p>';
    }

    public function sync_interval_render() {
        $options = get_option('ftp_sync_options');
        $intervals = [
            'every_15_minutes' => 'Every 15 minutes',
            'every_30_minutes' => 'Every 30 minutes',
            'hourly' => 'Hourly',
            'twicedaily' => 'Twice daily',
            'daily' => 'Daily'
        ];

        echo '<select name="ftp_sync_options[sync_interval]">';
        foreach ($intervals as $value => $label) {
            $selected = selected($options['sync_interval'] ?? 'hourly', $value, false);
            echo "<option value='$value' $selected>$label</option>";
        }
        echo '</select>';
    }

    public function allowed_extensions_render() {
        $this->render_text_field('allowed_extensions');
        echo '<p class="description">Allowed file extensions separated by comma (example: jpg,png,pdf)</p>';
    }

    public function max_file_size_render() {
        $options = get_option('ftp_sync_options');
        echo '<input type="number" name="ftp_sync_options[max_file_size]" value="' . esc_attr($options['max_file_size'] ?? 10485760) . '" min="1" />';
        echo '<p class="description">Max file size in bytes (10485760 = 10MB)</p>';
    }

    public function passive_mode_render() {
        $options = get_option('ftp_sync_options');
        echo '<input type="checkbox" name="ftp_sync_options[passive_mode]" value="1" ' . checked(1, $options['passive_mode'] ?? 1, false) . ' />';
        echo '<label> Use FTP passive mode</label>';
    }

    public function recursive_scan_render() {
        $options = get_option('ftp_sync_options');
        echo '<input type="checkbox" name="ftp_sync_options[recursive_scan]" value="1" ' . checked(1, $options['recursive_scan'] ?? 1, false) . ' />';
        echo '<label> Recursively scan subdirectories</label>';
    }

    public function specific_filename_render() {
        $this->render_text_field('specific_filename');
        echo '<p class="description">Specific file to sync (example: document.pdf). If set, only this file will be synced.</p>';
    }

    public function filename_contains_render() {
        $this->render_text_field('filename_contains');
        echo '<p class="description">Sync files containing this text in filename (example: report). Works with extensions.</p>';
    }

    public function overwrite_mode_render() {
        $options = get_option('ftp_sync_options');
        $modes = [
            'always' => 'Always overwrite',
            'never' => 'Never overwrite (skip existing)',
            'size_time' => 'By size and time (current mode)',
            'time_only' => 'By modification time only'
        ];

        echo '<select name="ftp_sync_options[overwrite_mode]">';
        foreach ($modes as $value => $label) {
            $selected = selected($options['overwrite_mode'] ?? 'size_time', $value, false);
            echo "<option value='$value' $selected>$label</option>";
        }
        echo '</select>';
        echo '<p class="description">How to handle existing local files</p>';
    }

    private function render_text_field($name) {
        $options = get_option('ftp_sync_options');
        echo '<input type="text" name="ftp_sync_options[' . $name . ']" value="' . esc_attr($options[$name] ?? '') . '" class="regular-text" />';
    }

    public function convert_enabled_render() {
        $options = get_option('ftp_sync_options');
        echo '<input type="checkbox" name="ftp_sync_options[convert_enabled]" value="1" ' . checked(1, $options['convert_enabled'] ?? 0, false) . ' />';
        echo '<label> Automatically convert CSV files after download</label>';
    }

    public function convert_format_render() {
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

    public function convert_currency_render() {
        $options = get_option('ftp_sync_options');
        $currency = $options['convert_currency'] ?? 'EUR';
        ?>
        <select name="ftp_sync_options[convert_currency]">
            <option value="EUR" <?php selected($currency, 'EUR'); ?>>EUR</option>
            <option value="RUB" <?php selected($currency, 'RUB'); ?>>RUB</option>
            <option value="USD" <?php selected($currency, 'USD'); ?>>USD</option>
            <option value="UAH" <?php selected($currency, 'UAH'); ?>>UAH</option>
            <option value="BYN" <?php selected($currency, 'BYN'); ?>>BYN</option>
            <option value="KZT" <?php selected($currency, 'KZT'); ?>>KZT</option>
        </select>
        <?php
    }

    public function yml_variant_render() {
        $options = get_option('ftp_sync_options');
        $variant = $options['yml_variant'] ?? 'standard';
        ?>
        <select name="ftp_sync_options[yml_variant]">
            <option value="standard" <?php selected($variant, 'standard'); ?>>Standard YML (with barcode, param fields)</option>
            <option value="clean" <?php selected($variant, 'clean'); ?>>Clean YML (simplified structure, numeric IDs)</option>
        </select>
        <p class="description">Choose YML format variant: Standard keeps original structure, Clean uses simplified format with numeric IDs and reorganized fields</p>
        <?php
    }

    public function options_page() {
        ?>
        <div class="wrap">
            <h1>FTP Sync with CSV Converter</h1>
            <?php if (isset($_GET['settings-updated'])): ?>
                <div class="notice notice-success is-dismissible">
                    <p>Settings saved!</p>
                </div>
                <?php $this->schedule_sync(); ?>
            <?php endif; ?>
            
            <form action="options.php" method="post">
                <?php
                settings_fields('ftp_sync');
                do_settings_sections('ftp_sync');
                submit_button();
                ?>
            </form>
            
            <h2>Connection Test</h2>
            <p>
                <button type="button" class="button" onclick="testFTPConnection()">Test FTP Connection</button>
                <span id="test-result"></span>
            </p>
            
            <h2>Manual Sync</h2>
            <p>
                <button type="button" class="button" onclick="manualSync()">Run Sync Now</button>
                <span id="sync-result"></span>
            </p>
            
            <h2>Download Links</h2>
            <?php
            $last_files = get_option('ftp_sync_last_files', []);
            if (!empty($last_files)) : 
                $time = isset($last_files['time']) ? date('Y-m-d H:i:s', $last_files['time']) : 'N/A';
            ?>
                <p><strong>Last conversion:</strong> <?php echo esc_html($time); ?></p>
                <ul>
                    <?php if (!empty($last_files['csv']) && file_exists($last_files['csv'])) : ?>
                        <li>
                            <strong>Original CSV:</strong> 
                            <a href="<?php echo esc_url(content_url('/uploads/ftp-import/' . basename($last_files['csv']))); ?>" download>
                                <?php echo esc_html(basename($last_files['csv'])); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if (!empty($last_files['converted']) && file_exists($last_files['converted'])) : ?>
                        <li>
                            <strong>Converted File:</strong> 
                            <a href="<?php echo esc_url(content_url('/uploads/ftp-import/' . basename($last_files['converted']))); ?>" download>
                                <?php echo esc_html(basename($last_files['converted'])); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if (!empty($last_files['zip']) && file_exists($last_files['zip'])) : ?>
                        <li>
                            <strong>ZIP Archive:</strong> 
                            <a href="<?php echo esc_url(content_url('/uploads/ftp-import/' . basename($last_files['zip']))); ?>" download>
                                <?php echo esc_html(basename($last_files['zip'])); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            <?php else : ?>
                <p>No conversion files available yet.</p>
            <?php endif; ?>
            
            <h2>Sync Logs</h2>
            <textarea readonly style="width:100%;height:200px;" id="sync-logs"><?php echo esc_textarea($this->get_recent_logs()); ?></textarea>
        </div>
        
        <script>
        function testFTPConnection() {
            document.getElementById('test-result').innerHTML = 'Testing...';
            jQuery.post(ajaxurl, {
                action: 'test_ftp_connection',
                nonce: '<?php echo wp_create_nonce('ftp_sync_nonce'); ?>'
            }, function(response) {
                if (response && response.success) {
                    document.getElementById('test-result').innerHTML =
                        '<span style="color:green;">✓ ' + (response.data && response.data.message ? response.data.message : 'OK') + '</span>';
                } else {
                    var msg = (response && response.data && response.data.message) ? response.data.message : 'Unknown error';
                    document.getElementById('test-result').innerHTML =
                        '<span style="color:red;">✗ Error: ' + msg + '</span>';
                }
            }).fail(function() {
                document.getElementById('test-result').innerHTML =
                    '<span style="color:red;">✗ Network error</span>';
            });
        }

        function manualSync() {
            document.getElementById('sync-result').innerHTML = 'Syncing...';
            jQuery.post(ajaxurl, {
                action: 'manual_ftp_sync',
                nonce: '<?php echo wp_create_nonce('ftp_sync_nonce'); ?>'
            }, function(response) {
                if (response && response.success) {
                    document.getElementById('sync-result').innerHTML =
                        '<span style="color:green;">✓ Sync completed</span>';
                    
                    // Обновляем список файлов после синхронизации
                    if (response.data && response.data.files) {
                        var filesHtml = '<p><strong>Last conversion:</strong> ' + (response.data.time || 'N/A') + '</p><ul>';
                        
                        if (response.data.files.csv) {
                            filesHtml += '<li><strong>Original CSV:</strong> <a href="' + response.data.files.csv.url + '" download>' + response.data.files.csv.name + '</a></li>';
                        }
                        
                        if (response.data.files.converted) {
                            filesHtml += '<li><strong>Converted File:</strong> <a href="' + response.data.files.converted.url + '" download>' + response.data.files.converted.name + '</a></li>';
                        }
                        
                        if (response.data.files.zip) {
                            filesHtml += '<li><strong>ZIP Archive:</strong> <a href="' + response.data.files.zip.url + '" download>' + response.data.files.zip.name + '</a></li>';
                        }
                        
                        filesHtml += '</ul>';
                        jQuery('#download-links').html(filesHtml);
                    }
                } else {
                    var msg = (response && response.data && response.data.message) ? response.data.message : 'Sync error';
                    document.getElementById('sync-result').innerHTML =
                        '<span style="color:red;">✗ ' + msg + '</span>';
                }
                if (response && response.data && response.data.logs) {
                    jQuery('#sync-logs').val(response.data.logs);
                }
            }).fail(function() {
                document.getElementById('sync-result').innerHTML =
                    '<span style="color:red;">✗ Network error</span>';
            });
        }
        </script>
        <?php
    }

    public function ajax_test_ftp_connection() {
        check_ajax_referer('ftp_sync_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Insufficient permissions']);
        }

        $options = get_option('ftp_sync_options');
        if (empty($options['ftp_host']) || empty($options['ftp_user'])) {
            wp_send_json_error(['message' => 'FTP settings not configured']);
        }

        list($conn, $err) = $this->ftp_connect_login($options);
        if (!$conn) {
            $this->log_message("FTP connection test failed: $err");
            wp_send_json_error(['message' => 'Connection failed: ' . $err]);
        }

        // Enable passive mode if set
        if (!empty($options['passive_mode'])) {
            @ftp_pasv($conn, true);
        }

        // Resolve and normalize remote directory
        $resolved = $this->resolve_remote_dir($conn, $options['remote_dir']);
        if (!$resolved['ok']) {
            @ftp_close($conn);
            $this->log_message("FTP directory error: {$resolved['error']}");
            wp_send_json_error(['message' => $resolved['error']]);
        }

        // Check if we can change to the directory
        if (!@ftp_chdir($conn, $resolved['path'])) {
            @ftp_close($conn);
            $this->log_message("FTP chdir failed: {$resolved['path']}");
            wp_send_json_error(['message' => 'Directory not found or inaccessible: ' . $resolved['path']]);
        }

        // Try to get a list
        $list = $this->safe_nlist($conn, '.');
        @ftp_close($conn);

        if ($list === false) {
            $this->log_message("FTP list error: failed to list files");
            wp_send_json_error(['message' => 'Failed to list files, check permissions and passive mode']);
        }

        $this->log_message("FTP test successful: found " . count($list) . " items");
        wp_send_json_success(['message' => 'Connection successful! Found items: ' . count($list)]);
    }

    public function ajax_manual_sync() {
        check_ajax_referer('ftp_sync_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Insufficient permissions', 'logs' => $this->get_recent_logs()]);
        }

        $result = $this->sync_with_ftp();
        $logs = $this->get_recent_logs();
        
        // Prepare files data for response
        $last_files = get_option('ftp_sync_last_files', []);
        $files_data = [];
        $time = isset($last_files['time']) ? date('Y-m-d H:i:s', $last_files['time']) : 'N/A';
        
        if (!empty($last_files['csv'])) {
            $files_data['csv'] = [
                'name' => basename($last_files['csv']),
                'url' => content_url('/uploads/ftp-import/' . basename($last_files['csv']))
            ];
        }
        
        if (!empty($last_files['converted'])) {
            $files_data['converted'] = [
                'name' => basename($last_files['converted']),
                'url' => content_url('/uploads/ftp-import/' . basename($last_files['converted']))
            ];
        }
        
        if (!empty($last_files['zip'])) {
            $files_data['zip'] = [
                'name' => basename($last_files['zip']),
                'url' => content_url('/uploads/ftp-import/' . basename($last_files['zip']))
            ];
        }

        if ($result) {
            wp_send_json_success([
                'message' => 'Sync completed',
                'logs' => $logs,
                'time' => $time,
                'files' => $files_data
            ]);
        } else {
            wp_send_json_error([
                'message' => 'Sync error',
                'logs' => $logs,
                'time' => $time,
                'files' => $files_data
            ]);
        }
    }

    public function sync_with_ftp() {
        @set_time_limit(0);
        @ignore_user_abort(true);

        $options = get_option('ftp_sync_options');

        if (empty($options['ftp_host']) || empty($options['ftp_user'])) {
            $this->log_message('Error: FTP settings not configured');
            return false;
        }

        $local_dir = $this->upload_dir;
        if (!file_exists($local_dir)) {
            wp_mkdir_p($local_dir);
        }

        $this->log_message('--- Starting sync ---');
        $this->log_message('FTP host: ' . $options['ftp_host'] . ':' . $options['ftp_port']);
        $this->log_message('Remote directory (setting): ' . $options['remote_dir']);

        list($conn, $conn_err) = $this->ftp_connect_login($options);
        if (!$conn) {
            $this->log_message('Connection error: ' . $conn_err);
            return false;
        }

        if (!empty($options['passive_mode'])) {
            @ftp_pasv($conn, true);
            $this->log_message('Passive mode: enabled');
        } else {
            $this->log_message('Passive mode: disabled');
        }

        $resolved = $this->resolve_remote_dir($conn, $options['remote_dir']);
        if (!$resolved['ok']) {
            $this->log_message('Path error: ' . $resolved['error']);
            @ftp_close($conn);
            return false;
        }

        $remote_path = $resolved['path'];
        $this->log_message("Absolute remote path: $remote_path");

        // Change to directory
        if (!@ftp_chdir($conn, $remote_path)) {
            $this->log_message('Failed to change directory: ' . $remote_path);
            @ftp_close($conn);
            return false;
        }

        // Get list of files
        $files = $this->get_ftp_files($conn, $remote_path, !empty($options['recursive_scan']), $options);
        $this->log_message('Found items to check: ' . count($files));

        if (empty($files)) {
            $this->log_message('No files to process');
            @ftp_close($conn);
            $this->log_message('--- Sync completed (0 files) ---');
            return true;
        }

        $processed = 0;
        $allowed_extensions = array_filter(array_map('trim', explode(',', strtolower($options['allowed_extensions']))));

        foreach ($files as $remote_file) {
            $filename = basename($remote_file);
            $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            // Filter by specific filename
            if (!empty($options['specific_filename'])) {
                if ($filename !== $options['specific_filename']) {
                    continue;
                }
            }

            // Filter by filename contains
            if (!empty($options['filename_contains'])) {
                if (strpos($filename, $options['filename_contains']) === false) {
                    continue;
                }
            }

            if (!empty($allowed_extensions) && !in_array($extension, $allowed_extensions, true)) {
                $this->log_message("Skipped $filename: invalid extension");
                continue;
            }

            $remote_size = @ftp_size($conn, $remote_file);
            if ($remote_size === -1) {
                $this->log_message("Skipped $filename: not a regular file");
                continue;
            }

            if ($remote_size > $options['max_file_size']) {
                $this->log_message("Skipped $filename: exceeds max size (" . size_format($remote_size, 2) . ")");
                continue;
            }

            $local_path = trailingslashit($local_dir) . $filename;

            $need_download = true;
            $overwrite_mode = $options['overwrite_mode'] ?? 'size_time';

            if (file_exists($local_path)) {
                switch ($overwrite_mode) {
                    case 'always':
                        $need_download = true;
                        $this->log_message("Overwriting (always mode): $filename");
                        break;
                        
                    case 'never':
                        $need_download = false;
                        $this->log_message("Skipped (never overwrite): $filename");
                        break;
                        
                    case 'time_only':
                        $remote_time = @ftp_mdtm($conn, $remote_file);
                        $local_time = @filemtime($local_path);
                        
                        if ($remote_time !== -1 && $local_time !== false && $remote_time > $local_time) {
                            $need_download = true;
                            $this->log_message("Overwriting (newer file): $filename");
                        } else {
                            $need_download = false;
                            $this->log_message("Skipped (not newer): $filename");
                        }
                        break;
                        
                    case 'size_time':
                    default:
                        $local_size = filesize($local_path);
                        $remote_time = @ftp_mdtm($conn, $remote_file);
                        $local_time = @filemtime($local_path);

                        if ($remote_size != $local_size || ($remote_time !== -1 && $local_time !== false && $remote_time > $local_time)) {
                            $need_download = true;
                            $this->log_message("Overwriting (size/time): $filename");
                        } else {
                            $need_download = false;
                            $this->log_message("Skipped (up to date): $filename");
                        }
                        break;
                }
            }

            if ($need_download) {
                if (@ftp_get($conn, $local_path, $remote_file, FTP_BINARY)) {
                    $this->log_message("Downloaded: $filename (" . size_format($remote_size, 2) . ")");
                    
                    // If CSV conversion is enabled, process the file
                    if ($extension === 'csv' && !empty($options['convert_enabled']) && $options['convert_format'] !== 'none') {
                        $this->process_conversion($local_path, $options);
                        $processed++;
                    } else {
                        // Import to media library
                        $attachment_id = $this->import_to_media_library($local_path, $filename);
                        if (is_wp_error($attachment_id)) {
                            $this->log_message("Error importing $filename: " . $attachment_id->get_error_message());
                        } else {
                            $this->log_message("Added to media library: ID $attachment_id");
                            $processed++;
                        }
                    }
                } else {
                    $this->log_message("Download error: $filename");
                }
            } else {
                $this->log_message("Skipped (up to date): $filename");
            }
        }

        @ftp_close($conn);
        $this->log_message("--- Sync completed. Processed files: $processed ---");

        return true;
    }

    private function process_conversion($csv_file, $options) {
        $this->log_message("Starting CSV conversion: " . basename($csv_file));
        
        try {
            $converted_file = $this->convert_csv(
                $csv_file,
                $options['convert_format'],
                $options['convert_currency'],
                $options['yml_variant'] ?? 'standard'
            );
            
            if ($converted_file && file_exists($converted_file)) {
                $this->log_message("File converted: " . basename($converted_file));
                
                // Сохраняем информацию о файлах
                $file_info = [
                    'csv' => $csv_file,
                    'converted' => $converted_file,
                    'time' => time()
                ];
                
                // Если включена опция создания ZIP
                if (!empty($options['zip_after_conversion'])) {
                    // Создаем ZIP архив
                    $zip_file = $this->create_zip_archive($csv_file, $converted_file);
                    
                    if ($zip_file) {
                        $file_info['zip'] = $zip_file;
                        $attachment_id = $this->import_to_media_library($zip_file, basename($zip_file));
                        
                        if (is_wp_error($attachment_id)) {
                            $this->log_message("Error importing ZIP file: " . $attachment_id->get_error_message());
                        } else {
                            $this->log_message("ZIP archive added to media library: ID $attachment_id");
                            
                            // Удаляем временные файлы
                            @unlink($csv_file);
                            @unlink($converted_file);
                        }
                        // Сохраняем информацию о файлах
                        update_option('ftp_sync_last_files', $file_info);
                        return $zip_file;
                    }
                } else {
                    // Импорт без ZIP
                    $attachment_id = $this->import_to_media_library($converted_file, basename($converted_file));
                    if (is_wp_error($attachment_id)) {
                        $this->log_message("Error importing converted file: " . $attachment_id->get_error_message());
                    } else {
                        $this->log_message("Converted file added to media library: ID $attachment_id");
                    }
                    // Сохраняем информацию о файлах
                    update_option('ftp_sync_last_files', $file_info);
                }
            } else {
                $this->log_message("Conversion failed for: " . basename($csv_file));
            }
            
            return $converted_file;
        } catch (Exception $e) {
            $this->log_message("Conversion error: " . $e->getMessage());
            return false;
        }
    }
    
    private function create_zip_archive($csv_file, $converted_file) {
        if (!class_exists('ZipArchive')) {
            $this->log_message("ZIP creation failed: ZipArchive class not available");
            return false;
        }
        
        $zip_file = preg_replace('/\.csv$/i', '.zip', $csv_file);
        $zip = new ZipArchive();
        
        if ($zip->open($zip_file, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            $this->log_message("Failed to create ZIP archive: $zip_file");
            return false;
        }
        
        // Добавляем файлы в архив
        $zip->addFile($csv_file, basename($csv_file));
        $zip->addFile($converted_file, basename($converted_file));
        
        // Закрываем архив
        if (!$zip->close()) {
            $this->log_message("Failed to save ZIP archive: $zip_file");
            return false;
        }
        
        $this->log_message("Created ZIP archive: " . basename($zip_file) . 
                          " (size: " . size_format(filesize($zip_file), 2) . ")");
        
        return $zip_file;
    }
    
    private function convert_csv($csv_file, $format, $currency, $yml_variant = 'standard') {
        if (!file_exists($csv_file)) {
            throw new Exception("CSV file not found");
        }
        
        // Parse CSV
        $data = $this->parse_csv_file($csv_file);
        
        if (empty($data)) {
            throw new Exception("No valid data found in CSV");
        }
        
        // Разделяем данные на категории и товары
        $categories = [];
        $offers = [];
        
        foreach ($data as $item) {
            if ($this->isCategoryItem($item)) {
                $categories[] = $item;
            } else {
                $offers[] = $item;
            }
        }
        
        if ($format === 'yml') {
            $content = $this->generate_yml($categories, $offers, $currency, $yml_variant);
            $ext = 'yml';
        } else {
            $content = $this->generate_xml($categories, $offers, $currency);
            $ext = 'xml';
        }
        
        // Добавляем суффикс к имени файла в зависимости от варианта
        $suffix = ($format === 'yml' && $yml_variant === 'clean') ? '_clean' : '';
        $output_file = preg_replace('/\.csv$/i', $suffix . '.' . $ext, $csv_file);
        
        file_put_contents($output_file, $content);
        
        return $output_file;
    }
    
    // Определяет, является ли элемент категорией
    private function isCategoryItem($item) {
        $categoryKeys = ['ROOT_CATEGORY', 'PARENT_CATEGORY', 'META_TITLE', 
                        'META_KEYWORDS', 'META_DESCRIPTION', 'URL_REWRITTEN'];
        foreach ($categoryKeys as $key) {
            if (array_key_exists($key, $item)) {
                return true;
            }
        }
        return false;
    }
    
    private function parse_csv_file($file) {
        if (!file_exists($file)) {
            throw new Exception("CSV file not found");
        }

        // Принудительно используем разделитель ';' для греческих файлов
        $delimiter = ';';
        $encoding = $this->detectEncoding($file);
        
        $data = [];
        $handle = fopen($file, 'r');
        if ($handle === false) {
            throw new Exception("Cannot open CSV file");
        }

        // Read headers and remove BOM if present
        $headers = fgetcsv($handle, 0, $delimiter);
        if ($headers === null || $headers === false) {
            fclose($handle);
            throw new Exception("Empty CSV or invalid delimiter");
        }
        
        // Remove BOM and convert encoding
        $headers = array_map(function($header) use ($encoding) {
            $header = preg_replace('/^\xEF\xBB\xBF/', '', $header);
            return $this->convertToUtf8(trim($header), $encoding);
        }, $headers);

        // Normalize headers
        $normalizedHeaders = [];
        $headerMapping = [];
        foreach ($headers as $header) {
            $lowerHeader = mb_strtolower(trim($header), 'UTF-8');
            $normalizedHeader = $this->fieldMap[$lowerHeader] ?? strtoupper($header);
            $normalizedHeaders[] = $normalizedHeader;
            $headerMapping[$header] = $normalizedHeader;
        }
        
        // Read the rest of the data
        $rowCount = 0;
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rowCount++;
            
            // Skip empty rows
            if (count($row) === 1 && trim($row[0]) === '') continue;
            if (empty(array_filter($row))) continue;
            
            $item = [];
            foreach ($headers as $index => $originalHeader) {
                $value = $row[$index] ?? '';
                $value = $this->convertToUtf8($value, $encoding);
                $normalizedHeader = $headerMapping[$originalHeader];
                
                $item[$normalizedHeader] = $value;
            }
            $data[] = $item;
        }
        
        fclose($handle);
        
        if ($rowCount === 0) {
            throw new Exception("CSV file contains no data");
        }
        
        return $data;
    }
    
    private function detectDelimiter($file) {
        $delimiters = [';', ',', "\t", '|'];
        $results = [];
        $checkLines = 5;
        
        $handle = fopen($file, 'r');
        if (!$handle) return ';';
        
        for ($i = 0; $i < $checkLines; $i++) {
            $line = fgets($handle);
            if (!$line) break;
            
            foreach ($delimiters as $delimiter) {
                $count = substr_count($line, $delimiter);
                if (!isset($results[$delimiter])) {
                    $results[$delimiter] = 0;
                }
                $results[$delimiter] += $count;
            }
        }
        fclose($handle);
        
        return array_search(max($results), $results) ?: ';';
    }
    
    private function detectEncoding($file) {
        $content = file_get_contents($file, false, null, 0, 1024);
        $encodings = ['UTF-8', 'Windows-1251', 'CP1251', 'ISO-8859-1', 'ISO-8859-7'];
        
        foreach ($encodings as $encoding) {
            if (mb_check_encoding($content, $encoding)) {
                return $encoding;
            }
        }
        return 'UTF-8';
    }
    
    private function convertToUtf8($text, $fromEncoding) {
        if ($fromEncoding !== 'UTF-8') {
            return mb_convert_encoding($text, 'UTF-8', $fromEncoding);
        }
        return $text;
    }
    
    private function generate_yml($categories, $offers, $currency = 'EUR', $variant = 'standard') {
        if ($variant === 'clean') {
            return $this->generate_yml_clean($categories, $offers, $currency);
        } else {
            // Для стандартного варианта используем обновленную функцию
            return $this->generate_yml_standard($categories, $offers, $currency);
        }
    }

    private function generate_yml_standard($categories, $offers, $currency = 'EUR') {
        $yml = "<?xml version=\"1.0\" encoding=\"utf-8\"?>\n";
        $yml .= "<yml_catalog date=\"" . date('Y-m-d\TH:i:s') . "\">\n";
        $yml .= "  <shop>\n";
        $yml .= "    <name>Прайс</name>\n";
        $yml .= "    <company>Импортированный прайс</company>\n";
        $yml .= "    <url>https://example.com</url>\n";
        
        // Валюты
        $yml .= "    <currencies>\n";
        $yml .= "      <currency id=\"$currency\" rate=\"1\"/>\n";
        $yml .= "    </currencies>\n";
        
        // Категории
        $allCategories = [];
        if (!empty($categories)) {
            $yml .= "    <categories>\n";
            foreach ($categories as $cat) {
                $id = $cat['ID'] ?? '0';
                $name = htmlspecialchars($cat['NAME'] ?? '');
                $parent = $cat['PARENT_CATEGORY'] ?? '0';
                
                $yml .= "      <category id=\"$id\"";
                if (!empty($parent) && $parent != '0') {
                    $yml .= " parentId=\"$parent\"";
                }
                $yml .= ">$name</category>\n";
                $allCategories[$id] = true;
            }
            $yml .= "    </categories>\n";
        }
        
        // Собираем категории из товаров
        $additionalCategories = [];
        foreach ($offers as $offer) {
            if (!empty($offer['CATEGORY'])) {
                $cats = explode(',', $offer['CATEGORY']);
                foreach ($cats as $cat) {
                    $cat = trim($cat);
                    if ($cat && !isset($allCategories[$cat]) && !isset($additionalCategories[$cat])) {
                        $additionalCategories[$cat] = true;
                    }
                }
            }
        }
        
        if (!empty($additionalCategories)) {
            $yml .= "    <categories>\n";
            foreach (array_keys($additionalCategories) as $catId) {
                $yml .= "      <category id=\"$catId\">$catId</category>\n";
            }
            $yml .= "    </categories>\n";
        }
        
        // Товары
        if (!empty($offers)) {
            $yml .= "    <offers>\n";
            foreach ($offers as $offer) {
                $id = $offer['ID'] ?? 'offer_'.uniqid();
                $available = (isset($offer['STOCK']) && intval($offer['STOCK']) > 0) ? 'true' : 'false';
                $name = htmlspecialchars($offer['NAME'] ?? '');
                $price = $offer['PRICE'] ?? 0;
                $catIds = explode(',', $offer['CATEGORY'] ?? '');
                $firstCatId = trim($catIds[0] ?? '0');
                $group_id = $offer['GROUP_ID'] ?? '';
                
                // Начало тега offer с атрибутами
                $yml .= "      <offer id=\"$id\" available=\"$available\"";
                if (!empty($group_id)) {
                    $yml .= " group_id=\"$group_id\"";
                }
                $yml .= ">\n";
                
                $yml .= "        <name>$name</name>\n";
                $yml .= "        <price>$price</price>\n";
                $yml .= "        <currencyId>$currency</currencyId>\n";
                $yml .= "        <categoryId>$firstCatId</categoryId>\n";
                
                // URL товара
                if (!empty($offer['URL'])) {
                    $url = htmlspecialchars($offer['URL']);
                    $yml .= "        <url>$url</url>\n";
                }
                
                // Описание
                if (isset($offer['DESCRIPTION'])) {
                    $desc = $offer['DESCRIPTION'];
                    $yml .= "        <description><![CDATA[$desc]]></description>\n";
                }
                
                // Производитель
                if (isset($offer['BRAND'])) {
                    $vendor = htmlspecialchars($offer['BRAND']);
                    $yml .= "        <vendor>$vendor</vendor>\n";
                }
                
                // Штрихкод
                if (isset($offer['EAN13'])) {
                    $yml .= "        <barcode>{$offer['EAN13']}</barcode>\n";
                }
                
                // Регионы (стоки)
                if (!empty($offer['REGION'])) {
                    $regions = explode(';', $offer['REGION']);
                    $stocks = explode(';', $offer['STOCK_REGION'] ?? '');
                    $prices = explode(';', $offer['PRICE_REGION'] ?? '');
                    $oldprices = explode(';', $offer['OLDPRICE_REGION'] ?? '');
                    $urls = explode(';', $offer['URL_REGION'] ?? '');
                    $pictures = explode(';', $offer['PICTURE_REGION'] ?? '');
                    
                    foreach ($regions as $index => $region) {
                        $region = trim($region);
                        if (empty($region)) continue;
                        
                        $stock = $stocks[$index] ?? '';
                        $stockAvailable = (!empty($stock) && intval($stock) > 0) ? 'true' : 'false';
                        $regionPrice = $prices[$index] ?? $price;
                        $regionOldprice = $oldprices[$index] ?? '';
                        $regionUrl = $urls[$index] ?? ($offer['URL'] ?? '');
                        $regionPicture = $pictures[$index] ?? '';
                        
                        $yml .= "        <stock id=\"$region\">\n";
                        $yml .= "          <available>$stockAvailable</available>\n";
                        
                        if (!empty($regionPrice)) {
                            $yml .= "          <price>$regionPrice</price>\n";
                        }
                        
                        if (!empty($regionOldprice)) {
                            $yml .= "          <oldprice>$regionOldprice</oldprice>\n";
                        }
                        
                        if (!empty($regionUrl)) {
                            $yml .= "          <url>" . htmlspecialchars($regionUrl) . "</url>\n";
                        }
                        
                        if (!empty($regionPicture)) {
                            $yml .= "          <picture>" . htmlspecialchars($regionPicture) . "</picture>\n";
                        }
                        
                        $yml .= "        </stock>\n";
                    }
                }
                
                // Закрываем тег offer
                $yml .= "      </offer>\n";
            }
            $yml .= "    </offers>\n";
        }
        
        $yml .= "  </shop>\n";
        $yml .= "</yml_catalog>";
        return $yml;
    }

    private function generate_yml_clean($categories, $offers, $currency = 'EUR') {
        $yml = "<?xml version=\"1.0\" encoding=\"utf-8\"?>\n";
        $yml .= "<yml_catalog date=\"" . date('Y-m-d\TH:i:s') . "\">\n";
        $yml .= "\t<shop>\n";
        $yml .= "\t\t<name>Прайс</name>\n";
        $yml .= "\t\t<company>Импортированный прайс</company>\n";
        $yml .= "\t\t<url>https://example.com</url>\n";
        
        // Валюты
        $yml .= "\t\t<currencies>\n";
        $yml .= "\t\t\t<currency id=\"$currency\" rate=\"1\"/>\n";
        $yml .= "\t\t</currencies>\n";
        
        // Упрощенные категории с числовыми ID
        $categoryMapping = [];
        $categoryIndex = 1001;
        
        // Собираем уникальные категории из товаров
        $uniqueCategories = [];
        foreach ($offers as $offer) {
            if (!empty($offer['CATEGORY'])) {
                $category = trim($offer['CATEGORY']);
                if ($category && !isset($uniqueCategories[$category])) {
                    $uniqueCategories[$category] = $categoryIndex++;
                }
            }
        }
        
        if (!empty($uniqueCategories)) {
            $yml .= "\t\t<categories>\n";
            foreach ($uniqueCategories as $categoryName => $categoryId) {
                $yml .= "\t\t\t<category id=\"$categoryId\">$categoryName</category>\n";
            }
            $yml .= "\t\t</categories>\n";
        }
        
        // Товары с упрощенной структурой
        if (!empty($offers)) {
            $yml .= "\t\t<offers>\n";
            
            foreach ($offers as $offer) {
                // Генерируем числовой ID для товара
                $originalId = $offer['ID'] ?? '';
                $numericId = abs(crc32($originalId)); // Преобразуем в положительное число
                
                $available = (isset($offer['STOCK']) && intval($offer['STOCK']) > 0) ? 'true' : 'false';
                $name = htmlspecialchars($offer['NAME'] ?? '');
                $price = $offer['PRICE'] ?? 0;
                
                // Найдем ID категории
                $categoryName = trim($offer['CATEGORY'] ?? '');
                $categoryId = $uniqueCategories[$categoryName] ?? '1001';
                
                $yml .= "\t\t\t<offer id=\"$numericId\" available=\"$available\">\n";
                $yml .= "\t\t\t\t<name>$name</name>\n";
                $yml .= "\t\t\t\t<price>$price</price>\n";
                $yml .= "\t\t\t\t<currencyId>$currency</currencyId>\n";
                $yml .= "\t\t\t\t<categoryId>$categoryId</categoryId>\n";
                
                // Производитель как vendor
                if (isset($offer['BRAND'])) {
                    $vendor = htmlspecialchars($offer['BRAND']);
                    $yml .= "\t\t\t\t<vendor>$vendor</vendor>\n";
                }
                
                // Описание с экранированными символами
                if (isset($offer['DESCRIPTION'])) {
                    $desc = $offer['DESCRIPTION'];
                    $desc = htmlspecialchars($desc, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
                    $yml .= "\t\t\t\t<description>$desc</description>\n";
                }
                
                // Физические параметры как основные поля
                if (isset($offer['WEIGHT']) && $offer['WEIGHT'] !== '') {
                    $yml .= "\t\t\t\t<weight>{$offer['WEIGHT']}</weight>\n";
                }
                if (isset($offer['WIDTH']) && $offer['WIDTH'] !== '') {
                    $yml .= "\t\t\t\t<width>{$offer['WIDTH']}</width>\n";
                }
                if (isset($offer['HEIGHT']) && $offer['HEIGHT'] !== '') {
                    $yml .= "\t\t\t\t<height>{$offer['HEIGHT']}</height>\n";
                }
                
                // Изображения (IMAGE1-IMAGE8)
                for ($i = 1; $i <= 8; $i++) {
                    $imageField = 'IMAGE' . $i;
                    if (!empty($offer[$imageField])) {
                        $image = trim($offer[$imageField]);
                        if ($image) {
                            $yml .= "\t\t\t\t<picture>" . htmlspecialchars($image) . "</picture>\n";
                        }
                    }
                }
                
                // Обработка поля IMAGES (множественные изображения)
                if (!empty($offer['IMAGES'])) {
                    $images = explode(';', $offer['IMAGES']);
                    foreach ($images as $image) {
                        $image = trim($image);
                        if ($image) {
                            $image = htmlspecialchars($image);
                            $yml .= "\t\t\t\t<picture>$image</picture>\n";
                        }
                    }
                }
                
                // Остальные поля как параметры (включая оригинальный ID)
                $mainFields = ['NAME', 'PRICE', 'CURRENCY', 'CATEGORY', 'DESCRIPTION', 'BRAND', 'WEIGHT', 'WIDTH', 'HEIGHT', 'IMAGES'];
                $imageFields = ['IMAGE1', 'IMAGE2', 'IMAGE3', 'IMAGE4', 'IMAGE5', 'IMAGE6', 'IMAGE7', 'IMAGE8'];
                $excludeFields = array_merge($mainFields, $imageFields);
                
                foreach ($offer as $key => $value) {
                    if (in_array($key, $excludeFields) || $value === '') {
                        continue;
                    }
                    
                    // Специальная обработка оригинального ID
                    if ($key === 'ID') {
                        $yml .= "\t\t\t\t<param name=\"﻿ID\">$value</param>\n";
                    } else {
                        $paramName = htmlspecialchars($key);
                        $paramValue = htmlspecialchars($value);
                        $yml .= "\t\t\t\t<param name=\"$paramName\">$paramValue</param>\n";
                    }
                }
                
                $yml .= "\t\t\t</offer>\n";
            }
            $yml .= "\t\t</offers>\n";
        }
        
        $yml .= "\t</shop>\n";
        $yml .= "</yml_catalog>";
        return $yml;
    }
    
    private function generate_xml($categories, $offers, $currency = 'EUR') {
        $dom = new DOMDocument('1.0', 'utf-8');
        $dom->formatOutput = true;
        
        // Создаем корневой элемент yml_catalog
        $ymlCatalog = $dom->createElement('yml_catalog');
        $ymlCatalog->setAttribute('date', date('Y-m-d\TH:i:s'));
        $dom->appendChild($ymlCatalog);
        
        $shop = $dom->createElement('shop');
        $ymlCatalog->appendChild($shop);
        
        // Основная информация магазина
        $shop->appendChild($dom->createElement('name', 'Прайс'));
        $shop->appendChild($dom->createElement('company', 'Импортированный прайс'));
        $shop->appendChild($dom->createElement('url', 'https://example.com'));
        
        // Валюты
        $currencies = $dom->createElement('currencies');
        $currencyElem = $dom->createElement('currency');
        $currencyElem->setAttribute('id', $currency);
        $currencyElem->setAttribute('rate', '1');
        $currencies->appendChild($currencyElem);
        $shop->appendChild($currencies);
        
        // Категории
        $allCategories = [];
        if (!empty($categories)) {
            $categoriesElem = $dom->createElement('categories');
            
            foreach ($categories as $cat) {
                $categoryElem = $dom->createElement('category', htmlspecialchars($cat['NAME'] ?? ''));
                $categoryElem->setAttribute('id', $cat['ID'] ?? '0');
                
                if (!empty($cat['PARENT_CATEGORY']) && $cat['PARENT_CATEGORY'] != '0') {
                    $categoryElem->setAttribute('parentId', $cat['PARENT_CATEGORY']);
                }
                
                $categoriesElem->appendChild($categoryElem);
                $allCategories[$cat['ID']] = true;
            }
            $shop->appendChild($categoriesElem);
        }
        
        // Товары
        if (!empty($offers)) {
            $offersElem = $dom->createElement('offers');
            
            foreach ($offers as $offer) {
                $id = $offer['ID'] ?? 'offer_'.uniqid();
                $available = (isset($offer['STOCK']) && intval($offer['STOCK']) > 0) ? 'true' : 'false';
                
                $offerElem = $dom->createElement('offer');
                $offerElem->setAttribute('id', $id);
                $offerElem->setAttribute('available', $available);
                
                if (!empty($offer['GROUP_ID'])) {
                    $offerElem->setAttribute('group_id', $offer['GROUP_ID']);
                }
                
                // Основные поля
                $offerElem->appendChild($dom->createElement('name', htmlspecialchars($offer['NAME'] ?? '')));
                $offerElem->appendChild($dom->createElement('price', $offer['PRICE'] ?? 0));
                $offerElem->appendChild($dom->createElement('currencyId', $currency));
                
                // Категория
                $catIds = explode(',', $offer['CATEGORY'] ?? '');
                $firstCatId = trim($catIds[0] ?? '0');
                $offerElem->appendChild($dom->createElement('categoryId', $firstCatId));
                
                // Опциональные поля
                if (!empty($offer['URL'])) {
                    $offerElem->appendChild($dom->createElement('url', htmlspecialchars($offer['URL'])));
                }
                
                if (!empty($offer['DESCRIPTION'])) {
                    $desc = $dom->createElement('description');
                    $desc->appendChild($dom->createCDATASection($offer['DESCRIPTION']));
                    $offerElem->appendChild($desc);
                }
                
                if (!empty($offer['BRAND'])) {
                    $offerElem->appendChild($dom->createElement('vendor', htmlspecialchars($offer['BRAND'])));
                }
                
                if (!empty($offer['EAN13'])) {
                    $offerElem->appendChild($dom->createElement('barcode', $offer['EAN13']));
                }
                
                // Региональные склады
                if (!empty($offer['REGION'])) {
                    $regions = explode(';', $offer['REGION']);
                    $stocks = explode(';', $offer['STOCK_REGION'] ?? '');
                    $prices = explode(';', $offer['PRICE_REGION'] ?? '');
                    
                    foreach ($regions as $index => $region) {
                        $region = trim($region);
                        if (empty($region)) continue;
                        
                        $stock = $stocks[$index] ?? '';
                        $stockAvailable = (!empty($stock) && intval($stock) > 0) ? 'true' : 'false';
                        $regionPrice = $prices[$index] ?? $offer['PRICE'] ?? 0;
                        
                        $stockElem = $dom->createElement('stock');
                        $stockElem->setAttribute('id', $region);
                        
                        $stockElem->appendChild($dom->createElement('available', $stockAvailable));
                        $stockElem->appendChild($dom->createElement('price', $regionPrice));
                        
                        $offerElem->appendChild($stockElem);
                    }
                }
                
                $offersElem->appendChild($offerElem);
            }
            
            $shop->appendChild($offersElem);
        }
        
        return $dom->saveXML();
    }

    /**
     * FTP connect and login (with FTPS and timeouts)
     */
    private function ftp_connect_login($options) {
        $host = $options['ftp_host'];
        $port = intval($options['ftp_port']);
        $timeout = intval($options['timeout']);

        $conn = false;
        $err = '';

        // Проверка доступности FTP функций
        if (!function_exists('ftp_connect')) {
            return [false, 'FTP functions not available in PHP'];
        }

        // Suppress warnings for clean error handling
        $error_reporting = error_reporting(0);

        try {
            if (!empty($options['use_ftps']) && function_exists('ftp_ssl_connect')) {
                $conn = @ftp_ssl_connect($host, $port, $timeout);
                if (!$conn) {
                    $last_error = error_get_last();
                    $err = 'FTPS: connection failed. ' . ($last_error ? $last_error['message'] : 'Check host/port');
                }
            } else {
                $conn = @ftp_connect($host, $port, $timeout);
                if (!$conn) {
                    $last_error = error_get_last();
                    $err = 'FTP: connection failed to ' . $host . ':' . $port . '. ' . ($last_error ? $last_error['message'] : '');
                }
            }

            if (!$conn) {
                error_reporting($error_reporting);
                return [false, $err];
            }

            // Set command timeout - ИСПРАВЛЕННАЯ КОНСТАНТА
            @ftp_set_option($conn, FTP_TIMEOUT_SEC, $timeout);

            $login = @ftp_login($conn, $options['ftp_user'], $options['ftp_pass']);
            if (!$login) {
                @ftp_close($conn);
                $last_error = error_get_last();
                $err = 'Login error - invalid credentials. ' . ($last_error ? $last_error['message'] : '');
                error_reporting($error_reporting);
                return [false, $err];
            }

            error_reporting($error_reporting);
            return [$conn, ''];

        } catch (Exception $e) {
            error_reporting($error_reporting);
            if ($conn) {
                @ftp_close($conn);
            }
            return [false, 'Connection exception: ' . $e->getMessage()];
        }
    }

    /**
     * Normalize and resolve remote directory to absolute path and check accessibility.
     */
    private function resolve_remote_dir($conn, $remote_dir) {
        $pwd = @ftp_pwd($conn);
        if (!$pwd) {
            $pwd = '/';
        }

        $remote_dir = trim($remote_dir);
        if ($remote_dir === '' || $remote_dir === '.') {
            $remote_dir = $pwd;
        }

        // If relative path, make it relative to current pwd
        if ($remote_dir[0] !== '/') {
            $remote_dir = rtrim($pwd, '/') . '/' . $remote_dir;
        }

        // Remove double slashes
        $remote_dir = preg_replace('#/+#', '/', $remote_dir);
        
        // Do not remove trailing slash for subdirectories - important!
        // Only remove if it's not the root directory
        if ($remote_dir !== '/' && substr($remote_dir, -1) === '/') {
            // Leave the slash as is - many FTP servers require it
        }

        // Check accessibility with different path variants
        $current = @ftp_pwd($conn);
        $paths_to_try = [$remote_dir];
        
        // If path ends with slash, try without
        if (substr($remote_dir, -1) === '/' && $remote_dir !== '/') {
            $paths_to_try[] = rtrim($remote_dir, '/');
        }
        // If path does not end with slash, try with
        else if (substr($remote_dir, -1) !== '/' && $remote_dir !== '/') {
            $paths_to_try[] = $remote_dir . '/';
        }

        foreach ($paths_to_try as $test_path) {
            $ok = @ftp_chdir($conn, $test_path);
            if ($ok) {
                @ftp_chdir($conn, $current);
                return ['ok' => true, 'path' => $test_path];
            }
        }

        return ['ok' => false, 'error' => 'Directory not found or no access: ' . $remote_dir . ' (tried: ' . implode(', ', $paths_to_try) . ')'];
    }

    /**
     * Safe directory listing (prefer MLSD).
     */
    private function safe_list($conn, $path) {
        $original = @ftp_pwd($conn);
        
        // First try MLSD without changing directory
        if (function_exists('ftp_mlsd')) {
            $entries = @ftp_mlsd($conn, $path);
            if ($entries !== false) {
                return $entries;
            }
        }
        
        // If MLSD fails, try NLIST
        $list = @ftp_nlist($conn, $path);
        if ($list !== false) {
            return $list;
        }
        
        // Last try: change directory and list
        if (@ftp_chdir($conn, $path)) {
            if (function_exists('ftp_mlsd')) {
                $entries = @ftp_mlsd($conn, '.');
                @ftp_chdir($conn, $original);
                if ($entries !== false) return $entries;
            }
            
            $list = @ftp_nlist($conn, '.');
            @ftp_chdir($conn, $original);
            return $list;
        }
        
        return false;
    }

    /**
     * Safe short list (string[]) as nlist replacement with directory change.
     */
    private function safe_nlist($conn, $relative = '.') {
        $list = @ftp_nlist($conn, $relative);
        if ($list !== false) {
            return $list;
        }
        
        $orig = @ftp_pwd($conn);
        if (@ftp_chdir($conn, $relative)) {
            $list = @ftp_nlist($conn, '.');
            @ftp_chdir($conn, $orig);
        }
        return $list;
    }

    /**
     * Get list of files (full paths), optionally recursively.
     */
    private function get_ftp_files($conn, $path, $recursive = false, $options = []) {
        $files = [];

        $list = $this->safe_list($conn, $path);
        if ($list === false) {
            $this->log_message("Error reading directory: $path");
            return [];
        }

        // If MLSD format: array of arrays
        if (is_array($list) && !empty($list) && is_array($list[0])) {
            foreach ($list as $entry) {
                if (empty($entry['name'])) continue;
                $name = $entry['name'];
                if ($name === '.' || $name === '..') continue;

                $type = $entry['type'] ?? '';
                $full_path = rtrim($path, '/') . '/' . $name;

                if ($type === 'dir') {
                    if ($recursive) {
                        $files = array_merge($files, $this->get_ftp_files($conn, $full_path, true, $options));
                    }
                } else {
                    $size = @ftp_size($conn, $full_path);
                    if ($size !== -1) {
                        $files[] = $full_path;
                    }
                }
            }
            return $files;
        }

        // Otherwise nlist format: array of strings
        foreach ((array)$list as $name) {
            $base = basename($name);
            if ($base === '.' || $base === '..') continue;

            $full_path = rtrim($path, '/') . '/' . $base;

            if ($recursive && $this->is_ftp_directory($conn, $full_path)) {
                $files = array_merge($files, $this->get_ftp_files($conn, $full_path, true, $options));
            } else {
                $size = @ftp_size($conn, $full_path);
                if ($size !== -1) {
                    $files[] = $full_path;
                }
            }
        }

        return $files;
    }

    private function is_ftp_directory($conn, $path) {
        $current = @ftp_pwd($conn);
        $is_dir = @ftp_chdir($conn, $path);
        if ($is_dir) {
            @ftp_chdir($conn, $current);
            return true;
        }
        return false;
    }

    private function import_to_media_library($file_path, $filename) {
        $filetype = wp_check_filetype($filename);
        if (empty($filetype['type'])) {
            return new WP_Error('invalid_file', 'Unsupported file type');
        }

        $upload_dir = wp_upload_dir();
        $new_filename = wp_unique_filename($upload_dir['path'], $filename);
        $new_file_path = trailingslashit($upload_dir['path']) . $new_filename;

        if (!@copy($file_path, $new_file_path)) {
            return new WP_Error('copy_failed', 'Failed to copy file');
        }

        $attachment = [
            'guid' => trailingslashit($upload_dir['url']) . $new_filename,
            'post_mime_type' => $filetype['type'],
            'post_title' => preg_replace('/\.[^.]+$/', '', $filename),
            'post_content' => '',
            'post_status' => 'inherit'
        ];

        $attachment_id = wp_insert_attachment($attachment, $new_file_path);
        if (is_wp_error($attachment_id)) {
            @unlink($new_file_path);
            return $attachment_id;
        }

        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attachment_data = @wp_generate_attachment_metadata($attachment_id, $new_file_path);
        @wp_update_attachment_metadata($attachment_id, $attachment_data);

        return $attachment_id;
    }

    private function log_message($message) {
        $timestamp = date('Y-m-d H:i:s');
        $log_entry = "[$timestamp] $message\n";
        @file_put_contents($this->log_file, $log_entry, FILE_APPEND | LOCK_EX);
    }

    private function get_recent_logs() {
        if (!file_exists($this->log_file)) {
            return 'No logs available';
        }
        $lines = @file($this->log_file);
        if (!is_array($lines)) {
            return 'Failed to read logs';
        }
        $recent_lines = array_slice($lines, -50);
        return implode('', $recent_lines);
    }
}

// Initialize the plugin
new FTP_Sync_Converter_Plugin();