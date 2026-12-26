<?php
/**
 * @package     Joomlagovbr
 * @subpackage  mod_videosdestaque
 *
 * @copyright   Copyright (C) 2013 Comunidade Joomla Calango e Grupo de Trabalho de Ministérios
 * @license     GNU General Public License version 2
 */

defined('_JEXEC') or die;

if (!$items) {
	return;
}

$escape = static fn (string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<h1 class="borderHeading"><?php echo $escape((string) $module->title); ?></h1>
<?php foreach (array_chunk($items, 2) as $row): ?>
<div class="row-fluid tileItem">
	<?php foreach ($row as $item): ?>
	<div class="span6">
		<iframe
			title="<?php echo $escape($item['name']); ?>"
			style="width: 100%; height: auto; aspect-ratio: 4 / 3;"
			frameborder="0"
			loading="lazy"
			allowfullscreen
			src="<?php echo $escape($item['embed_url']); ?>"
		></iframe>
		<h2 class="tileHeadline"><a href="<?php echo $escape($item['url']); ?>"><?php echo $escape($item['name']); ?></a></h2>
		<p class="description"><?php echo $escape($item['description']); ?></p>
	</div>
	<?php endforeach; ?>
</div>
<?php endforeach; ?>
