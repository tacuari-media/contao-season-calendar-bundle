<?php

use Contao\Backend;
use Contao\DataContainer;
use Contao\Database;
use Contao\DC_Table;
use Contao\Image;
use Contao\StringUtil;

$GLOBALS['TL_DCA']['tl_season_item'] = [
    'config' => [
        'dataContainer' => DC_Table::class,
        'enableVersioning' => true,
        'sql' => [
            'keys' => [
                'id' => 'primary',
                'alias' => 'index',
                'published' => 'index',
                'featured' => 'index',
            ],
        ],
        'onload_callback' => [
            ['tl_season_item', 'checkPermission'],
        ],
    ],

    'list' => [
        'sorting' => [
            'mode' => 1,
            'fields' => ['sorting'],
            'flag' => 1,
            'panelLayout' => 'filter;search,limit',
        ],
        'label' => [
            'fields' => ['title', 'dateStart', 'dateEnd', 'published'],
            'showColumns' => true,
            'label_callback' => ['tl_season_item', 'generateLabel'],
        ],
        'global_operations' => [
            'all' => [
                'href' => 'act=select',
                'class' => 'header_edit_all',
                'attributes' => 'onclick="Backend.getScrollOffset()" accesskey="e"',
            ],
        ],
        'operations' => [
            'edit' => [
                'href' => 'act=edit',
                'icon' => 'edit.svg',
            ],
            'copy' => [
                'href' => 'act=copy',
                'icon' => 'copy.svg',
            ],
            'cut' => [
                'href' => 'act=paste&amp;mode=cut',
                'icon' => 'cut.svg',
            ],
            'delete' => [
                'href' => 'act=delete',
                'icon' => 'delete.svg',
                'attributes' => 'onclick="if(!confirm(\'' . addslashes($GLOBALS['TL_LANG']['MSC']['deleteConfirm'] ?? 'Eintrag löschen?') . '\'))return false;Backend.getScrollOffset()"',
            ],
            'toggle' => [
                'href' => 'act=toggle&amp;field=published',
                'icon' => 'visible.svg',
                'button_callback' => ['tl_season_item', 'toggleIcon'],
            ],
            'show' => [
                'href' => 'act=show',
                'icon' => 'show.svg',
            ],
        ],
    ],

    'palettes' => [
        'default' => '
            {title_legend},title,alias,subline;
            {date_legend},dateStart,dateEnd;
            {content_legend},teaser,description;
            {design_legend},barColor,textColor,image;
            {settings_legend},featured,published
        ',
    ],

    'fields' => [
        'id' => [
            'sql' => "int(10) unsigned NOT NULL auto_increment",
        ],

        'tstamp' => [
            'sql' => "int(10) unsigned NOT NULL default 0",
        ],

        'sorting' => [
            'sql' => "int(10) unsigned NOT NULL default 0",
        ],

        'title' => [
            'label' => &$GLOBALS['TL_LANG']['tl_season_item']['title'],
            'inputType' => 'text',
            'search' => true,
            'sorting' => true,
            'flag' => 1,
            'eval' => ['mandatory' => true, 'maxlength' => 255, 'tl_class' => 'w50'],
            'sql' => "varchar(255) NOT NULL default ''",
        ],

        'alias' => [
            'label' => &$GLOBALS['TL_LANG']['tl_season_item']['alias'],
            'inputType' => 'text',
            'search' => true,
            'eval' => ['rgxp' => 'alias', 'unique' => true, 'maxlength' => 128, 'tl_class' => 'w50'],
            'save_callback' => [
                ['tl_season_item', 'generateAlias'],
            ],
            'sql' => "varchar(128) NOT NULL default ''",
        ],

        'subline' => [
            'label' => &$GLOBALS['TL_LANG']['tl_season_item']['subline'],
            'inputType' => 'text',
            'search' => true,
            'eval' => ['maxlength' => 255, 'tl_class' => 'clr long'],
            'sql' => "varchar(255) NOT NULL default ''",
        ],

        'dateStart' => [
            'label' => &$GLOBALS['TL_LANG']['tl_season_item']['dateStart'],
            'inputType' => 'text',
            'sorting' => true,
            'flag' => 6,
            'eval' => ['rgxp' => 'date', 'datepicker' => true, 'mandatory' => true, 'tl_class' => 'w50 wizard'],
            'sql' => "int(10) unsigned NOT NULL default 0",
        ],

        'dateEnd' => [
            'label' => &$GLOBALS['TL_LANG']['tl_season_item']['dateEnd'],
            'inputType' => 'text',
            'sorting' => true,
            'flag' => 6,
            'eval' => ['rgxp' => 'date', 'datepicker' => true, 'mandatory' => true, 'tl_class' => 'w50 wizard'],
            'sql' => "int(10) unsigned NOT NULL default 0",
        ],

        'teaser' => [
            'label' => &$GLOBALS['TL_LANG']['tl_season_item']['teaser'],
            'inputType' => 'textarea',
            'search' => true,
            'eval' => ['maxlength' => 1000, 'rows' => 3, 'tl_class' => 'clr'],
            'sql' => "text NULL",
        ],

        'description' => [
            'label' => &$GLOBALS['TL_LANG']['tl_season_item']['description'],
            'inputType' => 'textarea',
            'search' => true,
            'eval' => ['rte' => 'tinyMCE', 'tl_class' => 'clr'],
            'sql' => "mediumtext NULL",
        ],

        'barColor' => [
            'label' => &$GLOBALS['TL_LANG']['tl_season_item']['barColor'],
            'inputType' => 'text',
            'eval' => [
                'maxlength' => 16,
                'colorpicker' => true,
                'isHexColor' => true,
                'decodeEntities' => true,
                'tl_class' => 'w50 wizard',
                'placeholder' => '#5d8f2f',
            ],
            'sql' => "varchar(16) NOT NULL default ''",
        ],

        'textColor' => [
            'label' => &$GLOBALS['TL_LANG']['tl_season_item']['textColor'],
            'inputType' => 'text',
            'eval' => [
                'maxlength' => 16,
                'colorpicker' => true,
                'isHexColor' => true,
                'decodeEntities' => true,
                'tl_class' => 'w50 wizard',
                'placeholder' => '#1f1f1f',
            ],
            'sql' => "varchar(16) NOT NULL default ''",
        ],

        'image' => [
            'label' => &$GLOBALS['TL_LANG']['tl_season_item']['image'],
            'inputType' => 'fileTree',
            'eval' => [
                'filesOnly' => true,
                'fieldType' => 'radio',
                'extensions' => 'jpg,jpeg,png,webp,svg',
                'tl_class' => 'clr',
            ],
            'sql' => "binary(16) NULL",
        ],

        'featured' => [
            'label' => &$GLOBALS['TL_LANG']['tl_season_item']['featured'],
            'inputType' => 'checkbox',
            'filter' => true,
            'eval' => ['tl_class' => 'w50 m12'],
            'sql' => "char(1) NOT NULL default ''",
        ],

        'published' => [
            'label' => &$GLOBALS['TL_LANG']['tl_season_item']['published'],
            'inputType' => 'checkbox',
            'filter' => true,
            'toggle' => true,
            'eval' => ['doNotCopy' => true, 'tl_class' => 'w50 m12'],
            'sql' => "char(1) NOT NULL default ''",
        ],
    ],
];

class tl_season_item extends Backend
{
    public function checkPermission(): void
    {
    }

    public function generateAlias($value, DataContainer $dc)
    {
        $autoAlias = false;

        if ($value === '') {
            $autoAlias = true;
            $value = StringUtil::generateAlias($dc->activeRecord->title ?? '');
        }

        $objAlias = Database::getInstance()
            ->prepare("SELECT id FROM tl_season_item WHERE alias=? AND id!=?")
            ->execute($value, $dc->id);

        if ($objAlias->numRows > 0) {
            if ($autoAlias) {
                $value .= '-' . $dc->id;
            } else {
                throw new RuntimeException(sprintf($GLOBALS['TL_LANG']['ERR']['aliasExists'] ?? 'Alias existiert bereits: %s', $value));
            }
        }

        return $value;
    }

    public function generateLabel(array $row, string $label, DataContainer $dc = null, array $args = []): string
    {
        $dateFormat = $GLOBALS['TL_CONFIG']['dateFormat'] ?? 'd.m.Y';

        $start = !empty($row['dateStart']) ? date($dateFormat, (int) $row['dateStart']) : '-';
        $end = !empty($row['dateEnd']) ? date($dateFormat, (int) $row['dateEnd']) : '-';
        $color = $row['barColor'] ?: '#999999';
        $published = !empty($row['published']) ? '●' : '○';
        $publishedColor = !empty($row['published']) ? '#2e7d32' : '#999999';

        return sprintf(
            '<span style="display:inline-block;width:12px;height:12px;border-radius:50%%;background:%s;margin-right:8px;vertical-align:middle;"></span>%s <span style="color:#777;padding-left:8px;">%s–%s</span> <span style="color:%s;padding-left:8px;">%s</span>',
            StringUtil::specialchars($color),
            StringUtil::specialchars($row['title']),
            StringUtil::specialchars($start),
            StringUtil::specialchars($end),
            $publishedColor,
            $published
        );
    }

    public function toggleIcon(array $row, string $href, string $label, string $title, string $icon, string $attributes): string
    {
        $href .= '&amp;id=' . $row['id'];

        if (empty($row['published'])) {
            $icon = 'invisible.svg';
        }

        return '<a href="' . $this->addToUrl($href) . '" title="' . StringUtil::specialchars($title) . '"' . $attributes . '>'
            . Image::getHtml($icon, $label)
            . '</a>';
    }
}