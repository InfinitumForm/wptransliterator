<?php

if (!defined('WPINC')) {
    die();
}

class Transliteration_Shortcodes extends Transliteration
{
    public function __construct()
    {
        // Default shortcodes
        $this->add_shortcode('rstr_selector', 'script_selector');
        $this->add_shortcode('rstr_img', 'img');
        $this->add_shortcode('rstr_link', 'link');
        $this->add_shortcode('transliteration', 'transliteration');

        // New shortcodes
        $this->add_shortcode('cyr_to_lat', 'cyr_to_lat');
        $this->add_shortcode('lat_to_cyr', 'lat_to_cyr');
        $this->add_shortcode('skip_translit', 'skip');
		$this->add_shortcode('keep_translit', 'keep');

        // Deprecated shortcodes
        $this->add_shortcode('rstr_cyr_to_lat', 'cyr_to_lat');
        $this->add_shortcode('rstr_lat_to_cyr', 'lat_to_cyr');
        $this->add_shortcode('rstr_skip', 'skip');
		$this->add_shortcode('rstr_keep', 'keep');
    }

    /*
     * Script selector
     */
    public function script_selector($attr = [])
    {
        $args = (object) shortcode_atts([
            'type'        => 'inline',
            'separator'   => ' | ',
            'cyr_caption' => __('Cyrillic', 'serbian-transliteration'),
            'lat_caption' => __('Latin', 'serbian-transliteration'),
        ], $attr);

        return script_selector([
            'echo'         => false,
            'display_type' => $args->type,
            'separator'    => $args->separator,
            'cyr_caption'  => $args->cyr_caption,
            'lat_caption'  => $args->lat_caption,
        ]);
    }

    /*
     * Cyrillic to Latin
     */
    public function cyr_to_lat($attr = [], $content = '', string $shortcode_tag = '')
    {
        if (is_admin() && $shortcode_tag === 'rstr_cyr_to_lat') {
            $content = sprintf(
                '<div class="notice notice-warning"><p class="deprecated">%s</p></div>',
                sprintf(
                    /* translators: %1$s: Deprecated shortcode tag, %2$s: version number, %3$s: replacement shortcode tag. */
                    __('The %1$s shortcode has been deprecated as of version %2$s. Please update your content and use the new %3$s shortcode.', 'serbian-transliteration'),
                    '<code>[' . $shortcode_tag . ']</code>',
                    '2.0.0',
                    '<code>[cyr_to_lat]</code>',
                )
            ) . $content;
        }

        $attr = (object) shortcode_atts([
            'output'   => 'shortcode',
            'fix_html' => true,
        ], $attr);

        $attr->fix_html = in_array($attr->fix_html, ['yes', 'true', true, 1, '1']);

        if ($attr->output == 'php') {
            return cyr_to_lat(do_shortcode($content), $attr->fix_html);
        }
        return '{cyr_to_lat}' . do_shortcode($content) . '{/cyr_to_lat}';
    }

    /*
     * Latin to Cyrillic
     */
    public function lat_to_cyr($attr = [], $content = '', string $shortcode_tag = '')
    {
        if (is_admin() && $shortcode_tag === 'rstr_lat_to_cyr') {
            $content = sprintf(
                '<div class="notice notice-warning"><p class="deprecated">%s</p></div>',
                sprintf(
                    /* translators: %1$s: Deprecated shortcode tag, %2$s: version number, %3$s: replacement shortcode tag. */
                    __('The %1$s shortcode has been deprecated as of version %2$s. Please update your content and use the new %3$s shortcode.', 'serbian-transliteration'),
                    '<code>[' . $shortcode_tag . ']</code>',
                    '2.0.0',
                    '<code>[lat_to_cyr]</code>',
                )
            ) . $content;
        }

        $attr = (object) shortcode_atts([
            'output'         => 'shortcode',
            'fix_html'       => true,
            'fix_diacritics' => true,
        ], $attr);

        $attr->fix_html       = in_array($attr->fix_html, ['yes', 'true', true, 1, '1']);
        $attr->fix_diacritics = in_array($attr->fix_diacritics, ['yes', 'true', true, 1, '1']);

        if ($attr->output == 'php') {
            return lat_to_cyr(do_shortcode($content), $attr->fix_html, $attr->fix_diacritics);
        }
        return '{lat_to_cyr}' . do_shortcode($content) . '{/lat_to_cyr}';
    }

    /*
     * Skip transliteration
     */
    public function skip($attr = [], $content = '', string $shortcode_tag = '')
    {
        if (is_admin() && $shortcode_tag === 'rstr_skip') {
            $content = sprintf(
                '<div class="notice notice-warning"><p class="deprecated">%s</p></div>',
                sprintf(
                    /* translators: %1$s: Deprecated shortcode tag, %2$s: version number, %3$s: replacement shortcode tag. */
                    __('The %1$s shortcode has been deprecated as of version %2$s. Please update your content and use the new %3$s shortcode.', 'serbian-transliteration'),
                    '<code>[' . $shortcode_tag . ']</code>',
                    '2.0.0',
                    '<code>[skip_translit]</code>',
                )
            ) . $content;
        }

        shortcode_atts([], $attr);

        return '{rstr_skip}' . do_shortcode($content) . '{/rstr_skip}';
    }
	
	/*
     * Keep transliteration
     */
    public function keep($attr = [], $content = '', string $shortcode_tag = '')
    {
        if (is_admin() && $shortcode_tag === 'rstr_keep') {
            $content = sprintf(
                '<div class="notice notice-warning"><p class="deprecated">%s</p></div>',
                sprintf(
                    /* translators: %1$s: Deprecated shortcode tag, %2$s: version number, %3$s: replacement shortcode tag. */
                    __('The %1$s shortcode has been deprecated as of version %2$s. Please update your content and use the new %3$s shortcode.', 'serbian-transliteration'),
                    '<code>[' . $shortcode_tag . ']</code>',
                    '2.0.0',
                    '<code>[keep_translit]</code>',
                )
            ) . $content;
        }

        shortcode_atts([], $attr);

        return '{rstr_keep}' . do_shortcode($content) . '{/rstr_keep}';
    }

    /*
     * Transliteration
     */
    public function transliteration($atts = [], $content = '', $shortcode_tag = '')
    {
        $atts = (object) shortcode_atts([
            'from' => 'cyr',
            'to'   => 'lat',
        ], $atts, 'transliteration');

        if (!in_array($atts->from, ['lat', 'cyr']) || !in_array($atts->to, ['lat', 'cyr'])) {
            return sprintf(
                '<pre>%s</pre>',
                __('Transliteration shortcode does not have adequate parameters and translation is not possible. Please check the documentation.', 'serbian-transliteration')
            );
        }

        $translation_key = strtolower(sprintf('%s_to_%s', $atts->from, $atts->to));

        switch ($translation_key) {
            case 'cyr_to_lat':
                return $this->cyr_to_lat([], do_shortcode($content));
            case 'lat_to_cyr':
                return $this->lat_to_cyr([], do_shortcode($content));
            default:
                return $content;
        }
    }

    /**
     * Return a URL or a link for the visitor's active script.
     *
     * @param array $attr Shortcode attributes.
     * @return string Escaped URL, link HTML, or an empty string.
     */
    public function link($attr = []): string
	{
		$attr = is_array($attr) ? $attr : [];

		// Preserve original attributes for custom HTML attributes.
		$custom_attr = $attr;

		$attr = shortcode_atts([
			'cyr'  => '',
			'lat'  => '',
			'text' => '',
		], $attr, 'rstr_link');
		
		// Reject unexpected attribute value types.
		foreach ($attr as $value) {
			if (!is_string($value)) {
				return '';
			}
		}

		$script = Transliteration_Utilities::get_current_script();

		if (!in_array($script, ['cyr', 'lat'], true)) {
			return '';
		}

		$url = trim($attr[$script]);

		// Accept HTML-escaped ampersands from editor content.
		$url = html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');

		if ($url === '' || preg_match('~[\x00-\x20\x7f<>"\\\\]~', $url)) {
			return '';
		}

		$parts = wp_parse_url($url);

		if (
			$parts === false ||
			(
				isset($parts['scheme']) &&
				!in_array(strtolower($parts['scheme']), ['http', 'https'], true)
			)
		) {
			return '';
		}

		$relative = !isset($parts['scheme']) && strpos($url, '//') !== 0;

		if (!$relative && !isset($parts['host'])) {
			return '';
		}

		// A relative path cannot contain a colon in its first segment.
		if (
			$relative &&
			strpos(substr($url, 0, strcspn($url, '/?#')), ':') !== false
		) {
			return '';
		}

		// Check relative references with a leading slash.
		$url_to_check = $relative ? '/' . $url : $url;

		if (esc_url_raw($url_to_check, ['http', 'https']) !== $url_to_check) {
			return '';
		}

		$url = htmlspecialchars(
			$url,
			ENT_QUOTES | ENT_SUBSTITUTE,
			'UTF-8'
		);

		// Preserve plain URL output when no link text is provided.
		if ($attr['text'] === '') {
			return $url;
		}

		// Explicitly allowed HTML attributes.
		$allowed_attributes = [
			'id',
			'class',
			'title',
			'target',
			'rel',
			'download',
			'hreflang',
			'lang',
			'dir',
			'type',
			'role',
			'tabindex',
			'referrerpolicy',
		];

		$html_attributes = [];

		foreach ($custom_attr as $name => $value) {
			if (!is_string($name) || !is_scalar($value)) {
				continue;
			}

			$name = strtolower($name);

			// Allow standard attributes and valid data-* or aria-* attributes.
			if (
				!in_array($name, $allowed_attributes, true) &&
				!preg_match('/^(?:data|aria)-[a-z0-9][a-z0-9_-]*$/D', $name)
			) {
				continue;
			}

			$value = (string) $value;

			// Validate attributes with restricted values.
			switch ($name) {
				case 'target':
					if (!in_array($value, [
						'_blank',
						'_self',
						'_parent',
						'_top',
					], true)) {
						continue 2;
					}
					break;

				case 'dir':
					if (!in_array($value, ['ltr', 'rtl', 'auto'], true)) {
						continue 2;
					}
					break;

				case 'tabindex':
					if (!preg_match('/^-?[0-9]+$/D', $value)) {
						continue 2;
					}
					break;

				case 'referrerpolicy':
					if (!in_array($value, [
						'no-referrer',
						'no-referrer-when-downgrade',
						'origin',
						'origin-when-cross-origin',
						'same-origin',
						'strict-origin',
						'strict-origin-when-cross-origin',
						'unsafe-url',
					], true)) {
						continue 2;
					}
					break;
			}

			$html_attributes[$name] = $value;
		}

		// Prevent reverse tabnabbing for links opened in a new tab.
		if (($html_attributes['target'] ?? '') === '_blank') {
			$rel = preg_split(
				'/\s+/',
				strtolower(trim($html_attributes['rel'] ?? '')),
				-1,
				PREG_SPLIT_NO_EMPTY
			);

			$rel = array_diff($rel, ['opener']);
			$rel = array_merge($rel, ['noopener', 'noreferrer']);

			$html_attributes['rel'] = implode(
				' ',
				array_unique($rel)
			);
		}

		// Escape all attribute values before rendering.
		$attributes = '';

		foreach ($html_attributes as $name => $value) {
			$attributes .= sprintf(
				' %s="%s"',
				$name,
				esc_attr($value)
			);
		}

		return sprintf(
			'<a href="%s"%s>%s</a>',
			$url,
			$attributes,
			esc_html($attr['text'])
		);
	}

    /**
	 * Render an image based on the visitor's active script.
	 *
	 * @param array  $attr          Shortcode attributes.
	 * @param string $content       Shortcode content.
	 * @param string $shortcode_tag Shortcode tag.
	 * @return string Sanitized image or figure HTML.
	 */
	public function img($attr = [], $content = '', $shortcode_tag = ''): string
	{
		$attr = is_array($attr) ? $attr : [];

		$attr = (object) shortcode_atts([
			'cyr'             => '',
			'cyr_title'       => '',
			'cyr_caption'     => '',
			'lat'             => '',
			'lat_title'       => '',
			'lat_caption'     => '',
			'default'         => '',
			'default_title'   => '',
			'default_caption' => '',
			'img_attributes'  => '',
		], $attr);
		
		// Reject unexpected attribute value types.
		foreach ($attr as $value) {
			if (!is_string($value)) {
				return '';
			}
		}

		// Select image properties based on the active script.
		switch (Transliteration_Utilities::get_current_script()) {
			case 'lat':
				$src     = $attr->lat;
				$title   = $attr->lat_title;
				$caption = $attr->lat_caption;
				break;

			case 'cyr':
				$src     = $attr->cyr;
				$title   = $attr->cyr_title;
				$caption = $attr->cyr_caption;
				break;

			default:
				$src     = $attr->default;
				$title   = $attr->default_title;
				$caption = $attr->default_caption;
				break;
		}

		// Explicitly allowed additional image attributes.
		$allowed_attributes = [
			'id',
			'class',
			'title',
			'width',
			'height',
			'loading',
			'decoding',
			'fetchpriority',
			'crossorigin',
			'referrerpolicy',
			'role',
			'tabindex',
			'lang',
			'dir',
			'style',
		];

		$html_attributes = [];

		// Parse custom attributes instead of rendering raw HTML fragments.
		if (is_string($attr->img_attributes) && $attr->img_attributes !== '') {
			$parsed_attributes = wp_kses_hair(
				$attr->img_attributes,
				['http', 'https']
			);

			foreach ($parsed_attributes as $attribute) {
				if (
					!isset($attribute['name'], $attribute['value']) ||
					!is_string($attribute['name']) ||
					!is_scalar($attribute['value'])
				) {
					continue;
				}

				$name  = strtolower($attribute['name']);
				$value = (string) $attribute['value'];

				// Allow only explicitly supported attributes and valid
				// custom data-* or aria-* attributes.
				if (
					!in_array($name, $allowed_attributes, true) &&
					!preg_match('/^(?:data|aria)-[a-z0-9][a-z0-9_-]*$/D', $name)
				) {
					continue;
				}

				// Validate attributes with restricted values.
				switch ($name) {
					case 'width':
					case 'height':
						if (!preg_match('/^[0-9]+$/D', $value)) {
							continue 2;
						}
						break;

					case 'loading':
						if (!in_array($value, ['lazy', 'eager'], true)) {
							continue 2;
						}
						break;

					case 'decoding':
						if (!in_array($value, ['async', 'sync', 'auto'], true)) {
							continue 2;
						}
						break;

					case 'fetchpriority':
						if (!in_array($value, ['high', 'low', 'auto'], true)) {
							continue 2;
						}
						break;

					case 'crossorigin':
						if (!in_array($value, ['', 'anonymous', 'use-credentials'], true)) {
							continue 2;
						}
						break;

					case 'dir':
						if (!in_array($value, ['ltr', 'rtl', 'auto'], true)) {
							continue 2;
						}
						break;

					case 'tabindex':
						if (!preg_match('/^-?[0-9]+$/D', $value)) {
							continue 2;
						}
						break;

					case 'referrerpolicy':
						if (!in_array($value, [
							'no-referrer',
							'no-referrer-when-downgrade',
							'origin',
							'origin-when-cross-origin',
							'same-origin',
							'strict-origin',
							'strict-origin-when-cross-origin',
							'unsafe-url',
						], true)) {
							continue 2;
						}
						break;

					case 'style':
						// Sanitize inline CSS using WordPress core.
						$value = safecss_filter_attr($value);

						if ($value === '') {
							continue 2;
						}
						break;
				}

				$html_attributes[$name] = $value;
			}
		}

		// Escape each additional attribute independently.
		$attributes = '';

		foreach ($html_attributes as $name => $value) {
			$attributes .= sprintf(
				' %s="%s"',
				esc_attr($name),
				esc_attr($value)
			);
		}

		// Generate the image using context-appropriate escaping.
		$image = sprintf(
			'<img src="%1$s" alt="%2$s"%3$s/>',
			esc_url($src, ['http', 'https']),
			esc_attr($title),
			$attributes
		);

		// Preserve the existing figure and caption functionality.
		if ($caption) {
			return sprintf(
				'<figure>%1$s<figcaption>%2$s</figcaption></figure>',
				$image,
				wp_kses_post($caption)
			);
		}

		return $image;
	}
}
