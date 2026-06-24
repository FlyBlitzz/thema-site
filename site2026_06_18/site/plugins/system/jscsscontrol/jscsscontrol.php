<?php

/**
 * @copyright
 * @package     JS CSS Control - JCC for Joomla! 3.x
 * @author      Viktor Vogel <admin@kubik-rubik.de>
 * @version     3.3.0-FREE - 2020-06-14
 * @link        https://kubik-rubik.de/jcc-js-css-control
 *
 * @license     GNU/GPL
 *  This program is free software: you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation, either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  You should have received a copy of the GNU General Public License
 *  along with this program. If not, see <http://www.gnu.org/licenses/>.
 */
defined('_JEXEC') || die('Restricted access');

use Joomla\CMS\{Plugin\CMSPlugin, Uri\Uri, Factory, Language\Text, Router\Router, Input\Input};

class PlgSystemJsCssControl extends CMSPlugin
{
    /**
     * @var $request Input
     * @since 3.3.0-FREE
     */
    protected $request;

    /**
     * @var bool $debug
     * @since 3.3.0-FREE
     */
    protected $debug = false;

    /**
     * @var bool $execute
     * @since 3.3.0-FREE
     */
    protected $execute = true;

    /**
     * @var array $debugJs
     * @since 3.3.0-FREE
     */
    protected $debugJs = [];

    /**
     * @var array $debugCss
     * @since 3.3.0-FREE
     */
    protected $debugCss = [];

    /**
     * @var array $excludeJsFiles
     * @since 3.3.0-FREE
     */
    protected $excludeJsFiles = [];

    /**
     * @var array $excludeCssFiles
     * @since 3.3.0-FREE
     */
    protected $excludeCssFiles = [];

    /**
     * @var array $excludedFiles
     * @since 3.3.0-FREE
     */
    protected $excludedFiles = [];

    /**
     * @var bool $autoloadLanguage
     * @since 3.3.0-FREE
     */
    protected $autoloadLanguage = true;

    /**
     * PlgSystemJsCssControl constructor.
     *
     * @param object $subject
     * @param array  $config
     *
     * @throws Exception
     * @since 3.3.0-FREE
     */
    function __construct(object &$subject, array $config)
    {
        parent::__construct($subject, $config);

        if ((bool)$this->params->get('executeAdmin', false) === false) {
            if (Factory::getApplication()->isClient('administrator')) {
                $this->execute = false;
            }
        }

        $this->debug = (bool)$this->params->get('debug', false);
    }

    /**
     * Does the first check before the head section is compiled
     *
     * @throws Exception
     * @since 3.3.0-FREE
     */
    public function onBeforeCompileHead()
    {
        if ($this->execute) {
            $document = Factory::getDocument();
            $this->request = Factory::getApplication()->input;
            $jsRules = (object)$this->params->get('jsRules');

            if (!empty($jsRules)) {
                $this->excludeJsFiles = $this->getFilesToExclude($jsRules);
            }

            $removeJcaption = (bool)$this->params->get('removeJcaption', false);

            if ($removeJcaption) {
                $this->excludeJsFiles[] = 'media/system/js/caption.js';
            }

            if (!empty($this->excludeJsFiles)) {
                $loadedFilesJs = $document->_scripts;
                $document->_scripts = $this->excludeFilesOnBeforeCompileHead($this->excludeJsFiles, $loadedFilesJs);
            }

            $cssRules = (object)$this->params->get('cssRules');

            if (!empty($cssRules)) {
                $this->excludeCssFiles = $this->getFilesToExclude($cssRules);
            }

            if (!empty($this->excludeCssFiles)) {
                $loadedFilesCss = $document->_styleSheets;
                $document->_styleSheets = $this->excludeFilesOnBeforeCompileHead($this->excludeCssFiles, $loadedFilesCss);
            }

            if ($this->debug) {
                Factory::getApplication()->enqueueMessage('PLG_SYSTEM_JSCSSCONTROL_DEBUGOUTPUTPLACEHOLDER');

                if (!empty($loadedFilesJs)) {
                    $this->debugJs = array_keys($loadedFilesJs);
                }

                if (!empty($loadedFilesCss)) {
                    $this->debugCss = array_keys($loadedFilesCss);
                }

                $cssRules = '.jcc-summary{font-weight: bolder;}.jcc-loaded{color: green;}.jcc-excluded{color: red;}';

                Factory::getDocument()->addStyleDeclaration($cssRules);
            }
        }
    }

    /**
     * Gets all files which have to be excluded on the loaded page
     *
     * @param object $data Data which were entered from the user in the settings of the plugin
     *
     * @return array $exclude_files Filtered array with all files which have to be excluded on the called page
     * @since 3.3.0-FREE
     */
    private function getFilesToExclude($data): array
    {
        $excludeFiles = [];

        if (!empty($data)) {
            foreach ($data as $item) {
                if (!empty($item->execution)) {
                    if (!$this->checkExecutionStatus($item->execution, $item->toggle)) {
                        continue;
                    }
                }

                if (empty($item->file)) {
                    continue;
                }

                $excludeFiles[] = $item->file;
            }
        }

        return $excludeFiles;
    }

    /**
     * Checks entered parameters whether the file has to be excluded on the specific page
     *
     * @param string $parameters Parameters of a specific page retrieved from the debug mode
     * @param bool   $toggle     Toggle flag to flip the execution logic
     *
     * @return bool
     * @since 3.3.0-FREE
     */
    private function checkExecutionStatus(string $parameters, bool $toggle = false): bool
    {
        $return = true;
        $parametersArray = array_map('trim', explode(',', $parameters));

        foreach ($parametersArray as $parameter) {
            $parameterArray = array_map('trim', explode('=', $parameter));

            if (empty($parameterArray[1]) || $this->request->get($parameterArray[0], '', 'raw') != $parameterArray[1]) {
                $return = false;
                break;
            }
        }

        if ($toggle) {
            $return = !$return;
        }

        return $return;
    }

    /**
     * Excludes the files from being loaded before head section is compiled - OnBeforeCompileHead
     *
     * @param array $excludeFiles Files which have to be excluded
     * @param array $loadedFiles  All files which were loaded
     *
     * @return array
     * @since 3.3.0-FREE
     */
    private function excludeFilesOnBeforeCompileHead(array &$excludeFiles, array $loadedFiles): array
    {
        $loadedFilesKeys = array_keys($loadedFiles);

        foreach ($loadedFilesKeys as $loadedFile) {
            foreach ($excludeFiles as $excludeFile) {
                if (preg_match('@' . preg_quote($excludeFile) . '@', $loadedFile)) {
                    unset($loadedFiles[$loadedFile]);
                    $this->excludedFiles[] = $loadedFile;
                    break;
                }
            }
        }

        return $loadedFiles;
    }

    /**
     * Checks the output to remove also files from the template and other extensions directly from the HTML output code
     *
     * @throws Exception
     * @since 3.3.0-FREE
     */
    public function onAfterRender()
    {
        if (!empty($this->execute)) {
            $body = Factory::getApplication()->getBody();
            $jsPattern = '@<script[^>]*src=["|\']([^>]*\.js)(\?[^>]*)?["|\'][^>]*/?>.*</script>@isU';

            if (!empty($this->excludeJsFiles)) {
                $this->excludeFilesOnAfterRender($body, $this->excludeJsFiles, $jsPattern);
            }

            $cssPattern = '@<link[^>]*href=["|\']([^>]*\.css)(\?[^>]*)?["|\'][^>]*/?>@isU';

            if (!empty($this->excludeCssFiles)) {
                $this->excludeFilesOnAfterRender($body, $this->excludeCssFiles, $cssPattern);
            }

            $removeJcaption = (bool)$this->params->get('removeJcaption', false);

            if ($removeJcaption) {
                $jcaptionPattern = '@jQuery\(window\)\.on\(\'load\',\s*function\(\)\s*{\s*\n?\s*new JCaption\(\'img\.caption\'\);.*}\);@isU';
                $this->removeInlineJavaScript($body, $jcaptionPattern);
            }

            $removeTooltip = (bool)$this->params->get('removeTooltip', false);

            if ($removeTooltip) {
                $tooltipPattern = '@jQuery\(function\(\$\){\s*initTooltips\(\).*\.hasTooltip.*\.tooltip\({.*}\);}\s}\);@isU';
                $this->removeInlineJavaScript($body, $tooltipPattern);
            }

            if ($this->debug) {
                preg_match_all($jsPattern, $body, $matchesJs);
                preg_match_all($cssPattern, $body, $matchesCss);

                $debugJsFiles = array_unique(array_merge($this->debugJs, $matchesJs[1]));
                $debugCssFiles = array_unique(array_merge($this->debugCss, $matchesCss[1]));
                $debugOutputList = Text::_('PLG_SYSTEM_JSCSSCONTROL_DEBUGOUTPUT_NOFILES');

                if (!empty($debugJsFiles) || !empty($debugCssFiles)) {
                    $debugOutputList = '';

                    if (!empty($debugJsFiles)) {
                        $debugOutputList .= $this->createDebugParametersOutput($debugJsFiles, 'js');
                    }

                    if (!empty($debugCssFiles)) {
                        $debugOutputList .= $this->createDebugParametersOutput($debugCssFiles, 'css');
                    }
                }

                $debugOutputParameters = $this->getDebugInformation();
                $body = str_replace('PLG_SYSTEM_JSCSSCONTROL_DEBUGOUTPUTPLACEHOLDER', Text::sprintf('PLG_SYSTEM_JSCSSCONTROL_DEBUGOUTPUT', $debugOutputParameters, $debugOutputList), $body);
            }

            Factory::getApplication()->setBody($body);
        }
    }

    /**
     * Excludes the files from being loaded after output was rendered - OnAfterRender
     *
     * @param string $body         The whole output after everything is loaded
     * @param array  $excludeFiles Files which should be excluded
     * @param string $pattern      All found files in the output string
     *
     * @since 3.3.0-FREE
     */
    private function excludeFilesOnAfterRender(string &$body, array &$excludeFiles, string $pattern)
    {
        preg_match_all($pattern, $body, $matches);

        foreach ($matches[0] as $key => $match) {
            foreach ($excludeFiles as $excludeFile) {
                if (preg_match('@' . preg_quote($excludeFile) . '@', $match)) {
                    $body = str_replace($match, '', $body);
                    $this->excludedFiles[] = $matches[1][$key];
                    break;
                }
            }
        }
    }

    /**
     * Removes inline Javascript code from being loaded - onAfterRender
     *
     * @param string $body    The whole output after everything is loaded
     * @param string $pattern Pattern of the JavaScript code which has to be removed
     *
     * @since 3.3.0-FREE
     */
    private function removeInlineJavaScript(string &$body, string $pattern)
    {
        preg_match($pattern, $body, $match);

        if (!empty($match[0])) {
            $body = str_replace($match[0], '', $body);
        }
    }

    /**
     * Creates the output with all files and their sizes for the debug mode
     *
     * @param array  $debugFiles
     * @param string $type
     *
     * @return string
     * @since 3.3.0-FREE
     */
    private function createDebugParametersOutput(array $debugFiles, string $type): string
    {
        $debugOutputArray = [];
        $sizeTotal = 0;
        $sizeLoaded = 0;
        $sizeExcluded = 0;

        foreach ($debugFiles as $debugFile) {
            $debugFilePath = $debugFile;

            // Check and adjust the path to the file to get the correct size
            if (strpos($debugFile, Uri::root()) !== false) {
                $debugFilePath = str_replace(Uri::root(), '', $debugFile);
            } elseif (strpos($debugFile, Uri::root(true)) !== false) {
                $debugFilePath = str_replace(Uri::root(true), '', $debugFile);
            }

            if (substr($debugFilePath, 0, 1) != '/' && substr($debugFilePath, 0, 4) != 'http') {
                $debugFilePath = '/' . $debugFilePath;
            }

            if (stripos($debugFilePath, '?') !== false) {
                $debugFilePath = preg_replace('@\?.*$@isU', '', $debugFilePath);
            }

            $sizeRaw = 0;

            if (substr($debugFilePath, 0, 4) != 'http' && file_exists(JPATH_ROOT . $debugFilePath)) {
                $sizeRaw = @filesize(JPATH_ROOT . $debugFilePath) / 1024;
            }

            $sizeTotal += $sizeRaw;

            if (!in_array($debugFile, $this->excludedFiles)) {
                $debugOutputArray[] = '<span class="jcc-loaded">' . $debugFile . ' - ' . $this->formatSizeKb($sizeRaw) . '</span>';
                $sizeLoaded += $sizeRaw;

                continue;
            }

            $debugOutputArray[] = '<span class="jcc-excluded">' . $debugFile . ' - ' . $this->formatSizeKb($sizeRaw) . '</span>';
            $sizeExcluded += $sizeRaw;
            unset($this->excludedFiles[array_search($debugFile, $this->excludedFiles)]);
        }

        return '<p class="jcc-summary">' . Text::sprintf('PLG_SYSTEM_JSCSSCONTROL_DEBUGOUTPUT_SUMMARY', strtoupper($type), count($debugOutputArray), $this->formatSizeKb($sizeTotal), '<span class="jcc-excluded">' . $this->formatSizeKb($sizeExcluded) . '</span>', '<span class="jcc-loaded">' . $this->formatSizeKb($sizeLoaded) . '</span>') . '</p><pre><code>' . implode('<br />', $debugOutputArray) . '</code></pre>';
    }

    /**
     * Formats the size to 2 decimals and add string _KB
     *
     * @param float $size
     *
     * @return string
     * @since 3.3.0-FREE
     */
    private function formatSizeKb(float $size): string
    {
        return number_format($size, 2, ',', '.') . ' KB';
    }

    /**
     * Generates parameter information for the debug mode
     *
     * @return string String with all needed information of the called page
     * @throws Exception
     * @since 3.3.0-FREE
     */
    private function getDebugInformation(): string
    {
        $debugOutput = '';
        $debugArray = $this->getDebugUriParameters();

        if (!empty($debugArray)) {
            $debugOutput = [];

            foreach ($debugArray as $key => $value) {
                if (!empty($value)) {
                    $debugOutput[] = $key . '=' . $value;
                }
            }

            $debugOutput = implode(',', $debugOutput);
        }

        return $debugOutput;
    }

    /**
     * Gets URI parameters of the loaded page for the debug mode
     *
     * @return array
     * @throws Exception
     * @since 3.3.0-FREE
     */
    private function getDebugUriParameters(): array
    {
        $uri = Uri::getInstance();

        if (Factory::getApplication()->isClient('site')) {
            return array_filter(Router::getInstance('site')->parse($uri));
        }

        $uriQuery = array_filter($uri->getQuery(true));

        if (!empty($uriQuery)) {
            return $uriQuery;
        }

        $debugArray = [];
        $debugArray['option'] = $this->request->getWord('option');
        $debugArray['view'] = $this->request->getWord('view');
        $debugArray['layout'] = $this->request->getWord('layout');
        $debugArray['extension_id'] = $this->request->getInt('extension_id');

        return array_filter($debugArray);
    }
}
