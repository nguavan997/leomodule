<?php
/**
* 2007-2018 PrestaShop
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
*  @author    PrestaShop SA <contact@prestashop.com>
*  @copyright 2007-2018 PrestaShop SA
*  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*/

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * 3.1.2:
 *  - Add the new `title` and `image_caption` lang columns to leoblog_blog_lang.
 *  - Migrate legacy data directly in the database: move `meta_title` into the
 *    new `title` column and clear `meta_title` for rows that have no title yet.
 */
function upgrade_module_3_1_2($module)
{
    $db = Db::getInstance();
    $table = _DB_PREFIX_.'leoblog_blog_lang';

    // Add `title` column if it does not exist yet.
    $has_title = (int)$db->getValue('SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = "'._DB_NAME_.'"
        AND TABLE_NAME = "'.$table.'"
        AND COLUMN_NAME = "title"');
    if ($has_title < 1) {
        $db->execute('ALTER TABLE `'.$table.'` ADD `title` varchar(255) NOT NULL');
    }

    // Add `image_caption` column if it does not exist yet.
    $has_caption = (int)$db->getValue('SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = "'._DB_NAME_.'"
        AND TABLE_NAME = "'.$table.'"
        AND COLUMN_NAME = "image_caption"');
    if ($has_caption < 1) {
        $db->execute('ALTER TABLE `'.$table.'` ADD `image_caption` varchar(255) NULL');
    }

    // Migrate legacy titles directly in the database (no per-object loop):
    // copy meta_title into title and clear meta_title where title is still empty.
    $db->execute('UPDATE `'.$table.'`
        SET `title` = `meta_title`, `meta_title` = \'\'
        WHERE (`title` IS NULL OR `title` = \'\') AND `meta_title` <> \'\'');

    unset($module);
    return true;
}
