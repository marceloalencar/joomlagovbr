<?php
/**
 * @package		
 * @subpackage	
 * @copyright	
 * @license		
 */

// no direct access
defined('_JEXEC') or die;

\Joomla\CMS\HTML\HTMLHelper::addIncludePath(JPATH_COMPONENT . '/helpers');

// Create shortcuts to some parameters.
$params  = $this->item->params;
$images  = json_decode($this->item->images);
$urls    = json_decode($this->item->urls);

$canEdit = $this->item->params->get('access-edit');
$user    = \Joomla\CMS\Factory::getApplication()->getIdentity();

if($this->item->catid <= 2)
	$params->set('show_category', 0);
?>

<div class="item-page<?php echo $this->pageclass_sfx?>">
<?php $chapeu = TemplateContentChapeuHelper::get($this->item); ?>
<?php if ($chapeu !== '') : ?>
	<span class="documentCategory"><?php echo $chapeu; ?></span>
<?php elseif ($this->params->get('show_page_heading')) : ?>
	<span class="documentCategory"><?php echo $this->escape($this->params->get('page_heading')); ?></span>
<?php elseif ($params->get('show_category')) : ?>
	<span class="documentCategory">
	<?php
		$title = $this->escape($this->item->category_title);
		$categoryId = (int) ($this->item->catid ?? 0);
		$url = $categoryId > 0
			? '<a href="' . htmlspecialchars(\Joomla\CMS\Router\Route::_(
				\Joomla\Component\Content\Site\Helper\RouteHelper::getCategoryRoute($categoryId)
			), ENT_QUOTES, 'UTF-8') . '">' . $title . '</a>'
			: $title;
	?>
	<?php if ($params->get('link_category') && $categoryId > 0) : ?>
		<?php echo $url; ?>
	<?php else : ?>
		<?php echo $title; ?>
	<?php endif; ?>
	</span>
<?php endif; ?>

<?php if ($params->get('show_title')) : ?>
	<h1 class="secondaryHeading">
	<?php if ($params->get('link_titles') && !empty($this->item->readmore_link)) : ?>
		<a href="<?php echo $this->item->readmore_link; ?>">
		<?php echo $this->escape($this->item->title); ?></a>
	<?php else : ?>
		<?php echo $this->escape($this->item->title); ?>
	<?php endif; ?>
	</h1>
<?php endif; ?>

<?php if ($canEdit ||  $params->get('show_print_icon') || $params->get('show_email_icon')) : ?>
	<ul class="actions">
	<?php if (!$this->print) : ?>
		<?php if ($canEdit) : ?>
			<li class="edit-icon">
			<?php echo \Joomla\CMS\HTML\HTMLHelper::_('icon.edit', $this->item, $params); ?>
			</li>
		<?php endif; ?>
	<?php else : ?>
		<li>
		<?php echo \Joomla\CMS\HTML\HTMLHelper::_('icon.print_screen',  $this->item, $params); ?>
		</li>
	<?php endif; ?>
	</ul>
<?php endif; ?>

<?php  if (!$params->get('show_intro')) :
	echo $this->item->event->afterDisplayTitle;
endif; ?>

<?php echo $this->item->event->beforeDisplayContent; ?>

<?php if($this->item->fulltext != null && $this->item->fulltext!=''): ?>
<div class="subtitle">
	<?php echo $this->item->introtext; ?>
</div>
<?php endif; ?>

<div class="content-header-options-1 row-fluid">
	<div class="documentByLine span7">
		<ul>
		<?php if ($params->get('show_author') && !empty($this->item->author )) : ?>
			<?php $author = $this->item->created_by_alias ? $this->item->created_by_alias : $this->item->author;
					$author = '<strong>'.$author.'</strong>';
			?>
			<?php if (!empty($this->item->contactid) && $params->get('link_author') == true): ?>
			<?php
				$needle = 'index.php?option=com_contact&view=contact&id=' . $this->item->contactid;
				$menu = \Joomla\CMS\Factory::getApplication()->getMenu();
				$item = $menu->getItems('link', $needle, true);
				$cntlink = !empty($item) ? $needle . '&Itemid=' . $item->id : $needle;
			?>
				<li class="documentAuthor"><?php echo \Joomla\CMS\Language\Text::sprintf('COM_CONTENT_WRITTEN_BY', \Joomla\CMS\HTML\HTMLHelper::_('link', \Joomla\CMS\Router\Route::_($cntlink), $author)); ?></li>
			<?php else: ?>
				<li class="documentAuthor"><?php echo \Joomla\CMS\Language\Text::sprintf('COM_CONTENT_WRITTEN_BY', $author); ?></li>
			<?php endif; ?>
		<?php endif; ?>
		
		<?php if ($params->get('show_create_date')) : ?>
			<li class="documentCreated">
				<?php echo \Joomla\CMS\Language\Text::sprintf('COM_CONTENT_CREATED_DATE_ON', \Joomla\CMS\HTML\HTMLHelper::_('date', $this->item->created, \Joomla\CMS\Language\Text::_('DATE_FORMAT_LC2'))); ?>			
			</li>
		<?php endif; ?>	

		<?php if ($params->get('show_publish_date')) : ?>
			<li class="documentPublished">
				<?php echo \Joomla\CMS\Language\Text::sprintf('COM_CONTENT_PUBLISHED_DATE_ON', \Joomla\CMS\HTML\HTMLHelper::_('date', $this->item->publish_up, \Joomla\CMS\Language\Text::_('DATE_FORMAT_LC2'))); ?>
			</li>
		<?php endif; ?>	

		<?php if ($params->get('show_modify_date')) : ?>
			<li class="documentModified">
				<?php echo \Joomla\CMS\Language\Text::sprintf('COM_CONTENT_LAST_UPDATED', \Joomla\CMS\HTML\HTMLHelper::_('date', $this->item->modified, \Joomla\CMS\Language\Text::_('DATE_FORMAT_LC2'))); ?>
			</li>
		<?php endif; ?>	
		
		<?php if ($params->get('show_hits')) : ?>
			<li class="documentHits">
				<?php echo \Joomla\CMS\Language\Text::sprintf('COM_CONTENT_ARTICLE_HITS', $this->item->hits); ?>
			</li>
		<?php endif; ?>		
		</ul>
	</div>
	<?php $modules = \Joomla\CMS\Helper\ModuleHelper::getModules( 'com_content-article-btns-social' );
		if(count($modules)): ?>
		<div class="btns-social-like span5 hide">
			<?php foreach($modules as $module): ?>
				<?php $html = \Joomla\CMS\Helper\ModuleHelper::renderModule($module); ?>
				<?php $html = str_replace('{SITE}', \Joomla\CMS\Uri\Uri::root(), $html); ?>
				<?php echo $html; ?>
			<?php endforeach; ?>
		</div>		
	<?php	
		endif;
	 ?>	
</div>
<!-- fim .content-header-options-1 -->


<?php if (isset ($this->item->toc)) : ?>
	<?php echo $this->item->toc; ?>
<?php endif; ?>

<?php if (isset($urls) AND ($params->get('urls_position')=='0')): ?>
	<?php if($urls->urla || $urls->urlb || $urls->urlc): ?>
	<blockquote>
		<p>Links relacionados:</p>
		<?php echo $this->loadTemplate('links'); ?>
	</blockquote>
	<?php endif; ?>
<?php endif; ?>

<?php if ($params->get('access-view')):?>
<?php
if (!empty($this->item->pagination) AND $this->item->pagination AND !$this->item->paginationposition AND !$this->item->paginationrelative):
	echo $this->item->pagination;
 endif;
?>

<?php  TemplateContentArticleHelper::displayFulltextImage($images, $params); ?>

<?php if($this->item->fulltext != null && $this->item->fulltext != ''): ?>
	<?php echo $this->item->fulltext; ?>
<?php else: ?>
	<?php echo $this->item->text; ?>
<?php endif; ?>
<?php
if (!empty($this->item->pagination) AND $this->item->pagination AND $this->item->paginationposition AND!$this->item->paginationrelative):
	 echo $this->item->pagination;?>
<?php endif; ?>

<?php //optional teaser intro text for guests ?>
<?php elseif ($params->get('show_noauth') == true and  $user->get('guest') ) : ?>
	<div class="description">
	<?php echo $this->item->introtext; ?>
	</div>
	<?php //Optional link to let them register to see the whole article. ?>
	<?php if ($params->get('show_readmore') && $this->item->fulltext != null) :
		$link1 = \Joomla\CMS\Router\Route::_('index.php?option=com_users&view=login');
		$link = \Joomla\CMS\Uri\Uri::getInstance($link1);?>
		<p class="readmore">
		<a href="<?php echo $link; ?>">
		<?php $attribs = json_decode($this->item->attribs);  ?>
		<?php
		if ($attribs->alternative_readmore == null) :
			echo \Joomla\CMS\Language\Text::_('COM_CONTENT_REGISTER_TO_READ_MORE');
		elseif ($readmore = $this->item->alternative_readmore) :
			echo $readmore;
			if ($params->get('show_readmore_title', 0) != 0) :
			    echo \Joomla\CMS\HTML\HTMLHelper::_('string.truncate', ($this->item->title), $params->get('readmore_limit'));
			endif;
		elseif ($params->get('show_readmore_title', 0) == 0) :
			echo \Joomla\CMS\Language\Text::sprintf('COM_CONTENT_READ_MORE_TITLE');
		else :
			echo \Joomla\CMS\Language\Text::_('COM_CONTENT_READ_MORE');
			echo \Joomla\CMS\HTML\HTMLHelper::_('string.truncate', ($this->item->title), $params->get('readmore_limit'));
		endif; ?></a>
		</p>
	<?php endif; ?>
<?php endif; ?>
<?php
if (!empty($this->item->pagination) AND $this->item->pagination AND $this->item->paginationposition AND $this->item->paginationrelative):
	 echo $this->item->pagination;?>
<?php endif; ?>

<?php echo $this->item->event->afterDisplayContent; ?>
</div>
<?php
$categories = TemplateContentArticleHelper::getParentCategoriesByRoute($this->item->parent_route);
$showBelowContent = TemplateContentArticleHelper::showBelowContent($categories, $this->item);
if (count($showBelowContent) > 0): ?>
<div class="below-content">
	<?php if (in_array('categories', $showBelowContent)): ?>
	<div class="line">
		registrado em:
			<?php			
			TemplateContentArticleHelper::displayCategoryLinks($categories, $this->item); ?>
	</div>
	<?php endif; ?>
	<?php if (in_array('metakeys', $showBelowContent)): ?>
	<div class="line">
		Assunto(s):
		<?php TemplateContentArticleHelper::displayMetakeyLinks( $this->item->metakey ); ?>		
	</div>
	<?php endif; ?>

	<?php if (isset($urls) AND $params->get('urls_position')!='0' ): ?>
		<?php if($urls->urla || $urls->urlb || $urls->urlc): ?>
		<div class="line">
			<h3>link(s) relacionado(s):	</h3>
			<?php echo $this->loadTemplate('links'); ?>
		</div>
		<?php endif; ?>
	<?php endif; ?>

</div>
<?php endif; ?>