<?php

return array(
    'icon' => 'fa-sign-in',
    'client_tabs' => array(
        'user_sessions-tab' => array('view' => 'user_sessions_tab', 'i18n' => 'user_sessions.clienttab'),
    ),
    'listings' => array(
        'user_sessions' => array('view' => 'user_sessions_listing', 'i18n' => 'user_sessions.clienttab'),
        'user_sessions_count' => array(
            'view' => 'user_sessions_count_listing',
            'i18n' => 'user_sessions.clienttab_count',
            'icon' => 'fa-list-ol',
        ),
    ),
    'widgets' => array(
        'user_sessions_event_count' => array('view' => 'user_sessions_event_count_widget', 'i18n' => 'user_sessions.event_count'),
    ),
);