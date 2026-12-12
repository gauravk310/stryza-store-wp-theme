<?php
/**
 * Landing page template matching the Stryza UI, with a Store button to open the GStore WooCommerce UI.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gstore_is_store_fallback = isset( $_GET['gstore_view'] ) && 'store' === sanitize_text_field( wp_unslash( $_GET['gstore_view'] ) );

if ( $gstore_is_store_fallback ) {
	get_header();
	?>
	<div class="gmk-container gmk-shop">
		<div class="gmk-page__head">
			<h1><?php esc_html_e( 'Store', 'gstore' ); ?></h1>
			<p><?php esc_html_e( 'Install and activate WooCommerce to display your live product catalog, filters, and cart here.', 'gstore' ); ?></p>
		</div>
		<?php if ( have_posts() ) : ?>
			<div class="gmk-posts">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'gmk-post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a>
						<?php endif; ?>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					</article>
				<?php endwhile; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
	get_footer();
	return;
}

$stryza_img_uri  = GSTORE_URI . '/assets/images/stryza/';
$stryza_store_url = function_exists( 'wc_get_page_permalink' ) && wc_get_page_id( 'shop' ) > 0
	? wc_get_page_permalink( 'shop' )
	: add_query_arg( 'gstore_view', 'store', home_url( '/' ) );

$stryza_services = array(
	array(
		'title'       => 'Solar Fitting & Installation Services',
		'image'       => $stryza_img_uri . 'solar-fitting-installation_.jpg',
		'tagline'     => 'End‑to‑end solar solutions for homes, businesses & industries',
		'description' => 'We provide end‑to‑end solar installation solutions for homes, businesses, and industries. Our services ensure maximum energy output, high safety standards, and long‑term performance.',
		'includes'    => array(
			'Complete solar panel installation (Rooftop, ground‑mounted, residential & commercial)',
			'Solar system wiring & electrical setup',
			'Solar inverter installation & configuration',
			'Solar structure fitting & mounting',
			'Battery backup installation (Lithium / Lead Acid)',
			'Solar water heater fitting',
			'Maintenance & repair services',
			'Site survey & energy requirement assessment',
		),
		'whyUs'       => array(
			'Professional technicians',
			'High‑quality components',
			'Fast & reliable installation',
			'Affordable service packages',
			'Long‑term support & maintenance',
		),
	),
	array(
		'title'       => 'EV Electronics Repair & Diagnostic Solutions',
		'image'       => $stryza_img_uri . 'ev-e-repair.jpeg',
		'tagline'     => 'Advanced repair & diagnostics for electric bikes & scooters',
		'description' => 'We provide advanced repair and diagnostic services for electric bikes and scooters, ensuring reliable performance and long life of all major electronic components.',
		'includes'    => array(
			'MCU (Motor Control Unit) Repair & Calibration',
			'DC/BLDC Controller Repair & Replacement',
			'ECU Repair, Testing & Firmware Re‑configuration',
			'All Types of PCB Level Repairing (Battery management, charger, controller, dashboard PCBs)',
			'Throttle, display & wiring harness fault fixing',
			'CAN bus & communication fault diagnosis',
			'Overheating, cutoff, low‑speed & no‑power issue resolution',
			'Battery performance testing & cell balancing',
		),
		'whyUs'       => array(
			'Skilled technicians with EV electronics expertise',
			'High‑precision tools & testing equipment',
			'Fast turnaround & reliable repairs',
			'Affordable service rates',
			'Support for all EV brands',
		),
	),
	array(
		'title'       => 'Drives Repair Services',
		'image'       => $stryza_img_uri . 'driver-reapir.jpeg',
		'tagline'     => 'Expert repair for all types of industrial drives',
		'description' => 'We specialise in diagnosing and repairing variable frequency drives (VFDs), servo drives, and DC drives across all major brands and power ratings, minimising downtime for your operations.',
		'includes'    => array(
			'VFD / Inverter drive repair & testing',
			'Servo drive repair & calibration',
			'DC drive repair & parameter restoration',
			'Drive PCB‑level component replacement',
			'On‑site commissioning & parameter setting',
			'Preventive maintenance for industrial drives',
		),
		'whyUs'       => array(
			'Experienced drive repair engineers',
			'Multi‑brand & multi‑rating support',
			'Fast diagnosis & turnaround',
			'Genuine replacement components',
			'Warranty on repaired units',
		),
	),
	array(
		'title'       => 'Power Supplies Repair Services',
		'image'       => $stryza_img_uri . 'powr-supply-repair.jpeg',
		'tagline'     => 'Reliable repair for SMPS, UPS & industrial power supplies',
		'description' => 'We repair all types of switched‑mode power supplies, UPS systems, and industrial DC power supplies, restoring them to factory specifications with thorough testing before return.',
		'includes'    => array(
			'SMPS repair & voltage regulation restoration',
			'UPS repair & battery management',
			'Industrial DC power supply repair',
			'High‑voltage & server power supply repair',
			'Capacitor & component‑level servicing',
			'Load & burn‑in testing post‑repair',
		),
		'whyUs'       => array(
			'PCB‑level repair expertise',
			'Original‑spec components used',
			'Full load testing before delivery',
			'Cost-effective vs. replacement',
			'Quick turnaround time',
		),
	),
	array(
		'title'       => 'Industrial Machines Power & Control Board Repair',
		'image'       => $stryza_img_uri . 'imp_ppcb_repair.jpeg',
		'tagline'     => 'Restoring CNC, PLC & industrial machine control boards',
		'description' => 'We repair power and control boards for CNC machines, PLCs, HMIs, and a wide range of industrial automation equipment, reducing machine downtime and replacement costs significantly.',
		'includes'    => array(
			'CNC machine control board repair',
			'PLC module repair & firmware recovery',
			'HMI / operator panel repair',
			'Industrial servo & spindle driver board repair',
			'Relay & contactor control board servicing',
			'High‑voltage power board component replacement',
		),
		'whyUs'       => array(
			'Deep industrial electronics expertise',
			'Support for major machine brands',
			'Reduces costly machine replacement',
			'In‑house testing rigs for validation',
			'Long‑term maintenance support',
		),
	),
	array(
		'title'       => 'Medical Electronic Repair Services',
		'image'       => $stryza_img_uri . 'medical-e-reapir.jpeg',
		'tagline'     => 'Precision repair for life‑critical medical equipment',
		'description' => 'We provide careful, precise repair services for medical electronic equipment, following strict quality protocols to ensure accuracy, patient safety, and regulatory compliance.',
		'includes'    => array(
			'Patient monitor & ECG machine repair',
			'Ultrasound & imaging equipment PCB repair',
			'Infusion pump & syringe driver repair',
			'Defibrillator & AED servicing',
			'Dental & surgical equipment electronics repair',
			'Power supply & battery management repair',
		),
		'whyUs'       => array(
			'Strict quality & safety protocols',
			'Calibration post‑repair',
			'Confidential & secure handling',
			'Experienced biomedical electronics team',
			'Preventive maintenance programs',
		),
	),
	array(
		'title'       => 'Testing Equipments & Meters Repair Services',
		'image'       => $stryza_img_uri . 'testing-repair-service.jpeg',
		'tagline'     => 'Accurate repair & calibration for all measuring instruments',
		'description' => 'We repair and calibrate a wide range of testing and measuring instruments — from multimeters and oscilloscopes to industrial process meters — ensuring accurate, reliable readings.',
		'includes'    => array(
			'Multimeter & clamp meter repair',
			'Oscilloscope repair & calibration',
			'Function / signal generator repair',
			'LCR meter & impedance analyzer repair',
			'Power quality analyzer repair',
			'Industrial process & temperature meter repair',
		),
		'whyUs'       => array(
			'Calibration to manufacturer specs',
			'All brands & models supported',
			'Fast & reliable turnaround',
			'Certificate of calibration available',
			'Preventive service contracts',
		),
	),
);

$stryza_products = array(
	array(
		'title'       => 'Solar Plate Cleaning Robot',
		'image'       => $stryza_img_uri . 'solar-cleaning-robot.jpeg',
		'tagline'     => 'Advanced Cleaning Automation for Solar Panels',
		'description' => 'Our Solar Plate Cleaning Robot is designed to ensure maximum solar efficiency by keeping panels dust‑free, water‑free, and performing at peak output. Built for both residential and industrial solar plants, it provides a completely automated, safe, and low‑maintenance cleaning solution.',
		'features'    => array(
			array( 'label' => 'Automatic, waterless cleaning system', 'detail' => 'Removes dust, dirt, bird droppings, and pollutants without water.' ),
			array( 'label' => 'AI‑based path tracking', 'detail' => 'Ensures uniform cleaning and prevents edge drops.' ),
			array( 'label' => 'Lightweight & durable design', 'detail' => 'Suitable for rooftop solar panels, ground‑mount installations, and industrial solar farms.' ),
			array( 'label' => 'High‑efficiency cleaning brushes', 'detail' => 'Designed to protect the panel\'s surface.' ),
			array( 'label' => 'Remote control & timer scheduling', 'detail' => 'Energy‑efficient operation using minimal power.' ),
			array( 'label' => 'Weather‑resistant and long‑life materials', 'detail' => 'Built to last in harsh outdoor environments.' ),
		),
		'benefits'    => array(
			'Improves solar panel efficiency by up to 30%',
			'Reduces manual cleaning cost and risk',
			'Safe for technicians and rooftop structures',
			'High durability with low maintenance',
			'Works effectively in dusty, dry, and hot environments',
		),
		'idealFor'    => array(
			'Residential solar rooftops',
			'Commercial buildings',
			'Industrial solar plants',
			'Solar farms',
			'Government installations',
		),
	),
	array(
		'title'       => 'Electric Torch',
		'image'       => $stryza_img_uri . 'solar-components.png',
		'tagline'     => 'High‑Performance Lighting for Home, Travel & Emergency Use',
		'description' => 'Our Electric Torch delivers powerful illumination with long battery life, durable construction, and reliable performance in any situation. Designed for everyday users, travelers, security professionals, and industrial needs, it provides bright and efficient lighting whenever required.',
		'features'    => array(
			array( 'label' => 'High‑brightness LED light', 'detail' => 'Long‑range beam with energy‑efficient performance.' ),
			array( 'label' => 'Rechargeable lithium battery', 'detail' => 'Long backup time and fast charging.' ),
			array( 'label' => 'Multiple lighting modes', 'detail' => 'High beam, low beam, flashing, SOS.' ),
			array( 'label' => 'Durable metal body', 'detail' => 'Shock‑resistant, heat‑resistant, and long‑lasting.' ),
			array( 'label' => 'Water‑resistant design', 'detail' => 'Suitable for outdoor use, even in light rain.' ),
			array( 'label' => 'Compact & lightweight', 'detail' => 'Easy to carry in pocket, bag, or vehicle.' ),
		),
		'benefits'    => array(
			'Reliable during power cuts and night travel',
			'Ideal for camping, hiking, home emergencies',
			'Strong beam for security and night patrol',
			'Long‑lasting battery reduces frequent charging',
			'Robust body suitable for rough handling',
		),
		'idealFor'    => array(
			'Home & household use',
			'Security guards',
			'Outdoor travelers',
			'Industries & warehouses',
			'Emergency & disaster kits',
		),
	),
	array(
		'title'       => 'Electric Grass Cutting Machine',
		'image'       => $stryza_img_uri . 'grassCut-machine.jpeg',
		'tagline'     => 'Powerful, Efficient & Easy‑to‑Use Lawn Maintenance Solution',
		'description' => 'Our Electric Grass Cutting Machine is designed for fast, smooth, and effortless lawn maintenance. With a high‑efficiency motor and durable cutting blades, it delivers perfect trimming for gardens, farms, and commercial landscapes.',
		'features'    => array(
			array( 'label' => 'High‑power electric motor', 'detail' => 'Provides strong cutting performance with consistent speed.' ),
			array( 'label' => 'Sharp, durable steel blades', 'detail' => 'Ensures clean and even cutting of thick grass and weeds.' ),
			array( 'label' => 'Adjustable cutting height', 'detail' => 'Customize the lawn length as per your requirement.' ),
			array( 'label' => 'Lightweight & ergonomic design', 'detail' => 'Comfortable to operate for long durations.' ),
			array( 'label' => 'Safety switch & overload protection', 'detail' => 'Prevents accidental start and motor damage.' ),
			array( 'label' => 'Low noise & eco‑friendly', 'detail' => 'Ideal for residential areas.' ),
		),
		'benefits'    => array(
			'Saves time with fast and uniform cutting',
			'Easy to maintain, low‑cost operation',
			'No fuel required — fully electric',
			'Reduces physical effort compared to manual tools',
			'Suitable for continuous use in small and large areas',
		),
		'idealFor'    => array(
			'Home gardens',
			'Farmhouses',
			'Landscaping services',
			'Parks & public gardens',
			'Small agricultural use',
		),
	),
);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>
		(function () {
			try {
				var theme = localStorage.getItem('theme');
				if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
					document.documentElement.classList.add('dark');
				}
			} catch (e) {}
		})();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'stryza-landing-body' ); ?>>
<?php wp_body_open(); ?>

<!-- Navbar -->
<nav class="stryza-nav">
	<div class="stryza-container">
		<div class="stryza-nav__inner">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="stryza-brand">
				<img src="<?php echo esc_url( $stryza_img_uri . 'logo.png' ); ?>" alt="Stryza Logo">
				<span>Stryza</span>
			</a>

			<!-- Desktop Nav -->
			<div class="stryza-nav__desktop">
				<a href="#home" class="stryza-nav__link is-active" data-stryza-nav-id="home">Home</a>
				<a href="#services" class="stryza-nav__link" data-stryza-nav-id="services">Services</a>
				<a href="#products" class="stryza-nav__link" data-stryza-nav-id="products">Products</a>
				<a href="<?php echo esc_url( $stryza_store_url ); ?>" class="stryza-store-pill">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"/></svg>
					<span>Store</span>
				</a>
				<a href="#contact" class="stryza-nav__link" data-stryza-nav-id="contact">Contact</a>
				<button type="button" class="stryza-theme-btn" data-stryza-theme-toggle aria-label="Toggle theme">
					<svg class="icon-moon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
					<svg class="icon-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
				</button>
			</div>

			<!-- Mobile Nav Controls -->
			<div class="stryza-nav__mobile-actions">
				<a href="<?php echo esc_url( $stryza_store_url ); ?>" class="stryza-store-pill-sm">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M2 7h20"/></svg>
					<span>Store</span>
				</a>
				<button type="button" class="stryza-theme-btn" data-stryza-theme-toggle aria-label="Toggle theme">
					<svg class="icon-moon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
					<svg class="icon-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
				</button>
				<button type="button" class="stryza-menu-btn" data-stryza-menu-toggle aria-label="Toggle menu">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
				</button>
			</div>
		</div>

		<!-- Mobile Drawer -->
		<div class="stryza-nav__mobile-drawer" data-stryza-mobile-drawer>
			<a href="#home" data-stryza-nav-id="home">Home</a>
			<a href="#services" data-stryza-nav-id="services">Services</a>
			<a href="#products" data-stryza-nav-id="products">Products</a>
			<a href="<?php echo esc_url( $stryza_store_url ); ?>" class="stryza-store-mobile">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M2 7h20"/></svg>
				<span>Store</span>
			</a>
			<a href="#contact" data-stryza-nav-id="contact">Contact</a>
		</div>
	</div>
</nav>

<!-- Hero Section -->
<section id="home" class="stryza-hero">
	<div class="stryza-hero__bg" style="background-image: url('<?php echo esc_url( $stryza_img_uri . 'hero-solar-bg.jpg' ); ?>');">
		<div class="stryza-hero__overlay"></div>
	</div>
	<div class="stryza-hero__content stryza-container stryza-section">
		<div class="stryza-hero__grid">
			<div>
				<h1 class="stryza-hero__title">
					<span>Revive Your Electronics,</span><br>
					<span class="stryza-hero__title-accent">Harness the Sun</span>
				</h1>
				<p class="stryza-hero__desc">
					Stryza – Your Trusted Partner in Solar Manufacturing, Electronics Solutions, and Government Tendering
				</p>
				<div class="stryza-hero__cta">
					<a href="<?php echo esc_url( $stryza_store_url ); ?>" class="stryza-btn-primary">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/></svg>
						<span>Store</span>
					</a>
					<a href="https://www.instagram.com/stryza/" target="_blank" rel="noopener noreferrer" class="stryza-btn-outline">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
						<span>Instagram</span>
					</a>
				</div>
			</div>

			<div class="stryza-hero__visual">
				<div class="stryza-hero__visual-grid">
					<div class="stryza-hero__col">
						<img src="<?php echo esc_url( $stryza_img_uri . 'solar-street-lamp.png' ); ?>" alt="Solar street lamp with wind turbines" class="stryza-hero__img only-light">
						<img src="<?php echo esc_url( $stryza_img_uri . 'solar-street-lamp-dark.png' ); ?>" alt="Solar street lamp with wind turbines (dark)" class="stryza-hero__img only-dark">
						<img src="<?php echo esc_url( $stryza_img_uri . 'electronics-repair.jpg' ); ?>" alt="Electronics PCB repair" class="stryza-hero__img">
					</div>
					<div class="stryza-hero__stat-card">
						<h3>Trusted by 09+ Projects</h3>
						<p>Delivering sustainable energy + electronic solutions across Maharashtra</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Services Section -->
<section id="services" class="stryza-sec-alt stryza-section">
	<div class="stryza-container">
		<div class="stryza-sec-head">
			<h2>Services</h2>
			<p>Comprehensive solutions for sustainable energy and advanced electronics</p>
			<div class="stryza-badge">
				<span class="stryza-badge__dot"></span>
				37 Projects Delivered
			</div>
		</div>

		<div class="stryza-cards-grid">
			<?php foreach ( $stryza_services as $svc ) : ?>
				<div class="stryza-card">
					<div class="stryza-card__media">
						<img src="<?php echo esc_url( $svc['image'] ); ?>" alt="<?php echo esc_attr( $svc['title'] ); ?>">
						<div class="stryza-card__media-grad"></div>
					</div>
					<div class="stryza-card__body">
						<h3 class="stryza-card__title"><?php echo esc_html( $svc['title'] ); ?></h3>
						<p class="stryza-card__tagline"><?php echo esc_html( $svc['tagline'] ); ?></p>
						<p class="stryza-card__desc"><?php echo esc_html( $svc['description'] ); ?></p>
						<ul class="stryza-card__bullets">
							<?php foreach ( array_slice( $svc['includes'], 0, 3 ) as $inc ) : ?>
								<li><span class="dot">•</span><span class="txt"><?php echo esc_html( $inc ); ?></span></li>
							<?php endforeach; ?>
						</ul>
						<button type="button" class="stryza-readmore" data-stryza-type="service" data-stryza-modal="<?php echo esc_attr( wp_json_encode( $svc ) ); ?>">
							Read More
							<svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 14.78a.75.75 0 0 1 0-1.06L9.44 9.5 5.22 5.28a.75.75 0 0 1 1.06-1.06l4.75 4.75a.75.75 0 0 1 0 1.06l-4.75 4.75a.75.75 0 0 1-1.06 0Z" clip-rule="evenodd"/></svg>
						</button>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Products Section -->
<section id="products" class="stryza-sec-bg stryza-section">
	<div class="stryza-container">
		<div class="stryza-sec-head">
			<h2>Products</h2>
			<p>Premium solar &amp; smart solutions engineered for maximum efficiency</p>
		</div>

		<div class="stryza-cards-grid">
			<?php foreach ( $stryza_products as $prod ) : ?>
				<div class="stryza-card">
					<div class="stryza-card__media stryza-card__media--tall">
						<img src="<?php echo esc_url( $prod['image'] ); ?>" alt="<?php echo esc_attr( $prod['title'] ); ?>">
						<div class="stryza-card__media-grad"></div>
					</div>
					<div class="stryza-card__body">
						<h3 class="stryza-card__title"><?php echo esc_html( $prod['title'] ); ?></h3>
						<p class="stryza-card__tagline"><?php echo esc_html( $prod['tagline'] ); ?></p>
						<p class="stryza-card__desc"><?php echo esc_html( $prod['description'] ); ?></p>
						<ul class="stryza-card__bullets">
							<?php foreach ( array_slice( $prod['features'], 0, 3 ) as $feat ) : ?>
								<li><span class="dot">•</span><span class="txt"><?php echo esc_html( $feat['label'] ); ?></span></li>
							<?php endforeach; ?>
						</ul>
						<button type="button" class="stryza-readmore" data-stryza-type="product" data-stryza-modal="<?php echo esc_attr( wp_json_encode( $prod ) ); ?>">
							Read More
							<svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 14.78a.75.75 0 0 1 0-1.06L9.44 9.5 5.22 5.28a.75.75 0 0 1 1.06-1.06l4.75 4.75a.75.75 0 0 1 0 1.06l-4.75 4.75a.75.75 0 0 1-1.06 0Z" clip-rule="evenodd"/></svg>
						</button>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Contact Section -->
<section id="contact" class="stryza-sec-alt stryza-section">
	<div class="stryza-container stryza-contact-wrap">
		<div class="stryza-sec-head">
			<h2>Get in Touch</h2>
			<p>Ready to start your next solar or electronics project? Reach out to us directly through phone, WhatsApp, or email.</p>
		</div>

		<div class="stryza-contact-grid">
			<div class="stryza-contact-card">
				<div class="stryza-contact-icon stryza-contact-icon--wa">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2Zm5.81 14.08c-.24.69-1.42 1.31-1.97 1.39-.51.08-1.15.11-1.85-.11-.43-.14-.98-.32-1.69-.63-2.98-1.28-4.92-4.29-5.07-4.49-.15-.2-1.21-1.61-1.21-3.07 0-1.46.76-2.18 1.03-2.48.27-.3.59-.37.79-.37h.57c.18 0 .43-.07.67.51.24.59.84 2.04.91 2.19.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.31.4-.44.54-.15.15-.3.31-.13.61.18.3.78 1.29 1.68 2.09 1.15 1.03 2.12 1.35 2.42 1.5.3.15.48.13.66-.08.18-.2.76-.89.96-1.19.2-.3.4-.25.67-.15.27.1 1.74.82 2.04.97.3.15.5.22.57.35.07.13.07.75-.17 1.44Z"/></svg>
				</div>
				<h3>Phone &amp; WhatsApp</h3>
				<p>+91 9637585537</p>
				<div class="stryza-contact-actions">
					<a href="tel:+919637585537" class="stryza-chip-btn">Call</a>
					<a href="https://wa.me/919637585537?text=Hello%20Stryza%2C%20I%20would%20like%20to%20inquire%20about%20your%20services." target="_blank" rel="noopener noreferrer" class="stryza-chip-btn stryza-chip-btn--wa">WhatsApp</a>
				</div>
			</div>

			<div class="stryza-contact-card">
				<div class="stryza-contact-icon">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
				</div>
				<h3>Email</h3>
				<p>stryza.in@gmail.com</p>
				<div class="stryza-contact-actions">
					<a href="mailto:stryza.in@gmail.com" class="stryza-chip-btn">Send Email</a>
				</div>
			</div>

			<div class="stryza-contact-card">
				<div class="stryza-contact-icon">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
				</div>
				<h3>Address</h3>
				<p>SWAPNIL NIWAS 82 HIWARE, RD MARUTIMANDIR
KURANWADI, Anagar, Solapur, Mohol, Maharashtra, India, 413214</p>
			</div>
		</div>

		<div class="stryza-gallery">
			<div class="stryza-gallery__item">
				<img src="<?php echo esc_url( $stryza_img_uri . 'hero-solar-bg.jpg' ); ?>" alt="Solar panels">
			</div>
			<div class="stryza-gallery__item">
				<img src="<?php echo esc_url( $stryza_img_uri . 'solar-fitting-installation_.jpg' ); ?>" alt="Solar installation">
			</div>
			<div class="stryza-gallery__item">
				<img src="<?php echo esc_url( $stryza_img_uri . 'solar-manufacturing.jpg' ); ?>" alt="Solar manufacturing">
			</div>
		</div>
	</div>
</section>

<!-- Footer -->
<footer class="stryza-footer">
	<div class="stryza-container">
		<div class="stryza-footer__grid">
			<div>
				<h3>Stryza</h3>
				<p>Powering tomorrow with solar innovation and smart electronics.</p>
			</div>
			<div>
				<h4>Quick Links</h4>
				<ul>
					<li><a href="#home">Home</a></li>
					<li><a href="#services">Services</a></li>
					<li><a href="#products">Products</a></li>
					<li><a href="<?php echo esc_url( $stryza_store_url ); ?>">Store</a></li>
					<li><a href="#contact">Contact</a></li>
				</ul>
			</div>
			<div>
				<h4>Services</h4>
				<ul>
					<li><span>Solar Manufacturing</span></li>
					<li><span>Electronics &amp; Automation</span></li>
					<li><span>Government Tendering</span></li>
				</ul>
			</div>
			<div>
				<h4>Connect</h4>
				<p style="margin-bottom: 0.75rem;">Ready to start your project?</p>
				<a href="#contact">Contact us today for a quote</a>
			</div>
		</div>
		<div class="stryza-footer__bottom">
			<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Stryza. All rights reserved.</p>
			<div class="stryza-footer__legal">
				<a href="#">Privacy Policy</a>
				<a href="#">Terms of Service</a>
			</div>
		</div>
	</div>
</footer>

<!-- Floating WhatsApp Button -->
<div class="stryza-wa-float">
	<div class="stryza-wa-tooltip">Chat with us on WhatsApp</div>
	<a href="https://wa.me/919637585537?text=Hello%20Stryza%2C%20I%20would%20like%20to%20inquire%20about%20your%20services." target="_blank" rel="noopener noreferrer" class="stryza-wa-btn" aria-label="Chat with us on WhatsApp">
		<span class="stryza-wa-ring"></span>
		<span class="stryza-wa-ring stryza-wa-ring--delay"></span>
		<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2Zm5.81 14.08c-.24.69-1.42 1.31-1.97 1.39-.51.08-1.15.11-1.85-.11-.43-.14-.98-.32-1.69-.63-2.98-1.28-4.92-4.29-5.07-4.49-.15-.2-1.21-1.61-1.21-3.07 0-1.46.76-2.18 1.03-2.48.27-.3.59-.37.79-.37h.57c.18 0 .43-.07.67.51.24.59.84 2.04.91 2.19.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.31.4-.44.54-.15.15-.3.31-.13.61.18.3.78 1.29 1.68 2.09 1.15 1.03 2.12 1.35 2.42 1.5.3.15.48.13.66-.08.18-.2.76-.89.96-1.19.2-.3.4-.25.67-.15.27.1 1.74.82 2.04.97.3.15.5.22.57.35.07.13.07.75-.17 1.44Z"/></svg>
	</a>
</div>

<!-- Read More Modal -->
<div id="stryza-modal-backdrop" class="stryza-modal-backdrop" role="dialog" aria-modal="true">
	<div class="stryza-modal">
		<button type="button" id="stryza-modal-close" class="stryza-modal__close" aria-label="Close modal">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
		</button>
		<div id="stryza-modal-body"></div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
