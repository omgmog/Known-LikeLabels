<?php

namespace IdnoPlugins\LikeLabels {

    class Main extends \Idno\Common\Plugin
    {
        function registerPages()
        {
            // Override the default annotation post handler
            \Idno\Core\Idno::site()->routes()->addRoute('/annotation/post/?', '\IdnoPlugins\LikeLabels\Pages\AnnotationPost');

            // Admin settings page
            \Idno\Core\Idno::site()->routes()->addRoute('admin/likelabels/?', '\IdnoPlugins\LikeLabels\Pages\Admin');

            // Add to admin menu
            \Idno\Core\Idno::site()->template()->extendTemplate('admin/menu/items', 'likelabels/admin/menu');
        }

        /**
         * Get the singular label (default: "like")
         */
        static function getSingular()
        {
            $config = \Idno\Core\Idno::site()->config()->likelabels;
            return !empty($config['singular']) ? $config['singular'] : 'like';
        }

        /**
         * Get the plural label (default: "likes")
         */
        static function getPlural()
        {
            $config = \Idno\Core\Idno::site()->config()->likelabels;
            return !empty($config['plural']) ? $config['plural'] : 'likes';
        }
    }
}
