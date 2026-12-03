<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class UniRate_REST_API {

	private const NAMESPACE = 'unirate/v1';

	public function init(): void {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	public function register_routes(): void {
		register_rest_route(
			self::NAMESPACE,
			'/rate',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'handle_rate' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'from' => $this->currency_arg(),
					'to'   => $this->currency_arg(),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/convert',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'handle_convert' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'from'   => $this->currency_arg(),
					'to'     => $this->currency_arg(),
					'amount' => array(
						'required'          => true,
						'validate_callback' => array( __CLASS__, 'is_valid_amount' ),
						'sanitize_callback' => array( __CLASS__, 'sanitize_amount' ),
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/currencies',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'handle_currencies' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	public function handle_rate( WP_REST_Request $request ): WP_REST_Response {
		$client = $this->get_client();
		if ( null === $client ) {
			return new WP_REST_Response( array( 'error' => 'UniRate API key not configured.' ), 503 );
		}
		try {
			$rate = $client->get_rate(
				(string) $request->get_param( 'from' ),
				(string) $request->get_param( 'to' )
			);
			return new WP_REST_Response( array( 'rate' => $rate ), 200 );
		} catch ( UniRate_Rate_Limit_Exception $e ) {
			return new WP_REST_Response( array( 'error' => 'Rate limit exceeded.' ), 429 );
		} catch ( UniRate_Currency_Exception $e ) {
			return new WP_REST_Response( array( 'error' => 'Currency not found.' ), 404 );
		} catch ( UniRate_Exception $e ) {
			return new WP_REST_Response( array( 'error' => 'Unable to fetch rate.' ), 502 );
		}
	}

	public function handle_convert( WP_REST_Request $request ): WP_REST_Response {
		$client = $this->get_client();
		if ( null === $client ) {
			return new WP_REST_Response( array( 'error' => 'UniRate API key not configured.' ), 503 );
		}
		try {
			// Convert from the cached pair rate rather than calling /api/convert
			// per amount, so visitors typing arbitrary amounts can't bypass the
			// transient cache and drain the site owner's API quota.
			$rate = $client->get_rate(
				(string) $request->get_param( 'from' ),
				(string) $request->get_param( 'to' )
			);
			if ( ! is_float( $rate ) ) {
				return new WP_REST_Response( array( 'error' => 'Currency not found.' ), 404 );
			}
			$result = $rate * (float) $request->get_param( 'amount' );
			return new WP_REST_Response( array( 'result' => $result ), 200 );
		} catch ( UniRate_Rate_Limit_Exception $e ) {
			return new WP_REST_Response( array( 'error' => 'Rate limit exceeded.' ), 429 );
		} catch ( UniRate_Currency_Exception $e ) {
			return new WP_REST_Response( array( 'error' => 'Currency not found.' ), 404 );
		} catch ( UniRate_Exception $e ) {
			return new WP_REST_Response( array( 'error' => 'Unable to convert amount.' ), 502 );
		}
	}

	public function handle_currencies( WP_REST_Request $request ): WP_REST_Response {
		$client = $this->get_client();
		if ( null === $client ) {
			return new WP_REST_Response( array( 'error' => 'UniRate API key not configured.' ), 503 );
		}
		try {
			$currencies = $client->get_currencies();
			return new WP_REST_Response( array( 'currencies' => $currencies ), 200 );
		} catch ( UniRate_Exception $e ) {
			return new WP_REST_Response( array( 'error' => 'Unable to fetch currencies.' ), 502 );
		}
	}

	/** @return array<string,mixed> */
	private function currency_arg(): array {
		return array(
			'required'          => true,
			'validate_callback' => array( __CLASS__, 'is_valid_currency' ),
			'sanitize_callback' => array( __CLASS__, 'sanitize_currency' ),
		);
	}

	/** ISO 4217-style three-letter code. */
	public static function is_valid_currency( $value ): bool {
		return is_string( $value ) && 1 === preg_match( '/^[A-Za-z]{3}$/', $value );
	}

	public static function sanitize_currency( $value ): string {
		return strtoupper( sanitize_text_field( (string) $value ) );
	}

	public static function is_valid_amount( $value ): bool {
		return is_numeric( $value ) && (float) $value >= 0 && (float) $value <= 1e12;
	}

	public static function sanitize_amount( $value ): float {
		return (float) $value;
	}

	private function get_client(): ?UniRate_Client {
		$key = UniRate_Settings::get_api_key();
		if ( '' === $key ) {
			return null;
		}
		return new UniRate_Client( $key );
	}
}
