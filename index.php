<?php require_once 'functions.php'; ?>
<html>
<head>
	<title>Student Learning Resource Platform</title>
	<link rel="stylesheet" href="Style.css">
</head>
<body>
	
	<header>
		<h1>SLRC</h1>
		<nav>
			<a href="#home">Home</a>
			<a href="#courses">Courses</a>
			<a href="#media">Media Lab</a>
			<a href="#materials">Study Materials</a>
		</nav>
	</header>

	<div class="page-layout">
		<aside>
			<h2>Study Tip</h2>
			<p>Study for 25 minutes, then rest for 5.</p>
		</aside>

		<main>

			<section id="home" class="hero">
				<div class="hero-text">
					<h2>Student Learning Resource Centre</h2>
					<p>Learn HTML, CSS and Python with free tutorials, videos, audio lessons and cheat sheets, all in one place.</p>
					<a class="button" href="#courses">Get Started</a>
				</div>
			</section>
<!-- 
			<section id="courses">
				<h2>Getting Started</h2>
				<div class="cards">

					<article class="card">
						<img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg" alt="HTML5 logo">
						<h3>Learn HTML</h3>
						<p>Build the structure of a web page using headings, lists, links, images and more.</p>
						<a href="https://www.w3schools.com/html/">Read more</a>
					</article>

					<article class="card">
						<img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg" alt="CSS3 logo">
						<h3>Learn CSS</h3>
						<p>Add colors, spacing and layouts to your pages with Flexbox and Grid.</p>
						<a href="https://www.w3schools.com/css/">Read more</a>
					</article>

					<article class="card">
						<img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg" alt="Python logo">
						<h3>Learn Python</h3>
						<p>A beginner-friendly language used for automation, websites and software.</p>
						<a href="https://www.w3schools.com/python/">Read more</a>
					</article>

				</div>
			</section> -->
	<?php
		$featuredCourses = [
    [
      "title" => "Learn HTML",
      "description" => "Build the structure of a web page using headings, lists, links, images and more.",
      "image" => "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg",
      "alt" => "HTML5 logo",
      "category" => ["Level" => "Beginner", "Length" => "2 weeks"],
      "url" => "https://www.w3schools.com/html/"
    ],
    [
      "title" => "Learn CSS",
      "description" => "Add colors, spacing and layouts to your pages with Flexbox and Grid.",
      "image" => "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg",
      "alt" => "CSS logo",
      "category" => ["getCoursesByLevel" => "Intermediate", "Length" => "3 weeks"],
      "url" => "https://www.w3schools.com/css/"
    ],
    [
      "title" => "Learn Python",
      "description" => "A beginner-friendly language used for automation, websites and software.",
      "image" => "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg",
      "alt" => "Python logo",
      "category" => ["Level" => "Beginner", "Length" => "4 weeks"],
      "url" => "https://www.w3schools.com/python/"
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
	?>
	<section id="courses">
 	<?php foreach ($featuredCourses as $course): ?>
  		<article class="resource">
    		<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
    		<h3><?= $course["title"] ?></h3>
    		<p><?= $course["description"] ?></p>
    		<span><?= $course["category"]["Level"] ?></span>
    		<a href="<?= $course["url"] ?>">Read Me</a>
  		</article>
	<?php endforeach; ?>
	</section>

	<section id="beginner">
		<h2>Beginner Courses</h2>
	<?php foreach ($beginnerCourses as $course): ?>
  		<article class="resource">
    		<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
    		<h3><?= $course["title"] ?></h3>
    		<p><?= $course["description"] ?></p>
    		<span><?= $course["category"]["Level"] ?></span>
    		<a href="<?= $course["url"] ?>">Read Me</a>
  		</article>
	<?php endforeach; ?>
	</section>

	<section id="glance">
		<h2>Course at a Glance</h2>
		<ul>
		<?php foreach ($courseSummaries as $summary): ?>
			<li><?= $summary ?></li>
		<?php endforeach; ?>
		</ul>
		<p>Total study time: <?= formatDuration($totalWeeks) ?></p>
	</section>

			<section id="media">
				<h2>Media Lab</h2>

				<figure>
					<img class="small" src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg" alt="Python logo">
					<figcaption>Figure 1: Python, one of the languages you can learn here.</figcaption>
				</figure>

				<h3>Video Lesson</h3>
				<video controls>
					<source src="workshop.mp4" type="video/mp4">
				</video>

				<h3>Audio Lesson</h3>
				<audio controls>
					<source src="Workshop.mp3" type="audio/mpeg">
					Your browser does not support the audio tag.
				</audio>

				<h3>Video Tutorials on YouTube</h3>
				<ul>
					<li><a href="https://www.youtube.com/live/r3ld_QDWjNg">HTML5 Tutorial</a></li>
					<li><a href="https://youtu.be/Q33KBiDriJY">Web Development Tutorial</a></li>
					<li><a href="https://youtu.be/XKHEtdqhLK8">Python Tutorial</a></li>
				</ul>
			</section>

			<section id="materials">
				<h2>Lecture Notes Cheatsheets</h2>
				<div class="materials-row">
					<article class="material">
						<h3>Web Development</h3>
						<ul>
							<li><a href="https://web.stanford.edu/group/csp/cs21/htmlcheatsheet.pdf">HTML Cheat Sheet</a></li>
							<li><a href="https://web.stanford.edu/group/csp/cs21/csscheatsheet.pdf">CSS Cheat Sheet</a></li>
						</ul>
					</article>
					<article class="material">
						<h3>Python</h3>
						<ul>
							<li><a href="https://realpython.com/cheatsheets/python/">Python Cheat Sheet</a></li>
						</ul>
					</article>
				</div>
			</section>

		</main>

	</div>

	<footer>
		<div class="footer-grid">
			<p>SLRC</p>
			<p>tester@example.com</p>
		</div>
	</footer>

</body>
</html>