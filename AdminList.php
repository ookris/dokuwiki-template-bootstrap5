<?php

namespace dokuwiki\template\bootstrap5;

use dokuwiki\Ui\Admin;

/**
 * List of admin plugins for the administration menu in the top bar (showAdminMenu)
 *
 * Uses the core list (\dokuwiki\Ui\Admin::getPluginList()): same permissions, grouping and order
 * as on the Administration page.
 *
 * @license GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */
class AdminList extends Admin
{
    /**
     * Plugins available to the current user
     *
     * @return array[] keys admin, manager and other; each holds a list with the keys plugin, prompt, icon, sort
     */
    public function getGroups(): array
    {
        return $this->getPluginList();
    }
}
