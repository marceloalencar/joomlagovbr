<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_chamadas
 *
 * @copyright   Copyright (C) 2013 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;
//preencher link quando categoria for unica
if (empty($link_saiba_mais) && count($params->get('catid'))==1 && $params->get('buscar_cat_tag')==1) {
	$catid = $params->get('catid');
	$link_saiba_mais = \Joomla\CMS\Router\Route::_('index.php?option=com_content&view=category&id='.$catid[0]);
}

$escape     = static fn (?string $text): string => htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$carouselId = 'gallery-carousel-' . (int) $module->id;

//dimensoes sao opcionais: sem elas, a imagem ocupa a largura da caixa e mantem a proporcao
$largura   = (int) $params->get('largura_px');
$altura    = (int) $params->get('altura_px');
$dimensoes = ($largura > 0 ? 'width:' . $largura . 'px;' : '') . ($altura > 0 ? 'height:' . $altura . 'px;object-fit:cover;' : '');
?>
<div class="gallery-pane">
	<div id="<?php echo $carouselId; ?>" class="carousel slide">
		<div class="carousel-inner">
			<?php foreach ($lista_chamadas as $k => $lista):
				$image_alt = $lista->image_alt ?: ($lista->title ?: 'Foto da galeria de imagens: sem descrição informada.');
			?>
			<div class="item<?php echo $k === 0 ? ' active' : ''; ?>">
				<a href="<?php echo $escape($lista->link); ?>">
					<img src="<?php echo $escape($lista->image_url); ?>" alt="<?php echo $escape($image_alt); ?>"<?php echo $dimensoes !== '' ? ' style="' . $dimensoes . '"' : ''; ?>>
				</a>
				<?php if (!empty($lista->title) || !empty($lista->introtext) || !empty($lista->image_caption)): ?>
				<div class="galleria-info">
					<?php if (!empty($lista->title)): ?>
					<h3><a href="<?php echo $escape($lista->link); ?>"><?php echo $escape($lista->title); ?></a></h3>
					<?php endif; ?>
					<?php if (!empty($lista->introtext)): ?>
					<div class="galleria-info-description"><?php echo $lista->introtext; ?></div>
					<?php endif; ?>
					<?php if (!empty($lista->image_caption)): ?>
					<span class="rights"><?php echo $escape($lista->image_caption); ?></span>
					<?php endif; ?>
				</div>
				<?php endif; ?>
			</div>
			<?php endforeach; ?>
		</div>
		<?php if (count($lista_chamadas) > 1): ?>
		<a data-slide="prev" href="#<?php echo $carouselId; ?>" class="left carousel-control"><i class="icon-angle-left"></i><span class="hide">Imagem anterior</span></a>
		<span class="hide">&nbsp;</span>
		<a data-slide="next" href="#<?php echo $carouselId; ?>" class="right carousel-control"><i class="icon-angle-right"></i><span class="hide">Próxima imagem</span></a>
		<?php endif; ?>
	</div>
	<?php if (count($lista_chamadas) > 1): ?>
	<div class="galeria-thumbs hide">
		<ul>
			<?php foreach ($lista_chamadas as $k => $lista): ?>
			<li class="galeria-image">
				<a href="#0<?php echo $k; ?>"><img src="<?php echo $escape($lista->image_url); ?>" alt="Miniatura para navegação, foto <?php echo $k + 1; ?>"></a>
			</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php endif; ?>
</div>
<?php if (!empty($link_saiba_mais)): ?>
<div class="footer">
	<a href="<?php echo $escape($link_saiba_mais); ?>" class="link"><?php echo $escape($params->get('texto_saiba_mais', 'saiba mais')); ?></a>
</div>
<?php endif; ?>
