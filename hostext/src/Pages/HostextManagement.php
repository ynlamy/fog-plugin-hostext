<?php
/**
 * The hostext page.
 *
 * PHP version 5
 *
 * @category HostextManagement
 * @package  FOGProject
 * @author   Yoann LAMY
 * @license  http://opensource.org/licenses/gpl-3.0 GPLv3
 * @link     https://github.com/ynlamy/fog-plugin-hostext
 * @link     https://fogproject.org
 */

namespace FOG\Plugins\Hostext\Pages;

/**
 * The hostext page.
 *
 * @category HostextManagement
 * @package  FOGProject
 * @author   Yoann LAMY
 * @license  http://opensource.org/licenses/gpl-3.0 GPLv3
 * @link     https://github.com/ynlamy/fog-plugin-hostext
 * @link     https://fogproject.org
 */
class HostextManagement extends \FOG\Base\FOGPage
{
    /**
     * The node this page operates on.
     *
     * @var string
     */
    public $node = 'hostext';
    /**
     * Initializes the hostext Page.
     *
     * @param string $name The name to pass with.
     *
     * @return void
     */
    public function __construct($name = '')
    {
        $this->name = 'Host Ext Management';
        parent::__construct($this->name);
        $this->headerData = [
            _('Host Ext Name'),
            _('Host Ext URL'),
            _('Host Ext Variable')
        ];
        $this->attributes = [
            [],
            [],
            []
        ];
    }
    /**
     * Builds the create-form fields (shared by add() and addModal()).
     *
     * @return array
     */
    protected function _addFields()
    {
        $hostext = filter_input(INPUT_POST, 'name');
        $url = filter_input(INPUT_POST, 'url');
        $variable = filter_input(INPUT_POST, 'variable');

        $variableFields = \FOG\Plugins\Hostext\Items\Hostext::variableFields();

        $labelClass = 'col-sm-3 col-form-label';

        return [
            self::makeLabel(
                $labelClass,
                'hostext',
                _('Host Ext Name')
            ) => self::makeInput(
                'form-control hostextinput-name',
                'hostext',
                _('Host Ext Name'),
                'text',
                'hostext',
                $hostext,
                true
            ),
            self::makeLabel(
                $labelClass,
                'url',
                _('Host Ext URL')
            ) => self::makeInput(
                'form-control hostextinput-url',
                'url',
                'https://svc.example.com/index.php?id=',
                'text',
                'url',
                $url,
                true
            ),
            self::makeLabel(
                $labelClass,
                'variable',
                _('Host Ext Variable')
            ) => self::selectForm(
                'variable',
                $variableFields,
                $variable,
                true
            )
        ];
    }
    /**
     * Create new hostext entry.
     *
     * @return void
     */
    public function add()
    {
        $this->renderAddForm(
            'hostext',
            _('Create New Host Ext'),
            'HOSTEXT_ADD_FIELDS',
            'Hostext'
        );
    }
    /**
     * Create new hostext entry.
     *
     * @return void
     */
    public function addModal()
    {
        $this->renderAddModalForm(
            'hostext',
            'HOSTEXT_ADD_FIELDS',
            'Hostext'
        );
    }
    /**
     * Actually create the hostext.
     *
     * @return void
     */
    public function addPost()
    {
        $this->handleAddPost(
            'HOSTEXT',
            'HOSTEXT_ADD',
            _('Host Ext added!'),
            _('Host Ext Create Success'),
            _('Host Ext Create Fail'),
            function (&$serverFault) {
                $hostext = trim(
                    filter_input(INPUT_POST, 'hostext')
                );
                $url = trim(
                    filter_input(INPUT_POST, 'url')
                );
                $variable = trim(
                    filter_input(INPUT_POST, 'variable')
                );
                $exists = (new \FOG\Plugins\Hostext\Managers\HostextManager())
                    ->exists($hostext);
                if ($exists) {
                    throw new \Exception(
                        _('A Host Ext already exists with this name!')
                    );
                }
                $Hostext = (new \FOG\Plugins\Hostext\Items\Hostext())
                    ->set('name', $hostext)
                    ->set('url', $url)
                    ->set('variable', $variable);
                if (!$Hostext->save()) {
                    $serverFault = true;
                    throw new \Exception(_('Add Host Ext failed!'));
                }
                return $Hostext;
            }
        );
    }
    /**
     * Hostext General tab.
     *
     * @return void
     */
    public function hostextGeneral()
    {
        $hostext = (
            filter_input(INPUT_POST, 'hostext') ?:
            $this->obj->get('name')
        );
        $url = (
            filter_input(INPUT_POST, 'url') ?:
            $this->obj->get('url')
        );
        $variable = (
            filter_input(INPUT_POST, 'variable') ?:
            $this->obj->get('variable')
        );

        $variableFields = \FOG\Plugins\Hostext\Items\Hostext::variableFields();

        $labelClass = 'col-sm-3 col-form-label';

        $fields = [
            self::makeLabel(
                $labelClass,
                'hostext',
                _('Host Ext Name')
            ) => self::makeInput(
                'form-control hostextinput-name',
                'hostext',
                _('Host Ext Name'),
                'text',
                'hostext',
                $hostext,
                true
            ),
            self::makeLabel(
                $labelClass,
                'url',
                _('Host Ext URL')
            ) => self::makeInput(
                'form-control hostextinput-url',
                'url',
                _('Host Ext URL'),
                'text',
                'url',
                $url,
                true
            ),
            self::makeLabel(
                $labelClass,
                'variable',
                _('Host Ext Variable')
            ) => self::selectForm(
                'variable',
                $variableFields,
                $variable,
                true
            )
        ];

        $buttons = self::makeButton(
            'general-send',
            _('Update'),
            'btn btn-primary float-end'
        );
        $buttons .= self::makeButton(
            'general-delete',
            _('Delete'),
            'btn btn-danger float-start'
        );

        self::$HookManager->processEvent(
            'HOSTEXT_GENERAL_FIELDS',
            [
                'fields' => &$fields,
                'buttons' => &$buttons,
                'Hostext' => &$this->obj
            ]
        );
        $rendered = self::formFields($fields);
        unset($fields);

        echo self::makeFormTag(
            '',
            'hostext-general-form',
            self::makeTabUpdateURL(
                'hostext-general',
                $this->obj->get('id')
            ),
            'post',
            'application/x-www-form-urlencoded',
            true
        );
        echo '<div class="card">';
        echo '<div class="card-body">';
        echo $rendered;
        echo '</div>';
        echo '<div class="card-footer">';
        echo $buttons;
        echo $this->deleteModal();
        echo '</div>';
        echo '</div>';
        echo '</form>';
    }
    /**
     * Updates the hostext general elements.
     *
     * @return void
     */
    public function hostextGeneralPost()
    {
        self::checkAuthAndCSRF();
        $hostext = trim(
            filter_input(INPUT_POST, 'hostext')
        );
        $url = trim(
            filter_input(INPUT_POST, 'url')
        );
        $variable = trim(
            filter_input(INPUT_POST, 'variable')
        );

        $exists = (new \FOG\Plugins\Hostext\Managers\HostextManager())
            ->exists($hostext);
        if ($hostext != $this->obj->get('name')
            && $exists
        ) {
            throw new \Exception(
                _('A Host Ext already exists with this name!')
            );
        }

        $this->obj
            ->set('name', $hostext)
            ->set('url', $url)
            ->set('variable', $variable);
    }
    /**
     * Present the hostext to edit the page.
     *
     * @return void
     */
    public function edit()
    {
        $tabData = [];

        // General
        $tabData[] = [
            'name' => _('General'),
            'id' => 'hostext-general',
            'generator' => function () {
                $this->hostextGeneral();
            }
        ];
        $this->renderEditTabs($tabData);
    }
    /**
     * Actually update the hostext.
     *
     * @return void
     */
    public function editPost()
    {
        $this->handleEditPost(
            'Hostext',
            'HOSTEXT_EDIT',
            _('Host Ext updated!'),
            _('Host Ext Update Success'),
            _('Host Ext Update Fail'),
            function (&$serverFault) {
                global $tab;
                switch ($tab) {
                    case 'hostext-general':
                        $this->hostextGeneralPost();
                }
                if (!$this->obj->save()) {
                    $serverFault = true;
                    throw new \Exception(_('Host Ext update failed!'));
                }
            }
        );
    }
}