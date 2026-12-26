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
$carouselId = 'gallery-carousel-' . (int) $module->id;
?>
<div class="gallery-pane">
	<div id="<?php echo $carouselId; ?>" class="carousel slide">
		<div class="carousel-inner">
			<?php foreach ($items as $k => $item): ?>
			<div class="item<?php echo $k === 0 ? ' active' : ''; ?>">
				<iframe
					title="<?php echo $escape($item['name']); ?>"
					width="364"
					style="max-width: 100%;"
					height="264"
					frameborder="0"
					allowfullscreen
					src="<?php echo $escape($item['embed_url']); ?>"
				></iframe>
				<div class="galleria-info">
					<div class="galleria-info-text">
						<div class="galleria-info-title">
							<h3><a href="<?php echo $escape($item['url']); ?>"><?php echo $escape($item['name']); ?></a></h3>
						</div>
						<div class="galleria-info-description"><?php echo $escape($item['description']); ?></div>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
		<a data-slide="prev" href="#<?php echo $carouselId; ?>" class="left carousel-control"><i class="icon-angle-left"></i><span class="hide">Vídeo anterior</span></a>
		<span class="hide">&nbsp;</span>
		<a data-slide="next" href="#<?php echo $carouselId; ?>" class="right carousel-control"><i class="icon-angle-right"></i><span class="hide">Próximo vídeo</span></a>
	</div>
	<div class="galeria-thumbs hide">
		<ul>
			<?php foreach ($items as $k => $item): ?>
			<li class="galeria-image">
				<a href="#0<?php echo $k; ?>"><img src="<?php echo $escape($item['thumbnail']); ?>" alt="Exibir o vídeo: <?php echo $escape($item['name']); ?>"></a>
			</li>
			<?php endforeach; ?>
		</ul>
	</div>
</div>
<?php if ($text_link_footer !== '' && $url_link_footer !== ''): ?>
<div class="footer">
	<a href="<?php echo $escape($url_link_footer); ?>" class="link"><?php echo $escape($text_link_footer); ?></a>
</div>
<?php endif; ?>
<script>
	// Sem troca automatica, para nao interromper o video, que para ao sair do slide.
	window.addEventListener('load', function () {
		var gallery = jQuery('#<?php echo $carouselId; ?>');
		var carousel = gallery.data('carousel');

		if (carousel) {
			carousel.pause();
			carousel.options.interval = false;
		}

		gallery.on('slide', function () {
			var player = gallery.find('.item.active iframe');
			player.attr('src', player.attr('src'));
		});
	});
</script>
