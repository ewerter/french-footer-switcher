<?php
/**
 * Plugin Name: French Footer Switcher
 * Description: Replaces footer with French version when lang=fr
 * Version: 1.0
 * Author: Ewerton Barbosa
 */

if (!defined('ABSPATH')) exit;

class French_Footer_Switcher {
    
    private $is_french = false;
    
    public function __construct() {
        $this->detect_french_language();
        
        if ($this->is_french) {
            add_action('wp_head', array($this, 'inject_french_footer_css'), 1);
            add_action('wp_footer', array($this, 'inject_french_footer_html'), 0);
        }
        
        add_action('wp_footer', array($this, 'debug_info'), 999);
    }
    
    private function detect_french_language() {
        if (function_exists('icl_get_current_language')) {
            $current_lang = icl_get_current_language();
            if ($current_lang === 'fr') {
                $this->is_french = true;
                return;
            }
        }
        
        $url_lang = isset($_GET['lang']) ? sanitize_text_field($_GET['lang']) : '';
        if ($url_lang === 'fr') {
            $this->is_french = true;
            return;
        }
        
        $lang = get_bloginfo('language');
        if (strpos($lang, 'fr') === 0) {
            $this->is_french = true;
            return;
        }
    }
    
    public function inject_french_footer_css() {
        ?>
        <style id="french-footer-styles">
        /* HIDE DEFAULT FOOTER */
        footer.wp-block-template-part:not(.french-footer-custom) {
            display: none !important;
            visibility: hidden !important;
            height: 0 !important;
            overflow: hidden !important;
        }
        
        /* SHOW FRENCH FOOTER */
        footer.french-footer-custom {
            display: block !important;
            visibility: visible !important;
        }
        
        /* Footer Base */
        .french-footer-custom {
            /* width: 100%; */
            background-color: #c50a71;
            margin: 0;
            padding: 40px 20px;
            color: white;
        }
        
        /* Title */
        .french-footer-custom .footer-title {
            text-align: center;
            font-size: 25px;
            font-weight: 700 !important;
            margin: 0 0 30px 0;
            color: white;
        }
        
        /* Main Container */
        .french-footer-custom .footer-main-container {
            display: flex;
            flex-wrap: nowrap;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto 30px auto;
            align-items: flex-start;
        }
        
        /* Logo Column */
        .french-footer-custom .footer-logo {
            flex: 0 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 60px;
        }
        
        .french-footer-custom .footer-logo img {
            max-width: 102px;
            width: 100%;
            height: auto;
        }
        
        /* Social Media Columns Container */
        .french-footer-custom .footer-social-wrapper {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        /* CUPE NS Section */
        .french-footer-custom .social-section-cupe-ns {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .french-footer-custom .social-section-title {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
            text-align: center;
            color: white;
        }
        
        .french-footer-custom .social-icons-row {
            display: flex;
            gap: 15px;
            justify-content: center;
            align-items: center;
        }
        
        .french-footer-custom .social-icon {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .french-footer-custom .social-icon:hover {
            /* transform: scale(1.1); */
        }
        
        .french-footer-custom .social-icon svg {
            width: 25px;
            height: 25px;
            fill: white;
        }
        
        /* CUPELTCandDCS Section */
        .french-footer-custom .social-section-cupeltc {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 20px;
        }
        
        .french-footer-custom .cupeltc-text {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
            color: white;
        }
        
        /* Subscribe Column */
        .french-footer-custom .footer-subscribe {
            flex: 0 0 auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
            align-items: center;
            text-align: center;
        }
        
        .french-footer-custom .subscribe-text {
            font-size: 18px;
            margin: 0;
            line-height: 1.5;
            
        }
        
        .french-footer-custom .subscribe-btn {
            background-color: white;
            color: #c50a71;
            border: none;
            padding: 10px 30px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .french-footer-custom .subscribe-btn:hover {
            background-color: #f0f0f0;
            /* transform: translateY(-2px); */
        }
        
        /* Bottom Links Row */
        .french-footer-custom .footer-links-row {
            display: flex;
            justify-content: flex-end;
            max-width: 1200px;
            margin: 30px auto 20px auto;
            padding-right: 20px;
        }
        
        .french-footer-custom .footer-links-row a {
            color: white;
            text-decoration: underline;
            font-size: 14px;
        }
        
        .french-footer-custom .footer-links-row a:hover {
            opacity: 0.8;
        }
        
        /* Separator */
        .french-footer-custom .footer-separator {
            border: 0;
            border-top: 1px solid rgba(255, 255, 255, 0.3);
            max-width: 1200px;
            margin: 20px auto;
        }
        
        /* Bottom Info */
        .french-footer-custom .footer-bottom {
            display: flex;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            font-size: 13px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .french-footer-custom .footer-bottom p {
            margin: 0;
            line-height: 1.6;
        }
        
        /* Mobile Responsive */
        @media (max-width: 1024px) {
            .french-footer-custom .footer-main-container {
                flex-wrap: wrap;
                gap: 30px;
            }
            
            .french-footer-custom .footer-logo {
                flex: 1 1 100%;
                justify-content: center;
            }
            
            .french-footer-custom .footer-social-wrapper {
                flex: 1 1 100%;
            }
            
            .french-footer-custom .footer-subscribe {
                flex: 1 1 100%;
            }
        }
        
        @media (max-width: 768px) {
            .french-footer-custom .footer-main-container {
                flex-direction: column;
                align-items: center;
            }
            
            .french-footer-custom .footer-links-row {
                justify-content: center;
                text-align: center;
            }
            
            .french-footer-custom .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
            
            .french-footer-custom .social-section-cupeltc {
                flex-direction: column;
                gap: 10px;
            }
        }
        </style>
        <?php
    }
    
    public function inject_french_footer_html() {
        $logo_url = 'https://mib.mzk.mybluehost.me/wp-content/uploads/2025/11/CUPENSnobg.png';
        $logo2_url = 'https://mib.mzk.mybluehost.me/wp-content/uploads/2025/11/Logo-LTC-Committee-Circle.png';
        $instagram_url = 'https://www.instagram.com/cupenovascotia/?hl=en';
        $twitter_url = 'https://x.com/cupenat';
        $bluesky_url = 'https://bsky.app/profile/cupens.bsky.social';
        $facebook_url = 'https://www.facebook.com/CUPELTCandDCS';
        $subscribe_url = 'https://cupe.ca/list-subscribe';
        $privacy_url = 'https://scfp.ca/politique-sur-la-confidentialite';
        $report_url = 'https://scfp.ca/communiquez-avec-nous';
        
        ?>
        <footer class="french-footer-custom wp-block-template-part">
            
            <!-- Title -->
            <p class="footer-title">Médias sociaux du SCFP</p>
            
            <!-- Main Container -->
            <div class="footer-main-container">
                
                <!-- Logo Column -->
                <div class="footer-logo">
                    <a href="<?php echo esc_url(home_url('/?lang=fr')); ?>">
                        <img src="<?php echo esc_url($logo_url); ?>" alt="CUPE Logo">
                    </a>
                    <a href="<?php echo esc_url(home_url('/?lang=fr')); ?>">
                        <img src="<?php echo esc_url($logo2_url); ?>" alt="CUPE Logo">
                    </a>
                </div>
                
                <!-- Social Media Wrapper -->
                <div class="footer-social-wrapper">
                    
                    <!-- CUPE NS Section -->
                    <div class="social-section-cupe-ns">
                        <p class="social-section-title">SCFP N.É.</p>
                        <div class="social-icons-row">
                            <!-- Instagram -->
                            <a href="<?php echo esc_url($instagram_url); ?>" target="_blank" rel="noopener" class="social-icon">
                                <svg viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/>
                                </svg>
                            </a>
                            <!-- X (Twitter) -->
                            <a href="<?php echo esc_url($twitter_url); ?>" target="_blank" rel="noopener" class="social-icon">
                                <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.6 0.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867 -5.07 -4.425 5.07H0.316l5.733 -6.57L0 0.75h5.063l3.495 4.633L12.601 0.75Zm-0.86 13.028h1.36L4.323 2.145H2.865z"/>
                                </svg>
                            </a>
                            <!-- Bluesky -->
                            <a href="<?php echo esc_url($bluesky_url); ?>" target="_blank" rel="noopener" class="social-icon">
                                <svg viewBox="0 0 50 50" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M25 22.5c-2.265 -4.404 -8.429 -12.61 -14.163 -16.656C5.346 1.967 3.252 2.638 1.879 3.26 0.290 3.975 0 6.417 0 7.85c0 1.438 0.788 11.771 1.3 13.498 1.698 5.7 7.735 7.625 13.298 7.008 0.283 -0.042 0.573 -0.081 0.865 -0.117 -0.288 0.046 -0.575 0.083 -0.865 0.117 -8.15 1.208 -15.39 4.177 -5.896 14.746 10.444 10.813 14.313 -2.319 16.298 -8.975 1.985 6.656 4.271 19.315 16.11 8.975 8.89 -8.975 2.442 -13.538 -5.708 -14.746a18.21 18.21 0 0 1 -0.865 -0.117c0.292 0.035 0.581 0.075 0.865 0.117 5.563 0.619 11.6 -1.308 13.298 -7.008 0.513 -1.725 1.3 -12.063 1.3 -13.496 0 -1.438 -0.290 -3.877 -1.879 -4.596 -1.373 -0.621 -3.467 -1.292 -8.958 2.583C33.429 9.892 27.265 18.098 25 22.5Z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    
                    <!-- CUPELTCandDCS Section -->
                    <div class="social-section-cupeltc">
                        <p class="cupeltc-text">SCFPLTetSLD</p>
                        <a href="<?php echo esc_url($facebook_url); ?>" target="_blank" rel="noopener" class="social-icon">
                            <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                <path d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.78 90.69 226.38 209.25 245V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.28c-30.8 0-40.41 19.12-40.41 38.73V256h68.78l-11 71.69h-57.78V501C413.31 482.38 504 379.78 504 256z"/>
                            </svg>
                        </a>
                    </div>
                    
                </div>
                
                <!-- Subscribe Column -->
                <div class="footer-subscribe">
                    <p class="subscribe-text">Ne manquez rien des infos du SCFP:</p>
                    <a href="<?php echo esc_url($subscribe_url); ?>" class="subscribe-btn" target="_blank" rel="noopener">Abonner</a>
                </div>
                
            </div>
            
            <!-- Privacy Links Row -->
            <div class="footer-links-row">
                <p>
                    <a href="<?php echo esc_url($privacy_url); ?>" target="_blank" rel="noopener">Politique sur la confidentialité</a> | 
                    <a href="<?php echo esc_url($report_url); ?>" target="_blank" rel="noopener">Signaler un problème</a>
                </p>
            </div>
            
            <!-- Separator -->
            <hr class="footer-separator">
            
            <!-- Bottom Contact Info -->
            <div class="footer-bottom">
                <p>271 Brownlow Avenue, B3B 1W6, Dartmouth, NS</p>
                <p>Tél: (902) 455-4180 | Fax: (902) 455-5915</p>
            </div>
            
        </footer>
        <?php
    }
    
    public function debug_info() {
        ?>
        <script>
        console.log('=== French Footer Switcher Debug v2.0 ===');
        console.log('Is French:', <?php echo $this->is_french ? 'true' : 'false'; ?>);
        console.log('French Footers Found:', document.querySelectorAll('.french-footer-custom').length);
        
        if (document.querySelectorAll('.french-footer-custom').length > 0) {
            console.log('✅ French footer successfully injected!');
        }
        </script>
        <?php
    }
}

new French_Footer_Switcher();

register_activation_hook(__FILE__, function() {
    error_log('French Footer Switcher v2.0 activated');
    flush_rewrite_rules();
});
