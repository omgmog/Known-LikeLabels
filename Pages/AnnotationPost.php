<?php

/**
 * Override annotation post to use configurable labels
 */

namespace IdnoPlugins\LikeLabels\Pages {

    use Idno\Common\Entity;

    class AnnotationPost extends \Idno\Common\Page
    {
        function getContent()
        {
            $this->forward($_SERVER['HTTP_REFERER']);
        }

        function postContent()
        {
            $this->createGatekeeper();

            if ($this->xhr) {
                \Idno\Core\Idno::site()->template()->setTemplateType('json');
            }

            $body        = $this->getInput('body');
            $object_uuid = $this->getInput('object');
            $type        = $this->getInput('type');
            $user        = \Idno\Core\Idno::site()->session()->currentUser();
            if ($type != 'like') {
                $type = 'reply';
            }

            if ($object = Entity::getByUUID($object_uuid)) {

                $has_liked = false;
                if ($type == 'like') {
                    if ($like_annotations = $object->getAnnotations('like')) {
                        foreach ($like_annotations as $like) {
                            if ($like['owner_url'] == \Idno\Core\Idno::site()->session()->currentUser()->getURL()) {
                                $object->removeAnnotation($like['permalink']);
                                $object->save();
                                $has_liked = true;
                            }
                        }
                    }
                }

                if (!$has_liked) {
                    if ($object->addAnnotation($type, $user->getTitle(), $user->getURL(), $user->getIcon(), $body)) {
                        $object->save();
                    }
                }

                if ($this->xhr) {
                    $likes = $object->countAnnotations('like');

                    \Idno\Core\Idno::site()->template()->__(
                        [
                        'number' => $likes,
                        'text' => "$likes"
                        ]
                    )->drawPage();
                }

                $this->forward($object->getDisplayURL() . '#comments');
            }

            $this->goneContent();
        }
    }
}
