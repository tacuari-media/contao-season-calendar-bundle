<?php

$GLOBALS['TL_CSS'][] = 'bundles/seasoncalendar/season-calendar.css|static';
$GLOBALS['TL_JAVASCRIPT'][] = 'bundles/seasoncalendar/season-calendar.js|static';

$GLOBALS['BE_MOD']['content']['season_calendar'] = [
    'tables' => ['tl_season_item'],
];