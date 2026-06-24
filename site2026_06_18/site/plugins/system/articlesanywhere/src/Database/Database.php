<?php
/**
 * @package         Articles Anywhere
 * @version         18.0.2
 * 
 * @author          Peter van Westen <info@regularlabs.com>
 * @link            https://regularlabs.com
 * @copyright       Copyright © 2026 Regular Labs All Rights Reserved
 * @license         GNU General Public License version 2 or later
 */

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Database;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseDriver as JDatabaseDriver;
use Joomla\Database\DatabaseFactory as JDatabaseFactory;
use Joomla\Database\QueryInterface as JQueryInterface;
use RegularLabs\Library\Cache as RL_Cache;
use RegularLabs\Library\DB as RL_DB;
use RegularLabs\Plugin\System\ArticlesAnywhere\Config\Params;
use RegularLabs\Plugin\System\ArticlesAnywhere\Debug\Trace;

class Database
{
    public $name;
    public $settings;
    /**
     * @var JDatabaseDriver
     */
    private $db;

    public function __construct($name = '')
    {
        $this->name = $name;
        $this->db = $this->get();
    }

    /**
     * @return JDatabaseDriver|null
     */
    public function get()
    {
        if ( ! is_null($this->db))
        {
            return $this->db;
        }

            $this->db = RL_DB::get();

            return $this->db;
    }

    public function getResults(
        string|JQueryInterface $query,
        string                 $return_type = 'column',
        bool                   $allow_caching = true,
        mixed                  $attribute = null
    ): mixed
    {
        $query_cache_id = '';
        $params         = Params::get();

        if ($allow_caching)
        {
            $force_caching = (int) $params->use_query_cache === 2;

            $query_cache_id = [
                __METHOD__, $this->name, $return_type, $attribute, self::getQueryCacheString($query),
            ];

            $cache = (new RL_Cache($query_cache_id));

            if ($params->use_query_cache)
            {
                $cache->useFiles(
                    DB::getQueryTime(),
                    $force_caching
                );
            }
        }

        if ($allow_caching && $cache->exists())
        {
            return $cache->get();
        }

        $method = 'load' . ucfirst($return_type);

        $use_query_log_cache = $allow_caching && $params->use_query_comments && $params->use_query_log_cache;

        if (JDEBUG || $params->use_query_comments)
        {
            $backtrace = DB::getQueryComment();
        }

        if ($use_query_log_cache)
        {
            $query_cache = ''
                . "\n\n" . 'QUERY:' . "\n==========\n" . trim((string) $query)
                . "\n\n" . 'METHOD: ' . "\n==========\n" . $method
                . "\n\n" . 'BACKTRACE:' . "\n==========\n" . str_replace(' => ', "\n", $backtrace)
                . "\n\n";
        }

        $trace_query = trim((string) $query);

        if (JDEBUG || $params->use_query_comments)
        {
            $query->select(
                $this->db->quote($backtrace) . ' as ' . $this->db->quote('query_comment')
            );
        }


        $query_started = microtime(true);

        $result = $attribute
            ? $this->db->setQuery($query)->$method($attribute)
            : $this->db->setQuery($query)->$method();

        Trace::add('db.query', [
            'database'    => $this->name ?: 'default',
            'return_type' => $return_type,
            'method'      => $method,
            'time_ms'     => round((microtime(true) - $query_started) * 1000, 3),
            'query'       => $trace_query,
        ]);

        if ( ! $allow_caching)
        {
            return $result;
        }

        if ($use_query_log_cache)
        {
            (new RL_Cache($query_cache_id, 'regularlabs_query'))
                ->useFiles(
                    DB::getQueryTime() * 60,
                    true
                )
                ->set($query_cache);
        }

        return $cache->set($result);
    }

    public function getSetting($name)
    {
    }

    public function getSettings()
    {
    }

    private static function getQueryCacheString($query)
    {
        $nowDate = DB::getNowDate();
        $query   = (string) $query;

        $query = str_replace($nowDate, '??', $query);

        return $query;
    }
}
