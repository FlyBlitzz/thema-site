<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;

$langTag = Factory::getLanguage()->getTag();
$lang = (stripos($langTag, 'fr') === 0) ? 'fr' : 'en';
?>
<div class="publication-layout" data-lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">
    <main class="publication-main">
        <form class="filters">
            <select id="year-select">
                <?php foreach ($annees as $annee): ?>
                    <option value="<?= (int) $annee ?>">
                        <?= (int) $annee ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
        <div id="publications-list">
            <?= $lang === 'fr' ? 'Chargement...' : 'Loading...' ?>
        </div>
    </main>
</div>