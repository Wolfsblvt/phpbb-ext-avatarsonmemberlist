<?php

namespace wolfsblvt\avatarsonmemberlist\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
    /** @var \phpbb\user */
    protected $user;

    public function __construct(\phpbb\user $user)
    {
        $this->user = $user;
    }

    public static function getSubscribedEvents()
    {
        return ['core.memberlist_modify_template_vars' => 'respect_avatar_preference'];
    }

    /**
     * Tell the member list templates whether this viewer wants to see avatars,
     * using the same preference the topic view honours.
     *
     * @param \phpbb\event\data $event
     */
    public function respect_avatar_preference($event)
    {
        $template_vars = $event['template_vars'];
        $template_vars['S_AVATARSONMEMBERLIST'] = (bool) $this->user->optionget('viewavatars');
        $event['template_vars'] = $template_vars;
    }
}
