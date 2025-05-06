<?php // phpcs:ignore
/**
 * Twig
 *
 * @package    WordPress
 * @subpackage DownrightStarter/Setup/Theme
 */

namespace DownrightStarter\Setup;

use Twig\Extra\Html\{HtmlExtension};
use Twig\{TwigFunction};
use Vite;

/**
 * Twig
 */
class Twig
{


  /**
   * Constructor
   *
   * @return void
   */
  public function run(): void
  {
    add_filter('timber/twig', array($this, 'add_functions'));
    // add_filter('timber/twig', array($this, 'add_extensions'));
    add_filter('timber/twig/environment/options', array($this, 'set_environment_options'), 10, 1);
  }


  /**
   * Set options
   *
   * @param array $options Array of options.
   *
   * @return array $options
   */
  public function set_environment_options(array $options): array
  {
    $options['cache']       = false;
    $options['auto_reload'] = WP_DEBUG;

    return $options;
  }


  /**
   * Add extensions
   *
   * @param object $twig Twig environment.
   *
   * @access public
   *
   * @return object $twig
   */
  // public function add_extensions(object $twig): object
  // {
  //   $twig->addExtension(new HtmlExtension());

  //   return $twig;
  // }


  /**
   * Add functions
   *
   * @param object $twig Twig environment.
   *
   * @access public
   *
   * @return object $twig
   */
  public function add_functions(object $twig): object
  {
    $twig->addFunction(
      new TwigFunction(
        'html_class',
        function ($args = '') {
          return html_class($args);
        }
      )
    );

    // $twig->addFunction(
    //   new TwigFunction(
    //     'critical_css',
    //     function () {
    //       return critical_css();
    //     }
    //   )
    // );

    $twig->addFunction(
      new TwigFunction(
        'enqueue_image',
        function ($src = '') {
          return Vite::img($src);
        }
      )
    );

    return $twig;
  }
}
