<?php
/**
 * @package    Joomla.Plugin
 * @subpackage User.multilangcontactcreator
 */

namespace Joomla\Plugin\User\MultilangContactCreator\Extension;

use Joomla\CMS\Event\User\AfterSaveEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Component\Contact\Administrator\Table\ContactTable;
use Joomla\Database\DatabaseInterface;
use Joomla\Event\SubscriberInterface;
use Joomla\String\StringHelper;
use Joomla\CMS\Factory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

final class MultilangContactCreator extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            'onUserAfterSave' => 'onUserAfterSave',
        ];
    }

    public function onUserAfterSave(AfterSaveEvent $event): void
    {
        $user    = $event->getUser();
        $isnew   = $event->getIsNew();
        $success = $event->getSavingResult();

        if (!$success || !$isnew) {
            return;
        }

        $user_id = (int) $user['id'];

        if (empty($user_id)) {
            return;
        }

        $this->loadLanguage();

        $categoryId = $this->params->get('category', 0);

        if (empty($categoryId)) {
            $this->getApplication()->enqueueMessage($this->getApplication()->getLanguage()->_('PLG_USER_MULTILANGCONTACTCREATOR_ERR_NO_CATEGORY'), 'error');
            return;
        }

        $langCode = '*'; // Langue "Toutes" forcée

        $contact = $this->getContactTable();

        if ($contact) {
            // On vérifie si le contact existe déjà
            if (!$contact->load(['user_id' => $user_id])) {
                $contact->published = $this->params->get('autopublish', 0);
            }

            $contact->name       = $user['name'];
            $contact->user_id    = $user_id;
            $contact->created_by = $user_id;
            $contact->email_to   = $user['email'];
            $contact->catid      = $categoryId;
            $contact->access     = (int) $this->getApplication()->get('access', 1);
            $contact->language   = $langCode;

            $contact->alias = $this->generateCustomAlias($user['name']);

            if ($contact->id == 0) {
                [$name, $alias] = $this->generateAliasAndName($contact->alias, $contact->name, $categoryId);

                $contact->name  = $name;
                $contact->alias = $alias;
            }

            $autowebpage = $this->params->get('autowebpage', '');

            if (!empty($autowebpage)) {
                $search_array = ['[name]', '[username]', '[userid]', '[email]'];
                $replace_array = array_map('urlencode', [$user['name'], $user['username'], $user['id'], $user['email']]);
                $contact->webpage = str_replace($search_array, $replace_array, $autowebpage);
            }

            if ($contact->check() && $contact->store()) {
                // Forcer le propriétaire (created_by) à être le nouvel utilisateur
                $db = Factory::getContainer()->get(DatabaseInterface::class);
                $query = $db->createQuery()
                    ->update($db->quoteName('#__contact_details'))
                    ->set($db->quoteName('created_by') . ' = ' . (int) $user_id)
                    ->where($db->quoteName('id') . ' = ' . (int) $contact->id);
                $db->setQuery($query)->execute();

            } else {
                $this->getApplication()->enqueueMessage($this->getApplication()->getLanguage()->_('PLG_USER_MULTILANGCONTACTCREATOR_ERR_FAILED_CREATING_CONTACT'), 'error');
            }
        }
    }

    /**
     * Méthode pour générer l'alias à partir du nom de l'utilisateur
     */
    private function generateCustomAlias(string $name): string
    {
        $alias = strtolower($name);
        $alias = preg_replace('/[^a-z0-9\-]/', '-', $alias);
        $alias = preg_replace('/-+/', '-', $alias); 
        $alias = trim($alias, '-');

        return $alias;
    }

    private function generateAliasAndName($alias, $name, $categoryId)
    {
        $table = $this->getContactTable();

        while ($table->load(['alias' => $alias, 'catid' => $categoryId])) {
            if ($name === $table->name) {
                $name = StringHelper::increment($name);
            }

            $alias = StringHelper::increment($alias, 'dash');
        }

        return [$name, $alias];
    }

    private function getContactTable()
    {
        return $this->getApplication()->bootComponent('com_contact')->getMVCFactory()->createTable('Contact', 'Administrator');
    }
}