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
<div class="videos-container">
	<div class="span8 video-main player-metadata">
		<div class="player-container">
			<iframe
				title="Vídeo selecionado"
				width="459"
				style="max-width: 100%;"
				height="344"
				frameborder="0"
				allowfullscreen
				src="<?php echo $escape($items[0]['embed_url']); ?>"
			></iframe>
		</div>
		<h3><span class="title"><?php echo $escape($items[0]['name']); ?></span></h3>
		<p class="description"><?php echo $escape($items[0]['description']); ?></p>
	</div>
	<div class="span4 video-list">
		<?php foreach ($items as $item): ?>
		<div class="video-item row-fluid">
			<a href="<?php echo $escape($item['url']); ?>" class="link-video-item"><img src="<?php echo $escape($item['thumbnail']); ?>" alt="Exibir o vídeo: <?php echo $escape($item['name']); ?>" width="120" height="90"></a>
			<h3><a href="<?php echo $escape($item['url']); ?>" class="link-video-item-title"><?php echo $escape($item['name']); ?></a></h3>
			<div class="hide info-description"><?php echo $escape($item['description']); ?></div>
			<div class="hide info-link"><?php echo $escape($item['embed_url']); ?></div>
		</div>
		<?php endforeach; ?>
	</div>
	<?php if ($text_link_footer !== '' && $url_link_footer !== ''): ?>
	<div class="outstanding-footer">
		<a href="<?php echo $escape($url_link_footer); ?>" class="outstanding-link">
			<span class="text"><?php echo $escape($text_link_footer); ?></span>
			<span class="icon-box">
				<i class="icon-angle-right icon-light"><span class="hide">&nbsp;</span></i>
			</span>
		</a>
	</div>
	<?php endif; ?>
</div>
<script>
	document.addEventListener('DOMContentLoaded', function () {
		if (!window.videosBox02Ready) {
			window.videosBox02Ready = true;
			setModuleBox02clicks();
		}
	});
</script>
