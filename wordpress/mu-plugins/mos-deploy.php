<?php
/**
 * Plugin Name: MOS - przycisk "Aktualizuj stronę"
 * Description: Uruchamia na GitHubie przebudowanie strony Astro i wgranie jej na serwer (plik .github/workflows/deploy.yml w repozytorium). Przycisk na górnym pasku panelu, stan ostatniej aktualizacji w Kokpicie.
 * Version: 1.0
 *
 * Instalacja: wgraj ten plik do public_html/cms/wp-content/mu-plugins/ (obok mos-headless.php).
 * Wtyczka nic nie robi, dopóki w public_html/cms/wp-config.php nie ma tokenu:
 *
 *   define( 'MOS_DEPLOY_TOKEN', '...' );
 *
 * Token: GitHub -> Settings -> Developer settings -> Fine-grained tokens, dostęp tylko do
 * repozytorium strony, uprawnienie "Actions: Read and write". Pozwala wyłącznie uruchomić
 * i odczytać stan automatu - nie daje dostępu do kodu ani do serwera. Szczegóły w README.
 *
 * Opcjonalnie w wp-config.php (gdy repozytorium zmieni właściciela lub nazwę):
 *   define( 'MOS_DEPLOY_REPO', 'wlasciciel/nazwa-repozytorium' );
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MOS_DEPLOY_DEFAULT_REPO = 'jakubwawrzyn-ignisferi/osrodek';
const MOS_DEPLOY_WORKFLOW     = 'deploy.yml';
const MOS_DEPLOY_BRANCH       = 'main';
// Kto widzi przycisk: autorzy, redaktorzy i administratorzy (każdy, kto może publikować wpisy).
const MOS_DEPLOY_CAPABILITY = 'publish_posts';

function mos_deploy_enabled() {
	return defined( 'MOS_DEPLOY_TOKEN' ) && MOS_DEPLOY_TOKEN;
}

function mos_deploy_api( $method, $path, $body = null ) {
	$repo = defined( 'MOS_DEPLOY_REPO' ) ? MOS_DEPLOY_REPO : MOS_DEPLOY_DEFAULT_REPO;
	$args = array(
		'method'  => $method,
		'timeout' => 10,
		'headers' => array(
			'Authorization'        => 'Bearer ' . MOS_DEPLOY_TOKEN,
			'Accept'               => 'application/vnd.github+json',
			'X-GitHub-Api-Version' => '2022-11-28',
			'User-Agent'           => 'mos-wordpress',
		),
	);
	if ( null !== $body ) {
		$args['headers']['Content-Type'] = 'application/json';
		$args['body']                    = wp_json_encode( $body );
	}
	$url = 'https://api.github.com/repos/' . $repo . '/actions/workflows/' . MOS_DEPLOY_WORKFLOW . $path;
	return wp_remote_request( $url, $args );
}

/**
 * Stan ostatniego uruchomienia automatu. Zapamiętywany na 20 s, żeby nie pytać GitHuba
 * przy każdym odświeżeniu Kokpitu.
 */
function mos_deploy_last_run( $fresh = false ) {
	$cached = get_transient( 'mos_deploy_last_run' );
	if ( ! $fresh && false !== $cached ) {
		return $cached;
	}
	$response = mos_deploy_api( 'GET', '/runs?per_page=1' );
	$code     = wp_remote_retrieve_response_code( $response );
	if ( is_wp_error( $response ) || 200 !== $code ) {
		// Błąd też zapamiętujemy (na minutę): gdy GitHub nie odpowiada, Kokpit nie czeka
		// przy każdym odświeżeniu na koniec limitu czasu połączenia.
		$error = array( 'error' => is_wp_error( $response ) ? 0 : $code );
		set_transient( 'mos_deploy_last_run', $error, MINUTE_IN_SECONDS );
		return $error;
	}
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	$run  = $data['workflow_runs'][0] ?? null;
	$info = $run ? array(
		'status'     => $run['status'],
		'conclusion' => $run['conclusion'],
		'started'    => strtotime( $run['run_started_at'] ?? $run['created_at'] ),
		'updated'    => strtotime( $run['updated_at'] ),
		'url'        => $run['html_url'],
	) : array();
	set_transient( 'mos_deploy_last_run', $info, 20 );
	return $info;
}

function mos_deploy_error_text( $code ) {
	switch ( $code ) {
		case 401:
			return 'Token GitHuba wygasł albo jest nieprawidłowy. Trzeba wygenerować nowy i wpisać go do wp-config.php (instrukcja w README repozytorium).';
		case 403:
		case 404:
			return 'Token nie ma dostępu do automatu albo zmieniła się nazwa repozytorium (kod ' . $code . ').';
		case 0:
			return 'Brak połączenia z GitHubem. Spróbuj ponownie za kilka minut.';
		default:
			return 'GitHub odrzucił żądanie (kod ' . $code . ').';
	}
}

function mos_deploy_url() {
	return wp_nonce_url( admin_url( 'admin-post.php?action=mos_deploy' ), 'mos_deploy' );
}

/**
 * Przycisk na górnym pasku panelu.
 */
add_action(
	'admin_bar_menu',
	function ( $bar ) {
		if ( ! is_admin() || ! mos_deploy_enabled() || ! current_user_can( MOS_DEPLOY_CAPABILITY ) ) {
			return;
		}
		$bar->add_node(
			array(
				'id'    => 'mos-deploy',
				'title' => '<span class="ab-icon dashicons dashicons-update" style="top:2px"></span>Aktualizuj stronę',
				'href'  => mos_deploy_url(),
				'meta'  => array( 'title' => 'Przebuduj stronę z aktualnymi treściami z WordPressa' ),
			),
			100
		);
	},
	100
);

/**
 * Kliknięcie przycisku: uruchomienie automatu na GitHubie.
 */
add_action(
	'admin_post_mos_deploy',
	function () {
		if ( ! mos_deploy_enabled() || ! current_user_can( MOS_DEPLOY_CAPABILITY ) ) {
			wp_die( 'Brak uprawnień.', 403 );
		}
		check_admin_referer( 'mos_deploy' );

		$back = wp_get_referer() ? wp_get_referer() : admin_url();
		$back = remove_query_arg( array( 'mos_deploy', 'mos_deploy_code' ), $back );

		// Ochrona przed wielokrotnym kliknięciem: najwyżej jedno uruchomienie na minutę.
		if ( get_transient( 'mos_deploy_clicked' ) ) {
			wp_safe_redirect( add_query_arg( 'mos_deploy', 'busy', $back ) );
			exit;
		}

		$response = mos_deploy_api( 'POST', '/dispatches', array( 'ref' => MOS_DEPLOY_BRANCH ) );
		$code     = is_wp_error( $response ) ? 0 : wp_remote_retrieve_response_code( $response );

		if ( 204 === $code ) {
			set_transient( 'mos_deploy_clicked', 1, MINUTE_IN_SECONDS );
			delete_transient( 'mos_deploy_last_run' );
			wp_safe_redirect( add_query_arg( 'mos_deploy', 'ok', $back ) );
		} else {
			wp_safe_redirect( add_query_arg( array( 'mos_deploy' => 'error', 'mos_deploy_code' => $code ), $back ) );
		}
		exit;
	}
);

/**
 * Komunikat po kliknięciu.
 */
add_action(
	'admin_notices',
	function () {
		if ( ! isset( $_GET['mos_deploy'] ) || ! current_user_can( MOS_DEPLOY_CAPABILITY ) ) {
			return;
		}
		$result = sanitize_key( $_GET['mos_deploy'] );
		$status = '<a href="' . esc_url( admin_url() ) . '">Kokpicie</a>';
		if ( 'ok' === $result ) {
			echo '<div class="notice notice-success is-dismissible"><p><strong>Aktualizacja strony uruchomiona.</strong> Zmiany pojawią się na stronie za kilka minut. Stan aktualizacji widać w ' . $status . '.</p></div>';
		} elseif ( 'busy' === $result ) {
			echo '<div class="notice notice-info is-dismissible"><p>Aktualizacja została już uruchomiona przed chwilą. Stan widać w ' . $status . '.</p></div>';
		} elseif ( 'error' === $result ) {
			$code = isset( $_GET['mos_deploy_code'] ) ? absint( $_GET['mos_deploy_code'] ) : 0;
			echo '<div class="notice notice-error"><p><strong>Nie udało się uruchomić aktualizacji.</strong> ' . esc_html( mos_deploy_error_text( $code ) ) . '</p></div>';
		}
	}
);

/**
 * Kafelek w Kokpicie: stan ostatniej aktualizacji i przycisk.
 */
add_action(
	'wp_dashboard_setup',
	function () {
		if ( ! mos_deploy_enabled() || ! current_user_can( MOS_DEPLOY_CAPABILITY ) ) {
			return;
		}
		wp_add_dashboard_widget( 'mos_deploy_widget', 'Aktualizacja strony', 'mos_deploy_widget' );

		// Kafelek na górze pierwszej kolumny.
		global $wp_meta_boxes;
		$normal = $wp_meta_boxes['dashboard']['normal']['core'];
		$widget = array( 'mos_deploy_widget' => $normal['mos_deploy_widget'] );
		unset( $normal['mos_deploy_widget'] );
		$wp_meta_boxes['dashboard']['normal']['core'] = array_merge( $widget, $normal );
	}
);

function mos_deploy_widget() {
	$run    = mos_deploy_last_run();
	$format = get_option( 'date_format' ) . ', H:i';

	echo '<p>Zmiany w treściach (strony, aktualności, zdjęcia) pojawiają się na stronie dopiero po aktualizacji. ';
	echo 'Najpierw opublikuj lub zaktualizuj wszystkie zmiany, potem kliknij przycisk.</p>';

	if ( isset( $run['error'] ) ) {
		echo '<p style="color:#b32d2e"><strong>Nie można sprawdzić stanu.</strong> ' . esc_html( mos_deploy_error_text( $run['error'] ) ) . '</p>';
	} elseif ( empty( $run ) ) {
		echo '<p>Strona nie była jeszcze aktualizowana tym przyciskiem.</p>';
	} else {
		if ( 'completed' !== $run['status'] ) {
			$label = '<span style="color:#996800">W toku</span> (rozpoczęta ' . esc_html( wp_date( $format, $run['started'] ) ) . '). Odśwież stronę za minutę lub dwie.';
		} elseif ( 'success' === $run['conclusion'] ) {
			$label = '<span style="color:#007017">Zakończona</span> ' . esc_html( wp_date( $format, $run['updated'] ) ) . '.';
		} elseif ( 'cancelled' === $run['conclusion'] ) {
			$label = 'Anulowana ' . esc_html( wp_date( $format, $run['updated'] ) ) . '.';
		} else {
			$label = '<span style="color:#b32d2e">Nieudana</span> ' . esc_html( wp_date( $format, $run['updated'] ) ) . '. Strona działa dalej, ale zmiany mogły nie zostać wgrane. Spróbuj ponownie, a jeśli błąd się powtarza, przekaż informację osobie technicznej.';
		}
		echo '<p><strong>Ostatnia aktualizacja:</strong> ' . $label . '</p>';
	}

	echo '<p><a class="button button-primary" href="' . esc_url( mos_deploy_url() ) . '">Aktualizuj stronę</a></p>';
	echo '<p class="description">Jeśli usunięto wpis albo stronę lub zmieniono jej adres, stara wersja zostaje pod starym adresem. Jej usunięcie z serwera trzeba zlecić osobie technicznej.</p>';
}
