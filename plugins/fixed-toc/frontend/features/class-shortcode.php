<?php



/**
 * Add shortcode feature.
 *
 * @since 3.1.0
 */
class Fixedtoc_Shortcode {

	/**
	 * An object of TOC.
	 *
	 * @since 3.1.0
	 * @access private
	 *
	 * @var object
	 */
	private $obj_toc;

	/**
	 * Constructor
	 *
	 * @since 3.1.0
	 * @access public
	 *
	 * @param Fixedtoc_Dom $obj_toc
	 */
	public function __construct( Fixedtoc_Dom $obj_toc ) {
		$this->obj_toc = $obj_toc;

		add_shortcode( 'toc', array( $this, 'to_toc' ) );
	}

	/**
	 * A callback function of the [toc] shortcode.
	 *
	 * @since 3.1.0
	 * @access public
	 *
	 * @param array $attrs
	 * @param string $content
	 * @param string $tag
	 *
	 * @return string
	 *
	 * @noinspection PhpUnusedParameterInspection
	 */
	public function to_toc( $attrs, $content, $tag ) {
		return $this->obj_toc->get_html();
	}

}