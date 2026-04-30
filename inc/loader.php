<?php
if ( !defined( 'ABSPATH' ) ) exit;

function ch_loading_screen() {
    $logo_url = home_url( '/wp-content/uploads/2026/04/bobcatLogoNoBack-e1502419374759.png' );
    ?>
    <div id="ch-loader">
        <div class="ch-loader__content">
            <div class="ch-loader__stage">
                <span class="ch-loader__ring"></span>
                <span class="ch-loader__ring"></span>
                <span class="ch-loader__ring"></span>
                <span class="ch-loader__ring"></span>
                <img src="<?php echo esc_url( $logo_url ); ?>" alt="Loading" class="ch-loader__logo">
            </div>
        </div>
    </div>
    <style>
        body.ch-loading {
            overflow-y: scroll !important;
        }

        #ch-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--bg, #00112a);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        #ch-loader.hide {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .ch-loader__content {
            text-align: center;
        }

        .ch-loader__stage {
            position: relative;
            width: 140px;
            height: 140px;
            display: inline-block;
        }

        .ch-loader__logo {
            position: relative;
            width: 140px;
            height: 140px;
            object-fit: contain;
            z-index: 2;
            animation: chLoaderFadeIn 0.6s ease both;
        }

        .ch-loader__ring {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 140px;
            height: 140px;
            margin-top: -70px;
            margin-left: -70px;
            border-radius: 50%;
            border: 2px solid var(--white, #ffffff);
            opacity: 0;
            transform: scale(1);
            animation: chRipple 2.8s cubic-bezier(0.22, 0.61, 0.36, 1) infinite;
            z-index: 1;
            pointer-events: none;
        }

        .ch-loader__ring:nth-child(1) {
            border-color: var(--white, #ffffff);
            animation-delay: 0s;
        }
        .ch-loader__ring:nth-child(2) {
            border-color: var(--gold, #b9975b);
            animation-delay: 0.9s;
        }
        .ch-loader__ring:nth-child(3) {
            border-color: var(--white, #ffffff);
            animation-delay: 1.8s;
        }
        .ch-loader__ring:nth-child(4) {
            border-color: var(--gold, #b9975b);
            animation-delay: 2.7s;
        }

        @keyframes chRipple {
            0% {
                transform: scale(1);
                opacity: 0.75;
            }
            100% {
                transform: scale(2.6);
                opacity: 0;
            }
        }

        @keyframes chLoaderFadeIn {
            from { opacity: 0; transform: scale(0.85); }
            to   { opacity: 1; transform: scale(1); }
        }
    </style>
    <script>
        (function() {
            document.body.classList.add('ch-loading');
            window.addEventListener('load', function() {
                setTimeout(function() {
                    document.getElementById('ch-loader').classList.add('hide');
                    document.body.classList.remove('ch-loading');
                }, 400);
            });
        })();
    </script>
    <?php
}
add_action( 'wp_body_open', 'ch_loading_screen' );
