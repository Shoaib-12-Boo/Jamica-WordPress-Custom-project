<?php
/* Template Name: Custom Login */
echo '<!-- CUSTOM LOGIN TEMPLATE LOADED -->';

get_header();
?>

<div class="auth-wrapper">
    <div class="auth-card">

        <div class="auth-forms">

            <div id="login-form" class="auth-form active">
                <?php
                do_action( 'woocommerce_before_customer_login_form' );
                woocommerce_login_form();
                do_action( 'woocommerce_after_customer_login_form' );
                ?>
            </div>

            <div id="register-form" class="auth-form">
                <form method="post" class="woocommerce-form woocommerce-form-register register">
					<?php do_action( 'woocommerce_register_form_start' ); ?>

					<p class="woocommerce-form-row woocommerce-form-row--wideled wide form-row form-row-wide">
						<label for="reg_email">
							<?php esc_html_e( 'Email address', 'woocommerce' ); ?>
							<span class="required">*</span>
						</label>
						<input type="email" name="email" id="reg_email" autocomplete="email" />
					</p>

					<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
						<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
							<label for="reg_password">
								<?php esc_html_e( 'Password', 'woocommerce' ); ?>
								<span class="required">*</span>
							</label>
							<input type="password" name="password" id="reg_password" autocomplete="new-password" />
						</p>
					<?php endif; ?>

					<?php do_action( 'woocommerce_register_form' ); ?>

					<p class="woocommerce-form-row form-row">
						<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
						<button type="submit" class="woocommerce-Button button" name="register">
							<?php esc_html_e( 'Register', 'woocommerce' ); ?>
						</button>
					</p>

					<?php do_action( 'woocommerce_register_form_end' ); ?>

				</form>

            </div>

        </div>

        <div class="auth-switch">
            <a href="#" id="show-register">Create an account</a>
            <a href="#" id="show-login" style="display:none;">Already have an account?</a>
        </div>

    </div>
</div>

<?php get_footer(); ?>