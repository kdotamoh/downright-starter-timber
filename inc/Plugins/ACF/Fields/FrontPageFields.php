<?php // phpcs:ignore
/**
 * Front Page Fields
 *
 * @package    WordPress
 * @subpackage EmmaOfosua
 */

namespace EmmaOfosua\Plugins\ACF\Fields;

/**
 * Front Page Fields
 */
class FrontPageFields
{
  /**
   * Runs initialization tasks.
   *
   * @return void
   */
  public function run()
  {
    add_action('acf/include_fields', array($this, 'fields'));
  }

  /**
   * Registers the field group.
   *
   * @return void
   */
  public function fields()
  {
    $key            = 'front_page';
    $hide_on_screen = array('the_content');

    $location = array(
      array(
        array(
          'param'    => 'page_type',
          'operator' => '==',
          'value'    => $key,
        ),
      ),
    );

    $fields = array(
      array(
        'key'        => 'field_' . $key . '_bio',
        'label'      => __('Bio', 'emmaofosua'),
        'name'       => 'bio',
        'type'       => 'group',
        'sub_fields' => array(
          array(
            'key'   => 'field_' . $key . '_bio_heading',
            'label' => __('Heading', 'emmaofosua'),
            'name'  => 'heading',
            'type'  => 'wysiwyg',
          ),
          array(
            'key'           => 'field_' . $key . '_bio_image',
            'label'         => __('Image', 'emmaofosua'),
            'name'          => 'image',
            'type'          => 'image',
            'return_format' => 'array',
            'library'       => 'all',
          ),
          array(
            'key'   => 'field_' . $key . '_bio_content',
            'label' => __('Content', 'emmaofosua'),
            'name'  => 'content',
            'type'  => 'wysiwyg',
          ),
        ),
      ),
      array(
        'key'        => 'field_' . $key . '_merchandise',
        'label'      => __('Merchandise', 'emmaofosua'),
        'name'       => 'merchandise',
        'type'       => 'group',
        'sub_fields' => array(
          array(
            'key'   => 'field_' . $key . '_merchandise_heading',
            'label' => __('Heading', 'emmaofosua'),
            'name'  => 'heading',
            'type'  => 'text',
          ),
          array(
            'key'   => 'field_' . $key . '_merchandise_text',
            'label' => __('Text', 'emmaofosua'),
            'name'  => 'text',
            'type'  => 'wysiwyg',
          ),
          array(
            'key'        => 'field_' . $key . '_merchandise_items',
            'label'      => __('Merch items', 'emmaofosua'),
            'name'       => 'items',
            'type'       => 'group',
            'sub_fields' => array(
              array(
                'key'        => 'field_' . $key . '_merch_item_1',
                'label'      => __('Item 1', 'emmaofosua'),
                'name'       => 'item_1',
                'type'       => 'group',
                'sub_fields' => array(
                  array(
                    'key'           => 'field_' . $key . '_merch_item_1_image',
                    'label'         => __('Image', 'emmaofosua'),
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'library'       => 'all',
                  ),
                  array(
                    'key'   => 'field_' . $key . '_merch_item_1_content',
                    'label' => __('Content', 'emmaofosua'),
                    'name'  => 'content',
                    'type'  => 'wysiwyg',
                  ),
                  array(
                    'key' => 'field_' . $key . '_merch_item_1_link',
                    'label' => __('Link', 'emmaofosua'),
                    'name' => 'link',
                    'type' => 'link',
                    'return_format' => 'array'
                  )
                )
              ),
              array(
                'key'        => 'field_' . $key . '_merch_item_2',
                'label'      => __('Item 2', 'emmaofosua'),
                'name'       => 'item_2',
                'type'       => 'group',
                'sub_fields' => array(
                  array(
                    'key'           => 'field_' . $key . '_merch_item_2_image',
                    'label'         => __('Image', 'emmaofosua'),
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'library'       => 'all',
                  ),
                  array(
                    'key'   => 'field_' . $key . '_merch_item_2_content',
                    'label' => __('Content', 'emmaofosua'),
                    'name'  => 'content',
                    'type'  => 'wysiwyg',
                  ),
                  array(
                    'key' => 'field_' . $key . '_merch_item_2_link',
                    'label' => __('Link', 'emmaofosua'),
                    'name' => 'link',
                    'type' => 'link',
                    'return_format' => 'array'
                  )
                )
              ),
              array(
                'key'        => 'field_' . $key . '_merch_item_3',
                'label'      => __('Item 3', 'emmaofosua'),
                'name'       => 'item_3',
                'type'       => 'group',
                'sub_fields' => array(
                  array(
                    'key'           => 'field_' . $key . '_merch_item_3_image',
                    'label'         => __('Image', 'emmaofosua'),
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'library'       => 'all',
                  ),
                  array(
                    'key'   => 'field_' . $key . '_merch_item_3_content',
                    'label' => __('Content', 'emmaofosua'),
                    'name'  => 'content',
                    'type'  => 'wysiwyg',
                  ),
                  array(
                    'key' => 'field_' . $key . '_merch_item_3_link',
                    'label' => __('Link', 'emmaofosua'),
                    'name' => 'link',
                    'type' => 'link',
                    'return_format' => 'array'
                  )
                )
              ),
              array(
                'key'        => 'field_' . $key . '_merch_item_4',
                'label'      => __('Item 4', 'emmaofosua'),
                'name'       => 'item_4',
                'type'       => 'group',
                'sub_fields' => array(
                  array(
                    'key'           => 'field_' . $key . '_merch_item_4_image',
                    'label'         => __('Image', 'emmaofosua'),
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'library'       => 'all',
                  ),
                  array(
                    'key'   => 'field_' . $key . '_merch_item_4_content',
                    'label' => __('Content', 'emmaofosua'),
                    'name'  => 'content',
                    'type'  => 'wysiwyg',
                  ),
                  array(
                    'key' => 'field_' . $key . '_merch_item_4_link',
                    'label' => __('Link', 'emmaofosua'),
                    'name' => 'link',
                    'type' => 'link',
                    'return_format' => 'array'
                  )
                )
              ),
              array(
                'key'        => 'field_' . $key . '_merch_item_5',
                'label'      => __('Item 5', 'emmaofosua'),
                'name'       => 'item_5',
                'type'       => 'group',
                'sub_fields' => array(
                  array(
                    'key'           => 'field_' . $key . '_merch_item_5_image',
                    'label'         => __('Image', 'emmaofosua'),
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'library'       => 'all',
                  ),
                  array(
                    'key'   => 'field_' . $key . '_merch_item_5_content',
                    'label' => __('Content', 'emmaofosua'),
                    'name'  => 'content',
                    'type'  => 'wysiwyg',
                  ),
                  array(
                    'key' => 'field_' . $key . '_merch_item_5_link',
                    'label' => __('Link', 'emmaofosua'),
                    'name' => 'link',
                    'type' => 'link',
                    'return_format' => 'array'
                  )
                )
              ),
              array(
                'key'        => 'field_' . $key . '_merch_item_6',
                'label'      => __('Item 6', 'emmaofosua'),
                'name'       => 'item_6',
                'type'       => 'group',
                'sub_fields' => array(
                  array(
                    'key'           => 'field_' . $key . '_merch_item_6_image',
                    'label'         => __('Image', 'emmaofosua'),
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'library'       => 'all',
                  ),
                  array(
                    'key'   => 'field_' . $key . '_merch_item_6_content',
                    'label' => __('Content', 'emmaofosua'),
                    'name'  => 'content',
                    'type'  => 'wysiwyg',
                  ),
                  array(
                    'key' => 'field_' . $key . '_merch_item_6_link',
                    'label' => __('Link', 'emmaofosua'),
                    'name' => 'link',
                    'type' => 'link',
                    'return_format' => 'array'
                  )
                )
              ),
            )
          ),
          array(
            'key'   => 'field_' . $key . '_merch_items_link',
            'label' => __('Paystack storefront link', 'emmaofosua'),
            'name'  => 'storefront_link',
            'type'  => 'link',
            'return_format' => 'array'
          )
        ),
      ),
      array(
        'key'        => 'field_' . $key . '_press',
        'label'      => __('Press', 'emmaofosua'),
        'name'       => 'press',
        'type'       => 'group',
        'sub_fields' => array(
          array(
            'key'   => 'field_' . $key . '_press_heading',
            'label' => __('Heading', 'emmaofosua'),
            'name'  => 'heading',
            'type'  => 'text',
          ),
          array(
            'key'   => 'field_' . $key . '_press_text',
            'label' => __('Text', 'emmaofosua'),
            'name'  => 'text',
            'type'  => 'wysiwyg',
          ),
          array(
            'key'        => 'field_' . $key . '_press_items',
            'label'      => __('Press items', 'emmaofosua'),
            'name'       => 'items',
            'type'       => 'group',
            'sub_fields' => array(
              array(
                'key'        => 'field_' . $key . '_press_item_1',
                'label'      => __('Item 1', 'emmaofosua'),
                'name'       => 'item_1',
                'type'       => 'group',
                'sub_fields' => array(
                  array(
                    'key'           => 'field_' . $key . '_press_item_1_image',
                    'label'         => __('Image', 'emmaofosua'),
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'library'       => 'all',
                  ),
                  array(
                    'key'   => 'field_' . $key . '_press_item_1_content',
                    'label' => __('Content', 'emmaofosua'),
                    'name'  => 'content',
                    'type'  => 'wysiwyg',
                  ),
                  array(
                    'key' => 'field_' . $key . '_press_item_1_link',
                    'label' => __('Link', 'emmaofosua'),
                    'name' => 'link',
                    'type' => 'link',
                    'return_format' => 'array'
                  )
                )
              ),
              array(
                'key'        => 'field_' . $key . '_press_item_2',
                'label'      => __('Item 2', 'emmaofosua'),
                'name'       => 'item_2',
                'type'       => 'group',
                'sub_fields' => array(
                  array(
                    'key'           => 'field_' . $key . '_press_item_2_image',
                    'label'         => __('Image', 'emmaofosua'),
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'library'       => 'all',
                  ),
                  array(
                    'key'   => 'field_' . $key . '_press_item_2_content',
                    'label' => __('Content', 'emmaofosua'),
                    'name'  => 'content',
                    'type'  => 'wysiwyg',
                  ),
                  array(
                    'key' => 'field_' . $key . '_press_item_2_link',
                    'label' => __('Link', 'emmaofosua'),
                    'name' => 'link',
                    'type' => 'link',
                    'return_format' => 'array'
                  )
                )
              ),
              array(
                'key'        => 'field_' . $key . '_press_item_3',
                'label'      => __('Item 3', 'emmaofosua'),
                'name'       => 'item_3',
                'type'       => 'group',
                'sub_fields' => array(
                  array(
                    'key'           => 'field_' . $key . '_press_item_3_image',
                    'label'         => __('Image', 'emmaofosua'),
                    'name'          => 'image',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'library'       => 'all',
                  ),
                  array(
                    'key'   => 'field_' . $key . '_press_item_3_content',
                    'label' => __('Content', 'emmaofosua'),
                    'name'  => 'content',
                    'type'  => 'wysiwyg',
                  ),
                  array(
                    'key' => 'field_' . $key . '_press_item_3_link',
                    'label' => __('Link', 'emmaofosua'),
                    'name' => 'link',
                    'type' => 'link',
                    'return_format' => 'array'
                  )
                )
              ),
            )
          ),
        ),
      ),
      array(
        'key'        => 'field_' . $key . '_contact',
        'label'      => __('Contact', 'emmaofosua'),
        'name'       => 'contact',
        'type'       => 'group',
        'sub_fields' => array(
          array(
            'key'   => 'field_' . $key . '_contact_heading',
            'label' => __('Heading', 'emmaofosua'),
            'name'  => 'heading',
            'type'  => 'text',
          ),
          array(
            'key'   => 'field_' . $key . '_contact_text',
            'label' => __('Text', 'emmaofosua'),
            'name'  => 'text',
            'type'  => 'wysiwyg',
          ),
          array(
            'key'   => 'field_' . $key . '_contact_form_link',
            'label' => __('Booking form link', 'emmaofosua'),
            'name'  => 'contact_form_link',
            'type'  => 'link',
            'return_format' => 'array'
          )
          // array(
          //   'key' => 'field_' . $key . '_form_id',
          //   'label' => __('Contact Form ID', 'laurusafrica'),
          //   'name' => 'contact_form_id',
          //   'type' => 'post_object',
          //   'required' => 1,
          //   'post_type' => array('wpcf7_contact_form'),
          //   'return_format' => 'id',
          //   'multiple' => 0
          // )
        ),
      ),
    );

    if (function_exists('acf_add_local_field_group')) {

      acf_add_local_field_group(
        array(
          'key'            => 'group_' . $key,
          'title'          => __('Front Page Fields', 'emmaofosua'),
          'fields'         => $fields,
          'location'       => $location,
          'hide_on_screen' => $hide_on_screen,
          'menu_order'     => 0,
        )
      );
    }
  }
}
