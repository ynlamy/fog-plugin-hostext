<?php
/**
 * Hostext Class handler.
 *
 * PHP version 5
 *
 * @category Hostext
 * @package  FOGProject
 * @author   Yoann LAMY
 * @license  http://opensource.org/licenses/gpl-3.0 GPLv3
 * @link     https://github.com/ynlamy/fog-plugin-hostext
 * @link     https://fogproject.org
 */

namespace FOG\Plugins\Hostext\Items;

/**
 * Hostext Class handler.
 *
 * @category Hostext
 * @package  FOGProject
 * @author   Yoann LAMY
 * @license  http://opensource.org/licenses/gpl-3.0 GPLv3
 * @link     https://github.com/ynlamy/fog-plugin-hostext
 * @link     https://fogproject.org
 */
class Hostext extends \FOG\Base\FOGController
{
    /**
     * The hostext table
     *
     * @var string
     */
    protected $databaseTable = 'hostext';
    /**
     * The hostext table fields and common names
     *
     * @var array
     */
    protected $databaseFields = [
        'id' => 'heId',
        'name' => 'heName',
        'url' => 'heUrl',
        'variable' => 'heVariable'
    ];
    /**
     * The required fields
     *
     * @var array
     */
    protected $databaseFieldsRequired = [
        'name',
        'url',
        'variable'
    ];
    /**
     * Variable field selectable with a friendly name
     *
     * @return array
     */
    public static function variableFields()
    {
        return [
            'name' => _('Host Name'),
            'primac' => _('Primary MAC'),
            'description' => _('Host Description')
        ];
    }
    /**
     * Validate before storing.
     *
     * Every rule here is enforced in the model rather than on the management
     * page because the page is not the only writer: the REST API reaches
     * these same columns
     *
     * @throws Exception
     * @return bool
     */
    public function save()
    {
        $this->set('url', trim((string)$this->get('url')));
        self::assertValidUrl($this->get('url'));

        return parent::save();
    }
    /**
     * Throws unless the url is a full http(s) URL.
     *
     * Public static so the management page can validate a POST before any
     * object exists, and so the model can call it for every other writer.
     *
     * @param string $url the url to check
     *
     * @throws Exception
     * @return void
     */
    public static function assertValidUrl($url)
    {
        $url = trim((string)$url);
        if ('' === $url) {
            throw new \Exception(_('A Host Ext URL is required'));
        }
        if (strlen($url) > 255) {
            // The column is VARCHAR(255); a truncated issuer points nowhere
            // and its discovery fetch fails with no obvious cause.
            throw new \Exception(_('The Host Ext URL is too long'));
        }
        $parts = parse_url($url);
        if (false === $parts || !isset($parts['scheme'], $parts['host'])) {
            throw new \Exception(_('The Host Ext URL must be a full URL'));
        }
        $scheme = strtolower($parts['scheme']);
        if ($scheme !== 'http' && $scheme !== 'https') {
            throw new \Exception(
                _('The Host Ext URL must use http or https')
            );
        }
    }
}