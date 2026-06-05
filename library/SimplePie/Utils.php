<?php
/**
 * SimplePie
 *
 * A PHP-Based RSS and Atom Feed Framework.
 * Takes the hard work out of managing a complete RSS/Atom solution.
 *
 * Copyright (c) 2004-2016, Ryan Parman, Geoffrey Sneddon, Ryan McCue, and contributors
 * All rights reserved.
 *
 * Redistribution and use in source and binary forms, with or without modification, are
 * permitted provided that the following conditions are met:
 *
 * 	* Redistributions of source code must retain the above copyright notice, this list of
 * 	  conditions and the following disclaimer.
 *
 * 	* Redistributions in binary form must reproduce the above copyright notice, this list
 * 	  of conditions and the following disclaimer in the documentation and/or other materials
 * 	  provided with the distribution.
 *
 * 	* Neither the name of the SimplePie Team nor the names of its contributors may be used
 * 	  to endorse or promote products derived from this software without specific prior
 * 	  written permission.
 *
 * THIS SOFTWARE IS PROVIDED BY THE COPYRIGHT HOLDERS AND CONTRIBUTORS "AS IS" AND ANY EXPRESS
 * OR IMPLIED WARRANTIES, INCLUDING, BUT NOT LIMITED TO, THE IMPLIED WARRANTIES OF MERCHANTABILITY
 * AND FITNESS FOR A PARTICULAR PURPOSE ARE DISCLAIMED. IN NO EVENT SHALL THE COPYRIGHT HOLDERS
 * AND CONTRIBUTORS BE LIABLE FOR ANY DIRECT, INDIRECT, INCIDENTAL, SPECIAL, EXEMPLARY, OR
 * CONSEQUENTIAL DAMAGES (INCLUDING, BUT NOT LIMITED TO, PROCUREMENT OF SUBSTITUTE GOODS OR
 * SERVICES; LOSS OF USE, DATA, OR PROFITS; OR BUSINESS INTERRUPTION) HOWEVER CAUSED AND ON ANY
 * THEORY OF LIABILITY, WHETHER IN CONTRACT, STRICT LIABILITY, OR TORT (INCLUDING NEGLIGENCE OR
 * OTHERWISE) ARISING IN ANY WAY OUT OF THE USE OF THIS SOFTWARE, EVEN IF ADVISED OF THE
 * POSSIBILITY OF SUCH DAMAGE.
 *
 * @package SimplePie
 * @copyright 2004-2016 Ryan Parman, Geoffrey Sneddon, Ryan McCue
 * @author Ryan Parman
 * @author Geoffrey Sneddon
 * @author Ryan McCue
 * @link http://simplepie.org/ SimplePie
 * @license http://www.opensource.org/licenses/bsd-license.php BSD License
 */

/**
 * Shared utility methods to reduce code duplication across SimplePie,
 * SimplePie_Item, and SimplePie_Source.
 *
 * @package SimplePie
 */
class SimplePie_Utils
{
	/**
	 * Parse Atom 1.0 person constructs (author/contributor) into Author objects.
	 *
	 * @param array $tags Raw person tag data
	 * @param object $caller Object with sanitize() and get_base() methods
	 * @param SimplePie_Registry $registry
	 * @return SimplePie_Author[]
	 */
	public static function parse_atom10_persons($tags, $caller, $registry)
	{
		$persons = array();
		foreach ((array) $tags as $person)
		{
			$name = null;
			$uri = null;
			$email = null;
			if (isset($person['child'][SIMPLEPIE_NAMESPACE_ATOM_10]['name'][0]['data']))
			{
				$name = $caller->sanitize($person['child'][SIMPLEPIE_NAMESPACE_ATOM_10]['name'][0]['data'], SIMPLEPIE_CONSTRUCT_TEXT);
			}
			if (isset($person['child'][SIMPLEPIE_NAMESPACE_ATOM_10]['uri'][0]['data']))
			{
				$uri = $caller->sanitize($person['child'][SIMPLEPIE_NAMESPACE_ATOM_10]['uri'][0]['data'], SIMPLEPIE_CONSTRUCT_IRI, $caller->get_base($person['child'][SIMPLEPIE_NAMESPACE_ATOM_10]['uri'][0]));
			}
			if (isset($person['child'][SIMPLEPIE_NAMESPACE_ATOM_10]['email'][0]['data']))
			{
				$email = $caller->sanitize($person['child'][SIMPLEPIE_NAMESPACE_ATOM_10]['email'][0]['data'], SIMPLEPIE_CONSTRUCT_TEXT);
			}
			if ($name !== null || $email !== null || $uri !== null)
			{
				$persons[] = $registry->create('Author', array($name, $uri, $email));
			}
		}
		return $persons;
	}

	/**
	 * Parse an Atom 0.3 person construct (author/contributor) into an Author object.
	 *
	 * @param array $tags Raw person tag data (single element expected at index 0)
	 * @param object $caller Object with sanitize() and get_base() methods
	 * @param SimplePie_Registry $registry
	 * @return SimplePie_Author[]
	 */
	public static function parse_atom03_person($tags, $caller, $registry)
	{
		$persons = array();
		if ($tags)
		{
			$name = null;
			$url = null;
			$email = null;
			if (isset($tags[0]['child'][SIMPLEPIE_NAMESPACE_ATOM_03]['name'][0]['data']))
			{
				$name = $caller->sanitize($tags[0]['child'][SIMPLEPIE_NAMESPACE_ATOM_03]['name'][0]['data'], SIMPLEPIE_CONSTRUCT_TEXT);
			}
			if (isset($tags[0]['child'][SIMPLEPIE_NAMESPACE_ATOM_03]['url'][0]['data']))
			{
				$url = $caller->sanitize($tags[0]['child'][SIMPLEPIE_NAMESPACE_ATOM_03]['url'][0]['data'], SIMPLEPIE_CONSTRUCT_IRI, $caller->get_base($tags[0]['child'][SIMPLEPIE_NAMESPACE_ATOM_03]['url'][0]));
			}
			if (isset($tags[0]['child'][SIMPLEPIE_NAMESPACE_ATOM_03]['email'][0]['data']))
			{
				$email = $caller->sanitize($tags[0]['child'][SIMPLEPIE_NAMESPACE_ATOM_03]['email'][0]['data'], SIMPLEPIE_CONSTRUCT_TEXT);
			}
			if ($name !== null || $email !== null || $url !== null)
			{
				$persons[] = $registry->create('Author', array($name, $url, $email));
			}
		}
		return $persons;
	}

	/**
	 * Parse simple person elements (DC creator, iTunes author) into Author objects.
	 *
	 * @param array $tags Raw tag data
	 * @param object $caller Object with sanitize() method
	 * @param SimplePie_Registry $registry
	 * @return SimplePie_Author[]
	 */
	public static function parse_simple_persons($tags, $caller, $registry)
	{
		$persons = array();
		foreach ((array) $tags as $person)
		{
			$persons[] = $registry->create('Author', array($caller->sanitize($person['data'], SIMPLEPIE_CONSTRUCT_TEXT), null, null));
		}
		return $persons;
	}

	/**
	 * Parse Atom 1.0 category elements.
	 *
	 * @param array $tags Raw category tag data
	 * @param object $caller Object with sanitize() method
	 * @param SimplePie_Registry $registry
	 * @param string|null $type Optional type label for the category
	 * @return SimplePie_Category[]
	 */
	public static function parse_atom10_categories($tags, $caller, $registry, $type = null)
	{
		$categories = array();
		foreach ((array) $tags as $category)
		{
			$term = null;
			$scheme = null;
			$label = null;
			if (isset($category['attribs']['']['term']))
			{
				$term = $caller->sanitize($category['attribs']['']['term'], SIMPLEPIE_CONSTRUCT_TEXT);
			}
			if (isset($category['attribs']['']['scheme']))
			{
				$scheme = $caller->sanitize($category['attribs']['']['scheme'], SIMPLEPIE_CONSTRUCT_TEXT);
			}
			if (isset($category['attribs']['']['label']))
			{
				$label = $caller->sanitize($category['attribs']['']['label'], SIMPLEPIE_CONSTRUCT_TEXT);
			}
			$args = ($type !== null) ? array($term, $scheme, $label, $type) : array($term, $scheme, $label);
			$categories[] = $registry->create('Category', $args);
		}
		return $categories;
	}

	/**
	 * Parse RSS 2.0 category elements.
	 *
	 * @param array $tags Raw category tag data
	 * @param object $caller Object with sanitize() method
	 * @param SimplePie_Registry $registry
	 * @param string|null $type Optional type label for the category
	 * @return SimplePie_Category[]
	 */
	public static function parse_rss20_categories($tags, $caller, $registry, $type = null)
	{
		$categories = array();
		foreach ((array) $tags as $category)
		{
			// This is really the label, but keep this as the term also for BC.
			// Label will also work on retrieving because that falls back to term.
			$term = $caller->sanitize($category['data'], SIMPLEPIE_CONSTRUCT_TEXT);
			if (isset($category['attribs']['']['domain']))
			{
				$scheme = $caller->sanitize($category['attribs']['']['domain'], SIMPLEPIE_CONSTRUCT_TEXT);
			}
			else
			{
				$scheme = null;
			}
			$args = ($type !== null) ? array($term, $scheme, null, $type) : array($term, $scheme, null);
			$categories[] = $registry->create('Category', $args);
		}
		return $categories;
	}

	/**
	 * Parse DC subject elements into Category objects.
	 *
	 * @param array $tags Raw tag data
	 * @param object $caller Object with sanitize() method
	 * @param SimplePie_Registry $registry
	 * @param string|null $type Optional type label for the category
	 * @return SimplePie_Category[]
	 */
	public static function parse_dc_categories($tags, $caller, $registry, $type = null)
	{
		$categories = array();
		foreach ((array) $tags as $category)
		{
			$args = ($type !== null)
				? array($caller->sanitize($category['data'], SIMPLEPIE_CONSTRUCT_TEXT), null, null, $type)
				: array($caller->sanitize($category['data'], SIMPLEPIE_CONSTRUCT_TEXT), null, null);
			$categories[] = $registry->create('Category', $args);
		}
		return $categories;
	}

	/**
	 * Normalize IANA link relations in a links array.
	 *
	 * Handles mapping between short relation names and full IANA URIs,
	 * and deduplicates link values.
	 *
	 * @param array &$links Links array to normalize (modified in place)
	 * @param SimplePie_Registry $registry
	 */
	public static function normalize_link_relations(&$links, $registry)
	{
		$keys = array_keys($links);
		foreach ($keys as $key)
		{
			if ($registry->call('Misc', 'is_isegment_nz_nc', array($key)))
			{
				if (isset($links[SIMPLEPIE_IANA_LINK_RELATIONS_REGISTRY . $key]))
				{
					$links[SIMPLEPIE_IANA_LINK_RELATIONS_REGISTRY . $key] = array_merge($links[$key], $links[SIMPLEPIE_IANA_LINK_RELATIONS_REGISTRY . $key]);
					$links[$key] =& $links[SIMPLEPIE_IANA_LINK_RELATIONS_REGISTRY . $key];
				}
				else
				{
					$links[SIMPLEPIE_IANA_LINK_RELATIONS_REGISTRY . $key] =& $links[$key];
				}
			}
			elseif (substr($key, 0, 41) === SIMPLEPIE_IANA_LINK_RELATIONS_REGISTRY)
			{
				$links[substr($key, 41)] =& $links[$key];
			}
			$links[$key] = array_unique($links[$key]);
		}
	}

	/**
	 * Parse latitude from geo/georss tags.
	 *
	 * @param array|null $geo_tags W3C Basic Geo lat tags
	 * @param array|null $georss_tags GeoRSS point tags
	 * @return float|null
	 */
	public static function parse_latitude($geo_tags, $georss_tags)
	{
		if ($geo_tags)
		{
			return (float) $geo_tags[0]['data'];
		}
		elseif ($georss_tags && preg_match('/^((?:-)?[0-9]+(?:\.[0-9]+)) ((?:-)?[0-9]+(?:\.[0-9]+))$/', trim($georss_tags[0]['data']), $match))
		{
			return (float) $match[1];
		}

		return null;
	}

	/**
	 * Parse longitude from geo/georss tags.
	 *
	 * @param array|null $geo_long_tags W3C Basic Geo long tags
	 * @param array|null $geo_lon_tags W3C Basic Geo lon tags
	 * @param array|null $georss_tags GeoRSS point tags
	 * @return float|null
	 */
	public static function parse_longitude($geo_long_tags, $geo_lon_tags, $georss_tags)
	{
		if ($geo_long_tags)
		{
			return (float) $geo_long_tags[0]['data'];
		}
		elseif ($geo_lon_tags)
		{
			return (float) $geo_lon_tags[0]['data'];
		}
		elseif ($georss_tags && preg_match('/^((?:-)?[0-9]+(?:\.[0-9]+)) ((?:-)?[0-9]+(?:\.[0-9]+))$/', trim($georss_tags[0]['data']), $match))
		{
			return (float) $match[2];
		}

		return null;
	}
}
