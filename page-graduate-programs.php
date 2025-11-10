<?php
/**
 * Template Name: Graduate Programs
 *
 * The template for displaying pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages and that
 * other "pages" on your WordPress site will use a different template.
 *
 * @package WordPress
 * @subpackage Diana
 * subpackage Diana 1.0
 */

get_header(); ?>
<div class="section section-page-title">
	<div class="container">
		<h1 class="page-title"><?php single_post_title(); ?></h1>
	</div>
</div>
<div class="site-content">
	<div class="container">
		<main id="main" class="row pt-5 pb-5  text-left" role="main">
			<div class="col-md-4">
				<div id="grad-school" class="college-programs">
					<div class="program-header">
						<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/gradschool-md.png" alt="">
						<h2 class="h2">Graduate School</h2>
						<h3 class="h4">
							<a href="mailto:graduateschool@gsu.edu.ph">
								<svg style="width:16px;height:16px" viewBox="0 0 24 24">    <path fill="currentColor" d="M20,8L12,13L4,8V6L12,11L20,6M20,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V6C22,4.89 21.1,4 20,4Z" /></svg>
								graduateschool@gsu.edu.ph
							</a>
						</h3>
						
					</div>
				</div>
				<nav class="page-sub-menu college-menu scrolling-nav mb-5">
					<ul>
						<li>
							<a href="#masteral" class="d-flex align-items-center" style="line-height: 1.2">
								<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/gradschool-sm.png" width="60" height="60" alt="">
								<span>Master Programs</span>
							</a>
						</li>
						<li>
							<a href="#doctorate" class="d-flex align-items-center" style="line-height: 1.2">
								<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/gradschool-sm.png" width="60" height="60" alt="">
								<span>Doctorate Programs</span>
							</a>
						</li>
					</ul>
				</nav>
			</div>
			<div class="col-md-8">
				<div class="d-flex justify-content-between justify-content-md-end mb-5" aria-label="Campus">
					<div class="bg-light ">
						<img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-baterna-sm.png" data-toggle="tooltip" alt="Baterna" title="Baterna">	
						Baterna	
					</div>
					<div class="bg-light pl-4">
						<img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-mosqueda-sm.png" data-toggle="tooltip" alt="Mosqueda" title="Mosqueda">	
						Mosqueda	
					</div>
					<div class="bg-light pl-4 pr-2">
						<img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador">	
						Salvador	
					</div>
				</div>
				<div id="data-programs" class="data-programs ">
					
					<div id="masteral" class="college-programs">
						<div class="program-header">
							<h2 class="h2">Goals</h2>
						</div>
						<div class="program-goals mb-5">
							<div>
								<ul class="nav nav-tabs" role="tablist">
									<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#ceit-goals-english">English</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#ceit-goals-filipino">Filipino</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#ceit-goals-hiligaynon">Hiligaynon</button>
									</li>
								</ul>
							</div>
							<div class="tab-content p-3">
								<div id="ceit-goals-english" class="tab-pane fade show active content-english" role="tabpanel">
									<ol class="program-goals-list">
										<li>Provide advanced knowledge in the field of education, public and business administration</li>
										<li>Undertake relevant and high-end researches that will promote quality service and product.</li>
										<li>Pursue community involvement for the improvement of the quality of life and national development.</li>
									</ol>
								</div>
								<div id="ceit-goals-filipino" class="tab-pane fade content-filipino" role="tabpanel">
								 	<ol class="program-goals-list">
										<li>Magbigay ng mas mataas na kaalaman sa larangan ng edukasyon, pampubliko at pangbegosyong pamamahala.</li>
										<li>Magsagawa ng mga nauugnay at mataas na antas ng pananaliksik na magtataguyod na kalidad ng serbisyo at produkto.</li>
										<li>Magpursige sa pakikilahok sa komunidad para sa pagpapabuti ng kalidad ng buhay at pambansang pag-unlad.</li>
									</ol>
								</div>
								<div id="ceit-goals-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
									<ol class="program-goals-list">
										<li>Magahatag sang abansi nga kina-alam sa patag sang edukasyon, pampubliko kag pangnegosyo nga pagdumalahan.</li>
										<li>Magahimu sang mga nagakabagay kag may mataas nga kalidad kag pangkalibutanon nga pagtukib nga maga bulig sa pagdala sang pinasahi nga pag alagad kag patubas.</li>
										<li>Padayunon nga magpakigbahin sa mga minuro para sa kauswagan sang dekalidad nga pagpangabuhi kag sa kaayuhan sang pungsod.</li>
									</ol>
								</div>
							</div>
						</div>
						<!--  -->
						<div class="program-header">
							<h2 class="h2">Master Programs</h2>
						</div>
						<div class="programs">
							<div>
								<h2 class="h3">Master in Public Administration <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#mpa-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#mpa-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#mpa-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="mpa-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce graduates equipped with scientific knowledge, administrative and supervisory skills necessary for effective governance.</li>
											<li>Produce research outputs relevant to the needs of the local and global community.</li>
											<li>Establish strong linkages and consortia with other government agencies and private sectors for sustainable le development.</li>
										</ol>
									</div>
									<div id="mpa-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Maglinang ng mga nagtapos na may siyentipikong kaalaman, kasanayang administratibo at superbisor na kinakailangan para sa mabisang pamamahala.</li>
											<li>Gumawa ng mga resulta ng pananaliksik na nauugnay sa mga pangangailangan ng lokal at pandaigdigang komunidad.</li>
											<li>Magtatag ng matibay na ugnayan at konsorsyum kasama ang iba’t ibang ahensya ng pamahalaan at mga pribadong sektor para sa napapanatiling kaunlaran.</li>
										</ol>
									</div>
									<div id="mpa-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Magpatubo sang mga nagtapos nga may yara sang siyentipiko nga kaalam, kasanag sa pagdumala kag pagpanilag nga kinahanglanon para sa epektibo nga panggobyerno.</li>
											<li>Maghimo sang mga panalawsaw nga naga angay sa pangkinahanglanon sang lokal kag global nga komunidad.</li>
											<li>Magtukod sang mapag-on nga pakipag-angot nga may kasugtanan sa nakalain-lain nga sanga sang gobyerno kag pribado nga mga grupo para sa mapinadayunon nga kauswagan.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Master in Education <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<p class="mb-0">Major in: Educational Management </p>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#maedm-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#maedm-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#maedm-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="maedm-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce experts in educational management.</li>
											<li>Produce research outputs geared towards effective instruction and management.</li>
											<li>Establish strong linkages and consortia with other government agencies and the private sectors for sustainable development.</li>
										</ol>
									</div>
									<div id="maedm-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Lumikha ng mga dalubhasa sa pamamahalang pang-edukasyon.</li>
											<li>Lumikha ng mga pananaliksik na nakatuon sa mabisang pagtuturo at pamamahala.</li>
											<li>Magtatag ng matibay na ugnayan at konsorsyum kasama ang iba’t ibang ahensya ng pamahalaan at pribadong sektor para sa napapanatiling kaunlaran.</li>
										</ol>
									</div>
									<div id="maedm-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Makapagradwar sang mga eksperto sa pagdumala sang edukasyon.</li>
											<li>Magbuhat sang mga resulta sang pagtuon kag pagpanalawsaw nga nakatuon sa epektibo nga pagtudlo kag pagdumala.</li>
											<li>Magtukod sang mapag-on nga pakipag-angot nga may kasugtanan sa nakalain-lain nga sanga sang gobyerno kag pribado nga mga grupo para sa mapinadayunon nga kauswagan.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Master of Arts in Teaching Mathematics <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#matm-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#matm-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#matm-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="matm-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce experts in the teaching of Mathematics.</li>
											<li>Produce research outputs geared towards effective teaching in Mathematics.</li>
											<li>Establish strong linkages and consortia with other government agencies and the private sectors for sustainable development.</li>
										</ol>
									</div>
									<div id="matm-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Lumikha ng mga dalubhasa sa pagtuturo ng Matematika.</li>
											<li>Lumikha ng mga pananaliksik na nakatuon sa mabisang pagtuturo ng Matematika.</li>
											<li>Magtatag ng matibay na ugnayan at konsorsyum kasama ang iba’t ibang ahensya ng pamahalaan at mga pribadong sektor para sa napapanatiling kaunlaran.</li>
										</ol>
									</div>
									<div id="matm-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Maghimo sang mga eksperto sa pagtudlo sang Matematika.</li>
											<li>Maghimo sang mga resulta sang pagpanalawsaw nga nakatutok sa epektibo nga pagtudlo sa Matematika.</li>
											<li>Magtukod sang mapag-on nga pakipag-angot nga may kasugtanan sa nakalain-lain nga sanga sang gobyerno kag pribado nga mga grupo para sa mapinadayunon nga kauswagan.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Master in Business Administration <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#mba-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#mba-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#mba-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="mba-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce graduates equipped with knowledge and supervisory skills necessary for business administration.</li>
											<li>Produce research outputs relevant to current business practices and management.</li>
											<li>Establish strong linkages and consortia with other business organizations for sustainable development.</li>
										</ol>
									</div>
									<div id="mba-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Maglinang ng mga nagtapos na may taglay na kaalaman at kasanayang superbisor na kinakailangan sa pamamahalang pangnegosyo.</li>
											<li>Gumawa ng mga resulta ng pananaliksik na may kaugnayan sa kasalukuyang mga kasanayan sa negosyo at pamamahala.</li>
											<li>Magtatag ng matibay na mga ugnayan at consortia sa iba pang mga organisasyon ng negosyo para sa napapanatiling pag-unlad.</li>
										</ol>
									</div>
									<div id="mba-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Magpatubo sang mga nagtapos nga may ara  ihibalo kag mga ikasarang sa pagdumala nga kinahanglanon para sa pagdumala sang negosyo.</li>
											<li>Maghimo sang mga resulta sang pagpanalawsaw nga may kaangtanan sa karon nga mga buhat kag pagdumala sang negosyo.</li>
											<li>Magtukod sang mapag-on nga pakipag-angot nga may kasugtanan upod sa iban nga mga organisasyon sang negosyo para sa tayuyon nga pag-uswag.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
						</div>
					</div>
					<div id="doctorate" class="college-programs">
						<div class="program-header">
							<h2 class="h2">Doctorate Programs</h2>
						</div>
						<div class="programs">
							<div>
								<h2 class="h3">Doctor of Philosophy in Educational Management  <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#dpem-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#dpem-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#dpem-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="dpem-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce competent educational leaders and managers who are responsive to the changing needs of the academic environment.</li>
											<li>Produce research outputs that leads towards excellent educational management and encourage production of quality instructional materials</li>
											<li>Establish strong linkages and consortia with other government agencies and the private sectors for sustainable development.</li>
										</ol>
									</div>
									<div id="dpem-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Gumawa ng karampatang mga pinunong pang-edukasyon at tagapamahala na tumutugon sa nagbabagon pangangailangan ng kapaligirang pang-akademiko.</li>
											<li>Gumawa ng mga resulta ng pananaliksik na humahantong sa mahusay na pamamahala sa edukasyon at hikayatin ang paggawa ng mga de-kalidad na materyales sa pagtuturo.</li>
											<li>Magtatag ng matibay na ugnayan at consortia sa iba pang ahensya ng gobyerno at pribadong sektor para sa sustainable development.</li>
										</ol>
									</div>
									<div id="dpem-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Magpatubas sang mga nahanas nga tagdumala kag manugpalakat sang mga buluthuan nga madasig sa pagsabat sang kinahanglanon sang pagbag-o sang pagtulun-an.</li>
											<li>Magpatubas sang mga natukiban nga magapadulong sa pinaka-ali nga pagdumalahan sang mga pagtulun-an kag may pagganyat nga magpatubas sang dekalidad nga galamiton sa pagtudlo.</li>
											<li>Magpundar sang mabakod nga pagpakig-angot nga may kasugtanan sa nagkalain-lain nga sanga sang gobyerno kag pribado nga mga grupo para sa mapinadayunon nga kauswagan.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Doctor in Management <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<p class="mb-0">Major in: Business Administration, Human Resource Management </p>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#dmba-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#dmba-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#dmba-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="dmba-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce competent leaders and managers who are responsive to the needs of private and government organization.</li>
											<li>Produce research outputs that lead towards excellent organizational management and encourage production of quality outputs.</li>
											<li>Establish strong linkages and consortia with other private and government agencies for sustainable development and global competitiveness.</li>
										</ol>
									</div>
									<div id="dmba-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Lumikha ng mga mahusay na pinuno at tagapamahala na may kakayahang tumugon sa mga pangangailangan ng mga pribado at pampublikong institusyon.</li>
											<li>Lumikha ng mga pananaliksik na nagbubunga ng mahusay na pamamahala sa organisasyon at naghihikayat ng produksyon ng de-kalidad na mga kinalabasan.</li>
											<li>Magtatag ng matibay na ugnayan at konsorsyum kasama ang iba pang pribado at pampamahalaang ahensya para sa napapanatiling kaunlaran at pandaigdigang kakayahan sa kompetisyon.</li>
										</ol>
									</div>
									<div id="dmba-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Makapa-gradwar sang mga hanas nga mga manugdumala kag manugpatikang sang organisasyon nga maabtik nga nagasabat sa nagabag-o nga mga kinahanglanon sang ekonomiya.</li>
											<li>Maghimo sang mga resulta sang gintul-id nga pagtuon kag panalawsaw padulong sa pinakamaayo nga pagdumala sa pagtulun-an kag pagganyat sa paghimo sang dekalidad nga produkto.</li>
											<li>Magtukod sang mapag-on nga pakipag-angot nga may kasugtanan sa nakalain-lain nga sanga sang gobyerno kag pribado nga mga grupo para sa mapinadayunon nga kauswagan.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Doctor of Education in Curriculum and Instruction <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#deci-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#deci-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#deci-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="deci-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce graduates equipped with scientific knowledge and skills in curriculum and instruction. </li>
											<li>Produce research outputs relevant to the needs of the local and global community.</li>
											<li>Establish strong linkages and consortia with other government agencies and the private sectors for sustainable development. </li>
										</ol>
									</div>
									<div id="deci-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Maglinang ng mga nagtapos na may siyentipikong kaalaman at kasanayan sa kurikulum at pagtuturo.</li>
											<li>Gumawa ng mga resulta ng pananaliksik na nauugnay sa mga pangangailangan ng lokal at pandaigdigang komunidad.</li>
											<li>Magtatag ng matibay na ugnayan at konsorsyum kasama ang iba pang ahensya ng pamahalaan at ang pribadong sektor para sa napapanatiling kaunlaran.</li>
										</ol>
									</div>
									<div id="deci-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Makapagradwar sang mga estudyante nga may sayantipiko nga kaalam kag abilidad sa kurikulum kag pagtudlo.</li>
											<li>Magbuhat sang mga resulta sang pagtuon kag pagpanalawsaw nga may kaangtanan kag makasabat sa mga kinahanglanon sang lokal kag pangalibutanun nga komunidad.</li>
											<li>Magtukod sang malig-on kag mapag on nga  koneksyon kag konsorsya sa iban nga ahensya sang gobyerno kag pribadong sektor para sa padayun nga pag-uswag.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
						</div>
					</div>
				</div>
			</div>
		</main>
	</div><!-- .container -->
</div>
<?php get_footer(); ?>
