<?php
class acf_field_posttype_select extends acf_field
{
    public function __construct()
    {
        $this->name     = 'posttype_select';
        $this->label    = __('Post Type Select', 'acf-posttype_select');
        $this->category = 'choice';
        $this->defaults = array(
            'multiple'      => 0,
            'allow_null'    => 0,
            'default_value' => '',
            'placeholder'   => '',
            'disabled'      => 0,
            'readonly'      => 0,
            'choices'       => array(),
        );

        // do not delete!
        parent::__construct();
    }

    /*
     * load_field()
     *
     * Populates $field['choices'] with registered post types.
     * Hook into 'acf/fields/posttype_select/query' to change the get_post_types() args.
     * Hook into 'acf/fields/posttype_select/choices' to add, remove, or reorder choices.
     *
     * @param  array $field
     * @return array
     */
    public function load_field($field)
    {
        $field['choices'] = $this->get_choices($field);
        return $field;
    }

    /*
     * get_choices()
     *
     * Builds the choices array from registered post types.
     * Applies two filters:
     *   acf/fields/posttype_select/query  — WP get_post_types() args
     *   acf/fields/posttype_select/choices — final [ slug => label ] choices array
     *
     * @param  array $field
     * @return array  [ 'post_type_slug' => 'Post Type Label', ... ]
     */
    public function get_choices($field)
    {
        $args = apply_filters(
            'acf/fields/posttype_select/query',
            array('public' => true),
            $field
        );

        // Back-compat: honour the old filter name as well.
        $args = apply_filters('acf_field_posttype_select/get_post_types_args', $args);

        $post_types = get_post_types($args, 'objects');

        $choices = array();
        foreach ($post_types as $post_type) {
            $choices[ $post_type->name ] = $post_type->label;
        }

        return apply_filters('acf/fields/posttype_select/choices', $choices, $field);
    }

    public function render_field_settings($field)
    {
        acf_render_field_setting($field, array(
            'label'        => __('Default Value', 'acf'),
            'instructions' => __('Enter each default value on a new line', 'acf'),
            'type'         => 'textarea',
            'name'         => 'default_value',
        ));

        acf_render_field_setting($field, array(
            'label'        => __('Allow Null?', 'acf'),
            'instructions' => '',
            'type'         => 'radio',
            'name'         => 'allow_null',
            'choices'      => array(
                1 => __('Yes', 'acf'),
                0 => __('No', 'acf'),
            ),
            'layout'       => 'horizontal',
        ));

        acf_render_field_setting($field, array(
            'label'        => __('Select multiple values?', 'acf'),
            'instructions' => '',
            'type'         => 'radio',
            'name'         => 'multiple',
            'choices'      => array(
                1 => __('Yes', 'acf'),
                0 => __('No', 'acf'),
            ),
            'layout'       => 'horizontal',
        ));
    }

    public function render_field($field)
    {
        // Ensure choices are populated (load_field may not have run in all contexts).
        if (empty($field['choices'])) {
            $field['choices'] = $this->get_choices($field);
        }

        // Convert value to array.
        $field['value'] = acf_get_array($field['value'], false);

        if (empty($field['value'])) {
            $field['value'][''] = '';
        }

        if (empty($field['placeholder'])) {
            $field['placeholder'] = __('Select', 'acf');
        }

        $atts = array(
            'id'               => $field['id'],
            'class'            => $field['class'],
            'name'             => $field['name'],
            'data-multiple'    => $field['multiple'],
            'data-placeholder' => $field['placeholder'],
            'data-allow_null'  => $field['allow_null'],
        );

        if ($field['multiple']) {
            $atts['multiple'] = 'multiple';
            $atts['size']     = 5;
            $atts['name']    .= '[]';
        }

        foreach (array('readonly', 'disabled') as $k) {
            if (!empty($field[ $k ])) {
                $atts[ $k ] = $k;
            }
        }

        echo '<select ' . acf_esc_attr($atts) . '>';

        if ($field['allow_null']) {
            echo '<option value="">- ' . esc_html($field['placeholder']) . ' -</option>';
        }

        foreach ($field['choices'] as $value => $label) {
            $selected = in_array($value, $field['value']) ? ' selected="selected"' : '';
            echo '<option value="' . esc_attr($value) . '"' . $selected . '>' . esc_html($label) . '</option>';
        }

        echo '</select>';
    }
}

// create field
new acf_field_posttype_select();
