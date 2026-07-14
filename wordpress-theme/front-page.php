<?php
/**
 * Front page template for the Tovey Engineering theme.
 *
 * @package Tovey
 */

get_header();
?>

<!-- ===================== TOP BAR ===================== -->
<div class="topbar">
	<div class="container">
		<ul>
			<li><i class="fas fa-location-dot"></i> 1619 W Knudsen Drive, Phoenix, AZ 85027</li>
			<li><i class="far fa-clock"></i> Mon &ndash; Fri, 8:00 to 5:00 MST</li>
		</ul>
		<div class="topbar-social">
			<a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
			<a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
			<a href="#" aria-label="X"><i class="fab fa-x-twitter"></i></a>
		</div>
	</div>
</div>

<!-- ===================== HEADER ===================== -->
<header class="site-header">
	<div class="container">
		<div class="nav-inner">
			<a href="#home" class="logo"><img src="<?php echo esc_url( tovey_img( 'tovey-logo.png' ) ); ?>" alt="Tovey Engineering"></a>
			<nav class="main-nav" id="mainNav">
				<ul>
					<li><a href="#home" class="active">Home</a></li>
					<li><a href="#about">About</a></li>
					<li><a href="#capabilities">Capabilities</a></li>
					<li><a href="#applications">Applications</a></li>
					<li><a href="#contact">Contact</a></li>
				</ul>
			</nav>
			<div class="nav-cta">
				<a href="tel:+16234345110" class="nav-phone"><i class="fas fa-phone"></i> (623) 434-5110</a>
				<a href="#contact" class="btn btn-primary">Request a Quote</a>
				<button class="nav-toggle" id="navToggle" aria-label="Menu"><i class="fas fa-bars"></i></button>
			</div>
		</div>
	</div>
</header>

<!-- ===================== HERO ===================== -->
<section class="hero" id="home">
	<video class="hero-video" autoplay muted loop playsinline aria-hidden="true">
		<source src="<?php echo esc_url( tovey_img( 'tovey-hero.mp4' ) ); ?>" type="video/mp4">
	</video>
	<div class="hero-overlay"></div>
	<div class="container">
		<div class="hero-content">
			<span class="eyebrow">Force &amp; Torque Metrology</span>
			<h1>Measure force with <span class="accent">the accuracy</span> your test demands.</h1>
			<p>Tovey Engineering builds force transducers, load cells, and calibration systems for the labs that cannot afford to guess. Every unit is designed, machined, and calibrated under one roof in Phoenix.</p>
			<div class="hero-spec">
				<div class="item">
					<div class="num">1 &ndash; 1M <span style="font-size:.7em;color:#FF6B60">LBF</span></div>
					<div class="lbl">Load cell capacity range</div>
				</div>
				<div class="item">
					<div class="num">&plusmn;0.025<span style="font-size:.7em;color:#FF6B60">%</span></div>
					<div class="lbl">Measurement uncertainty</div>
				</div>
				<div class="item">
					<div class="num">100%</div>
					<div class="lbl">Built in-house</div>
				</div>
			</div>
			<div class="hero-actions">
				<a href="#capabilities" class="btn btn-primary">Explore Capabilities <i class="fas fa-arrow-right"></i></a>
				<a href="#contact" class="btn btn-outline">Talk to an Engineer</a>
			</div>
		</div>
	</div>
	<a href="#services" class="hero-scroll" aria-label="Scroll down"><i class="fas fa-chevron-down"></i></a>
</section>

<!-- ===================== WHAT WE BUILD : expanding panels ===================== -->
<div class="services" id="services">
	<div class="container">
		<div class="build-rig" id="buildRig" role="tablist" aria-label="What we build">
			<article class="build-panel on" role="tab" tabindex="0" aria-selected="true" data-i="0">
				<span class="bp-tex" aria-hidden="true"></span>
				<div class="bp-head">
					<span class="bp-ico"><i class="fas fa-weight-hanging"></i></span>
					<span class="bp-no">01 / 03</span>
				</div>
				<div class="bp-eyebrow">What we build</div>
				<h3 class="bp-title">Force Transducers</h3>
				<p class="bp-lede">Load cells built around the load path, modeled in FEA and hand strain gaged so the output holds under real test conditions.</p>
				<div class="bp-reveal">
					<div class="bp-spec"><span class="k">Capacity range</span><span class="v">1 &ndash; 1M LBF</span></div>
					<div class="bp-chips">
						<span>Tension &amp; compression</span>
						<span>Full Wheatstone bridge</span>
						<span>Fatigue rated</span>
						<span>OEM sensors</span>
					</div>
					<a href="#capabilities" class="bp-cta" data-cursor>View capability <span class="mag" data-mag><i class="fas fa-arrow-right"></i></span></a>
				</div>
				<span class="bp-collapsed-hint">Hover to open</span>
			</article>

			<article class="build-panel" role="tab" tabindex="0" aria-selected="false" data-i="1">
				<span class="bp-tex" aria-hidden="true"></span>
				<div class="bp-head">
					<span class="bp-ico"><i class="fas fa-gauge-high"></i></span>
					<span class="bp-no">02 / 03</span>
				</div>
				<div class="bp-eyebrow">What we build</div>
				<h3 class="bp-title">Calibration Systems</h3>
				<p class="bp-lede">Deadweight and reference-based systems for force and torque, delivered ready to run on your metrology floor.</p>
				<div class="bp-reveal">
					<div class="bp-spec"><span class="k">Force / torque to</span><span class="v">1M LBF / 100k LBF-IN</span></div>
					<div class="bp-chips">
						<span>Uncertainty to 0.025%</span>
						<span>Traceable references</span>
						<span>Turnkey install</span>
						<span>Automated sequences</span>
					</div>
					<a href="#capabilities" class="bp-cta" data-cursor>View capability <span class="mag" data-mag><i class="fas fa-arrow-right"></i></span></a>
				</div>
				<span class="bp-collapsed-hint">Hover to open</span>
			</article>

			<article class="build-panel" role="tab" tabindex="0" aria-selected="false" data-i="2">
				<span class="bp-tex" aria-hidden="true"></span>
				<div class="bp-head">
					<span class="bp-ico"><i class="fas fa-compass-drafting"></i></span>
					<span class="bp-no">03 / 03</span>
				</div>
				<div class="bp-eyebrow">What we build</div>
				<h3 class="bp-title">Custom Engineering</h3>
				<p class="bp-lede">When no catalog part fits, we design the transducer around your geometry, from first sketch through gaging and certification.</p>
				<div class="bp-reveal">
					<div class="bp-spec"><span class="k">Lead capability</span><span class="v">Design to certified unit</span></div>
					<div class="bp-chips">
						<span>FEA modeling</span>
						<span>Rapid prototyping</span>
						<span>In-house CNC</span>
						<span>Applications engineering</span>
					</div>
					<a href="#contact" class="bp-cta" data-cursor>Start a build <span class="mag" data-mag><i class="fas fa-arrow-right"></i></span></a>
				</div>
				<span class="bp-collapsed-hint">Hover to open</span>
			</article>
		</div>
	</div>
</div>

<!-- ===================== WHO WE ARE : offset composition ===================== -->
<section class="section" id="about">
	<div class="container">
		<div class="about-grid">
			<div class="about-media reveal">
				<div class="frame" aria-hidden="true"></div>
				<div class="about-figure" tabindex="0">
					<img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=900&q=80" alt="Technician working on precision force measurement equipment">
					<div class="facility">
						<span class="f-tag"><span class="tk"></span> Phoenix, Arizona</span>
						<div class="f-rows">
							<div><b>18,000 SF</b> office &amp; assembly</div>
							<div><b>12,000 SF</b> CNC machine center</div>
						</div>
					</div>
				</div>
				<div class="about-badge">
					<div class="n" data-count="30000">0<span class="unit">SF</span></div>
					<div class="t">Manufacturing floor</div>
				</div>
			</div>
			<div class="about-text reveal">
				<div class="section-head">
					<span class="eyebrow">Who we are</span>
					<h2>Precision is not a feature. It is the whole product.</h2>
				</div>
				<p class="lead" style="margin-top:20px">Tovey Engineering supports high-end R&amp;D and test work for aerospace, automotive, and defense customers, and serves as a resource for commercial and military metrology labs that need force and torque measurements they can defend.</p>
				<ul class="check-list" id="aboutChecks">
					<li><span class="ck"><i class="fas fa-check"></i></span><span>Design, machining, strain gaging, and calibration all happen <b>in-house</b>, so quality is never handed off.</span></li>
					<li><span class="ck"><i class="fas fa-check"></i></span><span>Finite element analysis and rapid prototyping shorten the path from concept to a working transducer.</span></li>
					<li><span class="ck"><i class="fas fa-check"></i></span><span>Accredited force and torque calibration keeps every measurement <b>traceable and audit-ready</b>.</span></li>
					<li><span class="ck"><i class="fas fa-check"></i></span><span>Measurement uncertainty runs as low as <b>0.025% of reading</b>, verified against traceable references.</span></li>
					<li><span class="ck"><i class="fas fa-check"></i></span><span>Load cells and systems tested on our own floor, from <b>1 to 1 million LBF</b>, before anything ships.</span></li>
				</ul>
				<a href="#capabilities" class="btn btn-dark" data-cursor>Our Capabilities <i class="fas fa-arrow-right"></i></a>
			</div>
		</div>
	</div>
</section>

<!-- ===================== STAT BAND ===================== -->
<section class="stats">
	<div class="container">
		<div class="stats-grid">
			<div class="stat reveal">
				<div class="s-ico"><i class="fas fa-industry"></i></div>
				<div class="num" data-count="30000">0<span class="unit">SF</span></div>
				<div class="lbl">Office &amp; machine floor</div>
			</div>
			<div class="stat reveal">
				<div class="s-ico"><i class="fas fa-gears"></i></div>
				<div class="num" data-count="13">0</div>
				<div class="lbl">CNC machines</div>
			</div>
			<div class="stat reveal">
				<div class="s-ico"><i class="fas fa-bullseye"></i></div>
				<div class="num">&plusmn;0.025<span class="unit">%</span></div>
				<div class="lbl">Of reading</div>
			</div>
			<div class="stat reveal">
				<div class="s-ico"><i class="fas fa-weight-scale"></i></div>
				<div class="num" data-count="1">0<span class="unit">M LBF</span></div>
				<div class="lbl">Top calibration force</div>
			</div>
		</div>
	</div>
</section>

<!-- ===================== HOW WE WORK : "The Calibration Line" ===================== -->
<section class="hiw section" id="process" aria-labelledby="hiw-title">
	<div class="container hiw-inner">
		<div class="hiw-top reveal">
			<div>
				<span class="eyebrow">How we work</span>
				<h2 id="hiw-title">A part earns its number one stage at a time.</h2>
			</div>
			<div class="hiw-status" aria-hidden="true">
				<span class="dot"></span> Stage <b id="hiwStageNum">01</b> / 04 &nbsp;&middot;&nbsp; <b id="hiwStageName">Design &amp; FEA</b>
			</div>
		</div>

		<div class="rail reveal" role="tablist" aria-label="Manufacturing stages">
			<div class="rail-line"></div>
			<div class="rail-ticks" aria-hidden="true"></div>
			<div class="rail-fill" id="railFill"></div>
			<div class="rail-stops" id="railStops">
				<button class="stop on" role="tab" aria-selected="true" aria-controls="stageFaces" data-i="0"><span class="knob"></span><span class="cap">Design</span></button>
				<button class="stop" role="tab" aria-selected="false" aria-controls="stageFaces" data-i="1"><span class="knob"></span><span class="cap">Machine</span></button>
				<button class="stop" role="tab" aria-selected="false" aria-controls="stageFaces" data-i="2"><span class="knob"></span><span class="cap">Gage</span></button>
				<button class="stop" role="tab" aria-selected="false" aria-controls="stageFaces" data-i="3"><span class="knob"></span><span class="cap">Calibrate</span></button>
			</div>
		</div>

		<div class="hiw-stage reveal">
			<div class="stage-panel" id="stagePanel" data-tilt>
				<div id="stageFaces">
					<div class="stage-face show" data-face="0">
						<span class="p-index" aria-hidden="true">01</span>
						<span class="p-kicker"><span class="tk"></span> Stage 01</span>
						<h3>Design &amp; FEA</h3>
						<p class="p-body">We start with the load path, not the housing. The element gets modeled in finite element analysis first, so we know where the strain concentrates before a single chip is cut.</p>
						<div class="spec-grid">
							<div class="spec-cell"><div class="k">Method</div><div class="v">FEA + hand calc</div></div>
							<div class="spec-cell"><div class="k">Output</div><div class="v">Element geometry</div></div>
							<div class="spec-cell"><div class="k">Target strain</div><div class="v">~1500<span class="u">&micro;&epsilon;</span></div></div>
							<div class="spec-cell"><div class="k">Iterations</div><div class="v">Until it holds</div></div>
						</div>
					</div>
					<div class="stage-face" data-face="1">
						<span class="p-index" aria-hidden="true">02</span>
						<span class="p-kicker"><span class="tk"></span> Stage 02</span>
						<h3>Machine In-House</h3>
						<p class="p-body">The element is cut on our own CNC floor, 13 machines across a 12,000 SF center. Keeping the machining under our roof means the tolerance we designed is the tolerance we hold.</p>
						<div class="spec-grid">
							<div class="spec-cell"><div class="k">CNC machines</div><div class="v">13</div></div>
							<div class="spec-cell"><div class="k">Machine floor</div><div class="v">12,000<span class="u">SF</span></div></div>
							<div class="spec-cell"><div class="k">Material</div><div class="v">Tool &amp; alloy steel</div></div>
							<div class="spec-cell"><div class="k">Handoffs</div><div class="v">None</div></div>
						</div>
					</div>
					<div class="stage-face" data-face="2">
						<span class="p-index" aria-hidden="true">03</span>
						<span class="p-kicker"><span class="tk"></span> Stage 03</span>
						<h3>Strain Gage</h3>
						<p class="p-body">Gages go on by hand, by technicians who do this and nothing else. Bond, wire, and temperature compensation decide whether the sensor drifts, so this is where the patience goes.</p>
						<div class="spec-grid">
							<div class="spec-cell"><div class="k">Bridge</div><div class="v">Full Wheatstone</div></div>
							<div class="spec-cell"><div class="k">Comp</div><div class="v">Temp + modulus</div></div>
							<div class="spec-cell"><div class="k">Application</div><div class="v">Hand-bonded</div></div>
							<div class="spec-cell"><div class="k">Capacity</div><div class="v">1&ndash;1M<span class="u">LBF</span></div></div>
						</div>
					</div>
					<div class="stage-face" data-face="3">
						<span class="p-index" aria-hidden="true">04</span>
						<span class="p-kicker"><span class="tk"></span> Stage 04</span>
						<h3>Calibrate &amp; Certify</h3>
						<p class="p-body">Every unit is loaded against traceable references and its curve recorded. It ships with the paperwork your audit will ask for, down to a measurement uncertainty of 0.025% of reading.</p>
						<div class="spec-grid">
							<div class="spec-cell"><div class="k">Uncertainty</div><div class="v">&plusmn;0.025<span class="u">%</span></div></div>
							<div class="spec-cell"><div class="k">Traceable</div><div class="v">Yes</div></div>
							<div class="spec-cell"><div class="k">Force to</div><div class="v">1M<span class="u">LBF</span></div></div>
							<div class="spec-cell"><div class="k">Torque to</div><div class="v">100k<span class="u">LBF-IN</span></div></div>
						</div>
					</div>
				</div>
			</div>

			<div class="stage-list" id="stageList">
				<button class="stage-item on" data-i="0">
					<span class="si-ico"><i class="fas fa-pen-ruler"></i></span>
					<span class="si-txt"><span class="si-n">01 / Design</span><span class="si-t">Design &amp; FEA</span></span>
					<span class="si-arrow"><i class="fas fa-arrow-right"></i></span>
				</button>
				<button class="stage-item" data-i="1">
					<span class="si-ico"><i class="fas fa-gears"></i></span>
					<span class="si-txt"><span class="si-n">02 / Machine</span><span class="si-t">Machine In-House</span></span>
					<span class="si-arrow"><i class="fas fa-arrow-right"></i></span>
				</button>
				<button class="stage-item" data-i="2">
					<span class="si-ico"><i class="fas fa-wave-square"></i></span>
					<span class="si-txt"><span class="si-n">03 / Gage</span><span class="si-t">Strain Gage</span></span>
					<span class="si-arrow"><i class="fas fa-arrow-right"></i></span>
				</button>
				<button class="stage-item" data-i="3">
					<span class="si-ico"><i class="fas fa-certificate"></i></span>
					<span class="si-txt"><span class="si-n">04 / Calibrate</span><span class="si-t">Calibrate &amp; Certify</span></span>
					<span class="si-arrow"><i class="fas fa-arrow-right"></i></span>
				</button>
			</div>
		</div>

		<div class="hiw-foot reveal">
			<a href="#capabilities" class="btn btn-primary">See What We Build <i class="fas fa-arrow-right"></i></a>
			<span class="note">Hover the rail, or use <b>&larr; &rarr;</b> to step through.</span>
		</div>
	</div>
</section>

<!-- ===================== CAPABILITIES + CONTACT ===================== -->
<section class="section" id="capabilities">
	<div class="container">
		<div class="split-grid">
			<div class="reveal">
				<div class="section-head">
					<span class="eyebrow">Capabilities</span>
					<h2>What we do, and how deep it goes.</h2>
				</div>
				<p class="lead" style="margin:18px 0 34px">Force and torque are our whole focus, so the work goes further than a catalog part number. Here is where our shop spends its time.</p>
				<div class="meter"><div class="meter-top"><span class="m-name">Force transducer design</span><span class="m-val">98%</span></div><div class="meter-track"><div class="meter-fill" data-w="98"></div></div></div>
				<div class="meter"><div class="meter-top"><span class="m-name">Calibration systems</span><span class="m-val">95%</span></div><div class="meter-track"><div class="meter-fill" data-w="95"></div></div></div>
				<div class="meter"><div class="meter-top"><span class="m-name">Custom &amp; OEM sensors</span><span class="m-val">92%</span></div><div class="meter-track"><div class="meter-fill" data-w="92"></div></div></div>
				<div class="meter"><div class="meter-top"><span class="m-name">Accredited calibration services</span><span class="m-val">90%</span></div><div class="meter-track"><div class="meter-fill" data-w="90"></div></div></div>
			</div>
			<div class="reveal" id="contact">
				<div class="contact-card">
					<span class="eyebrow">Request a quote</span>
					<h2>Tell us what you need to measure.</h2>
					<p class="sub">Send the capacity, accuracy, and geometry you are working with. An engineer will get back to you, not a form auto-reply.</p>
					<form onsubmit="return handleSubmit(event)">
						<div class="form-row">
							<div class="field"><label for="fn">Full name</label><input id="fn" type="text" placeholder="Jane Doe" required></div>
							<div class="field"><label for="co">Company</label><input id="co" type="text" placeholder="Lab or company"></div>
						</div>
						<div class="form-row">
							<div class="field"><label for="em">Email</label><input id="em" type="email" placeholder="you@company.com" required></div>
							<div class="field"><label for="ph">Phone</label><input id="ph" type="tel" placeholder="(000) 000-0000"></div>
						</div>
						<div class="field">
							<label for="need">What are you looking for</label>
							<select id="need">
								<option>Force transducer / load cell</option>
								<option>Force calibration system</option>
								<option>Torque calibration system</option>
								<option>Custom or OEM design</option>
								<option>Calibration services</option>
							</select>
						</div>
						<div class="field"><label for="msg">Details</label><textarea id="msg" placeholder="Capacity, accuracy target, application, timeline..."></textarea></div>
						<button type="submit" class="btn btn-primary">Send Request <i class="fas fa-paper-plane"></i></button>
						<p class="form-note" id="formNote">We reply to quote requests within one business day.</p>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ===================== APPLICATIONS ===================== -->
<section class="section projects" id="applications">
	<div class="container">
		<div class="section-head center">
			<span class="eyebrow on-dark center">Where our sensors work</span>
			<h2 style="color:#fff">Built for the tests that have no margin.</h2>
		</div>
		<div class="proj-grid">
			<div class="proj-card reveal">
				<img src="https://images.unsplash.com/photo-1517976487492-5750f3195933?auto=format&fit=crop&w=700&q=80" alt="Aerospace testing">
				<div class="proj-info"><a href="#" class="go"><i class="fas fa-arrow-right"></i></a><span class="tag">Aerospace</span><h4>Airframe &amp; engine test rigs</h4></div>
			</div>
			<div class="proj-card reveal">
				<img src="https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=700&q=80" alt="Automotive testing">
				<div class="proj-info"><a href="#" class="go"><i class="fas fa-arrow-right"></i></a><span class="tag">Automotive</span><h4>Powertrain &amp; durability R&amp;D</h4></div>
			</div>
			<div class="proj-card reveal">
				<img src="https://images.unsplash.com/photo-1581093458791-9f3c3900df4b?auto=format&fit=crop&w=700&q=80" alt="Materials testing lab">
				<div class="proj-info"><a href="#" class="go"><i class="fas fa-arrow-right"></i></a><span class="tag">Materials</span><h4>Universal &amp; fatigue testing</h4></div>
			</div>
			<div class="proj-card reveal">
				<img src="https://images.unsplash.com/photo-1565043666747-69f6646db940?auto=format&fit=crop&w=700&q=80" alt="Metrology laboratory">
				<div class="proj-info"><a href="#" class="go"><i class="fas fa-arrow-right"></i></a><span class="tag">Metrology</span><h4>Commercial calibration labs</h4></div>
			</div>
			<div class="proj-card reveal">
				<img src="https://images.unsplash.com/photo-1541185933-ef5d8ed016c2?auto=format&fit=crop&w=700&q=80" alt="Defense metrology">
				<div class="proj-info"><a href="#" class="go"><i class="fas fa-arrow-right"></i></a><span class="tag">Defense</span><h4>Military metrology programs</h4></div>
			</div>
			<div class="proj-card reveal">
				<img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80" alt="Research and development">
				<div class="proj-info"><a href="#" class="go"><i class="fas fa-arrow-right"></i></a><span class="tag">R &amp; D</span><h4>University &amp; corporate research</h4></div>
			</div>
		</div>
	</div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<section class="section">
	<div class="container">
		<div class="section-head center">
			<span class="eyebrow center">What labs tell us</span>
			<h2>Trusted where the reading has to hold up.</h2>
		</div>
		<div class="tst-grid">
			<div class="tst-card reveal">
				<div class="quote">&ldquo;</div>
				<div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
				<p>The load cell they built for our engine stand held its calibration through a full test campaign. When we called with a question, the person who answered had actually designed it.</p>
				<div class="tst-who"><div class="av">MR</div><div><div class="n">Test Lab Manager</div><div class="r">Aerospace propulsion group</div></div></div>
			</div>
			<div class="tst-card reveal">
				<div class="quote">&ldquo;</div>
				<div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
				<p>We needed a calibration system with a geometry no catalog covers. Tovey designed it, machined it, and had it on our floor without the drama I expected from a custom build.</p>
				<div class="tst-who"><div class="av">KP</div><div><div class="n">Metrology Engineer</div><div class="r">Commercial calibration lab</div></div></div>
			</div>
		</div>
	</div>
</section>

<!-- ===================== CLIENT STRIP ===================== -->
<div class="clients">
	<div class="container">
		<div class="clients-row">
			<div class="client"><i class="fas fa-plane"></i> Aerospace</div>
			<div class="client"><i class="fas fa-car"></i> Automotive</div>
			<div class="client"><i class="fas fa-shield-halved"></i> Defense</div>
			<div class="client"><i class="fas fa-flask"></i> Research</div>
			<div class="client"><i class="fas fa-ruler-combined"></i> Metrology</div>
			<div class="client"><i class="fas fa-microscope"></i> Materials</div>
		</div>
	</div>
</div>

<!-- ===================== CTA STRIP ===================== -->
<section class="cta-strip">
	<div class="container">
		<div class="cta-inner">
			<div>
				<h2>Have a measurement problem that off-the-shelf can't solve?</h2>
				<p>Send us the load path. We will tell you honestly whether we are the right shop for it.</p>
			</div>
			<a href="#contact" class="btn btn-dark">Start a Conversation <i class="fas fa-arrow-right"></i></a>
		</div>
	</div>
</section>

<!-- ===================== FOOTER ===================== -->
<footer class="site-footer">
	<div class="footer-top">
		<div class="container">
			<div class="footer-grid">
				<div class="footer-col">
					<div class="footer-logo"><img src="<?php echo esc_url( tovey_img( 'tovey-logo.png' ) ); ?>" alt="Tovey Engineering"></div>
					<p>Force transducers and force and torque calibration systems, designed and built in-house for the aerospace, automotive, and metrology fields.</p>
					<div class="footer-social">
						<a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
						<a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
						<a href="#" aria-label="X"><i class="fab fa-x-twitter"></i></a>
					</div>
				</div>
				<div class="footer-col">
					<h4>Company</h4>
					<ul>
						<li><a href="#about"><i class="fas fa-chevron-right"></i> About Us</a></li>
						<li><a href="#capabilities"><i class="fas fa-chevron-right"></i> Capabilities</a></li>
						<li><a href="#applications"><i class="fas fa-chevron-right"></i> Applications</a></li>
						<li><a href="#contact"><i class="fas fa-chevron-right"></i> Request a Quote</a></li>
					</ul>
				</div>
				<div class="footer-col">
					<h4>What We Build</h4>
					<ul>
						<li><a href="#"><i class="fas fa-chevron-right"></i> Load Cells</a></li>
						<li><a href="#"><i class="fas fa-chevron-right"></i> Force Calibration</a></li>
						<li><a href="#"><i class="fas fa-chevron-right"></i> Torque Calibration</a></li>
						<li><a href="#"><i class="fas fa-chevron-right"></i> Custom &amp; OEM</a></li>
						<li><a href="#"><i class="fas fa-chevron-right"></i> Calibration Services</a></li>
					</ul>
				</div>
				<div class="footer-col">
					<h4>Get In Touch</h4>
					<ul class="footer-contact">
						<li><i class="fas fa-location-dot"></i><span>1619 W Knudsen Drive,<br>Phoenix, AZ 85027</span></li>
						<li><i class="fas fa-phone"></i><span>(623) 434-5110<br><span style="color:#8A9098">Fax (623) 434-5130</span></span></li>
						<li><i class="fas fa-envelope"></i><span>inquiry@toveyengineering.com</span></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div class="footer-bottom">
		<div class="container">
			<p>Copyright &copy; <span id="year"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> Tovey Engineering. All rights reserved.</p>
			<div class="footer-links">
				<a href="#">Privacy Policy</a>
				<a href="#">Terms of Use</a>
			</div>
		</div>
	</div>
</footer>

<button class="scrolltop" id="scrollTop" aria-label="Back to top"><i class="fas fa-arrow-up"></i></button>

<?php get_footer(); ?>
