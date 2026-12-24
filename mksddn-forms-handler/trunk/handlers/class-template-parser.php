<?php
/**
 * @file: class-template-parser.php
 * @description: Parses template placeholders and replaces them with actual values
 * @dependencies: WordPress core
 * @created: 2026-02-20
 */

namespace MksDdn\FormsHandler;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Parses template placeholders for notifications and user replies
 */
class TemplateParser {
    use TelegramFormatterTrait;
    
    /**
     * Maximum template size in characters
     * Can be overridden via filter: mksddn_fh_max_template_size
     */
    private const MAX_TEMPLATE_SIZE = 10000;
    
    /**
     * Parse template and replace placeholders with actual values
     *
     * @param string $template Template string with placeholders
     * @param array $form_data Form submission data
     * @param string $form_title Form title
     * @param string|null $fields_config Fields configuration JSON
     * @return string Parsed template
     */
    public static function parse($template, $form_data, $form_title, $fields_config = null): string {
        $max_size = apply_filters('mksddn_fh_max_template_size', self::MAX_TEMPLATE_SIZE);
        if (strlen($template) > $max_size) {
            if (defined('WP_DEBUG') && WP_DEBUG) {
                // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
                error_log(sprintf(
                    'TemplateParser: Template exceeds maximum size (%d chars, max %d)',
                    strlen($template),
                    $max_size
                ));
            }
            return self::get_default_template($fields_config);
        }

        return self::replace_placeholders(
            $template,
            $form_data,
            $form_title,
            $fields_config,
            [self::class, 'escape_html_for_telegram'],
            [self::class, 'format_field_value']
        );
    }

    /**
     * Parse template for email and replace placeholders with HTML-safe values
     *
     * @param string $template Template string with placeholders
     * @param array $form_data Form submission data
     * @param string $form_title Form title
     * @param string|null $fields_config Fields configuration JSON
     * @return string Parsed template
     */
    public static function parse_for_email($template, $form_data, $form_title, $fields_config = null, ?string $fallback = null): string {
        $max_size = (int) apply_filters('mksddn_fh_max_html_template_size', 102400);
        if (strlen($template) > $max_size) {
            if (defined('WP_DEBUG') && WP_DEBUG) {
                // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
                error_log(sprintf(
                    'TemplateParser: Email template exceeds maximum size (%d chars, max %d)',
                    strlen($template),
                    $max_size
                ));
            }
            return $fallback ?? self::get_default_user_reply_template();
        }

        return self::replace_placeholders(
            $template,
            $form_data,
            $form_title,
            $fields_config,
            'esc_html',
            [self::class, 'format_field_value_for_email']
        );
    }

    /**
     * Replace placeholders in a template using the provided escape and format callbacks
     *
     * @param string        $template       Template string with placeholders
     * @param array         $form_data      Form submission data
     * @param string        $form_title     Form title
     * @param string|null   $fields_config  Fields configuration JSON
     * @param callable      $escape_string  Escapes scalar strings for output context
     * @param callable      $format_field   Formats field values for output context
     * @return string Parsed template
     */
    private static function replace_placeholders(
        string $template,
        array $form_data,
        string $form_title,
        $fields_config,
        callable $escape_string,
        callable $format_field
    ): string {
        $field_labels_map = self::build_field_labels_map($fields_config);

        $replacements = [
            '{form_title}' => $escape_string($form_title),
            '{date}'       => $escape_string(current_time('d.m.Y')),
            '{time}'       => $escape_string(current_time('H:i:s')),
            '{datetime}'   => $escape_string(current_time('d.m.Y H:i:s')),
        ];
        $template = strtr($template, $replacements);

        if (isset($form_data['Page URL'])) {
            $template = str_replace('{page_url}', $escape_string($form_data['Page URL']), $template);
        } else {
            $template = str_replace('{page_url}', '', $template);
        }

        foreach ($form_data as $field_name => $field_value) {
            if ($field_name === 'Page URL') {
                continue;
            }

            $field_label = $field_labels_map[$field_name] ?? self::get_system_field_label($field_name);
            $placeholder = '{field:' . $field_name . '}';
            $value = $format_field($field_value, $fields_config, $field_name);
            $template = str_replace($placeholder, $value, $template);

            $label_placeholder = '{field_label:' . $field_name . '}';
            $template = str_replace($label_placeholder, $escape_string($field_label), $template);
        }

        if ($fields_config) {
            $fields = json_decode((string) $fields_config, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                if (defined('WP_DEBUG') && WP_DEBUG) {
                    // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
                    error_log('TemplateParser: Invalid JSON in fields_config - ' . json_last_error_msg());
                }
            } elseif (is_array($fields)) {
                foreach ($fields as $field) {
                    if (isset($field['name']) && !isset($form_data[$field['name']])) {
                        $field_name = $field['name'];
                        $template = str_replace('{field:' . $field_name . '}', '', $template);

                        $field_label = $field['notification_label'] ?? $field['label'] ?? $field_name;
                        $template = str_replace('{field_label:' . $field_name . '}', $escape_string($field_label), $template);
                    }
                }
            }
        }

        return $template;
    }

    /**
     * Format field value for email template
     *
     * @param mixed $value Field value
     * @param string|null $fields_config Fields configuration JSON
     * @param string|null $field_name Field name for nested fields lookup
     * @return string Formatted value
     */
    private static function format_field_value_for_email($value, $fields_config = null, $field_name = null): string {
        if (is_array($value) && TelegramHandler::is_array_of_objects($value)) {
            return esc_html(TelegramHandler::format_array_of_objects($value, $fields_config, $field_name));
        }

        if (is_array($value)) {
            $value = implode(', ', array_map('strval', $value));
        }

        return esc_html((string) $value);
    }

    /**
     * Generate default user reply email template
     *
     * @return string Default plain-text template with placeholders
     */
    public static function get_default_user_reply_template(): string {
        $greeting = __('Hello,', 'mksddn-forms-handler');
        $message = __('Thank you for your message. We have received your submission and will get back to you soon.', 'mksddn-forms-handler');

        return $greeting . "\n\n" . $message;
    }
    
    /**
     * Format field value for Telegram message
     *
     * @param mixed $value Field value
     * @param string|null $fields_config Fields configuration JSON
     * @param string|null $field_name Field name for nested fields lookup
     * @return string Formatted value
     */
    private static function format_field_value($value, $fields_config = null, $field_name = null): string {
        if (is_array($value) && TelegramHandler::is_array_of_objects($value)) {
            return TelegramHandler::format_array_of_objects($value, $fields_config, $field_name);
        }
        
        if (is_array($value)) {
            $value = implode(', ', array_map('strval', $value));
            return self::escape_html_for_telegram($value);
        }

        return self::escape_html_for_telegram((string) $value);
    }
    
    /**
     * Generate default template with placeholders
     *
     * @param array|null $fields_config Fields configuration JSON
     * @return string Default template with placeholders
     */
    public static function get_default_template($fields_config = null): string {
        $template = '📝 <b>' . __('New Form Submission', 'mksddn-forms-handler') . "</b>\n\n";
        $template .= '📋 <b>' . __('Form:', 'mksddn-forms-handler') . '</b> {form_title}' . "\n";
        $template .= '🕐 <b>' . __('Time:', 'mksddn-forms-handler') . '</b> {datetime}' . "\n\n";
        $template .= '<b>' . __('Form Data:', 'mksddn-forms-handler') . "</b>\n";
        
        $template .= self::get_field_lines($fields_config, '• <b>', '</b>');
        $template .= "\n🔗 <b>" . __('Page URL:', 'mksddn-forms-handler') . '</b> {page_url}';

        return $template;
    }

    public static function get_default_email_template($fields_config = null): string {
        return __('New Form Submission', 'mksddn-forms-handler') . "\n{form_title}\n\n"
            . self::get_field_lines($fields_config)
            . "\n{datetime}";
    }

    private static function get_field_lines($fields_config, string $prefix = '', string $suffix = ''): string {
        $template = '';
        if ($fields_config) {
            $fields = json_decode((string)$fields_config, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                if (defined('WP_DEBUG') && WP_DEBUG) {
                    // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
                    error_log('TemplateParser::get_default_template: Invalid JSON - ' . json_last_error_msg());
                }
            } elseif (is_array($fields)) {
                foreach ($fields as $field) {
                    if (isset($field['name'])) {
                        $field_name = $field['name'];
                        $template .= "{$prefix}{field_label:{$field_name}}:{$suffix} {field:{$field_name}}\n";
                    }
                }
            }
        } else {
            $template .= "{$prefix}{field_label:field_name}:{$suffix} {field:field_name}\n";
        }
        return $template;
    }
}
