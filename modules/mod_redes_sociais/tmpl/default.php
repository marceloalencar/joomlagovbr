<?php
/**
 * @package    redessociais
 * @author     Ricardo Morais
 * @license    GNU/GPL
 */

defined('_JEXEC') or die;

if (!$config['tabs']) {
	return;
}

$escape = static fn ($text): string => htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$titles = ['twitter' => 'X (Twitter)', 'facebook' => 'Facebook'];
$prefix = 'redes-sociais-' . (int) $module->id;
?>
<div class="header tabs row-fluid">
	<ul class="nav nav-tabs">
		<?php foreach ($config['tabs'] as $tab): ?>
		<li<?php echo $tab === $config['active'] ? ' class="active"' : ''; ?>><a href="#<?php echo $prefix . '-' . $tab; ?>" data-toggle="tab"><?php echo $titles[$tab]; ?></a></li>
		<?php endforeach; ?>
	</ul>
</div>
<div class="tab-content" id="<?php echo $prefix; ?>">
	<?php foreach ($config['tabs'] as $tab): ?>
	<div class="tab-pane<?php echo $tab === $config['active'] ? ' active' : ''; ?> <?php echo $escape($config[$tab . '_class']); ?> pane" id="<?php echo $prefix . '-' . $tab; ?>">
		<h2 class="hide"><?php echo $titles[$tab]; ?></h2>
		<div class="<?php echo $tab; ?>-content">
			<?php if ($tab === 'twitter'): ?>
			<a class="twitter-timeline" data-height="<?php echo $config['twitter_height']; ?>" data-lang="pt" data-dnt="true" href="<?php echo $escape($config['twitter_url']); ?>">Veja no X as publicações de @<?php echo $escape($config['twitter_user']); ?></a>
			<?php else: ?>
			<iframe
				title="Página no Facebook"
				src="<?php echo $escape($config['facebook_iframe_src']); ?>"
				width="<?php echo $config['facebook_width']; ?>"
				height="<?php echo $config['facebook_height']; ?>"
				style="display:block; border:none; overflow:hidden; max-width:100%; margin:0 auto;"
				loading="lazy"
				allow="encrypted-media"
			></iframe>
			<?php endif; ?>
		</div>
		<?php //link sempre visivel: as redes podem nao exibir o conteudo a visitantes sem login ou com bloqueio de rastreamento ?>
		<div class="footer">
			<a href="<?php echo $escape($config[$tab . '_url']); ?>" class="link"><?php echo $escape($config[$tab . '_text_link_error']); ?></a>
		</div>
	</div>
	<?php endforeach; ?>
</div>
<?php if ($config['twitter_show']): ?>
<script>
	// Carrega o X somente quando a aba esta visivel, pois a linha do tempo nao e montada dentro de elemento oculto.
	window.addEventListener('load', function () {
		var pane = document.getElementById('<?php echo $prefix; ?>-twitter');

		function loadTimeline() {
			if (window.twttr && window.twttr.widgets) {
				window.twttr.widgets.load(pane);
			} else if (!document.getElementById('twitter-wjs')) {
				var script = document.createElement('script');
				script.id = 'twitter-wjs';
				script.async = true;
				script.src = 'https://platform.twitter.com/widgets.js';
				document.head.appendChild(script);
			}
		}

		if (pane.classList.contains('active')) {
			loadTimeline();
		} else {
			jQuery('a[href="#<?php echo $prefix; ?>-twitter"]').one('shown', loadTimeline);
		}
	});
</script>
<?php endif; ?>
