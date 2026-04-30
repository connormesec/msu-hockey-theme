<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function ch_sponsors_admin_menu() {
	add_theme_page(
		'Sponsors',
		'Sponsors',
		'manage_options',
		'ch-sponsors',
		'ch_sponsors_admin_page'
	);
}
add_action( 'admin_menu', 'ch_sponsors_admin_menu' );

function ch_sponsors_enqueue_media( $hook ) {
	if ( $hook !== 'appearance_page_ch-sponsors' ) return;
	wp_enqueue_media();
	wp_enqueue_script(
		'ch-sponsors-admin',
		get_stylesheet_directory_uri() . '/js/sponsors-admin.js',
		array( 'jquery', 'jquery-ui-sortable' ),
		filemtime( get_stylesheet_directory() . '/js/sponsors-admin.js' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'ch_sponsors_enqueue_media' );

function ch_sponsors_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) return;

	if ( isset( $_POST['ch_sponsors_nonce'] ) && wp_verify_nonce( $_POST['ch_sponsors_nonce'], 'ch_save_sponsors' ) ) {
		$raw     = isset( $_POST['ch_sponsor'] ) ? (array) $_POST['ch_sponsor'] : array();
		$cleaned = array();
		foreach ( $raw as $entry ) {
			$logo_url = isset( $entry['logo_url'] ) ? esc_url_raw( $entry['logo_url'] ) : '';
			if ( ! $logo_url ) continue;
			$cleaned[] = array(
				'logo_url' => $logo_url,
				'logo_id'  => isset( $entry['logo_id'] ) ? absint( $entry['logo_id'] ) : 0,
				'link_url' => isset( $entry['link_url'] ) ? esc_url_raw( $entry['link_url'] ) : '',
				'name'     => isset( $entry['name'] ) ? sanitize_text_field( $entry['name'] ) : '',
			);
		}
		update_option( 'ch_sponsors', $cleaned );
		echo '<div class="notice notice-success is-dismissible"><p><strong>Sponsors saved.</strong></p></div>';
	}

	$sponsors = get_option( 'ch_sponsors', array() );
	?>
	<div class="wrap">
		<h1>Sponsors</h1>
		<p style="color:#666;margin-bottom:20px;">Add sponsor logos to display in the footer above the CTA band. Logos of any size and proportion display uniformly in fixed-size frames.</p>
		<form method="post">
			<?php wp_nonce_field( 'ch_save_sponsors', 'ch_sponsors_nonce' ); ?>
			<div id="ch-sponsor-rows">
				<?php foreach ( $sponsors as $i => $s ) : ?>
				<div class="ch-sponsor-row" style="display:flex;gap:16px;align-items:flex-start;margin-bottom:12px;padding:16px;background:#f9f9f9;border:1px solid #ddd;border-radius:4px;">
					<div class="ch-sponsor-handle" style="flex-shrink:0;display:flex;align-items:center;align-self:center;cursor:grab;color:#bbb;font-size:22px;line-height:1;user-select:none;" title="Drag to reorder">&#8942;</div>
					<div class="ch-sponsor-thumb" style="flex-shrink:0;width:130px;height:60px;background:#1a1a1a;display:flex;align-items:center;justify-content:center;border-radius:4px;overflow:hidden;">
						<img class="ch-sponsor-preview" src="<?php echo esc_attr( $s['logo_url'] ); ?>" style="max-width:100%;max-height:100%;object-fit:contain;<?php echo $s['logo_url'] ? '' : 'display:none;'; ?>">
					</div>
					<div style="display:flex;flex-direction:column;gap:8px;">
						<input type="hidden" class="ch-sponsor-logo-id"  name="ch_sponsor[<?php echo $i; ?>][logo_id]"  value="<?php echo esc_attr( $s['logo_id'] ); ?>">
						<input type="hidden" class="ch-sponsor-logo-url" name="ch_sponsor[<?php echo $i; ?>][logo_url]" value="<?php echo esc_attr( $s['logo_url'] ); ?>">
						<button type="button" class="button ch-sponsor-upload-btn">Choose Logo</button>
						<input type="url"  name="ch_sponsor[<?php echo $i; ?>][link_url]" value="<?php echo esc_attr( $s['link_url'] ); ?>" placeholder="Sponsor website URL (optional)" style="width:300px;">
						<input type="text" name="ch_sponsor[<?php echo $i; ?>][name]"     value="<?php echo esc_attr( $s['name'] ); ?>"     placeholder="Sponsor name (used as alt text)" style="width:300px;">
					</div>
					<button type="button" class="button ch-sponsor-remove-btn" style="margin-left:auto;color:#b00;">&#10005; Remove</button>
				</div>
				<?php endforeach; ?>
			</div>
			<p style="margin-top:8px;">
				<button type="button" class="button button-secondary" id="ch-add-sponsor">+ Add Sponsor</button>
			</p>
			<?php submit_button( 'Save Sponsors' ); ?>
		</form>
	</div>
	<?php
}
