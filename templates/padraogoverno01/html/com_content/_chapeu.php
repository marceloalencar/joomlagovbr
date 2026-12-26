<?php
/**
 * @package     Joomlagovbr
 * @subpackage  tmpl_padraogoverno01
 */

defined('_JEXEC') or die;

/**
 * Le o "chapeu" do artigo no campo personalizado de nome interno "chapeu".
 * Substitui o antigo campo xreference, removido no Joomla 4.
 */
class TemplateContentChapeuHelper
{
	public static function get($item): string
	{
		foreach ((array) ($item->jcfields ?? []) as $field) {
			if ($field->name === 'chapeu' && is_string($field->rawvalue)) {
				return htmlspecialchars(trim($field->rawvalue), ENT_QUOTES, 'UTF-8');
			}
		}

		return '';
	}
}
