<?php

namespace Tacuarimedia\SeasonCalendarBundle\Controller\FrontendModule;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\Database;
use Contao\ModuleModel;
use Contao\StringUtil;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(
    type: 'season_calendar',
    category: 'miscellaneous',
    template: 'mod_season_calendar',
    renderer: 'forward'
)]
class SeasonCalendarController extends AbstractFrontendModuleController
{
    protected function getResponse(FragmentTemplate $template, ModuleModel $model, Request $request): Response
    {
        $db = Database::getInstance();

        $mode = $model->seasonMode ?: 'all';
        $selectedItems = array_map('intval', StringUtil::deserialize($model->seasonItems, true));
        $selectedItem = (int) ($model->seasonItem ?? 0);

        $items = [];

        switch ($mode) {
            case 'single':
                if ($selectedItem > 0) {
                    $result = $db
                        ->prepare("
                            SELECT *
                            FROM tl_season_item
                            WHERE published=1
                            AND id=?
                            ORDER BY sorting
                        ")
                        ->execute($selectedItem);

                    while ($result->next()) {
                        $items[] = $result->row();
                    }
                }
                break;

            case 'selection':
                if (!empty($selectedItems)) {
                    $placeholders = implode(',', array_fill(0, count($selectedItems), '?'));

                    $result = $db
                        ->prepare("
                            SELECT *
                            FROM tl_season_item
                            WHERE published=1
                            AND id IN ($placeholders)
                            ORDER BY sorting
                        ")
                        ->execute(...$selectedItems);

                    while ($result->next()) {
                        $items[] = $result->row();
                    }
                }
                break;

            case 'all':
            default:
                $result = $db->execute("
                    SELECT *
                    FROM tl_season_item
                    WHERE published=1
                    ORDER BY sorting
                ");

                while ($result->next()) {
                    $items[] = $result->row();
                }
                break;
        }

        $template->set('items', $items);
        $template->set('mode', $mode);

        return $template->getResponse();
    }
}