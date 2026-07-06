<?php

namespace Grav\Theme;

use Grav\Common\Grav;
use Grav\Common\Theme;

class QuarkA11y extends Theme
{
    public static function getSubscribedEvents(): array
    {
        return [
            'onTwigLoader'          => ['onTwigLoader', 0],
            'onTwigInitialized'     => ['onTwigInitialized', 0],
        ];
    }

    public function onTwigLoader(): void
    {
        $theme_paths = Grav::instance()['locator']->findResources('theme://images');
        foreach ($theme_paths as $images_path) {
            $this->grav['twig']->addPath($images_path, 'images');
        }
    }

    public function onTwigInitialized(): void
    {
        $twig = $this->grav['twig'];

        $form_class_variables = [
            'form_button_outer_classes' => 'button-wrapper',
            'form_button_classes' => 'btn',
            'form_errors_classes' => '',
            'form_field_outer_classes' => 'form-group',
            'form_field_outer_label_classes' => 'form-label-wrapper',
            'form_field_label_classes' => 'form-label',
            'form_field_input_classes' => 'form-input',
            'form_field_textarea_classes' => 'form-input',
            'form_field_select_classes' => 'form-select',
            'form_field_radio_classes' => 'form-radio',
            'form_field_checkbox_classes' => 'form-checkbox',
        ];

        if (isset($twig->twig_vars) && is_array($twig->twig_vars)) {
            $twig->twig_vars = array_merge($twig->twig_vars, $form_class_variables);
        } else {
            $twig->twig_vars = $form_class_variables;
        }
    }
}