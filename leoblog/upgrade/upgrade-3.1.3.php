<?php
/**
 * 2007-2015 Leotheme
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License (AFL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/afl-3.0.php
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 *  @author    leotheme <leotheme@gmail.com>
 *  @copyright 2007-2015 Leotheme
 *  @license   http://leotheme.com - prestashop template provider
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * 3.1.3:
 *  - Add the experimental `test` column to leoblog_blog.
 */
function upgrade_module_3_1_3($module)
{
    $db = Db::getInstance();
    $table = _DB_PREFIX_.'leoblog_blog';

    // Add `test` column if it does not exist yet.
    $has_test = (int)$db->getValue('SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = "'._DB_NAME_.'"
        AND TABLE_NAME = "'.$table.'"
        AND COLUMN_NAME = "test"');
    if ($has_test < 1) {
        $db->execute('ALTER TABLE `'.$table.'` ADD `test` varchar(255) DEFAULT NULL');
    }

    unset($module);
    return true;
}
