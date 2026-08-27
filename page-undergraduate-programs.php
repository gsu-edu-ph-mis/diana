<?php
/**
 * Template Name: Undergraduate Programs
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
			<div class="col-md-8 order-2">
				<div class="d-flex justify-content-between justify-content-md-end mb-5" aria-label="Campus">
					<div class="bg-light ">
						<img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-baterna-sm.png" data-toggle="tooltip" title="Baterna" alt="Baterna">	
						Baterna	
					</div>
					<div class="bg-light pl-4">
						<img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-mosqueda-sm.png" data-toggle="tooltip" title="Mosqueda" alt="Mosqueda">	
						Mosqueda	
					</div>
					<div class="bg-light pl-4 pr-2">
						<img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" title="Salvador" alt="Salvador">	
						Salvador	
					</div>
				</div>
				<div id="data-programs" class="data-programs ">
					<div id="cags" class="college-programs">
						<div class="program-header">
							<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CAGS-md.png" alt="">
							<h2 class="h2">College of Agricultural Sciences (CAGS)</h2>
						</div>
						<div class="program-goals">
							<h3 class="h3 p-3">Goals</h3>
							<!--  -->
							<div>
								<ul class="nav nav-tabs" role="tablist">
									<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#cags-goals-english">English</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#cags-goals-filipino">Filipino</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#cags-goals-hiligaynon">Hiligaynon</button>
									</li>
								</ul>
							</div>
							<div class="tab-content p-3">
								<div id="cags-goals-english" class="tab-pane fade show active content-english" role="tabpanel">
									<ol class="program-goals-list">
										<li>Provide quality and sustainable education on the effective use and management of organic and other indigenous resources for green technology generation; across-the-board knowledge in environment-friendly and sustainable fisheries; and a solid understanding of food science principles, including chemistry, microbiology, and food engineering, to comprehend the properties of different foods and the processes involved in their production.</li>
										<li>Generate research outputs that will encompass the knowledge of green technology and sustainable agriculture, environment-friendly fisheries, food safety regulations, quality control, and quality assurance practices to ensure the production of safe and high-quality food products.</li>
										<li>Deliver worthwhile training for agricultural needs, land and water resources management for fishery use, and awareness of sustainability practices within the food industry, such as reducing waste and minimizing environmental impacts.</li>
									</ol>
								</div>
								<div id="cags-goals-filipino" class="tab-pane fade content-filipino" role="tabpanel">
								 	<ol class="program-goals-list">
										<li>Magbigay ng kalidad at napapanatili ang edukasyon sa mabisang paggamit at pamamahala ng mga organiko at iba pang likas na kayamanan para sa pagbuo ng “green technology”; sa lahat ng larangan ng kaalaman sa “environment-friendly” at “sustainable fisheries”; at isang matatag na pang-unawa sa mga prinsipyo ng “food science”, kabilang ang “chemistry”, “microbiology”, at “food engineering”, upang maunawaan ang mga katangian ng iba't ibang pagkain at ang mga prosesong kasangkot sa kanilang produksyon.</li>
										<li>Makabuo ng mga resulta ng pananaliksik na sumasaklaw sa kaalaman sa “green technology” at napapanatiling agrikultura, pangisdaan sa kapaligiran, mga regulasyon sa kaligtasan ng pagkain, kontrol sa kalidad, at mga kasanayan sa pagtiyak ng kalidad upang mapasiguro ang paggawa ng ligtas at mataas na kalidad na mga produktong pagkain.</li>
										<li>Maghatid ng kapaki-pakinabang na pagsasanay para sa mga pangangailangang pang-agrikultura, pamamahala sa yamang lupa at tubig para sa pangisdaan na gamit, at kamalayan sa mga kasanayan sa pagpapanatili sa loob ng industriya ng pagkain, tulad ng pagbabawas ng basura at pagliit ng mga epekto sa kapaligiran. </li>
									</ol>
								</div>
								<div id="cags-goals-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
									<ol class="program-goals-list">
										<li>Maghatag sang dekalidad kag mapinadayunon nga edukasyon sa epektibo nga paggamit kag pagpadalagan sang organiko kag iban nga indigenous resources para makahikutar sang green technology; nagakalainlain nga pamaagi kag ihibalo para sa pagprotekta sang dunang manggad kag mapinadayunon nga pangisda; kag mabaskog nga pag-intende sa mga prinsipyo sang food science, upod ang chemistry, microbiology, kag food engineering para maintiendihan ang mga klase sang mga nagkalain-lain nga pagkaon kag mga proseso angut sa ila produksyon.</li>
										<li>Magtipon sang mga resulta bahin sa pagtuon sa nagasakop sa ihibalo sa green technology kag mapinadayunon nga agricultura, pangisda nga may panghalong sa dunang manggad, regulasyon sa malimpyo nga pagkaon, kontrol sang kalidad, kg mga naandan para masiguro ang paghimo sang malimpyo kag mataas nga kalidad nga mga produkto nga makaon.</li>
										<li>Magdul ong sng mapinuslanon nga pagtuon para sa mga kinahanglanon sng panguma, pagpadalagan sang aton nga dunang manggad kg tubig para sa pangisdaan, kag pagpalapnag sa mapinadayunon nga hilikuton sa industriya sang pagkaon pareho sng pagbuhin sang mga usik kag pagpahaganhagan sang epekto sini sa palibot.</li>
									</ol>
								</div>
							</div>
							<!--  -->
						</div>
						<div class="programs">
							<h3 class="h3 pl-3 mt-4">Programs</h3>
							<div>
								<h2 class="h3">Bachelor of Science in Agriculture  <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-baterna-sm.png" data-toggle="tooltip" alt="Baterna" title="Baterna"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
												<button class="nav-link active" data-toggle="tab" data-target="#bsa-objs-english">English</button>
										</li>
										<li class="nav-item">
												<button class="nav-link" data-toggle="tab" data-target="#bsa-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
												<button class="nav-link" data-toggle="tab" data-target="#bsa-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bsa-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>To produce graduates with across-the-board knowledge in green technology, organic and sustainable agriculture and infused with well-founded values;</li>
											<li>To set up and maintain state-of-the-art laboratory facilities to develop organic agricultural and other researchable competencies among faculty and students;</li>
											<li>To develop green technology projects through the use of organic and sustainable agricultural knowledge and materials for a greener and better quality of life for the  community and;</li>
											<li>To intensify and engage in revenue-generating green technology projects and other organic and sustainable agricultural services for gainful living.</li>
										</ol>
									</div>
									<div id="bsa-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Upang gumawa ng mga nagtapos na may buong kaalaman sa “green technology”, organic at sustainable na agrikultura at may itinatag na mga halaga;</li>
											<li>Upang i-set up at mapanatili ang makabagong mga pasilidad ng laboratoryo upang bumuo ng organikong agrikultura at iba pang mapagsasaliksik na kakayahan sa mga guro at mag-aaral;</li>
											<li>Upang bumuo ng mga proyektong “green technology” sa pamamagitan ng paggamit ng organiko at napapanatiling kaalaman at materyales sa agrikultura para sa isang mas berde at mas magandang kalidad ng buhay para sa komunidad at;</li>
											<li>Upang paigtingin at makisali sa mga proyektong nagbibigay ng kita sa “green technology” at iba pang organiko at napapanatiling serbisyong pang-agrikultura para sa kapaki-pakinabang na pamumuhay.</li>
										</ol>
									</div>
									<div id="bsa-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Para magpadayon sang mga naggradwar nga may ihibalo sa green technology, organiko, kag nagapadayon nga agrikultura kag ginahumlad sang maayo nga mga prinsipyo.</li>
											<li>Magapatindog kag magmentinar sang moderno nga mga pasilidad sa laboratoryo agud magtukod sang organikong pamaagi sa pagpanguma kag iban pa nga mga kapasidad sa pagpanalawsaw para sa mga manunudlo kag mga estudyante.</li>
											<li>Agud magpauswag sang mga proyekto sang green technology pinaagi sa paggamit sang kaalam kag materyales sa organiko kag nagapadayon nga panguma para sa isa ka mas matin-ad kag maayo nga kalidad sang kabuhi sang komunidad, kag;</li>
											<li>Agud pauswagon kag mag-ambit sa mga proyekto sang green technology nga nagahatag sang kita kag iban pa nga mga serbisyo sa organiko kag nagapadayon nga panguma para sa  mapinuslanon nga pangabuhi.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Bachelor of Science in Fisheries <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-baterna-sm.png" data-toggle="tooltip" alt="Baterna" title="Baterna"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
												<button class="nav-link active" data-toggle="tab" data-target="#bsf-objs-english">English</button>
										</li>
										<li class="nav-item">
												<button class="nav-link" data-toggle="tab" data-target="#bsf-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
												<button class="nav-link" data-toggle="tab" data-target="#bsf-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bsf-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>To provide quality fisheries education through effective and efficient use and management of environmentally sound technology and indigenous resources;</li>
											<li>To educate students in the field of fisheries, which can contribute to the country’s need for sustainable/responsible fisheries and proper concept of fisheries management, environmental management, and multi-sectoral approach to coastal management;</li>
											<li>To help students acquire knowledge and competencies in all aspects of fisheries, such as aquaculture, capture fisheries, post-harvest fisheries, aquatic resources, and ecology, and be capable of researching. </li>
											<li>To generate research outputs that incorporate the knowledge of green technology to contribute to sustainable fisheries.</li>
										</ol>
									</div>
									<div id="bsf-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Upang magkaloob ng de-kalidad na edukasyon sa pangisdaan sa pamamagitan ng mabisa at mahusay na paggamit at pamamahala ng teknolohiyang makakalikasan at mga katutubong mapagkukunan;</li>
											<li>Upang turuan ang mga mag-aaral sa larangan ng pangisdaan, na maaaring mag-ambag sa pangangailangan ng bansa para sa napapanatiling/responsableng pangisdaan at wastong konsepto ng pamamahala ng pangisdaan, pamamahala sa kapaligiran, at “multi-sectoral” na diskarte sa pamamahala sa baybayin;</li>
											<li>Upang matulungan ang mga mag-aaral na magkaroon ng kaalaman at kakayahan sa lahat ng aspeto ng pangingisda, tulad ng aquaculture, pangisdaan sa paghuli, pangingisda pagkatapos ng ani, yamang tubig, at ekolohiya, at may kakayahang magsaliksik.</li>
											<li>Upang makabuo ng mga resulta ng pananaliksik na nagsasama ng kaalaman sa berdeng teknolohiya upang makapag-ambag sa napapanatiling pangisdaan.</li>
										</ol>
									</div>
									<div id="bsf-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Para makahatag sang dekalidad nga edukasyon sa pangisda pinaagi  sa epektibo kag ensakto nga paggamit kag pagpadalagan sang mga teknolohiya  para sa mga butang sa palibot kag mga dunang manggad.</li>
											<li>Para matudluan ang mga estudyante sa patag sang pangisda kag para makapaambit sa mga kinahanglanon sang pungsod para sa sustinado kag responsible nga pangisda kag sakto nga konsepto sang pagpadalagan sang pangisdaan, pagpadalagan sang palibot, kag multi-sektoral nga diskarte sa pagpadalagan sang baybayon.</li>
											<li>Para mabuligan ang mga estudyante nga makakuha sang kinaalam kag kinaadman sa tanan nga aspeto sang pangisda, pareho sang aquaculture, capture fisheries, post-harvest fisheries, mga katubigan kag ekolohiya, kag may ihibalo sa pagpanalawsaw.</li>
											<li>Para makatipon sang mga resulta sang pagpanalawsaw nga makadugang sa ihibalo sang green technology para mabuligan ang mapinadayunon nga pangisda.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							
							<div>
								<h2 class="h3">Bachelor of Science in Food Technology   <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-mosqueda-sm.png" data-toggle="tooltip" alt="Mosqueda" title="Mosqueda"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
												<button class="nav-link active" data-toggle="tab" data-target="#bsft-objs-english">English</button>
										</li>
										<li class="nav-item">
												<button class="nav-link" data-toggle="tab" data-target="#bsft-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
												<button class="nav-link" data-toggle="tab" data-target="#bsft-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bsft-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>To provide quality education on the science and technology and related fields of study in post-harvest handling, preparation, processing, packaging, storage, distribution, and marketing of food to ensure food and nutrition security, safety, quality, and environmental sustainability.</li>
											<li>To identify potential food safety risks, implement quality control measures, and maintain high standards of food safety and quality in various food production settings.</li>
											<li>To conduct research, develop new food products, and continuously improve existing ones by staying informed about industry trends and consumer preferences.</li>
											<li>To employ sustainable practices within the food industry and be able to propose and implement initiatives aimed at reducing waste and environmental impacts.</li>
											<li>To train the students to understand the global nature of the food industry, including international trade, food cultures, and global supply chains.</li>
										</ol>
									</div>
									<div id="bsft-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Upang magbigay ng de-kalidad na edukasyon sa agham at teknolohiya at mga kaugnay na larangan ng pag-aaral sa post-harvest handling, paghahanda, pagproseso, pag-iimbak, pamamahagi, at marketing ng pagkain upang matiyak ang seguridad ng pagkain at nutrisyon, kaligtasan, kalidad, at pagpapanatili ng kapaligiran .</li>
											<li>Upang matukoy ang mga potensyal na panganib sa kaligtasan ng pagkain, magpatupad ng mga hakbang sa pagkontrol sa kalidad, at mapanatili ang mataas na pamantayan ng kaligtasan at kalidad ng pagkain sa iba't ibang mga setting ng produksyon ng pagkain.</li>
											<li>Upang magsagawa ng pananaliksik, bumuo ng mga bagong produkto ng pagkain, at patuloy na pagbutihin ang mga umiiral na sa pamamagitan ng pananatiling kaalaman tungkol sa mga uso sa industriya at mga kagustuhan ng mga mamimili.</li>
											<li>Upang gumamit ng mga napapanatiling kasanayan sa loob ng industriya ng pagkain at makapagmungkahi at magpatupad ng mga hakbangin na naglalayong bawasan ang mga epekto sa basura at kapaligiran.</li>
											<li>Upang sanayin ang mga mag-aaral na maunawaan ang pandaigdigang kalikasan ng industriya ng pagkain, kabilang ang internasyonal na kalakalan, kultura ng pagkain, at pandaigdigang supply chain.</li>
										</ol>
									</div>
									<div id="bsft-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Para makahatag sang dekalidad nga edukasyon sa siensya kag teknolohiya kag mga konektado nga bahin sang pagtuon sa post-harvest handling, pagpreparar, pagproseso, pagtago, pagtipon, pagpanagtag kag pagbaligya sang mga pagkaon para  masiguro ang pagkaon kag kag nutrisyon, wala sablag, kaledad kag mapinadayunon nga palibot.</li>
											<li>Para makilala ang mga potensyal nga mga sablag sa pagkaon, maghimo sang mga tikang para makontrol ang kaledad kag mapadayon ang taas nga basehan sa food safety kag kaledad sang pagkaon sa mga nagkalainlain nga pinaagi sang produksiyon.</li>
											<li>Para maghimo sang pagpanalawsaw, para sa bag o nga produkto sa pagkaon, kag padayon sa pagpanami sang mga nauna, pinaagi sa pagpadayon sang pagihibalo sang mga uso sa industriya kag mga gusto sang mga kunsumidor.</li>
											<li>Para maggamit sang mga naandan nga pamaagi sa sulod sang industriya sang pagkaon kag maghatag suhestiyon kag mag hikot sang mga inisyatibo sa pagbuhin sang mga basura kag epekto sa palibot.</li>
											<li>Agud tudluan ang mga estudyante nga mahangop ang pangkalibutanon nga kinaiya sang industriya sang pagkaon, lakip ang internasyonal nga kalakalan, kultura sang pagkaon, kag pangkalibutan nga suplay sang mga produkto.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
						</div>
					</div>
					<!-- CAS -->
					<div id="cas" class="college-programs">
						<div class="program-header">
							<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CAS-md.png" alt="">
							<h2 class="h2">College of Arts and Sciences (CAS)</h2>
						</div>
						<div class="program-goals">
							<h3 class="h3 p-3">Goals</h3>
							<div>
								<ul class="nav nav-tabs" role="tablist">
									<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#cas-goals-english">English</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#cas-goals-filipino">Filipino</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#cas-goals-hiligaynon">Hiligaynon</button>
									</li>
								</ul>
							</div>
							<div class="tab-content p-3">
								<div id="cas-goals-english" class="tab-pane fade show active content-english" role="tabpanel">
									<ol class="program-goals-list">
										<li>Sustainability in the Arts – Promote green technology and eco-conscious practices in creative and academic pursuits. </li>
										<li>Faith and Ethical Leadership – Instill Godliness, integrity, and social responsibility in artistic and scholarly endeavors. </li>
										<li>Creative Innovation – Advance interdisciplinary and technology-driven approaches to artistic expression and problem-solving. </li>
										<li>Research Excellence – Foster impactful research that enriches culture, sustainability, and the evolving arts landscape. </li>
										<li>Human Capital Development – Equip graduates with critical thinking, leadership, and skills for global competitiveness.</li>
									</ol>
									<!-- <ol class="program-goals-list">
										<li>Offer courses and activities that foster character development and moral consciousness.</li>
										<li>Integrate sustainability and environmental awareness across all academic programs.</li>
										<li>Promote an inclusive and respectful campus environment where ethical values and spirituality are celebrated.</li>
										<li>Encourage community service and volunteerism. </li>
										<li>Create innovation spaces and incubators for students and faculty to collaborate on groundbreaking projects.</li>
										<li>Promote cross-disciplinary partnerships to drive innovation in various fields.</li>
										<li>Increase the publication of research findings in reputable academic journals. </li>
										<li>Attract and retain top-tier faculty and staff through competitive compensation and professional development opportunities.</li>
										<li>Provide scholarships, financial aid, and mentorship programs to recruit and support talented students.</li>
										<li>Establish lifelong learning programs and career services to prepare graduates for a rapidly changing job market.</li>
									</ol> -->
								</div>
								<div id="cas-goals-filipino" class="tab-pane fade content-filipino" role="tabpanel">
									<ol class="program-goals-list">
										<li>Sustenabilidad sa Sining – Itaguyod ang luntiang teknolohiya at makakalikasang pamamaraan sa malikhaing at akademikong gawain. </li>
										<li>Pananalig at Etikal na Pamumuno – Itanim ang pagkamaka-Diyos, integridad, at pananagutang panlipunan sa sining at pag-aaral. </li>
										<li>Malikhaing Inobasyon – Pahusayin ang interdisiplinaryo at makabagong teknolohiyang pamamaraan sa pagpapahayag ng sining at paglutas ng suliranin. </li>
										<li>Kahusayan sa Pananaliksik – Paunlarin ang pananaliksik na nagpapalalim sa kultura, sustenabilidad, at umuunlad na larangan ng sining. </li>
										<li>Pagpapaunlad ng Yamang-Tao – Sanayin ang mga mag-aaral sa kritikal na pag-iisip, pamumuno, at kasanayang pangglobal para sa kompetisyon sa pandaigdigang antas.</li>
									</ol>
								 	<!-- <ol class="program-goals-list">
										<li>Mag-alok ng mga kurso at mga aktibidad na nagpapalakas ng pag-unlad ng karakter at moral na kamalayan.</li>
										<li>Isama ang pagiging sustainable at kamalayan sa kalikasan sa lahat ng akademikong programa.</li>
										<li>Itaguyod ang isang kasamahan at marerespetuhang kalagayan sa kampus kung saan ang mga etikal na halaga at spiritualidad ay ipinagdiriwang.</li>
										<li>Magtaguyod ng serbisyong komunidad at boluntaryismo. </li>
										<li>Lumikha ng mga espasyo para sa innovasyon at mga incubator para sa mga mag-aaral at guro na makipagtulungan sa mga makabuluhang proyekto.</li>
										<li>Itaguyod ang mga kros-disiplinaryong partneriya upang palakasin ang innovasyon sa iba't ibang larangan.</li>
										<li>Taasan ang paglalabas ng mga natuklasang pananaliksik sa mga respetadong akademikong pahayagan.</li>
										<li>Mang-akit at panatilihin ang mga guro at kawani ng mataas na kalibre sa pamamagitan ng makabuluhang kabayaran at mga oportunidad sa propesyonal na pag-unlad.</li>
										<li>Maglaan ng mga scholarship, tulong pinansyal, at mga programa ng pagsasanay upang mag-recruit at suportahan ang mga talentadong mag-aaral.</li>
										<li>Itaguyod ang mga programa ng panghabang-buhay na pag-aaral at serbisyong pang-propesyonal upang ihanda ang mga nagtatapos para sa isang mabilis na nagbabagong merkado ng trabaho.</li>
									</ol> -->
								</div>
								<div id="cas-goals-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
									<ol class="program-goals-list">
										<li>Pagpasanyog sa Arte – Pasanyugon ang berde nga teknolohiya kag eco-conscious nga pamaagi sa malalangon kag akademikong hilikuton. </li>
										<li>Pagtuo kag Matarung nga Pangulo – Itanum ang pagka-diyosnon, integridad, kag katungdanan sa katilingban sa malalangon kag pang-eskolar nga hilikuton. </li>
										<li>Malalangon nga Kabag-ohan – Pasanyugon ang pangkabilogan nga disiplina kag teknolohikal nga pamaagi sa pagpahayag sang arte kag pagpangita sang solusyon.  </li>
										<li>Kadalag-an sa Pagtukib – Pabakuron ang makaapekto nga panukib sang kultura, pagpanginmatin-aw, kag nagabag-o nga kalibutan sang arte. </li>
										<li>Pagpalambo sang Human Capital – Ihanda ang mga nagtapos sang kinaadman sa kritikal nga pagpanumdum, pagpamuno, kag kasanagan para sa pang-kalibutan nga kompetisyon.</li>
									</ol>
									<!-- <ol class="program-goals-list">
										<li>Nagahatag kita sang mga kurso kag mga aktibidades nga nagapauswag sang pag-ugyon sang karakter kag kamatuoran.</li>
										<li>Ginahiusa naton ang pagpreserbar sg kalikasan kag ihibalo nahanungod sini sa tanan nga programa sa eskwelahan.</li>
										<li>Ginapakamaayo ang pangkabilogan kag respetado nga palibot sa kampus diin ginadumdom ang mga prinsipyo sang katarungan kag espirituwalidad.</li>
										<li>Ginapatigayon naton ang serbisyo sa komunidad kag boluntaryo nga partisipasyon.</li>
										<li>Nagahimo kita sang mga espasyo para sa pagpanikasog kag mga buluhaton sang mga estudyante kag mga propesor sa pagbuligay sa makatilingala nga mga proyekto.</li>
										<li>Ginapatigayon ang mga partneriya agud sa pagpaluntad sang inobasyon sa nagakalain-lain nga aspeto.</li>
										<li>Nagapaabot kita sang dugang nga mga pagbalhag sang mga nadiskobrehan sa panalawsaw sa maayo nga mga akademikong mga balasahon.</li>
										<li>Ginapabilin naton ang mga nangin maayo nga propesor kag empleyado paagi sa mga kahigayunan sa propesyonal nga pag-uswag.</li>
										<li>Nagahatag kita sang mga bulig pinansyal, kag mga programa sang mentorship agud maalokar kag suportahan ang mga mapisan nga mga estudyante.</li>
										<li>Nagapatindog kita sang mga programa para sa pagsunod-sunod sa pagtuon sa tanan nga henerasyon kag serbisyo para sa paghanda sang mga naggradwar sa madasig nga pagbag-o sang merkado sa trabaho.</li>
									</ol> -->
								</div>
							</div>
						</div>
						<div class="programs">
							<h3 class="h3 pl-3 mt-4">Programs</h3>
							<div>
								<h2 class="h3">Bachelor of Arts in English Language Studies <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#baels-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#baels-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#baels-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="baels-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Enhance English Proficiency – Develop strong written and spoken communication skills to support innovation and research in green technology.</li>
											<li>Promote Ethical and Responsible Communication – Foster cultural awareness, values, and responsible language use within the context of green technology.</li>
											<li>Strengthen Research and Critical Thinking – Equip students with research, data analysis, and critical thinking skills to contribute to language, communication, and green technology studies.</li>
											<li>Encourage Interdisciplinary and Global Collaboration – Support teamwork across various fields and cultures to develop innovative communication strategies for green technology.</li>
											<li>Prepare Students for Professional Success – Provide career development, leadership training, and professional communication skills for careers in green technology and innovation.</li>
										</ol>
									</div>
									<div id="baels-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Pagpapahusay ng Kakayahan sa Ingles – Paunlarin ang kasanayan sa pagsulat at pagsasalita upang suportahan ang inobasyon at pananaliksik sa luntiang teknolohiya.</li>
											<li>Pagsusulong ng Etikal at Responsableng Komunikasyon – Linangin ang kamalayang pangkultura, pagpapahalaga, at responsableng paggamit ng wika sa konteksto ng luntiang teknolohiya.</li>
											<li>Pagtibay ng Pananaliksik at Kritikal na Pag-iisip – Sanayin ang mga mag-aaral sa pananaliksik, pagsusuri ng datos, at kritikal na pag- iisip upang makapag-ambag sa pag-aaral ng wika, komunikasyon, at luntiang teknolohiya.</li>
											<li>Paghikayat ng Interdisiplinaryo at Pandaigdigang Pakikipagtulungan – Suportahan ang pagtutulungan sa iba’t ibang larangan at kultura upang makabuo ng makabagong estratehiya sa komunikasyon para sa luntiang teknolohiya.</li>
											<li>Paghahanda ng mga Mag-aaral para sa Tagumpay sa Propesyon – Magbigay ng pagsasanay sa pag-unlad ng karera, pamumuno, at propesyonal na komunikasyon para sa mga trabahong may kaugnayan sa luntiang teknolohiya at inobasyon.</li>
										</ol>
									</div>
									<div id="baels-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Pagpabaskog sang Kinaadman sa Ingles – Pagpalambo sang maayo nga kasanagan sa pagsulat kag paghambal para suportahan ang kabag-ohan kag panukib-bulig sa berde nga teknolohiya.</li>
											<li>Pagpasanyog sang Matin-aw kag Responsable nga Pagpahambalanay – Pagpatubo sang kinaadman sa kultura, bili, kag responsable nga paggamit sang pulong sa konteksto sang berde nga teknolohiya.</li>
											<li>Pagpalapad sang Pagpanalawsaw kag Kritikal nga Panghunahuna – Paghatag sang kinaadman sa panukib-bulig, pagsusi sang datos, kag kritikal nga pagpanghunahuna para makatambong sa pagtuon sang pulong, komunikasyon, kag berde nga teknolohiya.</li>
											<li>Pagpalig-on sang Inter-disiplinaryo kag Kalibutanon nga Pagbuliganay – Pagsuporta sa pagtrabaho kaupod sang nagkalain-lain nga disiplina kag kultura para makapatigayon sang bag-o kag epektibo nga estratehiya sa komunikasyon sa berde nga teknolohiya.</li>
											<li>Pagpanghanda sang mga Estudyante para sa Kadalag-an sa Propesyon – Paghanas sa propesyonal nga pagserbisyo, paghanas sa liderato, kag propesyonal nga komunikasyon para sa mga trabaho sa berde nga teknolohiya kag kabag-ohan.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Bachelor of Public Administration <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
							</div>
						</div>
					</div>
					<!-- CBM -->
					<div id="cbm" class="college-programs">
						<div class="program-header">
							<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CBM-md.png" alt="">
							<h2 class="h2">College of Business Management (CBM)</h2>
						</div>
						<!--  -->
						<div class="program-goals">
							<h3 class="h3 p-3">Goals</h3>
							<div>
								<ul class="nav nav-tabs" role="tablist">
									<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#cbm-goals-english">English</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#cbm-goals-filipino">Filipino</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#cbm-goals-hiligaynon">Hiligaynon</button>
									</li>
								</ul>
							</div>
							<div class="tab-content p-3">
								<div id="cbm-goals-english" class="tab-pane fade show active content-english" role="tabpanel">
									<ol class="program-goals-list">
										<li>Foster a culture of excellence in education, research, and innovation. </li>
										<li>Develop globally competitive graduates to excel in the dynamic and evolving industries;</li>
										<li>Promote sustainable and environmentally-friendly practices. </li>
										<li>Strengthen industry partnerships and collaborations to bridge the gap between classroom learning and real-world applications.</li>
										<li>Engage in community outreach programs and initiatives that contribute to the transformation and development of local communities.</li>
									</ol>
								</div>
								<div id="cbm-goals-filipino" class="tab-pane fade content-filipino" role="tabpanel">
								 	<ol class="program-goals-list">
										<li>Palaganapin ang kultura ng kahusayan sa edukasyon, pananaliksik, at makabagong-likha. </li>
										<li>Pagpaunlad ng mga nagtapos na may kakayahan na makipagsabayan sa pandaigdigang antas, upang mangibabaw sa pabago-bago at umuunlad na industriya.</li>
										<li>Itaguyod ang mga kaugaliang pangmatagalan at naayon sa pagpapahalaga sa kapaligiran.</li>
										<li>Palakasin ang mga pakikipagsosyo sa industriya at mga pakikipagtulungan upang mapunan ang puwang sa pagitan ng pag-aaral sa silid-aralan at paglalapat sa totoong mundo.</li>
										<li>Makiisa sa mga programa at hakbangin na nagdudulot ng pagbabago at pag unlad ng local na mga pamayanan.</li>
									</ol>
								</div>
								<div id="cbm-goals-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
									<ol class="program-goals-list">
										<li>Palapnagon ang kultura sang pagkasampaton sa edukasyon, pagpanalawsaw kag inobasyon.</li>
										<li>Pauswagon ang mga nag-graduate nga may ikasarang nga makapa-indis-indis sa bug-os nga kalibutan, agod mangibabaw sa pabag-o bag-o kag nagauswag nga industriya.</li>
										<li>Sakdagon ang mga buhat nga nagadugay kag natuhoy sa pag-atipan sa palibot</li>
										<li>Pabakudon ang mga pagpakig-angot sa industriya kag mga pagpakigbahin agod ma-angot ang mga natun-an sa sulod sang eskwelahan kag pag-aplikar sa tunay nga kinaiya sang kalibutan.</li>
										<li>Makigbahin sa mga programa kag tikang nga nagadulot sang pagbag-o kag pag umwad sang lokal nga mga komunidad.</li>
									</ol>
								</div>
							</div>
						</div>
						<!--  -->
						<div class="programs">
							<h3 class="h3 pl-3 mt-4">Programs</h3>
							<div>
								<h2 class="h3">Bachelor of Science in Business Administration <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-mosqueda-sm.png" data-toggle="tooltip" alt="Mosqueda" title="Mosqueda"></h2>
								<p class="mb-0">Major in: Financial Management, Marketing Management, Human Resource Management </p>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
												<button class="nav-link active" data-toggle="tab" data-target="#bsba-objs-english">English</button>
										</li>
										<li class="nav-item">
												<button class="nav-link" data-toggle="tab" data-target="#bsba-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
												<button class="nav-link" data-toggle="tab" data-target="#bsba-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bsba-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Develop a strong foundation of knowledge and skills to prepare students succeed in the dynamic global business environment.</li>
											<li>Equip students with the necessary analytical and critical thinking skills to undertake relevant researches fostering quality and competitive services and products.</li>
											<li>Foster ethical and responsible leadership qualities among students towards holistic development of society and promote sustainable business practices.</li>
											<li>Cultivate effective communication and collaboration skills for successful engagement with diverse stakeholders.</li>
											<li>Promote an understanding of the importance of environmental sustainability and green technology in business practices.</li>
										</ol>
									</div>
									<div id="bsba-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Payabungin ang malakas na saligan ng karunungan at kahusayan upang ihanda ang mga mag-aaral na magtagumpay sa pabago-bagong mundo ng Negosyo.</li>
											<li>Sangkapan ang mga mag-aaral ng mga karampatang kasanayan sa pagsusuri at maingat na pag-iisip para magsagawa ng mga makabuluhang pananaliksik na nagtataguyod ng katangi-tangi at kompetitibong serbisyo at produkto.</li>
											<li>Pagyamanin ang kalidad ng wasto at responsableng pamumuno sa mga mag-aaral tungo sa kabuuang pag-unlad ng lipunan at isulong ang mga pangmatagalang kaugalian sa negosyo.</li>
											<li>Linangin ang mabisang kasanayan sa pakikipagtalastasan at pakikipagtulungan para sa matagumpay na pakikipag-ugnayan sa iba't ibang mga kasapi.</li>
											<li>Itaguyod ang pag-unawa sa kahalagahan ng pang-matagalan at luntiang teknolohiya sa mga kasanayan sa negosyo.</li>
										</ol>
									</div>
									<div id="bsba-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Pauswagon ang mabakod nga pundasyon sang kaalam kag ikasangkol agod ihanda ang mga estudyante nga magmadinalag-on sa nagabag-o bag-o nga kalibutan sang Negosyo.</li>
											<li>Sangkapan ang mga estudyante sang nagakaigo ng abilidad sa pagpang-usisa kag maid-id nga paghunahuna agud mahimo ang nagakaangay nga mga pagpanalawsaw nga nagasakdag sang kalidad kag kompetitibo nga mga serbisyo kag produkto</li>
											<li>Palambuon ang kalidad sang husto kag responsable nga liderato sa mga estudyante padulong sa kabug-usan nga pag-umwad sang katilingban kag pasanyugon ang nagalawig nga buluhaton sa negosyo.</li>
											<li>Pauswagon ang epektibo nga abilidad sa komunikasyon kag pagpakigbahin para sa madinalag-on nga pagpakig-angot sa nanari-sari nga mga katapo</li>
											<li>Sakdagon ang paghangop sa kabilidhon sang pagpabilin sang kahimtangan sang palibot kag "green technology" sa mga kinaangdan sa negosyo.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							
							<div>
								<h2 class="h3">Bachelor of Science in Real Estate Management  <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-mosqueda-sm.png" data-toggle="tooltip" alt="Mosqueda" title="Mosqueda"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
												<button class="nav-link active" data-toggle="tab" data-target="#bsrem-objs-english">English</button>
										</li>
										<li class="nav-item">
												<button class="nav-link" data-toggle="tab" data-target="#bsrem-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
												<button class="nav-link" data-toggle="tab" data-target="#bsrem-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bsrem-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Develop a comprehensive understanding of real estate principles, theories and practices, equipping students with the necessary knowledge and skills to excel in the real estate industry both locally and globally.</li>
											<li>Equip students with effective communication and negotiation skills to facilitate successful interactions with clients, stakeholders, and industry professionals, fostering collaborative and productive relationships in the real estate field.</li>
											<li>Conduct feasibility studies and relevant researches and cultivate critical thinking and analytical skills to enable students to evaluate market trends, and make informed decisions related to real estate acquisition, development and management.</li>
											<li>Instill a sense of community engagement and socially responsible real estate professionals contributing to the transformation and development of the society both private and public industry practice excelling in green technology innovations.</li>
											<li>Produce competitive and qualified professionals in the Real Estate Industry.</li>
										</ol>
									</div>
									<div id="bsrem-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Bumuo ng isang komprehensibong pag-unawa sa mga prinsipyo, teorya at kasanayan sa "real estate", na nagbibigay sa mga mag-aaral ng kinakailangang kaalaman at kasanayan upang maging mahusay sa lokal at pandaigdigang industriya ng "Real Estate".</li>
											<li>Ihanda ang mga mag-aaral sa mabisang mga kasanayan sa komunikasyon at pangangalakal upang mapadali ang matagumpay na pakikipag-ugnayan sa mga kliyente, kasapi, at mga propesyonal sa industriya, na nagpapatibay ng mga pakikipagugnayan at produktibong ugnayan sa larangan ng "real estate".</li>
											<li>Magsagawa ng mga pag-aaral sa mga posibilidad at mga makabuluhang pananaliksik at linangin ang kasanayan sa kritikal at analitikal na pag-iisip upang bigyang-daan ang mga mag-aaral na suriin ang mga kalakaran sa merkado, at magpasya nang may matalinong paghusga na may kaugnayan sa pagkamit, pag-unlad at pamamahala ng "real estate"</li>
											<li>Palaganapin ang pagkakaroon ng nagkakaisang komunidad at mga propesyonal sa larangan ng real estate na may malasakit sa lipunan, na nag-aambag sa pagbabago at pagpapaunlad ng sambayanan, sa pribado at pampublikong kaugalian ng industriya, na nangingibabaw sa teknolohiyang pang-kalikasan.</li>
											<li>Pagbunga ng kompetitibo at kwalipikadong mga propesyonal sa Industriya ng "Real Estate".</li>
										</ol>
									</div>
									<div id="bsrem-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Magdihon sang komprehensibo nga ihibalo sang palatukuran, teyorya kag pamaagi sang real estate paagi sa paghanas sa mga estudyante sang nagakaigo nga ihibalo kag kinaadman para magpanguna sa patag sang lokal kag pangkalibutanon nga industriya sang "Real Estate"</li>
											<li>Paghanda sa mga estudyante sang abilidad sa epektibo nga komunikasyon kag negosasyon sa pagpadasig sang mainuswagon nga pakig-angot sa mga kliyente, katapo, kag propesyonal sa industriya para sa pagpalig-on sang pag-ugyonanay kag mabinungahon nga relasyon sa patag sang "real estate"</li>
											<li>Magbuhat sang mga pagtuon para sa mga posibilidad kag mga nagakaigo nga pagpanalawsaw kag palambuon ang ikasangkol sa kritikal nga panghuna-huna kag maabtik nga paminsaron agud matagaan kahigayunan nga mabinag-binag sang mga estudyante ang bag o nga mga kalakaran sa merkado, kag pagdihon sang nagakaangay nga paghusgar may kaangtanan sa pagkuha, pagpauswag kag pagdumala sang "real estate".</li>
											<li>Pasanyugon ang padayon nga pagpakigbahin sang komunidad kag responsable nga mga propesyonal sa "real estate" nga nagahatag sang ila bahin sa pagbag-o kag paguswag sang sosyodad, sa pribado kag pampubliko nga buluhaton sang industriya, nga naga-pangibabaw sa teknolohiya nga nagapanghunahuna sa kalikasan"</li>
											<li>Makapatubas sang kompetitibo kag kwalipikado nga mga propesyonal sa idustriya sang "Real Estate".</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Bachelor of Science in Entrepreneurship  <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-mosqueda-sm.png" data-toggle="tooltip" alt="Mosqueda" title="Mosqueda"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
												<button class="nav-link active" data-toggle="tab" data-target="#bsentrep-objs-english">English</button>
										</li>
										<li class="nav-item">
												<button class="nav-link" data-toggle="tab" data-target="#bsentrep-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
												<button class="nav-link" data-toggle="tab" data-target="#bsentrep-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bsentrep-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Equip students with a comprehensive understanding of business management principles enabling them to set up and manage their own business ventures that promotes sustainable development.</li>
											<li>Innovate and apply green technology initiatives in entrepreneurial ventures for sustainable business practices.</li>
											<li>Develop sound business planning skills to enable students to analyze market trends, assess risks, and make informed decisions in the dynamic and ever changing business environment.</li>
											<li>Instill a sense of social responsibility and community engagement, encouraging students to develop business that contributes to community transformation, good governance.</li>
										</ol>
									</div>
									<div id="bsentrep-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Paghahanda sa mga mag-aaral ng malawak na pag-unawa sa mga prinsipyo ng pamamahala ng negosyo na nagbibigay-daan sa kanila na magtayo at pamahalaan ang kanilang mga sariling pakikipagsapalaran sa negosyo na nagtataguyod ng napapanatiling pag-unlad.</li>
											<li>Magpabago at maglapat ng mga hakbangin sa teknolohiyang pangkalikasan sa mga pakikipagsapalaran sa pangnegosyo para sa napapanatiling mga kasanayan sa pangangalakal.</li>
											<li>Pagbuo ng mahusay na mga kasanayan sa pagpaplano ng negosyo upang mabigyang-daan ang mga mag-aaral na suriin ang takbo ng merkado, tasahin ang mga panganib, at makagawa ng matalinong mga pagpasya sa pabago-bago at patuloy na nagbabagong kapaligiran ng negosyo.</li>
											<li>Itanim ang pagkaunawa sa pananagutan sa lipunan at pakikilahok sa komunidad, hikayatin ang mga mag-aaral na magbuo ng negosyo na naglalaan ng kontribusyon sa pagbabago ng komunidad at mabuting pamamahala.</li>
										</ol>
									</div>
									<div id="bsentrep-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Paghanda sa mga estudyante para sa malapad nga ihibalo nahanungod sa prinsipyo sang pagdumala nga nagahatag higayon sa ila agud makatukod kag prinsipyo's magdumala sang ila kaugalingon nga pagpasimpalad sa negosyo nga nagasakdag sang padayon nga pag uswag.</li>
											<li>Padayon nga pagdihon kag pagkabuhi sang mga tikang sa "green technology" sa pag pasimpalad sa pangabuhian para sa nagapadayon nga mga pagsulundan sa pagnegosyo.</li>
											<li>Pagbalay sang maayo nga mga kinaagman sa pagplano sang negosyo para paganahon ang mga estudyante nga mausisa ang dalagan sang merkado, mabinagbinag ang mga peligro, kag makadihon sang mga nagaka igo nga desisyon sa pabag-o bag-o kag padayon nga nagabag-o nga palibot sang negosyo.
											<li>Hatagan sang pagpaningkamot sa sosyal nga responsibilidad kag pagpakigbahin sa komunidad, sugdan ang pagtukod sang mga negosyo nga nagahatag sang kontribusyon sa pagbag-o sang komunidad kag maayo nga pagdumala.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
						</div>
					</div>
					<!-- CCJE -->
					<div id="ccje" class="college-programs">
						<div class="program-header">
							<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CCJE-md.png" alt="">
							<h2 class="h2">College of Criminal Justice Education (CCJE)</h2>
						</div>
						<!--  -->
						<div class="program-goals">
							<h3 class="h3 p-3">Goals</h3>
							<div>
								<ul class="nav nav-tabs" role="tablist">
									<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#ccje-goals-english">English</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#ccje-goals-filipino">Filipino</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#ccje-goals-hiligaynon">Hiligaynon</button>
									</li>
								</ul>
							</div>
							<div class="tab-content p-3">
								<div id="ccje-goals-english" class="tab-pane fade show active content-english" role="tabpanel">
									<ol class="program-goals-list">
										<li>Provide quality instruction and adequate training for globally competitive professionals;</li>
										<li>Encouraged and developed research capabilities among students and faculty for sustainable development; and</li>
										<li>Extend relevant community extension services to improve community awareness, participative law enforcement and crime prevention.</li>
									</ol>
								</div>
								<div id="ccje-goals-filipino" class="tab-pane fade content-filipino" role="tabpanel">
								 	<ol class="program-goals-list">
										<li>Magbigay ng dekalidad na instruksyon at sapat na pagsasanay para sa mga propesyonal na handang makipagsabayan sa pandaigdigang antas;</li>
										<li>Hikayatin at paunlarin ang kakayahan sa pananaliksik ng mga mag-aaral at guro para sa likas-kayang kaunlaran; at</li>
										<li>Magbigay ng makabuluhang serbisyo sa komunidad upang mapataas ang kamalayan ng publiko, mapalakas ang pakikilahok sa pagpapatupad ng batas, at mapigilan ang kriminalidad.</li>
									</ol>
								</div>
								<div id="ccje-goals-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
									<ol class="program-goals-list">
										<li>Maghatag sang kalidad nga instruksyon kag nagakaigo nga paghanas para sa mga propesyonal nga makakompetinsya sa bug-os nga kalibutan;</li>
										<li>Gin-engganyo kag ginpauswag ang mga ikasarang sa pagpanalawsaw sa tunga sang mga estudyante kag mga manunudlo para sa tayuyon nga pag-uswag; kag</li>
										<li>Magpasangkad sang nagakaigo nga mga serbisyo sa pagpasangkad sang komunidad agud mapauswag ang ihibalo sang komunidad, partisipasyon sa pagpatuman sang kasuguan kag pagtapna sang krimen.</li>
									</ol>
								</div>
							</div>
						</div>
						<!--  -->
						<div class="programs">
							<h3 class="h3 pl-3 mt-4">Programs</h3>
							<div>
								<h2 class="h3">Bachelor of Science in Criminology  <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#bscrim-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bscrim-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bscrim-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bscrim-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce competent, morally upright and disciplined professionals who can deliver efficient and effective service in crime prevention, detection and investigation, law enforcement, treatment, safekeeping and development among others;</li>
											<li>Conduct scientific and relevant researches in the field of Criminal Justice and environmental conservation;</li>
											<li>Implement community extension programs and other services related to crime prevention, disaster resiliency, environmental preservation and management; and</li>
											<li>Inculcate among the students the value of life and virtues through leadership, integrity, accountability, responsibility, culture preservation and service to humanity.</li>
										</ol>
									</div>
									<div id="bscrim-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Magtaguyod ng mga kompetente, marangal, at disiplinadong propesyonal na makapagbibigay ng episyente at epektibong serbisyo sa pagpigil, pagtuklas, at pag-imbestiga ng krimen, pagpapatupad ng batas, paggamot, pangangalaga, at pag-unlad, at iba pa;</li>
											<li>Magsagawa ng siyentipiko at makabuluhang pananaliksik sa larangan ng Criminal Justice at pangangalaga sa kalikasan;</li>
											<li>Magpatupad ng mga programa sa komunidad at iba pang serbisyo na may kaugnayan sa pagpigil ng krimen, pagiging handa sa sakuna, pangangalaga, at pamamahala ng kapaligiran; at</li>
											<li>Itanim sa mga mag-aaral ang pagpapahalaga sa buhay at mga birtud sa pamamagitan ng pamumuno, integridad, pananagutan, responsibilidad, pagpreserba ng kultura, at paglilingkod sa sangkatauhan.</li>
										</ol>
									</div>
									<div id="bscrim-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Maghimo sang mga may ikasarang, matarong sa moral kag disiplinado nga mga propesyonal nga makahatag sang episyente kag epektibo nga serbisyo sa pagtapna sang krimen, pagtukib kag pag-imbestigar, pagpatuman sang kasuguan, pagbulong, pagtipig kag pag-uswag kag iban pa;</li>
											<li>Magpatigayon sang siyentipiko kag nagakaigo nga mga pagpanalawsaw sa patag sang Hustisya Kriminal kag pagtipig sang palibot;</li>
											<li>Magpatuman sang mga programa sa pagpasangkad sang komunidad kag iban pa nga mga serbisyo nga may kaangtanan sa pagtapna sang krimen, pagbato sa kalamidad, pagpreserbar kag pagdumala sang palibot; kag</li>
											<li>Ipatudok sa mga estudyante ang kaimportante sang kabuhi kag mga matadlong paagi sa pagpanguna, integridad, salabton, responsibilidad, pagpreserbar sang kultura kag pag-alagad sa katawhan.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
						</div>
					</div>
					<div id="ceit" class="college-programs">
						<div class="program-header">
							<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CEIT-md.png" alt="">
							<h2 class="h2">College of Engineering and Industrial Technology (CEIT)</h2>
						</div>
						<!--  -->
						<div class="program-goals">
							<h3 class="h3 p-3">Goals</h3>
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
										<li>Provide quality and excellent education and training for the higher manpower skills of engineers and industrial technologist, technicians and professionals;</li>
										<li>Undertake relevant technological researches and innovations that promote the use of renewable energy and the wise utilization and conservation of environmental resources;</li>
										<li>Strengthen community involvement through transfer of engineering, technological and industrial projects in a multi-disciplinary environment for the development of the nation.</li>
										<li>Promote production of high quality goods and efficient services through green technology for socio-economic development.</li>
									</ol>
								</div>
								<div id="ceit-goals-filipino" class="tab-pane fade content-filipino" role="tabpanel">
								 	<ol class="program-goals-list">
										<li>Magbigay ng dekalidad at pinakamataas na kalidad ng edukasyon at pagsasanay para sa mataas na sanay na industriya at mga technician at propesyonal;</li>
										<li>Palakasin ang panlipunang pakikilahok para sa teknolohiya at isulong ang paggamit ng mga nababagong mapagkukunan at pag-iingat ng ating likas na yaman;</li>
										<li>Pangasiwaan ang pagtuklas ng teknolohiya at isulong ang paggamit ng mga nababagong mapagkukunan at pag-iingat ng ating mga likas na yaman;</li>
										<li>Isulong ang paggawa ng mga de-kalidad na produkto at sapat na serbisyo sa berdeng teknolohiya para sa pagpapaunlad ng ating mga kabuhayan.</li>
									</ol>
								</div>
								<div id="ceit-goals-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
									<ol class="program-goals-list">
										<li>Magahatag sang dekalidad kag pinakamataas nga pagtulun-an kag paghanas para sa mataas nga may kina-adman nga manugpangabudlay sang industriya kag impormasyon teknikal, teknisyan kag propesyunal;</li>
										<li>Pabakuron ang pag pakigbahin sa katilingban para pangteknolohiya kag pang industriya;</li>
										<li>Magpatigayun sa pagtukib sang teknolohiya kag pag pasanyog sa paggamit sang mga renewable resources kag pagtipig sang aton dunang manggad;</li>
										<li>Pasanyugon ang pagpatubas sang may mataas nga kalidad nga produkto kag nagakaigo nga pag-alagad sa lunhaw nga teknolohiya para sa kauswagan sang aton pangabuhian.</li>
									</ol>
								</div>
							</div>
						</div>
						<!--  -->
						<div class="programs">
							<h3 class="h3 pl-3 mt-4">Programs</h3>
							<div>
								<h2 class="h3">Bachelor of Industrial Technology  <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<p class="mb-0">Major in: Automotive Technology, Electrical Technology, Electronics Technology, Mechanical Technology</p>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#bit-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bit-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bit-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bit-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Transfer technologies and provide support and services to the communities for sustainable development;</li>
											<li>Develop research capabilities for industrial and technological innovations;</li>
											<li>Engage in the entrepreneurial activities and services that contribute to environmental preservation.</li>
										</ol>
									</div>
									<div id="bit-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Paghahatid ng teknikal na kaalaman na magbibigay ng suporta at serbisyo sa lipunan para sa napapanatiling pag-unlad;</li>
											<li>Isulong ang karampatang pagtuklas para sa industriya at teknolohiya nang may sigasig;</li>
											<li>Makilahok sa mga aktibidad sa negosyo at maglingkod at makipagtulungan sa pagprotekta sa ating kapaligiran.</li>
										</ol>
									</div>
									<div id="bit-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Paglaton sang kinaalam sa teknikal nga magahatag sang suporta kag serbisyo sa katilingban para sa mapinadayunon nga kauswagan;</li>
											<li>Pasanyugon ang pagtukib nga may ikasarang para sa insustriya kag teknolohiya nga may kakigi;</li>
											<li>Magpakigbahin sa mga pang negosyo nga hilikuton kag mag-alagad kag makipag-ugyon sa pagamlig sang aton palibot.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Bachelor of Science in Mechanical Engineering  <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#bsme-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bsme-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bsme-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bsme-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce Mechanical Engineers with thorough knowledge and technical skills for the continuing development of the industry.</li>
											<li>Equip future Mechanical Engineers with relevant research and development capabilities that promote the use of renewable energy and the wise utilization and conservation of environmental resources.</li>
											<li>Develop future Mechanical Engineers with strong moral and social values to be able to involve in a multidisciplinary environmental communities.</li>
											<li>Enhance the entrepreneurial skills of future Mechanical Engineers to produce high quality goods and efficient services through green technology for socio-economic development.</li>
										</ol>
									</div>
									<div id="bsme-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Magprodyus ng mga mechanical engineer na may malawak na kaalaman at teknikal na kasanayan para sa patuloy na pag-unlad ng industriya.</li>
											<li>Bigyan ng kaukulang kakayahan sa pananaliksik at pagpapaunlad ang mga hinaharap na mechanical engineer upang maisulong ang paggamit ng renewable energy at ang matalinong paggamit at pangangalaga ng likas na yaman.</li>
											<li>Linangin ang mga hinaharap na mechanical engineer upang magkaroon ng matibay na moral at panlipunang pagpapahalaga, na magbibigay-daan sa kanilang pakikilahok sa multidisciplinary environmental sa komunidad.</li>
											<li>Pahusayin ang kakayahan sa pagnenegosyo ng mga hinaharap na mechanical engineer upang makapagprodyus ng de-kalidad na produkto at episyenteng serbisyo sa pamamagitan ng berdeng teknolohiya para sa pang-ekonomiyang pag-unlad.</li>
										</ol>
									</div>
									<div id="bsme-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Maghatag sang mga mechanical engineer nga may dalum nga kahibalo kag teknikal nga abilidad para sa padayon nga pag-uswag sang industriya.</li>
											<li>Tagaan sang ensakto nga kasanagan sa panaliksik kag pag-uswag ang mga palaabuton nga mechanical engineer agud mapabaskog ang paggamit sang renewable energy kag ang maalam nga paggamit kag pagtipig sang kinaiyanhon nga hilway.</li>
											<li>Pagpalapad sang mga palaabuton nga mechanical engineer nga may mabakod nga moral kag sosyal nga mithi agud makabahin sila sa mga multidisciplinary environmental nga komunidad.</li>
											<li>Pagpakusog sang abilidad sa pagpangnegosyo sang mga palaabuton nga mechanical engineer agud makaproduce sang mataas nga kalidad nga produkto kag epektibo nga serbisyo paagi sa berde nga teknolohiya para sa sosyo-ekonomikanhon nga pag-uswag.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Bachelor of Science in Electrical Engineering  <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#bsee-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bsee-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bsee-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bsee-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce Electrical Engineers with thorough knowledge and technical skills for the continuing development of the industry.</li>
											<li>Equip future Electrical Engineers with relevant research and development capabilities that promote the use of renewable energy and the wise utilization and conversion of environmental resources.</li>
											<li>Develop future Electrical Engineers with strong moral and social values to be able to involve in a multidisciplinary environmental community.</li>
											<li>Enhance the entrepreneurial skills of future Electrical Engineers to produce high quality goods and sufficient services through green technology for socio-economic development.</li>
										</ol>
									</div>
									<div id="bsee-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Magprodyus ng nga Electrical Engineer na may malawak na kaalaman at teknikal na kasanayan para sa patuloy na pag-unlad ng industriya.</li>
											<li>Bigyan ng kaukulang kakayahan sa pananaliksik at pagpapaunlad ang mga hinahrap na Electrical Engineer upang maisulong ang paggamit ng renewable energy at matalinong paggamit at pagpapalit-anyo ng likas na yaman.</li>
											<li>Linangin ang mga hinaharap na Electrical Engineer upang magkaroon ng matibay na moral at panlipunang pagpapahalaga, na magbibigay-daan sa kanilang pakikilahok sa isang multidisciplinary environmental na komunidad.</li>
											<li>Pahusayin ang kakayahan sa pagnenegosyo ng mga hinaharap na Electrical Engineer upang makapagprodyus ng de-kalidad na produkto at sapat na serbisyo saa pamamagitan ng berdeng teknolohiya para sa pang-ekonomiyang pag-unlad.</li>
										</ol>
									</div>
									<div id="bsee-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Maghatag sang mga Electrical Engineer nga may dalum nga kahibalo kag teknikal nga abilidad para sa padayon nga pag-uswag sang industriya.</li>
											<li>Tagaan sang ensakto nga kasanagan sa panaliksik kag pag-uswag ang mga palaabuton nga Electrical Engineer agud mapabaskog ang paggamit sang renewable energy kag ang maalam nga paggamit kag pagbag-o sang kinaiyanhon nga hilway.</li>
											<li>Pagpalapad sang mga palaabuton nga Electrical Engineer nga may mabakod nga moral kag sosyal nga mithi agud makabahin sila sa isa ka multidisciplinary environmental nga komunidad.</li>
											<li>Pagpakusog sang abilidad sa pagpangnegosyo sang mga palaabuton nga Electrical Engineer agud makaproduce sang mataas nga kalidad sang produkto kag husto nga serbisyo paagi sa berde nga teknolohiya para sa sosyo-ekonomikanhon nga pag-uswag.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
						</div>
					</div>
					<!-- CST -->
					<div id="cst" class="college-programs">
						<div class="program-header">
							<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CST-md.png" alt="">
							<h2 class="h2">College of Science and Technology (CST)</h2>
							<p class="mb-0">
								<a href="https://cst.gsu.edu.ph/">
									<svg style="width:16px;height:16px" viewBox="0 0 24 24"><path fill="currentColor" d="M16.36,14C16.44,13.34 16.5,12.68 16.5,12C16.5,11.32 16.44,10.66 16.36,10H19.74C19.9,10.64 20,11.31 20,12C20,12.69 19.9,13.36 19.74,14M14.59,19.56C15.19,18.45 15.65,17.25 15.97,16H18.92C17.96,17.65 16.43,18.93 14.59,19.56M14.34,14H9.66C9.56,13.34 9.5,12.68 9.5,12C9.5,11.32 9.56,10.65 9.66,10H14.34C14.43,10.65 14.5,11.32 14.5,12C14.5,12.68 14.43,13.34 14.34,14M12,19.96C11.17,18.76 10.5,17.43 10.09,16H13.91C13.5,17.43 12.83,18.76 12,19.96M8,8H5.08C6.03,6.34 7.57,5.06 9.4,4.44C8.8,5.55 8.35,6.75 8,8M5.08,16H8C8.35,17.25 8.8,18.45 9.4,19.56C7.57,18.93 6.03,17.65 5.08,16M4.26,14C4.1,13.36 4,12.69 4,12C4,11.31 4.1,10.64 4.26,10H7.64C7.56,10.66 7.5,11.32 7.5,12C7.5,12.68 7.56,13.34 7.64,14M12,4.03C12.83,5.23 13.5,6.57 13.91,8H10.09C10.5,6.57 11.17,5.23 12,4.03M18.92,8H15.97C15.65,6.75 15.19,5.55 14.59,4.44C16.43,5.07 17.96,6.34 18.92,8M12,2C6.47,2 2,6.5 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z" /></svg>
									https://cst.gsu.edu.ph/
								</a>
							</p>
						</div>
						<!--  -->
						<div class="program-goals">
							<h3 class="h3 p-3">Goals</h3>
							<div>
								<ul class="nav nav-tabs" role="tablist">
									<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#cst-goals-english">English</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#cst-goals-filipino">Filipino</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#cst-goals-hiligaynon">Hiligaynon</button>
									</li>
								</ul>
							</div>
							<div class="tab-content p-3">
								<div id="cst-goals-english" class="tab-pane fade show active content-english" role="tabpanel">
									<ol class="program-goals-list">
										<li>Provide quality and excellent education and training for the higher manpower skills of technologist, technicians and professionals;</li>
										<li>Strengthen community involvement for technological and industrial development of the nation;</li>
										<li>Undertake relevant technological researches and innovations that promote the uses of renewable resources and the conservation of energy and natural resources;</li>
										<li>Promote production of high-quality goods and efficient services through green technology for socio-economic development.</li>
									</ol>
								</div>
								<div id="cst-goals-filipino" class="tab-pane fade content-filipino" role="tabpanel">
								 	<ol class="program-goals-list">
										<li>Maglaan ng kalidad at mahusay na edukasyon at pagsasanay para sa mas mataas na mga kasanayan ng manpower ng mga teknolohista, technician at propesyonal;</li>
										<li>Palakihin ang paglahok ng pamayanan para sa teknolohikal at pang-industriya na pag-unlad ng bansa;</li>
										<li>Magsagawa ng mga kaugnay na teknolohikal at mga pagbabago na nagtataguyod ng paggamit ng mga renewable na mapagkukunan at pag-uusap ng enerhiya at likas na mapagkukunan;</li>
										<li>I-promote ang produksyon ng mataas na kalidad na mga kalakal at mahusay na mga serbisyo sa pamamagitan ng berdeng teknolohiya para sa sosyo-ekonomikong pag-unlad;</li>
									</ol>
								</div>
								<div id="cst-goals-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
									<ol class="program-goals-list">
										<li>‘Magahatag sang dekalidad kag pinakamataas nga pagtulun-an kag paghanas para sa mataas nga may kinaadman nga manugpangabudlay sang industriya kag impormasyon teknikal/teknisyan kag propesyunal.’"</li>
										<li>Pabakuron ang pagpakigbahin sa pagtukib sang teknolohiya kag industriya para sa pagpasanyog sang aton pungsod.’</li>
										<li>‘Magpatigayon sa pagtukib sang teknolohiya kag pagpasanyog sa paggamit sang mga “renewable resources” kag pagtipig sang aton dunang manggad.’</li>
										<li>Pasanyugon ang pagpatubas sang may mataas nga kalidad nga produkto kag nagaka-igo nga pag-alagad sa lunhaw nga teknolohiya para sa kauswagan sang aton palangabuhian.’</li>
									</ol>
								</div>
							</div>
						</div>
						<!--  -->
						<div class="programs">
							<h3 class="h3 pl-3 mt-4">Programs</h3>
							<div>
								<h2 class="h3">Bachelor of Science in Information Technology  <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-mosqueda-sm.png" data-toggle="tooltip" alt="Mosqueda" title="Mosqueda"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#bsit-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bsit-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bsit-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bsit-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce globally competitive, innovative, God fearing, morally upright and productive industrial technology professionals;</li>
											<li>Transfer technologies and provide support and services to the community for sustainable development;</li>
											<li>Develop research capabilities for industrial and technological innovations;</li>
											<li>Engage in the entrepreneurial activities and services that contribute to the environmental preservation</li>
										</ol>
									</div>
									<div id="bsit-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Gumawa ng pandaigdigang mapagkumpitensya, makabago, may takot sa Diyos, matuwid sa moral at produktibong mga propesyonal sa teknolohiyang pang-industriya;</li>
											<li>Maglipat ng mga teknolohiya at magbigay ng suporta at serbisyo sa komunidad para sa napapanatiling pag-unlad;</li>
											<li>Bumuo ng mga kakayahan sa pananaliksik para sa mga inobasyong pang-industriya at teknolohikal;</li>
											<li>Makilahok sa mga aktibidad at serbisyong pangnegosyo na nag-aambag sa pangangalaga sa kapaligiran;</li>
										</ol>
									</div>
									<div id="bsit-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>‘‘Magprodukto sang pangkalibutanon kag hanas,makugi,may kahadlok sa Dios, matarong kag mabinungahon nga Inpormasyon Teknolohiya propesyunal.’</li>
											<li>Pagliton sang teknolohiya sa inpormasyon kag pagpakig-angot sang kinaalam kag kinaadman para sa kaayuhan sang dekalidad  nga pagpangabuhi sang katilingban.’</li>
											<li>Pasanyugon ang ikasarang sa pagtukib para sa inpormasyon kag teknolohiya nga may kakugi.</li>
											<li>Pagpakigbahin sa mga makitaan nga pagpadamo nga Inpormasyon Komunikasyon Teknolohiya(ICT) nga palamugnan kag iban nga maabyanon nga palibot (computing services).</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Bachelor of Science in Computer Science  <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-mosqueda-sm.png" data-toggle="tooltip" alt="Mosqueda" title="Mosqueda"></h2>
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#bscs-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bscs-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bscs-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bscs-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Develop students for a career in the industry equipped with adequate knowledge and skills to become competent applications developer, computer science instructor, database programmer/designer, information security engineer, quality assurance engineer, researcher, systems developer and systems analyst.</li>
											<li>Strengthen students capability to become competent global practitioners by actively engaging them through the application and utilization of information and communication technology on instruction, research, extension and production.</li>
										</ol>
									</div>
									<div id="bscs-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Linangin ang mga mag-aaral para sa isang karera sa industriya, na may sapat na kaalaman at kasanayan upang maging mahusay na applications developer, computer science instructor, database programmer/designer, information security engineer, quality assurance engineer, researcher, systems developer, at systems analyst.</li>
											<li>Palakasin ang kakayahan ng mga mag-aaral na maging mga pandaigdigang practitioner na may kakayahang makipagsabayan sa pamamagitan ng kanilang aktibong pakikisangkot sa paglalapat at paggamit ng teknolohiyang pang-impormasyon at komunikasyon (ICT) sa pagtuturo, pananaliksik, extension, at produksyon.</li>
										</ol>
									</div>
									<div id="bscs-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Palambuon ang mga estudyante para sa karera sa industriya, nga nasangkapan sang husto nga kaalam kag abilidad agud mangin kompetente nga applications developer, computer science instructor, database programmer/designer, information security engineer, quality assurance engineer, researcher, systems developer, kag systems analyst.</li>
											<li>Pabaskugon ang ikasarang sang mga estudyante nga mangin kompetente nga mga global practitioner paagi sa ila aktibo nga pagpakigbahin sa pag-aplikar kag paggamit sang teknolohiya sang impormasyon kag komunikasyon (ICT) sa pagtudlo, pagpanalawsaw, extension, kag produksyon.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Bachelor of Science in Information System  <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-mosqueda-sm.png" data-toggle="tooltip" alt="Mosqueda" title="Mosqueda"></h2>
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#bsis-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bsis-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bsis-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bsis-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce graduates who are equipped with current technologies and tools, as well as, quality assurance methodologies that will lead to the development of implementation-ready information systems.</li>
											<li>Enhance awareness on how to methodically and practically approach a variety of technical, organizational, and managerial issues to ultimately improve ICT integration towards the attainment of strategic business advantage.</li>
											<li>Inculcate among students the essential virtues and attitudes, as well as develop necessary knowledge and competency levels required of an information technology professional.</li>
											<li>Train students to systematically appraise the quality of computer-based information systems against user needs and requirements to guarantee user acceptance and implement ability.</li>
										</ol>
									</div>
									<div id="bsis-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Makapagtapos ng mga gradweyt na may sapat na kaalaman sa mga kasalukuyang teknolohiya at kagamitan, pati na rin sa mga pamamaraan ng pagtiyak ng kalidad (quality assurance) na hahantong sa pagbuo ng mga sistemang pang-impormasyon na handa nang ipatupad.</li>
											<li>Palawakin ang kamalayan kung paano harapin sa metodikal at praktikal na paraan ang iba't ibang isyung teknikal, pang-organisasyon, at pamamahala upang sa huli ay mapabuti ang integrasyon ng ICT para makamit ang estratehikong bentahe sa negosyo.</li>
											<li>Itanim sa isipan ng mga mag-aaral ang mahahalagang birtud at saloobin, at paunlarin ang mga kinakailangang antas ng kaalaman at kakayahan na kailangan ng isang propesyonal sa information technology.</li>
											<li>Sanayin ang mga mag-aaral na sistematikong suriin ang kalidad ng mga computer-based na sistema ng impormasyon batay sa mga pangangailangan at kahingian ng gumagamit upang matiyak ang pagtanggap nila at ang kakayahang maipatupad ito.</li>
										</ol>
									</div>
									<div id="bsis-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Magpatapos sang mga gradweyt nga nasangkapan sang mga moderno nga teknolohiya kag kagamitan, kag subong man sang mga pamaagi sa pagpasiguro sang kalidad (quality assurance) nga magadul-ong sa paghimo sang mga sistema sang impormasyon nga handa na ipatuman.</li>
											<li>Pataason ang paghangop kon paano atubangon sa metodikal kag praktikal nga pamaagi ang sari-sari nga isyu nga teknikal, organisasyonal, kag pagdumala agud sa ulihi mapauswag ang integrasyon sang ICT para malab-ot ang estratehiko nga bintaha sa negosyo.</li>
											<li>Itanum sa hunahuna sang mga estudyante ang importante nga mga birtud kag pamatasan, kag palambuon ang kinahanglanon nga lebel sang kaalam kag abilidad sang isa ka propesyonal sa information technology.</li>
											<li>Hanason ang mga estudyante nga sistematiko nga usisaon ang kalidad sang mga computer-based nga sistema sang impormasyon base sa mga kinahanglanon sang gumagamit (user) agud masiguro ang ila pagbaton kag ang ikasarang nga mapatuman ini.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							
							<div>
								<h2 class="h3">Bachelor of Science in Entertainment and Multimedia Computing <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-mosqueda-sm.png" data-toggle="tooltip" alt="Mosqueda" title="Mosqueda"></h2>
							</div>
							
							<div>
								<h2 class="h3">Bachelor of Library and Information Science <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-mosqueda-sm.png" data-toggle="tooltip" alt="Mosqueda" title="Mosqueda"></h2>
							</div>
						</div>
					</div>
					<!-- CTE -->
					<div id="cte" class="college-programs">
						<div class="program-header">
							<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CTE-md.png" alt="">
							<h2 class="h2">College of Teacher Education (CTE)</h2>
						</div>
						<!--  -->
						<div class="program-goals">
							<h3 class="h3 p-3">Goals</h3>
							<div>
								<ul class="nav nav-tabs" role="tablist">
									<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#cte-goals-english">English</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#cte-goals-filipino">Filipino</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#cte-goals-hiligaynon">Hiligaynon</button>
									</li>
								</ul>
							</div>
							<div class="tab-content p-3">
								<div id="cte-goals-english" class="tab-pane fade show active content-english" role="tabpanel">
									<ol class="program-goals-list">
										<li>Develop highly motivated and competent teachers specializing in the content and pedagogy for elementary and secondary education</li>
										<li>Undertake researches relevant and contributory to quality education for sustainable development</li>
										<li>Contribute to community development through extension, outreach programs and activities</li>
										<li>Train students to become financially literarte and equipped</li>
										<li>Internalize the culture of internalization for global competetiveness </li>
									</ol>
								</div>
								<div id="cte-goals-filipino" class="tab-pane fade content-filipino" role="tabpanel">
								 	<ol class="program-goals-list">
										<li>Pagkaroon ng mga guro na may mataas na motibasyon at kahusayan sa mga espesyalisasyon ng nilalaman at pamamaraan sa pagtuturo para sa elementarya at sekondaryang edukasyon.</li>
										<li>Makagawa ng maga kaugnay na pananaliksik na makatulong sa de-kalidad na edukasyon tungo sa patuloy na pag-unlad.</li>
										<li>Pakikilahok sa pagpapalaganap ng mga gawain at programa tungo sa pagpapaunlad ng komunidad.</li>
										<li>Pagsasanay sa mga mag-aaral na magkaroon ng kasanayan at kamalayang pinansyal.</li>
										<li>Nauunawaan ang kulturang pang-internasyonal para sa pandaigdigang kompetisyon.</li>
									</ol>
								</div>
								<div id="cte-goals-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
									<ol class="program-goals-list">
										<li>Pagpatin-ad sang mga pinakamaayo kag mga hanas nga mga manunudlo nga may pinasahi nga kinaadman sa pagtudlo sa elementarya kag sekondarya.</li>
										<li>Paghimu sang nagakangay nga pagtukib nga makabulig sa dekalidad nga edukasyon para sa mapinadayon nga kauswagan.</li>
										<li>Pagpakig-angot kag pagpalab-ot sang mga hilikuton kag programa para sa kauswagan sang komunidad.</li>
										<li>Paghanas sa mga estudyante nga mangin maalam kag matinipigon sa paggamit sang ila kinitaan.</li>
										<li>Nahangpan ang kultura nga pang-internasyonal para sa pangkalibutan nga pa indis-indis.</li>
									</ol>
								</div>
							</div>
						</div>
						<!--  -->
						<div class="programs">
							<div>
								<h2 class="h3">Bachelor of Secondary Education <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<p class="mb-0">Major in: English,        Mathematics,        Filipino,        Science,        Social Science </p>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#bsed-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bsed-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bsed-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bsed-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce committed, competent, compassionate and creative facilitators of learning with exemplary moral character.</li>
											<li>Produce capacitated and capable graduates to systematically and sustainably work with communities on purposive focus and innovative approaches to developmental issues on entrepreneurship and disaster risk reduction.</li>
											<li>Generate new knowledge by participating in various research and development projects that will advance learning and national development</li>
											<li>Produce local and global professional teachers</li>
										</ol>
									</div>
									<div id="bsed-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Makapagtapos ng mga komitido, may kakayahan, mahabagin at malikhaing tagapagdaloy ng pagkatuto nang may kasiya-siya at mabuting saloobin at may huwarang moral para sa antas sekondarya.</li>
											<li>Magkaroon ng mga gradweyt  na may kapasidad at may kakayahang makapagtrabaho nang masistematiko at pangmatagalang kasama ang komunidad sa layuning pagtutok sa mga isyu sa pagpapaunlad sa negosyo  at pagsugpo sa panganib sa kalamidad sa inobatibong pamamamaraan.</li>
											<li>Magkaroon ng bagong kaalaman sa pamamagitan ng paglahok sa iba’t ibang proyekto sa pananaliksik at pagpapaunlad na mag-aangat sa pagkatuto at pambansang pag-unlad.        </li>
											<li>Makapagpatapos ng mga propesyonal na guro na pang-local at pang-global.</li>
										</ol>
									</div>
									<div id="bsed-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Makapagtubas sang mga komitido, hanas, mabinatyagon kag baabilidad nga manugpatigayon sang pagtulun-an nga may pinasahi nga pamatasan.</li>
											<li>Makapatubas sang mga gradwar nga may kapasidad kag kapabilidad sa pagpasunod kag mapinadayunon nga hilikuton para sa mga komunidad nga may katuyuan nga nakasentro sa mga bag-o nga ideya kag pamaagi agud pasanyugon ang mga isyu para sa negosyo kag para mapahaganhagan ang mga kalamidad</li>
											<li>Mapasanyog ang mga bag-o nga ihibalo paagi sa pagpakigbuylog sa mga pagtukib kag mainuswagon nga mga proyekto para patigayonon ang pagtulun-an para sa mauswagon nga pungsod.</li>
											<li>Makapatubas sang pungsudnon kag pangkalibutanon nga mga manunudlo.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Bachelor of Elementary Education Major in General Education <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#beed-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#beed-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#beed-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="beed-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce committed, competent, compassionate and creative facilitators of learning with cheerful and caring attitude and exemplary moral character for the elementary level</li>
											<li>Increase research productivity on teacher education program and enhanced research quality and impact.</li>
											<li>Establish structured partnership with community and industry stakeholders in order to integrate formal research and innovative efforts</li>
											<li>Produce local and global professional teachers</li>
										</ol>
									</div>
									<div id="beed-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Magkaroon ng mga komitido, may kakayahan, mahabagin at malikhaing tagapagdaloy ng pagkatuto na may kasiya-siya at mabuting saloobin at may huwarang moral para sa antas elementarya.</li>
											<li>Palakasin ang produktibong  pananaliksik sa programang pang-edukasyon ng mga guro at mapabuti ang kalidad at epekto ng pananaliksik.</li>
											<li>Pagbuo ng isang matatag na pakipag-ugnayan sa komunidad at mga kinatawan ng industriya upang maisama sa pormal na pananaliksik  at makabagong pagsisikap.</li>
											<li>Makapagpatapos ng mga propesyonal na guro na pang-local at pang-global.</li>
										</ol>
									</div>
									<div id="beed-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>"Makapatubas sang mga Komitido, hanas, mabinatyagon kag maabilidad nga  manugpatigayon sang pagtulun-an nga masinadyahon, matinatapon kag pinasahi nga pamatasan para sa elementarya.</li>
											<li>Pasanyogon ang mabinungahon nga pagtukib nga may kaangtanan sa hilikuton sa pagpanudlo nga may kalidad kag mapuslanon nga epekto.</li>
											<li>Magtukod sang mapag-on nga pagpakigbahin sa komunidad kag industriya agud nga may pag-impon sa pormal nga pagtukib kag may pagbag-o nga pagpanikasog.</li>
											<li>Makapatubas sang pungsudnon kag pangkalibutanon nga mga manunudlo.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Bachelor of Technology and Livelihood Education Major in Home Economics and Livelihood Education <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#btled-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#btled-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#btled-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="btled-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce committed, competent, compassionate and creative facilitators of learning with exemplary moral character</li>
											<li>Produce capacitated and capable graduates to systematically and sustainably work with communities on purposive focus and innovative approaches to developmental issues on technology, livelihood, entrepreneurship, and disaster risk reduction.</li>
											<li>Generate new knowledge by participating in various research and development projects that will advance learning and national development.</li>
											<li>Produce local and global professional teachers</li>
										</ol>
									</div>
									<div id="btled-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Makapagpatapos ng mga komitido, may kakayahan, mahabagin at malikhaing tagapagdaloy ng pagkatuto at may huwarang moral.</li>
											<li>Magkaroon nga mga gradweyt na may kapasidad at may kakayahang makapagtrabaho nang masistematiko at pangmatagalang kasama ang komunidad sa layuning pagtutok sa mga isyu sa pagpaunlad sa teknolohiya, kabuhayan, negisyo at pagsugpo sa panganib sa kalamidad sa inobatibong pamamaraan.</li>
											<li>Magkaroon ng bagong kaalaman sa pammagitan ng paglahok sa iba't ibang proyekto sa pananaliksik at pagpapaunlad na mag-aangat sa pagkatuto at pambansang kaunlaran.</li>
											<li>Magkapagpatapos ng mga propesyonal na guro na pang-local at pang-global.</li>
										</ol>
									</div>
									<div id="btled-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Makapagradwar sang mga Komitido, hanas, mabinatyagon kag maabilidad nga manugpatigayon sang pagtulun-an nga may pinasahi nga pamatasan.</li>
											<li>Makapagpaggradwar sang mga may kapasidad nga mga estudyante nga may ihibalo sa pagpasunod kag mapinadayunon nga hilikuton para sa mga komunidad nga may katuyuan nga nakasentro sa mga bag o nga ideya kag pamaagi agud pasnyugon ang mga isyu para sa teknolohiya, pangabuhian, negosyo kah para mapahaganhagan ang mga kalamidad.</li>
											<li>Mapasanyog sa mga bag o nga ihibalo paagi sa pagpakigbuylog sa mga pagtukib kag mainuswagon nga mga proyekto para patigayunon ang pagtulun-an para sa mauswagon nga pungsod.</li>
											<li>Makapagpagradwar sang pungsudnon kag pangkalibutanon nga kinahanglanon nga mga manunudlo.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Bachelor of Physical Education <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#bpe-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bpe-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bpe-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bpe-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>To produce movement educators who are equipped with necessary and up-to-date content knowledge and pedagogical skills to develop the 21st century skills of the young learners in school and community</li>
											<li>To develop individuals who think critically, give sound and just decisions, culturally aware and  sensitive, technologically advanced, and religiously responsible.</li>
											<li>To generate collaborative research outputs and extend its results through community services to improve and sustain fitness, health and wellness of individuals and advocate it in the family and in a bigger society</li>
										</ol>
									</div>
									<div id="bpe-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Makalinang ng mga tagapagturong may sapat at napapanahong kaalaman at kasanayang pedagogikal upang malinang ang mga kasanayan ng mga mag-aaral sa ika-21 siglo sa paaralan at pamayanan.</li>
											<li>Maghubog ng mga indibidwal na may kritikal na pag-iisip, makatarungan at may tamang pagpapasya, may kamalayang kultural at pagiging sensitibo , may kaalaman sa makabagong teknolohiya, at tunay na responsible.</li>
											<li>Pagbuo ng kolaboratibong pananaliksik at ibahagi ang natuklasan sa pamamagitan ng paglilingkod sa pamayanan upang mapabuti at mapanatili ang kaangkupan, kalusugan, at kagalingan ng bawat isa, at maitaguyod ito sa pamilya at mas malawak na lipunan.</li>
										</ol>
									</div>
									<div id="bpe-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Makaprodukto sang mga manunudlo nga may maayo nga lihok kag may kaalam kag ihibalo sa kaundan kag ikasarang sa pagtudlo sa pagpalambo sang Ika-21 nga siglo nga mga ikasarang sang kabataan sa eskwelahan kag komunidad.</li>
											<li>Magpalambo sang mga indibidwal nga may kritikal nga panghunahuna, makahatag sang husto kag matarong nga desisyon, may ihibalo kag sensitibo sa kultura, may labaw nga ihibalo sa teknolohiya, kag matutom sa iya mga hilikuton.</li>
											<li>Makahimo sang pagpanalawsaw nga may pagbinuligay kag sa pagpasangkad sang mga resulta sini paagi sa mga serbisyo sa komunidad sa pagpauswag kag pagpadayon sang kapagros, ikaayong lawas kag kaayuhan sang mga indibidwal kag ipalab-ot ang mga adbokasiya sini sa pamilya kag sa bug-os nga katilingban.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
						</div>
					</div>
					<!-- CTHM -->
					<div id="cthm" class="college-programs">
						<div class="program-header">
							<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CTHM-md.png" alt="">
							<h2 class="h2">College of Tourism and Hospitality Management (CTHM)</h2>
						</div>
						<!--  -->
						<div class="program-goals">
							<h3 class="h3 p-3">Goals</h3>
							<div>
								<ul class="nav nav-tabs" role="tablist">
									<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#cthm-goals-english">English</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#cthm-goals-filipino">Filipino</button>
									</li>
									<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#cthm-goals-hiligaynon">Hiligaynon</button>
									</li>
								</ul>
							</div>
							<div class="tab-content p-3">
								<div id="cthm-goals-english" class="tab-pane fade show active content-english" role="tabpanel">
									<ol class="program-goals-list">
										<li>Produce Globally Competitive and Resilient Tourism and Hospitality Professionals</li>
										<li>Cultivate a research-driven culture that prioritizes sustainable and innovative green practices, promoting global competitiveness through collaborative projects and partnerships.</li>
										<li>Strengthen community and alumni engagement through sustainable tourism and hospitality initiatives.</li>
										<li>Deliver a dynamic and globally-relevant instruction that equip students with cutting-edge knowledge, technological skills, and ethical values in tourism and hospitality management.</li>
										<li>Ensure transparency, accountability, and efficiency in the service delivery of the college, fostering a culture of indusivity and academic excellence.</li>
									</ol>
								</div>
								<div id="cthm-goals-filipino" class="tab-pane fade content-filipino" role="tabpanel">
								 	<ol class="program-goals-list">
										<li>Magluwal ng mga Propesyonal sa Turismo at Pangkalahatang Pagpapatuloy na May Kakayahang Makipagsabayan sa Pandaigdigang Antas at May Matibay na Katatagan.</li>
										<li>Linangin ang isang kultura ng pananaliksik na inuuna ang napapanatili at makabaghong luntiang mga gawain, upang maisulong ang pandaigdigang kakayahang makipagsabayan sa pamamagitan ng mga kolaboratibong proyekto at pakikipag-ugnayan.</li>
										<li>Patatagin ang ugnayan sa pamayanan at mga alumnay sa pamamagitan ng mga inisyatibong nakabatay sa napapanatiling turismo at pamamahalang pang-ospitalidad.</li>
										<li>Maghatid ng masigla at pandaigdigang makabuluhang pagtuturo na humuhubog sa mga mag-aaral ng napapanahong kaalaman, kasanayang teknolohikal, at mataas na pagpapahalagang etikal sa larangan ng turismo at pamamahalang pang-ospitalidad.</li>
										<li>Tiyakin ang malinaw na pananagutan, katapatan, at kahusayan sa paghahatid ng serbisyo ng kolehiyo, habang pinangangalagaan ang isang kulturang bukas sa lahat at may mataas na pamantayang pang-akademiko.</li>
									</ol>
								</div>
								<div id="cthm-goals-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
									<ol class="program-goals-list">
										<li>Magpatubas sang mga hanas kag may pangkalibutanon nga abilidad, kag mabakod nga mga propesyonal sa turismo kag pag-amuma.</li>
										<li>Magkultibar sang kahibalo sa paggiya sa pagpanalawsaw nga ginapangunahan sang mapadayon, makabag-o, kag malonhaw nga mga hilikuton, kag pasanyugon ang pangkalibutanon nga pagpa-indis-indis paagi sa pag-ugyonanay sang mga proyekto kag pag-inupdanay.</li>
										<li>Pabakuron ang pumuluyo kag ang mga nagtapos nga mga bumulutho paagi sa mapadayon nga mga hilikuton para sa pagpauswag sang turismo kag pagabi-abi.</li>
										<li>Magdul-ong sang aktibo, mabaskog, kag may kahilabtanan nga partisipasyon sa pangkalibutanon nga mga hilikuton nga nagahatag sa mga bumulutho sang makabag-o nga kahibalo, hanas sa teknolohiya, kag husto kag matarong nga pamatasan sa turismo kag pagdumala sang pagabi-abi.</li>
										<li>Siguraduhon ang maathag nga katungdanan kag epektibo nga pag-alagad kag paghatag sang husto nga serbisyo sang kolehiyo, kag ang pagpabakod sang kultura nga nagabaton sang tanan nga may sampaton sa akademiko.</li>
									</ol>
								</div>
							</div>
						</div>
						<!--  -->
						<div class="programs">
							<div>
								<h2 class="h3">Bachelor of Science in Hospitality Management  <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#bshm-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bshm-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bshm-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bshm-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Develop leadership skills, fostering excellence in managerial positions by effectively leading teams, making well-informed decisions, and adapting to the dynamic changes within the hospitality industry and education while upholding strong moral and ethical values.</li>
											<li>Engage and provide sustainable community extension programs and initiatives designed to alleviate individuals' quality of life, safeguard cultural and natural heritage.</li>
											<li>Equip with the essential research skills required to meet the evolving demands of the local and global hospitality industry. </li>
											<li>Strengthen partnerships with local, national, and international agencies to actively promote equitable development initiatives, fostering opportunities for collaboration and extensive networking.</li>
											<li>Engage in eco-friendly income-generating activities and green practices that promote efficient and sustainable hospitality services.</li>
										</ol>
									</div>
									<div id="bshm-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Bumuo ng mga kasanayan sa pamumuno, pagpapaunlad ng kahusayan sa mga posisyon sa pangangasiwa sa pamamagitan ng epektibong pamumuno sa mga koponan, paggawa ng mahusay na kaalamang desisyon, at pag-aampon sa mga dinamikong pagbabago sa loob ng industriya ng hospitality at edukasyon habang itinataguyod ang mga pagpapahalagang moral at etikal.</li>
											<li>Makisali at magbigay ng napapanatiling mga programa sa pagpapalawig ng komunidad at mga inisyatiba na idinisenyo upang mapagaan ang kalidad ng buhay ng mga indibidwal, pangalagaan ang kultura at likas na pamana.</li>
											<li>Magbigay ng mga mahahalagang kasanayan sa pananaliksik na kinakailangan upang matugunan ang mga umuusbong na pangangailangan ng lokal at pandaigdigang industriya ng mabuting pakikitungo.</li>
											<li>Palakasin ang pakikipagtulungan sa mga lokal, pambansa, at internasyonal na mga ahensya upang aktibong isulong ang pantay na mga hakbangin sa pag-unlad, pagyamanin ang mga pagkakataon para sa pakikipagtulungan at malawak na networking.</li>
											<li>Makisali sa mga aktibidad na nakakapagbigay ng kita na magiliw sa kapaligiran at mga luntiang kasanayan na nagtataguyod ng mahusay at napapanatiling mga serbisyo sa mabuting pakikitungo.</li>
										</ol>
									</div>
									<div id="bshm-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Magpalambo sang abilidad sa pagdumala, sa pagpanginano sang pagtum-ana sa mga katungdanan sang mga manedyer paagi sa mapahiusa nga pag-una sa mga grupo, paghimo sang mga madinalag-on nga desisyon, kag pag-angkop sa mga nagauswag nga mga pagbag-o sa kahimtangan sang industriya sang pagkaon kag edukasyon samtang ginatuman ang malig-on nga moral kag etikal nga mga prinsipyo.</li>
											<li>Mag-ambit kag maghatag sang mga programa kag mga proyekto sa kumunidad nga gin-desinyo para sa pagpabaskog sang kalidad sang kabuhi sang mga tawo kag pagpanalipod sang kultura kag kinaugaliang kahandaan.</li>
											<li>Maghatag sang kinahanglanon nga mga kasangkapan sa pagpanalawsaw agud matuman ang nagauswag nga mga kinahanglanon sang lokal kag kalibutanon nga industriya sang pagkaon kag matulungan.</li>
											<li>Paglig-on sa mga kabakod sang pagka-alyado upod sa lokal, nasyonal, kag internasyonal nga mga ahensya agud aktibo nga magpadayon sa patas nga mga inisyatibo sa pag-uswag, nga nagapalapnag sang mga higayon para sa pag-ubanay kag masangkad nga pagka-alyado.</li>
											<li>Mag-ambit sa mga aktibidad sa pagpangita-pangabuhian nga matawhay sa palibot kag mga berde nga pamaagi nga nagapaduso sa mahusay kag malig-on nga serbisyo sa industriya sang pagkaon kag matulungan.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
							<div>
								<h2 class="h3">Bachelor of Science in Tourism Management <img src="<?= get_stylesheet_directory_uri(); ?>/images/campus-salvador-sm.png" data-toggle="tooltip" alt="Salvador" title="Salvador"></h2>
								<!--  -->
								<div>
									<h3 class="h3 p-3">Objectives</h3>
									<ul class="nav nav-tabs" role="tablist">
										<li class="nav-item">
											<button class="nav-link active" data-toggle="tab" data-target="#bstm-objs-english">English</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bstm-objs-filipino">Filipino</button>
										</li>
										<li class="nav-item">
											<button class="nav-link" data-toggle="tab" data-target="#bstm-objs-hiligaynon">Hiligaynon</button>
										</li>
									</ul>
								</div>
								<div class="tab-content p-3">
									<div id="bstm-objs-english" class="tab-pane fade show active content-english" role="tabpanel">
										<ol class="program-goals-list">
											<li>Produce globally competitive, locally responsive, and resilient leaders in diverse global tourism contexts.</li>
											<li>Develop cultural understanding in the global tourism industry by promoting effective cross-cultural interaction, understanding international market trends, and adapting to the evolving global landscape.</li>
											<li>Empower research skills to produce meaningful studies in global and local tourism industries</li>
											<li>Foster strong community commitment and implement community-based tourism initiatives to improved quality of life of the community.</li>
											<li>Instill ethical, values-based leadership characterized by faith, people-focused, environmental consciousness, selfless public service, leading with integrity and respect for human dignity.</li>
										</ol>
									</div>
									<div id="bstm-objs-filipino" class="tab-pane fade content-filipino" role="tabpanel">
										<ol class="program-goals-list">
											<li>Magdulot ng pandaigdigang mapagkumpitensya, tumutugon sa lokal, at nababanat na mga pinuno sa magkakaibang konteksto ng turismo sa buong mundo.</li>
											<li>Bumuo ng pangkulturang pag-unawa sa pandaigdigang industriya ng turismo sa pamamagitan ng pagtataguyod ng epektibong interaksyon sa iba't ibang kultura, pag-unawa sa mga uso sa internasyonal na merkado, at pag-angkop sa umuusbong na pandaigdigang tanawin.</li>
											<li>Bigyan ng kapangyarihan ang mga kasanayan sa pananaliksik upang makabuo ng mga pag-aaral ng kahulugan sa pandaigdigan at lokal na industriya ng turismo</li>
											<li>Magtanim ng ethical values based na pamumuno na nailalarawan sa pananampalataya, nakatuon sa mga tao, kamalayan sa kapaligiran, walang pag-iimbot na serbisyo publiko, nangunguna nang may integridad at paggalang sa dignidad ng tao.</li>
										</ol>
									</div>
									<div id="bstm-objs-hiligaynon" class="tab-pane fade content-hiligaynon" role="tabpanel">
										<ol class="program-goals-list">
											<li>Magpagua sang kalibutanon nga makipagkumpitensya, lokal nga nagasabat, kag mabakod nga mga lider sa lainlain nga konteksto sang kalibutanon nga turismo.</li>
											<li>Magpalambo sang pag-intindi sa kultura sa kalibutanon nga industriya sang turismo paagi sa pag-abiabi sa epektibo nga interaksyon sa lainlain nga kultura, pag-intindi sa kalibutanon nga mga dalaganon sang merkado, kag pag-angkop sa nagauswag nga kahimtangan sang kalibutan.</li>
											<li>Magpalig-on sang mga kasangkapan sa pagpanalawsaw agud magpagua sang makabuluhan nga mga pagtuon sa kalibutanon kag lokal nga industriya sang turismo.</li>
											<li>Pagpalig-on sang malig-on nga dedikasyon sa kumunidad kag pagpatuman sang mga inisyatibo sang turismo nga nakabase sa kumunidad agud mapabaskog ang kalidad sang kabuhi sang komunidad.</li>
											<li>Itudlo ang etikal kag napasad sa balor nga pagdumala nga ginatawag sa pagtuo, pagtumandok sa tawo, kamalay sa palibot, walay kinutoban nga pag-alagad sa publiko, pagpanguna nga may integridad kag pagtahod sa kadungganan sang tawo.</li>
										</ol>
									</div>
								</div>
								<!--  -->
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-4 order-1 mb-5">
				<nav class="page-sub-menu college-menu scrolling-nav mb-5">
					<ul>
						<li>
							<a href="#cags" class="d-flex align-items-center" style="line-height: 1.2">
								<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CAGS-sm.png" width="60" height="60" alt="">
								<span>College of Agricultural Sciences (CAGS)</span>
							</a>
						</li>
						<li>
							<a href="#cas" class="d-flex align-items-center" style="line-height: 1.2">
								<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CAS-sm.png" width="60" height="60" alt="">
								<span>College of Arts and Sciences (CAS)</span>
							</a>
						</li>
						<li>
							<a href="#cbm" class="d-flex align-items-center" style="line-height: 1.2">
								<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CBM-sm.png" width="60" height="60" alt="">
								<span>College of Business Management (CBM)</span>
							</a>
						</li>
						<li>
							<a href="#ccje" class="d-flex align-items-center" style="line-height: 1.2">
								<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CCJE-sm.png" width="60" height="60" alt="">
								<span>College of Criminal Justice Education (CCJE)</span>
							</a>
						</li>
						<li>
							<a href="#ceit" class="d-flex align-items-center" style="line-height: 1.2">
								<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CEIT-sm.png" width="60" height="60" alt="">
								<span>College of Engineering and Industrial Technology (CEIT)</span>
							</a>
						</li>
						<li>
							<a href="#cst" class="d-flex align-items-center" style="line-height: 1.2">
								<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CST-sm.png" width="60" height="60" alt="">
								<span>College of Science and Technology (CST)</span>
							</a>
						</li>
						<li>
							<a href="#cte" class="d-flex align-items-center" style="line-height: 1.2">
								<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CTE-sm.png" width="60" height="60" alt="">
								<span>College of Teacher Education (CTE)</span>
							</a>
						</li>
						<li>
							<a href="#cthm" class="d-flex align-items-center" style="line-height: 1.2">
								<img src="<?= get_stylesheet_directory_uri(); ?>/images/logos/CTHM-sm.png" width="60" height="60" alt="">
								<span>College of Tourism and Hospitality Management (CTHM)</span>
							</a>
						</li>
					</ul>
				</nav>
			</div>
		</main>
	</div><!-- .container -->
</div>
<?php get_footer(); ?>
