<?php

$GLOBALS['TL_DCA']['tl_module']['palettes']['__selector__'][] = 'seasonMode';

$GLOBALS['TL_DCA']['tl_module']['palettes']['season_calendar'] =
    '{title_legend},name,headline,type;{config_legend},seasonMode;{protected_legend:hide},protected;{expert_legend:hide},guests,cssID';

$GLOBALS['TL_DCA']['tl_module']['subpalettes']['seasonMode_selection'] = 'seasonItems';
$GLOBALS['TL_DCA']['tl_module']['subpalettes']['seasonMode_single'] = 'seasonItem';

$GLOBALS['TL_DCA']['tl_module']['fields']['seasonMode'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['seasonMode'],
    'inputType' => 'select',
    'options' => ['all', 'selection', 'single'],
    'reference' => &$GLOBALS['TL_LANG']['tl_module']['seasonModeOptions'],
    'eval' => [
        'mandatory' => true,
        'submitOnChange' => true,
        'tl_class' => 'w50',
        'includeBlankOption' => false,
    ],
    'sql' => "varchar(16) NOT NULL default 'all'",
];

$GLOBALS['TL_DCA']['tl_module']['fields']['seasonItems'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['seasonItems'],
    'inputType' => 'checkboxWizard',
    'foreignKey' => 'tl_season_item.title',
    'eval' => [
        'multiple' => true,
        'tl_class' => 'clr',
    ],
    'sql' => 'blob NULL',
];

$GLOBALS['TL_DCA']['tl_module']['fields']['seasonItem'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['seasonItem'],
    'inputType' => 'select',
    'foreignKey' => 'tl_season_item.title',
    'eval' => [
        'includeBlankOption' => true,
        'chosen' => true,
        'tl_class' => 'w50',
    ],
    'sql' => "int(10) unsigned NOT NULL default 0",
];