<?php

namespace IdnoPlugins\LikeLabels\Pages {

    class Admin extends \Idno\Common\Page
    {
        function getContent()
        {
            $this->adminGatekeeper();

            $config = \Idno\Core\Idno::site()->config()->likelabels;
            $singular = !empty($config['singular']) ? $config['singular'] : 'like';
            $plural = !empty($config['plural']) ? $config['plural'] : 'likes';

            $t = \Idno\Core\Idno::site()->template();
            $t->__(array(
                'body'  => $t->__(array(
                    'singular' => $singular,
                    'plural' => $plural
                ))->draw('likelabels/admin'),
                'title' => 'Like Labels'
            ))->drawPage();
        }

        function postContent()
        {
            $this->adminGatekeeper();

            $singular = trim($this->getInput('singular'));
            $plural = trim($this->getInput('plural'));

            // Default values if empty
            if (empty($singular)) $singular = 'like';
            if (empty($plural)) $plural = 'likes';

            \Idno\Core\Idno::site()->config()->likelabels = array(
                'singular' => $singular,
                'plural' => $plural
            );
            \Idno\Core\Idno::site()->config()->save();

            $this->forward(\Idno\Core\Idno::site()->config()->getURL() . 'admin/likelabels/');
        }
    }
}
