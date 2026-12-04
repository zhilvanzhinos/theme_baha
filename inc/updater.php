<?php
/** Manual, release-based updates for the Baha parent theme. */
defined( 'ABSPATH' ) || exit;

const BAHA_REPOSITORY = 'zhilvanzhinos/theme_baha';
const BAHA_THEME_SLUG = 'theme_baha';
const BAHA_RELEASE_ASSET = 'theme_baha.zip';

function baha_update_menu() {
	if ( is_multisite() ) {
		add_submenu_page( 'themes.php', 'به‌روزرسانی قالب', 'به‌روزرسانی قالب', 'update_themes', 'baha-update', 'baha_update_screen' );
		return;
	}
	add_theme_page( 'به‌روزرسانی قالب', 'به‌روزرسانی قالب', 'update_themes', 'baha-update', 'baha_update_screen' );
}
add_action( 'admin_menu', 'baha_update_menu' );
add_action( 'network_admin_menu', 'baha_update_menu' );

function baha_update_screen() {
	if ( ! current_user_can( 'update_themes' ) ) {
		wp_die( esc_html__( 'دسترسی کافی ندارید.', 'theme_baha' ), '', array( 'response' => 403 ) );
	}

	$key    = 'baha_update_result_' . get_current_user_id();
	$result = get_site_transient( $key );
	delete_site_transient( $key );
	?>
	<div class="wrap">
		<h1>به‌روزرسانی قالب</h1>
		<?php if ( is_array( $result ) ) : ?>
			<div class="notice <?php echo esc_attr( $result['class'] ); ?>"><p><?php echo esc_html( $result['message'] ); ?></p></div>
		<?php endif; ?>
		<p><?php printf( esc_html__( 'نسخهٔ نصب‌شده %s است.', 'theme_baha' ), esc_html( wp_get_theme( BAHA_THEME_SLUG )->get( 'Version' ) ) ); ?></p>
		<p><?php esc_html_e( 'با این دکمه، آخرین انتشار پایدار GitHub بررسی و در صورت وجود نسخهٔ جدیدتر نصب می‌شود.', 'theme_baha' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="baha_update_theme">
			<?php wp_nonce_field( 'baha_update_theme' ); ?>
			<?php submit_button( 'به‌روزرسانی قالب' ); ?>
		</form>
	</div>
	<?php
}

function baha_handle_update() {
	if ( ! current_user_can( 'update_themes' ) || ( is_multisite() && ! is_super_admin() ) ) {
		wp_die( esc_html__( 'دسترسی کافی ندارید.', 'theme_baha' ), '', array( 'response' => 403 ) );
	}
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		wp_die( esc_html__( 'درخواست نامعتبر است.', 'theme_baha' ), '', array( 'response' => 405 ) );
	}
	check_admin_referer( 'baha_update_theme' );

	$result = baha_update_from_github();
	if ( is_wp_error( $result ) ) {
		$result = array(
			'class'   => 'notice-error',
			'message' => sprintf( __( 'به‌روزرسانی انجام نشد. %s', 'theme_baha' ), $result->get_error_message() ),
		);
	}
	set_site_transient( 'baha_update_result_' . get_current_user_id(), $result, MINUTE_IN_SECONDS );
	wp_safe_redirect( network_admin_url( 'themes.php?page=baha-update' ) );
	exit;
}
add_action( 'admin_post_baha_update_theme', 'baha_handle_update' );

function baha_update_from_github() {
	if ( ! wp_is_file_mod_allowed( 'baha_theme_update' ) ) {
		return new WP_Error( 'baha_file_mods', __( 'تغییر فایل‌ها در تنظیمات وردپرس غیرفعال است.', 'theme_baha' ) );
	}

	require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	if ( ! WP_Upgrader::create_lock( 'baha_theme_update', 15 * MINUTE_IN_SECONDS ) ) {
		return new WP_Error( 'baha_locked', __( 'به‌روزرسانی دیگری در حال اجراست. کمی بعد دوباره امتحان کنید.', 'theme_baha' ) );
	}

	// Keep the lock until after WordPress has finished any shutdown rollback.
	add_action( 'shutdown', static function () {
		WP_Upgrader::release_lock( 'baha_theme_update' );
	}, 110 );

	$theme = wp_get_theme( BAHA_THEME_SLUG );
	if ( ! $theme->exists() || BAHA_THEME_SLUG !== get_template() ) {
		return new WP_Error( 'baha_wrong_theme', __( 'قالب باها باید در پوشهٔ theme_baha نصب و فعال باشد.', 'theme_baha' ) );
	}

	$response = wp_safe_remote_get(
		'https://api.github.com/repos/' . BAHA_REPOSITORY . '/releases/latest',
		array(
			'timeout'             => 15,
			'redirection'         => 0,
			'limit_response_size' => 1024 * 1024,
			'headers'             => array( 'Accept' => 'application/vnd.github+json' ),
		)
	);
	if ( is_wp_error( $response ) ) {
		return $response;
	}
	$status = wp_remote_retrieve_response_code( $response );
	if ( 404 === $status ) {
		return array( 'class' => 'notice-info', 'message' => __( 'هنوز هیچ نسخهٔ پایداری در GitHub منتشر نشده است.', 'theme_baha' ) );
	}
	if ( 200 !== $status ) {
		return new WP_Error( 'baha_github', sprintf( __( 'پاسخ GitHub ناموفق بود (HTTP %d).', 'theme_baha' ), $status ) );
	}

	$release = json_decode( wp_remote_retrieve_body( $response ), true );
	$tag     = $release['tag_name'] ?? '';
	if ( ! is_string( $tag ) || ! preg_match( '/^v([0-9]+\.[0-9]+\.[0-9]+)$/D', $tag, $matches )
		|| ! empty( $release['draft'] ) || ! empty( $release['prerelease'] ) ) {
		return new WP_Error( 'baha_release', __( 'برچسب انتشار پایدار معتبر نیست. قالب برچسب باید v1.2.3 باشد.', 'theme_baha' ) );
	}
	$version = $matches[1];
	if ( version_compare( $version, $theme->get( 'Version' ), '<=' ) ) {
		return array( 'class' => 'notice-info', 'message' => __( 'نسخهٔ جدیدتری برای نصب وجود ندارد.', 'theme_baha' ) );
	}

	$url = 'https://github.com/' . BAHA_REPOSITORY . '/releases/download/' . $tag . '/' . BAHA_RELEASE_ASSET;
	foreach ( (array) ( $release['assets'] ?? array() ) as $asset ) {
		if ( $url === ( $asset['browser_download_url'] ?? '' ) && BAHA_RELEASE_ASSET === ( $asset['name'] ?? '' ) ) {
			$digest = $asset['digest'] ?? '';
			if ( is_string( $digest ) && preg_match( '/^sha256:([a-f0-9]{64})$/D', $digest, $checksum ) ) {
				return baha_install_release( $url, $version, $checksum[1] );
			}
			break;
		}
	}

	return new WP_Error( 'baha_asset', __( 'فایل theme_baha.zip یا هش SHA-256 آن در انتشار GitHub پیدا نشد.', 'theme_baha' ) );
}

function baha_install_release( $url, $version, $checksum ) {
	if ( 'direct' !== get_filesystem_method( array(), get_theme_root( BAHA_THEME_SLUG ) ) ) {
		return new WP_Error( 'baha_filesystem', __( 'وردپرس برای این به‌روزرسانی به دسترسی مستقیم نوشتن در پوشهٔ قالب‌ها نیاز دارد.', 'theme_baha' ) );
	}

	$package = download_url( $url, 90 );
	if ( is_wp_error( $package ) ) {
		return $package;
	}

	$validate = static function ( $source, $remote_source, $upgrader, $extra ) use ( $version ) {
		if ( BAHA_THEME_SLUG !== ( $extra['theme'] ?? '' ) || is_wp_error( $source ) ) {
			return $source;
		}

		global $wp_filesystem;
		$stylesheet = $wp_filesystem->get_contents( trailingslashit( $source ) . 'style.css' );
		if ( BAHA_THEME_SLUG !== basename( $source ) || false === $stylesheet
			|| ! preg_match( '/^[ \t*]*Version:[ \t]*' . preg_quote( $version, '/' ) . '[ \t\r]*$/m', $stylesheet )
			|| ! $wp_filesystem->is_file( trailingslashit( $source ) . 'index.php' )
			|| ! $wp_filesystem->is_file( trailingslashit( $source ) . 'functions.php' ) ) {
			return new WP_Error( 'baha_package', __( 'ساختار فایل ZIP یا نسخهٔ درج‌شده در style.css معتبر نیست.', 'theme_baha' ) );
		}

		return $upgrader->check_package( $source );
	};

	// Provide only this update to the core upgrader for the duration of this request.
	$offer = static function () use ( $package ) {
		return (object) array( 'response' => array( BAHA_THEME_SLUG => array( 'package' => $package ) ) );
	};
	try {
		$actual = hash_file( 'sha256', $package );
		if ( false === $actual || ! hash_equals( $checksum, $actual ) ) {
			return new WP_Error( 'baha_checksum', __( 'هش فایل دانلودشده با انتشار GitHub مطابقت ندارد.', 'theme_baha' ) );
		}

		$skin     = new Automatic_Upgrader_Skin();
		$upgrader = new Theme_Upgrader( $skin );
		add_filter( 'pre_site_transient_update_themes', $offer );
		add_filter( 'upgrader_source_selection', $validate, 10, 4 );
		$result = $upgrader->upgrade( BAHA_THEME_SLUG );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		if ( true !== $result ) {
			return new WP_Error( 'baha_install', __( 'وردپرس نتوانست فایل‌های قالب را نصب کند. دسترسی نوشتن و فضای دیسک را بررسی کنید.', 'theme_baha' ) );
		}
	} finally {
		remove_filter( 'upgrader_source_selection', $validate, 10 );
		remove_filter( 'pre_site_transient_update_themes', $offer );
		wp_delete_file( $package );
	}

	return array(
		'class'   => 'notice-success',
		'message' => sprintf( __( 'قالب با موفقیت به نسخهٔ %s به‌روزرسانی شد.', 'theme_baha' ), $version ),
	);
}
