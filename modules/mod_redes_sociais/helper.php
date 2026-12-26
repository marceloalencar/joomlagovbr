<?php
/**
 * @package    redessociais
 * @author     Ricardo Morais
 * @license    GNU/GPL
 */

defined('_JEXEC') or die;

class modRedesSociaisHelper
{
	public static function getConfigs($params): array
	{
		$config = [
			'first'  => $params->get('first_item', 'twitter') === 'facebook' ? 'facebook' : 'twitter',
			'active' => '',
		];

		//configuracoes X (Twitter)
		$config['twitter_user']            = self::getTwitterUser((string) $params->get('twitter_user', ''));
		$config['twitter_url']             = 'https://x.com/' . $config['twitter_user'];
		$config['twitter_height']          = max(200, (int) $params->get('twitter_height', 350));
		$config['twitter_text_link_error'] = (string) $params->get('twitter_text_link_error', '') ?: 'Acesse o perfil no X (Twitter)';
		$config['twitter_class']           = (string) $params->get('twitter_class', '');
		$config['twitter_show']            = $config['twitter_user'] !== '';

		//configuracoes Facebook
		$page = self::getFacebookPage((string) $params->get('facebook_page_url', ''));

		$config['facebook_url']             = 'https://www.facebook.com/' . $page;
		$config['facebook_text_link_error'] = (string) $params->get('facebook_text_link_error', '') ?: 'Acesse a página no Facebook';
		$config['facebook_class']           = (string) $params->get('facebook_class', '');
		$config['facebook_show']            = $page !== '';

		//limites do Page Plugin: largura de 180 a 500 e altura minima de 70
		$config['facebook_width']  = min(500, max(180, (int) $params->get('facebook_width', 234)));
		$config['facebook_height'] = max(70, (int) $params->get('facebook_height', 500));

		$query = [
			'href'                  => $config['facebook_url'],
			'tabs'                  => $params->get('facebook_stream', 'true') === 'true' ? 'timeline' : '',
			'width'                 => $config['facebook_width'],
			'height'                => $config['facebook_height'],
			'small_header'          => 'true',
			'adapt_container_width' => 'true',
			'hide_cover'            => $params->get('facebook_header', 'true') === 'true' ? 'false' : 'true',
			'show_facepile'         => $params->get('facebook_show_faces', 'false') === 'true' ? 'true' : 'false',
			'locale'                => 'pt_BR',
		];

		if ((string) $params->get('facebook_appId', '') !== '') {
			$query['appId'] = (string) $params->get('facebook_appId');
		}

		$config['facebook_iframe_src'] = 'https://www.facebook.com/plugins/page.php?' . http_build_query($query, '', '&');

		//abas na ordem de exibicao; a primeira fica ativa
		$order          = $config['first'] === 'facebook' ? ['facebook', 'twitter'] : ['twitter', 'facebook'];
		$config['tabs'] = array_values(array_filter($order, static fn (string $tab): bool => $config[$tab . '_show']));

		$config['active'] = $config['tabs'][0] ?? '';

		return $config;
	}

	/**
	 * Aceita "usuario", "@usuario" ou o endereco completo do perfil.
	 */
	private static function getTwitterUser(string $value): string
	{
		$value = preg_replace('#^(https?:)?(//)?([a-z]+\.)?(twitter|x)\.com/#i', '', trim($value));
		$value = ltrim($value, '@/');

		return preg_match('#^\w{1,15}(?=$|[/?\#])#', $value, $match) ? $match[0] : '';
	}

	/**
	 * Aceita o nome da pagina ou o endereco completo, com ou sem http(s) e www.
	 */
	private static function getFacebookPage(string $value): string
	{
		$value = preg_replace('#^(https?:)?(//)?([a-z-]+\.)?facebook\.com(/|$)#i', '', trim($value));

		return trim($value, '/');
	}
}
