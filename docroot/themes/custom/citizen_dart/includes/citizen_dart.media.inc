<?php

/**
 * @file
 * Includes all preprocess and alter hooks related to media entities.
 */

use Drupal\image\Entity\ImageStyle;

/**
 * Implements template_preprocess_responsive_image().
 *
 * Provide width and height dimensions for use in the responsive image template
 * to prevent layout shifts and preload large image styles for smoother screen
 * resizing.
 */
function citizen_dart_preprocess_responsive_image(&$variables) {
  // Get responsive image style in order to map hard-coded dimension values.
  $style_id = $variables['responsive_image_style_id'];

  // Using breakpoints defined in citizen_dart.breakpoints.yml, set media
  // queries to capture resolutions between the breakpoints for future use.
  $breakpoints = [
    'desk' => '(min-width:896px) and (max-width:1143.9px)',
    'middesk' => '(min-width:1144px) and (max-width:1319.9px)',
    'bigdesk' => '(min-width:1320px)',
  ];

  switch ($style_id) {
    case 'banner':
      $img_width = 750;
      $img_height = 614;

      // Attach links for each image style being preloaded.
      $variables['#attached']['html_head'][] = [
        [
          '#tag' => 'link',
          '#attributes' => [
            'rel' => 'preload',
            'as' => 'image',
            'href' => ImageStyle::load('banner_desk')->buildUrl($variables['uri']),
            'media' => $breakpoints['desk'],
          ],
        ],
        'preloadBannerImageDesk',
      ];
      $variables['#attached']['html_head'][] = [
        [
          '#tag' => 'link',
          '#attributes' => [
            'rel' => 'preload',
            'as' => 'image',
            'href' => ImageStyle::load('banner_middesk')->buildUrl($variables['uri']),
            'media' => $breakpoints['middesk'],
          ],
        ],
        'preloadBannerImageMidDesk',
      ];
      $variables['#attached']['html_head'][] = [
        [
          '#tag' => 'link',
          '#attributes' => [
            'rel' => 'preload',
            'as' => 'image',
            'href' => ImageStyle::load('banner_big_desk')->buildUrl($variables['uri']),
            'media' => $breakpoints['bigdesk'],
          ],
        ],
        'preloadBannerImageBigDesk',
      ];
      break;

    case 'leadin':
      $img_width = 1000;
      $img_height = 400;
      $variables['#attached']['html_head'][] = [
        [
          '#tag' => 'link',
          '#attributes' => [
            'rel' => 'preload',
            'as' => 'image',
            'href' => ImageStyle::load('leadin_desk')->buildUrl($variables['uri']),
            'media' => $breakpoints['desk'],
          ],
        ],
        'preloadLeadinImageDesk',
      ];
      $variables['#attached']['html_head'][] = [
        [
          '#tag' => 'link',
          '#attributes' => [
            'rel' => 'preload',
            'as' => 'image',
            'href' => ImageStyle::load('leadin_middesk')->buildUrl($variables['uri']),
            'media' => $breakpoints['middesk'],
          ],
        ],
        'preloadLeadinImageMidDesk',
      ];
      $variables['#attached']['html_head'][] = [
        [
          '#tag' => 'link',
          '#attributes' => [
            'rel' => 'preload',
            'as' => 'image',
            'href' => ImageStyle::load('leadin_big_desk')->buildUrl($variables['uri']),
            'media' => $breakpoints['bigdesk'],
          ],
        ],
        'preloadLeadinImageBigDesk',
      ];
      break;

    case '480x360':
      $img_width = 480;
      $img_height = 360;
      break;

    case '548x338':
      $img_width = 548;
      $img_height = 338;

    case '800x496':
      $img_width = 800;
      $img_height = 496;

    case 'full':
      $img_width = 1200;
      $img_height = 800;
      break;

    case 'large':
      $img_width = 800;
      $img_height = 533;
      break;

    case 'large_thumb':
      $img_width = 240;
      $img_height = 200;
      break;

    case 'medium':
      $img_width = 480;
      $img_height = 320;
      break;

    case 'small':
      $img_width = 280;
      $img_height = 187;
      break;

    case 'x_small':
      $img_width = 180;
      $img_height = 120;
      break;

    // case 'square':
    //   $img_width = 360;
    //   $img_height = 360;
    //   break;

    case 'thumbnail_cropped':
      $img_width = 96;
      $img_height = 96;
      break;

    default:
      $img_width = 'default';
      $img_height = 'default';
      break;

  }

  // Set responsive fallback image attributes for width, height, fetchpriority.
  if (!($img_width == 'default' || $img_height == 'default')) {
    $variables['img_element']['#attributes']['width'] = $img_width;
    $variables['img_element']['#attributes']['height'] = $img_height;
    if ($style_id == 'banner') {
      $variables['img_element']['#attributes']['fetchpriority'] = 'high';
    }
  }
}
