<?php
$items = [
	[
		'template' => 'notices',
		'link1' => replaceHtml(prepareLinks('%cdn%events/thinkmath-cmi-30th-june-mou-signing.jpg~~TARGETNEW')), 'img1' => replaceHtml('%cdn%events/thinkmath-cmi-30th-june-mou-signing.jpg'),
		'link2' => replaceHtml(prepareLinks('%cdn%events/tmf-best-question.jpg~~TARGETNEW')), 'img2' => replaceHtml('%cdn%events/tmf-best-question.jpg?fver=2'),
		'center-heading' => 'Join us',
		'center-paragraph' => replaceHtml('%siteName% invites Math enthusiasts to partner with us to further the cause of spreading math education.'),
	],
	[
		'template' => 'headline',
		'introduction' => 'We are a group of Math advocates across professions, together offering our time, effort, energies to spread seamless friendly Math education. We offer supportive resources, workshops and resource room experiences for Math educators and students.',
		'image' => replaceHtml('%cdn%home/tmf-pattern.jpg'),
		'trust' => 'Trusted by Math teachers, professionals and schools in India',
		'stats1' => '25 reputed Math experts',
		'stats2' => '150 schools signed up',
		'stats3' => '2000 hrs of content ready',
	],
	[
		'template' => 'offerings',
		'heading' => 'What We Offer',
		'paragraph' => 'We exist as a community, to make Math more accessible and used by every learning citizen, as a way of life.',
		'subheading1' => 'Teacher empowerment workshops',
			'message1' => 'For middle and high school teachers, to diagnose, redress, back track, fast track Math learning for students, understanding how students learn and relate to Mathematics at various ages.',
		'subheading2' => 'Supportive resources and Q & A time',
			'message2' => 'Math resource experts, web based downloadable content that will help classroom enrichment,and help educators evolve mutually while attending and offering time in this community.',
		'subheading3' => 'Math resource room experiences',
			'message3' => 'Experiential learning with materials scientifically designed to give an early or didactic headstart to students and teachers on how concepts are learnt from concrete to abstract, seeded at early sensorial ages to later higher Math.',
	],
	[
		'template' => 'what-we-want',
		'heading' => 'Math for All: Bridging Logic & Life',
		'point1' => '<b>Our Mission</b>: Combatting math anxiety by making learning accessible, engaging, and deeply relevant to daily life.',
		'point2' => '<b>The Vision</b>: Becoming India’s premier resource hub by 2027, bridging the gap between abstract theory and practice.',
		'point3' => '<b>Our Impact</b>: Supporting teachers and students with budget-friendly resources, innovative literature, and community building.',
		'point4' => '<b>The Hub</b>: Establishing a public Math Resource Center and Museum to foster collaborative, hands-on discovery.',
		'point5' => '<b>The Goal</b>: Inspiring a nation to master critical thinking and enjoy mathematics—entirely free from the pressure of exams.',
	],
	[
		'template' => 'who-we-are',
		'lead-heading' => 'Lead Team',
		'lead1' => getLink('Vidya Shankar Chakravarthy', getHtmlVariable('url') . 'sr-and-vsc/', '', true),
		'lead2' => getLink('Sadagopan Rajesh', getHtmlVariable('url') . 'sr-and-vsc/#rajesh', '', true),
		'people-heading' => 'Resource persons',
		'people1' => 'Math enthusiasts from all fields with innovative teaching methods',
		'people2' => 'College and high school students with a deep interest in Math learning and teaching',
		'image' => replaceHtml('%cdn%home/tmf-geometry.jpg'),
	],
	[
		'template' => 'plans',
		'free-heading' => 'Free plan',
		'free-text' => 'Math and subject related articles, links and specific useful resources for use in your classrooms.',
		'paid-heading' => 'Paid plan',
		'paid-text' => 'Copyrighted content including manuals and material utilisation instructional videos and content.',
	],
	[
		'template' => 'what-you-get',
		'heading' => 'What you get',
		'line1' => 'Visibility of your work across Math platforms across India',
		'line2' => 'Google drive with Math resources, free and subsidised',
		'line3' => 'Math resource centre with books, magazines, teaching and learning aids including Montessori materials and resources from 3 to 18 years.',
		'line4' => 'A dialogue forum for teachers to post their questions that will be answered by students and educators who have mastery on the topic.',
		'line5' => 'Periodic topical sessions online (via zoom) and offline, including residential workshops in and around Chennai.',
	]

];

foreach ($items as $vars) {
	$tpl = getThemeSection('home', $vars['template'], SITEPATH . '/themes/');
	echo replaceItems($tpl, $vars, '%');
}
