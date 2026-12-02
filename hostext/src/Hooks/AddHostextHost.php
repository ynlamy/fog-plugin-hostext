<?php
/**
 * Shows the external links on the host list and on the host edit page.
 *
 * PHP version 5
 *
 * @category AddHostextHost
 * @package  FOGProject
 * @author   Yoann LAMY
 * @license  http://opensource.org/licenses/gpl-3.0 GPLv3
 * @link     https://github.com/ynlamy/fog-plugin-hostext
 * @link     https://fogproject.org
 */

namespace FOG\Plugins\Hostext\Hooks;

/**
 * Shows the external links on the host pages.
 *
 * @category AddHostextHost
 * @package  FOGProject
 * @author   Yoann LAMY
 * @license  http://opensource.org/licenses/gpl-3.0 GPLv3
 * @link     https://github.com/ynlamy/fog-plugin-hostext
 * @link     https://fogproject.org
 */
class AddHostextHost extends \FOG\Base\Hook
{
    /**
     * The name of this hook.
     *
     * @var string
     */
    public $name = 'AddHostextHost';
    /**
     * The description of this hook.
     *
     * @var string
     */
    public $description = 'Add the Hostext field to Hosts';
    /**
     * The active flag (always true but for posterity)
     *
     * @var bool
     */
    public $active = true;
    /**
     * THe node this hook enacts with.
     *
     * @var string
     */
    public $node = 'hostext';
    /**
     * Initialize object.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        $this->registerInstalled([
            ['CUSTOMIZE_DT_COLUMNS', 'addLinksToHostList'],
            ['HOST_GENERAL_FIELDS', 'addLinksToHostEdit'],
        ]);
    }
    /**
     * Changes the host list with hostext.
     *
     * @param mixed $arguments The arguments to change.
     *
     * @return void
     */
    public function addLinksToHostList($arguments)
    {
        if ($arguments['classname'] != 'host') {
            return;
        }
        $hostexts = \FOG\Router\Route::getList('hostext');
        $arguments['columns'][] = [
            'db' => 'hostName',
            'dt' => 'mainlink',
            'formatter' => function ($d, $row) use ($hostexts) {
                $fields = [
                    'name' => 'hostName',
                    'primac' => 'hmMAC',
                    'description' => 'hostDesc'
                ];
                $link = self::entityLink('host', $row['hostID'], $d);
                foreach ($hostexts as $hostext) {
                    $hostext_field = $fields[$hostext->variable];
                    if (isset($hostext_field) && !empty($row[$hostext_field])) {
                        $link .= ' <a href="'
                            . \Initiator::e(
                                $hostext->url . $row[$hostext_field]
                            )
                            . '" target="_blank" title="'
                            . \Initiator::e($hostext->name)
                            . '"><i class="fas fa-external-link"></i></a>';
                    }
                }
                return $link;
            }
        ];
    }
    /**
     * Changes the host fields with hostext.
     *
     * @param mixed $arguments The arguments to change.
     *
     * @return void
     */
    public function addLinksToHostEdit($arguments)
    {
        global $node;
        if ($node != 'host') {
            return;
        }
        $hostexts = \FOG\Router\Route::getList('hostext');
        $Host = $arguments['Host'];
        $values = [
            'name' => $Host->get('name'),
            'primac' => $Host->get('mac'),
            'description' => $Host->get('description')
        ];
        $links = '';
        foreach ($hostexts as $hostext) {
            if (isset($values[$hostext->variable]) && !empty($values[$hostext->variable])) {
                $links .= '<a href="'
                    . \Initiator::e(
                        $hostext->url . $values[$hostext->variable]
                    )
                    . '" target="_blank" title="'
                    . \Initiator::e($hostext->name)
                    . '"><i class="fas fa-external-link"></i></a> ';
            }
        }
        $field = [
            \FOG\Base\FOGPage::makeLabel(
                'col-sm-3 col-form-label',
                'hostext',
                _('Host Ext')
            ) => $links
        ];
        $after = array_search(
            \FOG\Base\FOGPage::makeLabel(
                'col-sm-3 col-form-label',
                'key',
                _('Host Product Key')
            ),
            array_keys($arguments['fields'])
        );
        $arguments['fields'] = array_slice($arguments['fields'], 0, $after + 1, true)
            + $field
            + array_slice($arguments['fields'], $after + 1, null, true);
    }
}